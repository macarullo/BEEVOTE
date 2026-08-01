@extends('layouts.dashboard', ['title' => 'My Profile - BeeVote'])

@section('content')
<!-- Custom Styles: Polished Dark Navy & Consistent Design System -->
<style>
    .eval-header-card {
        background-color: #101c30 !important;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
    }

    .bv-custom-card {
        background: #101c30 !important;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        transition: all 0.2s ease;
    }

    .bv-custom-card:hover {
        border-color: rgba(255, 255, 255, 0.15);
    }

    /* Custom Avatar Interactive Upload Styling */
    .bv-profile-avatar-wrapper {
        position: relative;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        cursor: pointer;
        overflow: hidden;
        border: 2px solid rgba(255, 180, 0, 0.3);
        background: rgba(255, 255, 255, 0.05);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .bv-profile-avatar-wrapper:hover {
        border-color: #FFB400;
        box-shadow: 0 0 20px rgba(255, 180, 0, 0.2);
    }

    .bv-profile-avatar-wrapper:hover .bv-avatar-overlay {
        opacity: 1;
    }

    .bv-avatar-overlay {
        position: absolute;
        inset: 0;
        background: rgba(11, 19, 36, 0.7);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #FFB400;
        opacity: 0;
        transition: opacity 0.2s ease;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        gap: 4px;
    }

    .bv-input-custom {
        background: rgba(255, 255, 255, 0.03) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
        border-radius: 12px !important;
        padding: 12px 16px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        width: 100% !important;
        transition: all 0.2s ease;
    }

    .bv-input-custom:focus {
        border-color: #FFB400 !important;
        outline: none !important;
        box-shadow: 0 0 0 3px rgba(255, 180, 0, 0.15) !important;
    }

    .bv-btn-custom-action {
        background: #FFB400 !important;
        border: none !important;
        color: #0b1324 !important;
        border-radius: 12px !important;
        padding: 12px 24px !important;
        font-size: 12px !important;
        font-weight: 900 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        box-shadow: 0 4px 12px rgba(255, 180, 0, 0.2);
        transition: all 0.2s ease;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .bv-btn-custom-action:hover {
        background: #e6a200 !important;
        color: #0b1324 !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(255, 180, 0, 0.3);
    }

    .bv-btn-custom-secondary {
        background: rgba(255, 255, 255, 0.06) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
        border-radius: 12px !important;
        padding: 12px 24px !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        transition: all 0.2s ease;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        cursor: pointer;
    }

    .bv-btn-custom-secondary:hover {
        background: rgba(255, 255, 255, 0.1) !important;
        border-color: rgba(255, 255, 255, 0.15);
    }

    .bv-btn-custom-danger {
        background: rgba(239, 68, 68, 0.1) !important;
        border: 1px solid rgba(239, 68, 68, 0.3) !important;
        color: #ef4444 !important;
        border-radius: 12px !important;
        padding: 12px 24px !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        transition: all 0.2s ease;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
    }

    .bv-btn-custom-danger:hover {
        background: rgba(239, 68, 68, 0.2) !important;
        border-color: rgba(239, 68, 68, 0.5);
    }
</style>

<div class="bv-page" style="padding: 24px 32px 64px 32px !important; min-height: 100vh;">
    <!-- Profile Banner / Header Card -->
    <div class="eval-header-card" style="padding: 32px; margin-bottom: 32px;">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            
            <div class="flex items-center gap-6">
                <!-- Interactive Avatar Upload Form -->
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="avatar-form">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="name" value="{{ auth()->user()->name }}">
                    <input type="hidden" name="email" value="{{ auth()->user()->email }}">

                    <label for="avatar-input" class="bv-profile-avatar-wrapper">
                        @php
                            $user = auth()->user();
                            $hasManualAvatar = $user->avatar_url && (str_contains($user->avatar_url, 'avatars/') || str_contains($user->avatar_url, 'storage/'));
                            $names = explode(' ', $user->name);
                            $initials = strtoupper(substr($names[0], 0, 1) . (isset($names[1]) ? substr($names[1], 0, 1) : substr($names[0], 1, 1)));
                            $avatarUrl = $user->avatar_url . '?t=' . time();
                        @endphp

                        @if($hasManualAvatar)
                            <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div style="font-size: 28px; font-weight: 900; color: #FFB400;">
                                {{ $initials }}
                            </div>
                        @endif

                        <div class="bv-avatar-overlay">
                            <i class="fa-solid fa-camera text-base"></i>
                            <span>Upload</span>
                        </div>

                        <input type="file" id="avatar-input" name="avatar" style="display: none !important;" onchange="this.form.submit()">
                    </label>
                </form>

                <div>
                    <h1 style="font-size: 24px; font-weight: 900; color: white; margin: 0 0 6px 0;">{{ auth()->user()->name }}</h1>
                    <p style="font-size: 12px; font-weight: 600; color: rgba(255, 255, 255, 0.45); margin: 0 0 12px 0;">{{ auth()->user()->email }}</p>
                    <div>
                        <span style="font-size: 9px; font-weight: 800; text-transform: uppercase; background: rgba(255, 180, 0, 0.15); color: #FFB400; padding: 4px 12px; border-radius: 6px; border: 1px solid rgba(255, 180, 0, 0.3);">
                            {{ strtoupper(auth()->user()->role) }}
                        </span>
                    </div>
                </div>
            </div>

            <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.06); padding: 14px 20px; border-radius: 12px; display: flex; align-items: center; gap: 10px; color: rgba(255, 255, 255, 0.7); font-size: 11px; font-weight: 700;">
                <i class="fa-solid fa-shield-halved text-[#FFB400]"></i>
                <span>Institutional Verified Profile</span>
            </div>
        </div>

        @error('avatar')
            <div style="margin-top: 12px; color: #ef4444; font-size: 11px; font-weight: 700;">
                <i class="fa-solid fa-triangle-exclamation mr-1"></i> {{ $message }}
            </div>
        @enderror

        @if (session('status') === 'profile-updated')
            <div style="margin-top: 12px; color: #22c55e; font-size: 11px; font-weight: 700;">
                <i class="fa-solid fa-circle-check mr-1"></i> Profile updated successfully.
            </div>
        @endif
    </div>

    <!-- Grid Layout: Profile Details & Activity/Actions (Separated into two distinct containers with a clear gap) -->
    <div style="display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 24px;">
        
        <!-- Left Column: Verified Identity (7 cols) -->
        <div style="grid-column: span 7 / span 7;" class="space-y-6">
            <div class="bv-custom-card" style="padding: 32px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid rgba(255, 255, 255, 0.06);">
                    <h3 style="font-size: 18px; font-weight: 900; color: white; margin: 0; display: flex; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-id-card text-[#FFB400]"></i> Verified Identity
                    </h3>
                    <button type="button" onclick="toggleEditContainer()" id="edit-toggle-btn" class="bv-btn-custom-action" style="padding: 8px 16px !important; font-size: 11px !important;">
                        <i class="fa-solid fa-pen-to-square mr-2"></i> Edit Profile
                    </button>
                </div>

                <!-- VIEW MODE CONTAINER -->
                <div id="view-mode-container" class="space-y-5">
                    <div class="flex items-center gap-4 pb-5" style="border-bottom: 1px solid rgba(255, 255, 255, 0.04);">
                        <div style="width: 44px; height: 44px; background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 180, 0, 0.3); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #FFB400; flex-shrink: 0;">
                            <i class="fa-solid fa-user text-xs"></i>
                        </div>
                        <div>
                            <div style="font-size: 10px; font-weight: 800; color: rgba(255, 255, 255, 0.4); text-transform: uppercase;">Legal Name</div>
                            <div style="font-size: 14px; font-weight: 800; color: white; margin-top: 2px;">{{ auth()->user()->name }}</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pb-5" style="border-bottom: 1px solid rgba(255, 255, 255, 0.04);">
                        <div style="width: 44px; height: 44px; background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 180, 0, 0.3); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #FFB400; flex-shrink: 0;">
                            <i class="fa-solid fa-envelope text-xs"></i>
                        </div>
                        <div>
                            <div style="font-size: 10px; font-weight: 800; color: rgba(255, 255, 255, 0.4); text-transform: uppercase;">Institutional Email</div>
                            <div style="font-size: 14px; font-weight: 800; color: white; margin-top: 2px;">{{ auth()->user()->email }}</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pb-5" style="border-bottom: 1px solid rgba(255, 255, 255, 0.04);">
                        <div style="width: 44px; height: 44px; background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 180, 0, 0.3); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #FFB400; flex-shrink: 0;">
                            <i class="fa-solid fa-shield-halved text-xs"></i>
                        </div>
                        <div>
                            <div style="font-size: 10px; font-weight: 800; color: rgba(255, 255, 255, 0.4); text-transform: uppercase;">Account Permission</div>
                            <div style="font-size: 14px; font-weight: 800; color: white; text-transform: capitalize; margin-top: 2px;">{{ auth()->user()->role }}</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div style="width: 44px; height: 44px; background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 180, 0, 0.3); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #FFB400; flex-shrink: 0;">
                            <i class="fa-brands fa-google text-xs"></i>
                        </div>
                        <div>
                            <div style="font-size: 10px; font-weight: 800; color: rgba(255, 255, 255, 0.4); text-transform: uppercase;">Authentication Provider</div>
                            <div style="font-size: 14px; font-weight: 800; color: white; margin-top: 2px;">Google Workspace</div>
                        </div>
                    </div>
                </div>

                <!-- EDIT MODE CONTAINER (Hidden by Default) -->
                <div id="edit-mode-container" style="display: none;">
                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label style="display: block; font-size: 10px; font-weight: 800; color: rgba(255, 255, 255, 0.5); text-transform: uppercase; margin-bottom: 8px;">Legal Name</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="bv-input-custom" required>
                            @error('name')
                                <span style="color: #ef4444; font-size: 11px; font-weight: 700; margin-top: 4px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label style="display: block; font-size: 10px; font-weight: 800; color: rgba(255, 255, 255, 0.5); text-transform: uppercase; margin-bottom: 8px;">Institutional Email</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="bv-input-custom" required>
                            @error('email')
                                <span style="color: #ef4444; font-size: 11px; font-weight: 700; margin-top: 4px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label style="display: block; font-size: 10px; font-weight: 800; color: rgba(255, 255, 255, 0.5); text-transform: uppercase; margin-bottom: 8px;">Account Permission</label>
                            <input type="text" value="{{ strtoupper(auth()->user()->role) }}" class="bv-input-custom" disabled style="opacity: 0.6; cursor: not-allowed;">
                        </div>

                        <div>
                            <label style="display: block; font-size: 10px; font-weight: 800; color: rgba(255, 255, 255, 0.5); text-transform: uppercase; margin-bottom: 8px;">Authentication Provider</label>
                            <input type="text" value="Google Workspace" class="bv-input-custom" disabled style="opacity: 0.6; cursor: not-allowed;">
                        </div>

                        <div style="display: flex; gap: 12px; padding-top: 8px;">
                            <button type="submit" class="bv-btn-custom-action">
                                <i class="fa-solid fa-floppy-disk mr-2"></i> Save Changes
                            </button>
                            <button type="button" onclick="toggleEditContainer()" class="bv-btn-custom-secondary" style="width: auto !important;">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Cryptographic Identity Section Inside Card -->
                <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid rgba(255, 255, 255, 0.06);">
                    <h4 style="font-size: 15px; font-weight: 900; color: white; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-fingerprint text-[#6366f1]"></i> Cryptographic Identity
                    </h4>

                    <div style="margin-bottom: 16px;">
                        <div style="font-size: 10px; font-weight: 800; color: rgba(255, 255, 255, 0.4); text-transform: uppercase; margin-bottom: 8px;">Secure Hash Identifier</div>
                        <div class="flex items-center gap-4" style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.06); padding: 14px 16px; border-radius: 12px;">
                            <div id="hash-masked" style="font-family: monospace; color: #6366f1; font-size: 13px; font-weight: 700;">
                                ••••••••••••••••••••••••••••••
                            </div>
                            <div id="hash-real" style="display: none; font-family: monospace; font-size: 11px; color: #94a3b8; word-break: break-all;">
                                {{ auth()->user()->voter_hash ?? 'HASH_PENDING_VERIFICATION' }}
                            </div>
                            <button type="button" onclick="toggleHash()" style="background: rgba(255, 255, 255, 0.06); border: none; color: white; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; cursor: pointer; margin-left: auto; transition: background 0.2s;">
                                <i id="toggle-icon" class="fa-solid fa-eye text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <div style="background: rgba(255, 180, 0, 0.05); border: 1px solid rgba(255, 180, 0, 0.15); padding: 14px 16px; border-radius: 12px; display: flex; align-items: center; gap: 12px;">
                        <i class="fa-solid fa-circle-check text-[#FFB400] text-sm"></i>
                        <div>
                            <div style="font-size: 10px; font-weight: 900; color: #FFB400; text-transform: uppercase;">Master Link Status</div>
                            <div style="font-size: 11px; font-weight: 800; color: white; text-transform: uppercase; margin-top: 2px;">Verified Institutional Identity</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Recent Activity & Quick Actions as SEPARATED individual cards with proper vertical spacing (5 cols) -->
        <div style="grid-column: span 5 / span 5;" class="flex flex-col gap-6">
            
            <!-- Recent Activity Card -->
            <div class="bv-custom-card" style="padding: 32px;">
                <h3 style="font-size: 18px; font-weight: 900; color: white; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid rgba(255, 255, 255, 0.06);">
                    Recent Activity
                </h3>

                <div class="space-y-6">
                    <div class="flex gap-4 items-start pb-5" style="border-bottom: 1px solid rgba(255, 255, 255, 0.04);">
                        <div style="width: 40px; height: 40px; background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); color: #22c55e; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fa-solid fa-check text-xs"></i>
                        </div>
                        <div class="flex-1">
                            <div style="font-size: 13px; font-weight: 800; color: white;">System Access</div>
                            <div style="font-size: 11px; font-weight: 600; color: rgba(255, 255, 255, 0.45); margin-top: 2px;">Authenticated via Google MFA</div>
                        </div>
                        <div style="font-size: 10px; font-weight: 700; color: rgba(255, 255, 255, 0.4);">
                            {{ \Carbon\Carbon::parse(auth()->user()->last_login_at ?? 'now')->diffForHumans() }}
                        </div>
                    </div>

                    <div style="display: flex; gap: 10px; font-size: 12px; font-weight: 600; color: rgba(255, 255, 255, 0.5); font-style: italic; background: rgba(255, 255, 255, 0.02); padding: 14px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.04);">
                        <i class="fa-solid fa-clock-rotate-left" style="margin-top: 2px; color: #FFB400;"></i>
                        <span>Voting history is encrypted and visible only after election audits are complete.</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Card (Separated with its own border card and spacing) -->
            <div class="bv-custom-card" style="padding: 32px;">
                <h3 style="font-size: 18px; font-weight: 900; color: white; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid rgba(255, 255, 255, 0.06);">
                    Quick Actions
                </h3>

                <div class="space-y-4">
                    <a href="{{ route('voter.verify') }}" class="bv-btn-custom-secondary" style="border: 1px solid rgba(255, 180, 0, 0.3) !important; color: #FFB400 !important;">
                        <i class="fa-solid fa-shield-halved mr-2"></i> Verify Cryptographic Hash
                    </a>

                    <form method="POST" action="{{ route('logout') }}" style="margin: 0; padding-top: 16px; border-top: 1px solid rgba(255, 255, 255, 0.06);">
                        @csrf
                        <button type="submit" class="bv-btn-custom-danger">
                            <i class="fa-solid fa-arrow-right-from-bracket mr-2"></i> Sign Out Securely
                        </button>
                    </form>
                </div>
            </div>

        </div>

    </div>
</div>

<script>
    function toggleHash() {
        const masked = document.getElementById('hash-masked');
        const real = document.getElementById('hash-real');
        const icon = document.getElementById('toggle-icon');

        if (masked.style.display === 'none') {
            masked.style.display = 'block';
            real.style.display = 'none';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        } else {
            masked.style.display = 'none';
            real.style.display = 'block';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        }
    }

    function toggleEditContainer() {
        const viewMode = document.getElementById('view-mode-container');
        const editMode = document.getElementById('edit-mode-container');
        const editBtn = document.getElementById('edit-toggle-btn');

        if (viewMode.style.display === 'none') {
            viewMode.style.display = 'block';
            editMode.style.display = 'none';
            editBtn.innerHTML = '<i class="fa-solid fa-pen-to-square mr-2"></i> Edit Profile';
            editBtn.classList.remove('bv-btn-custom-secondary');
            editBtn.classList.add('bv-btn-custom-action');
        } else {
            viewMode.style.display = 'none';
            editMode.style.display = 'block';
            editBtn.innerHTML = '<i class="fa-solid fa-xmark mr-2"></i> Close Edit';
            editBtn.classList.remove('bv-btn-custom-action');
            editBtn.classList.add('bv-btn-custom-secondary');
        }
    }
</script>
@endsection