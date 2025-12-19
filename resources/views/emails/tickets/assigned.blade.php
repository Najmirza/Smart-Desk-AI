<x-mail::message>
# Ticket Assigned to You

Hello {{ $ticket->assignedAgent->name }},

You have been assigned to Ticket **#{{ $ticket->id }}** - **{{ $ticket->title }}**.

**Priority:** {{ ucfirst($ticket->priority) }}
**Status:** {{ ucfirst($ticket->status) }}
**Customer:** {{ $ticket->user->name }}

<x-mail::button :url="route('agent.tickets.index', ['status' => 'open'])">
View Ticket
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
