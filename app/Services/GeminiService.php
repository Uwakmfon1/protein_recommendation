<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    public function __construct(
        protected string $apiKey,
        protected string $apiUrl,
        protected int $timeout = 30,
    ) {}

    /**
     * Send a prompt to Gemini and return the generated text.
     *
     * Returns null on any failure so callers decide how to handle the gap
     * rather than receiving a raw error string mixed in with real content.
     */
    public function generateRecommendation(string $prompt): ?string
    {
        $response = Http::timeout($this->timeout)
            ->post($this->apiUrl . '?key=' . $this->apiKey, [
                'contents' => [
                    ['parts' => [['text' => $prompt]]],
                ],
            ]);

        if ($response->successful()) {
            return $response->json('candidates.0.content.parts.0.text');
        }

        Log::error('Gemini API error', [
            'status' => $response->status(),
            'body'   => $response->body(),
        ]);

        return null;
    }
}
