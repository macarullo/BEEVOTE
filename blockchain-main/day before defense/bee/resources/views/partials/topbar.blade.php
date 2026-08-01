<header class="bv-topbar">
    <div class="flex items-center gap-4">
        <button id="mobile-toggle" class="bv-btn bv-btn--ghost bv-hamburger lg:hidden" style="width: 40px; height: 40px; padding: 0;" onclick="document.getElementById('sidebar').classList.toggle('open');">
            <i class="fa-solid fa-bars"></i>
        </button>
        <h1 class="bv-topbar-title">
            {{ (auth()->check() && in_array(auth()->user()->role, ['admin', 'comelec'])) ? 'System Administration' : ($title ?? 'Electoral Portal') }}
        </h1>
    </div>

    <div class="flex items-center gap-4">
        <!-- Blockchain Status Indicators -->
        <div class="hidden md:flex items-center gap-6">
            <div class="flex items-center gap-2.5">
                <span class="bv-card__meta" style="font-size: 9px;">Nodes: Verified</span>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="bv-card__meta" style="font-size: 9px;">Network: Secured</span>
            </div>
        </div>

        <!-- User Status Indicator -->
        <div class="hidden sm:flex items-center gap-4 px-5 py-2.5 rounded-full border border-white/5 bg-white/5">
            <span class="bv-card__meta" style="color: rgba(255,255,255,0.8); font-size: 9px;">Secure Portal Active</span>
        </div>
    </div>
</header>