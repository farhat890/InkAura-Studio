<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class ARPreviewController extends Controller
{
    public function index(Request $request)
    {
        $artwork = null;
        $artworks = collect();

        try {
            if ($request->filled('artwork_id')) {
                $artwork = Artwork::where('status', 'approved')->find($request->artwork_id);
            }

            $artworks = Artwork::where('status', 'approved')
                ->latest()
                ->take(24)
                ->get()
                ->map(function ($item) {
                    $item->resolved_image_url = $this->getArtworkImageUrl($item);
                    return $item;
                })
                ->filter(fn ($item) => !empty($item->resolved_image_url))
                ->values();

            if (!$artwork && $artworks->isNotEmpty()) {
                $artwork = $artworks->first();
            }
        } catch (Throwable $e) {
            report($e);
        }

        $artworkImageUrl = $artwork
            ? ($artwork->resolved_image_url ?? $this->getArtworkImageUrl($artwork))
            : asset('images/Ayaatul Kursi.jpg');

        return view('ar-preview.index', [
            'artwork' => $artwork,
            'artworks' => $artworks,
            'artworkImageUrl' => $artworkImageUrl,
        ]);
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'artwork_id' => [
                'required',
                'integer',
                Rule::exists('artworks', 'id')->where('status', 'approved'),
            ],
        ]);

        $artwork = Artwork::where('status', 'approved')->findOrFail($validated['artwork_id']);

        return response()->json([
            'success' => true,
            'message' => 'AR wall preview data ready.',
            'data' => [
                'artwork_id' => $artwork->id,
                'artwork_title' => $artwork->title,
                'artwork_image' => $this->getArtworkImageUrl($artwork),
            ],
        ]);
    }

    public function getTemplates()
    {
        return response()->json([
            'living_room' => asset('images/templates/' . rawurlencode('living room.jpeg')),
            'bedroom'     => asset('images/templates/bedroom.jpeg'),
            'office'      => asset('images/templates/officejpeg.jpeg'),
            'gallery'     => asset('images/templates/gallery.jpeg'),
            'mosque'      => asset('images/templates/mosque.jpeg'),
        ]);
    }

    /**
     * Gemini Vision AI Wall Perspective Detector (Backend fallback for live camera snapshots).
     */
    public function analyzeWall(Request $request)
    {
        $request->validate([
            'image' => 'required|string|max:6000000',
        ]);

        $apiKey = trim((string) config('services.gemini.key'));
        if ($apiKey === '') {
            return response()->json([
                'success' => false,
                'message' => 'Using instant local AI wall perspective detection.',
            ], 200);
        }

        $raw = $request->input('image');
        if (!preg_match('/^data:(image\/(?:jpeg|jpg|png|webp));base64,(.+)$/i', $raw, $m)) {
            return response()->json(['success' => false, 'message' => 'Invalid image data.'], 422);
        }

        $mimeType = strtolower($m[1]);
        $base64Data = $m[2];

        $prompt = <<<'PROMPT'
Look at this camera wall image and find the best open wall region to hang a framed calligraphy artwork.
Return ONLY valid JSON without markdown fences:
{
  "wall_found": true,
  "distance": "normal",
  "art_box": [
    {"x": 0.36, "y": 0.22},
    {"x": 0.64, "y": 0.22},
    {"x": 0.64, "y": 0.54},
    {"x": 0.36, "y": 0.54}
  ]
}
Rules:
- Coordinates x and y must be normalized between 0.0 and 1.0 in [top-left, top-right, bottom-right, bottom-left] order.
- Match the wall's perspective tilt if angled.
- Avoid windows, doors, and furniture.
- distance should be "far" (zoom out), "normal", or "close" (zoom in).
PROMPT;

        try {
            $http = Http::timeout(25)->withHeaders(['x-goog-api-key' => $apiKey]);
            $caBundle = $this->resolveCaBundle();
            $http = $caBundle ? $http->withOptions(['verify' => $caBundle]) : $http->withOptions(['verify' => false]);

            $response = $http->post(
                'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent',
                [
                    'contents' => [[
                        'parts' => [
                            ['text' => $prompt],
                            ['inline_data' => ['mime_type' => $mimeType, 'data' => $base64Data]],
                        ],
                    ]],
                    'generationConfig' => [
                        'temperature' => 0.1,
                        'responseMimeType' => 'application/json',
                    ],
                ]
            );

            if (!$response->successful()) {
                return response()->json(['success' => false, 'message' => 'Gemini returned HTTP ' . $response->status()], 200);
            }

            $text = (string) $response->json('candidates.0.content.parts.0.text', '');
            $text = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($text)) ?? $text;
            $parsed = json_decode($text, true);

            if (!is_array($parsed) || empty($parsed['art_box']) || count($parsed['art_box']) !== 4) {
                return response()->json(['success' => false, 'message' => 'Using local wall perspective fit.'], 200);
            }

            return response()->json([
                'success' => true,
                'source' => 'gemini',
                'data' => $parsed,
            ]);
        } catch (Throwable $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'Using local wall perspective fit.'], 200);
        }
    }

    private function getArtworkImageUrl(Artwork $artwork): ?string
    {
        if (!$artwork->image_url) {
            return null;
        }

        $path = $artwork->image_url;
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        $path = ltrim($path, '/');
        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }
        if (is_file(public_path($path))) {
            return asset($path);
        }

        return null;
    }

    private function resolveCaBundle(): ?string
    {
        foreach ([
            ini_get('curl.cainfo'),
            ini_get('openssl.cafile'),
            'D:/xampp/apache/bin/curl-ca-bundle.crt',
            'D:/xampp/php/extras/ssl/cacert.pem',
        ] as $path) {
            if (is_string($path) && $path !== '' && is_file($path)) {
                return $path;
            }
        }
        return null;
    }
}
