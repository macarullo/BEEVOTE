@extends('layouts.dashboard', ['title' => 'Digital Ballot'])

@section('content')
<!-- Custom Styles: Polished Dark Navy & Consistent Design System matching previous views -->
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

    /* Interactive candidate card states */
    .peer:checked ~ .bv-custom-card {
        border-color: #FFB400 !important;
        background: rgba(255, 180, 0, 0.04) !important;
        box-shadow: 0 4px 20px rgba(255, 180, 0, 0.12);
    }

    .peer:checked ~ .bv-custom-card .bv-candidate-card__bar {
        background: #FFB400 !important;
        height: 3px !important;
    }

    .peer:checked ~ .bv-custom-card .bv-candidate-card__selector::after {
        content: "\f00c";
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        background: #FFB400;
        color: #0b1324;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
    }

    /* Position header badge style from reference image */
    .bv-position-header-btn {
        background: #101c30 !important;
        border: 1px solid #FFB400 !important;
        color: #FFB400 !important;
        border-radius: 12px !important;
        padding: 10px 20px !important;
        font-size: 12px !important;
        font-weight: 900 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    /* Custom style for the yellow action buttons */
    .bv-btn-custom-action {
        background: #FFB400 !important;
        border: none !important;
        color: #0b1324 !important;
        border-radius: 12px !important;
        padding: 14px 28px !important;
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
        padding: 14px 28px !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        transition: all 0.2s ease;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .bv-btn-custom-secondary:hover {
        background: rgba(255, 255, 255, 0.1) !important;
        border-color: rgba(255, 255, 255, 0.15);
    }
</style>

<div class="bv-page" style="padding: 24px 32px !important; min-height: 100vh;">
    @if($hasVoted)
        <div class="flex items-center justify-center" style="min-height: calc(100vh - 160px);">
            <div class="bv-custom-card text-center" style="max-width: 560px; width: 100%; padding: 48px 32px;">
                <div class="mx-auto mb-6"
                    style="background: rgba(34,197,94,0.15); color: #22c55e; width: 64px; height: 64px; font-size: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 20px rgba(34,197,94,0.2);">
                    <i class="fa-solid fa-check"></i>
                </div>

                <h2 style="font-size: 24px; font-weight: 900; color: white; margin-bottom: 8px;">Vote Successfully Cast</h2>
                <h3 style="font-size: 15px; font-weight: 700; color: #FFB400; margin-bottom: 24px;">
                    {{ $election->title ?? 'CSPC University Student Council 2026' }}
                </h3>

                <div class="flex justify-center mb-8">
                    <span style="font-size: 9px; font-weight: 800; text-transform: uppercase; background: rgba(34, 197, 94, 0.15); color: #22c55e; padding: 4px 12px; border-radius: 6px;">COMPLETED</span>
                </div>

                <div style="height: 1px; background: rgba(255, 255, 255, 0.06); margin-bottom: 24px;"></div>

                <div class="flex flex-col gap-4 text-left mb-8" style="background: rgba(255, 255, 255, 0.02); padding: 20px; border-radius: 12px; border: 1px solid rgba(255, 255, 255, 0.04);">
                    <div class="flex items-center gap-4">
                        <span style="width: 100px; font-size: 11px; font-weight: 700; color: rgba(255, 255, 255, 0.4); text-transform: uppercase;">Status:</span>
                        <span style="font-size: 13px; font-weight: 700; color: white;">Ballot Verified & Hash Recorded</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <span style="width: 100px; font-size: 11px; font-weight: 700; color: rgba(255, 255, 255, 0.4); text-transform: uppercase;">Blockchain:</span>
                        <span style="font-size: 13px; font-weight: 700; color: white;">Transaction Pending Public Anchor</span>
                    </div>
                </div>

                <div style="height: 1px; background: rgba(255, 255, 255, 0.06); margin-bottom: 24px;"></div>

                <div class="flex flex-col gap-3">
                    <a href="{{ route('voter.receipt', ['election' => $election->id]) }}" class="bv-btn-custom-action">
                        <i class="fa-solid fa-receipt mr-2"></i> View Audit Receipt
                    </a>

                    <a href="{{ route('voter.dashboard') }}" class="bv-btn-custom-secondary">
                        Return to Dashboard
                    </a>
                </div>
            </div>
        </div>
    @else
        <!-- Header Section -->
        <div class="eval-header-card" style="padding: 32px; margin-bottom: 32px;">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h1 style="font-size: 28px; font-weight: 900; color: #ffffff; letter-spacing: -0.5px; margin: 0 0 6px 0;">Digital Ballot</h1>
                    <p style="font-size: 13px; font-weight: 600; color: rgba(255, 255, 255, 0.45); margin: 0;">Pool: <span style="color: white; font-weight: 700;">{{ $election->title }}</span></p>
                </div>

                <div style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.2); padding: 10px 20px; border-radius: 12px; display: flex; align-items: center; gap: 8px; color: #22c55e; font-size: 11px; font-weight: 800; text-transform: uppercase;">
                    <span>Session Active &middot; Encrypted & Isolated</span>
                </div>
            </div>
        </div>

        <form action="{{ route('voter.vote', $election->id) }}" method="POST" id="ballot-form" class="space-y-12 pb-24">
            @csrf

            @foreach($candidatesByPosition as $position => $candidates)
                @php
                    $isMultiple = str_contains(strtolower($position), 'representative');
                    $maxChoices = $isMultiple ? 2 : 1;
                    $inputType = $isMultiple ? 'checkbox' : 'radio';
                    $inputName = $isMultiple ? "candidates[{$position}][]" : "candidates[{$position}]";
                @endphp
                <div class="bv-section position-group animate-slide-up" data-position="{{ $position }}"
                    data-max="{{ $maxChoices }}" style="animation-delay: {{ $loop->index * 0.1 }}s; margin-bottom: 40px;">
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <!-- Position Button Header matching your design -->
                        <div class="bv-position-header-btn">
                            <i class="fa-solid fa-user-tie"></i>
                            <span>{{ $position }}</span>
                        </div>
                        
                        <span style="font-size: 9px; font-weight: 800; text-transform: uppercase; background: {{ $isMultiple ? 'rgba(255, 180, 0, 0.15)' : 'rgba(255, 255, 255, 0.05)' }}; color: {{ $isMultiple ? '#FFB400' : 'rgba(255, 255, 255, 0.6)' }}; padding: 6px 12px; border-radius: 8px; border: 1px solid {{ $isMultiple ? 'rgba(255, 180, 0, 0.3)' : 'rgba(255, 255, 255, 0.08)' }};">
                            {{ $isMultiple ? "CHOOSE UP TO {$maxChoices}" : "REQUIRED: 1 CHOICE" }}
                        </span>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px;">
                        @foreach($candidates as $candidate)
                            <label class="group relative cursor-pointer block">
                                <input type="{{ $inputType }}" name="{{ $inputName }}" value="{{ $candidate->id }}"
                                    class="peer hidden" {{ !$isMultiple ? 'required' : '' }}>

                                <div class="bv-custom-card" style="display: flex; flex-direction: column; height: 100%; position: relative; overflow: hidden;">
                                    <div class="bv-card__body" style="padding: 24px; display: flex; flex-direction: column; height: 100%;">

                                        {{-- Top row: avatar + selection indicator --}}
                                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                                            <div style="width: 44px; height: 44px; font-size: 13px; font-weight: 800; background: rgba(255, 255, 255, 0.06); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.08);">
                                                @if($candidate->photo_path)
                                                    <img src="{{ asset('storage/' . $candidate->photo_path) }}"
                                                        alt="{{ $candidate->name }}"
                                                        style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
                                                @else
                                                    {{ collect(explode(' ', $candidate->name))->map(fn($n) => $n[0])->take(2)->join('') }}
                                                @endif
                                            </div>

                                            <div class="bv-candidate-card__selector" style="width: 24px; height: 24px; border: 2px solid rgba(255, 255, 255, 0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease;">
                                            </div>
                                        </div>

                                        {{-- Name --}}
                                        <div style="font-size: 16px; font-weight: 900; color: white; margin-bottom: 4px;">
                                            {{ $candidate->name }}</div>
                                        {{-- Partylist --}}
                                        <p style="font-size: 11px; font-weight: 700; color: rgba(255, 255, 255, 0.45); text-transform: uppercase; margin: 0; margin-top: auto;">
                                            {{ strtoupper($candidate->partylist ?? 'Independent') }}</p>

                                        {{-- Gold bottom bar (appears on select via CSS) --}}
                                        <div class="bv-candidate-card__bar" style="position: absolute; bottom: 0; left: 0; right: 0; height: 0px; background: transparent; transition: all 0.2s ease;"></div>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- Submission Zone -->
            <div class="eval-header-card text-center" style="border-top: 2px solid #FFB400; padding: 40px;">
                <h2 style="font-size: 24px; font-weight: 900; color: white; margin-bottom: 12px;">Commit Ballot</h2>
                <p style="font-size: 13px; color: rgba(255, 255, 255, 0.6); max-width: 600px; margin: 0 auto 32px auto; line-height: 1.6;">
                    Selections are cryptographically decoupled from identity and anchored to the chain.
                    <span style="color: #FFB400; display: block; margin-top: 8px; font-weight: 900; font-size: 11px; letter-spacing: 0.05em; text-transform: uppercase;">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i> This operation is permanent
                    </span>
                </p>

                <button type="submit" class="bv-btn-custom-action mx-auto" style="padding: 16px 48px !important;">
                    <i class="fa-solid fa-paper-plane mr-3"></i> Confirm Ballot Submission
                </button>
            </div>
        </form>
    @endif
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const positionGroups = document.querySelectorAll('.position-group');

            positionGroups.forEach(group => {
                const max = parseInt(group.getAttribute('data-max'));
                const checkboxes = group.querySelectorAll('input[type="checkbox"]');

                if (checkboxes.length > 0) {
                    checkboxes.forEach(checkbox => {
                        checkbox.addEventListener('change', function () {
                            const checkedCount = group.querySelectorAll('input[type="checkbox"]:checked').length;

                            if (checkedCount > max) {
                                this.checked = false;
                                alert(`You can only select up to ${max} candidates for this position.`);
                            }
                        });
                    });
                }
            });

            const form = document.getElementById('ballot-form');
            if (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const submitBtn = this.querySelector('button[type="submit"]');
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Anchoring Ballot...';

                    const payload = { candidates: {} };

                    this.querySelectorAll('input[name^="candidates["]').forEach(input => {
                        if (input.type === 'radio' && !input.checked) return;
                        if (input.type === 'checkbox' && !input.checked) return;

                        const nameMatch = input.name.match(/candidates\[(.*?)\]/);
                        if (nameMatch) {
                            const position = nameMatch[1].replace('[]', '');
                            const isArray = input.name.endsWith('[]');
                            
                            if (isArray) {
                                if (!payload.candidates[position]) payload.candidates[position] = [];
                                payload.candidates[position].push(input.value);
                            } else {
                                payload.candidates[position] = input.value;
                            }
                        }
                    });

                    fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    })
                        .then(async response => {
                            const data = await response.json();
                            if (response.ok && data.status === 'success') {
                                window.location.href = data.redirect || '{{ route("voter.receipt") }}';
                            } else {
                                let errorMessage = data.message || 'An error occurred during submission.';
                                if (data.errors) {
                                    const errorList = Object.values(data.errors).flat().join('\n');
                                    errorMessage += '\n\n' + errorList;
                                }
                                alert(errorMessage);
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane mr-3 text-sm"></i> Confirm Ballot Submission';
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('A network error occurred. Please try again.');
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane mr-3 text-sm"></i> Confirm Ballot Submission';
                        });
                });
            }
        });
    </script>
@endpush