@extends('layouts.dashboard', ['title' => 'Verify Vote - BeeVote'])

@section('content')
<div class="bv-page">
    <div class="bv-page-header">
        <h1 class="bv-page-heading">Public System Audit</h1>
        <p class="bv-page-subheading">Verify the integrity of the blockchain ledger transparently.</p>
    </div>

    <div class="bv-card" style="max-width: 800px; margin: 0 auto;">
        <div class="bv-card__body" style="padding: 3rem; text-align: center;">
            <div class="bv-card__icon mx-auto mb-6" style="width: 72px; height: 72px; font-size: 2rem;">
                <i class="fa-solid fa-magnifying-glass-chart"></i>
            </div>
            <h2 class="bv-card__title" style="font-size: 24px; margin-bottom: 12px;">Find Your Ballot</h2>
            <p class="bv-card__desc mb-10">
                Enter the 64-character cryptographic hash from your receipt to verify that your ballot is secured on the blockchain. 
                For preserving privacy, who you voted for is strictly omitted from the result.
            </p>

            <form id="verify-form" method="POST" action="{{ route('voter.verify.check') }}" class="mb-12">
                @csrf
                <div class="flex gap-4 flex-wrap">
                    <div class="flex-1 min-w-[300px]">
                        <input 
                            type="text" 
                            name="vote_hash" 
                            class="bv-input" 
                            placeholder="Enter your cryptographic vote hash..." 
                            required 
                            style="font-family: monospace;"
                        >
                    </div>
                    <button type="submit" class="bv-btn bv-btn--primary" style="width: auto; padding: 0 32px;">
                        <i class="fa-solid fa-magnifying-glass mr-2"></i> Verify Process
                    </button>
                </div>
            </form>

            <div id="result-area" class="hidden">
                <div class="bv-divider"></div>
                
                <div id="found-result" class="bv-card hidden" style="border-left: 4px solid #22c55e; background: rgba(34,197,94,0.05);">
                    <div class="bv-card__body" style="text-align: left;">
                        <div class="flex items-center gap-4 mb-8">
                            <i class="fa-solid fa-circle-check" style="color: #22c55e; font-size: 2rem;"></i>
                            <div>
                                <h3 class="bv-card__title" style="color: #22c55e;">Ledger Entry Found</h3>
                                <p class="bv-card__meta">This transaction is independently verified on the blockchain.</p>
                            </div>
                        </div>

                        <div class="bv-grid-auto" style="background: rgba(0,0,0,0.2); padding: 1.5rem; border-radius: 8px;">
                            <div>
                                <p class="bv-card__meta">Block Index</p>
                                <p id="res-index" class="bv-card__stat"></p>
                            </div>
                            <div>
                                <p class="bv-card__meta">Election Name</p>
                                <p id="res-election" class="bv-card__title" style="font-size: 16px;"></p>
                            </div>
                            <div>
                                <p class="bv-card__meta">Ledger Timestamp</p>
                                <p id="res-time" class="bv-card__title" style="font-size: 14px;"></p>
                            </div>
                            <div>
                                <p class="bv-card__meta">Consensus Node</p>
                                <p class="bv-card__title" style="font-size: 14px;"><i class="fa-solid fa-server mr-2" style="color: #3b82f6;"></i> Local Validated</p>
                            </div>
                        </div>

                        <div class="mt-8">
                            <p class="bv-card__meta">Cryptographic Hash Truncated</p>
                            <p id="res-hash" class="bv-hash mt-2" style="word-break: break-all; color: rgba(255,255,255,0.4);"></p>
                        </div>
                    </div>
                </div>

                <div id="not-found-result" class="bv-card hidden" style="border-left: 4px solid #ef4444; background: rgba(239,68,68,0.05);">
                    <div class="bv-card__body">
                        <i class="fa-solid fa-triangle-exclamation mb-4" style="color: #ef4444; font-size: 3rem;"></i>
                        <h3 class="bv-card__title" style="color: #ef4444; margin-bottom: 8px;">Transaction Not Found</h3>
                        <p class="bv-card__desc">We could not find any block associated with this hash. Ensure you entered it correctly, or check back after network consensus.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Result handling logic
document.addEventListener('form-success', (e) => {
    const { data, form } = e.detail;
    if (form.id !== 'verify-form') return;

    const resultArea = document.getElementById('result-area');
    const foundBox = document.getElementById('found-result');
    const notFoundBox = document.getElementById('not-found-result');

    resultArea.classList.remove('hidden');

    if (data.status === 'success') {
        const res = data.data.result;
        const isTampered = data.data.is_tampered;
        
        if (isTampered) {
            notFoundBox.classList.remove('hidden');
            foundBox.classList.add('hidden');
            notFoundBox.style.borderColor = '#ff4d4d';
            notFoundBox.style.background = 'rgba(255, 77, 77, 0.1)';
            notFoundBox.innerHTML = `
                <div class="bv-card__body">
                    <i class="fa-solid fa-skull-crossbones mb-4" style="color: #ff4d4d; font-size: 3rem;"></i>
                    <h3 class="bv-card__title" style="color: #ff4d4d; margin-bottom: 8px;">INTEGRITY BREACH DETECTED</h3>
                    <p class="text-white font-bold mb-4">CRITICAL: Database record mismatch.</p>
                    <p class="bv-card__desc">The cryptographic fingerprint stored in the ledger does not match the actual data found in the database. This indicates that the vote has been tampered with or modified after being anchored.</p>
                    <div class="mt-6 p-4 bg-black/40 rounded border border-red-500/30 font-mono text-[10px] text-red-400">
                        VALIDATION_FAILED: HASH_DISCREPANCY
                    </div>
                </div>
            `;
        } else {
            foundBox.classList.remove('hidden');
            notFoundBox.classList.add('hidden');

            document.getElementById('res-index').innerText = '#' + res.block_index;
            document.getElementById('res-election').innerText = data.data.election_name;
            document.getElementById('res-time').innerText = res.voted_at;
            document.getElementById('res-hash').innerText = res.vote_hash;
        }
    } else {
        foundBox.classList.add('hidden');
        notFoundBox.classList.remove('hidden');
    }
});

document.addEventListener('submit', (e) => {
    if (e.target.id === 'verify-form') {
        document.getElementById('result-area').classList.add('hidden');
        document.getElementById('found-result').classList.add('hidden');
        document.getElementById('not-found-result').classList.add('hidden');
    }
}, true);
</script>
@endsection