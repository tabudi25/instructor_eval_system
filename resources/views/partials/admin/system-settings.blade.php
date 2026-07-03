<!-- Evaluation Settings Section -->
<div id="system-settings" class="content-section">
    <h2 style="margin-bottom: 20px; color: #333;">Evaluation Settings</h2>

    <div style="background: #ffffff; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.06);">
        

        <form id="adminSystemSettingsForm" method="POST" action="{{ route('admin.system-settings.update') }}" style="padding: 22px;">
            @csrf

            <!-- Rating + Semester + School year -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-top: 8px; margin-bottom: 14px;">
                <div>
                    <label style="font-weight:600; color:#555; display:block; margin-bottom:6px;">
                        <i class="fas fa-level-down-alt" style="margin-right:6px; color:#800020;"></i>
                        Minimum Rating
                    </label>
                    <input type="number" id="minRating" name="min_rating" value="{{ $minRating }}" min="1" max="9" required
                           style="width:100%; padding:10px 12px; border:1px solid #e5e5e5; border-radius:8px;">
                </div>
                <div>
                    <label style="font-weight:600; color:#555; display:block; margin-bottom:6px;">
                        <i class="fas fa-graduation-cap" style="margin-right:6px; color:#800020;"></i>
                        Semester
                    </label>
                    <select name="semester" required style="width:100%; padding:10px 12px; border:1px solid #e5e5e5; border-radius:8px; background:#fff;">
                        @php $currentSemester = $evaluationSemester ?? '1st Sem'; @endphp
                        @foreach(['1st Sem', '2nd Sem'] as $sem)
                            <option value="{{ $sem }}" {{ $currentSemester === $sem ? 'selected' : '' }}>{{ $sem }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-weight:600; color:#555; display:block; margin-bottom:6px;">
                        <i class="fas fa-school" style="margin-right:6px; color:#800020;"></i>
                        School Year
                    </label>
                    <input type="text" name="school_year" value="{{ $evaluationSchoolYear ?? '' }}" placeholder="e.g. 2026-2027"
                           style="width:100%; padding:10px 12px; border:1px solid #e5e5e5; border-radius:8px;">
                    <div style="font-size:12px; color:#777; margin-top:6px;">Optional but recommended.</div>
                </div>
                <div>
                    <label style="font-weight:600; color:#555; display:block; margin-bottom:6px;">
                        <i class="fas fa-level-up-alt" style="margin-right:6px; color:#800020;"></i>
                        Maximum Rating
                    </label>
                    <input type="number" id="maxRating" name="max_rating" value="{{ $maxRating }}" min="5" max="10" required
                           style="width:100%; padding:10px 12px; border:1px solid #e5e5e5; border-radius:8px;">
                    <div style="font-size:12px; color:#777; margin-top:6px;">Example: 1–5 or 1–10 scale.</div>
                </div>
            </div>

            <!-- Dates -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 14px;">
                <div>
                    <label style="font-weight:600; color:#555; display:block; margin-bottom:6px;">
                        <i class="far fa-calendar-alt" style="margin-right:6px; color:#800020;"></i>
                        Evaluation Start Date
                    </label>
                    @php $today = now()->format('Y-m-d'); @endphp
                    <input type="date" id="eval-start" name="evaluation_start_date"
                           value="{{ $evaluationStartDate ? $evaluationStartDate->format('Y-m-d') : '' }}"
                           min="{{ $today }}"
                           style="width:100%; padding:10px 12px; border:1px solid #e5e5e5; border-radius:8px;">
                    <div style="font-size:12px; color:#777; margin-top:6px;">When students can start submitting evaluations.</div>
                </div>
                <div>
                    <label style="font-weight:600; color:#555; display:block; margin-bottom:6px;">
                        <i class="far fa-calendar-check" style="margin-right:6px; color:#800020;"></i>
                        Evaluation End Date
                    </label>
                    <input type="date" id="eval-end" name="evaluation_end_date"
                           value="{{ $evaluationEndDate ? $evaluationEndDate->format('Y-m-d') : '' }}"
                           min="{{ $today }}"
                           style="width:100%; padding:10px 12px; border:1px solid #e5e5e5; border-radius:8px;">
                    <div id="date-diff-hint" style="font-size:12px; color:#777; margin-top:6px;"></div>
                </div>
            </div>

            <!-- Options -->
            <div style="margin-top: 14px;">
                <label style="display: inline-flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="auto_close_evaluations" value="1" {{ $autoCloseEvaluations ? 'checked' : '' }} style="width:auto; margin:0;">
                    <span style="color:#333;">Auto-close evaluations after deadline</span>
                </label>
            </div>

        </form>
    </div>

    @if(!empty($recentEvaluationSchedules) && count($recentEvaluationSchedules) > 0)
        <div style="margin-top: 22px; background: #ffffff; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.06);">
            <div style="padding: 18px 22px; border-bottom: 1px solid #f0f0f0; display:flex; align-items:center; justify-content:space-between;">
                <h3 style="margin:0; color:#333; font-size:18px;">Recent Semester Evaluation Schedules</h3>
                <div style="font-size:12px; color:#777;">History is preserved per start run.</div>
            </div>
            <div style="padding: 12px 22px;">
                <table style="width:100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="text-align:left; padding: 10px; background:#800020; color:#fff;">School Year</th>
                            <th style="text-align:left; padding: 10px; background:#800020; color:#fff;">Semester</th>
                            <th style="text-align:left; padding: 10px; background:#800020; color:#fff;">Window</th>
                            <th style="text-align:center; padding: 10px; background:#800020; color:#fff;">Min Rating</th>
                            <th style="text-align:center; padding: 10px; background:#800020; color:#fff;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentEvaluationSchedules as $sch)
                            <tr>
                                <td style="padding:10px; border-bottom:1px solid #eee;">{{ $sch->school_year ?: '—' }}</td>
                                <td style="padding:10px; border-bottom:1px solid #eee;">{{ $sch->semester }}</td>
                                <td style="padding:10px; border-bottom:1px solid #eee;">{{ optional($sch->start_date)->format('M d, Y') }} - {{ optional($sch->end_date)->format('M d, Y') }}</td>
                                <td style="padding:10px; border-bottom:1px solid #eee; text-align:center;">{{ $sch->min_rating }}</td>
                                <td style="padding:10px; border-bottom:1px solid #eee; text-align:center;">
                                    @if($sch->is_active)
                                        <span style="display:inline-block; background:#e8f5e9; color:#2e7d32; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:600;">Active</span>
                                    @else
                                        <span style="display:inline-block; background:#f0f0f0; color:#666; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:600;">Closed</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Submitted Questions from Guidance -->
    <div style="margin-top: 22px; background: #ffffff; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.06);">
        <div style="padding: 18px 22px; border-bottom: 1px solid #f0f0f0; display:flex; align-items:center; justify-content:space-between;">
            <h3 style="margin:0; color:#333; font-size:18px;">Submitted Questions from Guidance</h3>
            <div style="font-size:12px; color:#777;">Guidance submissions are automatically approved.</div>
        </div>
        <div style="padding: 12px 22px;">
            @php
                $submittedQuestions = ($allQuestions ?? collect())
                    ->where('submitted_by_role', 'guidance')
                    ->sortByDesc('updated_at');
            @endphp
            @if($submittedQuestions->count() === 0)
                <div style="padding:14px; color:#555;">No submitted questions yet.</div>
            @else
                <div style="display: grid; grid-template-columns: 1fr; row-gap: 10px; column-gap: 10px;">
                    @foreach($submittedQuestions as $q)
                        <div style="padding:12px; border:1px solid #eee; border-radius:8px; color:#333;">
                            {{ $q->text }}
                            <div style="font-size:11px; color:#888; margin-top:6px;">
                                Submitted by: {{ $q->submitted_by_role ? ucfirst($q->submitted_by_role) : 'Unknown' }}
                                • Active flag: {{ $q->active ? 'Yes' : 'No' }}
                                • Approved: {{ $q->approved ? 'Yes' : 'No' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:12px;">
        <form method="POST" action="{{ route('admin.evaluations.stop') }}">
            @csrf
            <button type="submit" class="btn" style="padding:10px 18px; background:#dc3545;">
                <i class="" style="margin-right:6px;"></i>Stop Evaluation
            </button>
        </form>
        <button type="submit" name="eval_action" value="start" form="adminSystemSettingsForm" class="btn" style="padding:10px 18px; background:#198754;">
            <i class="" style="margin-right:6px;"></i>Start Evaluation
        </button>
    </div>

    <script>
        (function() {
            var start = document.getElementById('eval-start');
            var end = document.getElementById('eval-end');
            var hint = document.getElementById('date-diff-hint');
            var form = document.getElementById('adminSystemSettingsForm');
            var minInput = document.getElementById('minRating');
            var maxInput = document.getElementById('maxRating');

            function updateDateConstraints() {
                if (start && end) {
                    var today = new Date();
                    var year = today.getFullYear();
                    var month = String(today.getMonth() + 1).padStart(2, '0');
                    var day = String(today.getDate()).padStart(2, '0');
                    var todayStr = year + '-' + month + '-' + day;

                    // Block past dates in both calendars.
                    start.min = todayStr;

                    // End date cannot be before today or before selected start date.
                    end.min = start.value && start.value > todayStr ? start.value : todayStr;
                    showDateDiff();
                }
            }

            function showDateDiff() {
                if (!hint) return;
                if (start.value && end.value) {
                    var s = new Date(start.value);
                    var e = new Date(end.value);
                    var days = Math.round((e - s) / (1000*60*60*24)) + 1;
                    if (!isNaN(days)) {
                        if (days < 1) {
                            hint.style.color = '#dc3545';
                            hint.textContent = 'End date must be after start date.';
                        } else {
                            hint.style.color = '#777';
                            hint.textContent = days + ' day' + (days === 1 ? '' : 's') + ' evaluation window.';
                        }
                    }
                } else {
                    hint.textContent = '';
                }
            }

            function showRatingError(message) {
                if (window.Swal && typeof window.Swal.fire === 'function') {
                    window.Swal.fire({
                        icon: 'error',
                        title: 'Invalid rating range',
                        text: message
                    });
                } else {
                    alert(message);
                }
            }

            function validateRatings() {
                if (!minInput || !maxInput) return;
                var min = parseInt(minInput.value || minInput.min, 10);
                var max = parseInt(maxInput.value || maxInput.max, 10);
                if (isNaN(min) || isNaN(max)) {
                    showRatingError('Minimum and maximum ratings are required.');
                    return false;
                }
                if (max < 5) {
                    showRatingError('Maximum rating cannot be below 5.');
                    return false;
                }
                if (min < 1) {
                    showRatingError('Minimum rating must be at least 1.');
                    return false;
                }
                if (min >= max) {
                    showRatingError('Minimum rating must be less than maximum rating.');
                    return false;
                }
                return true;
            }

            function syncScaleBounds() {
                if (!minInput || !maxInput) return;
                var min = parseInt(minInput.value || minInput.min || '1', 10);
                var max = parseInt(maxInput.value || maxInput.max || '10', 10);

                if (!isNaN(max) && max < 5) {
                    max = 5;
                    maxInput.value = '5';
                }
                if (!isNaN(min) && min < 1) {
                    min = 1;
                    minInput.value = '1';
                }

                maxInput.min = '5';
                if (!isNaN(max)) {
                    minInput.max = String(Math.max(1, max - 1));
                }
            }

            if (start) start.addEventListener('change', updateDateConstraints);
            if (end) end.addEventListener('change', updateDateConstraints);
            if (minInput) minInput.addEventListener('input', syncScaleBounds);
            if (maxInput) maxInput.addEventListener('input', syncScaleBounds);
            if (form) {
                form.addEventListener('submit', function (event) {
                    if (!validateRatings()) {
                        event.preventDefault();
                    }
                });
            }
            updateDateConstraints();
            syncScaleBounds();
        })();
    </script>
</div>
