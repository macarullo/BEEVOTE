<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Transparency Portal - BeeVote</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>
        document.documentElement.classList.add('dark');
    </script>
</head>
<body class="transition-colors duration-300 min-h-screen relative overflow-x-hidden flex items-center justify-center p-6">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="mesh-gradient opacity-20"></div>

    <div class="w-full max-w-[500px] animate-slide-up relative z-10">
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center gap-2 text-2xl font-black text-white hover:text-blue-300 transition-colors drop-shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                <i class="fa-solid fa-magnifying-glass-chart"></i> BeeVote
            </a>
        </div>

        <div class="glass-panel p-8">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-black mb-2 text-white tracking-tight">Transparency Portal</h1>
                <p class="text-[11px] text-blue-200/80 font-bold uppercase tracking-widest leading-relaxed">
                    Verify the institutional identity tied to any ballot signature hash.
                </p>
            </div>

            <form action="{{ route('hash-lookup') }}" method="POST" class="space-y-6" data-no-ajax>
                @csrf
                <div class="minimal-input-group !mb-0">
                    <label class="minimal-label text-white/70">Ballot Signature Hash</label>
                    <div class="relative">
                        <input type="text" id="hash" name="hash" class="minimal-input pl-11" 
                               placeholder="Enter 0x... signature" required autofocus>
                        <i class="fa-solid fa-hashtag absolute left-4 top-1/2 -translate-y-1/2 text-white/40"></i>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-full h-14 text-[11px] font-black uppercase tracking-[0.3em] shadow-[0_0_20px_rgba(59,130,246,0.3)]">
                    Perform Identity Audit
                </button>
            </form>

            @if ($errors->any() || session('error'))
                <div class="mt-8 p-4 rounded-xl !bg-red-500/10 border border-red-500/30 text-red-400 text-[10px] font-black uppercase tracking-widest text-center">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i> {{ $errors->first() ?: session('error') }}
                </div>
            @endif

            @if (session('result'))
                <div class="mt-10 pt-10 border-t border-main/20 animate-slide-up">
                    <div class="flex items-center gap-2 text-emerald-400 font-black text-[10px] uppercase tracking-[0.2em] mb-6">
                        <i class="fa-solid fa-circle-check"></i> Identity Match Confirmed
                    </div>
                    <div class="space-y-6 p-6 rounded-xl bg-white/5 border border-white/10">
                        <div>
                            <span class="text-[9px] text-white/50 font-black uppercase tracking-widest block mb-1">Authenticated Holder</span>
                            <p class="text-lg font-black text-white">{{ session('result')->name }}</p>
                        </div>
                        <div>
                            <span class="text-[9px] text-white/50 font-black uppercase tracking-widest block mb-1">Registered Address</span>
                            <p class="text-xs font-mono font-bold text-blue-400 break-all">{{ session('result')->email }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        
        <div class="mt-10 text-center">
            <a href="{{ route('login') }}" class="text-[10px] font-black text-white/50 hover:text-white uppercase tracking-widest flex items-center justify-center gap-2 transition-colors">
                <i class="fa-solid fa-arrow-left text-xs"></i> Back to Portal Entry
            </a>
            <p class="mt-6 text-[9px] font-black text-white/30 uppercase tracking-[0.4em]">
                &copy; {{ date('Y') }} BeeVote System. Open Audit Infrastructure.
            </p>
        </div>
    </div>
</body>
</html>