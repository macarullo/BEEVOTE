@extends('layouts.dashboard', ['title' => 'Identity Details - ' . $user->name])

@section('content')
<div class="bv-page">
    <div class="mb-8">
        <a href="{{ route('admin.users.index') }}" class="bv-btn bv-btn--ghost text-xs">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to Registry
        </a>
    </div>

    <div class="bv-grid-2">
        <!-- Profile Overview -->
        <div class="flex flex-col gap-8">
            <div class="bv-card">
                <div class="bv-card__body">
                    <div class="flex items-center gap-6 mb-8">
                        @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" class="w-20 h-20 rounded-full border-2 border-[#FFB400] shadow-xl">
                        @else
                            <div class="w-20 h-20 rounded-full bg-white/5 flex items-center justify-center font-bold text-2xl text-slate-400 border-2 border-white/10">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        @endif
                        <div>
                            <h2 class="bv-card__title text-2xl" style="color: white;">{{ $user->name }}</h2>
                            <p class="bv-card__meta">{{ $user->email }}</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex justify-between py-3 border-b border-white/5">
                            <span class="bv-card__meta">Account Status</span>
                            <span class="font-bold {{ $user->status === 'active' ? 'text-green-400' : 'text-red-400' }} uppercase tracking-widest text-[10px]">
                                {{ $user->status === 'active' ? 'Operational' : 'Suspended' }}
                            </span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-white/5">
                            <span class="bv-card__meta">Role Permission</span>
                            <span class="bv-badge {{ $user->role === 'admin' ? 'bv-badge--gold' : ($user->role === 'comelec' ? 'bv-badge--blue' : 'bv-badge--outline') }}">
                                {{ strtoupper($user->role) }}
                            </span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-white/5">
                            <span class="bv-card__meta">Authenticated Via</span>
                            <span class="text-white font-bold text-xs capitalize">{{ $user->auth_method ?? 'Password' }}</span>
                        </div>
                        <div class="flex justify-between py-3">
                            <span class="bv-card__meta">Joined System</span>
                            <span class="text-white font-bold text-xs">{{ $user->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Log -->
            <div class="bv-card">
                <div class="bv-card__body">
                    <h3 class="bv-card__title mb-6" style="font-size: 16px; color: white;">Recent Security Events</h3>
                    <div class="space-y-4">
                        @php
                            $logs = \App\Models\SystemLog::where('user_id', $user->id)->latest()->limit(5)->get();
                        @endphp
                        @forelse($logs as $log)
                            <div class="p-3 bg-white/5 rounded-lg border-l-2 {{ $log->severity === 'critical' ? 'border-red-500' : ($log->severity === 'warning' ? 'border-yellow-500' : 'border-blue-500') }}">
                                <div class="flex justify-between items-start">
                                    <span class="font-bold text-white text-[11px]">{{ strtoupper($log->action) }}</span>
                                    <span class="bv-card__meta" style="font-size: 9px;">{{ $log->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="bv-card__meta mt-1" style="font-size: 10px;">{{ $log->details }}</p>
                            </div>
                        @empty
                            <p class="bv-card__meta italic text-center py-4">No security events recorded for this identity.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Management Controls -->
        <div class="flex flex-col gap-8">
            <div class="bv-card">
                <div class="bv-card__body">
                    <h3 class="bv-card__title mb-6" style="font-size: 18px; color: white;">Administrative Controls</h3>
                    
                    @if($user->id === auth()->id())
                        <div class="p-6 bg-blue-500/10 border border-blue-500/20 rounded-xl text-center">
                            <i class="fa-solid fa-shield-halved text-blue-400 text-3xl mb-4"></i>
                            <p class="bv-card__meta text-blue-300">This is your current administrator session. Self-modification is restricted for security integrity.</p>
                        </div>
                    @else
                        <!-- Role Assignment -->
                        <div class="mb-10">
                            <label class="bv-card__meta block mb-4">Institutional Role Assignment</label>
                            <form action="{{ route('admin.users.role', $user) }}" method="POST" class="flex gap-4">
                                @csrf
                                @method('PATCH')
                                <select name="role" class="bv-input flex-1">
                                    <option value="voter" {{ $user->role === 'voter' ? 'selected' : '' }}>Voter (Default)</option>
                                    <option value="comelec" {{ $user->role === 'comelec' ? 'selected' : '' }}>COMELEC Officer</option>
                                    <option value="judge" {{ $user->role === 'judge' ? 'selected' : '' }}>Pageant Judge</option>
                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>System Administrator</option>
                                </select>
                                <button type="submit" class="bv-btn bv-btn--primary">
                                    Update Role
                                </button>
                            </form>
                            <p class="bv-card__meta mt-3" style="font-size: 10px;">
                                <i class="fa-solid fa-circle-info mr-1"></i> 
                                Promoting to COMELEC allows management of elections and candidates.
                            </p>
                        </div>

                        <!-- Suspension Controls -->
                        <div class="pt-8 border-t border-white/5">
                            <label class="bv-card__meta block mb-4">Account Integrity Status</label>
                            @if($user->status === 'active')
                                <form action="{{ route('admin.users.suspend', $user) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bv-btn bv-btn--ghost w-full" style="color: #ef4444; border-color: rgba(239,68,68,0.2); background: rgba(239,68,68,0.05);">
                                        <i class="fa-solid fa-user-slash mr-2"></i> Suspend Institutional Identity
                                    </button>
                                </form>
                                <p class="bv-card__meta mt-3" style="font-size: 10px;">
                                    Suspension immediately revokes all access and terminates active sessions.
                                </p>
                            @else
                                <form action="{{ route('admin.users.activate', $user) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bv-btn bv-btn--primary w-full bg-green-600 border-green-600">
                                        <i class="fa-solid fa-user-check mr-2"></i> Re-activate Identity
                                    </button>
                                </form>
                                <p class="bv-card__meta mt-3" style="font-size: 10px;">
                                    Restores full access and permission levels to the account.
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Cryptographic Identity Card -->
            <div class="bv-card border-none bg-[#6366f1]/10">
                <div class="bv-card__body">
                    <h4 class="bv-card__title flex items-center gap-3" style="font-size: 15px; color: white;">
                        <i class="fa-solid fa-fingerprint text-[#6366f1]"></i> Cryptographic Wallet Hash
                    </h4>
                    <div class="mt-4 p-4 bg-black/20 rounded-xl">
                        <code class="bv-hash" style="font-size: 10px; color: #94a3b8; word-break: break-all;">
                            {{ $user->voter_hash ?? 'ID_PENDING_GENERATION' }}
                        </code>
                    </div>
                    <p class="bv-card__meta mt-4" style="font-size: 10px;">
                        This hash is the user's permanent, anonymous identity on the blockchain ledger. It cannot be changed once assigned.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection