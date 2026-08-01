@php
    $isLeading = $c->vote_count === $maxVotes && $maxVotes > 0;
    $initials = collect(explode(' ', $c->name))->map(fn($n) => $n[0])->take(2)->join('');
    $percentage = $c->percentage ?? 0;
@endphp

<div class="bv-card {{ $isLeading ? 'bv-card--leader' : '' }}">
    <div class="bv-card__body" style="padding: 1.5rem;">
        <div class="flex items-center justify-between mb-4">
            <div class="bv-avatar" style="width: 36px; height: 36px; font-size: 12px;">
                {{ $initials }}
            </div>
            @if($isLeading)
                <span class="bv-badge bv-badge--green" style="box-shadow: 0 2px 10px rgba(34, 197, 94, 0.3);">LEADING</span>
            @endif
        </div>

        <div class="bv-card__title truncate" style="font-size: 16px;">{{ $c->name }}</div>
        <p class="bv-card__meta mt-1">{{ $c->partylist ?? 'Independent' }}</p>
        
        <div class="flex items-end justify-between mt-6 mb-2">
            <div>
                <div class="bv-card__stat" style="font-size: 28px; color: #FFB400; margin: 0;">{{ $isPageant ?? false ? number_format($c->vote_count, 2) : number_format($c->vote_count) }}</div>
                <div class="bv-card__meta" style="font-size: 10px; margin-top: -4px;">{{ $isPageant ?? false ? 'WEIGHTED POINTS' : 'TOTAL VOTES' }}</div>
            </div>
            <div class="bv-card__meta font-bold">{{ $percentage }}%</div>
        </div>
        
        <!-- Glowing Progress Bar -->
        <div style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 99px; overflow: hidden; width: 100%;">
            <div style="height: 100%; width: {{ $percentage }}%; background: #FFB400; border-radius: 99px; transition: width 1s ease-in-out; box-shadow: 0 0 8px rgba(255, 180, 0, 0.4);"></div>
        </div>
    </div>
</div>