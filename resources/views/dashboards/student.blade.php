<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* --- General Reset & Body --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* --- Header --- */
        header {
            background: #800020;
            color: white;
            padding: 18px 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        header h2 {
            font-size: 22px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        header nav form button {
            background: rgba(255,255,255,0.15);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 8px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        header nav form button:hover {
            background: rgba(255,255,255,0.25);
        }

        /* --- Main Section --- */
        section.features {
            flex: 1;
            padding: 30px 40px;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        /* --- Welcome Header --- */
        .welcome-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .welcome-header h2 {
            font-size: 24px;
            font-weight: 600;
            color: #333;
        }

        .course-badge {
            background: #fff;
            padding: 8px 16px;
            border-radius: 8px;
            border-left: 5px solid #800020;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            font-size: 14px;
            color: #555;
        }

        /* --- Alerts --- */
        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success { background: #e8f5e9; color: #2e7d32; border-left: 5px solid #4caf50; }
        .alert-info { background: #e3f2fd; color: #1565c0; border-left: 5px solid #2196f3; }
        .alert-warning { background: #fff8e1; color: #f57f17; border-left: 5px solid #ffc107; }

        /* --- Stats Grid --- */
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .feature-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            border-top: 4px solid #800020;
        }

        .feature-box:hover {
            transform: translateY(-3px);
        }

        .feature-box h3 {
            color: #888;
            font-size: 13px;
            text-transform: uppercase;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .feature-box p {
            font-size: 24px;
            font-weight: 700;
            color: #333;
        }

        /* Progress Bar */
        .progress-bar-container {
            background: #eee;
            height: 12px;
            border-radius: 6px;
            overflow: hidden;
            margin-top: 5px;
        }
        .progress-bar-fill {
            background: linear-gradient(90deg, #800020, #a00028);
            height: 100%;
            border-radius: 6px;
            transition: width 0.5s ease;
        }

        /* --- Table Container --- */
        .table-wrapper {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            overflow: auto; /* Handles both x and y scroll */
            max-height: 200vh;
            margin-top: 10px;
            position: relative;
        }

        /* --- Table Styles --- */
        table {
            width: 100%;
            border-collapse: separate; /* Allows border spacing */
            border-spacing: 0;
            min-width: 800px; /* Ensures horizontal scroll on small screens */
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
            vertical-align: middle;
        }

        /* Header Styling */
        th {
            background: #800020;
            color: white;
            font-weight: 600;
            font-size: 14px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        /* Sticky First Column (Questions) */
        td:first-child, th:first-child {
            position: sticky;
            left: 0;
            z-index: 5;
            background: white;
            border-right: 2px solid #f0f0f0;
            min-width: 280px;
        }
        
        th:first-child {
            z-index: 15; /* Higher than td to stay on top during scroll */
            background: #800020;
            border-right: 2px solid #5a0015;
        }

        /* Table Body Styling */
        tbody tr:hover td {
            background-color: #fcfcfc;
        }
        
        tbody tr:hover td:first-child {
            background-color: #fcfcfc; /* Match hover for sticky cell */
        }

        /* Inputs inside Table */
        .rating-select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            background: #fff;
            cursor: pointer;
            transition: border 0.3s;
        }

        .rating-select:focus {
            border-color: #800020;
            outline: none;
            box-shadow: 0 0 0 2px rgba(128, 0, 32, 0.1);
        }

        .rating-readonly {
            padding: 8px 10px;
            border: 1px solid #c8e6c9;
            border-radius: 6px;
            background: #f1f8f4;
            font-weight: 600;
            color: #2e7d32;
            font-size: 14px;
        }

        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 6px;
            resize: vertical;
            font-family: inherit;
            font-size: 13px;
            background: #fafafa;
        }
        
        textarea:focus {
            border-color: #800020;
            background: white;
            outline: none;
        }

        /* Status Badges */
        .status-badge {
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-submitted { background: #e8f5e9; color: #2e7d32; }
        .status-pending { background: #fff3e0; color: #ef6c00; }

        /* --- Footer / Submit Area --- */
        .form-footer {
            margin-top: 25px;
            padding: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .rating-scale {
            font-size: 13px;
            color: #666;
        }

        .rating-scale span {
            margin-right: 15px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-submit {
            background: #800020;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(128, 0, 32, 0.2);
        }

        .btn-submit:hover {
            background: #5a0015;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(128, 0, 32, 0.3);
        }

        /* Responsive */
        @media (max-width: 768px) {
            section.features { padding: 15px; }
            header { padding: 15px 20px; }
            .welcome-header { flex-direction: column; align-items: flex-start; }
            .form-footer { flex-direction: column; align-items: stretch; text-align: center; }
            .btn-submit { width: 100%; }
        }
    </style>
</head>
<body>
@include('partials.sweetalert')

<header>
    <h2>Student Dashboard</h2>
    <nav>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </nav>
</header>

<section class="features">
    @if(session('status'))
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('status') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> {{ session('error') }}</div>
    @endif

    <!-- Welcome Section -->
    <div class="welcome-header">
        <h2>Welcome, {{ $student->name }}</h2>
        @if($student->course)
            <div class="course-badge">
                <strong>{{ $student->course->code }}</strong> - {{ $student->course->name }}
            </div>
        @endif
    </div>

    @if(!$student->course_id)
        <div class="alert alert-warning">
            <strong>⚠️ Action Required:</strong> Please log out and log back in to select your course.
        </div>
    @endif

    @include('partials.evaluation-timer')

    <!-- Stats Cards -->
    <div class="feature-grid">
        <div class="feature-box">
            <h3>Evaluation Progress</h3>
            <p>{{ $completedCount }} / {{ $totalInstructors }}</p>
            <div style="font-size: 12px; color: #888; margin-top: 5px;">Instructors Evaluated</div>
        </div>
        <div class="feature-box">
            <h3>Completion Rate</h3>
            <p style="color: {{ $completionRate >= 80 ? '#2e7d32' : ($completionRate >= 50 ? '#ef6c00' : '#c62828') }};">
                {{ round($completionRate) }}%
            </p>
        </div>
        <div class="feature-box">
            <h3>Status</h3>
            @if($completionRate == 100)
                <p style="color: #2e7d32;"><i class="fas fa-check-circle"></i> Complete</p>
            @elseif($completedCount > 0)
                <p style="color: #ef6c00;"><i class="fas fa-spinner"></i> In Progress</p>
            @else
                <p style="color: #c62828;"><i class="fas fa-times-circle"></i> Not Started</p>
            @endif
        </div>
        <div class="feature-box">
            <h3>Overall Progress</h3>
            <div class="progress-bar-container">
                <div class="progress-bar-fill" style="width: {{ $completionRate }}%;"></div>
            </div>
        </div>
    </div>

    @if($completedCount < $totalInstructors)
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> <strong>Action Required:</strong> {{ $totalInstructors - $completedCount }} pending evaluation(s).
        </div>
    @endif

    <div class="form-footer">
                    <div class="rating-scale">
                        <p style="font-weight: 600; margin-bottom: 8px; color: #333;"><i class="fas fa-info-circle"></i> Rating Scale:</p>
                        <span><strong>1</strong> - Poor</span>
                        <span><strong>2</strong> - Fair</span>
                        <span><strong>3</strong> - Good</span>
                        <span><strong>4</strong> - Very Good</span>
                        <span><strong>5</strong> - Excellent</span>
                    </div>
                    
                </div>

    <h2 style="margin: 15px 0 10px; font-size: 18px; font-weight: 600;">Instructor Evaluation Form</h2>

    <div class="alert alert-warning" data-eval-message="not-started" style="display:none; margin-top: 15px;">
        <i class="fas fa-info-circle"></i> Evaluation hasn’t started yet. Please wait for the start time.
    </div>
    <div class="alert alert-error" data-eval-message="ended" style="display:none; margin-top: 15px; background: #ffebee; border-left: 5px solid #f44336; color: #c62828;">
        <i class="fas fa-times-circle"></i> Evaluation period has ended.
    </div>
    
    @if(!$evaluationStarted)
        <div class="alert alert-warning" style="margin-top: 15px;">
            <i class="fas fa-info-circle"></i> Evaluation hasn’t started yet. Please wait for the admin to start the evaluation.
        </div>
    @elseif($evaluationEnded)
        <div class="alert alert-error" style="margin-top: 15px; background: #ffebee; border-left: 5px solid #f44336; color: #c62828;">
            <i class="fas fa-times-circle"></i> Evaluation period has ended.
        </div>
    @elseif(count($instructors) > 0 && count($questions) > 0)
        <div class="evaluation-container">
            <form method="POST" action="{{ route('evaluation.submit.bulk') }}" id="evaluationForm">
                @csrf
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>
                                    <div style="font-weight: 700;">Question</div>
                                </th>
                                @foreach($instructors as $instructor)
                                    @php $subjects = $instructorSubjects[$instructor->id] ?? []; @endphp
                                    <th style="text-align: center; min-width: 180px;">
                                        <div style="font-size: 15px; margin-bottom: 5px;">{{ $instructor->name }}</div>
                                        <div style="font-size: 11px; opacity: 0.9; font-weight: 400;">{{ Str::limit($instructor->email, 25) }}</div>
                                        <div style="font-size: 10px; opacity: 0.8; margin-top: 5px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 5px;">
                                            @if(count($subjects) > 0)
                                                @foreach($subjects as $subject) <div>{{ $subject->code }}</div> @endforeach
                                            @else
                                                <div>{{ $student->course ? $student->course->code : 'General' }}</div>
                                            @endif
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($questions as $question)
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; color: #555; margin-bottom: 4px;">Q{{ $loop->iteration }}</div>
                                        <div style="font-size: 13px; color: #333;">{{ $question->text }}</div>
                                    </td>
                                    @foreach($instructors as $instructor)
                                        @php
                                            $eval = $evaluations->get($instructor->id);
                                            $isLocked = $eval && $eval->isLockedForStudent();
                                        @endphp
                                        <td style="text-align: center; {{ $isLocked ? 'background-color: #f0f8f0;' : '' }}">
                                            @if($isLocked)
                                                <div class="rating-readonly">{{ isset($eval->answers[$question->id]) ? $eval->answers[$question->id] . ' / 5' : '—' }}</div>
                                            @else
                                                <select name="evaluations[{{ $instructor->id }}][answers][{{ $question->id }}]" 
                                                        class="rating-select rating-select-editable" required>
                                                    <option value="">--</option>
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <option value="{{ $i }}" 
                                                            @if($eval && isset($eval->answers[$question->id]) && $eval->answers[$question->id] == $i) selected @endif>
                                                            {{ $i }}
                                                        </option>
                                                    @endfor
                                                </select>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach

                            <!-- Instructor Comments Row -->
                            <tr style="background: #f9f9f9; border-top: 3px solid #800020;">
                                <td style="font-weight: 700; color: #333;">
                                    <i class="fas fa-comment-dots" style="color: #800020; margin-right: 5px;"></i> Overall Comments
                                </td>
                                @foreach($instructors as $instructor)
                                    @php
                                        $eval = $evaluations->get($instructor->id);
                                        $isLocked = $eval && $eval->isLockedForStudent();
                                    @endphp
                                    <td>
                                        @if($isLocked)
                                            <div class="rating-readonly" style="text-align: left; font-weight: 500; white-space: pre-wrap;">{{ $eval->comments ?: '—' }}</div>
                                        @else
                                            <textarea name="evaluations[{{ $instructor->id }}][comments]" 
                                                      rows="3" placeholder="Overall feedback...">{{ $eval?->comments ?? '' }}</textarea>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>

                            <!-- Status Row -->
                            <tr style="background: #fff;">
                                <td style="font-weight: 700;">Status</td>
                                @foreach($instructors as $instructor)
                                    @php
                                        $eval = $evaluations->get($instructor->id);
                                        $isLocked = $eval && $eval->isLockedForStudent();
                                    @endphp
                                    <td style="text-align: center;">
                                        @if($isLocked)
                                            <span class="status-badge status-submitted">✓ Submitted</span>
                                            @if($eval->updated_at)
                                                <div style="font-size: 10px; color: #888; margin-top: 5px;">
                                                    {{ $eval->updated_at->format('M d, Y') }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="status-badge status-pending">Pending</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                    <div style="text-align: center; padding: 20px 0;">
                        @if($hasPendingEvaluations ?? false)
                            <button type="submit" class="btn-submit" style="margin: 0 auto; display: inline-flex; align-items: center; justify-content: center;">
                                <i class="fas fa-save"></i> Submit pending evaluations
                            </button>
                            <p style="margin-top: 12px; color: #888; font-size: 12px; text-align: center;">
                                Submitted evaluations cannot be edited or resubmitted.
                            </p>
                        @else
                            <p style="margin-top: 8px; color: #2e7d32; font-size: 14px; font-weight: 600;">
                                <i class="fas fa-check-circle"></i> All evaluations are submitted. No further changes are allowed.
                            </p>
                        @endif
                    </div>
                </div>
                
                <!-- Footer / Submit -->
                
            </form>
        </div>
    @else
        <div class="alert alert-info" style="margin-top: 20px;">
            @if(!$student->course_id)
                <p><strong>No Course Assigned:</strong> You need to be assigned to a course to see and evaluate instructors. Please contact your administrator.</p>
            @elseif(count($instructors) == 0)
                <p><strong>No Instructors Assigned:</strong> There are currently no instructors assigned to your subjects. Please contact your administrator.</p>
            @else
                <p><strong>No Evaluation Questions:</strong> There are no active evaluation questions available. Please contact your administrator.</p>
            @endif
        </div>
    @endif

</section>

<script>
// Auto-hide success messages after 5 seconds
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert-success');
    alerts.forEach(alert => {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    });
}, 5000);

// Form validation (only editable / pending instructor columns)
const evaluationForm = document.getElementById('evaluationForm');
if (evaluationForm) {
evaluationForm.addEventListener('submit', function(e) {
    const selects = this.querySelectorAll('.rating-select-editable');
    let hasEmpty = false;
    
    selects.forEach(select => {
        if (!select.value) {
            hasEmpty = true;
            select.style.borderColor = '#dc3545';
            select.style.backgroundColor = '#fff0f0';
        } else {
            select.style.borderColor = '#ddd';
            select.style.backgroundColor = '#fff';
        }
    });
    
    if (hasEmpty) {
        e.preventDefault();
        AppNotify.warning('Please fill in all rating fields before submitting. All ratings are required.');
        // Scroll to first error
        const firstError = this.querySelector('.rating-select-editable[style*="border-color: rgb(220, 53, 69)"]');
        if(firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return false;
    }
});
}

// Highlight submitted rows logic (keeping original logic but ensuring it works with new classes)
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const statusCell = row.querySelector('.status-submitted');
        if (statusCell) {
            // Visual cue that row is locked/done
            // row.style.opacity = '0.9'; 
        }
    });
});
</script>
</body>
</html>