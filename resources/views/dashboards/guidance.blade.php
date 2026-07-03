<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Guidance Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background: #f0f2f5; /* Slightly lighter background for contrast */
            color: #333;
            min-height: 100vh;
        }

        /* --- Sidebar Styles --- */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 260px;
            background: linear-gradient(180deg, #800020 0%, #5a0015 100%);
            color: white;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 30px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }

        .sidebar-header h2 {
            font-size: 20px;
            font-weight: 600;
            color: white;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .sidebar-menu {
            padding: 20px 15px;
            flex-grow: 1;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-radius: 10px;
            margin-bottom: 5px;
            cursor: pointer;
        }

        .menu-item:hover {
            background: rgba(255,255,255,0.15);
            color: white;
            transform: translateX(5px);
        }

        .menu-item.active {
            background: rgba(255,255,255,0.2);
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .menu-item i {
            width: 24px;
            margin-right: 15px;
            font-size: 18px;
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .logout-btn {
            width: 100%;
            padding: 12px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 10px;
            color: white;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.2);
        }

        /* --- Main Content Area --- */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .topbar {
            background: white;
            padding: 20px 40px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar h1 {
            font-size: 22px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 12px; /* Squarish round */
            background: linear-gradient(135deg, #800020, #a00028);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 18px;
            box-shadow: 0 4px 10px rgba(128, 0, 32, 0.3);
        }

        .content-wrapper {
            padding: 30px 40px;
        }

        /* --- Feature Cards (Dashboard) --- */
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            margin: 20px 0 40px 0;
        }

        .feature-box {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
            border-left: 5px solid #800020;
        }

        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .feature-box h3 {
            color: #777;
            margin-bottom: 10px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .feature-box p {
            color: #333;
            font-size: 28px;
            margin: 0;
            font-weight: 700;
        }

        /* --- Tables --- */
        .table-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            overflow: hidden;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 16px 20px;
            text-align: left;
        }

        th {
            background: #800020;
            color: white;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.2s;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #fafafa;
        }

        /* --- Buttons --- */
        .btn {
            padding: 8px 16px;
            background: #800020;
            color: white;
            border: none;
            border-radius: 20px; /* Pill shape */
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn:hover {
            background: #a00028;
            box-shadow: 0 4px 10px rgba(128, 0, 32, 0.3);
            transform: translateY(-1px);
        }

        .btn-primary {
            background: #800020;
            color: #fff;
        }

        .btn-primary:disabled {
            background: #b0b0b0;
            color: #f5f5f5;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-small {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 15px;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            padding: 0;
            justify-content: center;
            border-radius: 999px;
        }

        .btn-danger {
            background: #f44336;
        }
        .btn-danger:hover {
            background: #da190b;
            box-shadow: 0 4px 10px rgba(244, 67, 54, 0.3);
        }

        /* --- Modals --- */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            border-radius: 20px;
            width: 90%;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .close {
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            color: white;
            background: rgba(255,255,255,0.2);
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .close:hover {
            background: rgba(255,255,255,0.3);
            transform: rotate(90deg);
        }

        .modal-header {
            background: linear-gradient(135deg, #800020 0%, #5a0015 100%);
            color: white;
            padding: 25px 30px;
            border-radius: 20px 20px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-body {
            padding: 30px;
        }

        /* --- Forms --- */
        .form-group {
            margin: 20px 0;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-family: inherit;
            transition: border 0.3s;
        }

        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: #800020;
            outline: none;
        }

        /* --- Utilities --- */
        .rating-bar {
            background: #e0e0e0;
            height: 8px;
            border-radius: 4px;
            overflow: hidden;
            margin: 5px 0;
            width: 100%;
        }

        .rating-fill {
            background: linear-gradient(90deg, #800020, #a00028);
            height: 100%;
            border-radius: 4px;
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-badge.active {
            background: rgba(76, 175, 80, 0.15);
            color: #4caf50;
        }
        .status-badge.inactive {
            background: rgba(244, 67, 54, 0.15);
            color: #f44336;
        }

        @include('partials.evaluation-monitoring-dept-styles')

        .stats-box {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 4px solid #800020;
        }

        .tabs {
            display: flex;
            gap: 5px;
            margin: 20px 0;
            border-bottom: 2px solid #eee;
            padding-bottom: 0;
        }

        .tab {
            padding: 12px 24px;
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 15px;
            color: #777;
            font-weight: 500;
            position: relative;
            transition: all 0.3s;
        }

        .tab.active {
            color: #800020;
            font-weight: 600;
        }

        .tab.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 3px;
            background: #800020;
            border-radius: 2px 2px 0 0;
        }

        .content-section {
            display: none;
            animation: fadeIn 0.4s ease;
        }

        .content-section.active {
            display: block;
        }

        .course-accordion {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .course-group {
            background: #fff;
            border: 1px solid #ececec;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            overflow: hidden;
        }

        .course-toggle {
            width: 100%;
            background: #fff;
            border: none;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            color: #800020;
            font-size: 28px;
            font-weight: 700;
        }

        .course-title {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 28px;
            font-weight: 700;
        }

        .course-title i {
            font-size: 18px;
        }

        .course-meta {
            font-size: 13px;
            color: #666;
            margin-left: 8px;
            font-weight: 500;
        }

        .course-chevron {
            color: #800020;
            transition: transform 0.25s ease;
            font-size: 18px;
        }

        .course-group.open .course-chevron {
            transform: rotate(180deg);
        }

        .course-content {
            display: none;
            border-top: 1px solid #f1f1f1;
            padding: 16px;
        }

        .course-group.open .course-content {
            display: block;
        }

        @media (max-width: 768px) {
            .course-toggle {
                padding: 14px 16px;
            }

            .course-title {
                font-size: 20px;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert {
            padding: 15px 20px;
            margin: 0 0 20px 0;
            border-radius: 10px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border-left: 5px solid #4caf50;
        }
        .alert-error {
            background: #ffebee;
            color: #c62828;
            border-left: 5px solid #f44336;
        }

        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: #800020;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .content-wrapper {
                padding: 20px;
            }
            
            .topbar {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    @php
        $navSection = request('section', 'overview');
        $validNav = ['overview', 'students', 'evaluation-monitoring', 'teacher-performance', 'questions'];
        if (! in_array($navSection, $validNav, true)) {
            $navSection = 'overview';
        }
        $pageTitles = [
            'overview' => 'Teacher Evaluation Overview',
            'students' => 'Students List',
            'evaluation-monitoring' => 'Evaluation Monitoring',
            'teacher-performance' => 'Teacher Performance Summary',
            'questions' => 'Question Management',
        ];
        $pageTitle = $pageTitles[$navSection] ?? 'Teacher Evaluation Overview';
    @endphp
    @include('partials.sweetalert')
    <button class="menu-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-briefcase"></i> Guidance</h2>
        </div>
        <nav class="sidebar-menu">
            <a href="{{ route('guidance.dashboard') }}" class="menu-item {{ $navSection === 'overview' ? 'active' : '' }}" onclick="if(window.innerWidth<=768){document.getElementById('sidebar').classList.remove('active');}">
                <i class="fas fa-chart-line"></i>
                <span>Overview</span>
            </a>
            <a href="{{ route('guidance.dashboard', ['section' => 'students']) }}" class="menu-item {{ $navSection === 'students' ? 'active' : '' }}" onclick="if(window.innerWidth<=768){document.getElementById('sidebar').classList.remove('active');}">
                <i class="fas fa-user-graduate"></i>
                <span>Students List</span>
            </a>
            <a href="{{ route('guidance.dashboard', ['section' => 'evaluation-monitoring']) }}" class="menu-item {{ $navSection === 'evaluation-monitoring' ? 'active' : '' }}" onclick="if(window.innerWidth<=768){document.getElementById('sidebar').classList.remove('active');}">
                <i class="fas fa-clipboard-check"></i>
                <span>Evaluation Monitoring</span>
            </a>
            <a href="{{ route('guidance.teacher-performance') }}" class="menu-item {{ request()->is('guidance/teacher-performance') || $navSection === 'teacher-performance' ? 'active' : '' }}" onclick="if(window.innerWidth<=768){document.getElementById('sidebar').classList.remove('active');}">
                <i class="fas fa-chart-bar"></i>
                <span>Teacher Performance Summary</span>
            </a>
            <a href="{{ route('guidance.dashboard', ['section' => 'questions']) }}" class="menu-item {{ $navSection === 'questions' ? 'active' : '' }}" onclick="if(window.innerWidth<=768){document.getElementById('sidebar').classList.remove('active');}">
                <i class="fas fa-question-circle"></i>
                <span>Manage Questions</span>
            </a>
        </nav>
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h1 id="page-title">{{ $pageTitle }}</h1>
            <div class="user-info">
                <div class="user-avatar"><i class="fas fa-user"></i></div>
                <div>
                    <div style="font-weight: 600; color: #333;">Guidance</div>
                    <div style="font-size: 12px; color: #888;">Counselor</div>
                </div>
            </div>
        </div>

        <div class="content-wrapper">
            @if(session('status'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('status') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error"><i class="fas fa-exclamation-triangle"></i> {{ session('error') }}</div>
            @endif

            @include('partials.evaluation-timer')

            <!-- Overview Section -->
            <div id="overview" class="content-section {{ $navSection === 'overview' ? 'active' : '' }}">
                <section class="features">
                    <div class="feature-grid">
                        <div class="feature-box">
                            <h3>Total Evaluations</h3>
                            <p>{{ $evaluationsCount }}</p>
                        </div>
                        <div class="feature-box">
                            <h3>Total Teachers</h3>
                            <p>{{ $teachersCount }}</p>
                        </div>
                        <div class="feature-box">
                            <h3>Average Rating</h3>
                            <p>{{ number_format($averageRating, 2) }} <span style="font-size: 16px; color: #888;">/ 5.0</span></p>
                        </div>
                        <div class="feature-box">
                            <h3>Active Students</h3>
                            <p>{{ $activeStudentsCount }}</p>
                        </div>
                        <div class="feature-box">
                            <h3>Total Questions</h3>
                            <p>{{ $questionsCount }}</p>
                        </div>
                    </div>

                    <div class="table-container" style="margin-top: 20px; padding: 16px;">
                        <h3 style="margin-bottom: 10px; color: #333;">Workflow Handoff</h3>
                        <p style="margin: 0 0 10px; color: #555;">
                            Active students with submissions: <strong>{{ $studentsWithSubmissionsCount }}</strong> / <strong>{{ $activeStudentsCount }}</strong>
                            @if(($studentsPendingSubmissionCount ?? 0) > 0)
                                <span style="color: #c62828;">({{ $studentsPendingSubmissionCount }} pending)</span>
                            @endif
                        </p>
                        <p style="margin: 0 0 14px; color: #555;">
                            Status:
                            @if($resultsForwardedToAdmin)
                                <strong style="color:#2e7d32;">Forwarded to Admin</strong>
                            @else
                                <strong style="color:#c62828;">Not forwarded yet</strong>
                            @endif
                        </p>
                        <form method="POST" action="{{ route('guidance.evaluations.forward-admin') }}">
                            @csrf
                            <button type="submit" class="btn" {{ ($canForwardToAdminAfterDeadline ?? false) ? '' : 'disabled' }}>
                                <i class="fas fa-share"></i> Forward Evaluation Results to Admin
                            </button>
                        </form>
                        @if(!($canForwardToAdminAfterDeadline ?? false))
                            <p style="margin: 8px 0 0; color:#888; font-size: 13px;">
                                Forwarding is available after the evaluation end date
                                @if(!empty($evaluationEndDate))
                                    ({{ $evaluationEndDate->format('M d, Y') }})
                                @endif.
                            </p>
                        @endif
                    </div>

                    <h2 style="margin-top: 40px; font-size: 20px; font-weight: 600;">Evaluation participation (anonymous)</h2>
                    <p style="color: #666; margin-bottom: 12px; font-size: 14px;">Counts of distinct students who submitted at least one evaluation, grouped by department (course) and year level. Individual responses are not linked to student names.</p>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Department (Course)</th>
                                    <th>Year level</th>
                                    <th style="text-align:center;">Students who evaluated</th>
                                    <th style="text-align:center;">Submitted evaluations</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($evaluationParticipationSummary as $row)
                                    <tr>
                                        <td><strong>{{ $row['course_code'] }}</strong> — {{ $row['course_name'] }}</td>
                                        <td>{{ $row['year_level_label'] }}</td>
                                        <td style="text-align:center;">{{ $row['distinct_student_evaluators'] }}</td>
                                        <td style="text-align:center;">{{ $row['submitted_evaluation_count'] }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" style="text-align:center; color:#999;">No submitted evaluation data yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <!-- Students List Section -->
            <div id="students" class="content-section {{ $navSection === 'students' ? 'active' : '' }}">
                <h2 style="margin-bottom: 20px; color: #333; font-size: 20px;">Students List</h2>
                @php
                    $studentsByCourse = $students->getCollection()->groupBy(function($student) {
                        if ($student->course) {
                            return $student->course->code . ' - ' . $student->course->name;
                        }

                        // Fallback: infer department from enrolled subjects when primary course_id is null.
                        $subjectCourse = $student->subjects
                            ->map(function ($subject) {
                                return $subject->course ?? null;
                            })
                            ->filter()
                            ->first();

                        if ($subjectCourse) {
                            return $subjectCourse->code . ' - ' . $subjectCourse->name;
                        }

                        return 'UNASSIGNED - No Course';
                    })->sortKeys();
                @endphp

                <div class="course-accordion">
                    @forelse($studentsByCourse as $courseLabel => $courseStudents)
                        <div class="course-group {{ $loop->first ? 'open' : '' }}">
                            <button type="button" class="course-toggle" onclick="toggleCourseGroup(this)">
                                <span class="course-title">
                                    <i class="fas fa-book"></i>
                                    {{ $courseLabel }}
                                    <span class="course-meta">{{ $courseStudents->count() }} student(s)</span>
                                </span>
                                <i class="fas fa-chevron-down course-chevron"></i>
                            </button>
                            <div class="course-content">
                                <div class="table-container" style="margin-top: 0;">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>School ID</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Year Level</th>
                                                <th>Subjects</th>
                                                <th style="text-align:center;">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($courseStudents as $student)
                                                <tr>
                                                    <td><strong>{{ '2026' . $student->id }}</strong></td>
                                                    <td><strong>{{ $student->name }}</strong></td>
                                                    <td>{{ $student->email }}</td>
                                                    <td>
                                                        @if($student->year_level)
                                                            {{ $student->year_level }}{{ $student->year_level == 1 ? 'st' : ($student->year_level == 2 ? 'nd' : ($student->year_level == 3 ? 'rd' : 'th')) }} Year
                                                        @else
                                                            N/A
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @php
                                                            $subjectsData = $student->subjects->map(function($subject) {
                                                                return [
                                                                    'code' => $subject->code,
                                                                    'name' => $subject->name,
                                                                    'semester' => $subject->pivot->semester ?? 'N/A',
                                                                    'instructor' => $subject->teacher ? $subject->teacher->name : 'No instructor assigned'
                                                                ];
                                                            })->toArray();
                                                        @endphp
                                                        <button class="btn btn-small" type="button" onclick="viewStudentSubjects({{ $student->id }}, @json($student->name), @json($subjectsData))">
                                                            <i class="fas fa-book"></i> {{ $student->subjects->count() }} Subjects
                                                        </button>
                                                    </td>
                                                    <td style="text-align:center;">
                                                        <span class="status-badge {{ $student->active ?? true ? 'active' : 'inactive' }}">
                                                            {{ ($student->active ?? true) ? 'Active' : 'Inactive' }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="table-container" style="padding: 20px; color: #777;">
                            No students found.
                        </div>
                    @endforelse
                </div>
                @if(method_exists($students, 'links'))
                    <div style="margin-top: 12px;">{{ $students->appends(array_merge(request()->query(), ['section' => 'students']))->links() }}</div>
                @endif
            </div>

            <!-- Evaluation Monitoring Section -->
            <div id="evaluation-monitoring" class="content-section {{ $navSection === 'evaluation-monitoring' ? 'active' : '' }}">
                <h2 style="margin-bottom: 8px; color: #333; font-size: 20px;">Evaluation Monitoring</h2>
                <p style="color: #666; margin-bottom: 22px; font-size: 14px;">Share of <strong>active students</strong> in each department who have submitted at least one evaluation.</p>

                <div class="table-container" style="margin: 0 0 16px; padding: 16px;">
                    <h3 style="margin: 0 0 10px; color: #333;">Guidance Handoff</h3>
                    <p style="margin: 0 0 10px; color: #555;">
                        Active students with submissions:
                        <strong>{{ $studentsWithSubmissionsCount }}</strong> / <strong>{{ $activeStudentsCount }}</strong>
                        @if(($studentsPendingSubmissionCount ?? 0) > 0)
                            <span style="color: #c62828;">({{ $studentsPendingSubmissionCount }} pending)</span>
                        @endif
                    </p>
                    <p style="margin: 0 0 12px; color: #555;">
                        Status:
                        @if($resultsForwardedToAdmin)
                            <strong style="color:#2e7d32;">Forwarded to Admin</strong>
                        @elseif(!($canForwardToAdminAfterDeadline ?? false))
                            <strong style="color:#c62828;">Not ready to forward</strong>
                        @else
                            <strong style="color:#ef6c00;">Ready to forward</strong>
                        @endif
                    </p>

                    @if(!$resultsForwardedToAdmin && ($canForwardToAdminAfterDeadline ?? false) && ($evaluationsCount ?? 0) > 0)
                        <form method="POST" action="{{ route('guidance.evaluations.forward-admin') }}">
                            @csrf
                            <button type="submit" class="btn">
                                <i class="fas fa-share"></i> Forward Evaluation Results to Admin
                            </button>
                        </form>
                    @elseif(!$resultsForwardedToAdmin)
                        <p style="margin: 0; color:#888; font-size: 13px;">
                            Forward button appears once the evaluation end date is reached
                            @if(!empty($evaluationEndDate))
                                ({{ $evaluationEndDate->format('M d, Y') }})
                            @endif.
                        </p>
                    @endif
                </div>

                @include('partials.evaluation-monitoring-by-department')
            </div>

            <!-- Teacher Performance Summary -->
            <div id="teacher-performance" class="content-section {{ $navSection === 'teacher-performance' ? 'active' : '' }}">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 14px; flex-wrap: wrap; margin-bottom: 14px;">
                    <div style="flex: 1; min-width: 200px;">
                        <h2 style="margin: 0 0 8px; color: #333; font-size: 20px;">Teacher Performance Summary</h2>
                        <p style="color: #666; margin: 0; font-size: 14px;">
                            Sort the table or open teacher details. Use <strong>Forward All Results to Admin</strong> once to flag every evaluation row for admin (no duplicates; student identities are never shown).
                            @if(!($canForwardToAdminAfterDeadline ?? false))
                                Forwarding unlocks after the evaluation end date
                                @if(!empty($evaluationEndDate))
                                    ({{ $evaluationEndDate->format('M d, Y') }})
                                @endif.
                            @endif
                        </p>
                    </div>
                    <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 8px;">
                        <form method="GET" action="{{ route('guidance.teacher-performance') }}" style="display:flex; gap:8px; align-items:center;">
                            <label for="cycleFilter" style="font-size:12px; color:#666;">Cycle</label>
                            <select id="cycleFilter" name="cycle_id" onchange="this.form.submit()" style="padding: 7px 10px; border: 1px solid #ddd; border-radius: 8px; background:#fff;">
                                @foreach(($availableCycles ?? collect()) as $cycle)
                                    @php
                                        $label = trim(($cycle->semester ?: 'Semester') . ' ' . ($cycle->school_year ?: ''));
                                    @endphp
                                    <option value="{{ $cycle->id }}" {{ (int)($selectedCycleId ?? 0) === (int)$cycle->id ? 'selected' : '' }}>
                                        {{ $label }} @if($cycle->is_active) (Active) @endif
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="section" value="teacher-performance">
                        </form>
                        @if($resultsForwardedToAdmin)
                            <span style="display:inline-block; padding:6px 12px; border-radius:20px; font-size:13px; font-weight:600; background:#e8f5e9; color:#2e7d32;">Forwarded ✔</span>
                        @else
                            <span style="display:inline-block; padding:6px 12px; border-radius:20px; font-size:13px; font-weight:600; background:#fff3e0; color:#e65100;">Not forwarded</span>
                        @endif
                        @if(auth()->user()->role === 'guidance')
                            @php
                                $forwardAllDisabled = $resultsForwardedToAdmin || ! ($canForwardToAdminAfterDeadline ?? false);
                            @endphp
                            <button type="button"
                                    onclick="forwardAllToAdmin()"
                                    id="forwardBtn"
                                    class="btn btn-primary"
                                    style="white-space: nowrap;"
                                    @if($forwardAllDisabled) disabled @endif>
                                {{ $resultsForwardedToAdmin ? 'Forwarded' : 'Forward All Results to Admin' }}
                            </button>
                        @endif
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
                    <div class="filter-group" style="margin: 0;">
                        <select id="sortBy" onchange="sortTable()" style="padding: 10px 15px; border-radius: 8px; border: 1px solid #ddd;">
                            <option value="name">Sort by Name</option>
                            <option value="rating">Sort by Rating</option>
                            <option value="evaluations">Sort by Evaluations</option>
                        </select>
                    </div>
                </div>

                <div class="table-container">
                    <table id="teacherTable">
                        <thead>
                            <tr>
                                <th>Teacher Name</th>
                                <th>Email</th>
                                <th style="text-align:center;">Evaluations</th>
                                <th style="text-align:center;">Average Rating</th>
                                <th>Rating Distribution</th>
                                <th style="text-align:center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($teacherStats as $stat)
                                <tr>
                                    <td><strong>{{ $stat['name'] }}</strong></td>
                                    <td>{{ $stat['email'] }}</td>
                                    <td style="text-align:center;">
                                        <span style="background: #f0f0f0; padding: 4px 10px; border-radius: 10px; font-weight: 600;">{{ $stat['evaluation_count'] }}</span>
                                    </td>
                                    <td style="text-align:center;">
                                        <strong style="color: {{ $stat['average_rating'] >= 4 ? '#800020' : ($stat['average_rating'] >= 3 ? '#f57c00' : '#d32f2f') }}; font-size: 16px;">
                                            {{ number_format($stat['average_rating'], 2) }}
                                        </strong>
                                    </td>
                                    <td style="width: 200px;">
                                        <div class="rating-bar">
                                            <div class="rating-fill" style="width: {{ ($stat['average_rating'] / 5) * 100 }}%;"></div>
                                        </div>
                                    </td>
                                    <td style="text-align:center;">
                                        <button type="button" class="btn btn-small" onclick="viewTeacherDetails({{ $stat['teacher_id'] }})">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if(method_exists($teacherStats, 'links'))
                    <div style="margin-top: 12px;">{{ $teacherStats->appends(array_merge(request()->query(), ['section' => $navSection]))->links() }}</div>
                @endif
            </div>

            <!-- Questions Section -->
            <div id="questions" class="content-section {{ $navSection === 'questions' ? 'active' : '' }}">
                @php
                    $questionLimit = 10;
                    $currentQuestionCount = $allQuestions->total();
                    $questionLimitReached = $currentQuestionCount >= $questionLimit;
                @endphp
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2 style="margin: 0; color: #333; font-size: 20px;">Question Management</h2>
                    <button class="btn" type="button" onclick="showModal('addQuestionModal')" {{ $questionLimitReached ? 'disabled' : '' }} title="{{ $questionLimitReached ? 'Question limit reached (10/10)' : 'Add new question' }}">
                        <i class="fas fa-plus"></i> Add Question
                    </button>
                </div>
                @if($questionLimitReached)
                    <div class="alert alert-error" style="margin-top: -8px;">
                        <i class="fas fa-exclamation-circle"></i>
                        Question limit reached ({{ $currentQuestionCount }}/{{ $questionLimit }}). Delete a question to add a new one.
                    </div>
                @endif
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Question Text</th>
                                <th style="text-align:center;">Status</th>
                                <th style="text-align:center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allQuestions as $question)
                            <tr>
                                <td>{{ $question->text }}</td>
                                <td style="text-align:center;">
                                    <span class="status-badge {{ $question->active ? 'active' : 'inactive' }}">
                                        {{ $question->active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td style="text-align:center;">
                                    <button class="btn btn-small btn-icon" type="button" onclick="editQuestion({{ $question->id }}, @js($question->text), {{ $question->active ? 'true' : 'false' }})" title="Edit question">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-small btn-icon" type="button" onclick="toggleQuestionStatus({{ $question->id }})" style="background: {{ $question->active ? '#ff9800' : '#4caf50' }};" title="{{ $question->active ? 'Set as inactive' : 'Set as active' }}">
                                        <i class="fas fa-{{ $question->active ? 'toggle-on' : 'toggle-off' }}"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if(method_exists($allQuestions, 'links'))
                    <div style="margin-top: 12px;">{{ $allQuestions->appends(array_merge(request()->query(), ['section' => 'questions']))->links() }}</div>
                @endif
                <div style="margin-top: 12px; display:flex; justify-content:flex-end;">
                    @php $pendingCount = ($allQuestions ?? collect())->where('approved', false)->count(); @endphp
                    @if($pendingCount > 0)
                        <form method="POST" action="{{ route('guidance.questions.forward-all') }}">
                            @csrf
                            <button class="btn" style="background:#6c63ff;">
                                <i class="fas fa-paper-plane" style="margin-right:6px;"></i>Submit to Admin
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Teacher Details Modal -->
    <div id="teacherDetailsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-user-tie"></i> Teacher Details</h2>
                <span class="close" onclick="closeModal('teacherDetailsModal')">&times;</span>
            </div>
            <div class="modal-body">
                <div id="teacherDetailsContent"></div>
            </div>
        </div>
    </div>

    <!-- Evaluation Details Modal -->
    <div id="evaluationDetailsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-file-alt"></i> Evaluation Details</h2>
                <span class="close" onclick="closeModal('evaluationDetailsModal')">&times;</span>
            </div>
            <div class="modal-body">
                <div id="evaluationDetailsContent"></div>
            </div>
        </div>
    </div>

    <!-- Add Question Modal -->
    <div id="addQuestionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-plus-circle"></i> Add New Question</h2>
                <span class="close" onclick="closeModal('addQuestionModal')">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('guidance.questions.store') }}">
                    @csrf
                    <div class="form-group">
                        <label>Question Text:</label>
                        <textarea name="text" rows="3" required placeholder="Enter the evaluation question here..." {{ $questionLimitReached ? 'disabled' : '' }}></textarea>
                    </div>
                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                            <input type="checkbox" name="active" value="1" checked style="width: auto;" {{ $questionLimitReached ? 'disabled' : '' }}> Active
                        </label>
                    </div>
                    <button type="submit" class="btn" style="width: 100%; padding: 12px;" {{ $questionLimitReached ? 'disabled' : '' }}>
                        <i class="fas fa-check"></i> {{ $questionLimitReached ? 'Question Limit Reached' : 'Create Question' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Question Modal -->
    <div id="editQuestionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-edit"></i> Edit Question</h2>
                <span class="close" onclick="closeModal('editQuestionModal')">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" id="editQuestionForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_question_id">
                    <div class="form-group">
                        <label>Question Text:</label>
                        <textarea id="edit_question_text" name="text" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                            <input type="checkbox" id="edit_question_active" name="active" value="1" style="width: auto;"> Active
                        </label>
                    </div>
                    <button type="submit" class="btn" style="width: 100%; padding: 12px;">
                        <i class="fas fa-save"></i> Update Question
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Student Subjects Modal -->
    <div id="studentSubjectsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-book-open"></i> Student Subjects</h2>
                <span class="close" onclick="closeModal('studentSubjectsModal')">&times;</span>
            </div>
            <div class="modal-body">
                <div id="studentSubjectsContent"></div>
            </div>
        </div>
    </div>

<script>
function showModal(modalId) {
    document.getElementById(modalId).style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function viewTeacherDetails(teacherId) {
    const cycleId = document.getElementById('cycleFilter') ? document.getElementById('cycleFilter').value : '';
    const cycleQuery = cycleId ? ('?cycle_id=' + encodeURIComponent(String(cycleId))) : '';
    fetch('/guidance/teacher/' + teacherId + '/details' + cycleQuery)
        .then(response => response.json())
        .then(data => {
            const escapeHtml = (value) => String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');

            let html = '<div class="stats-box">';
            html += '<h3 style="margin-bottom: 10px;">' + data.name + '</h3>';
            html += '<p style="margin: 5px 0;"><i class="fas fa-envelope" style="color: #800020; width: 20px;"></i> ' + data.email + '</p>';
            html += '<p style="margin: 5px 0;"><i class="fas fa-chart-bar" style="color: #800020; width: 20px;"></i> Total Evaluations: <strong>' + data.evaluation_count + '</strong></p>';
            html += '<p style="margin: 5px 0;"><i class="fas fa-star" style="color: #800020; width: 20px;"></i> Average Rating: <strong>' + data.average_rating.toFixed(2) + ' / 5.0</strong></p>';
            html += '</div>';
            
            html += '<h3 style="margin-top: 20px; font-size: 16px;">Question Breakdown</h3>';
            html += '<table style="width:100%; margin-top:10px; border-radius: 8px; overflow: hidden;">';
            html += '<thead><tr><th>Question</th><th style="text-align:center;">Average</th></tr></thead>';
            html += '<tbody>';
            
            data.question_averages.forEach(q => {
                html += '<tr>';
                html += '<td style="border-bottom: 1px solid #eee;">' + q.question + '</td>';
                html += '<td style="text-align:center; border-bottom: 1px solid #eee;"><strong>' + q.average.toFixed(2) + '</strong></td>';
                html += '</tr>';
            });
            
            html += '</tbody></table>';
            
            if (typeof data.comments_count === 'number' && data.comments_count > 0) {
                html += '<p style="margin-top:16px; font-size:0.9em; color:#666;"><i class="fas fa-user-shield"></i> ' + data.comments_count + ' evaluation(s) include written comments. Comments are shown anonymously below.</p>';
            }
            if (Array.isArray(data.recent_comments) && data.recent_comments.length > 0) {
                html += '<div style="margin-top: 18px; padding: 14px; border-radius: 10px; background: #fff9e6; border: 1px solid #ffe082;">';
                html += '<h4 style="margin: 0 0 10px; font-size: 15px; color: #800020;"><i class="fas fa-comments"></i> Anonymous Written Comments</h4>';
                html += '<div style="display: flex; align-items: center; gap: 10px; margin-top: 8px;">';
                html += '<button type="button" onclick="guidancePrevComment()" aria-label="Previous comment" style="width: 34px; height: 34px; border: none; border-radius: 50%; background: #800020; color: white; cursor: pointer; font-size: 16px; display: inline-flex; align-items: center; justify-content: center;">&#8592;</button>';
                html += '<div id="guidanceCommentSlide" style="flex: 1; background: #fff; border: 1px solid #eee; border-radius: 8px; padding: 12px; min-height: 92px; transition: opacity 0.25s ease;">';
                html += '<div id="guidanceCommentText" style="color: #555; line-height: 1.5; margin-bottom: 8px;"></div>';
                html += '<div id="guidanceCommentDate" style="font-size: 12px; color: #888;"></div>';
                html += '<div style="margin-top: 6px; font-size: 12px; color: #666;"><i class="fas fa-user-shield"></i> Anonymous student</div>';
                html += '</div>';
                html += '<button type="button" onclick="guidanceNextComment()" aria-label="Next comment" style="width: 34px; height: 34px; border: none; border-radius: 50%; background: #800020; color: white; cursor: pointer; font-size: 16px; display: inline-flex; align-items: center; justify-content: center;">&#8594;</button>';
                html += '</div>';
                html += '<div id="guidanceCommentIndicator" style="margin-top: 8px; font-size: 12px; color: #777; text-align: center;"></div>';
                html += '<p style="margin: 8px 0 0; font-size: 12px; color: #666;"><i class="fas fa-user-shield"></i> Student names remain hidden.</p>';
                html += '</div>';
            } else if (typeof data.comments_count === 'number' && data.comments_count > 0) {
                html += '<p style="margin-top:12px; font-size:0.9em; color:#666;"><i class="fas fa-user-shield"></i> Comments are available but could not be loaded.</p>';
            }
            
            document.getElementById('teacherDetailsContent').innerHTML = html;
            if (Array.isArray(data.recent_comments) && data.recent_comments.length > 0) {
                window.guidanceCommentCarousel.items = data.recent_comments.map(item => ({
                    comment: String(item.comment ?? ''),
                    submitted_at: item.submitted_at ? String(item.submitted_at) : ''
                }));
                window.guidanceCommentCarousel.currentIndex = 0;
                guidanceRenderComment();
            } else {
                window.guidanceCommentCarousel.items = [];
                window.guidanceCommentCarousel.currentIndex = 0;
            }
            showModal('teacherDetailsModal');
        })
        .catch(error => {
            AppNotify.error('Error loading teacher details');
            console.error(error);
        });
}

function viewEvaluationDetails(evaluationId) {
    const cycleId = document.getElementById('cycleFilter') ? document.getElementById('cycleFilter').value : '';
    const cycleQuery = cycleId ? ('?cycle_id=' + encodeURIComponent(String(cycleId))) : '';
    fetch('/guidance/evaluation/' + evaluationId + '/details' + cycleQuery)
        .then(response => response.json())
        .then(data => {
            let html = '<div class="stats-box">';
            html += '<p><strong>Evaluator:</strong> ' + (data.student || 'Anonymous') + '</p>';
            html += '<p><strong>Teacher:</strong> ' + data.teacher + '</p>';
            html += '<p><strong>Submitted:</strong> ' + data.submitted_at + '</p>';
            html += '</div>';
            html += '<h3 style="margin-top: 20px; font-size: 16px;">Answers</h3>';
            html += '<ul style="list-style: none; padding: 0;">';
            data.answers.forEach(answer => {
                html += '<li style="background: white; border: 1px solid #eee; padding: 12px; margin-bottom: 8px; border-radius: 8px;">';
                html += '<strong style="display:block; color:#555; margin-bottom:5px;">Q: ' + answer.question + '</strong>';
                html += '<span style="color: #800020; font-weight: bold;">A: ' + answer.answer + '</span>';
                html += '</li>';
            });
            html += '</ul>';
            if (data.comments) {
                html += '<div style="margin-top: 20px; padding: 15px; background: #fff3e0; border-radius: 8px;">';
                html += '<strong style="display:block; margin-bottom:5px;">Additional Comments:</strong>';
                html += '<p style="font-style: italic;">"' + data.comments + '"</p>';
                html += '</div>';
            } else {
                html += '<p style="margin-top:12px; font-size:0.9em; color:#666;"><i class="fas fa-user-shield"></i> Free-text comments are not shown to protect student anonymity.</p>';
            }
            document.getElementById('evaluationDetailsContent').innerHTML = html;
            showModal('evaluationDetailsModal');
        })
        .catch(error => {
            AppNotify.error('Error loading evaluation details');
            console.error(error);
        });
}

function viewStudentSubjects(studentId, studentName, subjects) {
    let html = '<div class="stats-box">';
    html += '<h3 style="margin-bottom: 5px;">' + studentName + '</h3>';
    html += '<p>Total Enrolled Subjects: <strong>' + subjects.length + '</strong></p>';
    html += '</div>';
    
    if (subjects.length > 0) {
        html += '<div class="table-container" style="margin-top: 15px; box-shadow: none;">';
        html += '<table>';
        html += '<thead><tr><th>Code</th><th>Subject Name</th><th>Instructor</th><th>Semester</th></tr></thead>';
        html += '<tbody>';
        
        subjects.forEach(subject => {
            html += '<tr>';
            html += '<td><strong>' + (subject.code || 'N/A') + '</strong></td>';
            html += '<td>' + (subject.name || 'N/A') + '</td>';
            html += '<td>' + (subject.instructor || 'No instructor assigned') + '</td>';
            html += '<td>' + (subject.semester || 'N/A') + '</td>';
            html += '</tr>';
        });
        
        html += '</tbody></table></div>';
    } else {
        html += '<p style="color: #999; text-align: center; margin-top: 20px;">No subjects assigned.</p>';
    }
    
    document.getElementById('studentSubjectsContent').innerHTML = html;
    showModal('studentSubjectsModal');
}

function forwardAllToAdmin() {
    Swal.fire({
        title: 'Are you sure?',
        text: 'You are about to forward ALL evaluation results to admin.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, forward it!'
    }).then(function (result) {
        if (!result.isConfirmed) {
            return;
        }

        const token = document.querySelector('meta[name="csrf-token"]');
        if (!token || !token.getAttribute('content')) {
            Swal.fire('Error!', 'Missing CSRF token.', 'error');
            return;
        }

        const btn = document.getElementById('forwardBtn');
        if (btn) {
            btn.disabled = true;
        }

        fetch('{{ route('guidance.forward-all') }}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token.getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(function (res) {
                return res.json().then(function (body) {
                    return { ok: res.ok, body: body };
                });
            })
            .then(function (ref) {
                if (ref.ok && ref.body && ref.body.success) {
                    Swal.fire('Forwarded!', 'All evaluation results have been sent to admin.', 'success');
                    if (btn) {
                        btn.disabled = true;
                        btn.innerText = 'Forwarded';
                    }
                    return;
                }

                if (btn) {
                    btn.disabled = false;
                }
                const msg = (ref.body && ref.body.message) ? ref.body.message : 'Something went wrong while forwarding.';
                Swal.fire('Error!', msg, 'error');
            })
            .catch(function () {
                if (btn) {
                    btn.disabled = false;
                }
                Swal.fire('Error!', 'Something went wrong while forwarding.', 'error');
            });
    });
}

function sortTable() {
    const sortSelect = document.getElementById('sortBy');
    const table = document.getElementById('teacherTable');
    if (!sortSelect || !table) {
        return;
    }
    const sortBy = sortSelect.value;
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        let aVal, bVal;
        
        if (sortBy === 'name') {
            aVal = a.cells[0].textContent.toLowerCase();
            bVal = b.cells[0].textContent.toLowerCase();
            return aVal.localeCompare(bVal);
        } else if (sortBy === 'rating') {
            aVal = parseFloat(a.cells[3].textContent);
            bVal = parseFloat(b.cells[3].textContent);
            return bVal - aVal;
        } else if (sortBy === 'evaluations') {
            aVal = parseInt(a.cells[2].textContent);
            bVal = parseInt(b.cells[2].textContent);
            return bVal - aVal;
        }
    });
    
    rows.forEach(row => tbody.appendChild(row));
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('active');
}

window.guidanceCommentCarousel = {
    items: [],
    currentIndex: 0,
};

function guidanceRenderComment() {
    const carousel = window.guidanceCommentCarousel;
    if (!carousel || !Array.isArray(carousel.items) || carousel.items.length === 0) {
        return;
    }

    const textEl = document.getElementById('guidanceCommentText');
    const dateEl = document.getElementById('guidanceCommentDate');
    const indicatorEl = document.getElementById('guidanceCommentIndicator');
    const slideEl = document.getElementById('guidanceCommentSlide');
    if (!textEl || !dateEl || !indicatorEl || !slideEl) {
        return;
    }

    const item = carousel.items[carousel.currentIndex];
    slideEl.style.opacity = '0';
    setTimeout(function () {
        textEl.textContent = '"' + item.comment + '"';
        dateEl.textContent = item.submitted_at ? ('Submitted: ' + item.submitted_at) : 'Submitted: N/A';
        indicatorEl.textContent = (carousel.currentIndex + 1) + ' / ' + carousel.items.length;
        slideEl.style.opacity = '1';
    }, 120);
}

function guidanceNextComment() {
    const carousel = window.guidanceCommentCarousel;
    if (!carousel || !Array.isArray(carousel.items) || carousel.items.length === 0) {
        return;
    }

    carousel.currentIndex = (carousel.currentIndex + 1) % carousel.items.length;
    guidanceRenderComment();
}

function guidancePrevComment() {
    const carousel = window.guidanceCommentCarousel;
    if (!carousel || !Array.isArray(carousel.items) || carousel.items.length === 0) {
        return;
    }

    carousel.currentIndex = (carousel.currentIndex - 1 + carousel.items.length) % carousel.items.length;
    guidanceRenderComment();
}

function toggleCourseGroup(button) {
    const group = button.closest('.course-group');
    if (!group) {
        return;
    }

    group.classList.toggle('open');
}

function editQuestion(id, text, active) {
    document.getElementById('edit_question_id').value = id;
    document.getElementById('edit_question_text').value = text;
    document.getElementById('edit_question_active').checked = active;
    document.getElementById('editQuestionForm').action = '/guidance/questions/' + id;
    showModal('editQuestionModal');
}

function toggleQuestionStatus(questionId) {
    appConfirm({
        title: 'Change question status?',
        text: 'Are you sure you want to change this question\'s status?',
        confirmButtonText: 'Yes, change it'
    }).then(function (result) {
        if (!result.isConfirmed) return;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/guidance/questions/' + questionId + '/toggle';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        document.body.appendChild(form);
        form.submit();
    });
}

function deleteQuestion(questionId) {
    appConfirm({
        title: 'Delete question?',
        text: 'Are you sure you want to delete this question? This action cannot be undone.',
        confirmButtonText: 'Yes, delete'
    }).then(function (result) {
        if (!result.isConfirmed) return;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/guidance/questions/' + questionId;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        document.body.appendChild(form);
        form.submit();
    });
}
</script>
</body>
</html>