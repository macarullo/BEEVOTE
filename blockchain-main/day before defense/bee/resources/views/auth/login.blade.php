<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In - BeeVote Portal</title>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/beevote.css') }}">

    <script>
        document.documentElement.classList.add('dark');
    </script>
</head>

<body class="bv-auth-page">
    <!-- Split Layout Card Container -->
    <div class="bv-split-card animate-slide-up">
        
        <!-- Left Column: Image Hero Section -->
        <div class="bv-split-hero">
            <div class="bv-split-hero-overlay"></div>
            <!-- Optional image tag; defaults to CSS background if missing -->
            <img src="{{ asset('images/cspc.logo.jpg') }}" alt="Campus" class="bv-split-hero-img" onerror="this.style.display='none'">
            
            <!-- Campus Info Overlay at Bottom Left -->
            <div class="bv-split-hero-caption">
                <h3 class="bv-hero-institution">Camarines Sur Polytechnic Colleges</h3>
                <p class="bv-hero-description">
                    Empowering secure, transparent, and blockchain-powered
        student elections and pageant tabulation for the future.
                </p>
            </div>
        </div>

        <!-- Right Column: Login Form -->
        <div class="bv-split-form-container">
            <!-- Logo -->
            <div class="bv-login-logo-container">
                <img src="{{ asset('images/logo.png') }}" alt="BeeVote" class="bv-login-logo">
            </div>

            <!-- Title & Subtitle Container -->
            <div class="bv-brand-header">
                <h2 class="bv-login-title">Bee<span class="bv-v-accent">V</span>ote</h2>
                <p class="bv-login-subtitle">Digital Voting Ecosystem</p>
            </div>

            @if (session('status'))
                <div class="bv-alert bv-alert--green">
                    <i class="fa-solid fa-circle-check"></i> {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bv-alert bv-alert--red">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" data-no-ajax>
                @csrf

                <div class="bv-login-form-group">
                    <label class="bv-label">Email Address</label>
                    <input type="email" name="email" class="bv-input" placeholder="@my.cspc.edu.ph"
                        value="{{ old('email') }}" required autofocus>
                </div>

                <div class="bv-login-form-group--password">
                    <label class="bv-label">Password</label>
                    <div class="bv-password-wrapper">
                        <input type="password" name="password" id="password" class="bv-input bv-password-input" placeholder="••••••••" required>
                        <button type="button" id="togglePassword" class="bv-password-toggle" onclick="
                            const passwordInput = document.getElementById('password');
                            const icon = document.getElementById('toggleIcon');
                            if (passwordInput.type === 'password') {
                                passwordInput.type = 'text';
                                icon.classList.remove('fa-eye');
                                icon.classList.add('fa-eye-slash');
                            } else {
                                passwordInput.type = 'password';
                                icon.classList.remove('fa-eye-slash');
                                icon.classList.add('fa-eye');
                            }
                        ">
                            <i id="toggleIcon" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Updated: Yellow button styling applied directly or via modifier class -->
                <button type="submit" class="bv-btn" style="background-color: #EAB308; color: #000000; font-weight: 600;">
                    Enter Portal
                </button>

                <!-- Divider -->
                <div class="bv-login-divider">
                    <div class="bv-login-divider-line"></div>
                    <span class="bv-login-divider-text">OR</span>
                    <div class="bv-login-divider-line"></div>
                </div>

                <!-- Updated: White button styling applied directly -->
                <a href="{{ route('auth.google.redirect') }}" class="bv-btn--google" style="background-color: #FFFFFF; color: #1F2937; border: 1px solid #D1D5DB;">
                    <svg width="18" height="18" viewBox="0 0 18 18">
                        <path fill="#4285F4" d="M16.51 8H8.98v3h4.3c-.18 1-.74 1.48-1.6 2.04v2.01h2.6a7.8 7.8 0 0 0 2.38-5.88c0-.57-.05-.66-.15-1.18z" />
                        <path fill="#34A853" d="M8.98 17c2.16 0 3.97-.72 5.3-1.94l-2.6-2.04a4.8 4.8 0 0 1-7.18-2.54H1.83v2.07A8 8 0 0 0 8.98 17z" />
                        <path fill="#FBBC05" d="M4.5 10.52a4.8 4.8 0 0 1 0-3.04V5.41H1.83a8 8 0 0 0 0 12.59l2.67-2.07z" />
                        <path fill="#EA4335" d="M8.98 4.18c1.17 0 2.23.4 3.06 1.2l2.3-2.3A8 8 0 0 0 1.83 5.4L4.5 7.49a4.77 4.77 0 0 1 4.48-3.31z" />
                    </svg>
                    LOGIN AS GOOGLE
                </a>
            </form>

            <!-- Footer -->
            <div class="bv-login-footer">
                Integrated Blockchain Infrastructure
            </div>
        </div>

    </div>
</body>

</html>