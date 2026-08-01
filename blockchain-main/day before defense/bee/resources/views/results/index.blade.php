@extends('layouts.dashboard', ['title' => 'Election & Pageant Results'])

@section('content')
<div class="bv-page" style="display: flex; flex-direction: column; gap: 24px;">
    
    <!-- HEADER BANNER -->
    <div style="background: rgba(11, 17, 32, 0.85) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important; border-radius: 16px !important; padding: 28px 36px !important; backdrop-filter: blur(16px) !important; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3) !important;">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 24px; flex-wrap: wrap;">
            <div>
                <h1 style="font-size: 32px !important; font-weight: 900 !important; color: #ffffff !important; margin: 0 0 6px 0 !important; letter-spacing: -0.02em !important; line-height: 1.1 !important;">
                    Election & Pageant Results
                </h1>
                <p style="font-size: 12px !important; font-weight: 600 !important; color: #94a3b8 !important; margin: 0 !important;">
                    Real-time vote tallies anchored securely via cryptographic ledger verification.
                </p>
            </div>

            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <a href="{{ route('comelec.blockchain') }}" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.12); color: #cbd5e1; font-weight: 800; font-size: 11px; letter-spacing: 0.08em; padding: 12px 20px; border-radius: 10px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s;">
                    <i class="fa-solid fa-database" style="color: #60a5fa;"></i> AUDIT SOURCE LEDGER
                </a>
            </div>
        </div>
    </div>

    <!-- TAB SWITCHER FILTER & DYNAMIC RIGHT-SIDE BUTTONS -->
    @php
        $selectedType = request('event_type', 'election'); 
        if (isset($election)) {
            $selectedType = (method_exists($election, 'isPageant') ? $election->isPageant() : Str::contains(strtolower($election->title), 'pageant')) ? 'pageant' : 'election';
        }
    @endphp

    <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
        <!-- TYPE TOGGLE BUTTONS -->
        <div style="display: inline-flex; background: rgba(15, 23, 42, 0.8); padding: 5px; border-radius: 12px; border: 1px solid rgba(255, 255, 255, 0.08);">
            <button type="button" onclick="switchFilterTab('election')" id="tabBtnElection" 
                    style="padding: 10px 24px; border-radius: 8px; border: none; font-size: 11px; font-weight: 800; letter-spacing: 0.08em; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px; {{ $selectedType === 'election' ? 'background: #3b82f6; color: #ffffff; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);' : 'background: transparent; color: #94a3b8;' }}">
                <i class="fa-solid fa-check-to-slot"></i> ELECTIONS
            </button>
            <button type="button" onclick="switchFilterTab('pageant')" id="tabBtnPageant" 
                    style="padding: 10px 24px; border-radius: 8px; border: none; font-size: 11px; font-weight: 800; letter-spacing: 0.08em; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px; {{ $selectedType === 'pageant' ? 'background: #FFB400; color: #0f172a; box-shadow: 0 4px 12px rgba(255, 180, 0, 0.3);' : 'background: transparent; color: #94a3b8;' }}">
                <i class="fa-solid fa-crown"></i> PAGEANTS
            </button>
        </div>

        <!-- RIGHT SIDE DYNAMIC BUTTON CONTAINER -->
        <div style="display: flex; align-items: center; gap: 12px;">
            @if(isset($selectedElectionId) && isset($election))
                <!-- VIEW ELECTION TALLY BUTTON (Lilitaw lang kapag Election ang active/pinili) -->
                <button type="button" onclick="openTallyModal()" id="btnViewElectionTally" style="background: rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.4); color: #60a5fa; font-weight: 800; font-size: 11px; letter-spacing: 0.05em; padding: 12px 20px; border-radius: 10px; display: {{ $selectedType === 'election' ? 'inline-flex' : 'none' }}; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15); cursor: pointer; transition: all 0.2s;">
                    <i class="fa-solid fa-table"></i> VIEW ELECTION TALLY
                </button>

                <!-- VIEW TABULATION BREAKDOWN BUTTON (Lilitaw lang kapag Pageant ang active/pinili) -->
                <a href="{{ route('comelec.elections.tabulation', $election->id) }}" id="btnViewTabulation" style="background: rgba(255, 180, 0, 0.15); border: 1px solid rgba(255, 180, 0, 0.4); color: #FFB400; font-weight: 800; font-size: 11px; letter-spacing: 0.05em; padding: 12px 20px; border-radius: 10px; text-decoration: none; display: {{ $selectedType === 'pageant' ? 'inline-flex' : 'none' }}; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(255, 180, 0, 0.15); transition: all 0.2s;">
                    <i class="fa-solid fa-table-list"></i> VIEW TABULATION BREAKDOWN
                </a>
            @endif
        </div>
    </div>

    <!-- SELECT DROPDOWN CONTAINER -->
    <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; padding: 20px 24px;">
        <form id="resultsFilterForm" method="GET" action="{{ route('comelec.results.index') }}">
            <input type="hidden" name="event_type" id="eventTypeInput" value="{{ $selectedType }}">

            <label style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 8px; display: block;">
                SELECT <span id="dropdownLabelText">{{ strtoupper($selectedType) }}</span> SESSION
            </label>

            @php
                $allEvents = collect($elections ?? []);
                
                $electionsList = $allEvents->filter(function($e) {
                    $type = strtolower($e->type ?? '');
                    $title = strtolower($e->title ?? '');
                    return method_exists($e, 'isPageant') ? !$e->isPageant() : (!str_contains($type, 'pageant') && !str_contains($title, 'pageant'));
                });

                $pageantsList = $allEvents->filter(function($e) {
                    $type = strtolower($e->type ?? '');
                    $title = strtolower($e->title ?? '');
                    return method_exists($e, 'isPageant') ? $e->isPageant() : (str_contains($type, 'pageant') || str_contains($title, 'pageant'));
                });
            @endphp

            <div style="position: relative;">
                <!-- ELECTION SELECT DROPDOWN -->
                <select name="election_id" id="selectElection" onchange="this.form.submit()" 
                        style="width: 100%; background: rgba(11, 17, 32, 0.9); border: 1px solid rgba(255, 255, 255, 0.15); color: #ffffff; font-size: 13px; font-weight: 700; padding: 12px 18px; border-radius: 10px; outline: none; appearance: none; cursor: pointer; display: {{ $selectedType === 'election' ? 'block' : 'none' }};">
                    <option value="">-- Choose an Election --</option>
                    @foreach($electionsList as $e)
                        <option value="{{ $e->id }}" {{ (isset($selectedElectionId) && $selectedElectionId == $e->id) ? 'selected' : '' }}>
                            {{ $e->title }} ({{ strtoupper($e->status) }})
                        </option>
                    @endforeach
                </select>

                <!-- PAGEANT SELECT DROPDOWN -->
                <select name="election_id" id="selectPageant" onchange="this.form.submit()" 
                        style="width: 100%; background: rgba(11, 17, 32, 0.9); border: 1px solid rgba(255, 255, 255, 0.15); color: #ffffff; font-size: 13px; font-weight: 700; padding: 12px 18px; border-radius: 10px; outline: none; appearance: none; cursor: pointer; display: {{ $selectedType === 'pageant' ? 'block' : 'none' }};" {{ $selectedType === 'pageant' ? '' : 'disabled' }}>
                    <option value="">-- Choose a Pageant Event --</option>
                    @foreach($pageantsList as $e)
                        <option value="{{ $e->id }}" {{ (isset($selectedElectionId) && $selectedElectionId == $e->id) ? 'selected' : '' }}>
                            {{ $e->title }} ({{ strtoupper($e->status) }})
                        </option>
                    @endforeach
                </select>

                <div style="position: absolute; right: 16px; top: 50%; transform: translateY(-50%); pointer-events: none; color: #94a3b8;">
                    <i class="fa-solid fa-chevron-down" style="font-size: 12px;"></i>
                </div>
            </div>
        </form>
    </div>

    <!-- RESULTS DISPLAY AREA -->
    @if(isset($selectedElectionId) && isset($election))
        @php
            $positions = collect($candidates)->pluck('position')->unique()->sort(function($a, $b) {
                $order = [
                    'PRESIDENT' => 1, 
                    'VICE PRESIDENT' => 2, 
                    'SECRETARY' => 3, 
                    'TREASURER' => 4, 
                    'AUDITOR' => 5, 
                    'PRO' => 6, 
                    'PIO' => 7, 
                    'COLLEGE REPRESENTATIVE' => 8
                ];
                $valA = $order[strtoupper($a)] ?? 99;
                $valB = $order[strtoupper($b)] ?? 99;
                return $valA <=> $valB;
            });

            $isPageantEvent = method_exists($election, 'isPageant') ? $election->isPageant() : Str::contains(strtolower($election->title), 'pageant');
        @endphp

        <!-- GROUPED RESULTS BY POSITION -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            @foreach($positions as $position)
                @php
                    $group = collect($candidates)->where('position', $position)->sortByDesc('vote_count');
                    $maxVotes = $group->max('vote_count');
                @endphp

                <div style="background: rgba(15, 23, 42, 0.4); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 16px; padding: 24px;">
                    <!-- POSITION HEADER -->
                    <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(255, 255, 255, 0.08); padding-bottom: 12px; margin-bottom: 20px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 4px; height: 16px; background: {{ $isPageantEvent ? '#FFB400' : '#3b82f6' }}; border-radius: 2px;"></div>
                            <h3 style="color: #ffffff; font-size: 14px; font-weight: 900; letter-spacing: 0.05em; margin: 0; text-transform: uppercase;">
                                {{ $position }}
                            </h3>
                        </div>
                        <span style="font-size: 11px; font-weight: 800; color: #64748b;">
                            TOTAL VOTES: {{ $group->sum('vote_count') }}
                        </span>
                    </div>

                    @if(str_contains(strtoupper($position), 'COLLEGE REPRESENTATIVE'))
                        @php $colleges = $group->pluck('college')->unique(); @endphp
                        @foreach($colleges as $college)
                            @php
                                $upperCollege = strtoupper(trim($college));
                                $collegeColor = '#3b82f6'; 
                                if (str_contains($upperCollege, 'CCS')) {
                                    $collegeColor = '#eab308'; 
                                } elseif (str_contains($upperCollege, 'CTDE')) {
                                    $collegeColor = '#3b82f6'; 
                                } elseif (str_contains($upperCollege, 'BUHI')) {
                                    $collegeColor = '#ec4899'; 
                                } elseif (str_contains($upperCollege, 'CTHBM')) {
                                    $collegeColor = '#22c55e'; 
                                } elseif (str_contains($upperCollege, 'CEA')) {
                                    $collegeColor = '#94a3b8'; 
                                } elseif (str_contains($upperCollege, 'CAS')) {
                                    $collegeColor = '#ef4444'; 
                                } elseif (str_contains($upperCollege, 'CHS')) {
                                    $collegeColor = '#a855f7'; 
                                }
                            @endphp

                            <!-- DEPARTMENT CONTAINER -->
                            <div style="background: rgba(11, 17, 32, 0.5); border: 1px solid rgba(255, 255, 255, 0.06); border-radius: 14px; padding: 20px; margin-bottom: 20px;">
                                <div style="display: flex; align-items: center; gap: 8px; border-left: 3px solid {{ $collegeColor }}; border-top-left-radius: 6px; border-bottom-left-radius: 6px; padding-left: 10px; margin-bottom: 16px;">
                                    <i class="fa-solid fa-graduation-cap" style="color: {{ $collegeColor }}; font-size: 12px;"></i>
                                    <span style="font-size: 11px; color: {{ $collegeColor }}; font-weight: 900; text-transform: uppercase; letter-spacing: 0.08em;">
                                        {{ $college ?: 'GENERAL' }} DEPARTMENT
                                    </span>
                                </div>

                                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px;">
                                    @foreach($group->where('college', $college)->sortByDesc('vote_count') as $c)
                                        @php $c->percentage = $group->sum('vote_count') > 0 ? round(($c->vote_count / $group->sum('vote_count')) * 100, 1) : 0; @endphp
                                        @include('partials.candidate-card-results', ['c' => $c, 'maxVotes' => $maxVotes, 'isPageant' => $isPageantEvent])
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px;">
                            @foreach($group as $c)
                                @php 
                                    $totalInGroup = $group->sum('vote_count');
                                    $c->percentage = $totalInGroup > 0 ? round(($c->vote_count / $totalInGroup) * 100, 1) : 0; 
                                @endphp
                                @include('partials.candidate-card-results', ['c' => $c, 'maxVotes' => $maxVotes, 'isPageant' => $isPageantEvent])
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- PRINTABLE / VIEWABLE ELECTION TALLY MODAL TABLE -->
        <div id="tallyModal" style="display: none; position: fixed; inset: 0; background: rgba(5, 8, 20, 0.85); z-index: 9999; backdrop-filter: blur(8px); overflow-y: auto; padding: 40px 20px;">
            <div style="max-width: 900px; margin: 0 auto; background: #0b1120; border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 16px; padding: 32px; box-shadow: 0 25px 50px rgba(0,0,0,0.5);">
                
                <!-- MODAL HEADER -->
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding-bottom: 20px; margin-bottom: 24px;" class="no-print">
                    <div>
                        <h2 style="color: #FFEB3B; font-size: 20px; font-weight: 900; margin: 0 0 4px 0;">BEEVOTE SYSTEM - OFFICIAL TALLY</h2>
                        <p style="color: #FFEB3B; font-size: 12px; margin: 0; font-weight: 700;">CSPC University Student Council 2026</p>
                    </div>
                    <div style="display: flex; gap: 12px;">
                        <button type="button" onclick="window.print()" style="background: #3b82f6; color: #ffffff; border: none; font-weight: 800; font-size: 11px; padding: 10px 16px; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-print"></i> PRINT REPORT
                        </button>
                        <button type="button" onclick="closeTallyModal()" style="background: rgba(255, 255, 255, 0.08); color: #cbd5e1; border: none; font-weight: 800; font-size: 11px; padding: 10px 16px; border-radius: 8px; cursor: pointer;">
                            <i class="fa-solid fa-xmark"></i> CLOSE
                        </button>
                    </div>
                </div>

                <!-- PRINTABLE CONTENT AREA -->
                <div id="printArea">
                    <div style="text-align: center; margin-bottom: 24px;">
                        <h2 style="font-size: 18px; font-weight: 900; color: #FFEB3B; margin: 0;" class="print-yellow-title">BEEVOTE SYSTEM - OFFICIAL TALLY</h2>
                        <p style="font-size: 13px; color: #FFEB3B; font-weight: 700; margin: 4px 0;" class="print-yellow-subtitle">CSPC University Student Council 2026</p>
                        <p style="font-size: 11px; color: #94a3b8; margin: 2px 0;">{{ $election->title }}</p>
                    </div>

                    @php
                        $sortedCandidatesForTable = collect($candidates)->sort(function($a, $b) use ($positions) {
                            $order = [
                                'PRESIDENT' => 1, 
                                'VICE PRESIDENT' => 2, 
                                'SECRETARY' => 3, 
                                'TREASURER' => 4, 
                                'AUDITOR' => 5, 
                                'PRO' => 6, 
                                'PIO' => 7, 
                                'COLLEGE REPRESENTATIVE' => 8
                            ];
                            $posA = $order[strtoupper($a->position)] ?? 99;
                            $posB = $order[strtoupper($b->position)] ?? 99;
                            
                            if ($posA !== $posB) {
                                return $posA <=> $posB;
                            }
                            return ($b->vote_count ?? 0) <=> ($a->vote_count ?? 0);
                        });
                    @endphp

                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 12px;">
                        <thead>
                            <tr style="border-bottom: 2px solid rgba(255, 255, 255, 0.15); background: rgba(255, 255, 255, 0.03);" class="table-header-row">
                                <th style="padding: 12px; color: #94a3b8; font-weight: 800;">POSITION</th>
                                <th style="padding: 12px; color: #94a3b8; font-weight: 800;">CANDIDATE NAME</th>
                                <th style="padding: 12px; color: #94a3b8; font-weight: 800;">PARTY / AFFILIATION</th>
                                <th style="padding: 12px; color: #94a3b8; font-weight: 800;">DEPARTMENT</th>
                                <th style="padding: 12px; color: #94a3b8; font-weight: 800; text-align: right;">TOTAL VOTES</th>
                                <th style="padding: 12px; color: #94a3b8; font-weight: 800; text-align: right;">PERCENTAGE</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sortedCandidatesForTable as $c)
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.06);">
                                    <td style="padding: 12px; color: #ffffff; font-weight: 700;">{{ strtoupper($c->position) }}</td>
                                    <td style="padding: 12px; color: #ffffff; font-weight: 800;">{{ $c->name ?? $c->candidate_name }}</td>
                                    <td style="padding: 12px; color: #cbd5e1;">{{ $c->party_name ?? 'Independent' }}</td>
                                    <td style="padding: 12px; color: #cbd5e1;">{{ $c->college ?? 'N/A' }}</td>
                                    <td style="padding: 12px; color: #60a5fa; font-weight: 900; text-align: right;">{{ number_format($c->vote_count ?? 0) }}</td>
                                    <td style="padding: 12px; color: #22c55e; font-weight: 800; text-align: right;">{{ $c->percentage ?? 0 }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    @elseif(isset($selectedElectionId))
        <!-- EMPTY DATA STATE -->
        <div style="background: rgba(15, 23, 42, 0.4); border: 1px dashed rgba(255, 255, 255, 0.1); border-radius: 16px; padding: 60px; text-align: center;">
            <i class="fa-solid fa-triangle-exclamation" style="font-size: 32px; color: #f59e0b; margin-bottom: 12px;"></i>
            <p style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.2em; margin: 0;">
                No operational data found for this session
            </p>
        </div>
    @else
        <!-- INITIAL STATE -->
        <div style="background: rgba(15, 23, 42, 0.4); border: 1px dashed rgba(255, 255, 255, 0.1); border-radius: 16px; padding: 80px 20px; text-align: center;">
            <i class="fa-solid fa-chart-pie" style="font-size: 40px; color: #475569; margin-bottom: 16px;"></i>
            <p style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.3em; margin: 0;">
                Select an authorized election or pageant to view live tallies
            </p>
        </div>
    @endif
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #tallyModal, #tallyModal * {
        visibility: visible;
    }
    #tallyModal {
        position: absolute;
        inset: 0;
        background: #ffffff !important;
        padding: 0 !important;
    }
    #tallyModal > div {
        border: none !important;
        box-shadow: none !important;
        background: #ffffff !important;
        color: #000000 !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    .print-yellow-title, .print-yellow-subtitle {
        color: #d97706 !important;
    }
    .no-print {
        display: none !important;
    }
    table th, table td {
        color: #000000 !important;
        border-color: #cbd5e1 !important;
    }
}
</style>

<script>
function switchFilterTab(type) {
    const input = document.getElementById('eventTypeInput');
    const selectElection = document.getElementById('selectElection');
    const selectPageant = document.getElementById('selectPageant');
    const btnElection = document.getElementById('tabBtnElection');
    const btnPageant = document.getElementById('tabBtnPageant');
    const labelText = document.getElementById('dropdownLabelText');
    const btnViewElectionTally = document.getElementById('btnViewElectionTally');
    const btnViewTabulation = document.getElementById('btnViewTabulation');

    input.value = type;
    labelText.innerText = type.toUpperCase();

    if (type === 'election') {
        selectElection.style.display = 'block';
        selectElection.removeAttribute('disabled');

        selectPageant.style.display = 'none';
        selectPageant.setAttribute('disabled', 'true');

        btnElection.style.background = '#3b82f6';
        btnElection.style.color = '#ffffff';
        btnElection.style.boxShadow = '0 4px 12px rgba(59, 130, 246, 0.3)';

        btnPageant.style.background = 'transparent';
        btnPageant.style.color = '#94a3b8';
        btnPageant.style.boxShadow = 'none';

        if (btnViewElectionTally) btnViewElectionTally.style.display = 'inline-flex';
        if (btnViewTabulation) btnViewTabulation.style.display = 'none';
    } else {
        selectPageant.style.display = 'block';
        selectPageant.removeAttribute('disabled');

        selectElection.style.display = 'none';
        selectElection.setAttribute('disabled', 'true');

        btnPageant.style.background = '#FFB400';
        btnPageant.style.color = '#0f172a';
        btnPageant.style.boxShadow = '0 4px 12px rgba(255, 180, 0, 0.3)';

        btnElection.style.background = 'transparent';
        btnElection.style.color = '#94a3b8';
        btnElection.style.boxShadow = 'none';

        if (btnViewElectionTally) btnViewElectionTally.style.display = 'none';
        if (btnViewTabulation) btnViewTabulation.style.display = 'inline-flex';
    }
}

function openTallyModal() {
    document.getElementById('tallyModal').style.display = 'block';
}

function closeTallyModal() {
    document.getElementById('tallyModal').style.display = 'none';
}
</script>
@endsection