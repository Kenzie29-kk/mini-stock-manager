<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Create Account</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #f5f4f0;
            --white: #ffffff;
            --ink: #111110;
            --muted: #9a9a96;
            --border: #e2e0da;
            --error: #c0392b;
            --error-bg: #fdf2f2;
        }

        html, body {
            min-height: 100vh;
            background: var(--bg);
            font-family: 'Figtree', sans-serif;
            color: var(--ink);
        }

        .page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .panel-left {
            background: var(--ink);
            display: flex; flex-direction: column; justify-content: space-between;
            padding: 48px; position: relative; overflow: hidden;
        }

        .panel-left::before {
            content: ''; position: absolute;
            top: -180px; right: -180px; width: 480px; height: 480px;
            border-radius: 50%; border: 1px solid rgba(255,255,255,0.06);
        }

        .panel-left::after {
            content: ''; position: absolute;
            bottom: -120px; left: -100px; width: 380px; height: 380px;
            border-radius: 50%; border: 1px solid rgba(255,255,255,0.04);
        }

        .brand {
            display: flex; align-items: center; gap: 10px;
            position: relative; z-index: 1;
        }

        .brand-mark {
            width: 32px; height: 32px; background: white;
            clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);
            flex-shrink: 0;
        }

        .brand-name {
            font-family: 'Figtree', sans-serif; font-weight: 300;
            font-size: 15px; letter-spacing: 0.22em; text-transform: uppercase;
            color: rgba(255,255,255,0.85);
        }

        .panel-left-body { position: relative; z-index: 1; }

        .panel-tagline {
            font-family: 'Instrument Serif', serif;
            font-size: 52px; line-height: 1.05; font-weight: 400;
            color: white; margin-bottom: 20px; letter-spacing: -0.02em;
        }

        .panel-tagline em { font-style: italic; color: rgba(255,255,255,0.4); }

        .panel-desc {
            font-size: 14px; font-weight: 300; line-height: 1.7;
            color: rgba(255,255,255,0.38); max-width: 280px;
        }

        .panel-left-foot { position: relative; z-index: 1; }

        .steps { display: flex; flex-direction: column; gap: 14px; }

        .step { display: flex; align-items: center; gap: 14px; }

        .step-num {
            width: 28px; height: 28px; border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.2);
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 500;
            color: rgba(255,255,255,0.3); flex-shrink: 0;
        }

        .step.active .step-num { background: white; border-color: white; color: var(--ink); }

        .step-label {
            font-size: 12px; letter-spacing: 0.06em; text-transform: uppercase;
            color: rgba(255,255,255,0.25);
        }

        .step.active .step-label { color: rgba(255,255,255,0.8); }

        .panel-right {
            display: flex; align-items: center; justify-content: center;
            padding: 48px 40px; background: var(--bg);
        }

        .form-wrap {
            width: 100%; max-width: 400px;
            animation: fadeIn 0.5s ease both;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-header { margin-bottom: 36px; }

        .form-eyebrow {
            font-size: 10px; font-weight: 500; letter-spacing: 0.22em;
            text-transform: uppercase; color: var(--muted); margin-bottom: 10px;
        }

        .form-title {
            font-family: 'Instrument Serif', serif;
            font-size: 36px; font-weight: 400; color: var(--ink);
            line-height: 1.1; letter-spacing: -0.02em;
        }

        .field { margin-bottom: 16px; }

        .field-label {
            display: block; font-size: 11px; font-weight: 500;
            letter-spacing: 0.1em; text-transform: uppercase;
            color: var(--muted); margin-bottom: 8px;
        }

        .field-input {
            width: 100%; background: var(--white);
            border: 1.5px solid var(--border); border-radius: 10px;
            padding: 12px 14px;
            font-family: 'Figtree', sans-serif; font-size: 14px;
            font-weight: 400; color: var(--ink); outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            -webkit-appearance: none;
        }

        .field-input::placeholder { color: #c8c6c0; }

        .field-input:focus {
            border-color: var(--ink);
            box-shadow: 0 0 0 3px rgba(17,17,16,0.07);
        }

        .field-input.error-state { border-color: var(--error); background: var(--error-bg); }

        .error-msg {
            margin-top: 6px; font-size: 11.5px; color: var(--error);
            display: flex; align-items: center; gap: 5px;
        }

        .strength-wrap { margin-top: 8px; }
        .strength-bars { display: flex; gap: 4px; margin-bottom: 4px; }
        .strength-bar { flex: 1; height: 2px; border-radius: 2px; background: var(--border); transition: background 0.3s; }
        .strength-bar.weak  { background: #e74c3c; }
        .strength-bar.fair  { background: #e67e22; }
        .strength-bar.good  { background: #2ecc71; }
        .strength-label { font-size: 10px; color: var(--muted); letter-spacing: 0.06em; }

        .btn-submit {
            width: 100%; margin-top: 24px; padding: 14px 20px;
            background: var(--ink); color: white; border: none; border-radius: 10px;
            font-family: 'Figtree', sans-serif; font-size: 13px; font-weight: 500;
            letter-spacing: 0.06em; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(17,17,16,0.15);
        }

        .btn-submit:hover {
            background: #2a2a28; transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(17,17,16,0.18);
        }

        .btn-submit:active { transform: translateY(0); }
        .btn-submit svg { transition: transform 0.2s; }
        .btn-submit:hover svg { transform: translateX(3px); }

        .login-link-row {
            margin-top: 24px; text-align: center;
            font-size: 12.5px; color: var(--muted);
        }

        .login-link-row a {
            color: var(--ink); font-weight: 500; text-decoration: none;
            border-bottom: 1px solid var(--border); padding-bottom: 1px;
            transition: border-color 0.2s;
        }

        .login-link-row a:hover { border-color: var(--ink); }

        @media (max-width: 768px) {
            .page { grid-template-columns: 1fr; }
            .panel-left { display: none; }
            .panel-right { padding: 40px 24px; align-items: flex-start; padding-top: 60px; }
        }
    </style>
</head>
<body>
<div class="page">

    {{-- LEFT PANEL --}}
    <div class="panel-left">
        <div class="brand">
            <div class="brand-mark"></div>
            <span class="brand-name">Atelier</span>
        </div>

        <div class="panel-left-body">
            <h2 class="panel-tagline">Join<br>the <em>inner<br>circle.</em></h2>
            <p class="panel-desc">Create your account and get access to everything — all in one place, beautifully organized.</p>
        </div>

        <div class="panel-left-foot">
            <div class="steps">
                <div class="step active">
                    <div class="step-num">1</div>
                    <span class="step-label">Create account</span>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <span class="step-label">Set preferences</span>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <span class="step-label">You're in</span>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT PANEL --}}
    <div class="panel-right">
        <div class="form-wrap">

            <div class="form-header">
                <p class="form-eyebrow">Step 1 of 3</p>
                <h1 class="form-title">Create<br>your account</h1>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="field">
                    <label class="field-label" for="name">Full Name</label>
                    <input id="name" class="field-input {{ $errors->has('name') ? 'error-state' : '' }}"
                        type="text" name="name" value="{{ old('name') }}"
                        required autofocus autocomplete="name" placeholder="John Doe" />
                    @error('name')
                        <p class="error-msg">
                            <svg width="11" height="11" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="email">Email Address</label>
                    <input id="email" class="field-input {{ $errors->has('email') ? 'error-state' : '' }}"
                        type="email" name="email" value="{{ old('email') }}"
                        required autocomplete="username" placeholder="you@example.com" />
                    @error('email')
                        <p class="error-msg">
                            <svg width="11" height="11" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="password">Password</label>
                    <input id="password" class="field-input {{ $errors->has('password') ? 'error-state' : '' }}"
                        type="password" name="password"
                        required autocomplete="new-password"
                        placeholder="Min. 8 characters"
                        oninput="checkStrength(this.value)" />
                    <div class="strength-wrap">
                        <div class="strength-bars">
                            <div class="strength-bar" id="bar1"></div>
                            <div class="strength-bar" id="bar2"></div>
                            <div class="strength-bar" id="bar3"></div>
                            <div class="strength-bar" id="bar4"></div>
                        </div>
                        <span class="strength-label" id="strength-label"></span>
                    </div>
                    @error('password')
                        <p class="error-msg">
                            <svg width="11" height="11" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="password_confirmation">Confirm Password</label>
                    <input id="password_confirmation" class="field-input {{ $errors->has('password_confirmation') ? 'error-state' : '' }}"
                        type="password" name="password_confirmation"
                        required autocomplete="new-password"
                        placeholder="Repeat your password" />
                    @error('password_confirmation')
                        <p class="error-msg">
                            <svg width="11" height="11" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit" class="btn-submit">
                    Create Account
                    <svg width="15" height="15" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 10h12M11 4l6 6-6 6"/>
                    </svg>
                </button>
            </form>

            <p class="login-link-row">
                Already have an account? <a href="{{ route('login') }}">Sign in</a>
            </p>

        </div>
    </div>

</div>

<script>
function checkStrength(val) {
    const bars = ['bar1','bar2','bar3','bar4'].map(id => document.getElementById(id));
    const label = document.getElementById('strength-label');
    bars.forEach(b => b.className = 'strength-bar');
    if (!val) { label.textContent = ''; return; }
    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const cls = score <= 1 ? 'weak' : score === 2 ? 'fair' : 'good';
    const labels = ['', 'Weak', 'Weak', 'Fair', 'Strong'];
    for (let i = 0; i < score; i++) bars[i].classList.add(cls);
    label.textContent = labels[score];
}
</script>
</body>
</html>