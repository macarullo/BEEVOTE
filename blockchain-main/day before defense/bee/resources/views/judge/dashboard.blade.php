@extends('layouts.dashboard', ['title' => 'Judging Portal - BeeVote'])

@section('content')
<!-- Custom Styles -->
<style>
    /* Standard Card Header (Katulad ng ibang module container) */
    .eval-header-card {
        background-color: #101c30 !important;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
    }

    /* Soft Warm Gold Hover Effect sa Cards */
    .candidate-card-hover {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }
    .candidate-card-hover:hover {
        border-color: rgba(255, 180, 0, 0.45) !important; 
        box-shadow: 0 0 16px rgba(255, 180, 0, 0.15), 0 8px 20px rgba(0, 0, 0, 0.5) !important;
        transform: translateY(-3px) !important;
    }

    /* Solid Gold Action Button matching the requested design */
    .btn-gold-action {
        background: #FFB400 !important;
        color: #101c30 !important;
        font-weight: 800 !important;
        transition: all 0.25s ease !important;
        box-shadow: 0 4px 12px rgba(255, 180, 0, 0.2) !important;
    }
    .btn-gold-action:hover {
        background: #e6a200 !important;
        box-shadow: 0 6px 18px rgba(255, 180, 0, 0.3) !important;
    }
</style>

<div class="bv-page" style="padding: 24px 32px !important; min-height: 100vh;">

    {{-- CONDITIONAL DISPLAY: Harang sa session expired notice --}}
    @if(session('status') && session('status') !== 'Your session has expired. Please try again.')
        <div style="margin-bottom: 20px; padding: 12px 16px; background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); border-radius: 10px; color: #22c55e; font-size: 12px; font-weight: 700;">
            {{ session('status') }}
        </div>
    @endif

    <!-- INNER HEADER CONTAINER ONLY -->
    <div class="eval-header-card" style="padding: 24px 28px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-size: 24px; font-weight: 900; color: #ffffff; letter-spacing: -0.5px; margin: 0; line-height: 1.1;">
                Judging Portal
            </h1>
            <p style="font-size: 13px; font-weight: 600; color: rgba(255, 255, 255, 0.45); margin-top: 6px; margin-bottom: 0;">
                Select an active pageant session to begin evaluation.
            </p>
        </div>
    </div>

    <!-- MAIN CARDS GRID CONTAINER -->
    <div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($elections as $election)
                <div class="bv-card candidate-card-hover overflow-hidden" 
                     style="background: #101c30; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; padding: 24px;">
                    
                    <div class="bv-card__body">
                        <!-- Top Icon & Status -->
                        <div class="flex justify-between items-start mb-4">
                            <div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(255, 180, 0, 0.1); color: #FFB400; border: 1px solid rgba(255, 180, 0, 0.2); display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <span style="background: rgba(34, 197, 94, 0.15); border: 1px solid rgba(34, 197, 94, 0.3); color: #22c55e; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 20px; letter-spacing: 0.5px;">
                                LIVE
                            </span>
                        </div>

                        <!-- Election Title & Description -->
                        <h3 style="font-size: 16px; font-weight: 800; color: #ffffff; margin-bottom: 6px; line-height: 1.3;">
                            {{ $election->title }}
                        </h3>
                        <p style="font-size: 12px; font-weight: 500; color: rgba(255,255,255,0.45); margin-bottom: 20px; line-height: 1.4;" class="line-clamp-2">
                            {{ $election->description ?: 'No description provided.' }}
                        </p>

                        <!-- Meta Info Box -->
                        <div class="flex flex-col gap-2.5 mb-6" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); border-radius: 10px; padding: 12px 14px;">
                            <div class="flex justify-between items-center" style="font-size: 11px;">
                                <span style="font-weight: 800; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 0.5px;">CANDIDATES</span>
                                <span style="font-weight: 900; color: #ffffff;">{{ $election->candidates()->count() }}</span>
                            </div>
                            <div class="flex justify-between items-center" style="font-size: 11px;">
                                <span style="font-weight: 800; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 0.5px;">CRITERIA</span>
                                <span style="font-weight: 900; color: #ffffff;">{{ $election->criteria()->count() }}</span>
                            </div>
                        </div>

                        <!-- Open Button -->
                        <a href="{{ route('judge.score-sheet', $election) }}" 
                           class="btn-gold-action w-full flex items-center justify-center gap-2"
                           style="height: 44px; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; border-radius: 10px;">
                            <i class="fa-solid fa-pen-to-square"></i> Open Judging Sheet
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full" style="background: #101c30; border: 1px dashed rgba(255,255,255,0.1); border-radius: 16px; padding: 60px 20px; text-align: center;">
                    <div class="flex flex-col items-center justify-center opacity-40">
                        <i class="fa-solid fa-folder-open text-4xl mb-3 text-white"></i>
                        <p style="font-size: 12px; font-weight: 700; color: #ffffff; margin: 0;">No active pageant competitions available for judging.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection