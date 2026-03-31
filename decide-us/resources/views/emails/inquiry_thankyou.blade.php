<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Thank You — Decide-Us Photography</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f1f0f0;
            font-family: Arial, sans-serif;
        }

        .email-wrap {
            max-width: 600px;
            margin: 30px auto;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .08);
        }

        .header {
            background: linear-gradient(135deg, #4a0080, #7c3aed);
            color: #fff;
            padding: 40px 40px 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }

        .header p {
            margin: 8px 0 0;
            opacity: .85;
            font-size: 13px;
        }

        .body {
            padding: 36px 40px;
        }

        .greeting {
            font-size: 18px;
            font-weight: 700;
            color: #1a1a35;
            margin-bottom: 16px;
        }

        .intro {
            color: #555;
            line-height: 1.7;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .detail-box {
            background: #faf5ff;
            border: 1px solid #e9d5ff;
            border-radius: 8px;
            padding: 20px 24px;
            margin-bottom: 24px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid #f3e8ff;
            font-size: 13px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #888;
        }

        .detail-val {
            font-weight: 600;
            color: #1a1a35;
            text-align: right;
            max-width: 60%;
        }

        .cta {
            background: linear-gradient(135deg, #7c3aed, #c026d3);
            color: #fff;
            text-align: center;
            padding: 14px 28px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin: 8px 0 20px;
        }

        .footer {
            background: #f8f4ff;
            padding: 24px 40px;
            text-align: center;
            color: #aaa;
            font-size: 11px;
            border-top: 1px solid #e9d5ff;
        }

        .footer a {
            color: #7c3aed;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="email-wrap">
        <div class="header">
            <h1>🎉 Thank You, {{ $inquiry->name }}!</h1>
            <p>Your inquiry has been received. We'll be in touch shortly.</p>
        </div>
        <div class="body">
            <div class="greeting">Hi {{ $inquiry->name }},</div>
            <p class="intro">
                Thank you for reaching out to <strong>Decide-Us Photography</strong>!
                We're thrilled to hear from you and excited about the possibility of capturing your special moments.
                Our team will review your inquiry and get back to you within <strong>24 hours</strong>.
            </p>

            <div class="detail-box">
                <div class="detail-row"><span class="detail-label">Event Type :</span><span class="detail-val">{{ $inquiry->event_type }}</span></div>
                <div class="detail-row"><span class="detail-label">Event Date :</span><span class="detail-val">{{ $inquiry->event_date ? $inquiry->event_date->format('d M Y') : 'To be confirmed' }}</span></div>
                <div class="detail-row"><span class="detail-label">Your Email :</span><span class="detail-val">{{ $inquiry->email }}</span></div>
                <div class="detail-row"><span class="detail-label">Your Phone:</span><span class="detail-val">{{ $inquiry->phone ?? '—' }}</span></div>
            </div>

            <p style="color:#555;font-size:13px;line-height:1.7;">
                While you wait, feel free to browse our portfolio for inspiration. We look forward to making your vision come to life!
            </p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Decide-Us Photography &nbsp;|&nbsp;
            <a href="#">Visit Our Website</a> &nbsp;|&nbsp;
            <a href="mailto:info@decideus.com">info@decideus.com</a>
        </div>
    </div>
</body>

</html>