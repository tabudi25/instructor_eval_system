<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/evaluate.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7fa;
            color: #333;
            min-height: 100vh;
        }

        /* Sidebar Styles */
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
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h2 {
            font-size: 22px;
            font-weight: 600;
            color: white;
            margin: 0;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            cursor: pointer;
        }

        .menu-item:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: white;
        }

        .menu-item.active {
            background: rgba(255,255,255,0.15);
            color: white;
            border-left-color: white;
            font-weight: 600;
        }

        .menu-item i {
            width: 24px;
            margin-right: 12px;
            font-size: 18px;
        }

        .menu-item span {
            flex: 1;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .logout-btn {
            width: 100%;
            padding: 12px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 8px;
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

        /* Main Content Area */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .topbar {
            background: white;
            padding: 20px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h1 {
            font-size: 24px;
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
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #800020;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .content-wrapper {
            padding: 30px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }

        .feature-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .feature-box h3 {
            color: #800020;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .feature-box p {
            color: #666;
            font-size: 16px;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #800020;
            color: white;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .btn-small {
            padding: 5px 10px;
            margin: 0 2px;
            font-size: 14px;
        }
        .stats-box {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 20px;
            border-radius: 5px;
            width: 90%;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
        }
        .close {
            font-size: 28px;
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
        .rating-bar {
            background: #e0e0e0;
            height: 20px;
            border-radius: 10px;
            overflow: hidden;
            margin: 5px 0;
        }
        .rating-fill {
            background: #800020;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 12px;
        }
        .filter-group {
            margin: 20px 0;
        }
        .filter-group select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-right: 10px;
        }
        .tabs {
            display: flex;
            gap: 10px;
            margin: 20px 0;
            border-bottom: 2px solid #ddd;
        }
        .tab {
            padding: 10px 20px;
            background: #f0f0f0;
            border: none;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px 5px 0 0;
        }
        .tab.active {
            background: #800020;
            color: white;
        }
        .content-section {
            display: none;
            animation: fadeIn 0.3s ease;
        }
        .content-section.active {
            display: block;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .btn {
            padding: 10px 20px;
            background: #800020;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn:hover {
            background: #a00028;
        }
        .btn-danger {
            background: #f44336;
        }
        .btn-danger:hover {
            background: #da190b;
        }
        .form-group {
            margin: 15px 0;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .modal-header {
            background: linear-gradient(135deg, #800020 0%, #5a0015 100%);
            color: white;
            padding: 25px 30px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .modal-body {
            padding: 30px;
        }
        .alert {
            padding: 15px;
            margin: 15px 0;
            border-radius: 4px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
            border-radius: 8px;
            cursor: pointer;
            font-size: 20px;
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
        }
    </style>
</head>
<body>
    @include('partials.sweetalert')
    <button class="menu-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-briefcase"></i> HR Dashboard</h2>
        </div>
        <nav class="sidebar-menu">
            <a href="#" class="menu-item active" data-section="overview" onclick="showSection('overview', this); return false;">
                <i class="fas fa-chart-line"></i>
                <span>Overview</span>
            </a>
            <a href="#" class="menu-item" data-section="students" onclick="showSection('students', this); return false;">
                <i class="fas fa-user-graduate"></i>
                <span>Students List</span>
            </a>
            <a href="#" class="menu-item" data-section="questions" onclick="showSection('questions', this); return false;">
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
            <h1 id="page-title">Teacher Evaluation Overview</h1>
            <div class="user-info">
                <div class="user-avatar">{{ substr(Auth::user()->name, 0, 1) }}</div>
                <div>
                    <div style="font-weight: 600; color: #333;">{{ Auth::user()->name }}</div>
                    <div style="font-size: 12px; color: #666;">HR Manager</div>
                </div>
            </div>
        </div>

        <div class="content-wrapper">
            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @include('partials.evaluation-timer')

            <!-- Overview Section -->
            <div id="overview" class="content-section active">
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
            <p>{{ number_format($averageRating, 2) }} / 5.0</p>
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

    <h2 style="margin-top: 40px;">Teacher Performance Summary</h2>
    
    <div class="filter-group">
        <label>Filter by: </label>
        <select id="sortBy" onchange="sortTable()">
            <option value="name">Name</option>
            <option value="rating">Average Rating</option>
            <option value="evaluations">Number of Evaluations</option>
        </select>
    </div>

    <table id="teacherTable">
        <thead>
            <tr>
                <th>Teacher Name</th>
                <th>Email</th>
                <th>Evaluations Received</th>
                <th>Average Rating</th>
                <th>Rating Distribution</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teacherStats as $stat)
            <tr>
                <td>{{ $stat['name'] }}</td>
                <td>{{ $stat['email'] }}</td>
                <td>{{ $stat['evaluation_count'] }}</td>
                <td>
                    <strong style="color: {{ $stat['average_rating'] >= 4 ? '#800020' : ($stat['average_rating'] >= 3 ? 'orange' : 'red') }};">
                        {{ number_format($stat['average_rating'], 2) }} / 5.0
                    </strong>
                </td>
                <td>
                    <div class="rating-bar">
                        <div class="rating-fill" style="width: {{ ($stat['average_rating'] / 5) * 100 }}%;">
                            {{ round(($stat['average_rating'] / 5) * 100) }}%
                        </div>
                    </div>
                </td>
                <td>
                    <button class="btn btn-small" onclick="viewTeacherDetails({{ $stat['teacher_id'] }})">Update</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2 style="margin-top: 40px;">Evaluation participation (anonymous)</h2>
    <p style="color: #666; margin-bottom: 12px;">Distinct students who submitted evaluations, by department and year level. Individual responses are not linked to student names.</p>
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
            </section>
            </div>

            <!-- Students List Section -->
            <div id="students" class="content-section">
                <h2 style="margin-bottom: 20px; color: #333;">Students List</h2>
                <table style="margin-top: 20px;">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Year Level</th>
                            <th>Subjects</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                        @php
                            // Ensure course is loaded
                            if (!$student->relationLoaded('course') && $student->course_id) {
                                $student->load('course');
                            }
                            // Fallback: manually fetch course if relationship failed
                            if (!$student->course && $student->course_id) {
                                $student->course = \App\Models\Course::find($student->course_id);
                            }
                        @endphp
                        <tr>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>
                                @if($student->course)
                                    <strong>{{ $student->course->code }}</strong> - {{ $student->course->name }}
                                @elseif($student->course_id)
                                    @php
                                        $course = \App\Models\Course::find($student->course_id);
                                    @endphp
                                    @if($course)
                                        <strong>{{ $course->code }}</strong> - {{ $course->name }}
                                    @else
                                        <span style="color: #ff9800;">Course ID: {{ $student->course_id }} (Not Found)</span>
                                    @endif
                                @else
                                    <span style="color: #999; font-style: italic;">N/A</span>
                                @endif
                            </td>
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
                                <button class="btn btn-small" 
                                        onclick="viewStudentSubjects({{ $student->id }}, @json($student->name), @json($subjectsData))">
                                    <i class="fas fa-eye"></i> View Subjects ({{ $student->subjects->count() }})
                                </button>
                            </td>
                            <td>
                                <span class="status-badge {{ $student->active ?? true ? 'active' : 'inactive' }}">
                                    {{ ($student->active ?? true) ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Questions Section -->
            <div id="questions" class="content-section">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2 style="margin: 0; color: #333;">Question Management</h2>
                    <button class="btn" onclick="showModal('addQuestionModal')">
                        <i class="fas fa-plus"></i> Add New Question
                    </button>
                </div>
        
        <table style="margin-top: 20px;">
            <thead>
                <tr>
                    <th>Question Text</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($allQuestions as $question)
                <tr>
                    <td>{{ $question->text }}</td>
                    <td>
                        <span style="color: {{ $question->active ? '#800020' : 'red' }}; font-weight: bold;">
                            {{ $question->active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-small" onclick="editQuestion({{ $question->id }}, '{{ addslashes($question->text) }}', {{ $question->active ? 'true' : 'false' }})">Update</button>
                        <button class="btn btn-small" onclick="toggleQuestionStatus({{ $question->id }})" style="background: {{ $question->active ? '#ff9800' : '#4caf50' }};">
                            {{ $question->active ? 'Deactivate' : 'Activate' }}
                        </button>
                        <button class="btn btn-small btn-danger" onclick="deleteQuestion({{ $question->id }})">Delete</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
        </div>
    </div>

<!-- Teacher Details Modal -->
<div id="teacherDetailsModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('teacherDetailsModal')">&times;</span>
        <h2>Teacher Evaluation Details</h2>
        <div id="teacherDetailsContent"></div>
    </div>
</div>

<!-- Evaluation Details Modal -->
<div id="evaluationDetailsModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('evaluationDetailsModal')">&times;</span>
        <h2>Evaluation Details</h2>
        <div id="evaluationDetailsContent"></div>
    </div>
</div>

<!-- Add Question Modal -->
<div id="addQuestionModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-question-circle"></i> Add New Question</h2>
            <span class="close" onclick="closeModal('addQuestionModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form method="POST" action="{{ route('hr.questions.store') }}">
                @csrf
                <div class="form-group">
                    <label>Question Text:</label>
                    <textarea name="text" rows="3" required placeholder="Enter the evaluation question"></textarea>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="active" value="1" checked> Active
                    </label>
                </div>
                <button type="submit" class="btn" style="width: 100%;">
                    <i class="fas fa-plus"></i> Create Question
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
                    <label>
                        <input type="checkbox" id="edit_question_active" name="active" value="1"> Active
                    </label>
                </div>
                <button type="submit" class="btn" style="width: 100%;">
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
            <h2><i class="fas fa-book"></i> Student Subjects</h2>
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
    fetch('/hr/teacher/' + teacherId + '/details')
        .then(response => response.json())
        .then(data => {
            let html = '<div class="stats-box">';
            html += '<h3>' + data.name + '</h3>';
            html += '<p><strong>Email:</strong> ' + data.email + '</p>';
            html += '<p><strong>Total Evaluations:</strong> ' + data.evaluation_count + '</p>';
            html += '<p><strong>Average Rating:</strong> ' + data.average_rating.toFixed(2) + ' / 5.0</p>';
            html += '</div>';
            
            html += '<h3>Question-by-Question Breakdown:</h3>';
            html += '<table style="width:100%; margin-top:10px;">';
            html += '<thead><tr><th>Question</th><th>Average Rating</th></tr></thead>';
            html += '<tbody>';
            
            data.question_averages.forEach(q => {
                html += '<tr>';
                html += '<td>' + q.question + '</td>';
                html += '<td>' + q.average.toFixed(2) + ' / 5.0</td>';
                html += '</tr>';
            });
            
            html += '</tbody></table>';
            
            if (typeof data.comments_count === 'number' && data.comments_count > 0) {
                html += '<p style="margin-top:16px; font-size:0.9em; color:#666;"><i class="fas fa-user-shield"></i> ' + data.comments_count + ' evaluation(s) include written comments. Comment text is not shown here to protect student anonymity.</p>';
            }
            
            document.getElementById('teacherDetailsContent').innerHTML = html;
            showModal('teacherDetailsModal');
        })
        .catch(error => {
            AppNotify.error('Error loading teacher details');
            console.error(error);
        });
}

function viewEvaluationDetails(evaluationId) {
    fetch('/hr/evaluation/' + evaluationId + '/details')
        .then(response => response.json())
        .then(data => {
            let html = '<p><strong>Evaluator:</strong> ' + (data.student || 'Anonymous') + '</p>';
            html += '<p><strong>Teacher:</strong> ' + data.teacher + '</p>';
            html += '<p><strong>Submitted:</strong> ' + data.submitted_at + '</p>';
            html += '<h3>Answers:</h3>';
            html += '<ul>';
            data.answers.forEach(answer => {
                html += '<li><strong>Q:</strong> ' + answer.question + '<br><strong>A:</strong> ' + answer.answer + '</li>';
            });
            html += '</ul>';
            if (data.comments) {
                html += '<h3>Comments:</h3><p>' + data.comments + '</p>';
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
    html += '<h3>' + studentName + '</h3>';
    html += '<p><strong>Total Subjects:</strong> ' + subjects.length + '</p>';
    html += '</div>';
    
    if (subjects.length > 0) {
        html += '<h3 style="margin-top: 20px;">Subject List:</h3>';
        html += '<table style="width:100%; margin-top:10px; border-collapse: collapse;">';
        html += '<thead><tr style="background: #800020; color: white;"><th style="padding: 10px; text-align: left;">Subject Code</th><th style="padding: 10px; text-align: left;">Subject Name</th><th style="padding: 10px; text-align: left;">Instructor</th><th style="padding: 10px; text-align: left;">Semester</th></tr></thead>';
        html += '<tbody>';
        
        subjects.forEach(subject => {
            html += '<tr style="border-bottom: 1px solid #ddd;">';
            html += '<td style="padding: 10px;"><strong>' + (subject.code || 'N/A') + '</strong></td>';
            html += '<td style="padding: 10px;">' + (subject.name || 'N/A') + '</td>';
            html += '<td style="padding: 10px;"><strong style="color: #800020;">' + (subject.instructor || 'No instructor assigned') + '</strong></td>';
            html += '<td style="padding: 10px;">' + (subject.semester || 'N/A') + '</td>';
            html += '</tr>';
        });
        
        html += '</tbody></table>';
    } else {
        html += '<p style="color: #999; font-style: italic; margin-top: 20px;">No subjects assigned to this student.</p>';
    }
    
    document.getElementById('studentSubjectsContent').innerHTML = html;
    showModal('studentSubjectsModal');
}

function generateReport(teacherId) {
    window.location.href = '/hr/teacher/' + teacherId + '/report';
}

function sortTable() {
    const sortBy = document.getElementById('sortBy').value;
    const table = document.getElementById('teacherTable');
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

function showSection(sectionName, triggerEl = null) {
    const menuItems = document.querySelectorAll('.menu-item');
    const sections = document.querySelectorAll('.content-section');
    const pageTitle = document.getElementById('page-title');
    
    // Remove active class from all menu items and sections
    menuItems.forEach(item => item.classList.remove('active'));
    sections.forEach(section => section.classList.remove('active'));
    
    // Activate clicked menu item
    const clickedItem = triggerEl || (typeof event !== 'undefined' && event.target ? event.target.closest('.menu-item') : null);
    if (clickedItem) {
        clickedItem.classList.add('active');
    } else {
        menuItems.forEach(item => {
            if (item.getAttribute('data-section') === sectionName) {
                item.classList.add('active');
            }
        });
    }
    
    // Show the selected section
    const targetSection = document.getElementById(sectionName);
    if (targetSection) {
        targetSection.classList.add('active');
    }
    
    // Update page title
    const titles = {
        'overview': 'Teacher Evaluation Overview',
        'students': 'Students List',
        'questions': 'Question Management'
    };
    if (pageTitle && titles[sectionName]) {
        pageTitle.textContent = titles[sectionName];
    }

    const url = new URL(window.location.href);
    url.searchParams.set('section', sectionName);
    window.history.replaceState({}, '', url.toString());
    
    // Close sidebar on mobile after selection
    if (window.innerWidth <= 768) {
        document.getElementById('sidebar').classList.remove('active');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    const section = urlParams.get('section');
    const validSections = ['overview', 'students', 'questions'];

    if (section && validSections.includes(section)) {
        showSection(section);
    } else {
        showSection('overview');
    }
});

function editQuestion(id, text, active) {
    document.getElementById('edit_question_id').value = id;
    document.getElementById('edit_question_text').value = text;
    document.getElementById('edit_question_active').checked = active;
    document.getElementById('editQuestionForm').action = '/hr/questions/' + id;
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
        form.action = '/hr/questions/' + questionId + '/toggle';
        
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
        form.action = '/hr/questions/' + questionId;
        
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


