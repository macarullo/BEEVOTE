<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>BeeVote Portal</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css','resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/beevote.css') }}">

</head>

<body class="bv-auth-page">

<div class="login-wrapper">

    <!-- LEFT HERO -->
    <div class="login-left">

        <div class="hero-overlay">

    <h1>Bee<span class="check-v">V</span>ote</h1>

    <h3>Digital Voting Ecosystem</h3>

    <p>
        Empowering secure, transparent, and blockchain-powered
        student elections and pageant tabulation for the future.
    </p>

</div>
    </div>

    <!-- RIGHT LOGIN -->

    <div class="bv-minimal-card">

        <!-- Logo -->

        <div class="bv-login-logo-container">

            <img src="{{ asset('images/logo.png') }}"
                class="bv-login-logo"
                alt="BeeVote">

        </div>

        <h2 class="bv-login-title">

            Bee<span class="check-v">V</span>ote

        </h2>

        <p class="bv-login-subtitle">

            Digital Voting Ecosystem

        </p>

        @if(session('status'))

            <div class="bv-alert bv-alert--green">

                <i class="fa-solid fa-circle-check"></i>

                {{ session('status') }}

            </div>

        @endif

        @if($errors->any())

            <div class="bv-alert bv-alert--red">

                <i class="fa-solid fa-circle-exclamation"></i>

                {{ $errors->first() }}

            </div>

        @endif

        <form action="{{ route('login') }}" method="POST">

            @csrf

            <div class="bv-login-form-group">

                <label class="bv-label">

                    Email Address

                </label>

                <input
                    type="email"
                    name="email"
                    class="bv-input"
                    placeholder="@my.cspc.edu.ph"
                    value="{{ old('email') }}"
                    required>

            </div>

            <div class="bv-login-form-group--password">

                <label class="bv-label">

                    Password

                </label>

                <input
                    type="password"
                    name="password"
                    class="bv-input"
                    placeholder="••••••••"
                    required>

            </div>

            <button
                type="submit"
                class="bv-btn bv-btn--primary">

                ENTER PORTAL

            </button>

            <div class="bv-login-divider">

                <div class="bv-login-divider-line"></div>

                <span class="bv-login-divider-text">

                    OR

                </span>

                <div class="bv-login-divider-line"></div>

            </div>

            <a href="{{ route('auth.google.redirect') }}"
                class="bv-btn--google">

                <svg width="18" height="18" viewBox="0 0 18 18">

                    <path fill="#4285F4"
                        d="M16.51 8H8.98v3h4.3c-.18 1-.74 1.48-1.6 2.04v2.01h2.6a7.8 7.8 0 0 0 2.38-5.88c0-.57-.05-.66-.15-1.18z"/>

                    <path fill="#34A853"
                        d="M8.98 17c2.16 0 3.97-.72 5.3-1.94l-2.6-2.04a4.8 4.8 0 0 1-7.18-2.54H1.83v2.07A8 8 0 0 0 8.98 17z"/>

                    <path fill="#FBBC05"
                        d="M4.5 10.52a4.8 4.8 0 0 1 0-3.04V5.41H1.83a8 8 0 0 0 0 7.18l2.67-2.07z"/>

                    <path fill="#EA4335"
                        d="M8.98 4.18c1.17 0 2.23.4 3.06 1.2l2.3-2.3A8 8 0 0 0 1.83 5.4L4.5 7.49a4.77 4.77 0 0 1 4.48-3.31z"/>

                </svg>

                LOGIN WITH GOOGLE

            </a>

        </form>

        <div class="bv-login-footer">

            Integrated Blockchain Infrastructure

        </div>

    </div>

</div>

</body>

</html>