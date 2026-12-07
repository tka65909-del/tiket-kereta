<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>E-Ticket Kereta Api</title>
    <style>
        body { font-family: sans-serif; color: #333; }
        .ticket-box { border: 2px solid #2563eb; padding: 20px; border-radius: 8px; }
        .header { text-align: center; border-bottom: 2px solid #ddd; padding-bottom: 10px; }
    </style>
</head>
<body>
    <div class="ticket-box">
        <div class="header">
            <h2>E-TICKET KERETA API</h2>
            <p>Kode Booking: TRK-{{ $booking->id }}842</p>
        </div>
        <h3>{{ $booking->schedule->train->name ?? 'Kereta' }}</h3>
        <p><strong>Rute:</strong> {{ $booking->schedule->departure_station }} &rarr; {{ $booking->schedule->arrival_station }}</p>
        <p><strong>Jadwal Berangkat:</strong> {{ $booking->schedule->departure_time }}</p>
        <p><strong>Kursi:</strong> {{ $booking->carriage ?? 'Gerbong 1' }} - {{ $booking->seat_number ?? '1A' }}</p>
        <p><strong>Status:</strong> Terkonfirmasi (Paid)</p>
    </div>
</body>
</html>