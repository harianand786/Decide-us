<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — Decide-Us Studio</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

<style>

body{
    font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg,#ffffff,#f8f8f8);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* LOGIN CARD */

.login-card{
    background:#ffffff;
    border-radius:18px;
    padding:45px 42px;
    width:100%;
    max-width:420px;
    border:1px solid #eee;
    box-shadow:0 20px 60px rgba(0,0,0,0.08);
}

/* BRAND */

.brand-logo{
    width:70px;
    height:70px;
    border-radius:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 18px;
}

.brand-title{
    text-align:center;
    font-size:1.5rem;
    font-weight:700;
    color:#1a1a1a;
}

.brand-sub{
    text-align:center;
    color:#b38b00;
    font-size:.85rem;
    margin-bottom:30px;
}

/* FORM */

.form-label{
    font-size:.85rem;
    font-weight:500;
    color:#444;
}

.form-control{
    border-radius:10px;
    padding:11px 14px;
    border:1px solid #ddd;
}

.form-control:focus{
    border-color:#c9a227;
    box-shadow:0 0 0 3px rgba(201,162,39,0.25);
}

.input-group-text{
    background:#fafafa;
    border:1px solid #ddd;
    border-right:none;
    color:#c9a237;
}

/* BUTTON */

.btn-login{
    background:linear-gradient(135deg,#007bbf,#0055b3);
    border:none;
    color:#fff;
    padding:12px;
    border-radius:10px;
    font-weight:600;
    font-size:1rem;
    width:100%;
    transition:.3s;
}

.btn-login:hover{
    transform:translateY(-1px);
    box-shadow:0 10px 20px rgba(0,0,0,0.15);
}

/* REMEMBER */

.form-check-label{
    font-size:.85rem;
    color:#555;
}

.form-check-input:checked{
    background-color:#c9a227;
    border-color:#c9a227;
}

/* BACK LINK */

.back-link{
    color:#777;
    font-size:.8rem;
    text-decoration:none;
}

.back-link:hover{
    color:#c9a227;
}

</style>
</head>

<body>

<div class="login-card">

<div class="brand-logo">
<img src="{{ asset('assets/images/logo.png') }}" alt="Decide-Us Studio" width="70" height="70">
</div>

<div class="brand-title">Decide-Us Studio</div>
<div class="brand-sub">Admin Control Panel</div>

@if ($errors->any())
<div class="alert alert-danger py-2 px-3 mb-4" style="border-radius:10px;font-size:.85rem;">
<i class="fas fa-exclamation-triangle me-1"></i> {{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('admin.login.post') }}">
@csrf

<div class="mb-4">
<label class="form-label">Email Address</label>
<div class="input-group">
<span class="input-group-text"><i class="fas fa-envelope"></i></span>
<input type="email" name="email" class="form-control" placeholder="admin@decideus.com" value="{{ old('email') }}" required>
</div>
</div>

<div class="mb-4">
<label class="form-label">Password</label>
<div class="input-group">
<span class="input-group-text"><i class="fas fa-lock"></i></span>
<input type="password" name="password" class="form-control" placeholder="••••••••" required>
</div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
<div class="form-check">
<input class="form-check-input" type="checkbox" name="remember" id="remember">
<label class="form-check-label" for="remember">Remember me</label>
</div>
</div>

<button type="submit" class="btn btn-login">
<i class="fas fa-sign-in-alt me-2"></i>Login to Admin
</button>

</form>

<div class="text-center mt-4">
<a href="{{ route('home') }}" class="back-link">
<i class="fas fa-arrow-left me-1"></i>Back to Website
</a>
</div>

</div>

</body>
</html>