<div class="bv-section">
    <div class="bv-section__heading">
        <div class="flex items-center gap-3">
            <h2 class="text-white m-0">{{ $title ?? 'Transparency Ledger' }}</h2>
            <span class="bv-badge bv-badge--outline"
                style="border-color: rgba(34, 197, 94, 0.3); color: #22c55e; display: flex; align-items: center; gap: 8px;">
                <span>Operational</span>
            </span>
        </div>
    </div>

    <div class="bv-card" style="overflow: hidden;">
        <div class="bv-table-container">
            <table class="bv-table">
                <thead>
                    <tr>
                        <th>Protocol Action</th>
                        <th>Verified Identity</th>
                        <th>Digital Signature</th>
                        <th style="text-align: right;">Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs ?? [] as $log)
                        <tr class="transition-colors group">
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="relative">
                                        <i class="fa-solid fa-check text-[7px] text-white absolute -top-1 -right-1 bg-emerald-500 rounded-full p-[1px]"></i>
                                    </div>
                                    <span class="font-bold uppercase tracking-widest text-white/90"
                                        style="font-size: 11px;">{{ str_replace('_', ' ', $log->action) }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center gap-4">
                                    <div class="flex flex-col flex-1 min-w-0">
                                        <span id="hash-{{ $log->id }}"
                                            class="bv-hash blur-[4px] select-none transition-all duration-300"
                                            style="max-width: 200px; color: #3b82f6;">
                                            {{ $log->actor_hash ?? 'SYSTEM_CORE_0x07f43b2...' }}
                                        </span>
                                        <span class="bv-card__meta mt-1" style="font-size: 9px;">Institutional Hash</span>
                                    </div>
                                    <button onclick="toggleVisibility('hash-{{ $log->id }}', this)"
                                        class="bv-btn bv-btn--ghost" style="width: 32px; height: 32px; padding: 0;"
                                        title="Toggle visibility">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center gap-4">
                                    <div class="flex flex-col flex-1 min-w-0">
                                        <span id="sig-{{ $log->id }}"
                                            class="bv-hash blur-[4px] select-none transition-all duration-300"
                                            style="max-width: 200px;">
                                            {{ $log->details }}
                                        </span>
                                        <span class="bv-card__meta mt-1" style="font-size: 9px;">Encrypted Payload</span>
                                    </div>
                                    <button onclick="toggleVisibility('sig-{{ $log->id }}', this)"
                                        class="bv-btn bv-btn--ghost" style="width: 32px; height: 32px; padding: 0;"
                                        title="Toggle visibility">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </button>
                                </div>
                            </td>
                            <td style="text-align: right;">
                                <span class="bv-hash font-bold" style="color: #3b82f6; font-size: 10px;">
                                    {{ \Carbon\Carbon::parse($log->created_at)->format('M d, Y · H:i:s') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding: 100px 0; text-align: center;">
                                <div class="flex flex-col items-center gap-4 opacity-30">
                                    <i class="fa-solid fa-folder-open text-4xl"></i>
                                    <div class="max-w-md">
                                        <p class="bv-card__meta" style="font-style: italic;">
                                            "Awaiting system initialization. All cryptographic logs will appear here once
                                            the first protocol is anchored."
                                        </p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function toggleVisibility(id, btn) {
        const el = document.getElementById(id);
        const icon = btn.querySelector('i');
        const isBlurred = el.classList.contains('blur-[4px]');

        if (isBlurred) {
            el.classList.remove('blur-[4px]', 'select-none');
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            el.classList.add('blur-[4px]', 'select-none');
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>