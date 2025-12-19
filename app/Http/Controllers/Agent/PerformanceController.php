<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;
use Carbon\Carbon;

class PerformanceController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Base query for tickets assigned to this agent
        // If admin/manager, we might want to see global stats, but "My Performance" implies personal stats.
        // Let's stick to personal stats for now as it's "Performance".
        $query = Ticket::where('assigned_to', $user->id);

        $total_assigned = (clone $query)->count();
        $total_resolved = (clone $query)->whereIn('status', [Ticket::STATUS_RESOLVED, Ticket::STATUS_CLOSED])->count();
        
        // Calculate resolution rate
        $resolution_rate = $total_assigned > 0 ? round(($total_resolved / $total_assigned) * 100) : 0;

        // Tickets resolved this week
        $resolved_this_week = (clone $query)
            ->whereIn('status', [Ticket::STATUS_RESOLVED, Ticket::STATUS_CLOSED])
            ->where('updated_at', '>=', Carbon::now()->startOfWeek())
            ->count();

        // Average response time (mock calculation as we don't have exact response logs setup easily yet)
        // For now, let's use a placeholder or simple calculation if possible.
        // We'll stick to ticket counts which are accurate.
        
        $recent_tickets = (clone $query)
            ->whereIn('status', [Ticket::STATUS_RESOLVED, Ticket::STATUS_CLOSED])
            ->latest('updated_at')
            ->limit(5)
            ->get();

        return view('agent.performance', compact(
            'total_assigned',
            'total_resolved',
            'resolution_rate',
            'resolved_this_week',
            'recent_tickets'
        ));
    }
}
