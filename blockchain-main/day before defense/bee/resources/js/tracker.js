/**
 * User Activity Tracker
 * Handles click tracking, page time spent, and batched telemetry.
 * ISO/IEC 25010 compliant: Reliability & Performance.
 */

class ActivityTracker {
    constructor(endpoint) {
        this.endpoint = endpoint;
        this.queue = [];
        this.pageStartTime = Date.now();
        this.batchInterval = 15000; // 15 seconds
        this.init();
    }

    init() {
        // Track clicks
        document.addEventListener('click', (e) => {
            const target = e.target.closest('button, a, .track-click');
            if (target) {
                this.logActivity('click', {
                    text: target.innerText.trim(),
                    tag: target.tagName,
                    id: target.id,
                    class: target.className
                });
            }
        }, true);

        // Periodically send batch
        this.timer = setInterval(() => this.flush(), this.batchInterval);

        // Send beacon on page exit
        window.addEventListener('beforeunload', () => {
            const timeSpent = Math.round((Date.now() - this.pageStartTime) / 1000);
            this.logActivity('time_spent', { duration: timeSpent });
            this.flush(true);
        });

        // Log navigation (page load)
        this.logActivity('navigation', { referrer: document.referrer });
    }

    logActivity(type, details) {
        this.queue.push({
            action_type: type,
            url: window.location.href,
            element_details: JSON.stringify(details),
            duration_seconds: details.duration || null,
            timestamp: Date.now()
        });
    }

    async flush(useBeacon = false) {
        if (this.queue.length === 0) return;

        const payload = JSON.stringify({
            activities: [...this.queue],
            _token: document.querySelector('meta[name="csrf-token"]')?.content
        });

        this.queue = []; // Clear queue immediately to avoid duplicates

        if (useBeacon && navigator.sendBeacon) {
            const blob = new Blob([payload], { type: 'application/json' });
            navigator.sendBeacon(this.endpoint, blob);
        } else {
            try {
                await fetch(this.endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                    },
                    body: payload
                });
            } catch (error) {
                console.error('Activity Tracking Error:', error);
            }
        }
    }
}

// Auto-initialize if endpoint is meta-defined or defaults to /activities
document.addEventListener('DOMContentLoaded', () => {
    window.tracker = new ActivityTracker('/activities');
});
