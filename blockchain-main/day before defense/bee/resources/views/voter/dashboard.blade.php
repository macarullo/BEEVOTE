@extends('layouts.dashboard', ['title' => 'Electoral Portal'])

@section('content')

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
        transform: translateY(-2px);
    }

    /* Custom style for the yellow action buttons */
    .bv-btn-custom-action {
        background: #FFB400 !important;
        border: none !important;
        color: #0b1324 !important;
        border-radius: 12px !important;
        padding: 10px 20px !important;
        font-size: 11px !important;
        font-weight: 900 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        box-shadow: 0 4px 12px rgba(255, 180, 0, 0.2);
        transition: all 0.2s ease;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .bv-btn-custom-action:hover {
        background: #e6a200 !important;
        color: #0b1324 !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(255, 180, 0, 0.3);
    }
</style>

<div class="bv-page" style="padding: 24px 32px !important; min-height: 100vh;">
    
    <!-- Active Elections Section -->
    <div class="bv-section" style="margin-bottom: 48px;">
        <div class="bv-section__heading" style="margin-bottom: 24px;">
            <div class="flex items-center justify-between">
                <h2 class="bv-page-heading" style="font-size: 24px; font-weight: 900; color: #ffffff; letter-spacing: -0.5px; margin: 0;">Active Ballots</h2>
                <div class="flex items-center gap-2">
                    <span class="bv-card__meta" style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: rgba(255, 255, 255, 0.5);">Real-time Feed</span>
                </div>
            </div>
        </div>

        <div class="bv-grid-2" style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px;">
            @forelse ($elections ?? [] as $election)
                @php
                    $hasVoted = in_array($election->id ?? $election['id'], $votedElectionIds ?? []);
                    $status = strtolower($election->status ?? $election['status'] ?? '');
                @endphp
                <div class="bv-custom-card {{ $hasVoted ? 'opacity-80' : '' }}" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div class="bv-card__body" style="padding: 28px;">
                        <div class="bv-card__header" style="justify-content: space-between; display: flex; align-items: center; margin-bottom: 16px;">
                            <div class="flex items-center gap-2">
                                @if($status === 'active')
                                    <span class="bv-badge--active" style="font-size: 9px; font-weight: 800; text-transform: uppercase; background: rgba(59, 130, 246, 0.15); color: #3b82f6; padding: 4px 10px; border-radius: 6px;">ACTIVE</span>
                                @else
                                    <span class="bv-badge bv-badge--outline" style="font-size: 9px; font-weight: 800; text-transform: uppercase;">{{ strtoupper($status) }}</span>
                                @endif
                                
                                @if ($hasVoted)
                                    <span class="bv-badge--ballot-cast" style="font-size: 9px; font-weight: 800; text-transform: uppercase; background: rgba(34, 197, 94, 0.15); color: #22c55e; padding: 4px 10px; border-radius: 6px;">BALLOT CAST</span>
                                @endif
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="bv-card__title" style="font-size: 20px; font-weight: 900; color: white; margin-bottom: 8px;">
                                @php
                                    // Safely access title whether $election is an object or array
                                    if (is_array(
                                        $election
                                    )) {
                                        $title = $election['title'] ?? $election['title'] ?? null;
                                    } else {
                                        $title = $election->title ?? null;
                                    }
                                @endphp
                                {{ $title ?? 'Untitled Election' }}
                            </h3>
                            <p class="bv-card__desc" style="font-size: 13px; color: rgba(255, 255, 255, 0.6); line-height: 1.5; margin-bottom: 0;">The electoral pool is currently open for secure participant voting. Ensure your choices are finalized before submitting.</p>
                        </div>

                        <div class="bv-divider" style="height: 1px; background: rgba(255, 255, 255, 0.06); margin: 20px 0;"></div>

                        <div class="flex items-center justify-between">
                            <div class="bv-card__meta" style="font-size: 11px; font-weight: 700; color: rgba(255, 255, 255, 0.4); text-transform: uppercase;">
                                @php
                                    // Safely resolve end date for object or array and avoid parsing null
                                    if (is_array($election)) {
                                        $endRaw = $election['end_date'] ?? $election['endDate'] ?? null;
                                    } else {
                                        $endRaw = $election->end_date ?? $election->endDate ?? null;
                                    }
                                @endphp
                                Ends {{ $endRaw ? \Carbon\Carbon::parse($endRaw)->format('M d, Y') : 'TBD' }}
                            </div>

                            @if ($hasVoted)
                                <span class="bv-badge--vote-cast" style="color: #22c55e; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">✓ VOTE CAST</span>
                            @else
                                <a href="{{ route('voter.candidates', $election->id ?? $election['id']) }}" class="bv-btn-custom-action">
                                    ENTER BOOTH
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 bv-custom-card flex flex-col items-center justify-center gap-4 text-center" style="border-style: dashed; grid-column: span 2 / span 2;">
                    <div class="bv-card__icon" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); color: #64748b; width: 64px; height: 64px; font-size: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <h3 class="bv-card__title" style="font-size: 18px; font-weight: 800; color: white; margin-bottom: 4px;">No Active Pools</h3>
                    <p class="bv-card__desc" style="font-size: 13px; color: rgba(255, 255, 255, 0.45); margin: 0;">There are currently no elections available for participation.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Verification Protocols Section -->
    <div class="bv-section" style="margin-bottom: 48px;">
        <h2 class="bv-section__heading" style="font-size: 22px; font-weight: 900; color: #ffffff; margin-bottom: 24px;">Verification Protocols</h2>
        <div class="bv-grid-3" style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px;">
            
            <!-- Anonymity -->
            <div class="bv-custom-card">
                <div class="bv-card__body" style="padding: 28px;">
                    <div class="bv-card__header" style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px;">
                        <div class="bv-card__icon" style="background: rgba(59,130,246,0.1); color: #3b82f6; width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                            <i class="fa-solid fa-mask"></i>
                        </div>
                        <h4 class="bv-card__title" style="font-size: 16px; font-weight: 800; color: white; margin: 0;">Anonymity</h4>
                    </div>
                    <p class="bv-card__desc" style="font-size: 13px; color: rgba(255, 255, 255, 0.6); line-height: 1.5; margin: 0;">Your identity is cryptographically separated from your ballot choice before recording.</p>
                </div>
            </div>

            <!-- Blockchain Proof -->
            <div class="bv-custom-card">
                <div class="bv-card__body" style="padding: 28px;">
                    <div class="bv-card__header" style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px;">
                        <div class="bv-card__icon" style="background: rgba(99,102,241,0.1); color: #818cf8; width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                            <i class="fa-solid fa-link"></i>
                        </div>
                        <h4 class="bv-card__title" style="font-size: 16px; font-weight: 800; color: white; margin: 0;">Blockchain Proof</h4>
                    </div>
                    <p class="bv-card__desc" style="font-size: 13px; color: rgba(255, 255, 255, 0.6); line-height: 1.5; margin: 0;">Every vote is anchored to the Polygon network for immutable third-party verification.</p>
                </div>
            </div>

            <!-- Audit Ledger -->
            <div class="bv-custom-card">
                <div class="bv-card__body" style="padding: 28px;">
                    <div class="bv-card__header" style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px;">
                        <div class="bv-card__icon" style="background: rgba(16,185,129,0.1); color: #10b981; width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                            <i class="fa-solid fa-list-check"></i>
                        </div>
                        <h4 class="bv-card__title" style="font-size: 16px; font-weight: 800; color: white; margin: 0;">Audit Ledger</h4>
                    </div>
                    <p class="bv-card__desc" style="font-size: 13px; color: rgba(255, 255, 255, 0.6); line-height: 1.5; margin: 0;">Publicly verify that your specific ballot was counted without compromising privacy.</p>
                </div>
            </div>

        </div>
    </div>

    <!-- Transparency Feed -->
    <div class="bv-section">
        @include('partials.transparency-feed', ['title' => 'Personal Electoral Log', 'logs' => $logs ?? []])
    </div>
</div>
@endsection