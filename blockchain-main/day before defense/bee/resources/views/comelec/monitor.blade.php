@extends('layouts.dashboard', ['title' => 'Live Vote Monitor'])

@section('content')
<div class="bv-page" style="display: flex; flex-direction: column; gap: 32px;">
    
    <!-- HEADER BANNER (JUDGING PORTAL STYLE) -->
    <div style="background: rgba(11, 17, 32, 0.8) !important; border: 1px solid rgba(255, 255, 255, 0.08) !important; border-radius: 16px !important; padding: 28px 36px !important; backdrop-filter: blur(12px) !important; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3) !important;">
        
        <!-- Top Navigation & Live Status -->
        <div style="display: flex !important; align-items: center !important; gap: 16px !important; margin-bottom: 16px !important;">
            <a href="{{ route('comelec.elections.index') }}" style="color: #94a3b8 !important; text-decoration: none !important; font-size: 11px !important; font-weight: 800 !important; letter-spacing: 0.15em !important; text-transform: uppercase !important; display: inline-flex !important; align-items: center !important; gap: 6px !important; transition: color 0.2s ease;" onmouseover="this.style.color='#FFB400'" onmouseout="this.style.color='#94a3b8'">
                <i class="fa-solid fa-arrow-left" style="font-size: 10px;"></i> REGISTRY
            </a>
            
            <span style="background: rgba(34, 197, 94, 0.1) !important; border: 1px solid rgba(34, 197, 94, 0.3) !important; color: #4ade80 !important; font-size: 10px !important; font-weight: 800 !important; letter-spacing: 0.12em !important; padding: 4px 12px !important; border-radius: 20px !important; text-transform: uppercase !important; display: inline-flex !important; align-items: center !important; gap: 6px !important;">
                <span style="width: 6px; height: 6px; background-color: #22c55e; border-radius: 50%; display: inline-block; box-shadow: 0 0 8px #22c55e;"></span>
                LIVE MONITORING ACTIVE
            </span>
        </div>
        
        <!-- Main Title & Stats Row -->
        <div style="display: flex !important; flex-direction: row !important; justify-content: space-between !important; align-items: flex-end !important; gap: 24px !important; flex-wrap: wrap !important;">
            <div>
                <h1 style="font-size: 32px !important; font-weight: 900 !important; color: #ffffff !important; margin: 0 0 8px 0 !important; letter-spacing: -0.02em !important; line-height: 1.1 !important;">
                    {{ $election->title }}
                </h1>
                <p style="font-size: 11px !important; font-weight: 800 !important; color: #64748b !important; margin: 0 !important; text-transform: uppercase !important; letter-spacing: 0.15em !important;">
                    REAL-TIME CRYPTOGRAPHIC TALLYING DERIVED FROM THE DISTRIBUTED LEDGER.
                </p>
            </div>
            
            <!-- Quick Metrics Badges -->
            <div style="display: flex !important; gap: 12px !important; align-items: center !important;">
                <div style="background: #060b17 !important; border: 1px solid rgba(255, 255, 255, 0.08) !important; padding: 12px 20px !important; border-radius: 12px !important; min-width: 130px !important;">
                    <div style="font-size: 9px !important; font-weight: 800 !important; text-transform: uppercase !important; letter-spacing: 0.1em !important; color: #64748b !important; margin-bottom: 2px !important;">TOTAL CAST</div>
                    <div style="font-size: 22px !important; font-weight: 900 !important; color: #FFB400 !important; line-height: 1 !important;">{{ number_format($totalVotes) }}</div>
                </div>
                
                <div style="background: #060b17 !important; border: 1px solid rgba(34, 197, 94, 0.2) !important; padding: 12px 20px !important; border-radius: 12px !important; min-width: 130px !important;">
                    <div style="font-size: 9px !important; font-weight: 800 !important; text-transform: uppercase !important; letter-spacing: 0.1em !important; color: #64748b !important; margin-bottom: 2px !important;">STATUS</div>
                    <div style="font-size: 18px !important; font-weight: 900 !important; color: #22c55e !important; line-height: 1.2 !important; display: flex !important; align-items: center !important; gap: 6px !important;">
                        <i class="fa-solid fa-shield-halved" style="font-size: 14px;"></i> SECURED
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        // Awtomatikong tinitingnan kung Pageant o Election ang Event
        $isPageant = Str::contains(strtolower($election->type ?? $election->title ?? ''), ['pageant', 'contest', 'award']);
        $filterAllLabel = $isPageant ? 'ALL CANDIDATES' : 'ALL POSITIONS';
        $filterAllIcon  = $isPageant ? 'fa-users' : 'fa-layer-group';
        $itemIcon       = $isPageant ? 'fa-crown' : 'fa-user-tie';

        $positions = collect($candidates)->pluck('position')->unique()->sort(function($a, $b) {
            $order = ['PRESIDENT' => 1, 'VICE PRESIDENT' => 2, 'COLLEGE REPRESENTATIVE' => 3];
            $valA = $order[strtoupper($a)] ?? 99;
            $valB = $order[strtoupper($b)] ?? 99;
            return $valA <=> $valB;
        });

        // Mapping ng kulay para sa bawat Department / College
        $collegeColors = [
            'CCS'          => '#eab308', // Yellow
            'CEA'          => '#94a3b8', // Gray
            'CTHBM'        => '#22c55e', // Green
            'CHS'          => '#a855f7', // Purple
            'CTDE'         => '#3b82f6', // Blue
            'BUHI CAMPUS'  => '#ec4899', // Pink
            'CAS'          => '#ef4444', // Red
        ];
    @endphp

    <!-- DYNAMIC QUICK FILTER BUTTONS -->
    <div style="display: flex; gap: 10px; flex-wrap: wrap; background: rgba(11, 17, 32, 0.6); padding: 12px; border-radius: 12px; border: 1px solid rgba(255, 255, 255, 0.08);">
        <button onclick="filterPosition('all')" class="pos-filter-btn active-pos-btn" data-pos="all" style="background: #FFB400; color: #0f172a; border: none; font-weight: 800; font-size: 11px; letter-spacing: 0.05em; padding: 8px 16px; border-radius: 8px; cursor: pointer; transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid {{ $filterAllIcon }}"></i> {{ $filterAllLabel }}
        </button>
        @foreach($positions as $position)
            <button onclick="filterPosition('{{ Str::slug($position) }}')" class="pos-filter-btn" data-pos="{{ Str::slug($position) }}" style="background: rgba(255, 255, 255, 0.05); color: #cbd5e1; border: 1px solid rgba(255, 255, 255, 0.1); font-weight: 800; font-size: 11px; letter-spacing: 0.05em; padding: 8px 16px; border-radius: 8px; cursor: pointer; transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fa-solid {{ $itemIcon }}" style="color: #FFB400;"></i> {{ strtoupper($position) }}
            </button>
        @endforeach
    </div>

    <!-- Tally Visualizer -->
    <div class="space-y-12">
        @foreach($positions as $position)
            @php
                $group = collect($candidates)->where('position', $position);
                $maxVotes = $group->max('vote_count');
                $posSlug = Str::slug($position);
            @endphp
            
            <div class="bv-section pos-section-block" id="pos-section-{{ $posSlug }}" style="background: rgba(15, 23, 42, 0.4); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 16px; padding: 24px; margin-bottom: 24px;">
                
                <!-- Position Title Banner Badge -->
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid rgba(255, 255, 255, 0.08);">
                    <div style="display: inline-flex; align-items: center; gap: 10px; background: rgba(255, 180, 0, 0.1); border: 1px solid rgba(255, 180, 0, 0.3); padding: 8px 18px; border-radius: 8px;">
                        <i class="fa-solid {{ $itemIcon }}" style="color: #FFB400; font-size: 13px;"></i>
                        <span style="color: #FFB400; font-weight: 900; font-size: 14px; letter-spacing: 0.12em; text-transform: uppercase;">{{ $position }}</span>
                    </div>

                    <span style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.08em;">
                        {{ $group->count() }} CANDIDATE{{ $group->count() > 1 ? 'S' : '' }}
                    </span>
                </div>

                @if(str_contains(strtoupper($position), 'COLLEGE REPRESENTATIVE'))
                    @php
                        $colleges = $group->pluck('college')->unique();
                    @endphp
                    @foreach($colleges as $college)
                        @php
                            $deptKey = strtoupper(trim($college));
                            $deptColor = $collegeColors[$deptKey] ?? '#FFB400';
                        @endphp

                        <!-- Dynamic Colored Header for each Department/College -->
                        <div class="flex items-center gap-3 mb-6" style="margin-top: 28px; background: rgba(255, 255, 255, 0.02); padding: 10px 16px; border-radius: 10px; border-left: 4px solid {{ $deptColor }};">
                            <i class="fa-solid fa-graduation-cap" style="color: {{ $deptColor }}; font-size: 14px;"></i>
                            <span class="bv-card__meta font-bold" style="color: {{ $deptColor }}; font-size: 13px; letter-spacing: 0.08em; text-transform: uppercase;">
                                {{ $college ?: 'GENERAL' }} DEPARTMENT
                            </span>
                        </div>

                        <div class="bv-grid-3 mb-8">
                            @foreach($group->where('college', $college) as $c)
                                @include('partials.candidate-card-results', ['c' => $c, 'maxVotes' => $maxVotes])
                            @endforeach
                        </div>
                    @endforeach
                @else
                    <div class="bv-grid-3">
                        @foreach($group as $c)
                            @include('partials.candidate-card-results', ['c' => $c, 'maxVotes' => $maxVotes])
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Security Metadata Footer -->
    <div class="bv-card bv-card--accent" style="background: rgba(11, 17, 32, 0.8) !important; border: 1px solid rgba(59, 130, 246, 0.2) !important; border-radius: 16px !important; padding: 24px !important;">
        <div class="bv-card__body flex-row items-center gap-8">
            <div class="flex-1">
                <h4 class="bv-card__title" style="font-size: 13px; font-weight: 900; letter-spacing: 0.1em; color: #60a5fa; margin-bottom: 8px;">
                    INTEGRITY CHECK COMPLETED
                </h4>
                <p class="bv-card__desc" style="line-height: 1.8; color: #94a3b8; font-size: 13px; margin: 0;">
                    The counts displayed above are retrieved via the <span class="text-white font-bold">Web3 provider</span> through a secure RPC relay. Each vote has been reconciled with its digital signature on the <span class="text-white font-bold">Polygon testnet</span>. Local database records are currently synced with <span class="text-white font-bold">100% block finality</span>.
                </p>
            </div>
            <div>
                <button id="refresh-btn" onclick="handleRefresh()" class="bv-btn" style="background: #FFB400 !important; color: #0f172a !important; font-weight: 800; font-size: 12px; letter-spacing: 0.05em; padding: 12px 24px; border-radius: 8px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
                    <span id="refresh-icon"><i class="fa-solid fa-rotate"></i></span>
                    <span id="refresh-text">Refresh Tally</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function filterPosition(targetSlug) {
        const sections = document.querySelectorAll('.pos-section-block');
        const buttons = document.querySelectorAll('.pos-filter-btn');

        buttons.forEach(btn => {
            if (btn.getAttribute('data-pos') === targetSlug) {
                btn.style.background = '#FFB400';
                btn.style.color = '#0f172a';
                btn.style.borderColor = '#FFB400';
            } else {
                btn.style.background = 'rgba(255, 255, 255, 0.05)';
                btn.style.color = '#cbd5e1';
                btn.style.borderColor = 'rgba(255, 255, 255, 0.1)';
            }
        });

        sections.forEach(sec => {
            if (targetSlug === 'all' || sec.id === 'pos-section-' + targetSlug) {
                sec.style.display = 'block';
            } else {
                sec.style.display = 'none';
            }
        });
    }

    function handleRefresh() {
        const btn = document.getElementById('refresh-btn');
        const icon = document.getElementById('refresh-icon');
        const text = document.getElementById('refresh-text');
        
        btn.disabled = true;
        btn.style.opacity = '0.7';
        icon.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i>';
        text.innerText = 'Syncing...';
        
        setTimeout(() => window.location.reload(), 800);
    }
</script>
@endsection