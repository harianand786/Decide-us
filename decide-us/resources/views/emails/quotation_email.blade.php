<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Quotation — Decide-Us Photography</title>
<style>
body { margin:0; padding:0; background:#f1f0f0; font-family: Arial, sans-serif; }
.email-wrap { max-width:600px; margin:30px auto; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,.08); }
.header { background:linear-gradient(135deg, #4a0080, #7c3aed); color:#fff; padding:36px 40px; text-align:center; }
.header h1 { font-size:22px; font-weight:700; margin:0; }
.header p { opacity:.85; font-size:13px; margin:8px 0 0; }
.body { padding:32px 40px; font-size:14px; color:#374151; line-height:1.7; }
.amount-box { background:linear-gradient(135deg,#faf5ff,#f3e8ff); border:1px solid #e9d5ff; border-radius:10px; padding:20px 24px; text-align:center; margin:24px 0; }
.amount-label { color:#7c3aed; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.05em; }
.amount-val { font-size:28px; font-weight:700; color:#4a0080; margin-top:5px; }
.pdf-note { background:#f8f4ff; border-radius:8px; padding:12px 16px; font-size:12px; color:#6b7280; margin-bottom:20px; }
.footer { background:#f8f4ff; padding:20px 40px; text-align:center; color:#aaa; font-size:11px; border-top:1px solid #e9d5ff; }
</style>
</head>
<body>
<div class="email-wrap">
    <div class="header">
        <h1>📋 Your Quotation is Ready!</h1>
        <p>Quotation #QT-{{ str_pad($quotation->id, 4, '0', STR_PAD_LEFT) }} from Decide-Us Photography</p>
    </div>
    <div class="body">
        <p>Dear <strong>{{ $quotation->client_name }}</strong>,</p>
        <p>Thank you for considering Decide-Us Photography for your <strong>{{ $quotation->event_type }}</strong> on <strong>{{ $quotation->event_date->format('d M Y') }}</strong>.</p>
        <p>We are pleased to provide you with our quotation for your event. Please find the detailed PDF attached to this email.</p>

        <div class="amount-box">
            <div class="amount-label">Total Quotation Amount</div>
            <div class="amount-val">₹{{ number_format($quotation->total_amount, 2) }}</div>
        </div>

        <div class="pdf-note">
            📎 <strong>Your quotation PDF is attached</strong> to this email. Please review all the services and pricing. This quotation is valid for 30 days.
        </div>

        <p>To confirm your booking or if you have any questions, simply reply to this email or contact us directly.</p>
        <p>We're excited about the opportunity to capture your precious moments!</p>
        <p>Warm regards,<br><strong>Decide-Us Photography Team</strong></p>
    </div>
    <div class="footer">&copy; {{ date('Y') }} Decide-Us Photography &nbsp;|&nbsp; info@decideus.com</div>
</div>
</body>
</html>
