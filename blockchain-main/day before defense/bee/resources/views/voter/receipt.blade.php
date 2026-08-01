@extends('layouts.dashboard', ['title' => 'Ballot Certification'])

@section('content')
<div class="bv-page" style="display:flex; align-items:flex-start; justify-content:center;">

    <div class="bv-receipt-shell">

        {{-- ── HEADER ── --}}
        <div class="bv-receipt-header">
            <div class="bv-receipt-header__brand">
                <img src="{{ asset('images/logo.png') }}" alt="BeeVote" style="height:22px; width:auto; opacity:0.8;">
                <span class="bv-receipt-header__label">OFFICIAL CRYPTOGRAPHIC RECEIPT</span>
            </div>

            <h1 class="bv-receipt-title">{{ $receipt['election'] }}</h1>
        </div>

        {{-- ── DATA TABLE ── --}}
        <div class="bv-receipt-body">

            <div class="bv-receipt-row">
                <span class="bv-receipt-key">BLOCKCHAIN HEIGHT</span>
                <span class="bv-receipt-val bv-receipt-val--gold">#{{ $receipt['block_index'] }}</span>
            </div>

            <div class="bv-receipt-row">
                <span class="bv-receipt-key">DIGITAL SIGNATURE</span>
                <span class="bv-receipt-val"
                      style="cursor:pointer; display:flex; align-items:center; gap:8px;"
                      onclick="copyHash('{{ $receipt['vote_hash'] }}')"
                      title="Click to copy full hash">
                    {{ substr($receipt['vote_hash'], 0, 10) }}...{{ substr($receipt['vote_hash'], -8) }}
                    <i class="fa-regular fa-copy" style="font-size:11px; opacity:0.5;" id="copy-icon"></i>
                </span>
            </div>

            <div class="bv-receipt-row">
                <span class="bv-receipt-key">PROTOCOL ID</span>
                <span class="bv-receipt-val">{{ strtoupper(substr(md5($receipt['election']), 0, 12)) }}</span>
            </div>

            <div class="bv-receipt-row bv-receipt-row--last">
                <span class="bv-receipt-key">ISSUE DATE &amp; TIME</span>
                <div style="text-align:right;">
                    <div class="bv-receipt-val">{{ \Carbon\Carbon::parse($receipt['voted_at'])->format('M d, Y') }}</div>
                    <div class="bv-receipt-val" style="color:rgba(255,255,255,0.5); font-size:11px;">
                        {{ \Carbon\Carbon::parse($receipt['voted_at'])->timezone('Asia/Manila')->format('h:i:s A T') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- ── ANCHOR STATUS + QR ── --}}
        <div class="bv-receipt-anchor">
            <div class="bv-receipt-anchor__status">
                <span class="bv-receipt-key" style="margin-bottom:10px;">NETWORK ANCHOR STATUS</span>
                @if($receipt['polygon_tx_hash'] ?? null)
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
                        <div class="bv-receipt-dot bv-receipt-dot--green"></div>
                        <span class="bv-receipt-anchor__badge bv-receipt-anchor__badge--confirmed">CONFIRMED</span>
                    </div>
                    <a href="https://amoy.polygonscan.com/tx/{{ $receipt['polygon_tx_hash'] }}"
                       target="_blank"
                       style="font-family:monospace; font-size:10px; color:#22c55e; text-decoration:underline;">
                        L2: {{ substr($receipt['polygon_tx_hash'], 0, 12) }}...
                    </a>
                @else
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                        <div class="bv-receipt-dot bv-receipt-dot--pulse"></div>
                        <span class="bv-receipt-anchor__badge bv-receipt-anchor__badge--awaiting">AWAITING</span>
                    </div>
                    <span style="font-size:10px; font-weight:700; color:rgba(255,255,255,0.25); letter-spacing:0.1em; text-transform:uppercase;">
                        Pending L2 Anchor
                    </span>
                @endif
            </div>

            {{-- QR Code --}}
            <div class="bv-receipt-qr">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode(url('/verify/' . $receipt['vote_hash'])) }}&color=ffffff&bgcolor=000000&margin=4"
                     alt="Verification QR"
                     style="width:88px; height:88px; display:block; border-radius:4px;">
            </div>
        </div>

        {{-- ── SECURITY NOTICE ── --}}
        <div class="bv-receipt-notice">
            <i class="fa-solid fa-shield-halved" style="color:rgba(255,255,255,0.4); flex-shrink:0;"></i>
            <span>
                <strong style="color:rgba(255,255,255,0.7);">Security Notice:</strong>
                This document serves as permanent cryptographic proof of your ballot's inclusion.
                Candidate choices are encrypted on-device.
            </span>
        </div>

        {{-- ── ACTIONS ── --}}
        <div class="bv-receipt-actions">
            <button onclick="window.print()" class="bv-receipt-btn bv-receipt-btn--print">
                <i class="fa-solid fa-print"></i> PRINT RECEIPT
            </button>
            <a href="{{ route('voter.dashboard') }}" class="bv-receipt-btn bv-receipt-btn--ghost">
                RETURN TO DASHBOARD
            </a>
        </div>

    </div>
</div>

<style>
/* ── RECEIPT SHELL ── */
.bv-receipt-shell {
    width: 100%;
    max-width: 560px;
    background: rgba(8, 16, 40, 0.95);
    border: 1px solid rgba(255, 180, 0, 0.35);
    border-top: 2px solid rgba(255, 180, 0, 0.5);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 0 60px rgba(255, 180, 0, 0.05), 0 32px 64px rgba(0,0,0,0.6);
}

/* ── HEADER ── */
.bv-receipt-header {
    padding: 28px 32px 24px;
    background: rgba(255,255,255,0.02);
    border-bottom: 1px solid rgba(255,255,255,0.05);
    text-align: center;
}
.bv-receipt-header__brand {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 16px;
}
.bv-receipt-header__label {
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.3);
}
.bv-receipt-title {
    font-size: 20px;
    font-weight: 800;
    color: white;
    margin: 0;
    letter-spacing: -0.01em;
}

/* ── DATA TABLE ── */
.bv-receipt-body {
    padding: 0 32px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}
.bv-receipt-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 0;
    border-bottom: 1px solid rgba(255,255,255,0.04);
}
.bv-receipt-row--last { border-bottom: none; }
.bv-receipt-key {
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.3);
}
.bv-receipt-val {
    font-family: 'JetBrains Mono', 'Roboto Mono', monospace;
    font-size: 12px;
    font-weight: 700;
    color: rgba(255,255,255,0.85);
}
.bv-receipt-val--gold { color: #FFB400; font-size: 18px; }

/* ── ANCHOR ── */
.bv-receipt-anchor {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 32px;
    background: rgba(255,255,255,0.02);
    border-top: 1px solid rgba(255,255,255,0.05);
    border-bottom: 1px solid rgba(255,255,255,0.05);
}
.bv-receipt-anchor__status {
    display: flex;
    flex-direction: column;
}
.bv-receipt-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}
.bv-receipt-dot--green { background: #22c55e; box-shadow: 0 0 8px #22c55e; }
.bv-receipt-dot--pulse {
    background: #FFB400;
    animation: bv-pulse 1.5s infinite;
}
.bv-receipt-anchor__badge {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
}
.bv-receipt-anchor__badge--confirmed { color: #22c55e; }
.bv-receipt-anchor__badge--awaiting  { color: #FFB400; }

/* ── QR ── */
.bv-receipt-qr {
    padding: 6px;
    background: white;
    border-radius: 6px;
}

/* ── NOTICE ── */
.bv-receipt-notice {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 16px 32px;
    font-size: 11px;
    color: rgba(255,255,255,0.4);
    line-height: 1.7;
    background: rgba(0,0,0,0.2);
    border-bottom: 1px solid rgba(255,255,255,0.04);
}

/* ── ACTIONS ── */
.bv-receipt-actions {
    padding: 24px 32px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.bv-receipt-btn {
    width: 100%;
    padding: 14px 20px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s;
}
.bv-receipt-btn--print {
    background: #FFB400;
    border: none;
    color: #000;
}
.bv-receipt-btn--print:hover {
    background: #ffc933;
    box-shadow: 0 0 20px rgba(255,180,0,0.4);
}
.bv-receipt-btn--ghost {
    background: transparent;
    border: 1px solid rgba(255,180,0,0.25);
    color: #FFB400;
}
.bv-receipt-btn--ghost:hover {
    background: rgba(255,180,0,0.06);
    border-color: rgba(255,180,0,0.5);
}

/* ── PRINT STYLES ── */
@media print {
    .bv-sidebar, .bv-topbar, .bv-receipt-actions { display: none !important; }
    .bv-page { padding: 0 !important; }
    .bv-receipt-shell {
        border: 1px solid #ccc !important;
        box-shadow: none !important;
        max-width: 100% !important;
    }
}
</style>

<script>
function copyHash(hash) {
    navigator.clipboard.writeText(hash).then(() => {
        const icon = document.getElementById('copy-icon');
        icon.className = 'fa-solid fa-check';
        icon.style.color = '#22c55e';
        icon.style.opacity = '1';
        setTimeout(() => {
            icon.className = 'fa-regular fa-copy';
            icon.style.color = '';
            icon.style.opacity = '0.5';
        }, 2000);
    });
}
</script>
@endsection