@extends('layouts.dashboard', ['title' => 'Electoral Management'])

@section('content')
<style>
    .eval-header-card {
        background-color: #101c30 !important;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
    }
</style>

<div class="bv-page" style="padding: 24px 32px !important; min-height: 100vh;">

    <!-- TOP HEADER CONTAINER -->
    <div class="eval-header-card" style="padding: 32px; margin-bottom: 32px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 900; color: #ffffff; letter-spacing: -0.5px; margin: 0; line-height: 1.2;">
                Electoral Operations
            </h1>
            <p style="font-size: 13px; font-weight: 600; color: rgba(255, 255, 255, 0.45); margin-top: 4px; margin-bottom: 0;">
                Lifecycle management for institutional elections and candidate certification.
            </p>
        </div>
    </div>

    <!-- Operations Grid -->
    <div class="bv-grid-2">

        <!-- Election Control Card -->
        <div class="bv-card bv-card--accent">
            <div class="bv-card__body">
                <div class="bv-card__header">
                    <div class="bv-card__icon">
                        <i class="fa-solid fa-check-to-slot"></i>
                    </div>
                    <div>
                        <p class="bv-card__meta">Protocol Level 01</p>
                        <h3 class="bv-card__title">Election Control</h3>
                    </div>
                </div>

                <div>
                    <div class="bv-card__stat">{{ $managedElectionsCount ?? 0 }} Registered Pools</div>
                    <p class="bv-card__desc">Manage the cryptographic registry of all institutional elections. Ensure all voting pools are correctly anchored and active.</p>
                </div>

                <div class="bv-card__actions">
                    <a href="{{ route('comelec.elections.index') }}" class="bv-btn bv-btn--primary">
                        MANAGE REGISTRY
                    </a>
                    <a href="{{ route('comelec.elections.index') }}" class="bv-btn bv-btn--secondary">
                        <i class="fa-solid fa-plus mr-2"></i> CREATE NEW ELECTION
                    </a>
                </div>
            </div>
        </div>

        <!-- Candidate Pulse Card -->
        <div class="bv-card bv-card--accent">
            <div class="bv-card__body">
                <div class="bv-card__header">
                    <div class="bv-card__icon">
                        <i class="fa-solid fa-address-book"></i>
                    </div>
                    <div>
                        <p class="bv-card__meta">Validator Sync</p>
                        <h3 class="bv-card__title">Candidate Pulse</h3>
                    </div>
                </div>

                <div>
                    <div class="bv-card__stat">{{ $totalCandidatesCount ?? 0 }} Validated Entities</div>
                    <p class="bv-card__desc">Monitor candidate certification status and verify identity hashes. All entities must be validated before appearing on the ballot.</p>
                </div>

                <div class="bv-card__actions">
                    <a href="{{ route('comelec.candidates.all') }}" class="bv-btn bv-btn--primary">
                        MANAGE CANDIDATES
                    </a>
                    <a href="{{ route('comelec.candidates.all') }}" class="bv-btn bv-btn--secondary">
                        <i class="fa-solid fa-chart-line mr-2"></i> VIEW REAL-TIME PULSE
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Registry Log Area -->
    <div class="bv-section" style="margin-top: 32px;">
        @include('partials.transparency-feed', ['title' => 'Electoral Registry Log', 'logs' => $logs ?? []])
    </div>

</div>
@endsection