@extends('layouts.dashboard', ['title' => 'Manage Criteria - ' . $election->title])

@section('content')
<div class="bv-page">
    <div class="bv-page-header">
        <div class="flex items-center gap-4">
            <a href="{{ route('comelec.elections.index') }}" class="bv-btn bv-btn--ghost" style="width: 40px; height: 40px; padding: 0;">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="bv-page-heading">Judging Setup</h1>
                <p class="bv-page-subheading">{{ $election->title }} — Multi-Tier Tabulation Config</p>
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-8">
        <!-- SEGMENT MANAGEMENT SECTION -->
        <div class="bv-card">
            <div class="bv-card__body">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="bv-card__title">Pageant Segments</h3>
                        <p class="text-xs text-slate-400 mt-1">Define major event phases (e.g. Pre-Pageant, Talent, Finals). Total must be 100%.</p>
                    </div>
                    <div class="bv-badge {{ $totalSegmentWeight == 100 ? 'bv-badge--green' : 'bv-badge--amber' }}">
                        Total Overall Weight: {{ $totalSegmentWeight }}% / 100%
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Add Segment Form -->
                    <div class="lg:col-span-1 p-6 rounded-xl bg-white/5 border border-white/10">
                        <h4 class="text-white font-bold mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-layer-group text-gold"></i> Add New Segment
                        </h4>
                        <form id="addSegmentForm" class="flex flex-col gap-4">
                            @csrf
                            <div>
                                <label class="bv-label">Segment Name</label>
                                <input type="text" name="name" class="bv-input" placeholder="e.g. Pre-Pageant" required>
                            </div>
                            <div>
                                <label class="bv-label">Overall Weight (%)</label>
                                <input type="number" name="weight" class="bv-input" min="1" max="{{ 100 - $totalSegmentWeight }}" step="0.01" placeholder="e.g. 25" required>
                            </div>
                            <button type="submit" id="addSegBtn" class="bv-btn bv-btn--primary w-full" {{ $totalSegmentWeight >= 100 ? 'disabled' : '' }}>
                                <i class="fa-solid fa-plus mr-2"></i> Create Segment
                            </button>
                        </form>
                    </div>

                    <!-- Segments List -->
                    <div class="lg:col-span-2">
                        <div class="bv-table-container">
                            <table class="bv-table">
                                <thead>
                                    <tr>
                                        <th>Segment Name</th>
                                        <th>Weight</th>
                                        <th class="text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($segments as $segment)
                                    <tr>
                                        <td><span class="font-bold text-white">{{ $segment->name }}</span></td>
                                        <td>
                                            <div class="flex items-center gap-3">
                                                <div class="flex-1 h-1.5 bg-white/5 rounded-full overflow-hidden max-w-[150px]">
                                                    <div class="h-full bg-gold" style="width: {{ $segment->weight }}%"></div>
                                                </div>
                                                <span class="font-bold text-gold">{{ $segment->weight }}%</span>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <button onclick="removeSegment({{ $segment->id }})" class="bv-btn bv-btn--ghost" style="width: 32px; height: 32px; padding: 0;">
                                                <i class="fa-solid fa-trash-can text-red-400 text-xs"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-12 text-slate-500 italic">No segments defined yet.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CRITERIA MANAGEMENT SECTION -->
        @if($segments->count() > 0)
        <div class="flex flex-col gap-6">
            <h2 class="text-2xl font-black text-white px-2">Segment Criteria Details</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($segments as $segment)
                @php
                    $totalCritWeight = $segment->criteria->sum('weight');
                @endphp
                <div class="bv-card">
                    <div class="bv-card__body">
                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <h3 class="text-white font-black text-lg uppercase tracking-tight">{{ $segment->name }}</h3>
                                <p class="text-[10px] text-slate-500 uppercase font-bold tracking-widest mt-1">Contribution: {{ $segment->weight }}% to Final Score</p>
                            </div>
                            <div class="bv-badge {{ $totalCritWeight == 100 ? 'bv-badge--green' : 'bv-badge--amber' }}" style="font-size: 10px;">
                                Sub-total: {{ $totalCritWeight }}% / 100%
                            </div>
                        </div>

                        <div class="flex flex-col gap-4">
                            <!-- Existing Criteria in Segment -->
                            @foreach($segment->criteria as $crit)
                            <div class="flex items-center justify-between p-3 rounded-lg bg-white/5 border border-white/5">
                                <div>
                                    <div class="text-sm font-bold text-white">{{ $crit->name }}</div>
                                    <div class="text-[10px] text-gold font-bold uppercase">{{ $crit->weight }}% Weight</div>
                                </div>
                                <button onclick="removeCriteria({{ $crit->id }})" class="p-2 hover:bg-red-500/10 rounded-lg group transition-all">
                                    <i class="fa-solid fa-xmark text-slate-500 group-hover:text-red-500 transition-all"></i>
                                </button>
                            </div>
                            @endforeach

                            @if($totalCritWeight < 100)
                            <hr class="border-white/5 my-2">
                            <form class="addCriteriaForm flex gap-2" data-segment-id="{{ $segment->id }}">
                                <input type="text" name="name" class="bv-input !py-2 !text-xs flex-[2]" placeholder="New Criterion..." required>
                                <input type="number" name="weight" class="bv-input !py-2 !text-xs flex-1" min="1" max="{{ 100 - $totalCritWeight }}" step="0.01" placeholder="Wt%" required>
                                <button type="submit" class="bv-btn bv-btn--primary !p-0" style="width: 40px; height: 38px;">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                </button>
                            </form>
                            @else
                            <div class="p-3 rounded-lg bg-green-500/5 border border-green-500/10 text-center">
                                <span class="text-[10px] font-black text-green-500 uppercase tracking-widest"><i class="fa-solid fa-check-double mr-1"></i> Segment Balanced</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<script>
// SEGMENT LOGIC
document.getElementById('addSegmentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('addSegBtn');
    btn.disabled = true;
    
    fetch("{{ route('comelec.elections.segments.store', $election) }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(Object.fromEntries(new FormData(this)))
    })
    .then(r => r.json())
    .then(d => {
        if (d.status === 'success') {
            location.reload();
        } else {
            alert(d.message || 'Error adding segment');
            btn.disabled = false;
        }
    });
});

function removeSegment(id) {
    if (!confirm('Remove this segment and ALL its criteria? This cannot be undone.')) return;
    
    fetch(`/comelec/segments/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(d => {
        if (d.status === 'success') {
            location.reload();
        }
    });
}

// CRITERIA LOGIC
document.querySelectorAll('.addCriteriaForm').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = this.querySelector('button');
        btn.disabled = true;
        
        const data = Object.fromEntries(new FormData(this));
        data.segment_id = this.dataset.segmentId;
        
        fetch("{{ route('comelec.elections.criteria.store', $election) }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(r => r.json())
        .then(d => {
            if (d.status === 'success') {
                location.reload();
            } else {
                alert(d.message || 'Error adding criterion');
                btn.disabled = false;
            }
        });
    });
});

function removeCriteria(id) {
    if (!confirm('Remove this criterion?')) return;
    
    fetch(`/comelec/criteria/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(d => {
        if (d.status === 'success') {
            location.reload();
        }
    });
}
</script>
@endsection