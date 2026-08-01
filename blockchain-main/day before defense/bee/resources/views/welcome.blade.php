<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BeeVote - Professional Blockchain Voting Infrastructure</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/beevote.css') }}">
    <script>
        document.documentElement.classList.add('dark');
    </script>
</head>
<body class="bv-auth-page overflow-x-hidden">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="min-h-screen flex flex-col items-center justify-center p-6 lg:p-12 animate-slide-up relative z-10">
        <div class="bv-card" style="max-width: 900px; width: 100%; border-top: 2px solid rgba(255,180,0,0.4);">
            <div class="bv-card__body items-center text-center" style="padding: 4rem 3rem;">
                <div class="bv-badge bv-badge--outline mb-8" style="color: #3b82f6; border-color: rgba(59,130,246,0.3); padding: 8px 16px;">
                    <i class="fa-solid fa-bolt-lightning mr-2"></i> High-Integrity Digital Democracy
                </div>

                <h1 class="text-white font-black mb-6" style="font-size: clamp(2rem, 8vw, 3.5rem); line-height: 1.1; letter-spacing: -0.04em;">
                    The Standard for Secure<br class="hidden lg:block" /> Campus Elections.
                </h1>

                <p class="bv-card__desc mx-auto mb-12" style="font-size: 1.1rem; max-width: 600px; line-height: 1.6;">
                    BeeVote leverages a hybrid blockchain architecture to deliver immutable, encrypted, and fully transparent election results.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-6 w-full max-w-lg">
                    <a href="{{ route('login') }}" class="bv-btn bv-btn--primary" style="height: 60px; font-size: 16px;">
                        Get Started <i class="fa-solid fa-chevron-right text-xs ml-2"></i>
                    </a>
                    <a href="{{ route('voter.verify') }}" class="bv-btn bv-btn--ghost" style="height: 60px; font-size: 16px; border: 1px solid rgba(255,255,255,0.1);">
                        Transparency Portal
                    </a>
                </div>

                <div class="mt-20 pt-12 border-t border-white/5 grid grid-cols-2 md:grid-cols-4 gap-12 w-full">
                    <div class="flex flex-col items-center gap-4">
                        <div class="bv-card__icon" style="width: 48px; height: 48px; border: none; background: rgba(255,255,255,0.05);">
                            <i class="fa-solid fa-shield-halved text-lg"></i>
                        </div>
                        <span class="bv-card__meta" style="font-size: 9px;">End-to-End Encryption</span>
                    </div>
                    <div class="flex flex-col items-center gap-4">
                        <div class="bv-card__icon" style="width: 48px; height: 48px; border: none; background: rgba(255,255,255,0.05);">
                            <i class="fa-solid fa-link text-lg"></i>
                        </div>
                        <span class="bv-card__meta" style="font-size: 9px;">Polygon Anchoring</span>
                    </div>
                    <div class="flex flex-col items-center gap-4">
                        <div class="bv-card__icon" style="width: 48px; height: 48px; border: none; background: rgba(255,255,255,0.05);">
                            <i class="fa-solid fa-user-secret text-lg"></i>
                        </div>
                        <span class="bv-card__meta" style="font-size: 9px;">Voter Anonymity</span>
                    </div>
                    <div class="flex flex-col items-center gap-4">
                        <div class="bv-card__icon" style="width: 48px; height: 48px; border: none; background: rgba(255,255,255,0.05);">
                            <i class="fa-solid fa-magnifying-glass-chart text-lg"></i>
                        </div>
                        <span class="bv-card__meta" style="font-size: 9px;">Public Verify</span>
                    </div>
                </div>
            </div>
        </div>

        <footer class="mt-12 bv-card__meta" style="font-size: 10px;">
            &copy; {{ date('Y') }} BeeVote System. Integrated Blockchain Ecosystem.
        </footer>
    </div>
</body>
</html>