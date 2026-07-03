<h3 style="margin: 0 0 14px; color: #800020; font-size: 15px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em;">By department</h3>
<div class="eval-monitor-dept-list">
    @forelse(($monitoringByDepartment ?? []) as $dept)
        <div class="eval-monitor-dept-row">
            <div class="eval-monitor-dept-label">
                <span class="eval-monitor-dept-code">{{ $dept['code'] }}</span>
                <span class="eval-monitor-dept-name" title="{{ $dept['name'] }}">{{ $dept['name'] }}</span>
            </div>
            <div class="eval-monitor-dept-track-wrap">
                <div class="eval-monitor-dept-track">
                    <div class="eval-monitor-dept-fill" style="width: {{ $dept['percent'] }}%;"></div>
                    <span class="eval-monitor-dept-pct">{{ $dept['percent'] }}%</span>
                </div>
                <span class="eval-monitor-dept-meta">{{ $dept['completed'] }} of {{ $dept['total'] }} students submitted</span>
            </div>
        </div>
    @empty
        <p style="color: #888; font-size: 14px;">No department data to display yet.</p>
    @endforelse
</div>
