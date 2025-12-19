<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AiService;

class AiChatController extends Controller
{
    protected $aiService;

    public function __construct(AiService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function index()
    {
        $messages = \App\Models\ChatMessage::where('user_id', auth()->id())
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($msg) {
                return [
                    'role' => $msg->role,
                    'content' => $msg->content
                ];
            });

        return view('ai-chat.index', compact('messages'));
    }

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'messages' => 'required|array',
            'messages.*.role' => 'required|in:user,assistant',
            'messages.*.content' => 'required|string',
        ]);

        $user = auth()->user();
        $inputMessage = end($validated['messages']); // Last message is the new one

        // 1. Save User Message
        \App\Models\ChatMessage::create([
            'user_id' => $user->id,
            'role' => 'user',
            'content' => $inputMessage['content']
        ]);

        // 2. Fetch full history for context
        // We limit to last 10 messages for prompt context to save tokens, though we store all.
        $history = \App\Models\ChatMessage::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->reverse()
            ->map(function ($msg) {
                return ['role' => $msg->role, 'content' => $msg->content];
            })
            ->values()
            ->toArray();

        // 3. Call AI
        $responseContent = $this->aiService->chat($history);

        // 4. Check for Action (JSON)
        // Clean markdown blocks if Gemini wraps it in ```json ... ```
        $cleanContent = preg_replace('/^```json\s*|\s*```$/', '', trim($responseContent));
        $actionData = json_decode($cleanContent, true);

        if (json_last_error() === JSON_ERROR_NONE && isset($actionData['action']) && $actionData['action'] === 'create_ticket') {
            try {
                // Create Ticket
                $ticket = \App\Models\Ticket::create([
                    'title' => $actionData['title'] ?? 'New Ticket',
                    'description' => $actionData['description'] ?? 'Created via AI Chat',
                    'priority' => $actionData['priority'] ?? 'medium',
                    'status' => 'open',
                    'user_id' => $user->id,
                ]);

                // Construct Success Message
                $responseContent = "✅ **Ticket Created Successfully!**\n\nI have created **Ticket #{$ticket->id}** for you.\n- **Title:** {$ticket->title}\n- **Priority:** " . ucfirst($ticket->priority) . "\n\nYou can view it in your dashboard.";
                
            } catch (\Exception $e) {
                $responseContent = "I attempted to create a ticket but encountered an error: " . $e->getMessage();
            }
        }

        // 4. Save Assistant Message
        \App\Models\ChatMessage::create([
            'user_id' => $user->id,
            'role' => 'assistant',
            'content' => $responseContent
        ]);

        return response()->json([
            'role' => 'assistant',
            'content' => $responseContent
        ]);
    }

    public function clearChat()
    {
        \App\Models\ChatMessage::where('user_id', auth()->id())->delete();
        return response()->json(['status' => 'success']);
    }
}
