<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiService
{
    protected $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models';
    protected $apiKey;
    protected $model = 'gemini-flash-latest';

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
    }

    /**
     * Analyze sentiment using Gemini.
     */
    public function analyzeSentiment(string $text): array
    {
        if (!$this->apiKey) {
            return ['sentiment' => 'neutral', 'score' => 0.0];
        }

        $prompt = 'Analyze the sentiment of the following support ticket text. Return JSON with keys: "sentiment" (enum: positive, neutral, negative) and "score" (float between -1.0 and 1.0). Text: ' . $text;

        $response = $this->callGemini($prompt, true);

        if ($response) {
            $data = json_decode($response, true);
            return [
                'sentiment' => $data['sentiment'] ?? 'neutral',
                'score' => $data['score'] ?? 0.0
            ];
        }

        return ['sentiment' => 'neutral', 'score' => 0.0];
    }

    /**
     * Generate a suggested reply using Gemini.
     */
    public function generateReply(string $ticketTitle, string $ticketDescription, array $history = []): string
    {
        if (!$this->apiKey) {
            return "AI Reply Unavailable (Missing API Key)";
        }

        $prompt = "You are a professional customer support agent. Draft a polite, helpful, and concise response to the user ticket.\n\nTicket Title: {$ticketTitle}\nDescription: {$ticketDescription}";

        return $this->callGemini($prompt) ?? "Could not generate reply.";
    }

    /**
     * Conduct a chat conversation using Gemini.
     */
    public function chat(array $messages): string
    {
        if (!$this->apiKey) {
            return "I apologize, but I am not connected to the AI brain right now (Missing API Key).";
        }

        // Convert OpenAI-style messages to Gemini-style contents
        // Gemini expects: { role: 'user'|'model', parts: [{ text: '' }] }
        // We will just simplify and concatenate for this stateless implementation or construct a simplistic prompt.
        // Better: Construct a multi-turn chat prompt.
        
        $geminiContents = [];
        $systemInstruction = <<<'EOT'
You are "STARTIFY AI", an advanced support assistant for SmartDesk.
Role:
- Help users with inquiries.
- If the user wants to **create a ticket**, ensure you have a **Title** and **Description**.
- If you have the details, **DO NOT** reply with text. Instead, reply with **ONLY** this JSON format:
{"action": "create_ticket", "title": "Summarized Title", "description": "Full Description", "priority": "low|medium|high"}

Example:
User: "Create a ticket for my broken screen."
AI: "I can help. Please provide a description."
User: "It is cracked."
AI: {"action": "create_ticket", "title": "Broken Screen", "description": "Screen is cracked", "priority": "medium"}

Keep normal conversation concise and professional.
EOT;
        
        // Add system instruction as the first user part effectively
        $geminiContents[] = [
            'role' => 'user', 
            'parts' => [['text' => $systemInstruction]]
        ];
        $geminiContents[] = [
            'role' => 'model', 
            'parts' => [['text' => "Understood. I am Startify AI. How can I help?"]]
        ];

        foreach ($messages as $msg) {
            $role = ($msg['role'] === 'assistant') ? 'model' : 'user';
            // Gemini doesn't support 'system' role in contents, handled above.
            if ($msg['role'] === 'system') continue; 
            
            $geminiContents[] = [
                'role' => $role,
                'parts' => [['text' => $msg['content']]]
            ];
        }

        // Call API
        try {
            $url = "{$this->baseUrl}/{$this->model}:generateContent?key={$this->apiKey}";
            
            $payload = [
                'contents' => $geminiContents
            ];

            $response = Http::withHeaders(['Content-Type' => 'application/json'])
                ->post($url, $payload);

            if ($response->successful()) {
                return $response->json('candidates.0.content.parts.0.text') ?? '...';
            }
            
            Log::error('Gemini Chat Error: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Gemini Chat Exception: ' . $e->getMessage());
        }

        return "I encountered an error connecting to Gemini.";
    }

    /**
     * Helper to call Gemini API for single-turn generation
     */
    protected function callGemini(string $prompt, bool $jsonMode = false): ?string
    {
        try {
            $url = "{$this->baseUrl}/{$this->model}:generateContent?key={$this->apiKey}";
            
            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ];

            if ($jsonMode) {
                $payload['generationConfig'] = ['response_mime_type' => 'application/json'];
            }

            $response = Http::withHeaders(['Content-Type' => 'application/json'])
                ->post($url, $payload);

            if ($response->successful()) {
                return $response->json('candidates.0.content.parts.0.text');
            }

            Log::error('Gemini API Error: ' . $response->body());

        } catch (\Exception $e) {
            Log::error('Gemini Exception: ' . $e->getMessage());
        }

        return null;
    }
}
