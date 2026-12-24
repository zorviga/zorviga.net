<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In | Zorviga Quality Intelligence Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            background: #f4f6f8;
            color: #212b36;
        }
        .login-brand-panel {
            background: linear-gradient(155deg, #042b21 0%, #063d2f 100%);
            color: #fff;
            padding: 48px 56px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .login-brand-panel::after {
            content: '';
            position: absolute;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(251, 216, 25, 0.14) 0%, transparent 70%);
            bottom: -100px;
            right: -80px;
        }
        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            font-size: 24px;
            font-weight: 800;
        }
        .brand-copy h1 {
            font-size: clamp(30px, 3.2vw, 42px);
            line-height: 1.15;
            margin-bottom: 16px;
        }
        .brand-copy h1 span { color: #fbd819; }
        .brand-copy p {
            color: #afc2bd;
            font-size: 16px;
            line-height: 1.65;
            max-width: 480px;
        }
        .login-form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 36px 24px;
        }
        .login-card {
            width: 100%;
            max-width: 440px;
            background: #fff;
            border: 1px solid #dfe3e8;
            border-radius: 20px;
            padding: 36px;
            box-shadow: 0 12px 36px rgba(145, 158, 171, 0.16);
        }
        .login-card h2 {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 6px;
        }
        .login-card .subtitle {
            color: #637381;
            font-size: 14px;
            margin-bottom: 24px;
        }
        .field { margin-bottom: 16px; }
        .field label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .field input {
            width: 100%;
            padding: 11px 14px;
            border-radius: 10px;
            border: 1px solid #dfe3e8;
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }
        .field input:focus {
            border-color: #00776e;
            box-shadow: 0 0 0 3px rgba(0, 119, 110, 0.12);
        }
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 20px;
        }
        .btn-submit {
            width: 100%;
            padding: 12px 18px;
            border-radius: 10px;
            border: none;
            background: #063d2f;
            color: #fff;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-submit:hover { background: #0a5240; }
        .error-box {
            background: #fef2f2;
            border: 1px solid #ffcaca;
            color: #e40014;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .demo-box {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #eef1f4;
            font-size: 12.5px;
            color: #637381;
        }
        .demo-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-top: 10px;
        }
        .demo-btn {
            text-align: left;
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid #dfe3e8;
            background: #f9fafb;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            color: #212b36;
        }
        .demo-btn:hover {
            border-color: #063d2f;
            background: #eef6f3;
        }
        .demo-btn strong { display: block; color: #063d2f; }
        @media (max-width: 900px) {
            body { grid-template-columns: 1fr; }
            .login-brand-panel { display: none; }
        }
    </style>
</head>
<body>
    <section class="login-brand-panel">
        <a href="{{ route('home') }}" class="brand-logo">
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="36" height="36" rx="10" fill="#fbd819"/>
                <circle cx="18" cy="18" r="5" stroke="#063d2f" stroke-width="2.5"/>
            </svg>
            <span>Zorviga</span>
        </a>

        <div class="brand-copy">
            <h1>Visual Inspection &amp; <span>Quality Workspace</span></h1>
            <p>
                Sign in to manage inspection projects, production batches, visual image evidence, defect classifications, corrective actions, and audit-ready quality reports.
            </p>
        </div>

        <div style="font-size:13px; color:#afc2bd;">
            Zorviga Technologies (Pvt) Ltd &bull; Zorviga Technologies Inc.
        </div>
    </section>

    <section class="login-form-panel">
        <div class="login-card">
            <h2>Sign in to Zorviga</h2>
            <p class="subtitle">Access your quality assurance &amp; inspection workspace</p>

            @if ($errors->any())
                <div class="error-box">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" id="loginForm">
                @csrf
                <div class="field">
                    <label for="email">Work Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', 'admin@zorviga.net') }}" required autofocus>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" value="password" required>
                </div>

                <div class="remember-row">
                    <label style="display:flex; align-items:center; gap:6px; cursor:pointer;">
                        <input type="checkbox" name="remember" checked>
                        <span>Keep me signed in</span>
                    </label>
                    <a href="{{ route('home') }}" style="color:#063d2f; font-weight:700; text-decoration:none;">&larr; Back to website</a>
                </div>

                <x-turnstile />

                <button type="submit" class="btn-submit">Sign In to Dashboard</button>
            </form>

            <div class="demo-box">
                <strong>Quick Role Fill</strong> (password: <code>password</code>)
                <div class="demo-grid">
                    <button type="button" class="demo-btn" onclick="fillCreds('admin@zorviga.net')">
                        <strong>Administrator</strong>
                        admin@zorviga.net
                    </button>
                    <button type="button" class="demo-btn" onclick="fillCreds('manager@zorviga.net')">
                        <strong>Quality Manager</strong>
                        manager@zorviga.net
                    </button>
                    <button type="button" class="demo-btn" onclick="fillCreds('reviewer@zorviga.net')">
                        <strong>Reviewer</strong>
                        reviewer@zorviga.net
                    </button>
                    <button type="button" class="demo-btn" onclick="fillCreds('inspector@zorviga.net')">
                        <strong>Inspector</strong>
                        inspector@zorviga.net
                    </button>
                </div>
            </div>
        </div>
    </section>

    <script>
        function fillCreds(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';
        }
    </script>
</body>
</html>
