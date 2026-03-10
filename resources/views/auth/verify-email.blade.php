<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeGuard360 — Verify Email</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #0f1117;
        }
        body::before {
            content: '';
            position: fixed; top: -20%; right: -10%;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(180,20,20,0.22) 0%, transparent 70%);
            pointer-events: none;
        }
        .bg-grid {
            position: fixed; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 32px 32px; pointer-events: none;
        }
        .wrapper {
            position: relative; z-index: 1;
            width: 100%; max-width: 420px; padding: 20px;
            display: flex; flex-direction: column; align-items: center;
        }
        .brand {
            display: flex; flex-direction: column; align-items: center;
            margin-bottom: 32px;
        }
        .brand-icon {
            width: 68px; height: 68px;
            background: linear-gradient(135deg, #f93b1d, #c0392b);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 32px; color: white; margin-bottom: 14px;
            box-shadow: 0 8px 32px rgba(249,59,29,0.45);
        }
        .brand-name { font-size: 24px; font-weight: 800; color: white; }
        .brand-sub { font-size: 13px; color: rgba(255,255,255,0.4); margin-top: 4px; }
        .card {
            width: 100%;
            background: rgba(26,31,46,0.85);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 18px; padding: 32px 30px;
            backdrop-filter: blur(20px);
            box-shadow: 0 24px 64px rgba(0,0,0,0.5);
            text-align: center;
        }
        .icon-wrap {
            width: 72px; height: 72px;
            background: rgba(249,59,29,0.15);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px; font-size: 32px;
        }
        .card-title { font-size: 18px; font-weight: 800; color: white; margin-bottom: 10px; }
        .card-sub { font-size: 13px; color: rgba(255,255,255,0.45); line-height: 1.6; margin-bottom: 24px; }
        .alert-success {
            background: rgba(39,174,96,0.15);
            border: 1px solid rgba(39,174,96,0.3);
            border-radius: 10px; padding: 12px 14px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px;
            font-size: 13px; color: #6ee07a;
        }
        .btn-submit {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #f93b1d, #d32f0f);
            color: white; border: none; border-radius: 11px;
            font-size: 14px; font-weight: 700; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 9px;
            box-shadow: 0 6px 24px rgba(249,59,29,0.4);
            transition: transform .15s; font-family: inherit; margin-bottom: 14px;
        }
        .btn-submit:hover { transform: translateY(-2px); }
        .logout-link {
            display: block; text-align: center;
            font-size: 12px; color: rgba(255,255,255,0.3);
            text-decoration: none; transition: color .2s;
        }
        .logout-link:hover { color: rgba(255,255,255,0.6); }
    </style>
</head>
<body>
<div class="bg-grid"></div>
<div class="wrapper">
    <div class="brand">
        <div class="brand-icon">🛡</div>
        <div class="brand-name">LifeGuard360</div>
        <div class="brand-sub">Command Center — Email Verification</div>
    </div>
    <div class="card">
        <div class="icon-wrap">📧</div>
        <div class="card-title">Verify Your Email</div>
        <div class="card-sub">
            Thanks for signing up! Please verify your email address by clicking the link we just sent you.
            If you didn't receive the email, click below to resend it.
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="alert-success">
                <i class="bi bi-check-circle-fill"></i>
                A new verification link has been sent to your email address.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-submit">
                <i class="bi bi-envelope-fill"></i> Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-link" style="background:none;border:none;cursor:pointer;width:100%;">
                Log out and use a different account
            </button>
        </form>
    </div>
</div>
</body>
</html>
