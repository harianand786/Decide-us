<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reply from Decide-Us Photography</title>
<style>
body { margin:0; padding:0; background:#f1f0f0; font-family: Arial, sans-serif; }
.email-wrap { max-width:600px; margin:30px auto; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,.08); }
.header { background:linear-gradient(135deg, #4a0080, #7c3aed); color:#fff; padding:30px 40px; text-align:center; }
.header h1 { font-size:20px; font-weight:700; margin:0; }
.body { padding:32px 40px; color:#374151; font-size:14px; line-height:1.7; }
.message-box { background:#faf5ff; border-left:4px solid #7c3aed; padding:16px 20px; border-radius:0 8px 8px 0; margin:20px 0; white-space:pre-wrap; }
.footer { background:#f8f4ff; padding:20px 40px; text-align:center; color:#aaa; font-size:11px; border-top:1px solid #e9d5ff; }
</style>
</head>
<body>
<div class="email-wrap">
    <div class="header">
        <h1>Decide-Us Photography</h1>
    </div>
    <div class="body">
        <p>Hi <strong>{{ $inquiry->name }}</strong>,</p>
        <div class="message-box">{{ $replyMessage }}</div>
        <p>If you have any questions, feel free to reply to this email.</p>
        <p>Warm regards,<br><strong>Decide-Us Photography Team</strong></p>
    </div>
    <div class="footer">&copy; {{ date('Y') }} Decide-Us Photography &nbsp;|&nbsp; info@decideus.com</div>
</div>
</body>
</html>
