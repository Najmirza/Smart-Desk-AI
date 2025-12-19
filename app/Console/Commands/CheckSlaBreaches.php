<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\SlaBreachNotification;

class CheckSlaBreaches extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-sla-breaches';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for SLA breaches and update ticket status';

    public function handle()
    {
        $now = now();
        $this->info("Checking for SLA breaches at {$now}...");

        // 1. Check Response Breaches
        // Tickets that are OPEN (no reply yet), past due, and not yet marked breached
        $responseBreaches = \App\Models\Ticket::where('status', 'open')
            ->whereNotNull('response_due_at')
            ->where('response_due_at', '<', $now)
            ->where('is_response_breached', false)
            ->get();

        foreach ($responseBreaches as $ticket) {
            $ticket->update(['is_response_breached' => true]);
            
            // Log Activity (Escalation)
            $ticket->logActivity('sla_breach', 'First Response SLA Breached! Immediate attention required.');
            
            // Notify Admin
            Mail::to('admin@smartdesk.com')->send(new SlaBreachNotification($ticket, 'response'));
            
            $this->error("Ticket #{$ticket->id} marked as Response Breached.");
        }

        // 2. Check Resolution Breaches
        // Tickets that are NOT resolved/closed, past due, and not yet marked breached
        $resolutionBreaches = \App\Models\Ticket::whereNotIn('status', ['resolved', 'closed'])
            ->whereNotNull('resolution_due_at')
            ->where('resolution_due_at', '<', $now)
            ->where('is_resolution_breached', false)
            ->get();

        foreach ($resolutionBreaches as $ticket) {
            $ticket->update(['is_resolution_breached' => true]);
            
            // Log Activity (Escalation)
            $ticket->logActivity('sla_breach', 'Resolution SLA Breached! Ticket is overdue.');

            // Notify Admin
            Mail::to('admin@smartdesk.com')->send(new SlaBreachNotification($ticket, 'resolution'));
            
            $this->error("Ticket #{$ticket->id} marked as Resolution Breached.");
        }

        $this->info('SLA check complete.');
    }
}
