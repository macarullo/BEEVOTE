@extends('layouts.dashboard', ['title' => 'Election Management'])

@section('content')
<div class="bv-page" style="display: flex; flex-direction: column; gap: 40px;">
    <!-- PAGE HEADER -->
    <div class="bv-page-header" style="background: rgba(15, 23, 42, 0.6) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important; border-radius: 12px; padding: 24px; margin-bottom: 32px !important; backdrop-filter: blur(12px);">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="bv-page-heading" style="color: #ffffff !important; font-size: 26px; font-weight: 900; margin: 0 0 4px 0; letter-spacing: -0.02em;">Events</h1>
                <p class="bv-page-subheading" style="color: #94a3b8 !important; font-size: 14px; margin: 0;">Create and manage organization events.</p>
            </div>
            <button class="bv-btn" style="background: #FFB400 !important; color: #0f172a !important; font-weight: 800; font-size: 13px; letter-spacing: 0.05em; padding: 14px 28px; border-radius: 8px; border: none; width: auto; display: inline-flex; align-items: center; gap: 10px; cursor: pointer; transition: all 0.2s ease; box-shadow: 0 4px 12px rgba(255, 180, 0, 0.2);" onclick="document.getElementById('createElectionModal').style.display='flex';">
                <i class="fa-solid fa-plus text-sm"></i> CREATE EVENT
            </button>
        </div>
    </div>

    @php
        $allElections = collect($elections ?? []);
        $standardElections = $allElections->where('type', '!=', 'pageant');
        $pageantElections = $allElections->where('type', '===', 'pageant');
    @endphp

<!-- TOP STATS / METRICS GRID (4 CARDS) -->
<div style="display: flex !important; flex-wrap: wrap !important; gap: 16px !important; width: 100% !important; margin-bottom: 24px !important;">
    
    <!-- Card 1: Total Elections -->
    <div style="flex: 1 1 220px !important; background: #0c1427 !important; border: 1px solid rgba(255, 255, 255, 0.08) !important; border-radius: 14px !important; padding: 20px !important; display: flex !important; align-items: center !important; gap: 16px !important; box-sizing: border-box !important;">
        <div style="width: 52px !important; height: 52px !important; background: #172554 !important; color: #3b82f6 !important; border-radius: 12px !important; display: flex !important; align-items: center !important; justify-content: center !important; flex-shrink: 0 !important; font-size: 20px !important;">
            <i class="fa-solid fa-box-archive"></i>
        </div>
        <div style="display: flex !important; flex-direction: column !important; justify-content: center !important;">
            <span style="font-size: 11px !important; font-weight: 800 !important; text-transform: uppercase !important; letter-spacing: 0.05em !important; color: #94a3b8 !important; margin: 0 0 4px 0 !important; line-height: 1 !important; white-space: nowrap !important;">TOTAL ELECTIONS</span>
            <h3 style="font-size: 24px !important; font-weight: 900 !important; color: #ffffff !important; margin: 0 0 4px 0 !important; line-height: 1 !important;">{{ $allElections->count() }}</h3>
            <span style="font-size: 11px !important; color: #64748b !important; margin: 0 !important; line-height: 1 !important;">All Time</span>
        </div>
    </div>

    <!-- Card 2: Ongoing Events -->
    <div style="flex: 1 1 220px !important; background: #0c1427 !important; border: 1px solid rgba(255, 255, 255, 0.08) !important; border-radius: 14px !important; padding: 20px !important; display: flex !important; align-items: center !important; gap: 16px !important; box-sizing: border-box !important;">
        <div style="width: 52px !important; height: 52px !important; background: #064e3b !important; color: #10b981 !important; border-radius: 12px !important; display: flex !important; align-items: center !important; justify-content: center !important; flex-shrink: 0 !important; font-size: 20px !important;">
            <i class="fa-solid fa-arrow-trend-up"></i>
        </div>
        <div style="display: flex !important; flex-direction: column !important; justify-content: center !important;">
            <span style="font-size: 11px !important; font-weight: 800 !important; text-transform: uppercase !important; letter-spacing: 0.05em !important; color: #94a3b8 !important; margin: 0 0 4px 0 !important; line-height: 1 !important; white-space: nowrap !important;">ONGOING EVENTS</span>
            <h3 style="font-size: 24px !important; font-weight: 900 !important; color: #ffffff !important; margin: 0 0 4px 0 !important; line-height: 1 !important;">{{ $allElections->where('status', 'active')->count() }}</h3>
            <span style="font-size: 11px !important; color: #64748b !important; margin: 0 !important; line-height: 1 !important;">Currently Active</span>
        </div>
    </div>

    <!-- Card 3: Completed Events -->
    <div style="flex: 1 1 220px !important; background: #0c1427 !important; border: 1px solid rgba(255, 255, 255, 0.08) !important; border-radius: 14px !important; padding: 20px !important; display: flex !important; align-items: center !important; gap: 16px !important; box-sizing: border-box !important;">
        <div style="width: 52px !important; height: 52px !important; background: #3b0764 !important; color: #c084fc !important; border-radius: 12px !important; display: flex !important; align-items: center !important; justify-content: center !important; flex-shrink: 0 !important; font-size: 20px !important;">
            <i class="fa-solid fa-calendar-days"></i>
        </div>
        <div style="display: flex !important; flex-direction: column !important; justify-content: center !important;">
            <span style="font-size: 11px !important; font-weight: 800 !important; text-transform: uppercase !important; letter-spacing: 0.05em !important; color: #94a3b8 !important; margin: 0 0 4px 0 !important; line-height: 1 !important; white-space: nowrap !important;">COMPLETED EVENTS</span>
            <h3 style="font-size: 24px !important; font-weight: 900 !important; color: #ffffff !important; margin: 0 0 4px 0 !important; line-height: 1 !important;">{{ $allElections->where('status', 'ended')->count() }}</h3>
            <span style="font-size: 11px !important; color: #64748b !important; margin: 0 !important; line-height: 1 !important;">Successfully Ended</span>
        </div>
    </div>

<!-- Card 4: Total Participants -->
    <div style="flex: 1 1 220px !important; background: #0c1427 !important; border: 1px solid rgba(255, 255, 255, 0.08) !important; border-radius: 14px !important; padding: 20px !important; display: flex !important; align-items: center !important; gap: 16px !important; box-sizing: border-box !important;">
        <div style="width: 52px !important; height: 52px !important; background: #451a03 !important; color: #fbbf24 !important; border-radius: 12px !important; display: flex !important; align-items: center !important; justify-content: center !important; flex-shrink: 0 !important; font-size: 20px !important;">
            <i class="fa-solid fa-user-group"></i>
        </div>
        <div style="display: flex !important; flex-direction: column !important; justify-content: center !important;">
            <span style="font-size: 11px !important; font-weight: 800 !important; text-transform: uppercase !important; letter-spacing: 0.05em !important; color: #94a3b8 !important; margin: 0 0 4px 0 !important; line-height: 1 !important; white-space: nowrap !important;">TOTAL PARTICIPANTS</span>
            <h3 style="font-size: 24px !important; font-weight: 900 !important; color: #ffffff !important; margin: 0 0 4px 0 !important; line-height: 1 !important;">{{ number_format($totalParticipantsCount ?? 0) }}</h3>
            <span style="font-size: 11px !important; color: #64748b !important; margin: 0 !important; line-height: 1 !important;">Across All Events</span>
        </div>
    </div>

</div>

<!-- CONTAINER 1: STANDARD ELECTION EVENTS -->
<div class="bv-card" style="margin-bottom: 40px !important; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.1) !important; border-radius: 12px !important;">
    <div style="background: rgba(15, 23, 42, 0.9) !important; padding: 24px 32px !important; border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: space-between !important; width: 100% !important; box-sizing: border-box !important;">
        <div style="color: #FFB400 !important; font-weight: 900 !important; font-size: 16px !important; letter-spacing: 0.2em !important; text-transform: uppercase !important; display: flex !important; align-items: center !important; gap: 12px !important;">
            <i class="fa-solid fa-box-archive" style="color: #FFB400 !important; font-size: 18px !important;"></i> 
            <span>STANDARD ELECTION EVENTS</span>
        </div>
        <span class="bv-badge bv-badge--outline" style="color: #FFB400 !important; border-color: rgba(255, 180, 0, 0.5) !important; font-size: 11px !important; font-weight: 800 !important; padding: 6px 14px !important; border-radius: 20px !important;">
            {{ $standardElections->count() }} TOTAL
        </span>
    </div>

    <div class="table-container">
        <table class="bv-table">
            <thead>
                <tr>
                    <th>Election Title</th>
                    <th>System Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($standardElections as $election)
                    @php $status = strtolower($election->status ?? 'draft'); @endphp
                    <tr>
                        <td>
                            <span class="font-bold">{{ $election->title ?? 'Untitled Pool' }}</span>
                        </td>
                        <td>
                            <span class="bv-badge bv-badge--outline" style="font-size: 10px;">Standard Election</span>
                        </td>
                        <td>
                            <span class="bv-card__meta">{{ \Carbon\Carbon::parse($election->start_date)->format('M d, Y H:i') }}</span>
                        </td>
                        <td>
                            <span class="bv-card__meta">{{ \Carbon\Carbon::parse($election->end_date)->format('M d, Y H:i') }}</span>
                        </td>
                        <td>
                            @if($status === 'active')
                                <span class="bv-badge bv-badge--green">Operational</span>
                            @elseif($status === 'ended')
                                <span class="bv-badge bv-badge--outline">Concluded</span>
                            @elseif(now() < ($election->start_date ?? now()))
                                <span class="bv-badge bv-badge--amber">Scheduled</span>
                            @else
                                <span class="bv-badge bv-badge--outline">Draft Mode</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <div class="flex justify-end gap-2">
                                @if($status === 'draft')
                                    <button class="bv-btn bv-btn--primary" style="padding: 6px 12px; font-size: 11px; width: auto;" onclick="handleAction('{{ route('comelec.elections.start', $election) }}', 'Confirm activation? This will open the voting session.')">
                                        <i class="fa-solid fa-play mr-1.5"></i> Activate
                                    </button>
                                    <a href="{{ route('comelec.candidates.all') }}" class="bv-btn bv-btn--ghost" style="width: 36px; height: 36px; padding: 0; color: #10b981;" title="Manage Candidates">
                                        <i class="fa-solid fa-users text-xs"></i>
                                    </a>
                                    <button class="bv-btn bv-btn--ghost" style="width: 36px; height: 36px; padding: 0; color: #ef4444;" title="Delete Election" onclick="handleDelete('{{ route('comelec.elections.destroy', $election) }}')">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                @elseif($status === 'active')
                                    <a href="{{ route('comelec.monitor', $election) }}" class="bv-btn bv-btn--primary" style="padding: 6px 12px; font-size: 11px; width: auto;" title="Live Monitor">
                                        <i class="fa-solid fa-chart-line mr-1.5"></i> LIVE MONITOR
                                    </a>
                                @else
                                    <a href="{{ route('comelec.results.index', ['election_id' => $election->id]) }}" class="bv-btn bv-btn--primary" style="padding: 6px 12px; font-size: 11px; width: auto;">
                                        <i class="fa-solid fa-square-poll-vertical mr-1.5"></i> Audit Results
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 40px 0; text-align: center;">
                            <div class="flex flex-col items-center gap-2 opacity-30">
                                <i class="fa-solid fa-folder-open text-3xl"></i>
                                <p class="bv-card__meta">No standard elections found.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


<!-- CONTAINER 2: PAGEANT TABULATION EVENTS -->
<div class="bv-card" style="margin-bottom: 40px !important; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.1) !important; border-radius: 12px !important;">
    <div style="background: rgba(15, 23, 42, 0.9) !important; padding: 24px 32px !important; border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: space-between !important; width: 100% !important; box-sizing: border-box !important;">
        <div style="color: #FFB400 !important; font-weight: 900 !important; font-size: 16px !important; letter-spacing: 0.2em !important; text-transform: uppercase !important; display: flex !important; align-items: center !important; gap: 12px !important;">
            <i class="fa-solid fa-crown" style="color: #FFB400 !important; font-size: 18px !important;"></i> 
            <span>PAGEANT TABULATION EVENTS</span>
        </div>
        <span class="bv-badge bv-badge--outline" style="color: #FFB400 !important; border-color: rgba(255, 180, 0, 0.5) !important; font-size: 11px !important; font-weight: 800 !important; padding: 6px 14px !important; border-radius: 20px !important;">
            {{ $pageantElections->count() }} TOTAL
        </span>
    </div>

    <div class="table-container">
        <table class="bv-table">
            <thead>
                <tr>
                    <th>Event Title</th>
                    <th>System Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pageantElections as $election)
                    @php $status = strtolower($election->status ?? 'draft'); @endphp
                    <tr>
                        <td>
                            <span class="font-bold">{{ $election->title ?? 'Untitled Event' }}</span>
                        </td>
                        <td>
                            <span class="bv-badge bv-badge--gold" style="font-size: 10px;">Pageant Tabulation</span>
                        </td>
                        <td>
                            <span class="bv-card__meta">{{ \Carbon\Carbon::parse($election->start_date)->format('M d, Y H:i') }}</span>
                        </td>
                        <td>
                            <span class="bv-card__meta">{{ \Carbon\Carbon::parse($election->end_date)->format('M d, Y H:i') }}</span>
                        </td>
                        <td>
                            @if($status === 'active')
                                <span class="bv-badge bv-badge--green">Operational</span>
                            @elseif($status === 'ended')
                                <span class="bv-badge bv-badge--outline">Concluded</span>
                            @elseif(now() < ($election->start_date ?? now()))
                                <span class="bv-badge bv-badge--amber">Scheduled</span>
                            @else
                                <span class="bv-badge bv-badge--outline">Draft Mode</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <div class="flex justify-end gap-2">
                                @if($status === 'draft')
                                    <a href="{{ route('comelec.elections.criteria', $election) }}" class="bv-btn bv-btn--ghost" style="width: 36px; height: 36px; padding: 0; color: #FFB400;" title="Manage Criteria">
                                        <i class="fa-solid fa-list-check text-xs"></i>
                                    </a>
                                    <button class="bv-btn bv-btn--primary" style="padding: 6px 12px; font-size: 11px; width: auto;" onclick="handleAction('{{ route('comelec.elections.start', $election) }}', 'Confirm activation? This will open the voting session.')">
                                        <i class="fa-solid fa-play mr-1.5"></i> Activate
                                    </button>
                                    <div class="flex justify-end items-center gap-2">
                                        
                           <div style="display: flex; justify-content: flex-end; align-items: center; gap: 8px;">
                                <!-- Manage Candidates Button -->
                                <a href="{{ route('comelec.candidates.all') }}" style="display: inline-flex !important; align-items: center !important; justify-content: center !important; width: 34px !important; height: 34px !important; background: rgba(16, 185, 129, 0.15) !important; border: 1px solid rgba(16, 185, 129, 0.3) !important; border-radius: 8px !important; color: #10b981 !important; text-decoration: none !important;" title="Manage Candidates">
                                    <i class="fa-solid fa-users" style="font-size: 13px !important; margin: 0 !important; padding: 0 !important; line-height: 1 !important;"></i>
                                </a>

                                <!-- Delete Election Button -->
                                <button type="button" style="display: inline-flex !important; align-items: center !important; justify-content: center !important; width: 34px !important; height: 34px !important; background: rgba(239, 68, 68, 0.15) !important; border: 1px solid rgba(239, 68, 68, 0.3) !important; border-radius: 8px !important; color: #ef4444 !important; cursor: pointer !important;" title="Delete Election" onclick="handleDelete('{{ route('comelec.elections.destroy', $election) }}')">
                                    <i class="fa-solid fa-trash-can" style="font-size: 13px !important; margin: 0 !important; padding: 0 !important; line-height: 1 !important;"></i>
                                </button>
                            </div>

                                @elseif($status === 'active')
                                    <a href="{{ route('comelec.monitor', $election) }}" class="bv-btn bv-btn--primary" style="padding: 6px 12px; font-size: 11px; width: auto;" title="Live Monitor">
                                        <i class="fa-solid fa-chart-line mr-1.5"></i> LIVE MONITOR
                                    </a>
                                @else
                                    <a href="{{ route('comelec.results.index', ['election_id' => $election->id]) }}" class="bv-btn bv-btn--primary" style="padding: 6px 12px; font-size: 11px; width: auto;">
                                        <i class="fa-solid fa-square-poll-vertical mr-1.5"></i> Audit Results
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 40px 0; text-align: center;">
                            <div class="flex flex-col items-center gap-2 opacity-30">
                                <i class="fa-solid fa-folder-open text-3xl"></i>
                                <p class="bv-card__meta">No pageant events found.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- CREATE ELECTION / EVENT MODAL (ENLARGED & CLEAR DESIGN) -->
<div id="createElectionModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.88); backdrop-filter: blur(10px); z-index: 9999; align-items: center; justify-content: center; padding: 24px; overflow-y: auto;">
    <div class="bv-card" style="width: 100%; max-width: 850px; background: #0c1427 !important; border: 1px solid rgba(255, 255, 255, 0.15) !important; border-radius: 20px !important; box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.7) !important; max-height: 85vh; display: flex; flex-direction: column; padding: 0 !important; overflow: hidden; margin: auto;">
        
        <!-- Modal Header -->
        <div style="padding: 24px 32px; border-bottom: 1px solid rgba(255, 255, 255, 0.12); display: flex; align-items: center; justify-content: space-between; background: rgba(15, 23, 42, 0.9);">
            <div style="display: flex; align-items: center; gap: 16px;">
                <div style="width: 50px; height: 50px; border-radius: 12px; background: rgba(255, 180, 0, 0.12); border: 1px solid rgba(255, 180, 0, 0.4); color: #FFB400; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <div>
                    <h3 style="color: #ffffff; font-size: 20px; font-weight: 900; margin: 0; letter-spacing: 0.05em; text-transform: uppercase;">Initialize Event / Election</h3>
                    <p style="color: #94a3b8; font-size: 14px; margin: 4px 0 0 0;">Select event architecture and complete initial configuration.</p>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('createElectionModal').style.display='none'" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); color: #94a3b8; font-size: 20px; cursor: pointer; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Body / Form -->
        <form id="createElectionForm" style="padding: 32px; overflow-y: auto; flex: 1; display: flex; flex-direction: column; gap: 28px; margin: 0;">
            <div id="form-errors" style="display: none; padding: 16px; border-radius: 10px; background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.4); color: #ef4444; font-size: 13px; font-weight: 700;"></div>

            <!-- TYPE SELECTION -->
            <div>
                <label style="color: #94a3b8; font-size: 12px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.12em; display: block; margin-bottom: 14px;">1. Select System Architecture</label>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px;">
                    <!-- Option 1: Standard -->
                    <label style="position: relative; display: flex; flex-direction: column; padding: 20px; border-radius: 14px; border: 2px solid rgba(255, 255, 255, 0.12); background: rgba(255, 255, 255, 0.03); cursor: pointer; transition: all 0.2s ease;">
                        <input type="radio" name="type" value="standard" style="position: absolute; opacity: 0;" onchange="toggleElectionType()" required>
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                            <i class="fa-solid fa-box-archive" style="font-size: 24px; color: #FFB400;"></i>
                            <span class="radio-dot" style="width: 18px; height: 18px; border-radius: 50%; border: 2px solid rgba(255, 255, 255, 0.4); display: inline-block;"></span>
                        </div>
                        <span style="font-size: 16px; font-weight: 800; color: #ffffff;">Standard Election</span>
                        <span style="font-size: 13px; color: #94a3b8; margin-top: 6px; line-height: 1.5;">Multi-position voting system for student councils & organizational officers.</span>
                    </label>

                    <!-- Option 2: Pageant -->
                    <label style="position: relative; display: flex; flex-direction: column; padding: 20px; border-radius: 14px; border: 2px solid rgba(255, 255, 255, 0.12); background: rgba(255, 255, 255, 0.03); cursor: pointer; transition: all 0.2s ease;">
                        <input type="radio" name="type" value="pageant" style="position: absolute; opacity: 0;" onchange="toggleElectionType()" required>
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                            <i class="fa-solid fa-crown" style="font-size: 24px; color: #FFB400;"></i>
                            <span class="radio-dot" style="width: 18px; height: 18px; border-radius: 50%; border: 2px solid rgba(255, 255, 255, 0.4); display: inline-block;"></span>
                        </div>
                        <span style="font-size: 16px; font-weight: 800; color: #ffffff;">Pageant Tabulation</span>
                        <span style="font-size: 13px; color: #94a3b8; margin-top: 6px; line-height: 1.5;">Multi-phase criteria scoring setup with dynamic judge matrix computation.</span>
                    </label>
                </div>
            </div>

            <!-- STANDARD ELECTION FIELDS -->
            <div id="standardElectionFields" style="display: none; flex-direction: column; gap: 20px;">
                <label style="color: #94a3b8; font-size: 12px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.12em; display: block;">2. Standard Configuration</label>
                <div>
                    <label style="color: #e2e8f0; font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px;">Election Title <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="title_standard" class="bv-input std-input" style="padding: 12px 16px; font-size: 14px;" placeholder="e.g. University Student Council Elections 2026">
                </div>
                <div>
                    <label style="color: #e2e8f0; font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px;">Scope / College Association</label>
                    <input type="text" name="college_scope_standard" class="bv-input std-input" style="padding: 12px 16px; font-size: 14px;" placeholder="e.g. College of Computing Studies (Leave blank for All)">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label style="color: #e2e8f0; font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px;">Start Date & Time <span style="color: #ef4444;">*</span></label>
                        <input type="datetime-local" name="start_date_standard" class="bv-input std-input" style="padding: 12px 16px; font-size: 14px;">
                    </div>
                    <div>
                        <label style="color: #e2e8f0; font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px;">End Date & Time <span style="color: #ef4444;">*</span></label>
                        <input type="datetime-local" name="end_date_standard" class="bv-input std-input" style="padding: 12px 16px; font-size: 14px;">
                    </div>
                </div>
                <div>
                    <label style="color: #e2e8f0; font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px;">Description / Guidelines</label>
                    <textarea name="description_standard" class="bv-input std-input" rows="3" style="padding: 12px 16px; font-size: 14px;" placeholder="Brief statement regarding voting guidelines or scope..."></textarea>
                </div>
            </div>

            <!-- PAGEANT TABULATION FIELDS -->
            <div id="pageantEventFields" style="display: none; flex-direction: column; gap: 20px;">
                <label style="color: #94a3b8; font-size: 12px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.12em; display: block;">2. Event Details</label>
                <div>
                    <label style="color: #e2e8f0; font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px;">Event Title <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="title_pageant" class="bv-input pag-input" style="padding: 12px 16px; font-size: 14px;" placeholder="e.g. Mr. & Ms. Institutional Pageant 2026">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label style="color: #e2e8f0; font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px;">Venue / Host Location</label>
                        <input type="text" name="venue_pageant" class="bv-input pag-input" style="padding: 12px 16px; font-size: 14px;" placeholder="e.g. Grand Gymnasium">
                    </div>
                    <div>
                        <label style="color: #e2e8f0; font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px;">Event Date & Time <span style="color: #ef4444;">*</span></label>
                        <input type="datetime-local" name="start_date_pageant" class="bv-input pag-input" style="padding: 12px 16px; font-size: 14px;">
                    </div>
                </div>
                <div>
                    <label style="color: #e2e8f0; font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px;">Event Overview</label>
                    <textarea name="description_pageant" class="bv-input pag-input" rows="3" style="padding: 12px 16px; font-size: 14px;" placeholder="Brief details about the pageant event..."></textarea>
                </div>
            </div>

            <!-- DYNAMIC PAGEANT STRUCTURE BUILDER -->
            <div id="pageantStructure" style="display: none; gap: 20px; padding-top: 20px; border-top: 1px solid rgba(255, 255, 255, 0.12);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <div>
                        <label style="color: #94a3b8; font-size: 12px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.12em; display: block;">3. Tabulation Phases & Segments</label>
                        <p style="color: #94a3b8; font-size: 12px; margin: 4px 0 0 0;">Define competition phases and criteria breakdown. Sum of phase weights must equal 100%.</p>
                    </div>
                    <button type="button" onclick="addSegment()" class="bv-btn" style="background: rgba(255, 180, 0, 0.15) !important; color: #FFB400 !important; font-size: 12px; font-weight: 800; padding: 8px 16px; width: auto; border: 1px solid rgba(255, 180, 0, 0.3);">
                        <i class="fa-solid fa-plus mr-1.5"></i> ADD PHASE
                    </button>
                </div>

                <div id="structure-validation" style="display: none; padding: 12px 16px; border-radius: 8px; background: rgba(245, 158, 11, 0.12); border: 1px solid rgba(245, 158, 11, 0.3); color: #f59e0b; font-size: 13px; font-weight: 700; margin-bottom: 16px;"></div>

                <div id="segmentsContainer" style="display: flex; flex-direction: column; gap: 16px;">
                    <!-- Dynamic segments & criteria will be appended here -->
                </div>
            </div>

            <!-- ACTION BUTTONS -->
            <div id="actionButtonsElection" style="display: none; justify-content: flex-end; gap: 16px; padding-top: 20px; border-top: 1px solid rgba(255, 255, 255, 0.12);">
                <button type="button" onclick="document.getElementById('createElectionModal').style.display='none'" class="bv-btn bv-btn--ghost" style="width: auto; padding: 12px 24px; font-size: 13px;">
                    CANCEL
                </button>
                <button type="submit" id="submitBtn" class="bv-btn" style="background: #FFB400 !important; color: #0f172a !important; font-weight: 800; font-size: 13px; padding: 12px 28px; border-radius: 8px; border: none; width: auto; cursor: pointer;">
                    INITIALIZE ELECTION POOL
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleElectionType() {
    const checkedRadio = document.querySelector('input[name="type"]:checked');
    if (!checkedRadio) return;
    
    // Style update for radio selections
    document.querySelectorAll('#createElectionForm label').forEach(lbl => {
        const dot = lbl.querySelector('.radio-dot');
        if (dot) {
            dot.style.borderColor = 'rgba(255, 255, 255, 0.4)';
            dot.style.background = 'transparent';
        }
    });
    
    const parentLabel = checkedRadio.closest('label');
    const activeDot = parentLabel.querySelector('.radio-dot');
    if (activeDot) {
        activeDot.style.borderColor = '#FFB400';
        activeDot.style.background = '#FFB400';
    }

    const type = checkedRadio.value;
    const stdDiv = document.getElementById('standardElectionFields');
    const pagDiv = document.getElementById('pageantEventFields');
    const pagStructure = document.getElementById('pageantStructure');
    const stdInputs = document.querySelectorAll('.std-input');
    const pagInputs = document.querySelectorAll('.pag-input');
    const submitBtn = document.getElementById('submitBtn');
    
    document.getElementById('actionButtonsElection').style.display = 'flex';
    
    if (type === 'standard') {
        stdDiv.style.display = 'flex';
        pagDiv.style.display = 'none';
        pagStructure.style.display = 'none';
        
        stdInputs.forEach(i => {
            i.disabled = false;
            if (i.name.includes('title') || i.name.includes('date')) i.required = true;
        });
        pagInputs.forEach(i => {
            i.disabled = true;
            i.required = false;
        });
        
        submitBtn.innerHTML = 'INITIALIZE ELECTION POOL';
    } else {
        stdDiv.style.display = 'none';
        pagDiv.style.display = 'flex';
        pagStructure.style.display = 'flex';
        
        stdInputs.forEach(i => {
            i.disabled = true;
            i.required = false;
        });
        pagInputs.forEach(i => {
            i.disabled = false;
            if (i.name.includes('title') || i.name.includes('date')) i.required = true;
        });
        
        submitBtn.innerHTML = 'CREATE PAGEANT EVENT';
    }
}

let segmentCount = 0;

function addSegment() {
    segmentCount++;
    const container = document.getElementById('segmentsContainer');
    const div = document.createElement('div');
    div.id = `segment-${segmentCount}`;
    div.style.cssText = 'padding: 20px; border-radius: 12px; background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.1); display: flex; flex-direction: column; gap: 14px;';
    div.innerHTML = `
        <div style="display: flex; gap: 16px; align-items: flex-end;">
            <div style="flex: 1;">
                <label style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; display: block; margin-bottom: 6px;">Phase Name</label>
                <input type="text" name="segments[${segmentCount}][name]" class="bv-input" style="padding: 10px 14px; font-size: 13px;" placeholder="e.g. Pre-Pageant" required>
            </div>
            <div style="width: 120px;">
                <label style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; display: block; margin-bottom: 6px;">Weight %</label>
                <input type="number" name="segments[${segmentCount}][weight]" class="bv-input segment-weight" style="padding: 10px 14px; font-size: 13px;" placeholder="0" min="1" max="100" required oninput="validateStructure()">
            </div>
            <button type="button" onclick="this.closest('#segment-${segmentCount}').remove(); validateStructure()" style="background: transparent; border: none; color: #ef4444; padding: 10px; cursor: pointer; font-size: 16px;">
                <i class="fa-solid fa-trash-can"></i>
            </button>
        </div>
        <div style="margin-left: 20px; padding-left: 16px; border-left: 2px solid rgba(255, 255, 255, 0.12); display: flex; flex-direction: column; gap: 10px;" id="criteriaContainer-${segmentCount}">
            <!-- Segments for this phase -->
        </div>
        <div style="margin-left: 20px;">
            <button type="button" onclick="addCriteria(${segmentCount})" style="background: transparent; border: none; color: #FFB400; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 0;">
                <i class="fa-solid fa-circle-plus"></i> ADD SEGMENT
            </button>
        </div>
    `;
    container.appendChild(div);
    addCriteria(segmentCount);
    validateStructure();
}

function removeSegment(id) {
    document.getElementById(`segment-${id}`).remove();
    validateStructure();
}

let criteriaCount = 0;
function addCriteria(segId) {
    criteriaCount++;
    const container = document.getElementById(`criteriaContainer-${segId}`);
    const div = document.createElement('div');
    div.id = `criteria-${criteriaCount}`;
    div.style.cssText = 'display: flex; gap: 12px; align-items: center;';
    div.innerHTML = `
        <input type="text" name="segments[${segId}][criteria][${criteriaCount}][name]" class="bv-input" style="padding: 8px 12px; font-size: 12px; flex: 2;" placeholder="Segment Name..." required>
        <input type="number" name="segments[${segId}][criteria][${criteriaCount}][weight]" class="bv-input crit-weight-${segId}" style="padding: 8px 12px; font-size: 12px; flex: 1;" placeholder="Wt%" min="1" max="100" required oninput="validateStructure()">
        <button type="button" onclick="this.parentElement.remove(); validateStructure()" style="background: transparent; border: none; color: #ef4444; padding: 6px; cursor: pointer; font-size: 14px;">
            <i class="fa-solid fa-xmark"></i>
        </button>
    `;
    container.appendChild(div);
}

function validateStructure() {
    const weights = document.querySelectorAll('.segment-weight');
    let total = 0;
    weights.forEach(w => total += (parseFloat(w.value) || 0));
    
    const validation = document.getElementById('structure-validation');
    let errorMsg = '';
    
    if (total !== 100 && total > 0) {
        errorMsg = `<i class="fa-solid fa-triangle-exclamation mr-2"></i> Total segment weight is ${total}%. Must be 100%. `;
    }
    
    const segmentDivs = document.querySelectorAll('#segmentsContainer > div');
    segmentDivs.forEach(div => {
        const segId = div.id.split('-')[1];
        const segName = div.querySelector('input[placeholder="e.g. Pre-Pageant"]').value || `Phase ${segId}`;
        const critWeights = div.querySelectorAll(`.crit-weight-${segId}`);
        let cTotal = 0;
        critWeights.forEach(cw => cTotal += (parseFloat(cw.value) || 0));
        
        if (cTotal !== 100 && cTotal > 0) {
            errorMsg += `<br><i class="fa-solid fa-circle-exclamation mr-2"></i> ${segName} segments total is ${cTotal}%. Must be 100%.`;
        }
    });

    if (errorMsg) {
        validation.style.display = 'block';
        validation.innerHTML = errorMsg;
    } else {
        validation.style.display = 'none';
    }
}

document.getElementById('createElectionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const submitBtn = document.getElementById('submitBtn');
    const errorContainer = document.getElementById('form-errors');
    
    const formData = new FormData(form);
    const type = formData.get('type');
    
    let payload = { type: type };
    
    if (type === 'standard') {
        payload.title_standard = formData.get('title_standard');
        payload.description_standard = formData.get('description_standard');
        payload.college_scope_standard = formData.get('college_scope_standard');
        payload.start_date_standard = formData.get('start_date_standard');
        payload.end_date_standard = formData.get('end_date_standard');
    } else {
        payload.title_pageant = formData.get('title_pageant');
        payload.venue_pageant = formData.get('venue_pageant');
        payload.start_date_pageant = formData.get('start_date_pageant');
        payload.description_pageant = formData.get('description_pageant');
        
        payload.segments = [];
        const segmentDivs = document.querySelectorAll('#segmentsContainer > div');
        segmentDivs.forEach(div => {
            const segId = div.id.split('-')[1];
            const segName = div.querySelector(`input[name="segments[${segId}][name]"]`).value;
            const segWeight = div.querySelector(`input[name="segments[${segId}][weight]"]`).value;
            
            let segment = { name: segName, weight: segWeight, criteria: [] };
            
            const critInputs = div.querySelectorAll(`#criteriaContainer-${segId} > div`);
            critInputs.forEach(cDiv => {
                const cName = cDiv.querySelector('input[placeholder="Segment Name..."]').value;
                const cWeight = cDiv.querySelector('input[placeholder="Wt%"]').value;
                segment.criteria.push({ name: cName, weight: cWeight });
            });
            payload.segments.push(segment);
        });
    }

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Initializing...';
    errorContainer.style.display = 'none';

    fetch("{{ route('comelec.elections.store') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(payload)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert(data.message);
            if (data.redirect) {
                window.location.href = data.redirect;
            } else {
                location.reload();
            }
        } else {
            errorContainer.innerHTML = data.message || 'Validation failed.';
            errorContainer.style.display = 'block';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        errorContainer.innerHTML = 'Communication error with institutional node.';
        errorContainer.style.display = 'block';
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerText = 'INITIALIZE';
    });
});

function handleDelete(url) {
    if (!confirm('Are you sure you want to PERMANENTLY DELETE this election and all associated criteria/segments? This action cannot be undone.')) return;

    fetch(url, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message || 'An error occurred.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to delete election.');
    });
}

function handleAction(url, confirmMsg) {
    if (!confirm(confirmMsg)) return;

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message || 'An error occurred.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to perform operation.');
    });
}
</script>
@endsection