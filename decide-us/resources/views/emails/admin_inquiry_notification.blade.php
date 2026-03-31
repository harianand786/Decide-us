<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>New Inquiry — Decide-Us Photography</title>
<style>
body { margin:0; padding:0; background:#f1f0f0; font-family: Arial, sans-serif; }
.email-wrap { max-width:600px; margin:30px auto; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,.08); }
.header { background:#1a1a35; color:#fff; padding:30px 40px; }
.header h1 { font-size:20px; font-weight:700; margin:0; }
.header p { margin:6px 0 0; opacity:.7; font-size:12px; }
.body { padding:32px 40px; }
.badge { display:inline-block; background:#7c3aed; color:#fff; padding:4px 14px; border-radius:20px; font-size:11px; font-weight:600; margin-bottom:20px; }
.detail-box { border:1px solid #e5e7eb; border-radius:8px; overflow:hidden; margin-bottom:20px; }
.detail-row { display:flex; padding:10px 16px; font-size:13px; border-bottom:1px solid #f3f4f6; }
.detail-row:last-child { border-bottom:none; }
.detail-label { color:#6b7280; width:35%; font-size:12px; }
.detail-val { font-weight:600; color:#1a1a35; }
.message-box { background:#faf5ff; border:1px solid #e9d5ff; border-radius:8px; padding:16px 20px; font-size:13px; color:#374151; line-height:1.7; margin-bottom:20px; }
.cta-link { display:inline-block; background:#7c3aed; color:#fff; padding:11px 24px; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; margin-top:8px; }
.footer { background:#f8f4ff; padding:20px 40px; text-align:center; color:#aaa; font-size:11px; border-top:1px solid #e9d5ff; }
</style>
</head>
<body>
<div class="email-wrap">
    <div class="header">
        <h1>🔔 New Inquiry Received</h1>
        <p>Decide-Us Studio Admin Notification</p>
    </div>
    <div class="body">
        <span class="badge">New Inquiry</span>
        <div class="detail-box">
            <div class="detail-row"><span class="detail-label">Name</span><span class="detail-val">{{ $inquiry->name }}</span></div>
            <div class="detail-row"><span class="detail-label">Email</span><span class="detail-val">{{ $inquiry->email }}</span></div>
            <div class="detail-row"><span class="detail-label">Phone</span><span class="detail-val">{{ $inquiry->phone ?? '—' }}</span></div>
            <div class="detail-row"><span class="detail-label">Event Type</span><span class="detail-val">{{ $inquiry->event_type }}</span></div>
            <div class="detail-row"><span class="detail-label">Event Date</span><span class="detail-val">{{ $inquiry->event_date ? $inquiry->event_date->format('d M Y') : '—' }}</span></div>
        </div>
        @if($inquiry->message)
        <div class="message-box"><strong>Message:</strong><br>{{ $inquiry->message }}</div>
        @endif
        <a href="{{ url('/admin/inquiries/' . $inquiry->id) }}" class="cta-link">View in Admin Panel →</a>
    </div>
    <div class="footer">&copy; {{ date('Y') }} Decide-Us Photography Admin System</div>
</div>
</body>
</html>
