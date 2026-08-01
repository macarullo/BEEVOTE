@extends('layouts.dashboard', ['title' => 'Pageant Tabulation'])

@section('content')
<style>
    /* Base Container */
    .bv-page {
        background-color: #030712;
        min-height: 100vh;
        color: #fff;
        font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    /* Fixed Header Card */
    .bv-header-card {
        background: rgba(15, 23, 42, 0.75);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        padding: 16px 24px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Print Button */
    .btn-print {
        background-color: #FFB400;
        color: #050b18;
        font-weight: 800;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    /* Table Styles */
    .pivot-table-container {
        overflow-x: auto;
        border-radius: 16px;
        background: rgba(15, 23, 42, 0.65);
        border: 1px solid rgba(255, 255, 255, 0.08);
        margin-bottom: 40px;
    }

    .pivot-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13px;
    }

    .pivot-table th, .pivot-table td {
        padding: 12px 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        border-right: 1px solid rgba(255, 255, 255, 0.05);
        text-align: center;
        white-space: nowrap;
    }

    .pivot-table thead tr:first-child th {
        background: rgba(255, 180, 0, 0.08);
        color: #FFB400;
        font-weight: 800;
        text-transform: uppercase;
        font-size: 11px;
    }

    .pivot-table thead tr:nth-child(2) th {
        background: rgba(15, 23, 42, 0.85);
        color: #94a3b8;
        font-size: 10px;
        text-transform: uppercase;
    }

    .pivot-table .candidate-col {
        text-align: left;
        position: sticky;
        left: 0;
        background: #0b1329;
        z-index: 10;
        min-width: 200px;
    }

    .pivot-table .avg-col {
        background: rgba(255, 180, 0, 0.08);
        color: #FFB400;
        font-weight: 800;
        font-size: 14px;
    }

    /* =========================================================
       SHOWCASE CARDS
       ========================================================= */
    .showcase-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
    }

    .showcase-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #0f172a;
        border: 1px solid #1e293b;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #38bdf8;
    }

    .showcase-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
    }

    .sc-card {
        position: relative;
        border-radius: 20px;
        padding: 28px 20px 20px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        box-sizing: border-box;
        background: #060b17;
    }

    /* 1st Place - Gold */
    .sc-card-1 {
        border: 1.5px solid #ffb400;
        box-shadow: 0 0 25px rgba(255, 180, 0, 0.12);
    }
    .sc-badge-1 {
        background: linear-gradient(180deg, #ffd000 0%, #d97706 100%);
        color: #000;
    }

    /* 2nd Place - Cyan */
    .sc-card-2 {
        border: 1.5px solid #38bdf8;
        box-shadow: 0 0 25px rgba(56, 189, 248, 0.12);
    }
    .sc-badge-2 {
        background: linear-gradient(180deg, #bae6fd 0%, #0284c7 100%);
        color: #000;
    }

    /* 3rd Place - Bronze/Orange */
    .sc-card-3 {
        border: 1.5px solid #fb923c;
        box-shadow: 0 0 25px rgba(251, 146, 60, 0.12);
    }
    .sc-badge-3 {
        background: linear-gradient(180deg, #ffedd5 0%, #ea580c 100%);
        color: #000;
    }

    /* Ribbon Badge Top */
    .sc-badge {
        font-weight: 900;
        font-size: 11px;
        padding: 4px 24px;
        border-radius: 4px;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 24px;
    }

    /* Top Right Crown */
    .sc-crown {
        position: absolute;
        top: 16px;
        right: 18px;
    }

    /* =========================================================
       UNIFORM AVATAR & DASHED OUTER RING DESIGN FOR ALL
       ========================================================= */
    .sc-avatar-wrapper {
        position: relative;
        width: 130px;
        height: 130px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
    }

    /* Standardized Inner Solid Photo Circle */
    .sc-avatar-img {
        width: 92px;
        height: 92px;
        border-radius: 50%;
        object-fit: cover;
        position: relative;
        z-index: 2;
    }

    /* UNIFORM DASHED OUTER RING FOR ALL RANKS */
    .sc-outer-ring {
        position: absolute;
        width: 114px;
        height: 114px;
        border-radius: 50%;
        border-style: dashed;
        border-width: 2px;
        z-index: 1;
        box-sizing: border-box;
    }

    /* Rank Colors for Dashed Outer Ring */
    .sc-ring-1 { border-color: #ffb400; }
    .sc-ring-2 { border-color: #38bdf8; }
    .sc-ring-3 { border-color: #fb923c; }

    /* Laurel Leaves Wing Ornament (Rank 1 Exclusive Accent) */
    .sc-laurel-bg {
        position: absolute;
        width: 140px;
        height: 110px;
        z-index: 0;
        pointer-events: none;
        opacity: 0.85;
    }

    /* Candidate Details */
    .sc-name {
        font-size: 18px;
        font-weight: 900;
        color: #ffffff;
        text-transform: uppercase;
        margin: 0 0 4px 0;
        text-align: center;
    }

    .sc-sub {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
        margin: 0 0 24px 0;
        text-align: center;
    }

    /* Stats Box */
    .sc-stats-box {
        width: 100%;
        background: rgba(15, 23, 42, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        padding: 12px 8px;
        box-sizing: border-box;
    }

    .sc-stat-col { text-align: center; }
    .sc-stat-col:first-child { border-right: 1px solid rgba(255, 255, 255, 0.08); }
    .sc-stat-label { display: block; font-size: 9px; color: #94a3b8; font-weight: 700; text-transform: uppercase; margin-bottom: 4px; }
    .sc-stat-val { font-size: 16px; font-weight: 900; }

    .sc-disclaimer { margin-top: 32px; display: flex; justify-content: center; }
    .sc-disclaimer-inner {
        background: rgba(15, 23, 42, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 30px;
        padding: 8px 20px;
        font-size: 12px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* =========================================================
       PRINT CONFIGURATION (FORCE LANDSCAPE & COMPLETE COLUMNS)
       ========================================================= */
    @page {
        size: A4 landscape;
        margin: 10mm;
    }

    @media print {
        .no-print { display: none !important; }
        
        body, .bv-page { 
            background: #ffffff !important; 
            color: #000000 !important; 
            padding: 0 !important;
            margin: 0 !important;
            min-height: auto !important;
        }

        .bv-header-card {
            background: #ffffff !important;
            border: 1px solid #000000 !important;
            color: #000000 !important;
            margin-bottom: 12px !important;
            padding: 10px 16px !important;
        }

        .bv-header-card p {
            color: #475569 !important;
        }

        .pivot-table-container { 
            background: #ffffff !important; 
            border: 1px solid #000000 !important;
            overflow: visible !important;
            border-radius: 0 !important;
            margin-bottom: 0 !important;
        }

        .pivot-table { 
            width: 100% !important; 
            font-size: 10px !important; 
            table-layout: auto !important;
        }

        .pivot-table th, .pivot-table td { 
            color: #000000 !important; 
            border: 1px solid #000000 !important; 
            padding: 6px 8px !important;
            white-space: normal !important;
        }

        .pivot-table thead tr:first-child th {
            background: #f1f5f9 !important;
            color: #000000 !important;
        }

        .pivot-table thead tr:nth-child(2) th {
            background: #f8fafc !important;
            color: #334155 !important;
        }

        .pivot-table .candidate-col {
            position: static !important;
            background: #ffffff !important;
            min-width: 140px !important;
        }

        .pivot-table .candidate-col div div {
            color: #000000 !important;
        }

        .pivot-table .avg-col {
            background: #fef3c7 !important;
            color: #000000 !important;
            font-weight: 900 !important;
        }
    }
</style>

<div class="bv-page p-6">
    <!-- Header Card -->
    <div class="bv-header-card">
        <div>
            <h1 style="margin: 0; font-size: 20px; font-weight: 900;">Tabulation Matrix</h1>
            <p style="margin: 4px 0 0 0; font-size: 12px; color: #94a3b8;">
                {{ $election->title }} — Weighted Hierarchical Results
            </p>
        </div>
        
        <div class="no-print">
            <button onclick="window.print()" class="btn-print">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>
                <span>Print Matrix</span>
            </button>
        </div>
    </div>

    <!-- Pivot Matrix Table -->
    <div class="pivot-table-container">
        <table class="pivot-table">
            <thead>
                <tr>
                    <th rowspan="2" class="candidate-col">Candidate Details</th>
                    @foreach($segments as $segment)
                        <th colspan="{{ $segment->criteria->count() }}">
                            {{ $segment->name }} ({{ $segment->weight }}%)
                        </th>
                    @endforeach
                    <th rowspan="2" class="avg-col">Overall Score</th>
                </tr>
                <tr>
                    @foreach($segments as $segment)
                        @foreach($segment->criteria as $criterion)
                            <th>
                                <div>{{ $criterion->name }}</div>
                                <div style="font-size: 9px; color: #ffb400;" class="no-print">Weight: {{ $criterion->weight }}%</div>
                            </th>
                        @endforeach
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($results as $r)
                <tr>
                    <td class="candidate-col">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="font-weight: 900; color: #ffb400;">#{{ $r['rank'] }}</span>
                            <div>
                                <div style="font-weight: 700; color: #fff;">{{ $r['candidate']->name }}</div>
                                <div style="font-size: 10px; color: #94a3b8;">{{ $r['candidate']->course ?? $r['candidate']->position }}</div>
                            </div>
                        </div>
                    </td>
                    
                    @php $runningTotal = 0; @endphp
                    @foreach($segments as $segment)
                        @php $segmentRawTotal = 0; @endphp
                        @foreach($segment->criteria as $criterion)
                            @php
                                $critScores = \App\Models\PageantScore::where('candidate_id', $r['candidate']->id)
                                    ->where('criteria_id', $criterion->id)
                                    ->get();
                                $avg = $critScores->count() > 0 ? $critScores->avg('score') : 0;
                                $weightedContrib = ($avg * $criterion->weight) / 100;
                                $segmentRawTotal += $weightedContrib;
                            @endphp
                            <td style="color: {{ $avg == 0 ? '#64748b' : '#f1f5f9' }};">
                                {{ $avg > 0 ? number_format($avg, 2) : '—' }}
                            </td>
                        @endforeach
                        @php 
                            $segmentFinalContrib = ($segmentRawTotal * $segment->weight) / 100;
                            $runningTotal += $segmentFinalContrib;
                        @endphp
                    @endforeach

                    <td class="avg-col">
                        {{ number_format($runningTotal, 2) }}%
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Final Winners Showcase Section -->
    <div class="no-print">
        <div class="showcase-header">
            <div class="showcase-icon-box">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
            </div>
            <div>
                <h3 style="margin: 0; font-size: 22px; font-weight: 900; letter-spacing: -0.5px; text-transform: uppercase;">Final Tally Showcase</h3>
                <p style="margin: 4px 0 0 0; font-size: 12px; color: #94a3b8;">Top performing candidates based on weighted aggregate score</p>
            </div>
        </div>

        <div class="showcase-grid">
            @foreach(collect($results)->take(3) as $idx => $r)
            @php
                $rankNum = $idx + 1;
                $cardClass = "sc-card-" . $rankNum;
                $badgeClass = "sc-badge-" . $rankNum;
                $accentColor = $idx === 0 ? '#FFB400' : ($idx === 1 ? '#38BDF8' : '#FB923C');
                $rankTitle = $idx === 0 ? '1ST PLACE' : ($idx === 1 ? '2ND PLACE' : '3RD PLACE');
                $photo = $r['candidate']->photo_url ?: ($r['candidate']->photo_path ? asset('storage/' . $r['candidate']->photo_path) : 'https://ui-avatars.com/api/?name='.urlencode($r['candidate']->name).'&background=1e293b&color=ffb400');
            @endphp

            <div class="sc-card {{ $cardClass }}">
                <!-- Top Right Crown SVG -->
                <div class="sc-crown">
                    <svg width="28" height="24" viewBox="0 0 24 24" fill="{{ $accentColor }}"><path d="M2 4l3 12h14l3-12-6 7-4-8-4 8-6-7zm3 14h14v2H5v-2z"/></svg>
                </div>

                <!-- Top Place Badge -->
                <div class="sc-badge {{ $badgeClass }}">
                    {{ $rankTitle }}
                </div>

                <!-- Profile Photo Wrapper -->
                <div class="sc-avatar-wrapper">
                    @if($idx === 0)
                        <!-- Rank 1 Laurel Background Wings -->
                        <svg class="sc-laurel-bg" viewBox="0 0 120 100" fill="#FFB400">
                            <path d="M 28 82 C 12 62 12 38 28 18 C 22 28 20 42 26 58 C 20 50 16 36 22 24 C 14 36 14 54 22 68 C 18 74 24 80 28 82 Z" />
                            <path d="M 92 82 C 108 62 108 38 92 18 C 98 28 100 42 94 58 C 100 50 104 36 98 24 C 106 36 106 54 98 68 C 102 74 96 80 92 82 Z" />
                        </svg>
                        <!-- Rank 1 Gold Dashed Outer Ring -->
                        <div class="sc-outer-ring sc-ring-1"></div>
                    @elseif($idx === 1)
                        <!-- Rank 2 Cyan Dashed Outer Ring -->
                        <div class="sc-outer-ring sc-ring-2"></div>
                    @elseif($idx === 2)
                        <!-- Rank 3 Orange Dashed Outer Ring -->
                        <div class="sc-outer-ring sc-ring-3"></div>
                    @endif

                    <!-- Inner Solid Circle with Avatar Image -->
                    <img src="{{ $photo }}" alt="{{ $r['candidate']->name }}" class="sc-avatar-img" style="border: 2px solid {{ $accentColor }};">
                </div>

                <!-- Candidate Info -->
                <h4 class="sc-name">{{ $r['candidate']->name }}</h4>
                <p class="sc-sub" style="color: {{ $accentColor }}">{{ $r['candidate']->position ?? 'MISS CSPC' }}</p>

                <!-- Stats Footer -->
                <div class="sc-stats-box">
                    <div class="sc-stat-col">
                        <span class="sc-stat-label">Final Weighted Score</span>
                        <span class="sc-stat-val" style="color: {{ $accentColor }}">{{ number_format($r['average'], 2) }}%</span>
                    </div>
                    <div class="sc-stat-col">
                        <span class="sc-stat-label">Placement</span>
                        <span class="sc-stat-val" style="color: {{ $accentColor }}">Rank {{ $r['rank'] }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Bottom Disclaimer Pill -->
        <div class="sc-disclaimer">
            <div class="sc-disclaimer-inner">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <span>Results are based on the weighted aggregate score of all judging criteria.</span>
            </div>
        </div>
    </div>
</div>
@endsection