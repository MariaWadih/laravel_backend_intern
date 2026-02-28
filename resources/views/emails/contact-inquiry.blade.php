<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Contact Inquiry</title>
    <style>
        body { font-family: 'Inter', sans-serif; color: #1e293b; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 40px 20px; }
        .header { margin-bottom: 32px; }
        .logo { font-size: 24px; font-weight: 900; color: #020617; text-decoration: none; }
        .blue { color: #3b82f6; }
        .card { background: #f8fafc; border-radius: 24px; padding: 32px; border: 1px solid #e2e8f0; }
        .label { font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 4px; display: block; }
        .value { font-weight: 600; color: #0f172a; margin-bottom: 24px; }
        .message-box { background: white; padding: 20px; border-radius: 16px; border: 1px solid #e2e8f0; color: #334155; white-space: pre-wrap; }
        .footer { margin-top: 40px; text-align: center; font-size: 12px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">Babi<span class="blue">Auto</span></div>
        </div>

        <div class="card">
            <h2 style="margin-top: 0; margin-bottom: 24px; font-size: 20px; font-weight: 800; color: #0f172a;">New Inquiry Received</h2>

            <span class="label">Full Name</span>
            <div class="value">{{ $data['name'] }}</div>

            <span class="label">Email Address</span>
            <div class="value">{{ $data['email'] }}</div>

            <span class="label">Subject</span>
            <div class="value">{{ $data['subject'] }}</div>

            <span class="label">Message</span>
            <div class="message-box">{{ $data['message'] }}</div>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} BabiAuto Group. All rights reserved.
        </div>
    </div>
</body>
</html>
