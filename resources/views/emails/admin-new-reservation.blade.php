<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Reservation</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f8fafc; color: #1e293b; }
        .wrapper { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 24px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); padding: 40px 40px 32px; }
        .header h1 { color: #ffffff; font-size: 22px; font-weight: 800; letter-spacing: -0.3px; }
        .header p { color: #94a3b8; font-size: 13px; margin-top: 6px; font-weight: 500; }
        .badge { display: inline-block; background: #f59e0b; color: #1e293b; font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 1px; padding: 4px 12px; border-radius: 20px; margin-top: 14px; }
        .body { padding: 36px 40px; }
        .section-title { font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 1.5px; color: #94a3b8; margin-bottom: 14px; }
        .card { background: #f8fafc; border-radius: 16px; padding: 20px 24px; margin-bottom: 20px; }
        .row { display: flex; justify-content: space-between; align-items: flex-start; padding: 10px 0; border-bottom: 1px solid #e2e8f0; }
        .row:last-child { border-bottom: none; }
        .row .label { font-size: 12px; color: #64748b; font-weight: 600; }
        .row .value { font-size: 13px; color: #0f172a; font-weight: 700; text-align: right; max-width: 60%; }
        .total-row { background: #0f172a; border-radius: 12px; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; margin-top: 20px; }
        .total-row .label { color: #94a3b8; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .total-row .value { color: #ffffff; font-size: 22px; font-weight: 900; }
        .action-btn { display: block; text-align: center; background: #2563eb; color: #ffffff; text-decoration: none; padding: 16px 32px; border-radius: 14px; font-size: 14px; font-weight: 800; margin: 28px 0 0; }
        .footer { background: #f1f5f9; padding: 24px 40px; text-align: center; }
        .footer p { font-size: 12px; color: #94a3b8; font-weight: 500; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h1>🚗 New Reservation Received</h1>
            <p>A customer just placed a new booking on BabiAuto</p>
            <span class="badge">⚡ Action Required</span>
        </div>

        <div class="body">
            <!-- Customer Info -->
            <p class="section-title">Customer Details</p>
            <div class="card">
                <div class="row">
                    <span class="label">Name</span>
                    <span class="value">{{ $reservation->user->name }}</span>
                </div>
                <div class="row">
                    <span class="label">Email</span>
                    <span class="value">{{ $reservation->user->email }}</span>
                </div>
                @if($reservation->user->phone)
                <div class="row">
                    <span class="label">Phone</span>
                    <span class="value">{{ $reservation->user->phone }}</span>
                </div>
                @endif
            </div>

            <!-- Vehicle Info -->
            <p class="section-title">Vehicle</p>
            <div class="card">
                <div class="row">
                    <span class="label">Car</span>
                    <span class="value">{{ $reservation->vehicle->make }} {{ $reservation->vehicle->model }} ({{ $reservation->vehicle->year }})</span>
                </div>
                <div class="row">
                    <span class="label">Daily Rate</span>
                    <span class="value">${{ number_format($reservation->vehicle->daily_rate, 2) }}</span>
                </div>
            </div>

            <!-- Booking Info -->
            <p class="section-title">Booking Details</p>
            <div class="card">
                <div class="row">
                    <span class="label">Reservation #</span>
                    <span class="value">#{{ $reservation->id }}</span>
                </div>
                <div class="row">
                    <span class="label">Pick-up Location</span>
                    <span class="value">{{ $reservation->pickupLocation->name ?? '—' }}</span>
                </div>
                <div class="row">
                    <span class="label">Pick-up Date</span>
                    <span class="value">{{ $reservation->pickup_date->format('D, d M Y') }}</span>
                </div>
                <div class="row">
                    <span class="label">Return Date</span>
                    <span class="value">{{ $reservation->return_date->format('D, d M Y') }}</span>
                </div>
                <div class="row">
                    <span class="label">Duration</span>
                    <span class="value">{{ $reservation->pickup_date->diffInDays($reservation->return_date) ?: 1 }} day(s)</span>
                </div>
            </div>

            <!-- Total -->
            <div class="total-row">
                <span class="label">Total Amount</span>
                <span class="value">${{ number_format($reservation->total_amount, 2) }}</span>
            </div>

            <a href="{{ url('/admin/reservations') }}" class="action-btn">
                View & Manage Reservation →
            </a>
        </div>

        <div class="footer">
            <p>This is an automated notification from BabiAuto Admin System.</p>
            <p style="margin-top: 6px;">© {{ date('Y') }} BabiAuto. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
