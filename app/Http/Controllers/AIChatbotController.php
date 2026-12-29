<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\ChatMessage;
use App\Models\InkAuraCustomOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class AIChatbotController extends Controller
{
    public function index()
    {
        $messages = ChatMessage::where('user_id', auth()->id())
            ->orderBy('created_at')
            ->get();

        return view('ai-studio.index', compact('messages'));
    }

    public function send(Request $request)
    {
        $request->validate(['message' => 'required|string|max:1000']);
        $userId = (int) auth()->id();
        $userMessage = trim((string) $request->input('message'));

        ChatMessage::create([
            'user_id' => $userId,
            'message' => $userMessage,
            'message_type' => 'user',
        ]);

        try {
            // 0. Analyze real Owner & Studio Artists' uploaded calligraphy styles, sizes, materials, and compositions
            $studioProfile = $this->analyzeStudioHandwritingProfile();

            // Check if this message is a style/handwriting refinement on the previous calligraphy design
            $isFollowUp = $this->isStyleOnlyFollowUp($userMessage);
            $effectiveContext = $userMessage;
            $previousUserPrompt = $isFollowUp ? $this->findPreviousCalligraphyPrompt($userId) : null;
            if ($previousUserPrompt !== null) {
                // Keep prior color/subject hints unless overridden in this message
                $effectiveContext = $previousUserPrompt . ' ' . $userMessage;
            }

            // 1. Check authoritative Quran / sacred calligraphy dictionary first (on current message or follow-up history)
            $knownSacred = $this->knownSacredCalligraphyFor($userMessage)
                ?? ($previousUserPrompt ? $this->knownSacredCalligraphyFor($previousUserPrompt) : null);

            if ($knownSacred !== null) {
                $preview = $this->buildDesignArray($knownSacred['text'], $userMessage, $studioProfile, $previousUserPrompt);
                $preview['language'] = $knownSacred['language'] ?? $preview['language'];
                $preview['image_url'] = $this->generatePreviewWithFallback($preview, $userId);

                $artistRef = $studioProfile['summary_label'];
                $reply = $this->isLikelyRomanUrdu($userMessage)
                    ? "{$knownSacred['title']} ko InkAura Owner aur Artists ki handwriting composition ({$artistRef}, {$preview['script']}, {$preview['ink_color']}) aur {$preview['background_color']} painting background ke sath tayyar kar diya hai!"
                    : "Crafted {$knownSacred['title']} in {$artistRef} handwritten composition ({$preview['script']}, {$preview['size']}) with {$preview['ink_color']} on a {$preview['background_color']}.";

                return $this->jsonReply($userId, $reply, true, $preview);
            }

            // 2. Ask Gemini AI first if key is configured
            $apiKey = trim((string) config('services.gemini.key'));
            $decoded = null;
            if ($apiKey !== '') {
                $decoded = $this->askGemini($apiKey, $userId, $studioProfile);
            }

            // 3. Secondary AI fallback (free Pollinations reasoning with studio composition context)
            if (!is_array($decoded)) {
                $decoded = $this->askPollinationsAi($effectiveContext, $studioProfile);
            }

            $wantsRtlScript = $this->wantsArabicOrUrduScript($effectiveContext);

            // 4. Process AI structured response cleanly
            if (is_array($decoded)) {
                $reply = trim((string) ($decoded['reply'] ?? ''));
                $preview = $decoded['preview'] ?? null;
                $previewReady = (bool) ($decoded['preview_ready'] ?? false);

                if ((!$previewReady || !is_array($preview) || trim((string) ($preview['text'] ?? '')) === '') && $this->isPreviewRequest($effectiveContext)) {
                    $cleanSubject = $this->extractCleanSubjectText($userMessage)
                        ?? ($previousUserPrompt ? $this->extractCleanSubjectText($previousUserPrompt) : null);
                    if ($cleanSubject !== null) {
                        $preview = $this->buildDesignArray($cleanSubject, $userMessage, $studioProfile, $previousUserPrompt);
                        $previewReady = true;
                    }
                }

                if ($previewReady && is_array($preview) && trim((string) ($preview['text'] ?? '')) !== '') {
                    $aiDrawText = trim((string) ($preview['text'] ?? ''));

                    // Never allow conversational instructions / studio meta words to be drawn literally on canvas
                    if ($this->isNoisyOrEchoedText($aiDrawText, $userMessage)) {
                        $cleaned = $this->extractCleanSubjectText($userMessage)
                            ?? ($previousUserPrompt ? $this->extractCleanSubjectText($previousUserPrompt) : null);
                        if ($cleaned !== null) {
                            $aiDrawText = $cleaned;
                        }
                    }

                    if ($wantsRtlScript && preg_match('~[\x{0600}-\x{06FF}]~u', $aiDrawText) !== 1) {
                        $aiDrawText = $this->transliterateToArabicOrUrdu(
                            $aiDrawText,
                            preg_match('~\burdu\b~iu', $effectiveContext) === 1
                        );
                    }

                    $merged = $this->buildDesignArray($aiDrawText, $userMessage, $studioProfile, $previousUserPrompt);
                    $merged['script'] = $preview['script'] ?? $merged['script'];
                    $merged['image_url'] = $this->generatePreviewWithFallback($merged, $userId);

                    if ($reply === '' || $this->isNoisyOrEchoedText($aiDrawText, $reply)) {
                        $reply = $this->isLikelyRomanUrdu($userMessage)
                            ? "\"{$aiDrawText}\" ko {$studioProfile['summary_label']} handwritten composition ({$merged['script']}, {$merged['size']}) aur {$merged['background_color']} ke sath tayyar kar diya hai!"
                            : "Created \"{$aiDrawText}\" using {$studioProfile['summary_label']} handwritten composition ({$merged['script']}, {$merged['size']}) with {$merged['ink_color']} on {$merged['background_color']}.";
                    }

                    return $this->jsonReply($userId, $reply, true, $merged);
                }

                if ($reply !== '') {
                    return $this->jsonReply($userId, $reply, false, null);
                }
            }

            // 5. Intelligent studio engine: extract clean subject + follow-up memory + Arabic/Urdu transliteration
            $extracted = $this->extractCleanSubjectText($userMessage)
                ?? ($previousUserPrompt ? $this->extractCleanSubjectText($previousUserPrompt) : null);

            if ($extracted !== null && ($this->isPreviewRequest($effectiveContext) || preg_match('~[\x{0600}-\x{06FF}]~u', $effectiveContext) === 1 || mb_strlen($extracted) <= 45)) {
                $drawText = $extracted;
                if ($wantsRtlScript && preg_match('~[\x{0600}-\x{06FF}]~u', $drawText) !== 1) {
                    $drawText = $this->transliterateToArabicOrUrdu(
                        $drawText,
                        preg_match('~\burdu\b~iu', $effectiveContext) === 1
                    );
                }

                $preview = $this->buildDesignArray($drawText, $userMessage, $studioProfile, $previousUserPrompt);
                $preview['image_url'] = $this->generatePreviewWithFallback($preview, $userId);

                $reply = $this->isLikelyRomanUrdu($userMessage)
                    ? "\"{$drawText}\" ko {$studioProfile['summary_label']} handwritten style ({$preview['script']}, {$preview['size']}) aur {$preview['background_color']} ke sath design kar diya hai!"
                    : "Created \"{$drawText}\" in {$studioProfile['summary_label']} handwritten style ({$preview['script']}, {$preview['size']}) with {$preview['ink_color']} on {$preview['background_color']}.";

                return $this->jsonReply($userId, $reply, true, $preview);
            }

            return $this->jsonReply(
                $userId,
                $this->isLikelyRomanUrdu($userMessage)
                    ? 'Assalam-o-Alaikum! Main Aura hoon. Batayein kaunsa naam, Quranic Ayat, ya shayari likhni hai aur kis colorful painting background aur ink color mein chahiye?'
                    : 'Assalam-o-Alaikum! I am Aura. Tell me the exact word, name, or Quranic verse you want crafted in InkAura Owner & Artists’ handwritten style along with your painting background & ink colors.',
                false,
                null
            );
        } catch (Throwable $e) {
            report($e);
            $studioProfile = $this->defaultStudioProfile();
            $fallbackSubject = $this->extractCleanSubjectText($userMessage) ?? 'بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ';
            if ($this->wantsArabicOrUrduScript($userMessage) && preg_match('~[\x{0600}-\x{06FF}]~u', $fallbackSubject) !== 1) {
                $fallbackSubject = $this->transliterateToArabicOrUrdu($fallbackSubject, preg_match('~\burdu\b~iu', $userMessage) === 1);
            }
            try {
                $preview = $this->buildDesignArray($fallbackSubject, $userMessage, $studioProfile);
                $preview['image_url'] = $this->generatePreviewWithFallback($preview, $userId);
                return $this->jsonReply(
                    $userId,
                    "Created calligraphy preview for \"{$fallbackSubject}\" on {$preview['background_color']}.",
                    true,
                    $preview
                );
            } catch (Throwable) {
                return $this->jsonReply(
                    $userId,
                    'Aura could not render right now. Please write the word, name, or verse clearly (for example: Create "Fatima" in Arabic on a colorful painting canvas).',
                    false,
                    null
                );
            }
        }
    }

    public function placeCustomOrder(Request $request)
    {
        $data = $request->validate([
            'design_text' => ['required', 'string', 'max:2000'],
            'language' => ['nullable', 'string', 'max:80'],
            'script' => ['nullable', 'string', 'max:100'],
            'ink_color' => ['nullable', 'string', 'max:100'],
            'background_color' => ['nullable', 'string', 'max:180'],
            'material' => ['nullable', 'string', 'max:80'],
            'size' => ['nullable', 'string', 'max:80'],
            'style' => ['nullable', 'string', 'max:500'],
            'generated_image_url' => ['nullable', 'string', 'max:2048'],
            'customer_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $order = InkAuraCustomOrder::create([
            'user_id' => auth()->id(),
            'design_text' => $data['design_text'],
            'rendered_text' => $data['design_text'],
            'language' => $data['language'] ?? 'Arabic',
            'script' => $data['script'] ?? 'Khat-e-Sulus',
            'ink_color' => $data['ink_color'] ?? 'Gold ink',
            'background_color' => $data['background_color'] ?? 'Colorful Hand-Painted Canvas',
            'material' => $data['material'] ?? 'Canvas',
            'size' => $data['size'] ?? '16 x 24 inches',
            'style' => $data['style'] ?? 'InkAura Owner & Artists Handmade Composition',
            'generated_image_url' => $data['generated_image_url'] ?? '',
            'customer_notes' => $data['customer_notes'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'message' => 'Your handmade calligraphy request #' . $order->id . ' has been sent to our Owner Artist!',
        ]);
    }

    /**
     * Inspect uploaded artworks from InkAura Owner (Farhat) & verified Artists
     * so AI Aura matches real handwriting scripts, sizes, materials, and compositions.
     */
    private function analyzeStudioHandwritingProfile(): array
    {
        $profile = $this->defaultStudioProfile();

        try {
            $artworks = Artwork::with('artist.user')
                ->whereIn('status', ['approved', 'pending'])
                ->latest()
                ->take(25)
                ->get();

            if ($artworks->isEmpty()) {
                return $profile;
            }

            $scripts = [];
            $sizes = [];
            $materials = [];
            $styles = [];
            $ownerCount = 0;

            foreach ($artworks as $art) {
                $role = $art->artist?->user?->role ?? '';
                $weight = in_array($role, ['owner_artist', 'admin'], true) ? 3 : 1;
                if ($weight > 1) {
                    $ownerCount++;
                }

                if (!empty($art->script)) {
                    $scripts[$art->script] = ($scripts[$art->script] ?? 0) + $weight;
                }
                if (!empty($art->size)) {
                    $sizes[$art->size] = ($sizes[$art->size] ?? 0) + $weight;
                }
                if (!empty($art->material)) {
                    $materials[$art->material] = ($materials[$art->material] ?? 0) + $weight;
                }
                if (!empty($art->style)) {
                    $styles[$art->style] = ($styles[$art->style] ?? 0) + $weight;
                }
            }

            arsort($scripts);
            arsort($sizes);
            arsort($materials);
            arsort($styles);

            $topScript = array_key_first($scripts) ?: $profile['script'];
            $topSize = array_key_first($sizes) ?: $profile['size'];
            $topMaterial = array_key_first($materials) ?: $profile['material'];
            $topStyle = array_key_first($styles) ?: $profile['style'];

            $profile['script'] = $topScript;
            $profile['size'] = $topSize;
            $profile['material'] = $topMaterial;
            $profile['style'] = "InkAura Handmade Brush ({$topStyle})";
            $profile['analyzed_count'] = $artworks->count();
            $profile['owner_count'] = $ownerCount;
            $profile['summary_label'] = $ownerCount > 0
                ? "InkAura Owner Studio ({$artworks->count()} analyzed artworks)"
                : "InkAura Artists' Studio ({$artworks->count()} artworks)";
        } catch (Throwable) {
            // DB unreachable during CLI isolation — use default profile cleanly
        }

        return $profile;
    }

    private function defaultStudioProfile(): array
    {
        return [
            'script' => 'Khat-e-Sulus',
            'size' => '16 x 24 inches',
            'material' => 'Canvas',
            'style' => 'InkAura Owner Handmade Brush Composition',
            'analyzed_count' => 0,
            'owner_count' => 0,
            'summary_label' => 'InkAura Owner & Artists Studio',
        ];
    }

    private function isStyleOnlyFollowUp(string $text): bool
    {
        // Only style/medium/owner-handwriting modification words and NO explicit quoted text
        if (preg_match('~["“\']~u', $text) === 1) {
            return false;
        }
        return $this->extractCleanSubjectText($text) === null
            && $this->knownSacredCalligraphyFor($text) === null;
    }

    private function findPreviousCalligraphyPrompt(int $userId): ?string
    {
        try {
            $history = ChatMessage::where('user_id', $userId)
                ->where('message_type', 'user')
                ->orderByDesc('id')
                ->skip(1)
                ->take(8)
                ->get();

            foreach ($history as $item) {
                $msg = trim((string) $item->message);
                if ($this->knownSacredCalligraphyFor($msg) !== null || $this->extractCleanSubjectText($msg) !== null) {
                    return $msg;
                }
            }
        } catch (Throwable) {
            // Ignore DB read issues
        }

        return null;
    }

    private function askGemini(string $apiKey, int $userId, array $studioProfile): ?array
    {
        $history = ChatMessage::where('user_id', $userId)
            ->orderByDesc('id')
            ->limit(10)
            ->get()
            ->reverse()
            ->values();

        $contents = [];
        foreach ($history as $item) {
            $role = $item->message_type === 'user' ? 'user' : 'model';
            $last = count($contents) - 1;
            if ($last >= 0 && $contents[$last]['role'] === $role) {
                $contents[$last]['parts'][0]['text'] .= "\n" . $item->message;
            } else {
                $contents[] = ['role' => $role, 'parts' => [['text' => $item->message]]];
            }
        }

        $systemPrompt = $this->aiSystemPrompt($studioProfile);
        $http = Http::timeout(18)->withHeaders(['x-goog-api-key' => $apiKey]);
        $caBundle = $this->resolveCaBundle();
        $http = $caBundle ? $http->withOptions(['verify' => $caBundle]) : $http->withOptions(['verify' => false]);

        foreach (['gemini-2.5-flash', 'gemini-2.0-flash'] as $model) {
            try {
                $response = $http->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                    [
                        'systemInstruction' => ['parts' => [['text' => $systemPrompt]]],
                        'contents' => $contents,
                        'generationConfig' => ['temperature' => 0.25, 'responseMimeType' => 'application/json'],
                    ]
                );

                if ($response->successful()) {
                    $aiText = $response->json('candidates.0.content.parts.0.text');
                    $decoded = is_string($aiText) ? $this->decodeJsonResponse($aiText) : null;
                    if (is_array($decoded)) {
                        return $decoded;
                    }
                }
            } catch (Throwable) {
                continue;
            }
        }

        return null;
    }

    private function askPollinationsAi(string $userMessage, array $studioProfile): ?array
    {
        try {
            $http = Http::timeout(8);
            $caBundle = $this->resolveCaBundle();
            $http = $caBundle ? $http->withOptions(['verify' => $caBundle]) : $http->withOptions(['verify' => false]);

            $res = $http->post('https://text.pollinations.ai/', [
                'messages' => [
                    ['role' => 'system', 'content' => $this->aiSystemPrompt($studioProfile)],
                    ['role' => 'user', 'content' => $userMessage],
                ],
                'model' => 'openai',
                'jsonMode' => true,
            ]);

            if ($res->successful()) {
                return $this->decodeJsonResponse($res->body());
            }
        } catch (Throwable) {
            // Network unreachable — fall back seamlessly to local engine
        }

        return null;
    }

    private function aiSystemPrompt(array $studioProfile): string
    {
        return <<<PROMPT
You are Aura, InkAura Studio's intelligent multilingual handmade calligraphy assistant.
Analyzed Studio Profile:
- Primary Script: {$studioProfile['script']}
- Preferred Canvas Size: {$studioProfile['size']}
- Medium: {$studioProfile['material']}
- Composition Style: {$studioProfile['style']}

Understand English, Urdu, Roman Urdu, and Arabic effortlessly. Reply warmly in the user's language.
CRITICAL RULES:
1. NEVER copy command, style, or meta words (such as "write", "name", "in arabic", "handmade form of inkaura owner handwritten", "painting background", "colorful", "blue ink") into "preview.text". Put ONLY the pure word/name/verse itself to be drawn.
2. When the user asks to refine handwriting or background of a previous request (e.g., "write in handmade form of inkaura owner handwritten"), keep the PREVIOUS subject (e.g., Ayat-ul-Kursi or user's name) cleanly!
3. Translate/transliterate any name or phrase into true Arabic/Urdu script when requested in Arabic or Urdu.
Return ONLY valid JSON:
{"reply":"...","preview_ready":true|false,"preview":null|{"text":"...","language":"Arabic|Urdu|English","script":"{$studioProfile['script']}","ink_color":"...","background_color":"...","material":"canvas|paper","size":"{$studioProfile['size']}","style":"..."}}
PROMPT;
    }

    private function generatePreviewWithFallback(array $design, int $userId): string
    {
        $comfyUrl = rtrim((string) config('services.comfyui.url', 'http://127.0.0.1:8188'), '/');

        try {
            $ping = Http::timeout(2)->get($comfyUrl . '/system_stats');
            if ($ping->successful()) {
                return $this->generateComfyUiPreview($design, $userId);
            }
        } catch (Throwable) {
            // ComfyUI offline — use ornate painterly brush SVG renderer below
        }

        $svg = $this->composeArtworkSvg(null, $design, 700, 700);
        $storagePath = 'ai-studio/' . $userId . '/' . Str::uuid() . '.svg';
        if (!Storage::disk('public')->put($storagePath, $svg)) {
            throw new RuntimeException('Could not save preview to public storage.');
        }

        return '/storage/' . $storagePath;
    }

    private function buildDesignArray(string $text, string $context, array $studioProfile, ?string $priorContext = null): array
    {
        $combinedColorCtx = trim(($priorContext ? $priorContext . ' ' : '') . $context);
        return [
            'text' => $text,
            'language' => $this->detectArtworkLanguage($text, $combinedColorCtx),
            'script' => $this->detectCalligraphyScript($context, $studioProfile['script'] ?? 'Khat-e-Sulus'),
            'ink_color' => $this->detectInkColor($combinedColorCtx),
            'background_color' => $this->detectBackgroundColor($combinedColorCtx),
            'material' => $this->detectMaterial($combinedColorCtx, $studioProfile['material'] ?? 'Canvas'),
            'size' => $this->detectSize($combinedColorCtx, $studioProfile['size'] ?? '16 x 24 inches'),
            'style' => $this->detectStyle($combinedColorCtx, $studioProfile['style'] ?? 'InkAura Owner Handmade Brush'),
        ];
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

    private function decodeJsonResponse(string $text): ?array
    {
        $text = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($text)) ?? trim($text);
        $value = json_decode($text, true);
        if (is_array($value)) return $value;
        $start = strpos($text, '{');
        $end = strrpos($text, '}');
        if ($start !== false && $end !== false && $end > $start) {
            $value = json_decode(substr($text, $start, $end - $start + 1), true);
            return is_array($value) ? $value : null;
        }
        return null;
    }

    private function isPreviewRequest(string $text): bool
    {
        return preg_match('~\b(create|generate|preview|design|image|artwork|calligraphy|write|show|make|draw|logo|poster|canvas|name|naam|likh|banao|bnado|bna|dikhao|tasveer|likho|chahiye|style|ink|painting|handmade|owner|artist|handwritten|gold|emerald|black|white|blue|pink|red|purple|colorful)\b~iu', $text) === 1;
    }

    private function wantsArabicOrUrduScript(string $text): bool
    {
        return preg_match('~\b(?:in|into|to|mein|main|mn|style|calligraphy|script)?\s*(?:arabic|urdu|arabi)\b~iu', $text) === 1;
    }

    private function isNoisyOrEchoedText(string $candidate, string $original): bool
    {
        $low = mb_strtolower(trim($candidate));
        if (in_array($low, ['in arabic', 'in urdu', 'in english', 'arabic', 'urdu', 'name', 'calligraphy', 'handmade', 'handwritten', 'owner'], true)) {
            return true;
        }
        if (preg_match('~^(?:in|on|with|for|mein|par|from|of)\s+~i', $low) === 1) {
            return true;
        }
        if (preg_match('~\b(?:handmade|handwritten|inkaura|owner|artists?|painting|background|form\s+of|same\s+form)\b~i', $low) === 1) {
            return true;
        }
        return mb_strtolower($candidate) === mb_strtolower($original) && str_word_count($candidate) > 4;
    }

    private function knownSacredCalligraphyFor(string $text): ?array
    {
        $catalog = [
            ['~\bayat[\s-]*(?:(?:ul|al)[\s-]*)?kursi\b|\b2\s*[:/.\-]\s*255\b|آية\s*الكرسي~iu', 'Ayat-ul-Kursi', 'ٱللَّهُ لَآ إِلَٰهَ إِلَّا هُوَ ٱلۡحَيُّ ٱلۡقَيُّومُۚ لَا تَأۡخُذُهُۥ سِنَةٞ وَلَا نَوۡمٞۚ لَّهُۥ مَا فِي ٱلسَّمَٰوَٰتِ وَمَا فِي ٱلۡأَرۡضِۗ مَن ذَا ٱلَّذِي يَشۡفَعُ عِندَهُۥٓ إِلَّا بِإِذۡنِهِۦۚ يَعۡلَمُ مَا بَيۡنَ أَيۡدِيهِمۡ وَمَا خَلۡفَهُمۡۖ وَلَا يُحِيطُونَ بِشَيۡءٖ مِّنۡ عِلۡمِهِۦٓ إِلَّا بِمَا شَآءَۚ وَسِعَ كُرۡسِيُّهُ ٱلسَّمَٰوَٰتِ وَٱلۡأَرۡضَۖ وَلَا يَـُٔودُهُۥ حِفۡظُهُمَاۚ وَهُوَ ٱلْعَلِيُّ ٱلْعَظِيمُ ۝٢٥٥', 'Arabic'],
            ['~\bbismillah\b|بِسْمِ\s*اللّٰ?هِ~iu', 'Bismillah-ir-Rahman-ir-Rahim', 'بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ', 'Arabic'],
            ['~\b(?:alhamdulillah|alhamdolillah|shukar)\b~iu', 'Alhamdulillah', 'الْحَمْدُ لِلّٰهِ رَبِّ الْعَالَمِينَ', 'Arabic'],
            ['~\bsubhan\s*allah\b~iu', 'SubhanAllah', 'سُبْحَانَ اللّٰهِ وَبِحَمْدِهِ', 'Arabic'],
            ['~\ballahu\s*akbar\b~iu', 'Allahu Akbar', 'اَللّٰهُ أَكْبَرُ', 'Arabic'],
            ['~\bmasha\s*allah\b~iu', 'MashaAllah', 'مَا شَاءَ اللّٰهُ لَا قُوَّةَ إِلَّا بِاللّٰهِ', 'Arabic'],
            ['~\binsha\s*allah\b~iu', 'InshaAllah', 'إِنْ شَاءَ اللّٰهُ', 'Arabic'],
            ['~\b(?:kalma|kalima|la\s*ilaha|tauheed)\b~iu', 'Kalima Tayyiba', 'لَا إِلٰهَ إِلَّا اللّٰهُ مُحَمَّدٌ رَّسُولُ اللّٰهِ', 'Arabic'],
            ['~\bya\s*allah\b~iu', 'Ya Allah', 'يَا اللّٰهُ', 'Arabic'],
            ['~\b(?:ya\s*muhammad|durood|sallallahu|nabi|muhammad)\b~iu', 'Muhammad (SAW)', 'مُحَمَّدٌ رَسُولُ اللّٰهِ ﷺ', 'Arabic'],
            ['~\b(?:wa\s*kafa|wakeela|hasbunallah)\b~iu', 'Wa Kafa Billahi Wakeela', 'وَكَفَىٰ بِاللّٰهِ وَكِيلًا', 'Arabic'],
            ['~\bfabi[\s-]*ayyi\b~iu', 'Fabi-ayyi ala-i Rabbikuma', 'فَبِأَيِّ آلَاءِ رَبِّكُمَا تُكَذِّبَانِ', 'Arabic'],
            ['~\b(?:surah\s*ikhlas|qul\s*huwallah)\b~iu', 'Surah Al-Ikhlas', 'قُلْ هُوَ اللّٰهُ أَحَدٌ ۝ اللّٰهُ الصَّمَدُ', 'Arabic'],
            ['~\brabbi\s*zidni\s*ilma\b~iu', 'Rabbi Zidni Ilma', 'رَبِّ زِدْنِي عِلْمًا', 'Arabic'],
            ['~\bassalam[\s-]*o?[\s-]*alaikum\b~iu', 'Assalamu Alaikum', 'السَّلَامُ عَلَيْكُمْ', 'Arabic'],
            ['~\b(?:sabr|patience)\b~iu', 'Sabr-e-Jameel', 'صَبْرٌ جَمِيلٌ', 'Arabic'],
            ['~\b(?:shukr|gratitude|thankful)\b~iu', 'Shukr', 'شُكْرٌ لِلّٰهِ', 'Arabic'],
            ['~\b(?:barakah|blessing|barkat)\b~iu', 'Barakah', 'بَرَكَةٌ مِّنَ اللّٰهِ', 'Arabic'],
            ['~\ballah\b~iu', 'Allah Jal-Jalaluhu', 'اللّٰهُ جَلَّ جَلَالُهُ', 'Arabic'],
        ];

        foreach ($catalog as [$regex, $title, $arabic, $lang]) {
            if (preg_match($regex, $text) === 1) {
                return ['title' => $title, 'text' => $arabic, 'language' => $lang];
            }
        }
        return null;
    }

    private function extractCleanSubjectText(string $message): ?string
    {
        // 1. Explicit quoted text always wins
        if (preg_match('~["“\'](.{1,180}?)["”\']~us', $message, $m) === 1) {
            $quoted = trim($m[1]);
            if ($quoted !== '') return $quoted;
        }

        // 2. Inline Arabic / Urdu Unicode text
        if (preg_match('~([\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}][\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}\s،۔۝ﷺ]*[\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}ﷺ])~u', $message, $m) === 1) {
            return trim($m[1]);
        }

        // 3a. "name/naam (is/:) <Subject>" e.g. "Create the exact name Farhat in bright gold ink..."
        if (preg_match('~\b(?:name|naam|text|quote|word)\s+(?:(?:is|called|hai|:|=)\s+)?([\p{L}\p{M}][\p{L}\p{M}\p{N}\s\'-]{1,45}?)(?=\s+(?:in|into|with|on|for|par|mein|mn|colour|color|gold|black|white|emerald|blue|pink|red|purple|script|style|painting|handmade|handwritten)\b|[,;.!?]|$)~iu', $message, $m) === 1) {
            $cand = trim($m[1]);
            $firstWord = strtolower(strtok($cand, " \t\n\r") ?: '');
            if ($cand !== '' && !in_array($firstWord, ['in', 'into', 'on', 'with', 'for', 'of', 'to', 'by', 'mein', 'main', 'mn', 'par', 'arabic', 'arabi', 'urdu', 'english', 'gold', 'emerald', 'black', 'white', 'handmade', 'handwritten', 'owner', 'artist'], true)) {
                return ucwords($cand);
            }
        }

        // 3b. "<Subject> name/naam" e.g. "write fatima name in arabic" -> "Fatima"
        if (preg_match('~\b(?:write|create|generate|make|draw|design|likho|banao|show)?\s*([\p{L}\p{M}][\p{L}\p{M}\s\'-]{1,40}?)\s+(?:ka\s+naam|ki\s+calligraphy|name|naam)\b~iu', $message, $m) === 1) {
            $cand = preg_replace('~^(?:the|my|your|a|an|this|that|custom|exact|only|just)\s+~i', '', trim($m[1])) ?? trim($m[1]);
            $cand = trim($cand);
            if ($cand !== '' && !in_array(strtolower($cand), ['the', 'my', 'your', 'a', 'an', 'this', 'that', 'custom', 'exact', 'in', 'with', 'on', 'for'], true)) {
                return ucwords($cand);
            }
        }

        // 4. Strip conversational commands, studio/owner/artist meta words, colors, painting & style terms cleanly
        $stripped = preg_replace(
            '~\b(?:please|kindly|can you|could you|i want|mujhy|mujhe|mujhko|mere|meri|mera|create|generate|make|draw|write|show|preview|design|name|naam|text|quote|word|likh|likho|likhdo|likhwana|banao|bnado|bna|dikhao|krdo|karo|kardo|kar|do|dena|dein|chahiye|wali|wale|mein|main|mn|par|pe|py|k|ke|ki|ka|ko|se|say|for|the|a|an|in|into|on|with|using|and|aur|is|this|that|of|from|same|like|exact|form|version|analyze|analysis|composition|handmade|handwritten|handwriting|hand|painted|painting|watercolor|acrylic|brush|qalam|strokes|artist|artists|owner|inkaura|studio|deep|dark|light|bright|rich|royal|colour|color|colors|colours|ink|letters|lettering|font|script|style|calligraphy|arabic|arabi|urdu|english|khat-e-sulus|thuluth|nastaliq|naskh|modern|luxury|gold|golden|silver|white|ivory|black|obsidian|emerald|green|blue|navy|red|ruby|rose|purple|pink|bronze|teal|turquoise|colorful|colourful|multicolor|canvas|paper|background|bg|wallpaper|image|tasveer|pic|artwork|piece)\b~iu',
            ' ',
            $message
        );
        $stripped = trim(preg_replace('~\s+~', ' ', (string) $stripped));
        $stripped = trim($stripped, " \t\n\r\0\x0B.,;:!?-_");

        if ($stripped !== '' && mb_strlen($stripped) >= 2 && mb_strlen($stripped) <= 60) {
            return ucwords($stripped);
        }

        return null;
    }

    private function transliterateToArabicOrUrdu(string $input, bool $isUrdu = false): string
    {
        $dictionary = [
            'fatima' => 'فَاطِمَة',
            'fatimah' => 'فَاطِمَة',
            'farhat' => 'فَرْحَت',
            'romana' => 'رُومَانَة',
            'ayesha' => 'عَائِشَة',
            'aisha' => 'عَائِشَة',
            'zainab' => 'زَيْنَب',
            'zara' => 'زَارَا',
            'mina' => 'مِينَا',
            'hina' => 'حِنَا',
            'sana' => 'ثَنَاء',
            'amina' => 'آمِنَة',
            'amna' => 'آمِنَة',
            'khadija' => 'خَدِيجَة',
            'maryam' => 'مَرْيَم',
            'mariam' => 'مَرْيَم',
            'iqra' => 'إِقْرَأ',
            'hira' => 'حِرَا',
            'laiba' => 'لَائِبَة',
            'maham' => 'مَاهَم',
            'sadia' => 'سَعْدِيَة',
            'nadia' => 'نَادِيَة',
            'rabia' => 'رَابِعَة',
            'kiran' => 'كِرَن',
            'sehar' => 'سَحَر',
            'mahira' => 'مَاهِرَة',
            'alizeh' => 'عَلِيزَہ',
            'alia' => 'عَالِيَة',
            'noor' => 'نُور',
            'hoor' => 'حُور',
            'dua' => 'دُعَاء',
            'haya' => 'حَيَاء',
            'ali' => 'عَلِي',
            'ahmed' => 'أَحْمَد',
            'ahmad' => 'أَحْمَد',
            'muhammad' => 'مُحَمَّد',
            'mohammad' => 'مُحَمَّد',
            'omar' => 'عُمَر',
            'umar' => 'عُمَر',
            'usman' => 'عُثْمَان',
            'hassan' => 'حَسَن',
            'hasan' => 'حَسَن',
            'hussain' => 'حُسَيْن',
            'husain' => 'حُسَيْن',
            'bilal' => 'بِلَال',
            'hamza' => 'حَمْزَة',
            'saad' => 'سَعْد',
            'zaid' => 'زَيْد',
            'ibrahim' => 'إِبْرَاهِيم',
            'ismail' => 'إِسْمَاعِيل',
            'yusuf' => 'يُوسُف',
            'yousaf' => 'يُوسُف',
            'imran' => 'عِمْرَان',
            'salman' => 'سَلْمَان',
            'faisal' => 'فَيْصَل',
            'tariq' => 'طَارِق',
            'farooq' => 'فَارُوق',
            'khalid' => 'خَالِد',
            'kamran' => 'كَامْرَان',
            'junaid' => 'جُنَيْد',
            'shahid' => 'شَاهِد',
            'waseem' => 'وَسِيم',
            'nadeem' => 'نَدِيم',
            'asif' => 'آصِف',
            'rehman' => 'رَحْمٰن',
            'rahman' => 'رَحْمٰن',
            'rahim' => 'رَحِيم',
            'kareem' => 'كَرِيم',
            'karim' => 'كَرِيم',
            'malik' => 'مَالِك',
            'shabeer' => 'شَبِّير',
            'shabbir' => 'شَبِّير',
            'love' => $isUrdu ? 'مُحَبَّت' : 'حُبّ',
            'mohabbat' => 'مُحَبَّت',
            'ishq' => 'عِشْق',
            'peace' => 'سَلَام',
            'hope' => 'أَمَل',
            'faith' => 'إِيمَان',
            'iman' => 'إِيمَان',
            'imaan' => 'إِيمَان',
            'shifa' => 'شِفَاء',
            'barkat' => 'بَرَكَة',
            'pakistan' => 'پَاكِسْتَان',
            'home' => 'بَيْت',
            'inkaura' => 'إِنْكْ أَوْرَا',
        ];

        $words = preg_split('~\s+~u', trim($input), -1, PREG_SPLIT_NO_EMPTY) ?: [$input];
        $mapped = [];

        foreach ($words as $rawWord) {
            $key = strtolower(preg_replace('~[^a-zA-Z]~', '', $rawWord));
            if ($key !== '' && isset($dictionary[$key])) {
                $mapped[] = $dictionary[$key];
                continue;
            }
            $mapped[] = $this->phoneticLatinToArabic($key !== '' ? $key : $rawWord, $isUrdu);
        }

        return implode(' ', $mapped);
    }

    private function phoneticLatinToArabic(string $word, bool $isUrdu = false): string
    {
        $w = strtolower($word);
        if ($w === '') return $word;

        $w = preg_replace('~^aa~', 'آ', $w);
        $w = preg_replace('~^[ae]~', 'ا', $w);
        $w = preg_replace('~^[ou]~', 'او', $w);
        $w = preg_replace('~^i~', 'إ', $w);

        $digraphs = [
            'kh' => 'خ', 'gh' => 'غ', 'sh' => 'ش', 'ch' => ($isUrdu ? 'چ' : 'تش'),
            'th' => 'ث', 'dh' => 'ذ', 'zh' => 'ژ', 'ph' => 'ف',
            'aa' => 'ا', 'ee' => 'ي', 'ii' => 'ي', 'oo' => 'و', 'uu' => 'و',
            'ou' => 'و', 'au' => 'و', 'ai' => 'ي', 'ay' => 'ي',
        ];
        $w = strtr($w, $digraphs);

        $w = preg_replace('~ah$~', 'ة', $w);
        $w = preg_replace('~a$~', 'ا', $w);
        $w = preg_replace('~[iy]$~', 'ي', $w);
        $w = preg_replace('~e$~', ($isUrdu ? 'ے' : 'ه'), $w);

        $singles = [
            'a' => '', 'e' => '', 'i' => 'ي', 'o' => 'و', 'u' => 'و',
            'b' => 'ب', 'c' => 'ك', 'd' => 'د', 'f' => 'ف', 'g' => ($isUrdu ? 'گ' : 'ج'),
            'h' => 'ه', 'j' => 'ج', 'k' => 'ك', 'l' => 'ل', 'm' => 'م',
            'n' => 'ن', 'p' => ($isUrdu ? 'پ' : 'ب'), 'q' => 'ق', 'r' => 'ر', 's' => 'س',
            't' => 'ت', 'v' => 'ف', 'w' => 'و', 'x' => 'كس', 'y' => 'ي', 'z' => 'ز',
        ];

        $out = strtr($w, $singles);
        return $out !== '' ? $out : $word;
    }

    private function detectCalligraphyScript(string $text, string $fallback = 'Khat-e-Sulus'): string
    {
        if (preg_match('~khat\s*[- ]?\s*e\s*[- ]?\s*sulus|thuluth|sulus~iu', $text) === 1) return 'Khat-e-Sulus';
        if (preg_match('~nastaliq~iu', $text) === 1) return 'Nastaliq';
        if (preg_match('~naskh~iu', $text) === 1) return 'Naskh';
        if (preg_match('~diwani~iu', $text) === 1) return 'Diwani';
        return $fallback ?: 'Khat-e-Sulus';
    }

    private function detectInkColor(string $text): string
    {
        if (preg_match('~\b(silver|white|blue|red|green|purple|pink|black|gold(?:en)?|bronze|emerald|turquoise|teal)\s+(?:metallic\s+)?(?:ink|letters|lettering|strokes|calligraphy|color|colour)\b~iu', $text, $m) === 1) {
            return trim($m[1]) . ' ink';
        }
        if (preg_match('~\b(?:in|with|ink|lettering|strokes|calligraphy)\s+(gold(?:en)?|silver|white|blue|red|green|purple|pink|black|bronze|emerald|turquoise|teal)\b~iu', $text, $m) === 1) {
            return trim($m[1]) . ' ink';
        }
        return 'bright metallic gold ink';
    }

    private function detectBackgroundColor(string $text): string
    {
        if (preg_match('~\b(colorful|colourful|multicolor|rainbow)\b~iu', $text) === 1) {
            return 'colorful painterly canvas';
        }
        if (preg_match('~\b(emerald|green|navy|blue|black|obsidian|white|ivory|cream|beige|burgundy|purple|pink|rose|red|ruby|teal|turquoise)\b~iu', $text, $m) === 1) {
            $col = strtolower($m[1]);
            $isPainting = preg_match('~\bpainting|painted|watercolor|acrylic|brush\b~iu', $text) === 1;
            return $col . ($isPainting ? ' painterly canvas' : ' luxury canvas');
        }
        if (preg_match('~\bpainting|painted|watercolor|acrylic\b~iu', $text) === 1) {
            return 'colorful painterly canvas';
        }
        return 'emerald and gold painterly canvas';
    }

    private function detectMaterial(string $text, string $fallback = 'canvas'): string
    {
        return preg_match('~\bpaper\b~iu', $text) === 1 ? 'paper' : strtolower($fallback ?: 'canvas');
    }

    private function detectSize(string $text, string $fallback = '16 x 24 inches'): string
    {
        if (preg_match('~\b(\d+\s*[x×]\s*\d+(?:\s*inches?)?)\b~iu', $text, $m) === 1) {
            return trim($m[1]);
        }
        return $fallback;
    }

    private function detectStyle(string $text, string $fallback = 'InkAura Owner Handmade Brush'): string
    {
        foreach (['handmade', 'handwritten', 'painting', 'minimalist', 'modern', 'traditional', 'luxury', 'vintage', 'floral', 'geometric', 'ornate'] as $style) {
            if (stripos($text, $style) !== false) return ucfirst($style) . ' Studio Composition';
        }
        return $fallback;
    }

    private function detectArtworkLanguage(string $artworkText, string $request): string
    {
        if (preg_match('~[\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}]~u', $artworkText) === 1) {
            return preg_match('~\burdu\b~iu', $request) === 1 ? 'Urdu' : 'Arabic';
        }
        if (preg_match('~\burdu\b~iu', $request) === 1) return 'Urdu';
        if (preg_match('~\barabic|arabi\b~iu', $request) === 1) return 'Arabic';
        return 'English';
    }

    private function isLikelyRomanUrdu(string $text): bool
    {
        return preg_match('~\b(chahiye|likhwana|banao|dikhao|krdo|kardo|kar|mein|mn|mera|meri|aap|hai|hy|nahi|nh|rang|tasveer|acha|btao|kaisy|bnana|likho)\b~iu', $text) === 1;
    }

    private function generateComfyUiPreview(array $design, int $userId): string
    {
        @set_time_limit(180);
        $baseUrl = rtrim((string) config('services.comfyui.url', 'http://127.0.0.1:8188'), '/');
        $checkpoint = (string) config('services.comfyui.checkpoint', 'v1-5-pruned-emaonly.safetensors');
        $uuid = (string) Str::uuid();
        $positivePrompt = 'Fine-art painterly ' . ($design['background_color'] ?? 'colorful emerald') . ' textured ' . ($design['material'] ?? 'canvas') . ', gold leaf accents, clean center, no text.';
        $negativePrompt = 'text, letters, words, blurry, watermark, people';

        $workflow = [
            '1' => ['class_type' => 'CheckpointLoaderSimple', 'inputs' => ['ckpt_name' => $checkpoint]],
            '2' => ['class_type' => 'CLIPTextEncode', 'inputs' => ['text' => $positivePrompt, 'clip' => ['1', 1]]],
            '3' => ['class_type' => 'CLIPTextEncode', 'inputs' => ['text' => $negativePrompt, 'clip' => ['1', 1]]],
            '4' => ['class_type' => 'EmptyLatentImage', 'inputs' => ['width' => 512, 'height' => 512, 'batch_size' => 1]],
            '5' => ['class_type' => 'KSampler', 'inputs' => ['seed' => random_int(1, 2147483646), 'steps' => 18, 'cfg' => 7.0, 'sampler_name' => 'euler', 'scheduler' => 'simple', 'denoise' => 1.0, 'model' => ['1', 0], 'positive' => ['2', 0], 'negative' => ['3', 0], 'latent_image' => ['4', 0]]],
            '6' => ['class_type' => 'VAEDecode', 'inputs' => ['samples' => ['5', 0], 'vae' => ['1', 2]]],
            '7' => ['class_type' => 'SaveImage', 'inputs' => ['filename_prefix' => 'inkaura/' . $userId . '/' . $uuid, 'images' => ['6', 0]]],
        ];

        $queueResponse = Http::timeout(15)->post($baseUrl . '/prompt', ['prompt' => $workflow]);
        if (!$queueResponse->successful()) throw new RuntimeException('ComfyUI refused prompt.');
        $promptId = (string) $queueResponse->json('prompt_id');

        $imageInfo = null;
        $deadline = time() + 120;
        do {
            usleep(800000);
            $history = Http::timeout(8)->get($baseUrl . '/history/' . rawurlencode($promptId))->json($promptId);
            if (!empty($history['outputs']['7']['images'][0])) {
                $imageInfo = $history['outputs']['7']['images'][0];
                break;
            }
        } while (time() < $deadline);

        if (!$imageInfo) throw new RuntimeException('ComfyUI timed out.');
        $view = Http::timeout(20)->get($baseUrl . '/view', [
            'filename' => $imageInfo['filename'],
            'subfolder' => $imageInfo['subfolder'] ?? '',
            'type' => $imageInfo['type'] ?? 'output',
        ]);

        $svg = $this->composeArtworkSvg($view->body(), $design, 700, 700);
        $storagePath = 'ai-studio/' . $userId . '/' . $uuid . '.svg';
        Storage::disk('public')->put($storagePath, $svg);
        return '/storage/' . $storagePath;
    }

    private function visualLength(string $text): int
    {
        $baseOnly = preg_replace('~[\x{064B}-\x{065F}\x{0670}\x{06D6}-\x{06ED}\x{200C}-\x{200F}]~u', '', $text) ?? $text;
        return max(1, mb_strlen($baseOnly, 'UTF-8'));
    }

    private function composeArtworkSvg(?string $backgroundBytes, array $design, int $w = 700, int $h = 700): string
    {
        $text = trim((string) ($design['text'] ?? 'InkAura'));
        $isRtl = preg_match('~[\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}]~u', $text) === 1;
        $visualTotal = $this->visualLength($text);

        $maxVisualChars = $isRtl ? ($visualTotal > 90 ? 34 : 24) : 20;
        $words = preg_split('~\s+~u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [$text];
        $lines = [];
        $line = '';
        foreach ($words as $word) {
            $cand = $line === '' ? $word : $line . ' ' . $word;
            if ($line !== '' && $this->visualLength($cand) > $maxVisualChars) {
                $lines[] = $line;
                $line = $word;
            } else {
                $line = $cand;
            }
        }
        if ($line !== '') $lines[] = $line;

        $maxLineVisual = max(array_map(fn ($l) => $this->visualLength($l), $lines));
        $availW = $w - 140;
        $availH = $h - 205;
        $charFactor = $isRtl ? 0.56 : 0.62;
        $byWidth = floor($availW / ($maxLineVisual * $charFactor));
        $byHeight = floor($availH / (count($lines) * ($isRtl ? 1.48 : 1.3)));
        $fontSize = (int) max(20, min(96, $byWidth, $byHeight));
        $lineH = (int) round($fontSize * ($isRtl ? 1.48 : 1.25));

        $totalBlockH = count($lines) * $lineH;
        $centerX = (int) ($w / 2);
        $centerY = (int) ($h / 2);
        $topPad = ($h - $totalBlockH) / 2;
        $startY = (int) round(max(108, $topPad) + $fontSize * 0.80);

        $tspans = '';
        foreach ($lines as $idx => $l) {
            $tspans .= '<tspan x="' . $centerX . '" dy="' . ($idx === 0 ? 0 : $lineH) . '">' . htmlspecialchars($l, ENT_QUOTES | ENT_XML1, 'UTF-8') . '</tspan>';
        }

        // Rich multi-pigment painting palette selection
        $bgLower = strtolower((string) ($design['background_color'] ?? 'emerald'));
        [$bg1, $bg2, $wash1, $wash2, $wash3] = match (true) {
            str_contains($bgLower, 'white') || str_contains($bgLower, 'ivory') || str_contains($bgLower, 'cream') => ['#faf6ec', '#eadcc4', '#e2c07d', '#c7d2fe', '#99f6e4'],
            str_contains($bgLower, 'blue') || str_contains($bgLower, 'navy') || str_contains($bgLower, 'teal') => ['#06132b', '#0f3675', '#2563eb', '#06b6d4', '#f59e0b'],
            str_contains($bgLower, 'red') || str_contains($bgLower, 'ruby') || str_contains($bgLower, 'burgundy') => ['#23080e', '#581122', '#dc2626', '#f59e0b', '#7c2d12'],
            str_contains($bgLower, 'purple') || str_contains($bgLower, 'pink') || str_contains($bgLower, 'rose') => ['#1a0b2e', '#4c1468', '#ec4899', '#8b5cf6', '#fbbf24'],
            str_contains($bgLower, 'black') || str_contains($bgLower, 'obsidian') => ['#07090b', '#141915', '#0d5e46', '#d97706', '#1e3a8a'],
            str_contains($bgLower, 'colorful') || str_contains($bgLower, 'multicolor') => ['#0a1d2e', '#103b31', '#06b6d4', '#ec4899', '#f59e0b'],
            default => ['#051c14', '#0b3c2d', '#10b981', '#0ea5e9', '#f59e0b'],
        };

        $inkLower = strtolower((string) ($design['ink_color'] ?? 'gold'));
        [$inkLight, $inkMid, $inkDark] = match (true) {
            str_contains($inkLower, 'black') => ['#3f3f46', '#18181b', '#09090b'],
            str_contains($inkLower, 'blue') => ['#bae6fd', '#38bdf8', '#1d4ed8'],
            str_contains($inkLower, 'green') || str_contains($inkLower, 'emerald') => ['#a7f3d0', '#10b981', '#047857'],
            str_contains($inkLower, 'red') => ['#fecaca', '#ef4444', '#b91c1c'],
            str_contains($inkLower, 'pink') || str_contains($inkLower, 'purple') => ['#fbcfe8', '#ec4899', '#9333ea'],
            str_contains($inkLower, 'silver') || str_contains($inkLower, 'white') => ['#ffffff', '#f1f5f9', '#cbd5e1'],
            default => ['#fff4c2', '#f0c563', '#b88228'],
        };

        // Layered hand-painted brushstrokes + painterly texture backdrop
        $bgLayer = $backgroundBytes
            ? '<image x="0" y="0" width="' . $w . '" height="' . $h . '" preserveAspectRatio="xMidYMid slice" href="data:image/png;base64,' . base64_encode($backgroundBytes) . '"/>'
            : '<rect x="0" y="0" width="' . $w . '" height="' . $h . '" fill="url(#canvasBg)"/>'
              . '<g filter="url(#painterlyTexture)" opacity="0.86">'
              . '<circle cx="135" cy="145" r="245" fill="' . $wash1 . '" opacity="0.34"/>'
              . '<circle cx="' . ($w - 125) . '" cy="185" r="215" fill="' . $wash2 . '" opacity="0.30"/>'
              . '<circle cx="' . ($w - 140) . '" cy="' . ($h - 145) . '" r="260" fill="' . $wash3 . '" opacity="0.28"/>'
              . '<path d="M-20,170 C180,85 490,260 720,130 L720,300 C480,390 190,220 -20,320 Z" fill="' . $wash1 . '" opacity="0.22"/>'
              . '<path d="M-20,450 C200,360 470,560 720,410 L720,580 C470,660 190,480 -20,590 Z" fill="' . $wash2 . '" opacity="0.20"/>'
              . '</g>'
              . '<circle cx="' . $centerX . '" cy="' . $centerY . '" r="250" fill="none" stroke="' . $inkMid . '" stroke-width="1" stroke-opacity="0.26" stroke-dasharray="6 6"/>'
              . '<rect x="' . ($centerX - 165) . '" y="' . ($centerY - 165) . '" width="330" height="330" fill="none" stroke="' . $inkMid . '" stroke-width="0.8" stroke-opacity="0.18" transform="rotate(45 ' . $centerX . ' ' . $centerY . ')"/>';

        $fontFamily = $isRtl
            ? "'Traditional Arabic', 'Arabic Typesetting', 'Sakkal Majalla', 'Amiri', serif"
            : "'Brush Script MT', 'Cormorant Garamond', Georgia, serif";
        $dirAttr = $isRtl ? 'direction="rtl" unicode-bidi="plaintext"' : 'direction="ltr"';
        $subTextFill = str_contains($bg1, '#fa') ? '#6b6456' : '#f0e2c0';

        // Corner arabesque accents + handwritten ink ornament strokes
        return '<?xml version="1.0" encoding="UTF-8"?>'
            . '<svg xmlns="http://www.w3.org/2000/svg" width="' . $w . '" height="' . $h . '" viewBox="0 0 ' . $w . ' ' . $h . '">'
            . '<defs>'
            . '<linearGradient id="canvasBg" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="' . $bg1 . '"/><stop offset="50%" stop-color="' . $bg2 . '"/><stop offset="100%" stop-color="' . $bg1 . '"/></linearGradient>'
            . '<linearGradient id="inkGrad" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="' . $inkLight . '"/><stop offset="50%" stop-color="' . $inkMid . '"/><stop offset="100%" stop-color="' . $inkDark . '"/></linearGradient>'
            . '<filter id="painterlyTexture" x="-10%" y="-10%" width="120%" height="120%"><feTurbulence type="fractalNoise" baseFrequency="0.015" numOctaves="3" result="noise"/><feDisplacementMap in="SourceGraphic" in2="noise" scale="28"/></filter>'
            . '<filter id="handwrittenQalam" x="-15%" y="-15%" width="130%" height="130%">'
            . '<feTurbulence type="fractalNoise" baseFrequency="0.06" numOctaves="2" result="inkGrain"/>'
            . '<feDisplacementMap in="SourceGraphic" in2="inkGrain" scale="1.6" result="brushed"/>'
            . '<feDropShadow in="brushed" dx="0" dy="5" stdDeviation="6" flood-color="#000000" flood-opacity="0.62"/>'
            . '</filter>'
            . '</defs>'
            . $bgLayer
            . '<rect x="22" y="22" width="' . ($w - 44) . '" height="' . ($h - 44) . '" rx="12" fill="none" stroke="' . $inkMid . '" stroke-width="2.2" stroke-opacity="0.86"/>'
            . '<rect x="34" y="34" width="' . ($w - 68) . '" height="' . ($h - 68) . '" rx="8" fill="none" stroke="' . $inkMid . '" stroke-width="0.9" stroke-opacity="0.52"/>'
            . '<circle cx="54" cy="54" r="6" fill="' . $inkMid . '" opacity="0.65"/><circle cx="' . ($w - 54) . '" cy="54" r="6" fill="' . $inkMid . '" opacity="0.65"/>'
            . '<circle cx="54" cy="' . ($h - 54) . '" r="6" fill="' . $inkMid . '" opacity="0.65"/><circle cx="' . ($w - 54) . '" cy="' . ($h - 54) . '" r="6" fill="' . $inkMid . '" opacity="0.65"/>'
            . '<text x="' . $centerX . '" y="76" text-anchor="middle" font-family="Georgia, serif" font-size="13" fill="' . $inkMid . '" opacity="0.82">✦ ❖ ✦</text>'
            . '<text x="' . $centerX . '" y="' . $startY . '" text-anchor="middle" ' . $dirAttr . ' font-family="' . htmlspecialchars($fontFamily, ENT_QUOTES | ENT_XML1, 'UTF-8') . '" font-size="' . $fontSize . '" font-weight="700" fill="url(#inkGrad)" filter="url(#handwrittenQalam)">' . $tspans . '</text>'
            . '<text x="' . $centerX . '" y="' . ($h - 46) . '" text-anchor="middle" font-family="Arial, sans-serif" font-size="10.5" letter-spacing="3.2" fill="' . $subTextFill . '">INKAURA HANDMADE • ' . strtoupper(htmlspecialchars((string) ($design['script'] ?? 'CALLIGRAPHY'), ENT_QUOTES | ENT_XML1, 'UTF-8')) . '</text>'
            . '</svg>';
    }

    private function jsonReply(int $userId, string $message, bool $previewReady, ?array $preview)
    {
        ChatMessage::create([
            'user_id' => $userId,
            'message' => $message,
            'message_type' => 'assistant',
        ]);
        return response()->json([
            'success' => true,
            'message' => $message,
            'preview_ready' => $previewReady,
            'preview' => $preview,
        ]);
    }
}
