<x-mail::message>
# New Reply on Ticket #{{ $ticket->id }}

**{{ $user->name }}** replied:

<div class="panel">
{{ $messageStr }}
</div>

<x-mail::button :url="route('tickets.show', $ticket)">
View Discussion
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
