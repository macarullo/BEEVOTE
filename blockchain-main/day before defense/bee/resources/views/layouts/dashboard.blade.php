<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'BeeVote Portal' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Theme Initialization -->
    <script>
        document.documentElement.classList.add('dark');
    </script>

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/beevote.css') }}">
</head>
<body class="transition-colors duration-300">
    <!-- Toast Container -->
    <div id="bv-toast-container" style="position:fixed;top:24px;right:24px;z-index:999999;display:flex;flex-direction:column;gap:12px;pointer-events:none;"></div>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="bv-dashboard-layout">
        <!-- Sidebar -->
        @include('partials.sidebar')

        <!-- Main Content Area -->
        <div class="bv-main-content">
            @include('partials.topbar')

            <main class="animate-slide-up">
                @if (session('status'))
                    <div class="bv-page" style="padding-bottom: 0;">
                        <div class="bv-alert bv-alert--green">
                            <i class="fa-solid fa-circle-check"></i> {{ session('status') }}
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
            
            <footer style="position: fixed; bottom: 0; right: 0; left: 260px; text-align: center; padding: 12px; font-size: 10px; font-weight: 800; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 0.3em; background: rgba(15,23,42,0.8); backdrop-filter: blur(10px); z-index: 100; border-top: 1px solid rgba(255,255,255,0.05); transition: left 0.3s ease;">
                &copy; {{ date('Y') }} BeeVote System. Integrated Blockchain Ecosystem.
            </footer>
        </div>
    </div>

    <!-- Modal Stack -->
    @stack('modals')

    <!-- Mobile Navigation Toggle Logic -->
    <script>
        document.addEventListener('click', (e) => {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('mobile-toggle');
            
            if (window.innerWidth <= 1024 && sidebar && sidebar.classList.contains('open')) {
                if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target) && e.target !== toggleBtn) {
                    sidebar.classList.remove('open');
                }
            }
        });

        // Adjust footer on mobile
        function adjustFooter() {
            const footer = document.querySelector('footer');
            if (window.innerWidth <= 1024) {
                footer.style.left = '0';
            } else {
                footer.style.left = '260px';
            }
        }
        window.addEventListener('resize', adjustFooter);
        adjustFooter();
    </script>

    <!-- Global Toast Notification System -->
    <style>
        .bv-toast {
            pointer-events: all;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 16px 20px;
            border-radius: 14px;
            min-width: 300px;
            max-width: 420px;
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 16px 48px rgba(0,0,0,0.5);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: #fff;
            animation: bv-toast-in 0.35s cubic-bezier(0.34,1.56,0.64,1) both;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }
        .bv-toast.removing { opacity: 0; transform: translateX(20px); }
        .bv-toast--success { background: rgba(16, 185, 113, 0.15); border-color: rgba(16,185,113,0.3); }
        .bv-toast--error   { background: rgba(239, 68, 68, 0.15);  border-color: rgba(239,68,68,0.3); }
        .bv-toast--info    { background: rgba(59, 130, 246, 0.15); border-color: rgba(59,130,246,0.3); }
        .bv-toast__icon { font-size: 20px; flex-shrink: 0; margin-top: 1px; }
        .bv-toast--success .bv-toast__icon { color: #10b981; }
        .bv-toast--error   .bv-toast__icon { color: #ef4444; }
        .bv-toast--info    .bv-toast__icon { color: #3b82f6; }
        .bv-toast__body { flex: 1; }
        .bv-toast__title { font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 2px; }
        .bv-toast--success .bv-toast__title { color: #10b981; }
        .bv-toast--error   .bv-toast__title { color: #ef4444; }
        .bv-toast--info    .bv-toast__title { color: #3b82f6; }
        .bv-toast__msg { color: rgba(255,255,255,0.85); line-height: 1.5; }
        .bv-toast__close { background: none; border: none; color: rgba(255,255,255,0.4); cursor: pointer; font-size: 16px; padding: 0; line-height:1; flex-shrink:0; transition: color 0.2s; }
        .bv-toast__close:hover { color: #fff; }
        @keyframes bv-toast-in { from { opacity:0; transform:translateX(40px) scale(0.95); } to { opacity:1; transform:translateX(0) scale(1); } }
    </style>
    <script>
        function bvToast(message, type = 'success', duration = 4000) {
            const icons = { success: 'fa-circle-check', error: 'fa-circle-xmark', info: 'fa-circle-info' };
            const titles = { success: 'Successful', error: 'Error', info: 'Notice' };
            const container = document.getElementById('bv-toast-container');
            const toast = document.createElement('div');
            toast.className = `bv-toast bv-toast--${type}`;
            toast.innerHTML = `
                <i class="fa-solid ${icons[type] || icons.info} bv-toast__icon"></i>
                <div class="bv-toast__body">
                    <div class="bv-toast__title">${titles[type] || 'Notice'}</div>
                    <div class="bv-toast__msg">${message}</div>
                </div>
                <button class="bv-toast__close" onclick="bvDismissToast(this.parentElement)"><i class="fa-solid fa-xmark"></i></button>
            `;
            container.appendChild(toast);
            if (duration > 0) setTimeout(() => bvDismissToast(toast), duration);
        }
        function bvDismissToast(el) {
            if (!el || el.classList.contains('removing')) return;
            el.classList.add('removing');
            setTimeout(() => el.remove(), 300);
        }
    </script>
</body>
</html>