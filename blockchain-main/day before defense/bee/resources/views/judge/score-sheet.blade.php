@extends('layouts.dashboard', ['title' => 'Judging Sheet - ' . $election->title])

@section('content')
<!-- Custom Styles: Dedicated Dark Navy Header Container & Soft Gold Accent Styling -->
<style>
    /* Dark Navy Container Box */
    .eval-header-card {
        background-color: #101c30 !important;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
    }

    /* Active Segment Tab (Soft Warm Gold Glow) */
    .tab-active-gold {
        background: #FFB400 !important;
        color: #070d17 !important;
        font-weight: 800 !important;
        box-shadow: 0 0 14px rgba(255, 180, 0, 0.25) !important;
        border: 1px solid #FFB400 !important;
    }

    /* Inactive Segment Tabs */
    .tab-inactive {
        background: rgba(224, 242, 254, 0.9) !important;
        color: #0f172a !important;
        font-weight: 800 !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        transition: all 0.2s ease !important;
    }
    .tab-inactive:hover {
        background: #ffffff !important;
    }

    /* Judge Name Badge Style - Matching Judging Portal */
    .judge-badge-container {
        background: rgba(255, 180, 0, 0.1) !important;
        border: 1px solid rgba(255, 180, 0, 0.3) !important;
        color: #FFB400 !important;
        font-weight: 800 !important;
    }

    /* Back Button Hover */
    .back-btn-box {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 10px;
        background: rgba(255,255,255,0.04);
        color: #ffffff;
        transition: all 0.2s ease;
    }
    .back-btn-box:hover {
        background: rgba(255,255,255,0.12);
        color: #FFB400;
        border-color: rgba(255, 180, 0, 0.4);
    }
</style>

<!-- Added padding-bottom to prevent the bottom content from being clipped or covered -->
<div class="bv-page" style="padding: 24px 32px 64px 32px !important; min-height: 100vh;">

    <!-- TOP HEADER CONTAINER -->
    <div class="eval-header-card" style="padding: 32px; margin-bottom: 32px;">
        <div class="flex flex-col gap-6">
            
            <!-- 1. Title & Back Button Section -->
            <div class="flex items-center gap-4">
                <a href="{{ route('judge.dashboard') }}" class="back-btn-box">
                    <i class="fa-solid fa-arrow-left" style="font-size: 16px;"></i>
                </a>
                <div>
                    <h1 style="font-size: 28px; font-weight: 900; color: #ffffff; letter-spacing: -0.5px; margin: 0; line-height: 1.2;">
                        Evaluation Sheet
                    </h1>
                    <p style="font-size: 13px; font-weight: 600; color: rgba(255, 255, 255, 0.45); margin-top: 4px; margin-bottom: 0;">
                        {{ $election->title }}
                    </p>
                </div>
            </div>

            <!-- 2. Segment Selector Tabs Section -->
            <div class="flex flex-wrap items-center gap-3" style="margin-top: 4px; margin-bottom: 4px;">
                @foreach($segments as $segment)
                <a href="{{ route('judge.score-sheet', ['election' => $election, 'segment_id' => $segment->id]) }}"
                   class="{{ $activeSegment->id === $segment->id ? 'tab-active-gold' : 'tab-inactive' }}"
                   style="
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        min-width: 140px;
                        padding: 10px 20px;
                        border-radius: 10px;
                        font-size: 12px;
                        text-transform: uppercase;
                        text-decoration: none;
                        letter-spacing: 0.5px;
                   ">
                    {{ $segment->name }}
                </a>
                @endforeach
            </div>

            <!-- 3. Judge Badge Section -->
            <div style="margin-top: 2px;">
                <div class="judge-badge-container inline-flex items-center gap-2.5 px-4 py-2 rounded-full text-xs uppercase tracking-wider">
                    <i class="fa-solid fa-user-tie" style="font-size: 12px;"></i>
                    <span>JUDGE: {{ strtoupper(auth()->user()->name) }}</span>
                </div>
            </div>

        </div>
    </div>

    <!-- MAIN EVALUATION CONTENT -->
    <div class="flex flex-col gap-8">

        <!-- Active Segment Header -->
        <div class="flex items-center justify-between px-1" style="margin-bottom: 8px;">
            <div>
                <span class="text-[11px] font-black text-amber-400/70 uppercase tracking-[0.2em]">Active Segment</span>
                <h2 class="text-3xl font-black text-white uppercase m-0 mt-1 tracking-tight">{{ $activeSegment->name }}</h2>
            </div>

            <div class="text-right">
                <span class="text-[11px] font-black text-amber-400/70 uppercase tracking-[0.2em]">Segment Weight</span>
                <div class="text-3xl font-black text-white mt-1">{{ $activeSegment->weight }}%</div>
            </div>
        </div>

        <!-- Candidate Scoring Cards Loop -->
        @foreach($election->candidates as $idx => $candidate)
        @php
            $isLocked = $lockedCandidates[$candidate->id] ?? false;
            
            $candidateScores = $existingScores->get($candidate->id) ?? collect();
            $totalCriteriaCount = $segmentCriteria->count();
            $scoredCount = $candidateScores->where('score', '!=', null)->where('score', '!=', '')->count();
            $progressPercent = $totalCriteriaCount > 0 ? round(($scoredCount / $totalCriteriaCount) * 100) : 0;
        @endphp

        <div style="margin-bottom: 8px;">
            <div class="bv-card overflow-hidden border {{ $isLocked ? 'border-green-500/30' : 'border-white/10' }}" 
                 id="candidate-card-{{ $candidate->id }}"
                 style="background: #0d1626; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.4); padding: 24px;">
                
                <form id="form-{{ $candidate->id }}" onsubmit="event.preventDefault(); submitScores({{ $candidate->id }}, this, false)">
                    @csrf
                    <input type="hidden" name="candidate_id" value="{{ $candidate->id }}">
                    <input type="hidden" name="segment_id" value="{{ $activeSegment->id }}">

                    <!-- TOP/MAIN CONTENT GRID -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        
                        <!-- LEFT COLUMN: PHOTO & CANDIDATE DETAILS -->
                        <div class="lg:col-span-5 flex gap-5 items-start">
                            
                            <!-- Candidate Photo Card -->
                            <div class="relative flex-shrink-0" style="width: 140px; height: 180px;">
                                <div style="position: absolute; top: -8px; left: -8px; z-index: 10; background: #132238; border: 1px solid rgba(255,255,255,0.15); color: #fff; font-size: 11px; font-weight: 900; padding: 2px 8px; border-radius: 6px;">
                                    #{{ str_pad($candidate->display_order ?? ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                </div>

                                @if($candidate->photo_url || $candidate->photo_path)
                                    <img src="{{ $candidate->photo_url ?: asset('storage/' . $candidate->photo_path) }}" 
                                         style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);" 
                                         alt="{{ $candidate->name }}">
                                @else
                                    <div style="width: 100%; height: 100%; border-radius: 12px; border: 1px solid rgba(255, 180, 0, 0.3); background: rgba(255, 180, 0, 0.05); color: #FFB400; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 2rem;">
                                        {{ strtoupper(substr($candidate->name, 0, 2)) }}
                                    </div>
                                @endif
                            </div>

                            <!-- Details & Progress Bar -->
                            <div class="flex flex-col justify-between" style="min-height: 180px; flex: 1;">
                                <div>
                                    <h2 class="text-xl font-black text-white m-0 leading-tight">{{ $candidate->name }}</h2>
                                    
                                    <div style="font-size: 11px; font-weight: 800; color: #FFB400; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 6px; margin-top: 4px;">
                                        {{ $candidate->position }}
                                    </div>

                                    <div class="flex items-center" style="font-size: 11px; font-weight: 700; color: rgba(255,255,255,0.7); margin-bottom: 12px;">
                                        <i class="fa-solid fa-graduation-cap" style="font-size: 12px; margin-right: 8px; opacity: 0.8;"></i>
                                        <span>{{ $candidate->course }}</span>
                                    </div>

                                    <!-- Status Badge -->
                                    <div>
                                        @if($isLocked)
                                            <div class="bv-badge bv-badge--green" style="font-size: 10px; padding: 5px 12px; border-radius: 20px; display: inline-flex; align-items: center;">
                                                <i class="fa-solid fa-lock" style="margin-right: 6px; font-size: 10px;"></i> SCORES SUBMITTED
                                            </div>
                                        @else
                                            <div id="save-status-{{ $candidate->id }}" 
                                                 style="background: rgba(255, 180, 0, 0.08); border: 1px solid rgba(255, 180, 0, 0.25); color: #FFB400; font-size: 10px; font-weight: 800; padding: 5px 12px; border-radius: 20px; display: inline-flex; align-items: center;">
                                                <i class="fa-solid fa-hourglass-half" style="margin-right: 6px; font-size: 10px;"></i> PENDING INPUT
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Judging Progress -->
                                <div class="mt-4">
                                    <div class="flex justify-between items-center" style="font-size: 10px; font-weight: 800; color: rgba(255,255,255,0.5); letter-spacing: 0.5px; margin-bottom: 4px;">
                                        <span>JUDGING PROGRESS</span>
                                        <span class="text-white font-black">{{ $progressPercent }}%</span>
                                    </div>
                                    
                                    <div style="width: 100%; height: 8px; background: rgba(255,255,255,0.08); border-radius: 10px; overflow: hidden;">
                                        <div id="progress-bar-{{ $candidate->id }}" 
                                             style="width: {{ $progressPercent }}%; height: 100%; background: #FFB400; border-radius: 10px; transition: width 0.3s ease;">
                                        </div>
                                    </div>
                                    
                                    <div style="font-size: 10px; font-weight: 600; color: rgba(255,255,255,0.4); margin-top: 4px;">
                                        <span id="scored-count-{{ $candidate->id }}">{{ $scoredCount }}</span> of {{ $totalCriteriaCount }} criteria scored
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- RIGHT COLUMN: INDIVIDUAL CRITERIA CARDS -->
                        <div class="lg:col-span-7 grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($segmentCriteria as $criterion)
                            @php
                                $currentScore = $candidateScores->where('criteria_id', $criterion->id)->first()?->score ?? '';
                            @endphp
                            
                            <div style="background: #111d2e; border: 1px solid rgba(255,255,255,0.08); border-radius: 14px; padding: 16px; position: relative;">
                                @if($isLocked)
                                <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-[1px] z-10 rounded-xl"></div>
                                @endif

                                <div class="flex items-center gap-2.5 mb-2">
                                    <div style="width: 28px; height: 28px; border-radius: 8px; background: rgba(99, 102, 241, 0.15); color: #818cf8; display: flex; align-items: center; justify-content: center; font-size: 12px;">
                                        <i class="fa-solid fa-sliders"></i>
                                    </div>
                                    <span style="font-size: 11px; font-weight: 800; color: #ffffff; text-transform: uppercase; letter-spacing: 0.5px;">
                                        {{ $criterion->name }}
                                    </span>
                                </div>

                                <div style="font-size: 9px; font-weight: 800; color: rgba(255,255,255,0.4); text-transform: uppercase; margin-bottom: 2px;">
                                    WEIGHT
                                </div>
                                <div style="font-size: 18px; font-weight: 900; color: #FFB400; margin-bottom: 10px;">
                                    {{ $criterion->weight }}%
                                </div>

                                <div class="flex items-center gap-2">
                                    <input type="number" 
                                           name="scores[{{ $criterion->id }}]" 
                                           data-weight="{{ $criterion->weight }}"
                                           class="bv-input !text-left font-bold transition-all score-input-{{ $candidate->id }}" 
                                           style="flex: 1; font-size: 18px; height: 42px; padding-left: 12px; border-radius: 8px; background: #0a1320; border: 1px solid rgba(255,255,255,0.12); color: #fff; {{ $isLocked ? 'border-color: transparent; background: transparent; color: #22c55e;' : '' }}"
                                           placeholder="0.00" 
                                           min="0" 
                                           max="100" 
                                           step="0.01"
                                           value="{{ $currentScore }}"
                                           required
                                           {{ $isLocked ? 'readonly' : '' }}
                                           oninput="calculateTotal({{ $candidate->id }})">
                                    <span style="font-size: 12px; font-weight: 700; color: rgba(255,255,255,0.4);">/ 100</span>
                                </div>

                                <div class="text-left mt-2" style="font-size: 10px; font-weight: 700; color: rgba(255,255,255,0.4);">
                                    Weighted: <span id="weighted-{{ $candidate->id }}-{{ $criterion->id }}" class="text-white/80">0.00</span>
                                </div>
                            </div>
                            @endforeach
                        </div>

                    </div>

                    <!-- TOTAL SEGMENT SCORE -->
                    <div class="text-center" style="margin-top: 24px !important; margin-bottom: 16px !important;">
                        <div style="font-size: 10px; font-weight: 900; letter-spacing: 1.5px; color: #FFB400;" class="uppercase">
                            TOTAL SEGMENT SCORE
                        </div>
                        <div class="flex items-center justify-center gap-1 mt-0.5">
                            <span id="total-score-{{ $candidate->id }}" class="text-2xl font-black" style="color: #FFB400;">0.00</span>
                            <span class="text-sm font-bold" style="color: #FFB400; opacity: 0.85;">/ 100</span>
                        </div>
                    </div>

                    <!-- ACTION BUTTONS -->
                    @if(!$isLocked)
                    <div class="flex gap-4">
                        <button type="submit" 
                                class="bv-btn flex-1" 
                                style="height: 46px; font-size: 13px; font-weight: 700; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); color: #fff; border-radius: 10px; transition: all 0.2s ease;">
                            <i class="fa-solid fa-cloud-arrow-up mr-2 text-xs"></i> Save Draft
                        </button>
                        
                        <button type="button" 
                                id="lock-btn-{{ $candidate->id }}" 
                                onclick="handleLockClick({{ $candidate->id }}, this)" 
                                class="bv-btn flex-1" 
                                style="height: 46px; font-size: 13px; font-weight: 700; background: #15803d; border: 1px solid #16a34a; color: #fff; border-radius: 10px; transition: all 0.2s ease;">
                            <i class="fa-solid fa-lock mr-2 text-xs"></i> Lock & Submit
                        </button>
                    </div>
                    @endif

                </form>
            </div>
        </div>
        @endforeach
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('[BeeVote] Evaluation Script Ready');
    @foreach($election->candidates as $candidate)
        calculateTotal({{ $candidate->id }});
    @endforeach
});

function calculateTotal(candidateId) {
    const inputs = document.querySelectorAll(`.score-input-${candidateId}`);
    let total = 0;
    let scoredCount = 0;
    const totalCriteria = inputs.length;

    inputs.forEach(input => {
        let val = parseFloat(input.value);
        if (!isNaN(val) && input.value.trim() !== '') {
            scoredCount++;
        } else {
            val = 0;
        }

        let score = Math.min(Math.max(val, 0), 100);
        const weight = parseFloat(input.dataset.weight) || 0;
        const weighted = score * (weight / 100);
        
        const match = input.name.match(/\[(\d+)\]/);
        if (match) {
            const critId = match[1];
            const weightedEl = document.getElementById(`weighted-${candidateId}-${critId}`);
            if (weightedEl) weightedEl.innerText = weighted.toFixed(2);
        }

        total += weighted;
    });

    const totalEl = document.getElementById(`total-score-${candidateId}`);
    if (totalEl) totalEl.innerText = total.toFixed(2);

    const progressPercent = totalCriteria > 0 ? Math.round((scoredCount / totalCriteria) * 100) : 0;
    const progressBar = document.getElementById(`progress-bar-${candidateId}`);
    const scoredCountEl = document.getElementById(`scored-count-${candidateId}`);

    if (progressBar) progressBar.style.width = `${progressPercent}%`;
    if (scoredCountEl) scoredCountEl.innerText = scoredCount;
}

function submitScores(candidateId, form, isLocking) {
    const statusBox = document.getElementById(`save-status-${candidateId}`);
    const btns = form.querySelectorAll('button');
    const inputs = form.querySelectorAll('input[type="number"]');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    if (statusBox) {
        statusBox.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin mr-1.5"></i> SAVING...';
        statusBox.style.background = 'rgba(255, 180, 0, 0.15)';
        statusBox.style.borderColor = 'rgba(255, 180, 0, 0.4)';
        statusBox.style.color = '#FFB400';
    }
    btns.forEach(b => b.disabled = true);

    const scores = {};
    form.querySelectorAll('input[name^="scores"]').forEach(i => {
        const match = i.name.match(/\[(\d+)\]/);
        if (match) {
            scores[match[1]] = i.value;
        }
    });

    fetch("{{ route('judge.score.submit', $election) }}", {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
        body: JSON.stringify({
            candidate_id: candidateId,
            segment_id: "{{ $activeSegment->id }}",
            scores: scores
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.status !== 'success') throw new Error(data.message || 'Save failed');
        
        if (isLocking) {
            return fetch("{{ route('judge.score.lock', $election) }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({ candidate_id: candidateId, segment_id: "{{ $activeSegment->id }}" })
            }).then(r => r.json());
        } else {
            return { status: 'success', type: 'draft' };
        }
    })
    .then(data => {
        if (data.status !== 'success') throw new Error(data.message || 'Lock failed');
        
        if (isLocking || data.type !== 'draft') {
            bvToast('Scores submitted and locked permanently.', 'success');
            
            if (statusBox) {
                statusBox.innerHTML = '<i class="fa-solid fa-lock mr-1.5"></i> SCORES SUBMITTED';
                statusBox.style.background = 'rgba(34, 197, 94, 0.15)';
                statusBox.style.borderColor = 'rgba(34, 197, 94, 0.4)';
                statusBox.style.color = '#22c55e';
            }
            
            inputs.forEach(i => {
                i.readOnly = true;
                i.style.color = '#22c55e';
                i.style.background = 'transparent';
                i.style.borderColor = 'transparent';
            });
            
            const btnGroup = form.querySelector('.flex.gap-4');
            if (btnGroup) {
                btnGroup.innerHTML = `
                    <div class="w-full py-3 text-center text-green-500 font-extrabold tracking-widest bg-green-500/10 rounded-xl border border-green-500/20 uppercase text-xs">
                        <i class="fa-solid fa-circle-check mr-2"></i> Final Submission Recorded
                    </div>`;
            }
        } else {
            bvToast('Draft saved successfully.', 'success');
            if (statusBox) {
                statusBox.innerHTML = '<i class="fa-solid fa-check mr-1.5"></i> DRAFT SAVED';
                statusBox.style.background = 'rgba(34, 197, 94, 0.15)';
                statusBox.style.borderColor = 'rgba(34, 197, 94, 0.4)';
                statusBox.style.color = '#22c55e';
            }
            btns.forEach(b => b.disabled = false);
        }
    })
    .catch(err => {
        console.error(err);
        alert('Error: ' + err.message);
        btns.forEach(b => b.disabled = false);
    });
}

function handleLockClick(candidateId, btn) {
    if (btn.dataset.confirming === 'true') {
        const form = document.getElementById('form-' + candidateId);
        submitScores(candidateId, form, true);
    } else {
        btn.dataset.confirming = 'true';
        btn.innerHTML = '<i class="fa-solid fa-triangle-exclamation mr-2 text-xs"></i> ARE YOU SURE?';
        btn.style.background = '#dc2626';
        btn.style.borderColor = '#ef4444';
        btn.style.color = '#ffffff';
        
        setTimeout(() => {
            if (btn.dataset.confirming === 'true') {
                btn.dataset.confirming = 'false';
                btn.innerHTML = '<i class="fa-solid fa-lock mr-2 text-xs"></i> Lock & Submit';
                btn.style.background = '#15803d';
                btn.style.borderColor = '#16a34a';
                btn.style.color = '#ffffff';
            }
        }, 3000);
    }
}
</script>
@endsection