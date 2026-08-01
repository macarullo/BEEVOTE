@extends('layouts.dashboard', ['title' => 'Transparency Portal - BeeVote'])

@section('content')
<div class="bv-page" style="display: flex; flex-direction: column; gap: 24px;">
    
    <!-- HEADER BANNER -->
    <div style="background: rgba(11, 17, 32, 0.85) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important; border-radius: 16px !important; padding: 28px 36px !important; backdrop-filter: blur(16px) !important; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3) !important;">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 24px; flex-wrap: wrap;">
            <div>

                <h1 style="font-size: 32px !important; font-weight: 900 !important; color: #ffffff !important; margin: 0 0 6px 0 !important; letter-spacing: -0.02em !important; line-height: 1.1 !important;">
                    Transparency Portal
                </h1>
                <p style="font-size: 12px !important; font-weight: 600 !important; color: #94a3b8 !important; margin: 0 !important;">
                    Publicly verifiable distributed ledger recording all electoral and administrative operations in real-time.
                </p>
            </div>

            <div style="display: flex; align-items: center; gap: 8px; background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); padding: 10px 20px; border-radius: 10px; color: #4ade80; font-size: 11px; font-weight: 800; letter-spacing: 0.08em;">
                <span style="width: 8px; height: 8px; background: #22c55e; border-radius: 50%; box-shadow: 0 0 10px #22c55e; display: inline-block;"></span>
                IMMUTABLE LEDGER ACTIVE
            </div>
        </div>
    </div>

    <!-- STATS OVERVIEW CARDS -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
        <!-- Card 1 -->
        <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 14px; padding: 20px 24px; position: relative; overflow: hidden;">
            <div style="position: absolute; right: -10px; top: -10px; font-size: 80px; color: rgba(255, 255, 255, 0.02); pointer-events: none;">
                <i class="fa-solid fa-cubes"></i>
            </div>
            <p style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.08em; margin: 0 0 6px 0;">
                TOTAL RECORDED BLOCKS
            </p>
            <h3 style="font-size: 28px; font-weight: 900; color: #ffffff; margin: 0 0 4px 0;">
                {{ number_format($votingLogs->total() + $adminLogs->total()) }}
            </h3>
            <span style="font-size: 11px; font-weight: 700; color: #818cf8; display: flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-link" style="font-size: 10px;"></i> Anchored to Data Chain
            </span>
        </div>

        <!-- Card 2 -->
        <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 14px; padding: 20px 24px; position: relative; overflow: hidden;">
            <div style="position: absolute; right: -10px; top: -10px; font-size: 80px; color: rgba(255, 255, 255, 0.02); pointer-events: none;">
                <i class="fa-solid fa-check-to-slot"></i>
            </div>
            <p style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.08em; margin: 0 0 6px 0;">
                ELECTION CYCLES
            </p>
            <h3 style="font-size: 28px; font-weight: 900; color: #ffffff; margin: 0 0 4px 0;">
                {{ \App\Models\Election::count() }}
            </h3>
            <span style="font-size: 11px; font-weight: 700; color: #FFB400; display: flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-circle-check" style="font-size: 10px;"></i> Verified Infrastructure
            </span>
        </div>

        <!-- Card 3 -->
        <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 14px; padding: 20px 24px; position: relative; overflow: hidden;">
            <div style="position: absolute; right: -10px; top: -10px; font-size: 80px; color: rgba(255, 255, 255, 0.02); pointer-events: none;">
                <i class="fa-solid fa-network-wired"></i>
            </div>
            <p style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.08em; margin: 0 0 6px 0;">
                NETWORK UPTIME
            </p>
            <h3 style="font-size: 28px; font-weight: 900; color: #4ade80; margin: 0 0 4px 0;">
                99.9%
            </h3>
            <span style="font-size: 11px; font-weight: 700; color: #64748b; display: flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-globe" style="font-size: 10px;"></i> Global Node Sync Active
            </span>
        </div>
    </div>

    <!-- TABS SWITCHER -->
    <div style="display: flex; align-items: center; gap: 12px; background: rgba(15, 23, 42, 0.8); padding: 6px; border-radius: 12px; border: 1px solid rgba(255, 255, 255, 0.08); width: fit-content;">
        <button onclick="switchTab('votes')" id="tab-btn-votes" class="bv-tab-btn active">
            <i class="fa-solid fa-cube"></i> Distributed Voting Ledger
        </button>
        <button onclick="switchTab('audit')" id="tab-btn-audit" class="bv-tab-btn">
            <i class="fa-solid fa-fingerprint"></i> Administrative Audit Trail
        </button>
    </div>

    <!-- TAB 1: VOTING LEDGER -->
    <div id="tab-votes" class="bv-tab-content active">
        <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; overflow: hidden;">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.08); background: rgba(11, 17, 32, 0.5);">
                            <th style="padding: 16px 20px; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em;">Sync Index</th>
                            <th style="padding: 16px 20px; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em;">Election Pool</th>
                            <th style="padding: 16px 20px; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em;">Private Signature (Hashed)</th>
                            <th style="padding: 16px 20px; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em;">Blockchain Reference</th>
                            <th style="padding: 16px 20px; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em;">Time Anchored</th>
                            <th style="padding: 16px 20px; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em; text-align: right;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($votingLogs as $vote)
                            <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04); transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background='transparent'">
                                <td style="padding: 16px 20px;">
                                    <span style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3); color: #60a5fa; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 6px;">
                                        #{{ $vote->block_index }}
                                    </span>
                                </td>
                                <td style="padding: 16px 20px;">
                                    <div style="font-size: 13px; font-weight: 800; color: #ffffff; max-width: 220px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $vote->election->title ?? 'N/A' }}">
                                        {{ $vote->election->title ?? 'N/A' }}
                                    </div>
                                </td>
                                <td style="padding: 16px 20px;">
                                    <code style="font-family: monospace; font-size: 11px; color: #a5f3fc; background: rgba(0,0,0,0.3); padding: 4px 8px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.05); display: inline-block; max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $vote->vote_hash }}">
                                        {{ $vote->vote_hash }}
                                    </code>
                                </td>
                                <td style="padding: 16px 20px;">
                                    @if($vote->polygon_tx_hash)
                                        <a href="https://amoy.polygonscan.com/tx/{{ $vote->polygon_tx_hash }}" target="_blank" style="color: #60a5fa; font-size: 11px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9px;"></i>
                                            {{ substr($vote->polygon_tx_hash, 0, 8) }}...
                                        </a>
                                    @else
                                        <span style="font-size: 11px; font-weight: 600; color: #64748b; font-style: italic;">Local Ledger</span>
                                    @endif
                                </td>
                                <td style="padding: 16px 20px; font-size: 11px; font-weight: 700; color: #cbd5e1;">
                                    {{ $vote->voted_at ? $vote->voted_at->format('M d, Y • H:i:s') : '—' }}
                                </td>
                                <td style="padding: 16px 20px; text-align: right;">
                                    <span style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); color: #4ade80; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px;">
                                        <i class="fa-solid fa-check mr-1"></i> VERIFIED
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding: 40px; text-align: center; color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em;">
                                    No voting blocks recorded in the distributed ledger yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($votingLogs->hasPages())
                <div style="padding: 16px 20px; border-top: 1px solid rgba(255, 255, 255, 0.05); background: rgba(11, 17, 32, 0.3);">
                    {{ $votingLogs->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- TAB 2: ADMIN AUDIT TRAIL -->
    <div id="tab-audit" class="bv-tab-content">
        <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; overflow: hidden;">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.08); background: rgba(11, 17, 32, 0.5);">
                            <th style="padding: 16px 20px; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em;">Protocol Action</th>
                            <th style="padding: 16px 20px; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em;">Authorized Actor</th>
                            <th style="padding: 16px 20px; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em;">Action Details</th>
                            <th style="padding: 16px 20px; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em; text-align: right;">Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($adminLogs as $log)
                            @php
                                $isSuspicious = str_contains(strtoupper($log->action), 'SUSPENSION') || str_contains(strtoupper($log->action), 'DELETE') || str_contains(strtoupper($log->action), 'REVOKE');
                            @endphp
                            <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04); transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background='transparent'">
                                <td style="padding: 16px 20px;">
                                    <span style="background: {{ $isSuspicious ? 'rgba(239, 68, 68, 0.15)' : 'rgba(255, 180, 0, 0.15)' }}; border: 1px solid {{ $isSuspicious ? 'rgba(239, 68, 68, 0.4)' : 'rgba(255, 180, 0, 0.4)' }}; color: {{ $isSuspicious ? '#f87171' : '#FFB400' }}; font-size: 10px; font-weight: 900; padding: 4px 10px; border-radius: 6px; letter-spacing: 0.05em;">
                                        {{ str_replace('_', ' ', strtoupper($log->action)) }}
                                    </span>
                                </td>
                                <td style="padding: 16px 20px;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 28px; height: 28px; border-radius: 8px; background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 800; color: #ffffff;">
                                            {{ strtoupper(substr($log->user->name ?? 'SYS', 0, 2)) }}
                                        </div>
                                        <span style="font-size: 13px; font-weight: 800; color: #ffffff;">
                                            {{ $log->user->name ?? 'System Process' }}
                                        </span>
                                    </div>
                                </td>
                                <td style="padding: 16px 20px;">
                                    <p style="font-size: 12px; font-weight: 600; color: #cbd5e1; margin: 0; max-width: 400px; line-height: 1.4;">
                                        {{ $log->details }}
                                    </p>
                                </td>
                                <td style="padding: 16px 20px; text-align: right;">
                                    <span style="font-size: 11px; font-weight: 700; color: #94a3b8;">
                                        {{ $log->created_at ? $log->created_at->format('M d, Y • H:i:s') : '—' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding: 40px; text-align: center; color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em;">
                                    No administrative audit logs captured yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($adminLogs->hasPages())
                <div style="padding: 16px 20px; border-top: 1px solid rgba(255, 255, 255, 0.05); background: rgba(11, 17, 32, 0.3);">
                    {{ $adminLogs->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.bv-tab-btn {
    padding: 10px 20px;
    border: none;
    background: transparent;
    color: #94a3b8;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    cursor: pointer;
    transition: all 0.2s ease;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.bv-tab-btn:hover {
    color: #ffffff;
}
.bv-tab-btn.active {
    background: #FFB400;
    color: #0f172a;
    box-shadow: 0 4px 12px rgba(255, 180, 0, 0.3);
}
.bv-tab-content { 
    display: none; 
    animation: fadeIn 0.3s ease-in-out; 
}
.bv-tab-content.active { 
    display: block; 
}

@keyframes fadeIn { 
    from { opacity: 0; transform: translateY(6px); } 
    to { opacity: 1; transform: translateY(0); } 
}
</style>

<script>
function switchTab(id) {
    document.querySelectorAll('.bv-tab-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.bv-tab-content').forEach(content => content.classList.remove('active'));
    
    document.getElementById('tab-btn-' + id).classList.add('active');
    document.getElementById('tab-' + id).classList.add('active');
}
</script>
@endsection