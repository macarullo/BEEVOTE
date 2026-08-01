@extends('layouts.dashboard', ['title' => 'Manage Candidates - BeeVote'])

@section('content')
<div class="bv-page" style="display: flex; flex-direction: column; gap: 32px;">
    
    <!-- HEADER BANNER -->
    <div style="background: rgba(11, 17, 32, 0.85) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important; border-radius: 16px !important; padding: 28px 36px !important; backdrop-filter: blur(16px) !important; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3) !important;">
        <div style="display: flex !important; flex-direction: row !important; justify-content: space-between !important; align-items: flex-end !important; gap: 24px !important; flex-wrap: wrap !important;">
            <div>
                <h1 style="font-size: 32px !important; font-weight: 900 !important; color: #ffffff !important; margin: 0 0 6px 0 !important; letter-spacing: -0.02em !important; line-height: 1.1 !important;">
                    Candidate Registry
                </h1>
                <p style="font-size: 12px !important; font-weight: 600 !important; color: #94a3b8 !important; margin: 0 !important;">
                    Register and manage participant profiles for live elections and pageant sessions.
                </p>
            </div>
            
            <!-- ACTION BUTTONS (CLICK TO OPEN MODAL) -->
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <button type="button" onclick="openCandidateModal('election')" style="background: rgba(59, 130, 246, 0.15) !important; color: #60a5fa !important; font-weight: 800; font-size: 12px; letter-spacing: 0.05em; padding: 12px 20px; border-radius: 10px; border: 1px solid rgba(59, 130, 246, 0.4); cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s ease;">
                    <i class="fa-solid fa-user-plus"></i> ADD ELECTION CANDIDATE
                </button>
                
                <button type="button" onclick="openCandidateModal('pageant')" style="background: #FFB400 !important; color: #0f172a !important; font-weight: 800; font-size: 12px; letter-spacing: 0.05em; padding: 12px 20px; border-radius: 10px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(255, 180, 0, 0.25); transition: all 0.2s ease;">
                    <i class="fa-solid fa-crown"></i> ADD PAGEANT CONTESTANT
                </button>
            </div>
        </div>
    </div>

    <!-- FILTER BAR -->
    <div style="background: rgba(11, 17, 32, 0.6); padding: 12px 16px; border-radius: 14px; border: 1px solid rgba(255, 255, 255, 0.08); display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 6px; padding-right: 12px; border-right: 1px solid rgba(255, 255, 255, 0.1); color: #FFB400; font-size: 11px; font-weight: 800; text-transform: uppercase;">
                <i class="fa-solid fa-filter"></i> Filter:
            </div>
            <button type="button" class="filter-btn active" onclick="filterByEvent('all', this)" style="background: #FFB400; color: #0f172a; font-size: 12px; font-weight: 800; padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer;">
                All Events
            </button>
            @foreach($elections ?? [] as $election)
                <button type="button" class="filter-btn" onclick="filterByEvent('{{ $election->id }}', this)" style="background: rgba(15, 23, 42, 0.8); color: #94a3b8; font-size: 12px; font-weight: 700; padding: 8px 16px; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.1); cursor: pointer;">
                    {{ $election->title }}
                </button>
            @endforeach
        </div>
    </div>

    @php
        $allCandidates = collect($candidates ?? []);
        
        $electionCandidates = $allCandidates->filter(function($c) {
            $type = strtolower($c->election?->type ?? '');
            $title = strtolower($c->election?->title ?? '');
            return !Str::contains($type, ['pageant', 'contest']) && !Str::contains($title, ['pageant', 'contest']);
        });

        $pageantCandidates = $allCandidates->filter(function($c) {
            $type = strtolower($c->election?->type ?? '');
            $title = strtolower($c->election?->title ?? '');
            return Str::contains($type, ['pageant', 'contest']) || Str::contains($title, ['pageant', 'contest']);
        });
    @endphp

    <!-- CONTAINER 1: ELECTION CANDIDATES TABLE -->
    <div class="candidate-container-panel" id="electionContainer" style="background: rgba(15, 23, 42, 0.4); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 16px; padding: 24px;">
        <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(255, 255, 255, 0.08); padding-bottom: 16px; margin-bottom: 16px;">
            <div style="display: inline-flex; align-items: center; gap: 10px; background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3); padding: 8px 18px; border-radius: 8px;">
                <i class="fa-solid fa-user-tie" style="color: #60a5fa;"></i>
                <span style="color: #60a5fa; font-weight: 900; font-size: 14px; text-transform: uppercase;">ELECTION CANDIDATES</span>
            </div>
            <span id="electionCountBadge" style="font-size: 11px; font-weight: 800; color: #64748b;">
                {{ $electionCandidates->count() }} REGISTERED
            </span>
        </div>

        <div style="border-radius: 12px; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.05);">
            <table class="bv-table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: rgba(11, 17, 32, 0.8); text-align: left;">
                        <th style="color: #64748b; font-size: 10px; padding: 14px 18px;">NO.</th>
                        <th style="color: #64748b; font-size: 10px; padding: 14px 18px;">PORTRAIT</th>
                        <th style="color: #64748b; font-size: 10px; padding: 14px 18px;">FULL NAME</th>
                        <th style="color: #64748b; font-size: 10px; padding: 14px 18px;">COURSE</th>
                        <th style="color: #64748b; font-size: 10px; padding: 14px 18px;">POSITION</th>
                        <th style="color: #64748b; font-size: 10px; padding: 14px 18px;">COLLEGE / PARTYLIST</th>
                        <th style="color: #64748b; font-size: 10px; padding: 14px 18px;">ELECTION</th>
                    </tr>
                </thead>
                <tbody id="electionTableBody">
                    @forelse($electionCandidates as $idx => $candidate)
                        <tr class="candidate-row" data-election-id="{{ $candidate->election_id }}">
                            <td style="padding: 14px 18px; color: #60a5fa; font-weight: 900;">#{{ str_pad($candidate->display_order ?? ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                            <td style="padding: 14px 18px;">
                                @if($candidate->photo_path)
                                    <img src="{{ asset('storage/' . $candidate->photo_path) }}" alt="{{ $candidate->name }}" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover; border: 1.5px solid rgba(59, 130, 246, 0.3);">
                                @else
                                    <div style="width: 40px; height: 40px; border-radius: 8px; background: rgba(255, 255, 255, 0.05); display: flex; align-items: center; justify-content: center; font-weight: 800; color: #94a3b8; border: 1.5px solid rgba(59, 130, 246, 0.3);">
                                        {{ strtoupper(substr($candidate->name, 0, 2)) }}
                                    </div>
                                @endif
                            </td>
                            <td style="padding: 14px 18px; color: #fff; font-weight: 800;">{{ $candidate->name }}</td>
                            <td style="padding: 14px 18px; color: #94a3b8;">{{ $candidate->course ?: 'N/A' }}</td>
                            <td style="padding: 14px 18px;">
                                <span style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3); color: #60a5fa; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px;">
                                    {{ $candidate->position }}
                                </span>
                            </td>
                            <td style="padding: 14px 18px; color: #cbd5e1;">{{ $candidate->college ?: 'Universal' }} ({{ $candidate->partylist ?: 'Ind.' }})</td>
                            <td style="padding: 14px 18px; color: #e2e8f0;">{{ $candidate->election?->title ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr id="emptyElectionRow">
                            <td colspan="7" style="text-align: center; padding: 32px; color: #64748b; font-style: italic;">No election candidates registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- CONTAINER 2: PAGEANT CONTESTANTS TABLE -->
    <div class="candidate-container-panel" id="pageantContainer" style="background: rgba(15, 23, 42, 0.4); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 16px; padding: 24px;">
        <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(255, 255, 255, 0.08); padding-bottom: 16px; margin-bottom: 16px;">
            <div style="display: inline-flex; align-items: center; gap: 10px; background: rgba(255, 180, 0, 0.1); border: 1px solid rgba(255, 180, 0, 0.3); padding: 8px 18px; border-radius: 8px;">
                <i class="fa-solid fa-crown" style="color: #FFB400;"></i>
                <span style="color: #FFB400; font-weight: 900; font-size: 14px; text-transform: uppercase;">PAGEANT CONTESTANTS</span>
            </div>
            <span id="pageantCountBadge" style="font-size: 11px; font-weight: 800; color: #64748b;">
                {{ $pageantCandidates->count() }} REGISTERED
            </span>
        </div>

        <div style="border-radius: 12px; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.05);">
            <table class="bv-table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: rgba(11, 17, 32, 0.8); text-align: left;">
                        <th style="color: #64748b; font-size: 10px; padding: 14px 18px;">CAND #</th>
                        <th style="color: #64748b; font-size: 10px; padding: 14px 18px;">PORTRAIT</th>
                        <th style="color: #64748b; font-size: 10px; padding: 14px 18px;">FULL NAME</th>
                        <th style="color: #64748b; font-size: 10px; padding: 14px 18px;">TITLE / CATEGORY</th>
                        <th style="color: #64748b; font-size: 10px; padding: 14px 18px;">DEPARTMENT</th>
                        <th style="color: #64748b; font-size: 10px; padding: 14px 18px;">PAGEANT SESSION</th>
                    </tr>
                </thead>
                <tbody id="pageantTableBody">
                    @forelse($pageantCandidates as $idx => $candidate)
                        <tr class="candidate-row" data-election-id="{{ $candidate->election_id }}">
                            <td style="padding: 14px 18px; color: #FFB400; font-weight: 900;">#{{ str_pad($candidate->display_order ?? ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                            <td style="padding: 14px 18px;">
                                @if($candidate->photo_path)
                                    <img src="{{ asset('storage/' . $candidate->photo_path) }}" alt="{{ $candidate->name }}" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover; border: 1.5px solid rgba(255, 180, 0, 0.3);">
                                @else
                                    <div style="width: 40px; height: 40px; border-radius: 8px; background: rgba(255, 255, 255, 0.05); display: flex; align-items: center; justify-content: center; font-weight: 800; color: #94a3b8; border: 1.5px solid rgba(255, 180, 0, 0.3);">
                                        {{ strtoupper(substr($candidate->name, 0, 2)) }}
                                    </div>
                                @endif
                            </td>
                            <td style="padding: 14px 18px; color: #fff; font-weight: 800;">{{ $candidate->name }}</td>
                            <td style="padding: 14px 18px;">
                                <span style="background: rgba(255, 180, 0, 0.1); border: 1px solid rgba(255, 180, 0, 0.3); color: #FFB400; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px;">
                                    {{ $candidate->position }}
                                </span>
                            </td>
                            <td style="padding: 14px 18px; color: #cbd5e1;">{{ $candidate->college ?: 'Universal' }}</td>
                            <td style="padding: 14px 18px; color: #e2e8f0;">{{ $candidate->election?->title ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr id="emptyPageantRow">
                            <td colspan="6" style="text-align: center; padding: 32px; color: #64748b; font-style: italic;">No pageant contestants registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- POPUP MODAL CONTAINER (PERFECT CENTER FOR BOTH ELECTION & PAGEANT) -->
    <div id="candidateModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; background: rgba(6, 11, 23, 0.85); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); z-index: 999999; align-items: center; justify-content: center; padding: 20px; box-sizing: border-box;">
        <div style="max-width: 600px; width: 100%; background: #0f172a; border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 20px; box-shadow: 0 25px 60px rgba(0, 0, 0, 0.8); overflow: hidden; display: flex; flex-direction: column; position: relative;">
            
            <!-- MODAL HEADER -->
            <div style="background: rgba(15, 23, 42, 0.95); padding: 20px 28px; border-bottom: 1px solid rgba(255, 255, 255, 0.08); display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 14px;">
                    <div id="modalIconBox" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(255, 180, 0, 0.15); border: 1px solid rgba(255, 180, 0, 0.3); display: flex; align-items: center; justify-content: center; color: #FFB400; font-size: 18px;">
                        <i id="modalHeaderIcon" class="fa-solid fa-user-plus"></i>
                    </div>
                    <div>
                        <span id="modalBadge" style="color: #FFB400; font-size: 10px; font-weight: 800; letter-spacing: 0.15em; text-transform: uppercase; display: block;">ENTRY REGISTRATION</span>
                        <h2 id="modalTitle" style="font-size: 20px; font-weight: 900; color: #ffffff; margin: 0;">Register Participant</h2>
                    </div>
                </div>
                <button type="button" onclick="closeCandidateModal()" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 50%; width: 36px; height: 36px; color: #94a3b8; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- MODAL FORM BODY -->
            <form id="candidateForm" method="POST" action="{{ route('comelec.candidates.store') }}" enctype="multipart/form-data" onsubmit="submitFormViaAjax(event)" style="padding: 28px; max-height: 75vh; overflow-y: auto; display: flex; flex-direction: column; gap: 18px;" novalidate>
                @csrf
                
                <div id="validationAlert" style="display: none; background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.4); border-radius: 10px; padding: 12px 16px; color: #fca5a5; font-size: 12px; font-weight: 700; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 16px; color: #ef4444;"></i>
                    <span>Pakisagutan ang lahat ng kinakailangang field!</span>
                </div>

                <div>
                    <label style="color: #cbd5e1; font-size: 11px; font-weight: 800; text-transform: uppercase; margin-bottom: 8px; display: block;">
                        ASSIGN TO EVENT SESSION <span style="color: #ef4444;">*</span>
                    </label>
                    <select id="electionSelect" name="election_id" style="width: 100%; background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(255,255,255,0.15); color: #fff; font-weight: 700; border-radius: 10px; padding: 12px 16px; outline: none;">
                        <option value="" disabled selected>-- Pumili ng Event --</option>
                        @foreach($elections ?? [] as $election)
                            <option value="{{ $election->id }}" data-type="{{ strtolower($election->type ?? '') }}">
                                {{ $election->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- ELECTION DYNAMIC FIELDS -->
                <div id="electionFields" style="display: none; flex-direction: column; gap: 16px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label style="color: #cbd5e1; font-size: 11px; font-weight: 800; display: block; margin-bottom: 6px;">CANDIDATE FULL NAME <span style="color: #ef4444;">*</span></label>
                            <input type="text" name="election_name" id="election_name" placeholder="Juan Dela Cruz" style="width: 100%; background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(255,255,255,0.15); color: #fff; border-radius: 8px; padding: 10px 14px; outline: none;">
                        </div>
                        <div>
                            <label style="color: #cbd5e1; font-size: 11px; font-weight: 800; display: block; margin-bottom: 6px;">POSITION <span style="color: #ef4444;">*</span></label>
                            <input type="text" name="election_position" id="election_position" placeholder="President, Representative..." style="width: 100%; background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(255,255,255,0.15); color: #fff; border-radius: 8px; padding: 10px 14px; outline: none;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="color: #cbd5e1; font-size: 11px; font-weight: 800; display: block; margin-bottom: 6px;">COURSE / YEAR</label>
                            <input type="text" name="election_course" placeholder="BSCS 4A" style="width: 100%; background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(255,255,255,0.15); color: #fff; border-radius: 8px; padding: 10px 14px;">
                        </div>
                        <div>
                            <label style="color: #cbd5e1; font-size: 11px; font-weight: 800; display: block; margin-bottom: 6px;">COLLEGE</label>
                            <input type="text" name="election_college" placeholder="CCS" style="width: 100%; background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(255,255,255,0.15); color: #fff; border-radius: 8px; padding: 10px 14px;">
                        </div>
                        <div>
                            <label style="color: #cbd5e1; font-size: 11px; font-weight: 800; display: block; margin-bottom: 6px;">PARTYLIST</label>
                            <input type="text" name="election_partylist" placeholder="Independent" style="width: 100%; background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(255,255,255,0.15); color: #fff; border-radius: 8px; padding: 10px 14px;">
                        </div>
                    </div>
                </div>

                <!-- PAGEANT DYNAMIC FIELDS -->
                <div id="pageantFields" style="display: none; flex-direction: column; gap: 16px;">
                    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 16px;">
                        <div>
                            <label style="color: #cbd5e1; font-size: 11px; font-weight: 800; display: block; margin-bottom: 6px;">CONTESTANT # <span style="color: #FFB400;">*</span></label>
                            <input type="number" name="pageant_order" id="pageant_order" placeholder="1" style="width: 100%; background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(255,255,255,0.15); color: #fff; border-radius: 8px; padding: 10px 14px; outline: none;">
                        </div>
                        <div>
                            <label style="color: #cbd5e1; font-size: 11px; font-weight: 800; display: block; margin-bottom: 6px;">FULL NAME <span style="color: #FFB400;">*</span></label>
                            <input type="text" name="pageant_name" id="pageant_name" placeholder="Maria Santos" style="width: 100%; background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(255,255,255,0.15); color: #fff; border-radius: 8px; padding: 10px 14px; outline: none;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label style="color: #cbd5e1; font-size: 11px; font-weight: 800; display: block; margin-bottom: 6px;">TITLE / CATEGORY <span style="color: #FFB400;">*</span></label>
                            <input type="text" name="pageant_position" id="pageant_position" placeholder="Miss CSPC..." style="width: 100%; background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(255,255,255,0.15); color: #fff; border-radius: 8px; padding: 10px 14px; outline: none;">
                        </div>
                        <div>
                            <label style="color: #cbd5e1; font-size: 11px; font-weight: 800; display: block; margin-bottom: 6px;">DEPARTMENT</label>
                            <input type="text" name="pageant_college" placeholder="College of Engineering" style="width: 100%; background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(255,255,255,0.15); color: #fff; border-radius: 8px; padding: 10px 14px;">
                        </div>
                    </div>
                </div>

                <!-- PORTRAIT UPLOAD FIELD -->
                <div style="background: rgba(15, 23, 42, 0.6); padding: 16px; border-radius: 12px; border: 1px dashed rgba(255,255,255,0.15);">
                    <label style="color: #cbd5e1; font-size: 11px; font-weight: 800; display: block; margin-bottom: 8px;">
                        <i class="fa-solid fa-image" style="margin-right: 6px; color: #FFB400;"></i> OFFICIAL PORTRAIT IMAGE
                    </label>
                    <input type="file" name="photo" accept="image/*" style="width: 100%; color: #94a3b8; font-size: 12px; background: rgba(11, 17, 32, 0.5); padding: 8px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1);">
                </div>

                <!-- SUBMIT / CANCEL BUTTONS -->
                <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 20px;">
                    <button type="button" onclick="closeCandidateModal()" style="background: rgba(255,255,255,0.05); color: #cbd5e1; font-weight: 700; font-size: 12px; padding: 12px 20px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.1); cursor: pointer;">
                        Cancel
                    </button>
                    <button type="submit" id="submitBtn" style="background: #FFB400; color: #0f172a; font-weight: 900; font-size: 12px; padding: 12px 28px; border-radius: 10px; border: none; cursor: pointer;">
                        REGISTER CANDIDATE
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let currentMode = 'election';

    function openCandidateModal(mode) {
        currentMode = mode;
        const modal = document.getElementById('candidateModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalBadge = document.getElementById('modalBadge');
        const modalIcon = document.getElementById('modalHeaderIcon');
        const iconBox = document.getElementById('modalIconBox');
        const submitBtn = document.getElementById('submitBtn');
        const select = document.getElementById('electionSelect');

        document.getElementById('validationAlert').style.display = 'none';

        // Direct append to body guarantees absolute dead-center positioning ignoring sidebar offset
        document.body.appendChild(modal);
        modal.style.display = 'flex';

        // Filter Dropdown Event Options
        let foundMatch = false;
        Array.from(select.options).forEach(opt => {
            if (!opt.value) return;
            const type = (opt.getAttribute('data-type') || '');
            const isPageant = type.includes('pageant') || type.includes('contest');

            if (mode === 'pageant' && isPageant) {
                opt.style.display = '';
                if (!foundMatch) { select.value = opt.value; foundMatch = true; }
            } else if (mode === 'election' && !isPageant) {
                opt.style.display = '';
                if (!foundMatch) { select.value = opt.value; foundMatch = true; }
            } else {
                opt.style.display = 'none';
            }
        });

        if (!foundMatch) select.value = '';

        if (mode === 'pageant') {
            modalTitle.innerText = "Add Pageant Contestant";
            modalBadge.innerText = "PAGEANT REGISTRATION";
            modalBadge.style.color = "#FFB400";
            iconBox.style.background = "rgba(255, 180, 0, 0.15)";
            iconBox.style.color = "#FFB400";
            iconBox.style.borderColor = "rgba(255, 180, 0, 0.3)";
            modalIcon.className = "fa-solid fa-crown";
            submitBtn.style.background = "#FFB400";
            submitBtn.style.color = "#0f172a";

            document.getElementById('electionFields').style.display = 'none';
            document.getElementById('pageantFields').style.display = 'flex';
        } else {
            modalTitle.innerText = "Add Election Candidate";
            modalBadge.innerText = "ELECTION REGISTRATION";
            modalBadge.style.color = "#60a5fa";
            iconBox.style.background = "rgba(59, 130, 246, 0.15)";
            iconBox.style.color = "#60a5fa";
            iconBox.style.borderColor = "rgba(59, 130, 246, 0.3)";
            modalIcon.className = "fa-solid fa-user-tie";
            submitBtn.style.background = "#3b82f6";
            submitBtn.style.color = "#ffffff";

            document.getElementById('electionFields').style.display = 'flex';
            document.getElementById('pageantFields').style.display = 'none';
        }
    }

    function closeCandidateModal() {
        document.getElementById('candidateModal').style.display = 'none';
        document.getElementById('candidateForm').reset();
    }

    // REAL-TIME AJAX SUBMISSION
    async function submitFormViaAjax(event) {
        event.preventDefault();

        const select = document.getElementById('electionSelect');
        const alertBox = document.getElementById('validationAlert');
        let isValid = true;

        if (!select.value) isValid = false;

        if (currentMode === 'election') {
            if (!document.getElementById('election_name').value.trim()) isValid = false;
            if (!document.getElementById('election_position').value.trim()) isValid = false;
        } else {
            if (!document.getElementById('pageant_order').value.trim()) isValid = false;
            if (!document.getElementById('pageant_name').value.trim()) isValid = false;
            if (!document.getElementById('pageant_position').value.trim()) isValid = false;
        }

        if (!isValid) {
            alertBox.style.display = 'flex';
            return;
        }

        const form = document.getElementById('candidateForm');
        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            });

            if (response.ok) {
                const result = await response.json();
                closeCandidateModal();

                // AUTOMATICALLY APPEND CANDIDATE TO TABLE
                appendCandidateToTable(result.candidate, currentMode);
            } else {
                alert("May naganap na error sa pag-save.");
            }
        } catch (error) {
            console.error("Submission error:", error);
        }
    }

    function appendCandidateToTable(cand, mode) {
        const tbodyId = mode === 'election' ? 'electionTableBody' : 'pageantTableBody';
        const emptyRowId = mode === 'election' ? 'emptyElectionRow' : 'emptyPageantRow';
        const tbody = document.getElementById(tbodyId);
        const emptyRow = document.getElementById(emptyRowId);

        if (emptyRow) emptyRow.remove();

        const tr = document.createElement('tr');
        tr.className = 'candidate-row';
        tr.setAttribute('data-election-id', cand.election_id);

        const portraitHtml = cand.photo_url 
            ? `<img src="${cand.photo_url}" alt="${cand.name}" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover; border: 1.5px solid ${mode === 'election' ? 'rgba(59, 130, 246, 0.3)' : 'rgba(255, 180, 0, 0.3)'};">`
            : `<div style="width: 40px; height: 40px; border-radius: 8px; background: rgba(255, 255, 255, 0.05); display: flex; align-items: center; justify-content: center; font-weight: 800; color: #94a3b8; border: 1.5px solid ${mode === 'election' ? 'rgba(59, 130, 246, 0.3)' : 'rgba(255, 180, 0, 0.3)'};">${cand.name.substring(0, 2).toUpperCase()}</div>`;

        if (mode === 'election') {
            tr.innerHTML = `
                <td style="padding: 14px 18px; color: #60a5fa; font-weight: 900;">#${String(cand.display_order || 1).padStart(2, '0')}</td>
                <td style="padding: 14px 18px;">${portraitHtml}</td>
                <td style="padding: 14px 18px; color: #fff; font-weight: 800;">${cand.name}</td>
                <td style="padding: 14px 18px; color: #94a3b8;">${cand.course || 'N/A'}</td>
                <td style="padding: 14px 18px;">
                    <span style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3); color: #60a5fa; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px;">
                        ${cand.position}
                    </span>
                </td>
                <td style="padding: 14px 18px; color: #cbd5e1;">${cand.college || 'Universal'} (${cand.partylist || 'Ind.'})</td>
                <td style="padding: 14px 18px; color: #e2e8f0;">${cand.election_title}</td>
            `;
        } else {
            tr.innerHTML = `
                <td style="padding: 14px 18px; color: #FFB400; font-weight: 900;">#${String(cand.display_order || 1).padStart(2, '0')}</td>
                <td style="padding: 14px 18px;">${portraitHtml}</td>
                <td style="padding: 14px 18px; color: #fff; font-weight: 800;">${cand.name}</td>
                <td style="padding: 14px 18px;">
                    <span style="background: rgba(255, 180, 0, 0.1); border: 1px solid rgba(255, 180, 0, 0.3); color: #FFB400; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px;">
                        ${cand.position}
                    </span>
                </td>
                <td style="padding: 14px 18px; color: #cbd5e1;">${cand.college || 'Universal'}</td>
                <td style="padding: 14px 18px; color: #e2e8f0;">${cand.election_title}</td>
            `;
        }

        tbody.appendChild(tr);
    }

    function filterByEvent(eventId, btn) {
        document.querySelectorAll('.filter-btn').forEach(b => {
            b.style.background = 'rgba(15, 23, 42, 0.8)';
            b.style.color = '#94a3b8';
        });
        btn.style.background = '#FFB400';
        btn.style.color = '#0f172a';

        document.querySelectorAll('.candidate-row').forEach(row => {
            if (eventId === 'all' || row.getAttribute('data-election-id') === eventId) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
@endsection