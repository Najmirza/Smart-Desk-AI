<!DOCTYPE html>
<html>
<head>
    <title>SLA Breach Alert</title>
</head>
<body style="font-family: sans-serif; background-color: #f4f4f9; padding: 20px;">
    <div style="max-w-600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; border: 1px solid #e0e0e0;">
        <h2 style="color: #ef4444; margin-top: 0;">SLA Breach Detected</h2>
        <p>This is an automated alert to notify you that a ticket has breached its Service Level Agreement.</p>
        
        <div style="background: #fee2e2; border-left: 4px solid #ef4444; padding: 15px; margin: 20px 0;">
            <p style="margin: 0; font-weight: bold;">Ticket #{{ $ticket->id }}: {{ $ticket->title }}</p>
            <p style="margin: 5px 0 0;">Priority: <span style="text-transform: uppercase;">{{ $ticket->priority }}</span></p>
            <p style="margin: 5px 0 0;">Breach Type: <strong>{{ ucfirst($type) }} Time</strong></p>
        </div>

        <p>Please take immediate action to resolve this ticket.</p>
        
        <p style="text-align: center; margin-top: 30px;">
            <a href="{{ route('tickets.show', $ticket->id) }}" style="background-color: #ef4444; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold;">View Ticket</a>
        </p>
    </div>
</body>
</html>
