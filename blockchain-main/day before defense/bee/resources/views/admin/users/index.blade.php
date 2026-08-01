@extends('layouts.dashboard', ['title' => 'System User Management'])

@section('content')
<!-- Custom Styles: Polished Dark Navy & Consistent Design System -->
<style>
    .eval-header-card {
        background-color: #101c30 !important;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
    }
    
    /* Custom Pagination Styling overriding Laravel/Tailwind pagination completely */
    .bv-pagination nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #101c30 !important;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 16px 24px;
    }
    .bv-pagination svg {
        width: 16px;
        height: 16px;
        color: #0b1324 !important;
        display: inline-block;
        vertical-align: middle;
    }
    
    /* Force absolute selector specificity for ALL pagination elements including previous, next, numbers, and wrappers */
    .bv-pagination nav a,
    .bv-pagination nav button,
    .bv-pagination nav span,
    .bv-pagination .relative.inline-flex,
    .bv-pagination span[rel="prev"] > * ,
    .bv-pagination span[rel="next"] > *,
    .bv-pagination a[rel="prev"],
    .bv-pagination a[rel="next"] {
        background: #FFB400 !important;
        border: none !important;
        color: #0b1324 !important;
        border-radius: 12px !important;
        padding: 12px 20px !important;
        font-size: 12px !important;
        font-weight: 900 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        box-shadow: 0 4px 12px rgba(255, 180, 0, 0.2);
        transition: all 0.2s ease;
        text-decoration: none !important;
    }
    
    .bv-pagination nav a:hover {
        background: #e6a200 !important;
        color: #0b1324 !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(255, 180, 0, 0.3);
    }

    /* Disabled state for Previous/Next */
    .bv-pagination span[aria-disabled="true"] a,
    .bv-pagination span[aria-disabled="true"] span,
    .bv-pagination span[aria-disabled="true"] .relative.inline-flex {
        background: rgba(255, 255, 255, 0.04) !important;
        color: rgba(255, 255, 255, 0.2) !important;
        box-shadow: none !important;
        cursor: not-allowed;
        border: 1px solid rgba(255, 255, 255, 0.06) !important;
    }
    
    .bv-pagination span[aria-disabled="true"] svg {
        color: rgba(255, 255, 255, 0.2) !important;
    }

    /* Current active page indicator */
    .bv-pagination span[aria-current="page"] span,
    .bv-pagination span[aria-current="page"] .relative.inline-flex {
        background: #0b1324 !important;
        color: #FFB400 !important;
        border: 1px solid rgba(255, 180, 0, 0.3) !important;
        box-shadow: none !important;
    }

    .bv-pagination p.text-sm.text-gray-700 {
        color: rgba(255, 255, 255, 0.5) !important;
        font-size: 12px !important;
    }
</style>

<div class="bv-page" style="padding: 24px 32px !important; min-height: 100vh;">
    
    <!-- TOP HEADER CONTAINER (Consistent Dark Navy Theme) -->
    <div class="eval-header-card" style="padding: 32px; margin-bottom: 32px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 900; color: #ffffff; letter-spacing: -0.5px; margin: 0; line-height: 1.2;">
                Identity Registry
            </h1>
            <p style="font-size: 13px; font-weight: 600; color: rgba(255, 255, 255, 0.45); margin-top: 4px; margin-bottom: 0;">
                Manage institutional roles and system permissions for all accounts.
            </p>
        </div>
    </div>

    <!-- Filters & Search (Added mb-8 for proper spacing from the table container) -->
    <div class="bv-card mb-8" style="background: #101c30 !important; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; margin-bottom: 32px !important;">
        <div class="bv-card__body" style="padding: 24px;">
            <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative flex items-center">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 absolute" style="left: 16px; pointer-events: none;"></i>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Search by name or email..." 
                           class="bv-input w-full" style="background: rgba(255, 255, 255, 0.04); border-color: rgba(255, 255, 255, 0.1); color: #ffffff; padding-left: 44px;">
                </div>
                <div class="w-full md:w-48">
                    <select name="role" class="bv-input w-full" onchange="this.form.submit()" style="background: #0b1324; border-color: rgba(255, 255, 255, 0.1); color: #ffffff;">
                        <option value="">All Roles</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="comelec" {{ request('role') == 'comelec' ? 'selected' : '' }}>COMELEC</option>
                        <option value="voter" {{ request('role') == 'voter' ? 'selected' : '' }}>Voter</option>
                    </select>
                </div>
                <button type="submit" class="bv-btn bv-btn--primary">
                    <i class="fa-solid fa-filter mr-2"></i> Apply Filters
                </button>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bv-card overflow-hidden" style="background: #101c30 !important; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; margin-bottom: 32px !important;">
        <div class="bv-card__body p-0">
            <div class="bv-table-container">
                <table class="bv-table" style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.08);">
                            <th style="padding: 16px 24px; color: rgba(255, 255, 255, 0.6); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">User Identity</th>
                            <th style="padding: 16px 24px; color: rgba(255, 255, 255, 0.6); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">Current Role</th>
                            <th style="padding: 16px 24px; color: rgba(255, 255, 255, 0.6); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">Institutional Status</th>
                            <th style="padding: 16px 24px; color: rgba(255, 255, 255, 0.6); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">Last Active</th>
                            <th class="text-right" style="padding: 16px 24px; color: rgba(255, 255, 255, 0.6); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">Operations</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04); transition: background 0.2s;" onmouseover="this.style.background='rgba(255, 255, 255, 0.02)'" onmouseout="this.style.background='transparent'">
                                <td style="padding: 16px 24px;">
                                    <div class="flex items-center gap-4">
                                        @if($user->avatar_url)
                                            <img src="{{ $user->avatar_url }}" 
                                                 style="width: 40px; height: 40px; min-width: 40px; border-radius: 50%; object-fit: cover; border: 1px solid rgba(255,255,255,0.1);">
                                        @else
                                            <div style="width: 40px; height: 40px; min-width: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; color: #94a3b8; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08);">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-bold text-white" style="font-size: 14px;">{{ $user->name }}</div>
                                            <div class="bv-card__meta" style="font-size: 10px; color: rgba(255, 255, 255, 0.45);">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 16px 24px;">
                                    <span class="bv-badge {{ 
                                        $user->role === 'admin' ? 'bv-badge--gold' : 
                                        ($user->role === 'comelec' ? 'bv-badge--blue' : 'bv-badge--outline') 
                                    }}">
                                        {{ strtoupper($user->role) }}
                                    </span>
                                </td>
                                <td style="padding: 16px 24px;">
                                    @if($user->status === 'active')
                                        <span class="text-green-400 flex items-center gap-2 text-xs font-bold uppercase tracking-widest">
                                            Operational
                                        </span>
                                    @else
                                        <span class="text-red-400 flex items-center gap-2 text-xs font-bold uppercase tracking-widest">
                                            Suspended
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 16px 24px;">
                                    <div class="bv-card__meta" style="font-size: 11px; color: rgba(255, 255, 255, 0.5);">
                                        {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}
                                    </div>
                                </td>
                                <td class="text-right" style="padding: 16px 24px;">
                                    <div class="flex justify-end items-center gap-2">
                                        <a href="{{ route('admin.users.show', $user) }}" class="bv-btn bv-btn--ghost" style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                            <i class="fa-solid fa-user-gear text-xs"></i>
                                        </a>
                                        
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.role', $user) }}" method="POST" class="m-0">
                                                @csrf
                                                @method('PATCH')
                                                <select name="role" onchange="this.form.submit()" class="bv-input py-1 px-2 text-[10px] w-24 bg-white/5" style="background: rgba(255, 255, 255, 0.04); border-color: rgba(255, 255, 255, 0.1); color: #ffffff; border-radius: 6px;">
                                                    <option value="voter" {{ $user->role === 'voter' ? 'selected' : '' }} style="background: #101c30; color: #fff;">Voter</option>
                                                    <option value="comelec" {{ $user->role === 'comelec' ? 'selected' : '' }} style="background: #101c30; color: #fff;">COMELEC</option>
                                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }} style="background: #101c30; color: #fff;">Admin</option>
                                                </select>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-20 text-slate-500 italic" style="padding: 60px 0; color: rgba(255, 255, 255, 0.4);">
                                    No institutional identities found matching your criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-8 bv-pagination">
        {{ $users->links() }}
    </div>
</div>
@endsection