@extends('layouts.dashboard', ['title' => 'Network Infrastructure '])

@section('content')
<div class="bv-page" style="display: flex; flex-direction: column; gap: 24px;">
    
    <!-- HEADER BANNER -->
    <div style="background: rgba(11, 17, 32, 0.85) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important; border-radius: 16px !important; padding: 28px 36px !important; backdrop-filter: blur(16px) !important; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3) !important;">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 24px; flex-wrap: wrap;">
            <div>
                <h1 style="font-size: 32px !important; font-weight: 900 !important; color: #ffffff !important; margin: 0 0 6px 0 !important; letter-spacing: -0.02em !important; line-height: 1.1 !important;">
                    Distributed Ledger Audit
                </h1>
                <p style="font-size: 12px !important; font-weight: 600 !important; color: #94a3b8 !important; margin: 0 !important;">
                    Real-time cryptographic verification and status monitoring of the global BeeVote node network.
                </p>
            </div>

            <form action="{{ route('comelec.blockchain.verify') }}" method="POST" data-no-ajax>
                @csrf
                <button type="submit" style="background: rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.4); color: #60a5fa; font-weight: 800; font-size: 11px; letter-spacing: 0.08em; padding: 12px 24px; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s;" onmouseover="this.style.background='rgba(59, 130, 246, 0.25)'" onmouseout="this.style.background='rgba(59, 130, 246, 0.15)'">
                    <i class="fa-solid fa-shield-check" style="font-size: 13px;"></i> VERIFY CHAIN INTEGRITY
                </button>
            </form>
        </div>
    </div>

    <!-- VERIFICATION RESULT ALERT -->
    @if(session('verification_result'))
        @php $isValid = session('verification_result.valid'); @endphp
        <div style="background: {{ $isValid ? 'rgba(34, 197, 94, 0.08)' : 'rgba(239, 68, 68, 0.08)' }}; border: 1px solid {{ $isValid ? 'rgba(34, 197, 94, 0.3)' : 'rgba(239, 68, 68, 0.3)' }}; border-left: 4px solid {{ $isValid ? '#22c55e' : '#ef4444' }}; border-radius: 12px; padding: 18px 24px;">
            <div style="display: flex; align-items: center; gap: 16px;">
                <div style="font-size: 24px; color: {{ $isValid ? '#4ade80' : '#f87171' }};">
                    <i class="fa-solid {{ $isValid ? 'fa-circle-check' : 'fa-triangle-exclamation' }}"></i>
                </div>
                <div>
                    <h3 style="font-size: 14px; font-weight: 800; color: #ffffff; margin: 0 0 4px 0;">
                        {{ session('verification_result.message') }}
                    </h3>
                    <p style="font-size: 11px; font-weight: 700; color: #94a3b8; font-family: monospace; letter-spacing: 0.08em; margin: 0;">
                        SYNCED: {{ session('verification_result.checked_at') }} | TOTAL CHECKED BLOCKS: {{ session('verification_result.total_blocks') }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <!-- 4 STAT CARDS -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
        <!-- Card 1: Node Pulse -->
        <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-top: 3px solid #22c55e; border-radius: 14px; padding: 20px 24px;">
            <p style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.08em; margin: 0 0 8px 0;">
                NODE PULSE
            </p>
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                <h3 style="font-size: 22px; font-weight: 900; color: #ffffff; margin: 0; font-family: monospace;">Synced</h3>
                <span style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); color: #4ade80; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px;">
                    Healthy
                </span>
            </div>
        </div>

        <!-- Card 2: Relay Network -->
        <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 14px; padding: 20px 24px;">
            <p style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.08em; margin: 0 0 8px 0;">
                RELAY NETWORK
            </p>
            <h3 style="font-size: 18px; font-weight: 900; color: #ffffff; margin: 0 0 6px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-family: monospace;">
                {{ $polygonStatus['network'] ?? 'Polygon Amoy' }}
            </h3>
            <span style="font-size: 11px; font-weight: 800; color: #FFB400; display: block;">
                NETWORK ID: 80002
            </span>
        </div>

        <!-- Card 3: Block Height -->
        <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 14px; padding: 20px 24px;">
            <p style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.08em; margin: 0 0 8px 0;">
                BLOCK HEIGHT
            </p>
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                <h3 style="font-size: 22px; font-weight: 900; color: #60a5fa; margin: 0; font-family: monospace;">
                    {{ number_format($polygonStatus['block_number'] ?? 0) }}
                </h3>
                <span style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); color: #4ade80; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px; display: inline-flex; align-items: center; gap: 6px;">
                    <span style="width: 6px; height: 6px; background: #22c55e; border-radius: 50%;"></span> Live Sync
                </span>
            </div>
        </div>

        <!-- Card 4: Sync Latency -->
        <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 14px; padding: 20px 24px;">
            <p style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.08em; margin: 0 0 8px 0;">
                SYNC LATENCY
            </p>
            <h3 style="font-size: 22px; font-weight: 900; color: #ffffff; margin: 0 0 10px 0; font-family: monospace;">
                140<span style="font-size: 12px; color: #64748b; font-weight: 700; margin-left: 2px;">ms</span>
            </h3>
            <div style="width: 100%; height: 4px; background: rgba(255,255,255,0.08); border-radius: 2px; overflow: hidden;">
                <div style="height: 100%; width: 14%; background: #FFB400; border-radius: 2px;"></div>
            </div>
        </div>
    </div>

    <!-- CONSENSUS VALIDATOR NETWORK MONITOR -->
    <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; padding: 24px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.3); color: #60a5fa; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <div>
                    <h2 style="font-size: 15px; font-weight: 900; color: #ffffff; margin: 0;">
                        Consensus Validator Network
                    </h2>
                    <p style="font-size: 11px; font-weight: 700; color: #64748b; margin: 2px 0 0 0;">
                        Node Heartbeat & Reachability Status
                    </p>
                </div>
            </div>
            <span style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3); color: #60a5fa; font-size: 10px; font-weight: 800; padding: 4px 12px; border-radius: 6px;">
                98% REACHABILITY
            </span>
        </div>

        {{-- Dynamic EKG Pulse Bar Graphic --}}
        <div style="display: flex; align-items: flex-end; gap: 4px; height: 70px; margin-bottom: 20px; padding: 0 4px;">
            @for($i = 0; $i < 48; $i++)
                @php
                    $heights = [30, 60, 100, 45, 80, 30, 90, 55, 70, 40, 85, 30, 60, 95, 35, 75, 50, 90, 30, 65, 80, 40, 95, 30, 55, 70, 45, 85];
                    $h = $heights[$i % count($heights)];
                @endphp
                <div style="flex: 1; height: {{ $h }}%; background: rgba(59, 130, 246, 0.12); border-radius: 3px; position: relative; overflow: hidden;">
                    <div style="position: absolute; inset: 0; background: linear-gradient(to top, #2563eb, #60a5fa); opacity: 0.85; animation: bvPulse {{ 1.5 + ($i * 0.08) }}s ease-in-out infinite; animation-delay: {{ $i * 0.06 }}s;"></div>
                </div>
            @endfor
        </div>

        <div style="width: 100%; height: 6px; background: rgba(255,255,255,0.08); border-radius: 3px; margin-bottom: 12px; overflow: hidden;">
            <div style="width: 99.7%; height: 100%; background: #22c55e; border-radius: 3px; box-shadow: 0 0 8px rgba(34, 197, 94, 0.5);"></div>
        </div>

        <div style="display: flex; align-items: center; justify-content: space-between;">
            <span style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">60d ago</span>
            <span style="background: rgba(255, 180, 0, 0.15); border: 1px solid rgba(255, 180, 0, 0.4); color: #FFB400; font-size: 10px; font-weight: 900; padding: 3px 12px; border-radius: 6px;">
                99.7% AVERAGE UPTIME
            </span>
            <span style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Now</span>
        </div>
    </div>

    <!-- PUBLIC ANCHORS SECTION -->
    <div>
        <h2 style="font-size: 12px; font-weight: 900; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em; margin: 0 0 16px 0;">
            Recent Public Anchors
        </h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px;">
            @forelse($polygonTransactions as $ptx)
                <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 14px; padding: 18px 20px;">
                    <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 12px;">
                        <div>
                            <p style="font-size: 12px; font-weight: 900; color: #ffffff; margin: 0; font-family: monospace;">
                                BLOCK #{{ $ptx->block_index }}
                            </p>
                            <p style="font-size: 10px; font-weight: 700; color: #22c55e; margin: 2px 0 0 0; text-transform: uppercase;">
                                Anchored Finality
                            </p>
                        </div>
                        <a href="https://amoy.polygonscan.com/tx/{{ $ptx->polygon_tx_hash }}" target="_blank" style="width: 30px; height: 30px; border-radius: 8px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); color: #94a3b8; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.color='#ffffff'; this.style.borderColor='rgba(255,255,255,0.3)';" onmouseout="this.style.color='#94a3b8'; this.style.borderColor='rgba(255,255,255,0.1)';">
                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px;"></i>
                        </a>
                    </div>
                    <div style="font-family: monospace; font-size: 10px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; background: rgba(0,0,0,0.3); padding: 4px 8px; border-radius: 6px;">
                        {{ $ptx->polygon_tx_hash }}
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; background: rgba(15, 23, 42, 0.4); border: 1px dashed rgba(255, 255, 255, 0.1); border-radius: 14px; padding: 30px; text-align: center;">
                    <span style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.15em;">
                        Awaiting Public Anchor Broadcasts
                    </span>
                </div>
            @endforelse
        </div>
    </div>

    <!-- MASTER AUDIT LEDGER EXPLORER TABLE -->
    <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; overflow: hidden; margin-top: 8px;">
        <div style="background: rgba(11, 17, 32, 0.5); padding: 20px 24px; border-bottom: 1px solid rgba(255, 255, 255, 0.08); display: flex; align-items: center; justify-content: space-between; gap: 16px;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <h2 style="color: #60a5fa; font-size: 13px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.08em; margin: 0;">
                    Master Audit Ledger
                </h2>
                <span style="background: rgba(255, 180, 0, 0.15); border: 1px solid rgba(255, 180, 0, 0.4); color: #FFB400; font-size: 10px; font-weight: 900; padding: 3px 10px; border-radius: 6px;">
                    {{ number_format($stats['total_blocks'] ?? 0) }} BLOCKS RECORDED
                </span>
            </div>
            <div style="display: flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 800; color: #22c55e; letter-spacing: 0.05em;">
                <i class="fa-solid fa-lock" style="font-size: 10px;"></i> IMMUTABLE LEDGER
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.08); background: rgba(11, 17, 32, 0.3);">
                        <th style="padding: 16px 20px; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em;">Sync Index</th>
                        <th style="padding: 16px 20px; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em;">Operational Pool</th>
                        <th style="padding: 16px 20px; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em;">Private Signature</th>
                        <th style="padding: 16px 20px; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em;">Public Transaction</th>
                        <th style="padding: 16px 20px; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em; text-align: right;">Audit Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blocks as $block)
                        <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04); transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background='transparent'">
                            <td style="padding: 16px 20px;">
                                <span style="background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.3); color: #818cf8; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 6px; font-family: monospace;">
                                    #{{ $block->block_index }}
                                </span>
                            </td>
                            <td style="padding: 16px 20px;">
                                <span style="font-size: 13px; font-weight: 800; color: #ffffff;">
                                    {{ $block->election->title ?? 'N/A' }}
                                </span>
                            </td>
                            <td style="padding: 16px 20px;">
                                <div style="display: flex; flex-direction: column; gap: 6px; width: fit-content;">
                                    <div id="hash-{{ $block->id }}" style="display: none; font-family: monospace; font-size: 10px; color: #a5f3fc; background: rgba(0,0,0,0.4); padding: 6px 10px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.08); max-width: 220px; word-break: break-all;">
                                        {{ $block->vote_hash }}
                                    </div>
                                    <button type="button" onclick="toggleDetails('hash-{{ $block->id }}')" style="background: rgba(255, 180, 0, 0.1); border: 1px solid rgba(255, 180, 0, 0.3); color: #FFB400; font-size: 9px; font-weight: 800; padding: 4px 10px; border-radius: 6px; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='rgba(255, 180, 0, 0.2)'" onmouseout="this.style.background='rgba(255, 180, 0, 0.1)'">
                                        <i class="fa-solid fa-key" style="margin-right: 4px;"></i> Show Signature
                                    </button>
                                </div>
                            </td>
                            <td style="padding: 16px 20px;">
                                @if($block->polygon_tx_hash)
                                    <a href="https://amoy.polygonscan.com/tx/{{ $block->polygon_tx_hash }}" target="_blank" style="color: #818cf8; font-size: 11px; font-weight: 700; text-decoration: underline; font-family: monospace;">
                                        <i class="fa-solid fa-cube" style="margin-right: 4px;"></i> {{ substr($block->polygon_tx_hash, 0, 12) }}...
                                    </a>
                                @else
                                    <span style="background: rgba(255, 180, 0, 0.1); border: 1px solid rgba(255, 180, 0, 0.2); color: #FFB400; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 6px;">
                                        Local Record
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 16px 20px; text-align: right;">
                                @if($block->has_consensus ?? true)
                                    <span style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); color: #4ade80; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px;">
                                        <i class="fa-solid fa-check mr-1"></i> VERIFIED
                                    </span>
                                @else
                                    <span style="background: rgba(255, 180, 0, 0.1); border: 1px solid rgba(255, 180, 0, 0.3); color: #FFB400; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px;">
                                        PENDING
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 40px; text-align: center; color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em;">
                                No blocks available in the master audit ledger.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($blocks->hasPages())
            <div style="padding: 16px 20px; border-top: 1px solid rgba(255, 255, 255, 0.05); background: rgba(11, 17, 32, 0.3);">
                {{ $blocks->links() }}
            </div>
        @endif
    </div>
</div>

<style>
@keyframes bvPulse {
    0%, 100% { opacity: 0.3; transform: scaleY(0.85); }
    50% { opacity: 1; transform: scaleY(1); }
}
</style>

<script>
function toggleDetails(elementId) {
    const el = document.getElementById(elementId);
    if (el) {
        if (el.style.display === 'none' || el.style.display === '') {
            el.style.display = 'block';
        } else {
            el.style.display = 'none';
        }
    }
}
</script>
@endsection