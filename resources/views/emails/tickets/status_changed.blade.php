<x-mail::message>
# Ticket Status Updated

The status of Ticket **#{{ $ticket->id }}** has been updated.

From: **{{ ucfirst($oldStatus) }}**
To: **{{ ucfirst($newStatus) }}**

<x-mail::button :url="route('tickets.show', $ticket)">
View Ticket
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
