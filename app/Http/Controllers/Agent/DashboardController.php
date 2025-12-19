<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Get tickets assigned to this agent
        $my_tickets = Ticket::where('assigned_to', $user->id)
            ->with(['user', 'messages'])
            ->latest()
            ->limit(10)
            ->get();
        
        // Get unassigned tickets (if agent or manager)
        $unassigned_tickets = Ticket::whereNull('assigned_to')
            ->with(['user'])
            ->latest()
            ->limit(10)
            ->get();
        
        // Stats
        $stats = [
            'total' => Ticket::count(),
            'open' => Ticket::where('status', Ticket::STATUS_OPEN)->count(),
            'in_progress' => Ticket::where('status', Ticket::STATUS_IN_PROGRESS)->count(),
            'waiting' => Ticket::where('status', Ticket::STATUS_WAITING)->count(),
            'resolved' => Ticket::whereIn('status', [Ticket::STATUS_RESOLVED, Ticket::STATUS_CLOSED])->count(),
            'negative_sentiment' => Ticket::where('sentiment', 'negative')->count(), // AI Insight
        ];
        
        return view('agent.dashboard', compact('my_tickets', 'unassigned_tickets', 'stats'));
    }
    
    public function allTickets(Request $request)
    {
        $query = Ticket::with(['user', 'assignedAgent', 'messages']);
        
        // Filters
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->priority) {
            $query->where('priority', $request->priority);
        }
        if ($request->assigned_to) {
            if ($request->assigned_to === 'unassigned') {
                $query->whereNull('assigned_to');
            } else {
                $query->where('assigned_to', $request->assigned_to);
            }
        }
        if ($request->sentiment) {
            $query->where('sentiment', $request->sentiment);
        }
        
        $tickets = $query->latest()->paginate(20);
        $agents = User::whereHas('roles', function($q) {
            $q->whereIn('slug', ['support-agent', 'support-manager', 'admin']);
        })->get();
        
        return view('agent.tickets.index', compact('tickets', 'agents'));
    }
}
