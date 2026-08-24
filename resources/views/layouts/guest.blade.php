
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        DAMCOM | @yield('title', 'Account')
    </title>

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            background: #f5f6f8;
            color: #262626;
        }

        .damcom-auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .damcom-auth-wrapper {
            width: 100%;
            max-width: 430px;
        }

        .damcom-auth-logo {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        .damcom-auth-logo img {
            display: block;
            width: 150px;
            max-width: 100%;
            height: auto;
        }

        .damcom-auth-card {
            width: 100%;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 38px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.07);
        }

        .damcom-auth-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .damcom-auth-heading h1 {
            margin: 0 0 8px;
            font-size: 25px;
            line-height: 1.3;
            font-weight: 800;
            color: #262626;
        }

        .damcom-auth-heading p {
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
            color: #6b7280;
        }

        .damcom-form-group {
            margin-bottom: 20px;
        }

        .damcom-form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #262626;
        }

        .damcom-form-input {
            display: block;
            width: 100%;
            height: 48px;
            padding: 0 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #ffffff;
            color: #262626;
            font-family: inherit;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s ease,
                        box-shadow 0.2s ease;
        }

        .damcom-form-input:focus {
            border-color: #262626;
            box-shadow: 0 0 0 3px rgba(38, 38, 38, 0.08);
        }

        .damcom-form-input.is-invalid {
            border-color: #dc3545;
        }

        .damcom-error {
            margin-top: 6px;
            font-size: 13px;
            color: #dc3545;
        }

        .damcom-remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
        }

        .damcom-remember input {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .damcom-remember label {
            font-size: 13px;
            color: #6b7280;
            cursor: pointer;
        }

        .damcom-auth-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 8px;
            background: #262626;
            color: #ffffff;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s ease,
                        transform 0.2s ease;
        }

        .damcom-auth-button:hover {
            background: #000000;
        }

        .damcom-auth-button:active {
            transform: translateY(1px);
        }

        .damcom-auth-link {
            color: #555555;
            font-size: 13px;
            text-decoration: none;
        }

        .damcom-auth-link:hover {
            color: #000000;
            text-decoration: underline;
        }

        .damcom-auth-center {
            text-align: center;
        }

        .damcom-auth-forgot {
            margin-top: 16px;
        }

        .damcom-auth-footer {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #eeeeee;
            text-align: center;
            font-size: 13px;
            color: #6b7280;
        }

        .damcom-auth-footer a {
            color: #262626;
            font-weight: 700;
            text-decoration: none;
        }

        .damcom-auth-footer a:hover {
            text-decoration: underline;
        }

        .damcom-back {
            display: block;
            margin-top: 24px;
            text-align: center;
            color: #6b7280;
            font-size: 13px;
            text-decoration: none;
        }

        .damcom-back:hover {
            color: #262626;
        }

        .damcom-session-status {
            margin-bottom: 20px;
            padding: 12px 14px;
            border-radius: 8px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            font-size: 13px;
        }

        @media (max-width: 576px) {

            .damcom-auth-page {
                padding: 25px 16px;
            }

            .damcom-auth-card {
                padding: 28px 22px;
                border-radius: 12px;
            }

            .damcom-auth-logo img {
                width: 130px;
            }

        }

    </style>

</head>


<body>

    <div class="damcom-auth-page">

        <div class="damcom-auth-wrapper">

            {{-- DAMCOM LOGO --}}
            <div class="damcom-auth-logo">

                <a href="{{ url('/') }}">

                    <img
                        src="{{ asset('images/logo/damcom-logo.png') }}"
                        alt="DAMCOM Logo"
                    >

                </a>

            </div>


            {{-- AUTHENTICATION CARD --}}
            <div class="damcom-auth-card">

                {{ $slot }}

            </div>


            {{-- BACK TO WEBSITE --}}
            <a
                href="{{ url('/') }}"
                class="damcom-back"
            >
                ← Back to DAMCOM website
            </a>

        </div>

    </div>

</body>

</html>

