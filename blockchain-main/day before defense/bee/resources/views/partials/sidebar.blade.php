<aside id="sidebar" class="bv-sidebar">
    <div class="bv-sidebar__header" style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 24px 16px; text-align: center;">
        <a href="/" class="bv-sidebar__brand" style="display: flex; flex-direction: column; align-items: center; gap: 12px; text-decoration: none;">
            <img src="{{ asset('images/logo.png') }}" alt="BeeVote Logo" style="width: 48px; height: 48px; object-fit: contain;">
            <span style="font-size: 22px; font-weight: 800; color: #fff; letter-spacing: -0.02em;">Bee<span class="check-v" style="color: #FFB400;">V</span>ote</span>
        </a>
    </div>

    @auth
        <div class="bv-sidebar__user">
            @if(Auth::user()->avatar_url)
                <img src="{{ Auth::user()->avatar_url }}"
                    style="width:36px; height:36px; border-radius:50%; object-fit:cover; border: 2px solid #FFB400;"
                    referrerpolicy="no-referrer">
            @else
                <div class="bv-avatar" style="width: 36px; height: 36px;">{{ substr(Auth::user()->name, 0, 2) }}</div>
            @endif

            <div class="flex-grow min-w-0">
                <div class="font-bold text-white truncate" style="font-size: 14px;">{{ auth()->user()->name }}</div>
                <div class="bv-card__meta capitalize flex items-center gap-2 mt-1">
                    {{ auth()->user()->role }}
                </div>
            </div>
        </div>

        <nav class="bv-sidebar__nav">
            @if(auth()->user()->role === 'judge')
                <!-- 1. Dashboard Link -->
                <a href="{{ route('judge.dashboard') }}"
                    class="bv-nav-item {{ request()->routeIs('judge.dashboard') && !request()->has('view') ? 'bv-nav-item--active' : '' }}">
                    <i class="fa-solid fa-chart-pie"></i> Dashboard
                </a>

                <div class="bv-sidebar__section-title mt-4 mb-2 px-6 text-[10px] font-black text-slate-500 tracking-widest uppercase"></div>
                
<!-- 2. Assigned Events Link na may query parameter para lumipat at mag-load -->
                <a href="{{ route('judge.dashboard', ['view' => 'events']) }}"
                    class="bv-nav-item {{ request()->input('view') === 'events' || request()->routeIs('judge.score-sheet*') ? 'bv-nav-item--active' : '' }}">
                    <i class="fa-solid fa-clipboard-list"></i> Assigned Events
                </a>
            @else
                <!-- Dashboard Link para sa ibang roles -->
                <a href="{{ route(auth()->user()->role . '.dashboard') }}"
                    class="bv-nav-item {{ request()->routeIs('*.dashboard') ? 'bv-nav-item--active' : '' }}">
                    <i class="fa-solid {{ auth()->user()->role === 'voter' ? 'fa-house-user' : 'fa-chart-pie' }}"></i> Dashboard
                </a>
            @endif

            @if(auth()->user()->role === 'comelec')
                <div class="bv-sidebar__section-title mt-4 mb-2 px-6 text-[10px] font-black text-slate-500 tracking-widest uppercase"></div>
                
                <a href="{{ route('comelec.elections.index') }}"
                    class="bv-nav-item {{ request()->routeIs('comelec.elections.*') ? 'bv-nav-item--active' : '' }}">
                    <i class="fa-solid fa-calendar-days mr-2"></i> Events
                </a>

                <a href="{{ route('comelec.candidates.all') }}"
                    class="bv-nav-item {{ request()->routeIs('comelec.candidates.*') ? 'bv-nav-item--active' : '' }}">
                    <i class="fa-solid fa-users"></i> Candidates
                </a>
                
                <a href="{{ route('comelec.results.index') }}"
                    class="bv-nav-item {{ request()->routeIs('comelec.results.*') ? 'bv-nav-item--active' : '' }}">
                    <i class="fa-solid fa-trophy"></i> Results
                </a>
            @endif

            @if(auth()->user()->role === 'voter')
                <a href="{{ route('voter.elections') }}"
                    class="bv-nav-item {{ request()->routeIs('voter.elections') ? 'bv-nav-item--active' : '' }}">
                    <i class="fa-solid fa-person-booth"></i> Voting Booth
                </a>
            @endif

            @if(in_array(auth()->user()->role, ['admin', 'comelec']))
                <a href="{{ route('transparency.portal') }}"
                    class="bv-nav-item {{ request()->routeIs('transparency.portal') ? 'bv-nav-item--active' : '' }}">
                    <i class="fa-solid fa-eye"></i> Transparency Portal
                </a>
            @endif

            @if(in_array(auth()->user()->role, ['admin', 'comelec']))
                <a href="{{ route('comelec.blockchain') }}"
                    class="bv-nav-item {{ request()->routeIs('*.blockchain') ? 'bv-nav-item--active' : '' }}">
                    <i class="fa-solid fa-list-check"></i> Blockchain Audit
                </a>
            @endif

            <a href="{{ route('profile.edit') }}"
                class="bv-nav-item {{ request()->routeIs('profile.edit') ? 'bv-nav-item--active' : '' }}">
                <i class="fa-solid fa-user-gear"></i> Settings
            </a>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.users.index') }}"
                    class="bv-nav-item {{ request()->routeIs('admin.users.*') ? 'bv-nav-item--active' : '' }}">
                    <i class="fa-solid fa-users-gear"></i> User Management
                </a>

                <a href="{{ route('admin.errors') }}"
                    class="bv-nav-item {{ request()->routeIs('admin.errors') ? 'bv-nav-item--active' : '' }}">
                    <i class="fa-solid fa-shield-heart"></i> System Health
                </a>
            @endif
        </nav>

    @endauth
</aside>