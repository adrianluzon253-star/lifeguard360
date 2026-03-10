<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeGuard360 — Secure Access</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #0f1117;
            position: relative;
            overflow: hidden;
        }

        /* Animated background glow */
        body::before {
            content: '';
            position: fixed;
            top: -20%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(180,20,20,0.22) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -20%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(249,59,29,0.13) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* Subtle dot grid */
        .bg-grid {
            position: fixed;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 32px 32px;
            z-index: 0;
            pointer-events: none;
        }

        .wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Brand */
        .brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 32px;
        }
        .brand-icon {
            width: 68px;
            height: 68px;
            background: linear-gradient(135deg, #f93b1d, #c0392b);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: white;
            margin-bottom: 14px;
            box-shadow: 0 8px 32px rgba(249,59,29,0.45);
        }
        .brand-name {
            font-size: 24px;
            font-weight: 800;
            color: white;
            letter-spacing: 0.3px;
        }
        .brand-sub {
            font-size: 13px;
            color: rgba(255,255,255,0.4);
            margin-top: 4px;
            font-weight: 500;
        }

        /* Card */
        .card {
            width: 100%;
            background: rgba(26, 31, 46, 0.85);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 18px;
            padding: 32px 30px;
            backdrop-filter: blur(20px);
            box-shadow: 0 24px 64px rgba(0,0,0,0.5);
            margin-bottom: 16px;
        }

        /* Tabs */
        .tabs {
            display: flex;
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            padding: 4px;
            margin-bottom: 28px;
        }
        .tab {
            flex: 1;
            padding: 9px;
            text-align: center;
            font-size: 13px;
            font-weight: 600;
            color: rgba(255,255,255,0.45);
            border-radius: 8px;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
        }
        .tab.active {
            background: #f93b1d;
            color: white;
            box-shadow: 0 3px 12px rgba(249,59,29,0.4);
        }
        .tab:not(.active):hover { color: rgba(255,255,255,0.75); }

        /* Error alert */
        .alert-error {
            background: rgba(196,30,30,0.18);
            border: 1px solid rgba(249,59,29,0.35);
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .alert-error i { color: #f93b1d; font-size: 15px; flex-shrink: 0; margin-top: 1px; }
        .alert-error ul { margin: 0; padding: 0; list-style: none; }
        .alert-error li { font-size: 12px; color: #f08080; }

        /* Success alert */
        .alert-success {
            background: rgba(39,174,96,0.15);
            border: 1px solid rgba(39,174,96,0.3);
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #6ee07a;
        }

        /* Form groups */
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: rgba(255,255,255,0.7);
            margin-bottom: 8px;
            letter-spacing: 0.3px;
        }
        .input-wrap {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.3);
            font-size: 14px;
            pointer-events: none;
        }
        .form-input {
            width: 100%;
            padding: 13px 14px 13px 40px;
            background: rgba(255,255,255,0.06);
            border: 1.5px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            font-size: 13px;
            color: white;
            outline: none;
            transition: border-color .2s, background .2s;
            font-family: inherit;
        }
        .form-input::placeholder { color: rgba(255,255,255,0.25); }
        .form-input:focus {
            border-color: #f93b1d;
            background: rgba(255,255,255,0.09);
        }
        .form-input.is-invalid { border-color: #f93b1d; }

        /* Password toggle */
        .toggle-pw {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.3);
            cursor: pointer;
            font-size: 15px;
            background: none;
            border: none;
            padding: 0;
            transition: color .2s;
        }
        .toggle-pw:hover { color: rgba(255,255,255,0.7); }

        /* Row helper */
        .form-row {
            display: flex;
            gap: 12px;
        }
        .form-row .form-group { flex: 1; }

        /* Remember / forgot row */
        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }
        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 12px;
            color: rgba(255,255,255,0.5);
        }
        .remember input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #f93b1d;
            cursor: pointer;
        }
        .forgot {
            font-size: 12px;
            color: rgba(249,59,29,0.8);
            text-decoration: none;
            transition: color .2s;
        }
        .forgot:hover { color: #f93b1d; }

        /* Submit button */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #f93b1d, #d32f0f);
            color: white;
            border: none;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            box-shadow: 0 6px 24px rgba(249,59,29,0.4);
            transition: transform .15s, box-shadow .15s, opacity .15s;
            font-family: inherit;
            letter-spacing: 0.2px;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 32px rgba(249,59,29,0.5);
        }
        .btn-submit:active { transform: translateY(0); }
        .btn-submit:disabled { opacity: .65; cursor: not-allowed; transform: none; }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
            color: rgba(255,255,255,0.15);
            font-size: 11px;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255,255,255,0.08);
        }

        /* Password strength */
        .strength-bar {
            display: flex;
            gap: 4px;
            margin-top: 8px;
        }
        .strength-seg {
            flex: 1;
            height: 3px;
            border-radius: 10px;
            background: rgba(255,255,255,0.1);
            transition: background .3s;
        }
        .strength-label {
            font-size: 11px;
            margin-top: 5px;
            font-weight: 600;
            min-height: 14px;
        }

        /* Test credentials card */
        .creds-card {
            width: 100%;
            background: rgba(20, 24, 36, 0.75);
            border: 1px solid rgba(249,59,29,0.18);
            border-radius: 14px;
            padding: 18px 20px;
            backdrop-filter: blur(16px);
        }
        .creds-title {
            font-size: 10px;
            font-weight: 700;
            color: rgba(249,59,29,0.7);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .creds-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            cursor: pointer;
            transition: background .15s;
            border-radius: 6px;
            padding: 6px 8px;
            margin: 0 -8px;
        }
        .creds-row:last-child { border-bottom: none; }
        .creds-row:hover { background: rgba(249,59,29,0.07); }
        .creds-role {
            font-size: 12px;
            color: rgba(255,255,255,0.4);
            font-weight: 500;
            min-width: 90px;
        }
        .creds-val {
            font-size: 11px;
            color: rgba(249,150,50,0.85);
            font-family: 'Courier New', monospace;
            letter-spacing: 0.2px;
        }
        .creds-tip {
            font-size: 10px;
            color: rgba(255,255,255,0.2);
            text-align: center;
            margin-top: 10px;
        }

        /* Spinner */
        @keyframes spin { to { transform: rotate(360deg); } }
        .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255,255,255,0.4);
            border-top-color: white;
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }

        /* Form panels */
        .form-panel { display: none; }
        .form-panel.active { display: block; }

        /* Password requirements */
        .pw-reqs {
            margin-top: 8px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px;
        }
        .pw-req {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            color: rgba(255,255,255,0.3);
            transition: color .2s;
        }
        .pw-req.met { color: #6ee07a; }
        .pw-req i { font-size: 10px; }
    </style>
</head>
<body>

<div class="bg-grid"></div>

<div class="wrapper">

    <!-- Brand -->
    <div class="brand">
        <div class="brand-icon">🛡</div>
        <div class="brand-name">LifeGuard360</div>
        <div class="brand-sub">Command Center — Secure Access</div>
    </div>

    <!-- Card -->
    <div class="card">

        <!-- Tabs -->
        <div class="tabs">
            <a href="#" class="tab active" id="tab-login" onclick="switchTab('login', event)">Sign In</a>
            <a href="#" class="tab" id="tab-register" onclick="switchTab('register', event)">Create Account</a>
        </div>

        <!-- ── LOGIN PANEL ── -->
        <div class="form-panel active" id="panel-login">

            @if ($errors->any() && old('_form') === 'login')
                <div class="alert-error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('status'))
                <div class="alert-success">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="login-form">
                @csrf
                <input type="hidden" name="_form" value="login">

                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <div class="input-wrap">
                        <i class="bi bi-envelope-fill input-icon"></i>
                        <input type="email" name="email" class="form-input {{ $errors->has('email') && old('_form') === 'login' ? 'is-invalid' : '' }}"
                               placeholder="admin@emergency.com"
                               value="{{ old('email') }}" required autofocus autocomplete="email">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input type="password" name="password" id="login-pw" class="form-input"
                               placeholder="••••••••" required autocomplete="current-password">
                        <button type="button" class="toggle-pw" onclick="togglePw('login-pw', this)">
                            <i class="bi bi-eye-slash"></i>
                        </button>
                    </div>
                </div>

                <div class="form-meta">
                    <label class="remember">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        Remember me
                    </label>
                    <a href="#" class="forgot">Forgot password?</a>
                </div>

                <button type="submit" class="btn-submit" id="login-btn">
                    <i class="bi bi-box-arrow-in-right"></i> Access Command Center
                </button>
            </form>
        </div>

        <!-- ── REGISTER PANEL ── -->
        <div class="form-panel" id="panel-register">

            @if ($errors->any() && old('_form') === 'register')
                <div class="alert-error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" id="register-form">
                @csrf
                <input type="hidden" name="_form" value="register">

                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <div class="input-wrap">
                        <i class="bi bi-person-fill input-icon"></i>
                        <input type="text" name="name" class="form-input {{ $errors->has('name') && old('_form') === 'register' ? 'is-invalid' : '' }}"
                               placeholder="John Martinez"
                               value="{{ old('name') }}" required autocomplete="name">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <div class="input-wrap">
                        <i class="bi bi-envelope-fill input-icon"></i>
                        <input type="email" name="email" class="form-input {{ $errors->has('email') && old('_form') === 'register' ? 'is-invalid' : '' }}"
                               placeholder="you@emergency.com"
                               value="{{ old('email') }}" required autocomplete="email">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input type="password" name="password" id="reg-pw" class="form-input"
                               placeholder="Min. 8 characters"
                               required autocomplete="new-password"
                               oninput="checkStrength(this.value)">
                        <button type="button" class="toggle-pw" onclick="togglePw('reg-pw', this)">
                            <i class="bi bi-eye-slash"></i>
                        </button>
                    </div>
                    <!-- Strength bar -->
                    <div class="strength-bar">
                        <div class="strength-seg" id="seg1"></div>
                        <div class="strength-seg" id="seg2"></div>
                        <div class="strength-seg" id="seg3"></div>
                        <div class="strength-seg" id="seg4"></div>
                    </div>
                    <div class="strength-label" id="strength-label" style="color:rgba(255,255,255,0.3);"></div>
                    <!-- Requirements -->
                    <div class="pw-reqs">
                        <div class="pw-req" id="req-len"><i class="bi bi-circle-fill"></i> 8+ characters</div>
                        <div class="pw-req" id="req-upper"><i class="bi bi-circle-fill"></i> Uppercase</div>
                        <div class="pw-req" id="req-num"><i class="bi bi-circle-fill"></i> Number</div>
                        <div class="pw-req" id="req-special"><i class="bi bi-circle-fill"></i> Special char</div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-shield-lock-fill input-icon"></i>
                        <input type="password" name="password_confirmation" id="reg-pw-confirm" class="form-input"
                               placeholder="Repeat your password"
                               required autocomplete="new-password"
                               oninput="checkConfirm()">
                        <button type="button" class="toggle-pw" onclick="togglePw('reg-pw-confirm', this)">
                            <i class="bi bi-eye-slash"></i>
                        </button>
                    </div>
                    <div id="confirm-msg" style="font-size:11px;margin-top:5px;min-height:14px;"></div>
                </div>

                <button type="submit" class="btn-submit" id="register-btn">
                    <i class="bi bi-person-plus-fill"></i> Create Account
                </button>
            </form>
        </div>

    </div><!-- /card -->

    <!-- Test Credentials -->
    <div class="creds-card" id="creds-card">
        <div class="creds-title">
            <i class="bi bi-key-fill"></i> Test Credentials
        </div>
        <div class="creds-row" onclick="fillLogin('admin@emergency.com','admin123')" title="Click to autofill">
            <span class="creds-role">Administrator:</span>
            <span class="creds-val">admin@emergency.com / admin123</span>
        </div>
        <div class="creds-row" onclick="fillLogin('dispatcher@emergency.com','dispatch123')" title="Click to autofill">
            <span class="creds-role">Dispatcher:</span>
            <span class="creds-val">dispatcher@emergency.com / dispatch123</span>
        </div>
        <div class="creds-row" onclick="fillLogin('supervisor@emergency.com','super123')" title="Click to autofill">
            <span class="creds-role">Supervisor:</span>
            <span class="creds-val">supervisor@emergency.com / super123</span>
        </div>
        <div class="creds-tip">Click any row to autofill credentials</div>
    </div>

</div><!-- /wrapper -->

<script>
// ── Tab switching ──────────────────────────────────────────────────────────
function switchTab(tab, e) {
    if (e) e.preventDefault();
    document.getElementById('panel-login').classList.toggle('active', tab === 'login');
    document.getElementById('panel-register').classList.toggle('active', tab === 'register');
    document.getElementById('tab-login').classList.toggle('active', tab === 'login');
    document.getElementById('tab-register').classList.toggle('active', tab === 'register');
    document.getElementById('creds-card').style.display = tab === 'login' ? 'block' : 'none';
}

// Open register tab if register errors exist
@if ($errors->any() && old('_form') === 'register')
    switchTab('register');
@endif

// ── Password visibility toggle ─────────────────────────────────────────────
function togglePw(id, btn) {
    const input = document.getElementById(id);
    const isText = input.type === 'text';
    input.type = isText ? 'password' : 'text';
    btn.querySelector('i').className = isText ? 'bi bi-eye-slash' : 'bi bi-eye';
}

// ── Password strength ──────────────────────────────────────────────────────
function checkStrength(val) {
    const checks = {
        len:     val.length >= 8,
        upper:   /[A-Z]/.test(val),
        num:     /[0-9]/.test(val),
        special: /[^A-Za-z0-9]/.test(val),
    };

    // Update requirement indicators
    const map = { len: 'req-len', upper: 'req-upper', num: 'req-num', special: 'req-special' };
    Object.entries(map).forEach(([key, id]) => {
        document.getElementById(id).classList.toggle('met', checks[key]);
        document.getElementById(id).querySelector('i').className =
            checks[key] ? 'bi bi-check-circle-fill' : 'bi bi-circle-fill';
    });

    const score = Object.values(checks).filter(Boolean).length;
    const colors = ['', '#c62828', '#f57c00', '#f9a825', '#27ae60'];
    const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
    const segs = ['seg1','seg2','seg3','seg4'];

    segs.forEach((id, i) => {
        document.getElementById(id).style.background =
            i < score ? colors[score] : 'rgba(255,255,255,0.1)';
    });

    const lbl = document.getElementById('strength-label');
    lbl.textContent = val.length ? labels[score] : '';
    lbl.style.color = colors[score] || 'rgba(255,255,255,0.3)';
}

// ── Confirm password ───────────────────────────────────────────────────────
function checkConfirm() {
    const pw  = document.getElementById('reg-pw').value;
    const cfg = document.getElementById('reg-pw-confirm').value;
    const msg = document.getElementById('confirm-msg');
    if (!cfg) { msg.textContent = ''; return; }
    if (pw === cfg) {
        msg.textContent = '✓ Passwords match';
        msg.style.color = '#6ee07a';
    } else {
        msg.textContent = '✗ Passwords do not match';
        msg.style.color = '#f08080';
    }
}

// ── Autofill from credentials card ────────────────────────────────────────
function fillLogin(email, password) {
    const emailInput = document.querySelector('#panel-login input[name="email"]');
    const pwInput    = document.querySelector('#panel-login input[name="password"]');
    if (emailInput) emailInput.value = email;
    if (pwInput)    pwInput.value    = password;
    switchTab('login');
}

// ── Loading spinner on submit ──────────────────────────────────────────────
document.getElementById('login-form').addEventListener('submit', function () {
    const btn = document.getElementById('login-btn');
    btn.disabled = true;
    btn.innerHTML = '<div class="spinner"></div> Authenticating...';
});

document.getElementById('register-form').addEventListener('submit', function () {
    const pw  = document.getElementById('reg-pw').value;
    const cfg = document.getElementById('reg-pw-confirm').value;
    if (pw !== cfg) { event.preventDefault(); return; }
    const btn = document.getElementById('register-btn');
    btn.disabled = true;
    btn.innerHTML = '<div class="spinner"></div> Creating Account...';
});
</script>

</body>
</html>
