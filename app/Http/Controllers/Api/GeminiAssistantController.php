<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BusinessInfo;
use App\Models\Product;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response as ClientResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GeminiAssistantController extends Controller
{
    private const CHAT_MODELS = [
        'gemini-4-hydrogen',
        'gemini-3.5-flash-lite',
    ];

    private const IMAGE_MODEL = 'gemini-nano-banana-2.1';

    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:30'],
            'messages.*.role' => ['required', 'in:user,model'],
            'messages.*.text' => ['required', 'string', 'max:6000'],
            'model' => ['nullable', 'string', 'in:' . implode(',', self::CHAT_MODELS)],
        ]);

        $messages = $validated['messages'];
        $lastMessage = $messages[array_key_last($messages)];

        if ($lastMessage['role'] !== 'user' || trim($lastMessage['text']) === '') {
            return response()->json([
                'error' => 'Pesan pengguna terakhir tidak valid.',
            ], 422);
        }

        $history = $this->normalizeHistory(array_slice($messages, 0, -1));
        $contents = array_map(
            fn (array $message) => [
                'role' => $message['role'],
                'parts' => [['text' => trim($message['text'])]],
            ],
            $history,
        );
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => trim($lastMessage['text'])]],
        ];

        $model = $validated['model'] ?? self::CHAT_MODELS[0];
        $upstream = $this->generateContent($model, [
            'systemInstruction' => [
                'parts' => [['text' => $this->systemInstruction()]],
            ],
            'contents' => $contents,
            'generationConfig' => ['temperature' => 0.4],
        ]);

        if ($upstream instanceof JsonResponse) {
            return $upstream;
        }

        if (! $upstream->successful()) {
            return $this->upstreamError($upstream);
        }

        $parts = $upstream->json('candidates.0.content.parts', []);
        $reply = collect(is_array($parts) ? $parts : [])
            ->map(fn ($part) => is_array($part) && is_string($part['text'] ?? null) ? $part['text'] : '')
            ->filter()
            ->implode("\n");

        if ($reply === '') {
            return response()->json([
                'error' => 'Asisten AI tidak mengembalikan jawaban. Silakan coba lagi.',
            ], 502);
        }

        return response()->json([
            'reply' => $reply,
            'modelUsed' => $model,
        ]);
    }

    public function image(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:2000'],
            'aspectRatio' => ['nullable', 'in:16:9,4:3,1:1'],
            'base64Image' => ['nullable', 'string', 'max:7000000'],
            'mimeType' => ['required_with:base64Image', 'in:image/jpeg,image/png,image/webp'],
        ]);

        $prompt = trim($validated['prompt']);
        if ($prompt === '') {
            return response()->json([
                'error' => 'Deskripsi visual acara wajib diisi.',
            ], 422);
        }

        $parts = [];
        if (! empty($validated['base64Image'])) {
            $image = base64_decode($validated['base64Image'], true);

            if ($image === false || strlen($image) > 5_000_000) {
                return response()->json([
                    'error' => 'Gambar referensi tidak valid atau melebihi batas 5 MB.',
                ], 422);
            }

            $parts[] = [
                'inlineData' => [
                    'data' => $validated['base64Image'],
                    'mimeType' => $validated['mimeType'],
                ],
            ];
        }

        $parts[] = [
            'text' => 'Visualisasi venue acara di Indonesia dengan perlengkapan sewa yang sesuai: ' . $prompt,
        ];

        $upstream = $this->generateContent(self::IMAGE_MODEL, [
            'contents' => [['role' => 'user', 'parts' => $parts]],
            'generationConfig' => [
                'responseModalities' => ['TEXT', 'IMAGE'],
                'imageConfig' => [
                    'aspectRatio' => $validated['aspectRatio'] ?? '16:9',
                    'imageSize' => '1K',
                ],
            ],
        ]);

        if ($upstream instanceof JsonResponse) {
            return $upstream;
        }

        if (! $upstream->successful()) {
            return $this->upstreamError($upstream);
        }

        $responseParts = $upstream->json('candidates.0.content.parts', []);
        $imageDataUrl = null;
        $textSummary = '';

        foreach (is_array($responseParts) ? $responseParts : [] as $part) {
            if (! is_array($part)) {
                continue;
            }

            $inlineData = $part['inlineData'] ?? null;
            if (is_array($inlineData) && is_string($inlineData['data'] ?? null)) {
                $mimeType = $inlineData['mimeType'] ?? 'image/png';
                if (in_array($mimeType, ['image/png', 'image/jpeg', 'image/webp'], true)) {
                    $imageDataUrl = "data:{$mimeType};base64,{$inlineData['data']}";
                }
            }

            if (is_string($part['text'] ?? null)) {
                $textSummary .= $part['text'];
            }
        }

        if ($imageDataUrl === null) {
            return response()->json([
                'error' => 'Model tidak mengembalikan gambar. Coba perjelas deskripsi visual acara.',
            ], 502);
        }

        return response()->json([
            'imageDataUrl' => $imageDataUrl,
            'textSummary' => $textSummary,
            'modelUsed' => self::IMAGE_MODEL,
        ]);
    }

    private function normalizeHistory(array $messages): array
    {
        $history = [];

        foreach ($messages as $message) {
            $text = trim($message['text']);
            if ($text === '') {
                continue;
            }

            $role = $message['role'] === 'model' ? 'model' : 'user';
            $lastIndex = array_key_last($history);

            if ($lastIndex !== null && $history[$lastIndex]['role'] === $role) {
                $history[$lastIndex]['text'] .= "\n\n{$text}";
            } else {
                $history[] = ['role' => $role, 'text' => $text];
            }
        }

        while ($history !== [] && $history[0]['role'] !== 'user') {
            array_shift($history);
        }

        if ($history !== [] && $history[array_key_last($history)]['role'] === 'user') {
            array_pop($history);
        }

        return $history;
    }

    private function systemInstruction(): string
    {
        $business = BusinessInfo::query()->first();
        $products = Product::query()
            ->where('active', true)
            ->with(['variants' => fn ($query) => $query->where('active', true)])
            ->orderBy('sort_order')
            ->limit(40)
            ->get()
            ->map(fn (Product $product) => [
                'nama' => $product->name,
                'deskripsi' => $product->description,
                'harga' => $product->price_per_unit,
                'satuan' => $product->price_unit,
                'minimal_pesanan' => $product->minimum_order,
                'stok' => $product->stock,
                'varian' => $product->variants->map(fn ($variant) => [
                    'nama' => $variant->name,
                    'harga' => $variant->price,
                    'minimal_pesanan' => $variant->minimum_order,
                    'stok' => $variant->stock,
                ])->values(),
            ])
            ->values()
            ->all();

        $businessContext = [
            'nama_usaha' => $business?->business_name,
            'layanan' => $business?->service,
            'whatsapp' => $business?->whatsapp_number,
            'telepon' => $business?->phone,
        ];

        return implode("\n", [
            'Anda adalah asisten konsultasi event yang ramah dan profesional untuk usaha penyewaan perlengkapan event berikut.',
            'Jawab dalam Bahasa Indonesia. Gunakan hanya data usaha dan katalog di bawah untuk menyebut harga, stok, minimum sewa, atau kontak. Jangan mengarang informasi yang tidak tersedia; tawarkan pengguna untuk menghubungi usaha bila perlu konfirmasi.',
            'Bantu pengguna memperkirakan kebutuhan perlengkapan, jelaskan bahwa perhitungan kapasitas ruangan adalah estimasi awal, dan sarankan konfirmasi ketersediaan serta kebutuhan listrik.',
            'Informasi usaha: ' . json_encode($businessContext, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'Katalog aktif: ' . json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
    }

    private function generateContent(string $model, array $payload): ClientResponse|JsonResponse
    {
        $apiKey = config('services.gemini.api_key');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            return response()->json([
                'error' => 'Asisten AI belum dikonfigurasi. Silakan hubungi kami melalui WhatsApp.',
            ], 503);
        }

        try {
            return Http::withHeaders(['x-goog-api-key' => $apiKey])
                ->timeout(90)
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", $payload);
        } catch (ConnectionException) {
            return response()->json([
                'error' => 'Layanan AI sedang tidak dapat dijangkau. Silakan coba lagi nanti.',
            ], 503);
        }
    }

    private function upstreamError(ClientResponse $upstream): JsonResponse
    {
        if ($upstream->status() === 429) {
            return response()->json([
                'error' => 'Layanan AI sedang menerima banyak permintaan. Silakan coba lagi sebentar.',
            ], 429);
        }

        if (in_array($upstream->status(), [401, 403], true)) {
            return response()->json([
                'error' => 'Layanan AI menolak permintaan. Silakan hubungi administrator untuk memeriksa konfigurasi.',
            ], 503);
        }

        return response()->json([
            'error' => 'Layanan AI sementara tidak tersedia. Silakan coba lagi nanti.',
        ], 502);
    }
}
