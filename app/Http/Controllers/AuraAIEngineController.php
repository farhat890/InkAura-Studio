<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\InkAuraCustomOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class AuraAIEngineController extends Controller
{
    /**
     * Chat with Aura and optionally generate a real image through the OpenAI Images API.
     * The generated image is saved to Laravel's public disk and returned as generated_image_url.
     */
    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2500'],
        ]);

        $userId = (int) $request->user()->id;
        $userMessage = trim($validated['message']);
        $userRecord = ChatMessage::create([
            'user_id' => $userId,
            'message' => $userMessage,
            'message_type' => 'user',
        ]);

        $apiKey = trim((string) config('services.openai.key'));
        if ($apiKey === '') {
            return $this->reply($userId, 'OpenAI is not configured yet. Add OPENAI_API_KEY to .env and enable API billing to use hosted AI chat and image generation.', false, null, 503);
        }

        try {
            $history = ChatMessage::query()
                ->where('user_id', $userId)
                ->where('id', '!=', $userRecord->id)
                ->orderByDesc('id')
                ->limit(12)
                ->get()
                ->reverse()
                ->values();

            $messages = [[
                'role' => 'system',
                'content' => $this->systemPrompt(),
            ]];

            foreach ($history as $item) {
                $role = $item->message_type === 'user' ? 'user' : 'assistant';
                $messages[] = ['role' => $role, 'content' => (string) $item->message];
            }
            $messages[] = ['role' => 'user', 'content' => $userMessage];

            $plan = null;
            try {
                $plan = $this->planWithGpt4o($apiKey, $messages);
            } catch (Throwable $planningError) {
                // Don't return an empty/mockup result: keep going with a conservative local plan.
                Log::warning('Aura GPT-4o planning failed; using local prompt fallback.', [
                    'user_id' => $userId,
                    'error' => $planningError->getMessage(),
                ]);
                $plan = $this->localFallbackPlan($userMessage);
            }

            $replyText = trim((string) ($plan['reply'] ?? 'I understood your design request.'));
            $shouldGenerate = (bool) ($plan['should_generate_image'] ?? false);

            if (!$shouldGenerate) {
                return $this->reply($userId, $replyText, false, null, 200);
            }

            $design = $this->normalizeDesign($plan, $userMessage);
            $imagePrompt = $this->buildThuluthImagePrompt($design, $userMessage);
            $image = $this->generateAndStoreImage($apiKey, $imagePrompt, $userId, $design);

            $preview = array_merge($design, [
                'generated_image_url' => $image['url'],
                'image_url' => $image['url'], // backwards compatibility with the existing AI Studio UI
                'image_prompt' => $imagePrompt,
                'image_model' => $image['model'],
            ]);

            return $this->reply($userId, $replyText, true, $preview, 200);
        } catch (Throwable $e) {
            report($e);
            Log::error('Aura request failed.', [
                'user_id' => $userId,
                'exception_class' => get_class($e),
                'message' => $e->getMessage(),
            ]);

            $publicMessage = $this->publicErrorMessage($e);
            return $this->reply($userId, $publicMessage, false, null, 502);
        }
    }

    /** Persist an authenticated customer's request for a handmade replication. */
    public function storeOrder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'design_text' => ['required', 'string', 'max:5000'],
            'rendered_text' => ['nullable', 'string', 'max:5000'],
            'language' => ['nullable', 'string', 'max:80'],
            'script' => ['required', 'string', 'max:100'],
            'ink_color' => ['required', 'string', 'max:100'],
            'background_color' => ['required', 'string', 'max:180'],
            'material' => ['required', 'string', 'max:80'],
            'size' => ['required', 'string', 'max:80'],
            'style' => ['nullable', 'string', 'max:1000'],
            'generated_image_url' => ['required', 'url', 'max:2048'],
            'customer_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $order = InkAuraCustomOrder::create([
            'user_id' => $request->user()->id,
            'design_text' => $data['design_text'],
            'rendered_text' => $data['rendered_text'] ?? $data['design_text'],
            'language' => $data['language'] ?? 'unspecified',
            'script' => $data['script'],
            'ink_color' => $data['ink_color'],
            'background_color' => $data['background_color'],
            'material' => $data['material'],
            'size' => $data['size'],
            'style' => $data['style'] ?? '',
            'generated_image_url' => $data['generated_image_url'],
            'customer_notes' => $data['customer_notes'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your handmade replication request has been saved. InkAura can review the design and confirm the next steps.',
            'order_id' => $order->id,
            'status' => $order->status,
        ], 201);
    }

    private function planWithGpt4o(string $apiKey, array $messages): array
    {
        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->asJson()
            ->timeout(75)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => (string) config('services.openai.chat_model', 'gpt-4o'),
                'messages' => $messages,
                'temperature' => 0.35,
                'response_format' => ['type' => 'json_object'],
            ]);

        if (!$response->successful()) {
            $apiMessage = (string) $response->json('error.message', 'OpenAI chat request failed.');
            throw new RuntimeException('OpenAI chat API HTTP ' . $response->status() . ': ' . $apiMessage);
        }

        $content = $response->json('choices.0.message.content');
        if (!is_string($content) || trim($content) === '') {
            throw new RuntimeException('OpenAI returned an empty chat response.');
        }

        $plan = json_decode($content, true);
        if (!is_array($plan)) {
            throw new RuntimeException('OpenAI returned invalid JSON for the design plan.');
        }

        return $plan;
    }

    private function systemPrompt(): string
    {
        return <<<'PROMPT'
You are Aura AI, the multilingual design assistant for InkAura Studio, a luxury handmade calligraphy marketplace.

Always reply in the language and writing style used by the customer: English, Urdu, Roman Urdu, Arabic, or another language you can understand. Keep all calligraphy design guidance exclusively focused on traditional Arabic Thuluth / Khat-e-Sulus aesthetics. Discuss metallic gold, copper, silver, obsidian, emerald-black marble, paper/canvas, fine luxury frames, illumination, layout, and composition.

Return ONLY a valid JSON object with these keys:
{
  "reply": "customer-facing message in the customer's language",
  "should_generate_image": true,
  "artwork_text": "text the customer requested",
  "rendered_text": "exact text to depict, in the requested script",
  "language": "language",
  "script": "Thuluth / Khat-e-Sulus",
  "ink_color": "gold / copper / silver / other requested color",
  "background_color": "description of requested background",
  "material": "canvas / paper / card / other",
  "size": "requested or sensible suggested size",
  "style": "specific composition, lighting and frame instructions",
  "image_prompt": "detailed English image-generation prompt"
}

Conversation behavior:
- If the customer asks for a design, name, quote, literary text or artwork and supplies enough intent to proceed, set should_generate_image=true and choose sensible defaults for optional details. Do not force a questionnaire for optional colors, size or background.
- If they merely greet you or ask a question unrelated to making artwork, answer conversationally and set should_generate_image=false.
- A new, distinct request overrides an old design. Reuse old design context only when the user clearly says this is a variation or follow-up to the prior design.
- Preserve the exact spelling of text when the customer explicitly says to keep it in the original script. When they ask for Arabic/Urdu calligraphy of a Latin-script name, provide a best-effort phonetic rendering in rendered_text and mention that transliteration is an approximation if relevant; never silently invent a person's identity.
- For Quranic text, never fabricate a verse. Use a well-known verse only when confidently identified. If the requested passage/reference is genuinely ambiguous, ask one short clarification and do not generate an image yet. Tell the customer Quranic text must be proofread before printing.
- Do not claim that the artwork is truly 8K unless the image API produced that output resolution. Do not promise perfect spelling in model-generated lettering.
- The image_prompt must be in English and must explicitly ask for an elegant traditional Thuluth composition, authentic calligraphic flow, a balanced luxury layout, the requested color/material/background, crisp lighting and no unrelated wording or watermarks. Include rendered_text exactly as the text target; do not add alternative words.
PROMPT;
    }

    private function normalizeDesign(array $plan, string $userMessage): array
    {
        $artworkText = trim((string) ($plan['artwork_text'] ?? $userMessage));
        $renderedText = trim((string) ($plan['rendered_text'] ?? $artworkText));
        if ($renderedText === '') {
            $renderedText = $artworkText !== '' ? $artworkText : $userMessage;
        }

        return [
            'text' => $artworkText,
            'artwork_text' => $artworkText,
            'rendered_text' => $renderedText,
            'language' => trim((string) ($plan['language'] ?? '')) ?: 'Arabic',
            'script' => trim((string) ($plan['script'] ?? 'Thuluth / Khat-e-Sulus')) ?: 'Thuluth / Khat-e-Sulus',
            'ink_color' => trim((string) ($plan['ink_color'] ?? 'bright metallic gold')) ?: 'bright metallic gold',
            'background_color' => trim((string) ($plan['background_color'] ?? 'obsidian black with emerald-green accents')) ?: 'obsidian black with emerald-green accents',
            'material' => trim((string) ($plan['material'] ?? 'canvas')) ?: 'canvas',
            'size' => trim((string) ($plan['size'] ?? '12 x 16 inches')) ?: '12 x 16 inches',
            'style' => trim((string) ($plan['style'] ?? 'premium Thuluth-inspired luxury composition')) ?: 'premium Thuluth-inspired luxury composition',
            'planner_image_prompt' => trim((string) ($plan['image_prompt'] ?? '')),
        ];
    }

    private function localFallbackPlan(string $message): array
    {
        $isArtwork = preg_match('~\b(create|make|generate|design|artwork|calligraphy|preview|write|paint|draw|thuluth|sulus|name|quote|verse|ayah|ayat)\b~iu', $message) === 1
            || preg_match('~(بناؤ|بناؤ|ڈیزائن|خطاطی|تصویر|لکھو|خط ثلث|آیت|آیت الکرسی)~u', $message) === 1;

        if (!$isArtwork) {
            return [
                'reply' => 'I can help with Thuluth calligraphy designs. Tell me the text you would like to turn into artwork.',
                'should_generate_image' => false,
            ];
        }

        $target = $message;
        if (preg_match('/["“]([^"”]{1,180})["”]/u', $message, $matches) === 1) {
            $target = trim($matches[1]);
        } elseif (preg_match("/'([^']{1,180})'/u", $message, $matches) === 1) {
            $target = trim($matches[1]);
        }

        $lower = Str::lower($message);
        return [
            'reply' => 'I will prepare a Thuluth-inspired visual concept from your request. Please proofread any Arabic or Quranic lettering before printing.',
            'should_generate_image' => true,
            'artwork_text' => $target,
            'rendered_text' => $target,
            'language' => preg_match('/[\x{0600}-\x{06FF}]/u', $message) === 1 ? 'Arabic/Urdu' : 'English',
            'script' => 'Thuluth / Khat-e-Sulus',
            'ink_color' => str_contains($lower, 'silver') ? 'metallic silver' : (str_contains($lower, 'copper') ? 'metallic copper' : 'bright metallic gold'),
            'background_color' => str_contains($lower, 'emerald') ? 'obsidian black and emerald green marble' : 'obsidian black marble',
            'material' => str_contains($lower, 'paper') ? 'paper' : 'canvas',
            'size' => '12 x 16 inches',
            'style' => 'luxury traditional Thuluth calligraphy, dramatic light, refined frame',
            'image_prompt' => '',
        ];
    }

    private function buildThuluthImagePrompt(array $design, string $userMessage): string
    {
        $renderedText = trim((string) $design['rendered_text']);
        $background = trim((string) $design['background_color']);
        $ink = trim((string) $design['ink_color']);
        $style = trim((string) $design['style']);
        $material = trim((string) $design['material']);
        $size = trim((string) $design['size']);
        $plannerPrompt = trim((string) ($design['planner_image_prompt'] ?? ''));

        $prompt = "Create a premium luxury handmade Arabic calligraphy artwork mock-up in authentic traditional Thuluth (Khat-e-Sulus) style. "
            . "TEXT TO DEPICT EXACTLY (do not add, remove, translate, or substitute words): \"{$renderedText}\". "
            . "Use large, elegant, balanced Thuluth letterforms with traditional sweeping curves, tall verticals, carefully spaced composition and authentic calligraphic rhythm. "
            . "Ink: {$ink}; background: {$background}; material: {$material}; target print proportions: {$size}. "
            . "Style and layout: {$style}. Add tasteful luxury framing and subtle ornamental details only where they do not interfere with the text. "
            . "Sharp focus, bright controlled studio lighting, raised metallic texture where suitable, clear contrast, no unrelated text, no fake letters, no logo, no watermark, no signature, no people, no mosque unless explicitly requested. "
            . "Customer's original design request: {$userMessage}. "
            . "This is a visual mock-up; use the exact specified text as the sole lettering target.";

        if ($plannerPrompt !== '') {
            $prompt .= " Additional AI layout guidance (honor the exact text above): " . $plannerPrompt;
        }

        // Prevent a malformed model response from producing an unbounded prompt.
        return Str::limit($prompt, 3800, '');
    }

    private function generateAndStoreImage(string $apiKey, string $prompt, int $userId, array $design): array
    {
        $model = trim((string) config('services.openai.image_model', 'gpt-image-1'));
        $isDalle3 = $model === 'dall-e-3';
        $portrait = mb_strlen((string) $design['rendered_text'], 'UTF-8') > 60;

        $payload = [
            'model' => $model,
            'prompt' => $prompt,
            'n' => 1,
        ];

        if ($isDalle3) {
            // DALL·E 3 is legacy/deprecated in the current model catalogue; use only if enabled for the API account.
            $payload['size'] = $portrait ? '1024x1792' : '1024x1024';
            $payload['quality'] = 'hd';
            $payload['style'] = 'vivid';
            $payload['response_format'] = 'url';
        } else {
            // GPT Image returns b64_json; persist it locally and return a stable Laravel URL.
            $payload['size'] = $portrait ? '1024x1536' : '1024x1024';
            $payload['quality'] = (string) config('services.openai.image_quality', 'high');
            $payload['output_format'] = 'png';
        }

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->asJson()
            ->timeout(240)
            ->post('https://api.openai.com/v1/images/generations', $payload);

        if (!$response->successful()) {
            $apiMessage = (string) $response->json('error.message', 'OpenAI image generation failed.');
            throw new RuntimeException('OpenAI image API HTTP ' . $response->status() . ': ' . $apiMessage);
        }

        $image = $response->json('data.0');
        if (!is_array($image)) {
            throw new RuntimeException('OpenAI image API returned no image data.');
        }

        $bytes = null;
        if (!empty($image['b64_json'])) {
            $decoded = base64_decode((string) $image['b64_json'], true);
            if ($decoded === false || $decoded === '') {
                throw new RuntimeException('OpenAI returned invalid base64 image data.');
            }
            $bytes = $decoded;
        } elseif (!empty($image['url'])) {
            $download = Http::timeout(90)->get((string) $image['url']);
            if (!$download->successful() || $download->body() === '') {
                throw new RuntimeException('OpenAI returned an image URL but the file could not be downloaded.');
            }
            $bytes = $download->body();
        }

        if (!is_string($bytes) || $bytes === '') {
            throw new RuntimeException('OpenAI image response contained neither a URL nor image bytes.');
        }

        $relativePath = 'aura-ai/' . $userId . '/' . Str::uuid() . '.png';
        if (!Storage::disk('public')->put($relativePath, $bytes)) {
            throw new RuntimeException('The generated image could not be saved to Laravel public storage.');
        }

        $storageUrl = Storage::disk('public')->url($relativePath);
        $absoluteUrl = Str::startsWith($storageUrl, ['http://', 'https://'])
            ? $storageUrl
            : url($storageUrl);

        return [
            'url' => $absoluteUrl,
            'path' => $relativePath,
            'model' => $model,
            'revised_prompt' => $image['revised_prompt'] ?? null,
        ];
    }

    private function publicErrorMessage(Throwable $e): string
    {
        $message = $e->getMessage();
        if (str_contains($message, '401') || str_contains($message, 'Incorrect API key')) {
            return 'OpenAI rejected the API key. Check OPENAI_API_KEY in .env and clear Laravel configuration cache.';
        }
        if (str_contains($message, '429') || str_contains(Str::lower($message), 'quota') || str_contains(Str::lower($message), 'billing')) {
            return 'OpenAI API quota or billing is unavailable. Check API billing/limits, then try again. No mock image was returned.';
        }
        if (str_contains($message, 'model') && (str_contains($message, 'not found') || str_contains($message, 'does not exist'))) {
            return 'The configured OpenAI model is not available to this API account. Check OPENAI_IMAGE_MODEL and OPENAI_CHAT_MODEL in .env.';
        }
        return 'Aura could not complete this AI request. Check storage/logs/laravel.log for the exact OpenAI error; no fake preview was returned.';
    }

    private function reply(int $userId, string $message, bool $previewReady, ?array $preview, int $status): JsonResponse
    {
        ChatMessage::create([
            'user_id' => $userId,
            'message' => $message,
            'message_type' => 'assistant',
        ]);

        return response()->json([
            'success' => $status < 400,
            'message' => $message,
            'reply' => $message,
            'preview_ready' => $previewReady,
            'preview' => $preview,
            'generated_image_url' => $preview['generated_image_url'] ?? null,
        ], $status);
    }
}
