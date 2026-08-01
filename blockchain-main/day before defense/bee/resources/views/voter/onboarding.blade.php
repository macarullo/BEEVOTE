@extends('layouts.dashboard', ['title' => 'Academic Affiliation'])

@section('content')
<div class="bv-page" style="display: flex; align-items: flex-start; justify-content: center;">
    <div style="max-width: 860px; width: 100%;">

        {{-- ── STEP PROGRESS INDICATOR ── --}}
        <div class="bv-onboard-steps" id="step-tracker">
            <div class="bv-onboard-step bv-onboard-step--done" id="step-1">
                <div class="bv-onboard-step__circle"><i class="fa-solid fa-check"></i></div>
                <span class="bv-onboard-step__label">Identity Verification</span>
            </div>
            <div class="bv-onboard-step__line bv-onboard-step__line--done" id="line-1"></div>

            <div class="bv-onboard-step bv-onboard-step--active" id="step-2">
                <div class="bv-onboard-step__circle" id="step-2-circle">2</div>
                <span class="bv-onboard-step__label">College Selection</span>
            </div>
            <div class="bv-onboard-step__line" id="line-2"></div>

            <div class="bv-onboard-step" id="step-3">
                <div class="bv-onboard-step__circle" id="step-3-circle">3</div>
                <span class="bv-onboard-step__label">Complete</span>
            </div>
        </div>

        {{-- ── HEADER ── --}}
        <div style="text-align: center; margin-bottom: 40px;">
            <div class="bv-card__icon" style="width: 72px; height: 72px; font-size: 2rem; background: rgba(255,180,0,0.1); border-color: rgba(255,180,0,0.2); color: #FFB400; margin: 0 auto 20px;">
                <i class="fa-solid fa-building-columns"></i>
            </div>
            <h1 style="font-size: 2rem; font-weight: 900; color: white; margin: 0 0 10px; letter-spacing: -0.02em;">Select Your College</h1>
            <p class="bv-card__meta" style="max-width: 480px; margin: 0 auto; font-size: 13px; line-height: 1.7;">
                Choose your academic department to synchronize your digital ballot with the correct local representatives.
            </p>
        </div>

        {{-- ── COLLEGE GRID ── --}}
        <form action="{{ route('voter.onboarding.update') }}" method="POST" data-no-ajax id="onboarding-form">
            @csrf
            <div class="bv-grid-3" style="margin-bottom: 32px;">
                @foreach([
                    'CCS'       => ['name' => 'Computer Studies',      'icon' => 'fa-code',             'color' => '255,180,0'],
                    'CTHBM'     => ['name' => 'Tourism & Business',     'icon' => 'fa-briefcase',        'color' => '34,197,94'],
                    'CEA'       => ['name' => 'Engineering & Arch.',    'icon' => 'fa-compass-drafting', 'color' => '248,250,252'],
                    'CSPC-BUHI' => ['name' => 'CSPC Buhi Campus',       'icon' => 'fa-location-dot',     'color' => '236,72,153'],
                    'CTDE'      => ['name' => 'Tech. & Dev. Education', 'icon' => 'fa-chalkboard-user',  'color' => '59,130,246'],
                    'CAS'       => ['name' => 'Arts and Sciences',      'icon' => 'fa-palette',          'color' => '239,68,68'],
                    'CHS'       => ['name' => 'Health and Science',     'icon' => 'fa-heart-pulse',      'color' => '167,139,250'],
                ] as $code => $info)
                    <label class="bv-college-card-label" data-code="{{ $code }}" data-name="{{ $info['name'] }}">
                        <input type="radio" name="college" value="{{ $code }}" class="bv-college-radio" required>

                        <div class="bv-college-card" style="--icon-r: {{ $info['color'] }};">
                            {{-- Gold checkmark badge --}}
                            <div class="bv-college-card__check">
                                <i class="fa-solid fa-check"></i>
                            </div>

                            <div style="display:flex; flex-direction:column; align-items:center; gap:16px; text-align:center;">
                                <div class="bv-college-card__icon">
                                    <i class="fa-solid {{ $info['icon'] }}"></i>
                                </div>
                                <div>
                                    <div class="bv-college-card__code">{{ $code }}</div>
                                    <div class="bv-college-card__name">{{ $info['name'] }}</div>
                                </div>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>

            {{-- ── SUBMIT BUTTON ── --}}
            <div style="text-align: center;">
                <button type="button" id="finalize-btn" class="bv-onboard-submit" disabled onclick="openConfirmModal()">
                    <i class="fa-solid fa-lock" id="btn-lock"></i>
                    <span id="btn-text">SELECT A COLLEGE TO CONTINUE</span>
                    <i class="fa-solid fa-arrow-right" id="btn-arrow" style="display:none;"></i>
                </button>
            </div>
        </form>

        {{-- ── FOOTER ── --}}
        <div style="margin-top: 40px; padding-top: 24px; border-top: 1px solid rgba(255,255,255,0.05); display:flex; align-items:center; justify-content:center; gap:10px;">
            <span class="bv-card__meta">This selection determines your College Representative ballot slot</span>
        </div>
    </div>
</div>

{{-- ── CONFIRMATION MODAL ── --}}
<div id="confirm-modal" class="bv-modal-backdrop">
    <div class="bv-modal-card" id="modal-confirm-panel">
        <div class="bv-modal-card__icon">
            <i class="fa-solid fa-building-columns"></i>
        </div>
        <h2 class="bv-modal-title">Confirm Your College</h2>
        <p class="bv-modal-body">
            You have selected <strong id="modal-code" style="color:#FFB400;"></strong> —
            <em id="modal-name" style="color:rgba(255,255,255,0.85);"></em>.
            <br>This will determine the local representatives on your ballot.
        </p>
        <div class="bv-modal-warning">
            <i class="fa-solid fa-triangle-exclamation" style="color:#FFB400;"></i>
            This selection cannot be changed after submission
        </div>
        <div style="display:flex; gap:12px;">
            <button onclick="closeConfirmModal()" class="bv-modal-btn bv-modal-btn--ghost">← Go Back</button>
            <button onclick="beginProcessing()" class="bv-modal-btn bv-modal-btn--primary">
                <i class="fa-solid fa-check"></i> Confirm & Finalize
            </button>
        </div>
    </div>

    {{-- ── PROCESSING PANEL ── --}}
    <div class="bv-modal-card" id="modal-processing-panel" style="display:none; text-align:center;">
        <div class="bv-processing-ring">
            <div class="bv-processing-ring__inner"></div>
            <i class="fa-solid fa-link-slash bv-processing-ring__icon" id="proc-icon"></i>
        </div>
        <h2 class="bv-modal-title" id="proc-title">Securing Affiliation</h2>
        <p class="bv-modal-body" id="proc-body">Anchoring your college selection to the Polygon Ledger...</p>

        <div class="bv-proc-steps">
            <div class="bv-proc-step" id="ps-1">
                <span>Verifying identity token</span>
            </div>
            <div class="bv-proc-step" id="ps-2">
                <span>Writing affiliation hash</span>
            </div>
            <div class="bv-proc-step" id="ps-3">
                <span>Confirming blockchain record</span>
            </div>
        </div>
    </div>

    {{-- ── SUCCESS PANEL ── --}}
    <div class="bv-modal-card" id="modal-success-panel" style="display:none; text-align:center;">
        <div class="bv-success-icon">
            <i class="fa-solid fa-check"></i>
        </div>
        <h2 class="bv-modal-title" style="color:#22c55e;">Affiliation Secured</h2>
        <p class="bv-modal-body">
            <strong id="success-college" style="color:#FFB400;"></strong> has been anchored to your voter profile on the distributed ledger.
        </p>
        <div style="background:rgba(34,197,94,0.07); border:1px solid rgba(34,197,94,0.2); border-radius:10px; padding:14px 16px; margin-bottom:24px;">
            <div style="font-size:9px; font-weight:800; letter-spacing:0.15em; color:rgba(255,255,255,0.3); text-transform:uppercase; margin-bottom:6px;">Transaction Reference</div>
            <div id="tx-hash" style="font-family:monospace; font-size:11px; color:#22c55e; word-break:break-all;"></div>
        </div>
        <p style="font-size:10px; color:rgba(255,255,255,0.25); margin:0 0 20px; letter-spacing:0.05em; text-transform:uppercase;">Redirecting to your electoral portal...</p>
        <div class="bv-success-bar">
            <div class="bv-success-bar__fill" id="redirect-bar"></div>
        </div>
    </div>
</div>

<style>
/* ── STEP TRACKER ── */
.bv-onboard-steps {
    display: flex; align-items: center; justify-content: center;
    gap: 0; margin-bottom: 48px;
}
.bv-onboard-step { display:flex; flex-direction:column; align-items:center; gap:8px; }
.bv-onboard-step__circle {
    width:36px; height:36px; border-radius:50%;
    border: 2px solid rgba(255,255,255,0.1);
    display:flex; align-items:center; justify-content:center;
    font-size:13px; font-weight:700;
    color:rgba(255,255,255,0.25); background:rgba(255,255,255,0.03);
    transition: all 0.5s ease;
}
.bv-onboard-step__label {
    font-size:10px; font-weight:700; letter-spacing:0.1em;
    text-transform:uppercase; color:rgba(255,255,255,0.2);
    white-space:nowrap; transition: color 0.4s;
}
.bv-onboard-step__line {
    flex:1; height:2px;
    background: rgba(255,255,255,0.08);
    margin: 0 12px; margin-bottom:22px; min-width:40px;
    transition: background 0.6s, box-shadow 0.6s;
}
.bv-onboard-step__line--done, .bv-onboard-step__line--lit {
    background: #FFB400;
    box-shadow: 0 0 8px rgba(255,180,0,0.5);
}
.bv-onboard-step--done .bv-onboard-step__circle {
    background:rgba(255,180,0,0.15); border-color:#FFB400; color:#FFB400;
}
.bv-onboard-step--done .bv-onboard-step__label { color:#FFB400; }
.bv-onboard-step--active .bv-onboard-step__circle {
    background:rgba(255,180,0,0.1); border-color:rgba(255,180,0,0.5);
    color:#FFB400; box-shadow:0 0 12px rgba(255,180,0,0.25);
}
.bv-onboard-step--active .bv-onboard-step__label { color:rgba(255,255,255,0.7); }
/* Complete state */
.bv-onboard-step--complete .bv-onboard-step__circle {
    background:rgba(34,197,94,0.2); border-color:#22c55e; color:#22c55e;
    box-shadow:0 0 16px rgba(34,197,94,0.3);
}
.bv-onboard-step--complete .bv-onboard-step__label { color:#22c55e; }

/* ── COLLEGE CARDS ── */
.bv-college-card-label { cursor:pointer; display:block; position:relative; }
.bv-college-radio { position:absolute; opacity:0; width:0; height:0; }
.bv-college-card {
    position:relative; padding:28px 20px;
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.09);
    border-top:1px solid rgba(255,255,255,0.15);
    border-radius:16px; backdrop-filter:blur(20px);
    transition: transform 0.2s ease, border-color 0.2s, box-shadow 0.2s, background 0.2s;
    overflow:hidden;
}
.bv-college-card-label:hover .bv-college-card {
    transform: scale(1.02) translateY(-2px);
    border-color: rgba(255,180,0,0.4);
    box-shadow: 0 16px 40px rgba(0,0,0,0.35);
}
.bv-college-card__icon {
    width:56px; height:56px; border-radius:14px;
    background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.08);
    display:flex; align-items:center; justify-content:center;
    font-size:1.5rem; color:rgba(255,255,255,0.35);
    transition: color 0.2s, background 0.2s, box-shadow 0.2s, transform 0.2s;
}
.bv-college-card-label:hover .bv-college-card__icon {
    color: rgba(var(--icon-r), 0.9);
    background: rgba(var(--icon-r), 0.1);
    transform: scale(1.1);
}
.bv-college-card__code {
    font-size:9px; font-weight:800; letter-spacing:0.2em;
    color:#FFB400; opacity:0.7; margin-bottom:4px; text-transform:uppercase;
}
.bv-college-card__name {
    font-size:13px; font-weight:700; color:rgba(255,255,255,0.9);
}
/* Checkmark badge */
.bv-college-card__check {
    position:absolute; top:10px; right:10px;
    width:24px; height:24px; border-radius:50%;
    background:#FFB400; color:#000;
    display:flex; align-items:center; justify-content:center;
    font-size:11px; font-weight:900;
    opacity:0; transform:scale(0.4);
    transition: opacity 0.2s, transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}
/* Selected state */
.bv-college-card-label.is-selected .bv-college-card {
    border-color: #FFB400 !important;
    background: rgba(255,180,0,0.07) !important;
    box-shadow: 0 0 0 1px rgba(255,180,0,0.2), 0 16px 40px rgba(0,0,0,0.4) !important;
    transform: scale(1.02) translateY(-2px);
}
.bv-college-card-label.is-selected .bv-college-card__icon {
    color: rgba(var(--icon-r), 1);
    background: rgba(var(--icon-r), 0.15);
    box-shadow: 0 0 20px rgba(var(--icon-r), 0.3);
    transform: scale(1.1);
}
.bv-college-card-label.is-selected .bv-college-card__check {
    opacity:1; transform:scale(1);
}

/* ── SUBMIT BUTTON ── */
.bv-onboard-submit {
    max-width:360px; width:100%;
    padding:15px 28px;
    border-radius:12px; border:none; cursor:pointer;
    font-size:12px; font-weight:800; letter-spacing:0.12em; text-transform:uppercase;
    display:inline-flex; align-items:center; justify-content:center; gap:10px;
    transition: all 0.3s;
}
.bv-onboard-submit:disabled {
    background: rgba(255,255,255,0.04);
    border:1px solid rgba(255,255,255,0.07);
    color:rgba(255,255,255,0.2); cursor:not-allowed;
}
.bv-onboard-submit:not(:disabled) {
    background: rgba(59,130,246,0.25);
    border:1px solid rgba(100,150,255,0.4);
    color:white;
    box-shadow: 0 0 20px rgba(59,130,246,0.2);
}
.bv-onboard-submit:not(:disabled):hover {
    background: rgba(59,130,246,0.4);
    box-shadow: 0 0 28px rgba(59,130,246,0.35);
    transform: translateY(-1px);
}

/* ── MODAL ── */
.bv-modal-backdrop {
    position:fixed; inset:0;
    background:rgba(0,0,0,0.65); backdrop-filter:blur(8px);
    display:flex; align-items:center; justify-content:center;
    z-index:9999; opacity:0; pointer-events:none; transition:opacity 0.25s;
}
.bv-modal-backdrop.is-open { opacity:1; pointer-events:all; }
.bv-modal-card {
    background:rgba(10,20,50,0.97); backdrop-filter:blur(32px);
    border:1px solid rgba(255,255,255,0.1); border-top:1px solid rgba(255,255,255,0.18);
    border-radius:22px; padding:40px 36px 36px; max-width:420px; width:90%;
    box-shadow: 0 40px 80px rgba(0,0,0,0.7);
}
.bv-modal-card__icon {
    width:56px; height:56px; border-radius:50%;
    background:rgba(255,180,0,0.12); border:1px solid rgba(255,180,0,0.25);
    color:#FFB400; display:flex; align-items:center; justify-content:center;
    font-size:1.4rem; margin:0 auto 20px;
}
.bv-modal-title {
    font-size:18px; font-weight:800; color:white;
    margin:0 0 10px; text-align:center;
}
.bv-modal-body {
    font-size:13px; color:rgba(255,255,255,0.5);
    text-align:center; margin:0 0 22px; line-height:1.75;
}
.bv-modal-warning {
    background:rgba(255,180,0,0.06); border:1px solid rgba(255,180,0,0.15);
    border-radius:10px; padding:12px 16px; margin-bottom:28px;
    font-size:11px; color:rgba(255,255,255,0.45); text-align:center;
    letter-spacing:0.05em; text-transform:uppercase; display:flex;
    align-items:center; justify-content:center; gap:8px;
}
.bv-modal-btn {
    flex:1; padding:13px 16px; border-radius:10px; border:none;
    font-size:12px; font-weight:700; letter-spacing:0.08em;
    text-transform:uppercase; cursor:pointer; transition:all 0.2s;
    display:inline-flex; align-items:center; justify-content:center; gap:8px;
}
.bv-modal-btn--ghost {
    background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.08);
    color:rgba(255,255,255,0.45);
}
.bv-modal-btn--ghost:hover { background:rgba(255,255,255,0.07); color:white; }
.bv-modal-btn--primary {
    background:rgba(59,130,246,0.25); border:1px solid rgba(100,150,255,0.4);
    color:white;
}
.bv-modal-btn--primary:hover { background:rgba(59,130,246,0.4); }

/* ── PROCESSING RING ── */
.bv-processing-ring {
    width:80px; height:80px; border-radius:50%; position:relative;
    margin:0 auto 24px;
    display:flex; align-items:center; justify-content:center;
}
.bv-processing-ring__inner {
    position:absolute; inset:0; border-radius:50%;
    border:3px solid rgba(255,180,0,0.1);
    border-top-color:#FFB400;
    animation: spin 1.2s linear infinite;
}
.bv-processing-ring__icon {
    font-size:1.6rem; color:#FFB400; position:relative; z-index:1;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* ── PROC STEPS ── */
.bv-proc-steps { margin:20px 0 0; display:flex; flex-direction:column; gap:10px; }
.bv-proc-step {
    display:flex; align-items:center; gap:12px;
    font-size:12px; color:rgba(255,255,255,0.25);
    padding:10px 14px; border-radius:8px;
    border:1px solid rgba(255,255,255,0.04);
    background:rgba(255,255,255,0.02);
    transition: all 0.4s;
}
.bv-proc-step.done {
    color:rgba(255,255,255,0.8); background:rgba(34,197,94,0.07);
    border-color:rgba(34,197,94,0.2);
}
.bv-proc-step__dot {
    width:8px; height:8px; border-radius:50%;
    background:rgba(255,255,255,0.15); flex-shrink:0; transition: all 0.4s;
}
.bv-proc-step.done .bv-proc-step__dot { background:#22c55e; box-shadow:0 0 8px #22c55e; }
.bv-proc-step.active .bv-proc-step__dot {
    background:#FFB400; animation:bv-pulse 1s infinite;
}
.bv-proc-step.active { color:rgba(255,255,255,0.6); }

/* ── SUCCESS ── */
.bv-success-icon {
    width:72px; height:72px; border-radius:50%;
    background:rgba(34,197,94,0.15); border:2px solid #22c55e;
    color:#22c55e; display:flex; align-items:center; justify-content:center;
    font-size:2rem; margin:0 auto 20px;
    animation: pop 0.5s cubic-bezier(0.34,1.56,0.64,1);
}
@keyframes pop { from { transform:scale(0.3); opacity:0; } to { transform:scale(1); opacity:1; } }
.bv-success-bar {
    height:3px; background:rgba(255,255,255,0.06); border-radius:99px; overflow:hidden;
}
.bv-success-bar__fill {
    height:100%; width:0%; background:#22c55e;
    border-radius:99px; transition:width 3.2s linear;
    box-shadow:0 0 8px rgba(34,197,94,0.5);
}
</style>

<script>
    const labels     = document.querySelectorAll('.bv-college-card-label');
    const btn        = document.getElementById('finalize-btn');
    const btnText    = document.getElementById('btn-text');
    const btnArrow   = document.getElementById('btn-arrow');
    const btnLock    = document.getElementById('btn-lock');
    const modal      = document.getElementById('confirm-modal');

    let selectedCode = '';
    let selectedName = '';

    // ── Card selection
    labels.forEach(label => {
        label.addEventListener('click', () => {
            labels.forEach(l => l.classList.remove('is-selected'));
            label.classList.add('is-selected');
            label.querySelector('.bv-college-radio').checked = true;
            selectedCode = label.dataset.code;
            selectedName = label.dataset.name;

            btn.disabled = false;
            btnText.textContent = 'FINALIZE REGISTRATION';
            btnArrow.style.display = 'inline';
            btnLock.style.display  = 'none';
        });
    });

    // ── Modal open/close
    function openConfirmModal() {
        if (!selectedCode) return;
        document.getElementById('modal-code').textContent = selectedCode;
        document.getElementById('modal-name').textContent = selectedName;
        showPanel('confirm');
        modal.classList.add('is-open');
    }
    function closeConfirmModal() {
        modal.classList.remove('is-open');
    }
    modal.addEventListener('click', e => { if (e.target === modal) closeConfirmModal(); });

    // ── Panel switcher
    function showPanel(name) {
        ['confirm','processing','success'].forEach(p => {
            document.getElementById('modal-' + p + '-panel').style.display = 'none';
        });
        document.getElementById('modal-' + name + '-panel').style.display = 'block';
    }

    // ── Processing sequence
    async function beginProcessing() {
        showPanel('processing');

        // Advance stepper: step 2 → done, line 2 → lit
        const s2 = document.getElementById('step-2');
        const s2c = document.getElementById('step-2-circle');
        s2.classList.remove('bv-onboard-step--active');
        s2.classList.add('bv-onboard-step--done');
        s2c.innerHTML = '<i class="fa-solid fa-check"></i>';
        document.getElementById('line-2').classList.add('bv-onboard-step__line--lit');

        const steps = [
            document.getElementById('ps-1'),
            document.getElementById('ps-2'),
            document.getElementById('ps-3'),
        ];
        const delays = [600, 1400, 2200];

        for (let i = 0; i < steps.length; i++) {
            await delay(delays[i]);
            if (i > 0) steps[i-1].classList.remove('active');
            if (i > 0) steps[i-1].classList.add('done');
            steps[i].classList.add('active');
        }

        await delay(900);
        steps[2].classList.remove('active');
        steps[2].classList.add('done');

        await delay(400);
        showSuccess();
    }

    function showSuccess() {
        // Advance stepper: step 3 → complete
        const s3 = document.getElementById('step-3');
        const s3c = document.getElementById('step-3-circle');
        s3.classList.add('bv-onboard-step--complete');
        s3c.innerHTML = '<i class="fa-solid fa-check"></i>';

        document.getElementById('success-college').textContent = selectedCode + ' — ' + selectedName;
        document.getElementById('tx-hash').textContent = 'bvt-' + randomHash();
        showPanel('success');

        // Start redirect bar, then submit
        setTimeout(() => {
            document.getElementById('redirect-bar').style.width = '100%';
        }, 50);
        setTimeout(() => {
            document.getElementById('onboarding-form').submit();
        }, 3400);
    }

    function delay(ms) { return new Promise(r => setTimeout(r, ms)); }

    function randomHash() {
        const chars = '0123456789abcdef';
        let h = '';
        for (let i = 0; i < 40; i++) h += chars[Math.floor(Math.random() * 16)];
        return h;
    }
</script>
@endsection