<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Confirmed</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f8fafc; color: #1e293b; }
        .wrapper { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 24px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%); padding: 40px 40px 32px; }
        .header h1 { color: #ffffff; font-size: 22px; font-weight: 800; letter-spacing: -0.3px; }
        .header p { color: #bfdbfe; font-size: 13px; margin-top: 6px; font-weight: 500; }
        .confirmed-badge { display: inline-flex; align-items: center; gap: 6px; background: #22c55e; color: #ffffff; font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 1px; padding: 4px 14px; border-radius: 20px; margin-top: 14px; }
        .body { padding: 36px 40px; }
        .greeting { font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 8px; }
        .intro { font-size: 14px; color: #64748b; line-height: 1.6; margin-bottom: 28px; font-weight: 500; }
        .section-title { font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 1.5px; color: #94a3b8; margin-bottom: 14px; }
        .card { background: #f8fafc; border-radius: 16px; padding: 20px 24px; margin-bottom: 20px; }
        .row { display: flex; justify-content: space-between; align-items: flex-start; padding: 10px 0; border-bottom: 1px solid #e2e8f0; }
        .row:last-child { border-bottom: none; }
        .row .label { font-size: 12px; color: #64748b; font-weight: 600; }
        .row .value { font-size: 13px; color: #0f172a; font-weight: 700; text-align: right; max-width: 60%; }
        .vehicle-header { display: flex; align-items: center; gap: 14px; background: #eff6ff; border-radius: 16px; padding: 18px 22px; margin-bottom: 20px; }
        .vehicle-icon { width: 48px; height: 48px; background: #2563eb; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; }
        .vehicle-name { font-size: 17px; font-weight: 900; color: #1e40af; }
        .vehicle-sub { font-size: 12px; color: #60a5fa; font-weight: 600; margin-top: 2px; }
        .total-row { background: #0f172a; border-radius: 12px; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; margin-top: 20px; }
        .total-row .label { color: #94a3b8; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .total-row .value { color: #ffffff; font-size: 22px; font-weight: 900; }
        .info-box { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 14px; padding: 16px 20px; margin-top: 20px; }
        .info-box p { font-size: 13px; color: #1d4ed8; font-weight: 600; line-height: 1.6; }
        .footer { background: #f1f5f9; padding: 24px 40px; text-align: center; }
        .footer p { font-size: 12px; color: #94a3b8; font-weight: 500; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h1>Your reservation is confirmed!</h1>
            <p>BabiAuto — Premium Car Rental</p>
            <span class="confirmed-badge">✓ Confirmed</span>
        </div>

        <div class="body">
            <p class="greeting">Hi {{ $reservation->user->name }},</p>
            <p class="intro">
                Great news! Your reservation has been reviewed and confirmed by our team.
                Please find all your booking details below. We look forward to serving you!
            </p>

            <!-- Vehicle -->
            <p class="section-title">Your Vehicle</p>
            <div class="vehicle-header">
                <div class="vehicle-icon">🚗</div>
                <div>
                    <div class="vehicle-name">{{ $reservation->vehicle->make }} {{ $reservation->vehicle->model }}</div>
                    <div class="vehicle-sub">{{ $reservation->vehicle->year }} · {{ $reservation->vehicle->category->name ?? '' }}</div>
                </div>
            </div>

            <!-- Booking Details -->
            <p class="section-title">Booking Details</p>
            <div class="card">
                <div class="row">
                    <span class="label">Reservation #</span>
                    <span class="value">#{{ $reservation->id }}</span>
                </div>
                <div class="row">
                    <span class="label">Status</span>
                    <span class="value" style="color:#16a34a;">✓ Confirmed</span>
                </div>
                <div class="row">
                    <span class="label">Pick-up Location</span>
                    <span class="value">{{ $reservation->pickupLocation->name ?? '—' }}</span>
                </div>
                @if($reservation->returnLocation)
                <div class="row">
                    <span class="label">Return Location</span>
                    <span class="value">{{ $reservation->returnLocation->name }}</span>
                </div>
                @endif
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

            <!-- Insurance -->
            @if($reservation->insurancePlans->isNotEmpty())
            <p class="section-title">Insurance</p>
            <div class="card">
                @foreach($reservation->insurancePlans as $plan)
                <div class="row">
                    <span class="label">{{ $plan->name }}</span>
                    <span class="value">${{ number_format($plan->pivot->price_applied ?? $plan->price_per_day, 2) }}/day</span>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Payment Summary -->
            <p class="section-title">Payment Summary</p>
            <div class="card">
                <div class="row">
                    <span class="label">Daily Rate</span>
                    <span class="value">${{ number_format($reservation->vehicle->daily_rate, 2) }}</span>
                </div>
                <div class="row">
                    <span class="label">Number of Days</span>
                    <span class="value">{{ $reservation->pickup_date->diffInDays($reservation->return_date) ?: 1 }}</span>
                </div>
            </div>
            <div class="total-row">
                <span class="label">Total Due</span>
                <span class="value">${{ number_format($reservation->total_amount, 2) }}</span>
            </div>

            <!-- Info Box -->
            <div class="info-box">
                <p>
                    📋 <strong>What's next?</strong> Please bring a valid driver's license and a copy of this email on your pick-up date.
                    If you have any questions, feel free to contact us at any time.
                </p>
            </div>
        </div>

        <div class="footer">
            <p>Thank you for choosing BabiAuto for your car rental needs.</p>
            <p style="margin-top: 6px;">© {{ date('Y') }} BabiAuto. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
