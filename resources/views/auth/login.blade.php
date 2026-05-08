<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Sign In</title>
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

        /* ---- Left panel ---- */
        .panel-left {
            background: var(--ink);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }

        .panel-left::before {
            content: '';
            position: absolute;
            top: -180px; right: -180px;
            width: 480px; height: 480px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.06);
        }

        .panel-left::after {
            content: '';
            position: absolute;
            bottom: -120px; left: -100px;
            width: 380px; height: 380px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.04);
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

        .trust-row { display: flex; flex-direction: column; gap: 10px; }

        .trust-item {
            display: flex; align-items: center; gap: 12px;
            font-size: 12px; color: rgba(255,255,255,0.28);
            letter-spacing: 0.04em;
        }

        .trust-dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: rgba(255,255,255,0.2); flex-shrink: 0;
        }

        /* ---- Right panel ---- */
        .panel-right {
            display: flex; align-items: center; justify-content: center;
            padding: 48px 40px; background: var(--bg);
        }

        .form-wrap {
            width: 100%; max-width: 380px;
            animation: fadeIn 0.5s ease both;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-header { margin-bottom: 40px; }

        .form-eyebrow {
            font-size: 10px; font-weight: 500; letter-spacing: 0.22em;
            text-transform: uppercase; color: var(--muted); margin-bottom: 10px;
        }

        .form-title {
            font-family: 'Instrument Serif', serif;
            font-size: 36px; font-weight: 400; color: var(--ink);
            line-height: 1.1; letter-spacing: -0.02em;
        }

        .field { margin-bottom: 18px; }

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

        /* Remember + Forgot row */
        .meta-row {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 28px; flex-wrap: wrap; gap: 10px;
        }

        .cb-wrap { display: flex; align-items: center; gap: 9px; cursor: pointer; }

        .cb-wrap input[type="checkbox"] {
            appearance: none; -webkit-appearance: none;
            width: 15px; height: 15px; border-radius: 4px;
            border: 1.5px solid var(--border); background: white;
            cursor: pointer; position: relative; flex-shrink: 0;
            transition: background 0.2s, border-color 0.2s;
        }

        .cb-wrap input[type="checkbox"]:checked { background: var(--ink); border-color: var(--ink); }

        .cb-wrap input[type="checkbox"]:checked::after {
            content: ''; position: absolute; top: 2px; left: 4px;
            width: 5px; height: 3px;
            border-left: 1.5px solid white; border-bottom: 1.5px solid white;
            transform: rotate(-45deg);
        }

        .cb-label { font-size: 12px; color: var(--muted); }

        .forgot {
            font-size: 12px; color: var(--muted); text-decoration: none;
            transition: color 0.2s;
        }

        .forgot:hover { color: var(--ink); }

        .btn-submit {
            width: 100%; padding: 14px 20px; background: var(--ink);
            color: white; border: none; border-radius: 10px;
            font-family: 'Figtree', sans-serif; font-size: 13px;
            font-weight: 500; letter-spacing: 0.06em; cursor: pointer;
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

        .register-link-row {
            margin-top: 24px; text-align: center;
            font-size: 12.5px; color: var(--muted);
        }

        .register-link-row a {
            color: var(--ink); font-weight: 500; text-decoration: none;
            border-bottom: 1px solid var(--border); padding-bottom: 1px;
            transition: border-color 0.2s;
        }

        .register-link-row a:hover { border-color: var(--ink); }

        .session-status {
            background: #f0fdf4; border: 1.5px solid #86efac;
            border-radius: 10px; padding: 10px 14px; font-size: 13px;
            color: #166534; margin-bottom: 20px;
        }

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
            <h2 class="panel-tagline">Good to<br>have you <em>back.</em></h2>
            <p class="panel-desc">Sign in to your account and pick up right where you left off — everything's waiting for you.</p>
        </div>

        <div class="panel-left-foot">
            <div class="trust-row">
                <div class="trust-item"><div class="trust-dot"></div>256-bit SSL encryption</div>
                <div class="trust-item"><div class="trust-dot"></div>Your data is never sold</div>
                <div class="trust-item"><div class="trust-dot"></div>Two-factor auth available</div>
            </div>
        </div>
    </div>

    {{-- RIGHT PANEL --}}
    <div class="panel-right">
        <div class="form-wrap">

            <div class="form-header">
                <p class="form-eyebrow">Welcome back</p>
                <h1 class="form-title">Sign in to<br>your account</h1>
            </div>

            @if (session('status'))
                <div class="session-status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label class="field-label" for="email">Email Address</label>
                    <input
                        id="email"
                        class="field-input {{ $errors->has('email') ? 'error-state' : '' }}"
                        type="email" name="email"
                        value="{{ old('email') }}"
                        required autofocus autocomplete="username"
                        placeholder="you@example.com"
                    />
                    @error('email')
                        <p class="error-msg">
                            <svg width="11" height="11" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="password">Password</label>
                    <input
                        id="password"
                        class="field-input {{ $errors->has('password') ? 'error-state' : '' }}"
                        type="password" name="password"
                        required autocomplete="current-password"
                        placeholder="••••••••"
                    />
                    @error('password')
                        <p class="error-msg">
                            <svg width="11" height="11" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="meta-row">
                    <label class="cb-wrap">
                        <input id="remember_me" type="checkbox" name="remember">
                        <span class="cb-label">Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="forgot" href="{{ route('password.request') }}">Forgot password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-submit">
                    Sign In
                    <svg width="15" height="15" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 10h12M11 4l6 6-6 6"/>
                    </svg>
                </button>
            </form>

            <p class="register-link-row">
                Don't have an account? <a href="{{ route('register') }}">Create one</a>
            </p>

        </div>
    </div>

</div>
</body>
</html>