@php
    // Evaluation period configured by Admin in "Evaluation Settings"
    $evaluationStartDate = \App\Models\SystemSetting::get('evaluation_start_date');
    $evaluationEndDate = \App\Models\SystemSetting::get('evaluation_end_date');
    $evaluationStarted = \App\Models\SystemSetting::get('evaluation_started', false);

    // Use server-side timestamps so timer matches backend window exactly.
    $startMs = $evaluationStartDate ? $evaluationStartDate->copy()->startOfDay()->valueOf() : '';
    $endMs = $evaluationEndDate ? $evaluationEndDate->copy()->endOfDay()->valueOf() : '';
    $startedAt = \App\Models\SystemSetting::get('evaluation_started_at');
    $startedAtMs = $startedAt ? $startedAt->valueOf() : '';
    $serverNowMs = now()->valueOf();
@endphp

@if($evaluationStarted)
<style>
    .evaluation-timer-bar {
        width: 100%;
        background: #f8f9fa;
        border-left: 6px solid #800020;
        padding: 12px 16px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        margin: 0 0 18px 0;
    }
    .evaluation-timer-left {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .evaluation-timer-badge {
        font-weight: 700;
        padding: 6px 10px;
        border-radius: 999px;
        background: rgba(128, 0, 32, 0.10);
        color: #800020;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .evaluation-timer-meta {
        color: #333;
        font-weight: 600;
        font-size: 14px;
    }
    .evaluation-timer-countdown {
        font-weight: 800;
        font-size: 14px;
        color: #800020;
    }
    .evaluation-timer-subtle {
        font-size: 12px;
        color: #666;
        font-weight: 500;
    }
</style>

<div
    id="evaluationTimerBar"
    class="evaluation-timer-bar"
    data-eval-start-ms="{{ $startMs }}"
    data-eval-end-ms="{{ $endMs }}"
    data-server-now-ms="{{ $serverNowMs }}"
    data-eval-started-at-ms="{{ $startedAtMs }}"
>
    <div class="evaluation-timer-left">
        <div class="evaluation-timer-badge">
            Evaluation Timer
        </div>
        <div>
            <div class="evaluation-timer-meta" id="evaluationTimerText">Checking evaluation window...</div>
            <div class="evaluation-timer-subtle" id="evaluationTimerExtra"></div>
            <div class="evaluation-timer-subtle" id="evaluationTimerDates">
                @if($evaluationStartDate)
                    Start: {{ $evaluationStartDate->format('M d, Y') }}
                @endif
                @if($evaluationEndDate)
                    @if($evaluationStartDate) &nbsp;|&nbsp; @endif
                    End: {{ $evaluationEndDate->format('M d, Y') }}
                @endif
            </div>
        </div>
    </div>
    <div class="evaluation-timer-countdown" id="evaluationTimerCountdown"></div>
</div>

<script>
    (function () {
        var bar = document.getElementById('evaluationTimerBar');
        if (!bar) return;

        var countdownEl = document.getElementById('evaluationTimerCountdown');
        var textEl = document.getElementById('evaluationTimerText');
        var extraEl = document.getElementById('evaluationTimerExtra');

        var startMs = Number(bar.getAttribute('data-eval-start-ms'));
        var endMs = Number(bar.getAttribute('data-eval-end-ms'));
        var serverNowMs = Number(bar.getAttribute('data-server-now-ms'));
        var startedAtMs = Number(bar.getAttribute('data-eval-started-at-ms'));
        var hasStart = !isNaN(startMs) && startMs > 0;
        var hasEnd = !isNaN(endMs) && endMs > 0;
        var hasServerNow = !isNaN(serverNowMs) && serverNowMs > 0;
        var hasStartedAt = !isNaN(startedAtMs) && startedAtMs > 0;
        var clientNowAtLoadMs = Date.now();

        function pad(n) { return n < 10 ? '0' + n : '' + n; }

        function formatDuration(ms) {
            if (isNaN(ms) || ms < 0) ms = 0;
            var totalSeconds = Math.floor(ms / 1000);
            var seconds = totalSeconds % 60;
            var totalMinutes = Math.floor(totalSeconds / 60);
            var minutes = totalMinutes % 60;
            var totalHours = Math.floor(totalMinutes / 60);
            var hours = totalHours % 24;
            var days = Math.floor(totalHours / 24);
            return days + 'd ' + pad(hours) + 'h ' + pad(minutes) + 'm ' + pad(seconds) + 's';
        }

        function setGateVisibility(state) {
            // state: 'not_started' | 'open' | 'ended'
            var gated = document.querySelectorAll('[data-eval-gate]');
            gated.forEach(function (el) {
                el.style.display = state === 'open' ? '' : 'none';
            });

            var notStarted = document.querySelectorAll('[data-eval-message="not-started"]');
            notStarted.forEach(function (el) {
                el.style.display = state === 'not_started' ? '' : 'none';
            });

            var ended = document.querySelectorAll('[data-eval-message="ended"]');
            ended.forEach(function (el) {
                el.style.display = state === 'ended' ? '' : 'none';
            });
        }

        function update() {
            // Keep countdown anchored to server time to avoid client clock skew.
            var nowMs = hasServerNow
                ? serverNowMs + (Date.now() - clientNowAtLoadMs)
                : Date.now();

            // If admin hasn't configured dates yet, show open state.
            if (!hasStart && !hasEnd) {
                if (textEl) textEl.textContent = 'Evaluation window is not configured yet.';
                if (extraEl) extraEl.textContent = '';
                if (countdownEl) countdownEl.textContent = '';
                setGateVisibility('open');
                return;
            }

            // Invalid range guard
            if (hasStart && hasEnd && endMs < startMs) {
                if (textEl) textEl.textContent = 'Invalid evaluation range.';
                if (extraEl) extraEl.textContent = '';
                if (countdownEl) countdownEl.textContent = '';
                setGateVisibility('not_started');
                return;
            }

            // Compute remaining time from selected Start->End duration,
            // anchored to when admin pressed "Start Evaluation".
            // This keeps countdown accurate to the chosen date window.
            var durationMs = hasStart && hasEnd ? (endMs - startMs) + 1 : null;
            var remainingMs = null;

            if (durationMs !== null && hasStartedAt) {
                var elapsedSinceAdminStart = nowMs - startedAtMs;
                remainingMs = durationMs - elapsedSinceAdminStart;
            } else if (hasEnd) {
                remainingMs = endMs - nowMs;
            }

            if (remainingMs !== null && remainingMs <= 0) {
                if (textEl) textEl.textContent = 'Evaluation period ended.';
                if (extraEl) extraEl.textContent = '';
                if (countdownEl) countdownEl.textContent = '';
                setGateVisibility('ended');
                return;
            }

            // Open
            if (textEl) textEl.textContent = 'Evaluation time remaining';
            if (extraEl) extraEl.textContent = '';
            if (countdownEl) {
                countdownEl.textContent = formatDuration(remainingMs || 0);
            }
            setGateVisibility('open');
        }

        update();
        setInterval(update, 1000);
    })();
</script>
@endif
