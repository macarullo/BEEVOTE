@extends('layouts.dashboard', ['title' => 'System Health Monitor'])

@section('content')
<!-- Custom Styles: Polished Dark Navy & Consistent Design System matching previous fixes -->
<style>
    .eval-header-card {
        background-color: #101c30 !important;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
    }
    
    /* Custom Pagination Styling matching the yellow background and blue text style */
    .bv-pagination nav,
    .bv-custom-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #101c30 !important;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 16px 24px;
    }
    
    .bv-custom-pagination a,
    .bv-custom-pagination button {
        background: #FFB400 !important;
        border: none !important;
        color: #0b1324 !important;
        border-radius: 12px !important;
        padding: 12px 20px !important;
        font-size: 12px !important;
        font-weight: 900 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        box-shadow: 0 4px 12px rgba(255, 180, 0, 0.2);
        transition: all 0.2s ease;
        text-decoration: none !important;
        display: inline-block;
    }
    
    .bv-custom-pagination a:hover {
        background: #e6a200 !important;
        color: #0b1324 !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(255, 180, 0, 0.3);
    }

    /* Disabled state for Previous/Next */
    .bv-custom-pagination button[disabled],
    .bv-custom-pagination .opacity-50 {
        background: rgba(255, 255, 255, 0.04) !important;
        color: rgba(255, 255, 255, 0.2) !important;
        box-shadow: none !important;
        cursor: not-allowed;
        border: 1px solid rgba(255, 255, 255, 0.06) !important;
        opacity: 1 !important;
    }

    /* Custom style for the yellow Refresh Feed button with dark blue text */
    .bv-btn-refresh {
        background: #FFB400 !important;
        border: none !important;
        color: #0b1324 !important;
        border-radius: 12px !important;
        font-size: 12px !important;
        font-weight: 900 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        box-shadow: 0 4px 12px rgba(255, 180, 0, 0.2);
        transition: all 0.2s ease;
    }

    .bv-btn-refresh:hover {
        background: #e6a200 !important;
        color: #0b1324 !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(255, 180, 0, 0.3);
    }
</style>

<div class="bv-page" style="padding: 24px 32px !important; min-height: 100vh;">
    
    <!-- TOP HEADER CONTAINER (Consistent Dark Navy Theme) -->
    <div class="eval-header-card" style="padding: 32px; margin-bottom: 32px;">
        <div class="flex items-center justify-between gap-6">
            <div>
                <h1 style="font-size: 28px; font-weight: 900; color: #ffffff; letter-spacing: -0.5px; margin: 0; line-height: 1.2;">
                    Real-time Error Logs
                </h1>
                <p style="font-size: 13px; font-weight: 600; color: rgba(255, 255, 255, 0.45); margin-top: 4px; margin-bottom: 0;">
                    Monitoring system exceptions and critical failures across all nodes.
                </p>
            </div>
            <button onclick="window.location.reload()" class="bv-btn bv-btn-refresh" style="width: auto; padding: 14px 28px;">
                <i class="fa-solid fa-rotate mr-2"></i> Refresh Feed
            </button>
        </div>
    </div>

    <!-- Error Stats Summary -->
    <div class="bv-grid-3" style="margin-bottom: 32px; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px;">
        <div class="bv-card" style="background: #101c30 !important; border: 1px solid rgba(255, 255, 255, 0.08); border-left: 4px solid #ef4444; border-radius: 16px;">
            <div class="bv-card__body" style="padding: 24px;">
                <div class="bv-card__meta mb-2" style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: rgba(255,255,255,0.6);">Critical Errors</div>
                <div class="bv-card__stat" style="color: #ef4444; font-size: 32px; font-weight: 900;">{{ $errors->where('severity', 'critical')->count() }}</div>
            </div>
        </div>
        <div class="bv-card" style="background: #101c30 !important; border: 1px solid rgba(255, 255, 255, 0.08); border-left: 4px solid #f97316; border-radius: 16px;">
            <div class="bv-card__body" style="padding: 24px;">
                <div class="bv-card__meta mb-2" style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: rgba(255,255,255,0.6);">Warning Alerts</div>
                <div class="bv-card__stat" style="color: #f97316; font-size: 32px; font-weight: 900;">{{ $errors->where('severity', 'warning')->count() }}</div>
            </div>
        </div>
        <div class="bv-card" style="background: #101c30 !important; border: 1px solid rgba(255, 255, 255, 0.08); border-left: 4px solid #6366f1; border-radius: 16px;">
            <div class="bv-card__body" style="padding: 24px;">
                <div class="bv-card__meta mb-2" style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: rgba(255,255,255,0.6);">Total Exceptions</div>
                <div class="bv-card__stat" style="color: #818cf8; font-size: 32px; font-weight: 900;">{{ $errors->total() }}</div>
            </div>
        </div>
    </div>

    <!-- Live Feed Container -->
    <div class="bv-card" style="background: #101c30 !important; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; overflow: hidden; margin-bottom: 32px;">
        <div class="bv-card__header" style="background: rgba(255,255,255,0.02); padding: 24px 32px; border-bottom: 1px solid rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: space-between;">
            <div>
                <div class="bv-card__meta" style="font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px; color: rgba(255,255,255,0.5);">Log Stream</div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.errors') }}" class="bv-badge {{ !request('severity') ? 'bv-badge--blue' : 'bv-badge--outline opacity-50' }}" style="font-size: 9px; cursor: pointer; text-decoration: none;">All</a>
                    <a href="{{ route('admin.errors', ['severity' => 'warning']) }}" class="bv-badge {{ request('severity') === 'warning' ? 'bv-badge--gold' : 'bv-badge--outline opacity-50' }}" style="font-size: 9px; cursor: pointer; text-decoration: none;">Warnings</a>
                    <a href="{{ route('admin.errors', ['severity' => 'error']) }}" class="bv-badge {{ request('severity') === 'error' ? 'bv-badge--amber' : 'bv-badge--outline opacity-50' }}" style="font-size: 9px; cursor: pointer; text-decoration: none;">Errors</a>
                </div>
            </div>
            <div class="flex flex-col items-end gap-2">
                <div class="flex items-center gap-2">
                    <span class="bv-card__meta" style="color: #ef4444; font-size: 10px; font-weight: 700;">Live Monitoring Active</span>
                </div>
            </div>
        </div>

        <div style="max-height: 580px; overflow-y: auto;">
            <table class="bv-table" style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead style="position: sticky; top: 0; z-index: 10; background: #101c30; border-bottom: 1px solid rgba(255, 255, 255, 0.08);">
                    <tr>
                        <th style="padding: 16px 32px; color: rgba(255, 255, 255, 0.6); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">Timestamp</th>
                        <th style="padding: 16px 24px; color: rgba(255, 255, 255, 0.6); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">Severity</th>
                        <th style="padding: 16px 24px; color: rgba(255, 255, 255, 0.6); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">Action/Event</th>
                        <th style="padding: 16px 24px; color: rgba(255, 255, 255, 0.6); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">Error Context</th>
                        <th style="padding: 16px 32px; color: rgba(255, 255, 255, 0.6); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">Operator</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($errors as $error)
                        <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04); transition: background 0.2s;" onmouseover="this.style.background='rgba(255, 255, 255, 0.02)'" onmouseout="this.style.background='transparent'">
                            <td style="padding: 16px 32px; white-space: nowrap;">
                                <div class="font-bold" style="font-size: 12px; color: #3b82f6;">{{ $error->created_at->format('H:i:s') }}</div>
                                <div class="bv-card__meta" style="font-size: 10px; color: rgba(255, 255, 255, 0.45);">{{ $error->created_at->format('M d, Y') }}</div>
                            </td>
                            <td style="padding: 16px 24px;">
                                @php
                                    $badgeClass = 'bv-badge--outline';
                                    if ($error->severity === 'critical') $badgeClass = 'bv-badge--red';
                                    elseif ($error->severity === 'error') $badgeClass = 'bv-badge--amber';
                                    elseif ($error->severity === 'warning') $badgeClass = 'bv-badge--gold';
                                @endphp
                                <span class="bv-badge {{ $badgeClass }}">
                                    {{ $error->severity }}
                                </span>
                            </td>
                            <td style="padding: 16px 24px;">
                                <div class="font-bold uppercase tracking-widest" style="font-size: 11px; color: white;">{{ str_replace('_', ' ', $error->action) }}</div>
                                <div class="bv-hash mt-1" style="font-size: 10px; color: rgba(255,255,255,0.5);">{{ $error->ip_address }}</div>
                            </td>
                            <td style="padding: 16px 24px;" class="max-w-md">
                                <div class="bv-hash truncate cursor-help bg-white/5 p-2 rounded" 
                                     style="font-size: 11px; color: rgba(255,255,255,0.7); border-radius: 8px;"
                                     title="{{ $error->details }}">
                                    {{ $error->details }}
                                </div>
                            </td>
                            <td style="padding: 16px 32px;">
                                @if($error->user)
                                    <div class="font-bold" style="font-size: 12px; color: white;">{{ $error->user->name }}</div>
                                    <div class="bv-card__meta uppercase" style="font-size: 10px; color: rgba(255,255,255,0.45);">{{ $error->user->role }}</div>
                                @else
                                    <span class="bv-card__meta italic" style="font-size: 11px; color: rgba(255,255,255,0.4);">System Process</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 100px 0; text-align: center;">
                                <div class="flex flex-col items-center gap-4 opacity-40">
                                    <i class="fa-solid fa-shield-check text-4xl" style="color: #22c55e;"></i>
                                    <p class="bv-card__meta" style="color: rgba(255,255,255,0.6);">No system exceptions detected.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($errors->hasPages())
            <div class="bv-custom-pagination" style="margin: 0; border-top: 1px solid rgba(255,255,255,0.05); border-radius: 0 0 16px 16px;">
                <div>
                    @if($errors->onFirstPage())
                        <button disabled>Previous</button>
                    @else
                        <a href="{{ $errors->previousPageUrl() }}">Previous</a>
                    @endif
                </div>
                <div>
                    @if($errors->hasMorePages())
                        <a href="{{ $errors->nextPageUrl() }}">Next</a>
                    @else
                        <button disabled>Next</button>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection