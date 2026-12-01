<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <meta name="theme-color" content="#075437">

    <title>Account Access | Tamaraw POS</title>

    <link rel="icon"
          type="image/svg+xml"
          href="{{ asset('favicon.svg') }}">

    <!-- Laravel Breeze assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --feu-green: #075437;
            --feu-green-dark: #043d28;
            --feu-gold: #e6bd45;
            --feu-background: #f4f7f2;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(
                    circle at top right,
                    rgba(230, 189, 69, 0.12),
                    transparent 40%
                ),
                var(--feu-background);
            color: #183b29;
            font-family: Arial, Helvetica, sans-serif;
        }

        .auth-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }

        .auth-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
            text-align: center;
        }

        .auth-brand-logo {
            width: 76px;
            height: 76px;
            background: var(--feu-green);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(7, 84, 55, 0.18);
        }

        .auth-brand-logo img {
            width: 54px;
            height: 54px;
            object-fit: contain;
        }

        .auth-brand h1 {
            font-size: 28px;
            font-weight: 900;
            color: var(--feu-green);
            letter-spacing: -1px;
        }

        .auth-brand h1 span {
            color: #b38c24;
        }

        .auth-brand p {
            font-size: 12px;
            letter-spacing: 2px;
            font-weight: 700;
            color: #607667;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border: 1px solid #dce8df;
            border-radius: 20px;
            padding: 36px;
            box-shadow: 0 15px 45px rgba(7, 84, 55, 0.07);
        }

        .auth-card label {
            color: #214a34;
            font-weight: 600;
        }

        .auth-card input[type="text"],
        .auth-card input[type="email"],
        .auth-card input[type="password"] {
            border: 1px solid #d5e1d8;
            border-radius: 9px;
            background-color: #fafffb;
        }

        .auth-card input:focus {
            border-color: var(--feu-green) !important;
            --tw-ring-color: rgba(7, 84, 55, 0.18);
        }

        .auth-card button[type="submit"] {
            background: var(--feu-green) !important;
            color: #ffffff !important;
            border-radius: 9px;
            font-weight: 700;
            transition: background 0.2s ease;
        }

        .auth-card button[type="submit"]:hover {
            background: var(--feu-green-dark) !important;
        }

        .auth-card a {
            color: var(--feu-green);
            font-weight: 600;
        }

        .auth-card a:hover {
            color: #a67e18;
        }

        .auth-footer {
            margin-top: 24px;
            font-size: 12px;
            color: #718478;
            text-align: center;
        }

        .auth-footer strong {
            color: var(--feu-green);
        }

        .auth-home-link {
            display: inline-block;
            margin-top: 18px;
            color: var(--feu-green);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .auth-home-link:hover {
            color: #b38c24;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 24px 20px;
            }

            .auth-brand h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-page">

        <!-- PROJECT BRAND -->
        <div class="auth-brand">

            <a href="{{ route('home') }}"
               class="auth-brand-logo"
               aria-label="Return to Tamaraw POS home">

                <img
                    src="{{ asset('images/tamaraw-mark.svg') }}"
                    alt="Tamaraw POS"
                >
            </a>

            <div>
                <h1>
                    TAMARAW <span>POS</span>
                </h1>

                <p>ACCOUNT MANAGEMENT SYSTEM</p>
            </div>

        </div>

        <!-- BREEZE AUTHENTICATION FORM -->
        <div class="auth-card">
            {{ $slot }}
        </div>

        <!-- BACK TO HOME -->
        <a href="{{ route('home') }}"
           class="auth-home-link">
            ← Back to Tamaraw POS
        </a>

        <!-- FOOTER -->
        <div class="auth-footer">
            © {{ date('Y') }}
            <strong>Tamaraw POS</strong>
            <br>
            FEU-inspired Laravel Laboratory Project
        </div>

    </div>
</body>
</html>
