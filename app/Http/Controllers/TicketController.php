<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Models\Ticket;
use App\Mail\TicketAssigned;
use App\Mail\TicketReply;
use App\Mail\TicketStatusChanged;
use App\Jobs\AnalyzeTicketSentiment;
use App\Services\AiService;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = \App\Models\Ticket::where('user_id', auth()->id())->latest()->paginate(10);
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'category' => 'nullable|string|max:255',
        ]);

        $slaPolicy = \App\Models\SlaPolicy::where('priority', $request->priority)->first();

        $ticket = \App\Models\Ticket::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'category' => $request->category,
            'status' => 'open',
            'sla_policy_id' => $slaPolicy?->id,
            'response_due_at' => $slaPolicy ? now()->addMinutes($slaPolicy->response_time) : null,
            'resolution_due_at' => $slaPolicy ? now()->addMinutes($slaPolicy->resolution_time) : null,
        ]);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('attachments', 'public');
                $ticket->attachments()->create([
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $file->getClientMimeType(),
                ]);
            }
        }

        // Log the creation
        $ticket->logActivity('created', 'Ticket created by ' . auth()->user()->name);

        // Analyze Sentiment (Async)
        AnalyzeTicketSentiment::dispatch($ticket);

        return redirect()->route('tickets.index')->with('status', 'Ticket created successfully.');
    }

    public function show(\App\Models\Ticket $ticket)
    {
        if ($ticket->user_id !== auth()->id() && !auth()->user()->hasRole('admin') && !auth()->user()->hasRole('support-agent')) {
            abort(403);
        }
        
        $ticket->load(['messages.user', 'attachments', 'activityLogs.user', 'assignedAgent']);
        
        $agents = \App\Models\User::whereHas('roles', function($q) {
            $q->whereIn('slug', ['support-agent', 'support-manager', 'admin']);
        })->get();

        return view('tickets.show', compact('ticket', 'agents'));
    }

    public function storeMessage(\App\Models\Ticket $ticket, Request $request)
    {
        if ($ticket->user_id !== auth()->id() && !auth()->user()->hasRole('admin') && !auth()->user()->hasRole('support-agent')) {
            abort(403);
        }

        $request->validate([
            'message' => 'required|string',
        ]);

        $message = $ticket->messages()->create([
            'user_id' => auth()->id(),
            'message' => $request->message,
            'is_internal' => false,
        ]);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('attachments', 'public');
                $ticket->attachments()->create([
                    'message_id' => $message->id,
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $file->getClientMimeType(),
                ]);
            }
        }

        // Notify relevant parties
        if (auth()->user()->hasRole(['admin', 'support-manager', 'support-agent'])) {
            // Agent replied, notify user
            Mail::to($ticket->user)->send(new TicketReply($ticket, $request->message, auth()->user()));
        } else {
            // User replied, notify assigned agent or admin
            if ($ticket->assignedAgent) {
                Mail::to($ticket->assignedAgent)->send(new TicketReply($ticket, $request->message, auth()->user()));
            } else {
                // Ideally notify all admins/managers, skipping for now or assume a team email
                // Mail::to(User::role('admin')->get())->send(...);
            }
        }

        return back()->with('status', 'Reply posted successfully.');
    }

    public function updateStatus(\App\Models\Ticket $ticket, Request $request)
    {
        $request->validate([
            'status' => 'required|in:open,in_progress,waiting,resolved,closed',
        ]);

        // Check authorization
        if (!auth()->user()->hasRole(['admin', 'support-manager', 'support-agent'])) {
            abort(403, 'Only agents can update ticket status.');
        }

        $old_status = $ticket->status;
        $new_status = $request->status;

        // Check if transition is valid
        if (!$ticket->canTransitionTo($new_status)) {
            return back()->withErrors(['status' => 'Invalid status transition.']);
        }

        $ticket->status = $new_status;
        
        // Auto-set resolved_at when marking as resolved
        if ($new_status === \App\Models\Ticket::STATUS_RESOLVED && !$ticket->resolved_at) {
            $ticket->resolved_at = now();
        }
        
        $ticket->save();

        // Log activity
        $ticket->logActivity('status_changed', "Status changed from {$old_status} to {$new_status}", null, [
            'old_status' => $old_status,
            'new_status' => $new_status,
        ]);

        try {
            Mail::to($ticket->user)->send(new TicketStatusChanged($ticket, $old_status, $new_status));
        } catch (\Exception $e) {
            // Log error but don't fail request
            \Log::error('Failed to send status email: ' . $e->getMessage());
        }

        return back()->with('status', 'Ticket status updated successfully.');
    }

    public function assign(\App\Models\Ticket $ticket, Request $request)
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        // Check authorization
        if (!auth()->user()->hasRole(['admin', 'support-manager', 'support-agent'])) {
            abort(403, 'Only agents can assign tickets.');
        }

        $old_agent = $ticket->assignedAgent?->name ?? 'Unassigned';
        $new_agent = \App\Models\User::find($request->assigned_to);

        $ticket->assigned_to = $request->assigned_to;
        $ticket->save();

        // Log activity
        $ticket->logActivity('assigned', "Ticket assigned from {$old_agent} to {$new_agent->name}", null, [
            'old_agent_id' => $ticket->assigned_to,
            'new_agent_id' => $request->assigned_to,
        ]);

        try {
            Mail::to($new_agent)->send(new TicketAssigned($ticket));
        } catch (\Exception $e) {
            \Log::error('Failed to send assignment email: ' . $e->getMessage());
        }

        return back()->with('status', 'Ticket assigned successfully.');
    }

    public function addInternalNote(\App\Models\Ticket $ticket, Request $request)
    {
        $request->validate([
            'note' => 'required|string',
        ]);

        // Check authorization
        if (!auth()->user()->hasRole(['admin', 'support-manager', 'support-agent'])) {
            abort(403, 'Only agents can add internal notes.');
        }

        // Create internal message
        $ticket->messages()->create([
            'user_id' => auth()->id(),
            'message' => $request->note,
            'is_internal' => true,
        ]);

        // Log activity
        $ticket->logActivity('note_added', "Added internal note");

        return back()->with('status', 'Internal note added.');
    }
    public function generateAiReply(\App\Models\Ticket $ticket, AiService $aiService)
    {
        // Check authorization
        if (!auth()->user()->hasRole(['admin', 'support-manager', 'support-agent'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $reply = $aiService->generateReply($ticket->title, $ticket->description);

        return response()->json(['reply' => $reply]);
    }
}
