<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background: #f4f6f9;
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
            border-radius: 12px;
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

        /* --- Dashboard Cards --- */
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

        /* --- Tabs & Sections --- */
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

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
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
            padding: 10px 20px;
            background: #800020;
            color: white;
            border: none;
            border-radius: 25px; /* Pill shape */
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
            pointer-events: auto;
            position: relative;
            z-index: 1;
            user-select: none;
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

        .btn:active {
            transform: translateY(0);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-small {
            padding: 6px 14px;
            font-size: 12px;
        }

        .btn-danger {
            background: #f44336;
        }
        .btn-danger:hover {
            background: #da190b;
            box-shadow: 0 4px 10px rgba(244, 67, 54, 0.3);
        }

        .btn-warning {
            background: #ff9800;
        }
        .btn-success {
            background: #4caf50;
        }
        .btn-success:hover {
            background: #45a049;
        }

        /* --- Status Badges --- */
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-badge.active, .status-badge.submitted {
            background: rgba(76, 175, 80, 0.15);
            color: #4caf50;
        }
        .status-badge.inactive, .status-badge.draft {
            background: rgba(255, 152, 0, 0.15);
            color: #f57c00;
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

        /* --- Modals --- */
        .modal {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            overflow: auto;
        }

        .modal.show {
            display: block !important;
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            border-radius: 20px;
            width: 90%;
            max-width: 800px;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            animation: modalSlideIn 0.3s ease;
            position: relative;
            scrollbar-width: none; /* Firefox */
        }
        
        .modal-content::-webkit-scrollbar {
            display: none;
        }
        
        @keyframes modalSlideIn {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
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
        
        .evaluation-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid #800020;
        }
        
        .info-card label {
            display: block;
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .info-card .value {
            font-size: 16px;
            color: #333;
            font-weight: 500;
        }
        
        .answers-section {
            margin-top: 30px;
        }
        
        .answers-section h3 {
            color: #800020;
            margin-bottom: 20px;
            font-size: 18px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .answer-item {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }
        
        .answer-item:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-color: #800020;
        }
        
        .answer-item .question {
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            font-size: 15px;
        }
        
        .answer-item .answer {
            color: #555;
            padding-left: 20px;
            border-left: 3px solid #800020;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .comments-section {
            margin-top: 30px;
            background: #fff9e6;
            border: 1px solid #ffe082;
            border-radius: 12px;
            padding: 20px;
        }
        
        .comments-section h3 {
            color: #800020;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .comments-section p {
            color: #555;
            line-height: 1.6;
            margin: 0;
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
        
        /* --- Alerts --- */
        .alert {
            padding: 15px 20px;
            margin: 0 0 20px 0;
            border-radius: 12px;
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

        /* --- Pagination (Laravel Tailwind view fallback styles) --- */
        nav[role="navigation"][aria-label="Pagination Navigation"] {
            margin-top: 8px;
        }

        nav[role="navigation"][aria-label="Pagination Navigation"] > div:first-child {
            display: none; /* hide "showing x to y" line on compact admin layout */
        }

        nav[role="navigation"][aria-label="Pagination Navigation"] > div:last-child > span,
        nav[role="navigation"][aria-label="Pagination Navigation"] > div:last-child > a {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 8px 12px;
            margin-right: 6px;
            border-radius: 8px;
            border: 1px solid #ddd;
            background: #fff;
            color: #333;
            text-decoration: none;
            font-size: 13px;
            line-height: 1;
        }

        nav[role="navigation"][aria-label="Pagination Navigation"] svg {
            width: 16px;
            height: 16px;
        }

        nav[role="navigation"][aria-label="Pagination Navigation"] span[aria-current="page"] span {
            background: #800020;
            border-color: #800020;
            color: #fff;
            font-weight: 600;
        }

        nav[role="navigation"][aria-label="Pagination Navigation"] a:hover {
            border-color: #800020;
            color: #800020;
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
    @include('partials.sweetalert')
    <button class="menu-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    @include('partials.admin-sidebar')

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h1 id="page-title">Dashboard Overview</h1>
            <div class="user-info">
                <div class="user-avatar">{{ substr(Auth::user()->name, 0, 1) }}</div>
                <div>
                    <div style="font-weight: 600; color: #333;">{{ Auth::user()->name }}</div>
                    <div style="font-size: 12px; color: #888;">Administrator</div>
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

            <!-- Dashboard Alerts -->
            @if(isset($alerts) && count($alerts) > 0)
                @foreach($alerts as $alert)
                    <div class="alert alert-{{ $alert['type'] }}" style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas {{ $alert['icon'] }}"></i>
                        <span>{{ $alert['message'] }}</span>
                    </div>
                @endforeach
            @endif

            @include('partials.evaluation-timer')

            <!-- Overview Section -->
            @include('partials.admin.overview')

            <!-- Add Teacher Section -->
            @include('partials.admin.add-teacher')

            <!-- Users Section -->
            @include('partials.admin.users')

            <!-- Subjects Management Section -->
            @include('partials.admin.subjects')

            <!-- Evaluation Settings Section -->
            @include('partials.admin.system-settings')

            <!-- Evaluations Section -->
            @include('partials.admin.evaluations')
        </div>
    </div>

<!-- Add Teacher/Dean Modal -->
<div id="addTeacherModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-user-plus"></i> Add Teacher/Dean by Course</h2>
            <span class="close" onclick="closeModal('addTeacherModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form method="POST" action="{{ route('admin.teachers.store') }}">
                @csrf
                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" name="name" required placeholder="Enter full name">
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required placeholder="Enter teacher's email">
                </div>
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required placeholder="Enter password (min. 6 characters)">
                </div>
                <div class="form-group">
                    <label>Role:</label>
                    <select name="role" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px;">
                        <option value="teacher">Teacher</option>
                        <option value="dean">Dean</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Course:</label>
                    <select name="course_id" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px;">
                        <option value="">-- Select Course --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">
                    <i class="fas fa-user-plus"></i> Add User
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div id="addUserModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-user-plus"></i> Add New User</h2>
        <span class="close" onclick="closeModal('addUserModal')">&times;</span>
        </div>
        <div class="modal-body">
        <form method="POST" action="{{ route('admin.users.store') }}" id="addUserForm">
            @csrf
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Role:</label>
                <select name="role" id="add_user_role" required onchange="toggleStudentFields()">
                    <option value="teacher">Teacher</option>
                    <option value="student">Student</option>
                        <option value="dean">Dean</option>
                        <option value="guidance">Guidance</option>
                        <option value="hr">HR (Legacy)</option>
                </select>
            </div>
            <div class="form-group" id="add_course_group" style="display: none;">
                <label>Course: <span style="color: red;">*</span></label>
                <select name="course_id" id="add_course_id" onchange="loadSubjectsForAdd()">
                    <option value="">-- Select Course --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" id="add_year_level_group" style="display: none;">
                <label>Year Level: <span style="color: red;">*</span></label>
                <select name="year_level" id="add_year_level" onchange="loadSubjectsForAdd()">
                    <option value="">-- Select Year Level --</option>
                    <option value="1">1st Year</option>
                    <option value="2">2nd Year</option>
                    <option value="3">3rd Year</option>
                    <option value="4">4th Year</option>
                </select>
            </div>
            <div class="form-group" id="add_subjects_group" style="display: none;">
                <label>Subjects:</label>
                    <div id="add_subjects_list" style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 8px;">
                    <p style="color: #999; font-style: italic;">Select Course and Year Level first</p>
                </div>
            </div>
                <button type="submit" class="btn" style="width: 100%;">
                    <i class="fas fa-check"></i> Create User
                </button>
        </form>
    </div>
</div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-user-edit"></i> Update User</h2>
        <span class="close" onclick="closeModal('editUserModal')">&times;</span>
        </div>
        <div class="modal-body">
        <form method="POST" id="editUserForm">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit_user_id" name="user_id">
            <input type="hidden" id="edit_user_role" name="user_role">
            <div class="form-group">
                <label>Name:</label>
                <input type="text" id="edit_name" name="name" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" id="edit_email" name="email" required>
            </div>
            <div class="form-group">
                <label>New Password (leave blank to keep current):</label>
                <input type="password" name="password">
            </div>
            <div class="form-group" id="edit_teacher_course_group" style="display: none;">
                <label>Department (Course):</label>
                <select name="course_id" id="edit_teacher_course_id">
                    <option value="">-- Select Course --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" id="edit_course_group" style="display: none;">
                <label>Course: <span style="color: red;">*</span></label>
                <select name="course_id" id="edit_course_id" onchange="loadSubjectsForEdit()">
                    <option value="">-- Select Course --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" id="edit_year_level_group" style="display: none;">
                <label>Year Level: <span style="color: red;">*</span></label>
                <select name="year_level" id="edit_year_level" onchange="loadSubjectsForEdit()">
                    <option value="">-- Select Year Level --</option>
                    <option value="1">1st Year</option>
                    <option value="2">2nd Year</option>
                    <option value="3">3rd Year</option>
                    <option value="4">4th Year</option>
                </select>
            </div>
            <div class="form-group" id="edit_subjects_group" style="display: none;">
                <label>Subjects:</label>
                <div id="edit_subjects_list" style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 8px;">
                    <p style="color: #999; font-style: italic;">Select Course and Year Level first</p>
                </div>
            </div>
            <button type="submit" class="btn" style="width: 100%;">
                <i class="fas fa-save"></i> Update User
            </button>
        </form>
        </div>
    </div>
</div>

<!-- Add Subject Modal -->
<div id="addSubjectModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-book"></i> Add New Subject</h2>
            <span class="close" onclick="closeModal('addSubjectModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form method="POST" action="{{ route('admin.subjects.store') }}">
                @csrf
                <div class="form-group">
                    <label>Subject Code:</label>
                    <input type="text" name="code" required placeholder="e.g., CS101">
                </div>
                <div class="form-group">
                    <label>Subject Name:</label>
                    <input type="text" name="name" required placeholder="e.g., Introduction to Programming">
                </div>
                <div class="form-group">
                    <label>Course:</label>
                    <select name="course_id" required>
                        <option value="">-- Select Course --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Year Level:</label>
                    <select name="year_level" required>
                        <option value="">-- Select Year Level --</option>
                        <option value="1">1st Year</option>
                        <option value="2">2nd Year</option>
                        <option value="3">3rd Year</option>
                        <option value="4">4th Year</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Semester:</label>
                    <select name="semester" required>
                        <option value="">-- Select Semester --</option>
                        <option value="1st Semester">1st Semester</option>
                        <option value="2nd Semester">2nd Semester</option>
                        <option value="Summer">Summer</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Subject Type:</label>
                    <select name="subject_type" required>
                        <option value="major">Major</option>
                        <option value="minor">Minor</option>
                    </select>
                </div>
                <button type="submit" class="btn" style="width: 100%;">
                    <i class="fas fa-plus"></i> Create Subject
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Edit Subject Modal -->
<div id="editSubjectModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-edit"></i> Edit Subject</h2>
            <span class="close" onclick="closeModal('editSubjectModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form method="POST" id="editSubjectForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_subject_id">
                <div class="form-group">
                    <label>Subject Code:</label>
                    <input type="text" id="edit_subject_code" name="code" required>
                </div>
                <div class="form-group">
                    <label>Subject Name:</label>
                    <input type="text" id="edit_subject_name" name="name" required>
                </div>
                <div class="form-group">
                    <label>Course:</label>
                    <select id="edit_subject_course_id" name="course_id" required>
                        <option value="">-- Select Course --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Instructor/Teacher: <span style="color: red;">*</span></label>
                    <select id="edit_subject_teacher_id" name="teacher_id" required>
                        <option value="">-- Select Instructor --</option>
                        @php
                            $teachers = \App\Models\User::where('role', 'teacher')->orderBy('name')->get();
                        @endphp
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->name }} ({{ $teacher->email }})</option>
                        @endforeach
                    </select>
                    <small style="color: #666; font-size: 12px;">Select the instructor who will teach this subject</small>
                </div>
                <div class="form-group">
                    <label>Year Level:</label>
                    <select id="edit_subject_year_level" name="year_level" required>
                        <option value="">-- Select Year Level --</option>
                        <option value="1">1st Year</option>
                        <option value="2">2nd Year</option>
                        <option value="3">3rd Year</option>
                        <option value="4">4th Year</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Semester:</label>
                    <select id="edit_subject_semester" name="semester" required>
                        <option value="">-- Select Semester --</option>
                        <option value="1st Semester">1st Semester</option>
                        <option value="2nd Semester">2nd Semester</option>
                        <option value="Summer">Summer</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Subject Type:</label>
                    <select id="edit_subject_type" name="subject_type" required>
                        <option value="major">Major</option>
                        <option value="minor">Minor</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Description (Optional):</label>
                    <textarea id="edit_subject_description" name="description" rows="3"></textarea>
                </div>
                <button type="submit" class="btn" style="width: 100%;">
                    <i class="fas fa-save"></i> Update Subject
                </button>
            </form>
        </div>
    </div>
</div>

<!-- View Evaluation Modal -->
<div id="viewEvaluationModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-clipboard-list"></i> Evaluation Details</h2>
            <span class="close" onclick="closeModal('viewEvaluationModal')">&times;</span>
        </div>
        <div class="modal-body">
            <div id="evaluationDetails"></div>
        </div>
    </div>
</div>

<script>
// Immediately hide all modals on page load (before DOMContentLoaded)
(function() {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => modal.style.display = 'none');
        });
    } else {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => modal.style.display = 'none');
    }
})();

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
    
    // Activate clicked menu item using data-section attribute
    const clickedItem = triggerEl || (typeof event !== 'undefined' && event.target ? event.target.closest('.menu-item') : null);
    if (clickedItem) {
        clickedItem.classList.add('active');
    } else {
        // Fallback: find menu item by data-section attribute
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
        'overview': 'Dashboard Overview',
        'add-teacher': 'Add Teacher by Course',
        'users': 'User Management',
        'subjects': 'Subjects Management',
        'system-settings': 'Evaluation Settings',
        'evaluations': 'Evaluation Results'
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

function showModal(modalId) {
    try {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('show');
            modal.style.zIndex = '10000';
            document.body.style.overflow = 'hidden';
        } else {
            console.error('Modal not found: ' + modalId);
            AppNotify.error('Modal "' + modalId + '" not found. Please refresh the page.');
        }
    } catch (error) {
        console.error('Error showing modal:', error);
        AppNotify.error('Error opening modal. Please refresh the page.');
    }
}

function closeModal(modalId) {
    try {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = 'auto';
        } else {
            console.error('Modal not found: ' + modalId);
        }
    } catch (error) {
        console.error('Error closing modal:', error);
    }
}

// Make functions globally accessible immediately
window.showModal = showModal;
window.closeModal = closeModal;

window.editUser = function(id, name, email, role, courseId = null, yearLevel = null, subjectIds = []) {
    try {
        // Parse subjectIds if it's a string (from JSON)
        if (typeof subjectIds === 'string') {
            try {
                subjectIds = JSON.parse(subjectIds);
            } catch (e) {
                console.warn('Could not parse subjectIds:', e);
                subjectIds = [];
            }
        }
        
        // Ensure subjectIds is an array
        if (!Array.isArray(subjectIds)) {
            subjectIds = [];
        }
        
    const editUserId = document.getElementById('edit_user_id');
    const editName = document.getElementById('edit_name');
    const editEmail = document.getElementById('edit_email');
    const editUserRole = document.getElementById('edit_user_role');
    const editUserForm = document.getElementById('editUserForm');
    
    if (!editUserId || !editName || !editEmail || !editUserRole || !editUserForm) {
        console.error('Edit user form elements not found');
        AppNotify.error('Unable to load edit form. Please refresh the page.');
        return;
    }
    
    editUserId.value = id;
        editName.value = name || '';
        editEmail.value = email || '';
    editUserRole.value = role;
    editUserForm.action = '/admin/users/' + id;
    
        // Show/hide fields based on role
    const isStudent = role === 'student';
        const isTeacher = role === 'teacher' || role === 'dean';
        const courseGroup = document.getElementById('edit_course_group');
        const teacherCourseGroup = document.getElementById('edit_teacher_course_group');
        const yearLevelGroup = document.getElementById('edit_year_level_group');
        const subjectsGroup = document.getElementById('edit_subjects_group');
        
        // Show/hide student fields
        if (courseGroup) courseGroup.style.display = isStudent ? 'block' : 'none';
        if (yearLevelGroup) yearLevelGroup.style.display = isStudent ? 'block' : 'none';
        if (subjectsGroup) subjectsGroup.style.display = isStudent ? 'block' : 'none';
        
        // Show/hide teacher course field
        if (teacherCourseGroup) teacherCourseGroup.style.display = isTeacher ? 'block' : 'none';
        
        // Handle teacher course selection
        if (isTeacher) {
            const teacherCourseSelect = document.getElementById('edit_teacher_course_id');
            // Hide student course field to avoid conflicts
            if (courseGroup) {
                const studentCourseSelect = document.getElementById('edit_course_id');
                if (studentCourseSelect) {
                    studentCourseSelect.removeAttribute('name');
                }
            }
            if (teacherCourseSelect) {
                teacherCourseSelect.setAttribute('name', 'course_id');
                if (courseId && courseId !== 'null' && courseId !== null) {
                    teacherCourseSelect.value = courseId;
                } else {
                    teacherCourseSelect.value = '';
                }
            }
        } else {
            // For students, ensure student course field has the name attribute
            const studentCourseSelect = document.getElementById('edit_course_id');
            if (studentCourseSelect) {
                studentCourseSelect.setAttribute('name', 'course_id');
            }
            // Remove name from teacher course field
            const teacherCourseSelect = document.getElementById('edit_teacher_course_id');
            if (teacherCourseSelect) {
                teacherCourseSelect.removeAttribute('name');
            }
        }
    
    if (isStudent) {
            const courseSelect = document.getElementById('edit_course_id');
            const yearLevelSelect = document.getElementById('edit_year_level');
            
            if (courseSelect) {
                if (courseId && courseId !== 'null' && courseId !== null) {
                    courseSelect.value = courseId;
        } else {
                    courseSelect.value = '';
        }
            }
            
            if (yearLevelSelect) {
                if (yearLevel && yearLevel !== 'null' && yearLevel !== null) {
                    yearLevelSelect.value = yearLevel;
        } else {
                    yearLevelSelect.value = '';
        }
            }
            
        // Load subjects if both course and year level are set
            if (courseId && courseId !== 'null' && courseId !== null && 
                yearLevel && yearLevel !== 'null' && yearLevel !== null) {
                if (typeof window.loadSubjectsForEdit === 'function') {
                    window.loadSubjectsForEdit();
            // Set selected subjects after loading
            setTimeout(() => {
                if (Array.isArray(subjectIds) && subjectIds.length > 0) {
                    subjectIds.forEach(subjectId => {
                        const checkbox = document.querySelector(`#edit_subjects_list input[value="${subjectId}"]`);
                        if (checkbox) checkbox.checked = true;
                    });
                }
                    }, 800);
                }
        } else {
            // Clear subjects list if course or year level is missing
                const subjectsList = document.getElementById('edit_subjects_list');
                if (subjectsList) {
                    subjectsList.innerHTML = '<p style="color: #999; font-style: italic;">Select Course and Year Level first</p>';
        }
    }
        }
        
        if (typeof window.showModal === 'function') {
            window.showModal('editUserModal');
        } else {
            console.error('showModal function not available');
            AppNotify.error('Modal function not available. Please refresh the page.');
        }
    } catch (error) {
        console.error('Error in editUser function:', error);
        AppNotify.error('Error loading user edit form. Please refresh the page and try again.');
    }
};

// Add form validation for edit user form
document.addEventListener('DOMContentLoaded', function() {
    const editForm = document.getElementById('editUserForm');
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            const role = document.getElementById('edit_user_role').value;
            const courseGroup = document.getElementById('edit_course_group');
            const yearLevelGroup = document.getElementById('edit_year_level_group');
            
            // Validate student fields
            if (role === 'student') {
                const courseId = document.getElementById('edit_course_id').value;
                const yearLevel = document.getElementById('edit_year_level').value;
                
                if (!courseId || courseId === '') {
                    e.preventDefault();
                    AppNotify.warning('Please select a course for the student.');
                    document.getElementById('edit_course_id').focus();
                    return false;
                }
                
                if (!yearLevel || yearLevel === '') {
                    e.preventDefault();
                    AppNotify.warning('Please select a year level for the student.');
                    document.getElementById('edit_year_level').focus();
                    return false;
                }
            } else if (role === 'dean') {
                const courseId = document.getElementById('edit_teacher_course_id').value;
                if (!courseId || courseId === '') {
                    e.preventDefault();
                    AppNotify.warning('Please select a department/course for the dean.');
                    document.getElementById('edit_teacher_course_id').focus();
                    return false;
                }
            }
        });
    }
});

function toggleStudentFields() {
    const role = document.getElementById('add_user_role').value;
    const isStudent = role === 'student';
    const isDean = role === 'dean';
    const courseGroup = document.getElementById('add_course_group');
    const yearLevelGroup = document.getElementById('add_year_level_group');
    const subjectsGroup = document.getElementById('add_subjects_group');
    const courseId = document.getElementById('add_course_id');
    const yearLevel = document.getElementById('add_year_level');
    const subjectsList = document.getElementById('add_subjects_list');
    
    if (courseGroup) courseGroup.style.display = (isStudent || isDean) ? 'block' : 'none';
    if (yearLevelGroup) yearLevelGroup.style.display = isStudent ? 'block' : 'none';
    if (subjectsGroup) subjectsGroup.style.display = isStudent ? 'block' : 'none';
    
    if (!isStudent && !isDean) {
        if (courseId) {
            courseId.removeAttribute('required');
            courseId.value = '';
        }
        if (yearLevel) {
            yearLevel.removeAttribute('required');
            yearLevel.value = '';
        }
        if (subjectsList) {
            subjectsList.innerHTML = '<p style="color: #999; font-style: italic;">Select Course and Year Level first</p>';
        }
    } else {
        if (courseId) courseId.setAttribute('required', 'required');
        if (isStudent && yearLevel) {
            yearLevel.setAttribute('required', 'required');
        } else if (yearLevel) {
            yearLevel.removeAttribute('required');
            yearLevel.value = '';
        }
    }
}

// Add form validation for add user form
document.addEventListener('DOMContentLoaded', function() {
    const addUserForm = document.getElementById('addUserForm');
    if (addUserForm) {
        addUserForm.addEventListener('submit', function(e) {
            const roleSelect = document.getElementById('add_user_role');
            if (!roleSelect) return true;
            
            const role = roleSelect.value;
            
            // Validate role-specific fields
            if (role === 'student') {
                const courseId = document.getElementById('add_course_id');
                const yearLevel = document.getElementById('add_year_level');
                
                if (!courseId || !courseId.value || courseId.value === '') {
                    e.preventDefault();
                    AppNotify.warning('Please select a course for the student.');
                    if (courseId) {
                        courseId.focus();
                        courseId.style.borderColor = '#dc3545';
                    }
                    return false;
                }
                
                if (!yearLevel || !yearLevel.value || yearLevel.value === '') {
                    e.preventDefault();
                    AppNotify.warning('Please select a year level for the student.');
                    if (yearLevel) {
                        yearLevel.focus();
                        yearLevel.style.borderColor = '#dc3545';
                    }
                    return false;
                }
            } else if (role === 'dean') {
                const courseId = document.getElementById('add_course_id');
                if (!courseId || !courseId.value || courseId.value === '') {
                    e.preventDefault();
                    AppNotify.warning('Please select a department/course for the dean.');
                    if (courseId) {
                        courseId.focus();
                        courseId.style.borderColor = '#dc3545';
                    }
                    return false;
                }
            }
            
            // Clear error styling
            const courseId = document.getElementById('add_course_id');
            const yearLevel = document.getElementById('add_year_level');
            if (courseId) courseId.style.borderColor = '';
            if (yearLevel) yearLevel.style.borderColor = '';
        });
    }
});

function loadSubjectsForAdd() {
    const courseId = document.getElementById('add_course_id').value;
    const yearLevel = document.getElementById('add_year_level').value;
    const subjectsList = document.getElementById('add_subjects_list');
    
    if (!courseId || !yearLevel) {
        subjectsList.innerHTML = '<p style="color: #999; font-style: italic;">Select Course and Year Level first</p>';
        return;
    }
    
    fetch(`/admin/subjects/by-course-year?course_id=${courseId}&year_level=${yearLevel}`)
        .then(response => response.json())
        .then(subjects => {
            if (subjects.length === 0) {
                subjectsList.innerHTML = '<p style="color: #999; font-style: italic;">No subjects found for this course and year level</p>';
                return;
            }
            
            let html = '';
            subjects.forEach(subject => {
                html += `<label style="display: block; margin: 5px 0;">
                    <input type="checkbox" name="subject_ids[]" value="${subject.id}" style="margin-right: 8px;">
                    ${subject.code} - ${subject.name} (${subject.semester})
                </label>`;
            });
            subjectsList.innerHTML = html;
        })
        .catch(error => {
            subjectsList.innerHTML = '<p style="color: red;">Error loading subjects</p>';
        });
}

window.loadSubjectsForEdit = function() {
    const courseId = document.getElementById('edit_course_id')?.value;
    const yearLevel = document.getElementById('edit_year_level')?.value;
    const subjectsList = document.getElementById('edit_subjects_list');
    
    if (!subjectsList) return;
    
    if (!courseId || !yearLevel) {
        subjectsList.innerHTML = '<p style="color: #999; font-style: italic;">Select Course and Year Level first</p>';
        return;
    }
    
    fetch(`/admin/subjects/by-course-year?course_id=${courseId}&year_level=${yearLevel}`)
        .then(response => response.json())
        .then(subjects => {
            if (subjects.length === 0) {
                subjectsList.innerHTML = '<p style="color: #999; font-style: italic;">No subjects found for this course and year level</p>';
                return;
            }
            
            let html = '';
            subjects.forEach(subject => {
                html += `<label style="display: block; margin: 5px 0;">
                    <input type="checkbox" name="subject_ids[]" value="${subject.id}" style="margin-right: 8px;">
                    ${subject.code} - ${subject.name} (${subject.semester})
                </label>`;
            });
            subjectsList.innerHTML = html;
        })
        .catch(error => {
            console.error('Error loading subjects:', error);
            subjectsList.innerHTML = '<p style="color: red;">Error loading subjects</p>';
        });
};

function toggleUserStatus(userId) {
    appConfirm({
        title: 'Change user status?',
        text: 'Are you sure you want to change this user\'s status?',
        confirmButtonText: 'Yes, change it'
    }).then(function (result) {
        if (!result.isConfirmed) return;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/users/' + userId + '/toggle';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        document.body.appendChild(form);
        form.submit();
    });
}

function editSubject(id, code, name, courseId, teacherId, yearLevel, semester, description, subjectType) {
    const editSubjectId = document.getElementById('edit_subject_id');
    const editSubjectCode = document.getElementById('edit_subject_code');
    const editSubjectName = document.getElementById('edit_subject_name');
    const editSubjectCourseId = document.getElementById('edit_subject_course_id');
    const editSubjectTeacherId = document.getElementById('edit_subject_teacher_id');
    const editSubjectYearLevel = document.getElementById('edit_subject_year_level');
    const editSubjectSemester = document.getElementById('edit_subject_semester');
    const editSubjectType = document.getElementById('edit_subject_type');
    const editSubjectDescription = document.getElementById('edit_subject_description');
    const editSubjectForm = document.getElementById('editSubjectForm');
    
    if (!editSubjectId || !editSubjectCode || !editSubjectName || !editSubjectForm) {
        console.error('Edit subject form elements not found');
        AppNotify.error('Unable to load edit form. Please refresh the page.');
        return;
    }
    
    editSubjectId.value = id;
    editSubjectCode.value = code;
    editSubjectName.value = name;
    if (editSubjectCourseId) editSubjectCourseId.value = courseId || '';
    if (editSubjectTeacherId) editSubjectTeacherId.value = teacherId || '';
    if (editSubjectYearLevel) editSubjectYearLevel.value = yearLevel || '';
    if (editSubjectSemester) editSubjectSemester.value = semester || '';
    if (editSubjectType) editSubjectType.value = subjectType || 'major';
    if (editSubjectDescription) editSubjectDescription.value = description || '';
    editSubjectForm.action = '/admin/subjects/' + id;
    showModal('editSubjectModal');
}

function deleteSubject(subjectId) {
    appConfirm({
        title: 'Delete subject?',
        text: 'Are you sure you want to delete this subject? This action cannot be undone.',
        confirmButtonText: 'Yes, delete'
    }).then(function (result) {
        if (!result.isConfirmed) return;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/subjects/' + subjectId;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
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

// Make deleteSubject globally accessible
window.deleteSubject = deleteSubject;


function viewEvaluation(id) {
    fetch('/admin/evaluations/' + id)
        .then(response => response.json())
        .then(data => {
            let html = '<div class="evaluation-info">';
            html += '<div class="info-card">';
            html += '<label><i class="fas fa-user-shield"></i> Evaluator</label>';
            html += '<div class="value">' + (data.student || 'Anonymous') + '</div>';
            html += '</div>';
            
            html += '<div class="info-card">';
            html += '<label><i class="fas fa-chalkboard-teacher"></i> Teacher</label>';
            html += '<div class="value">' + (data.teacher || 'N/A') + '</div>';
            html += '</div>';
            
            html += '<div class="info-card">';
            html += '<label><i class="fas fa-calendar-alt"></i> Submitted At</label>';
            html += '<div class="value">' + (data.submitted_at || 'N/A') + '</div>';
            html += '</div>';
            
            html += '<div class="info-card">';
            html += '<label><i class="fas fa-info-circle"></i> Status</label>';
            html += '<div class="value">';
            const statusClass = data.submitted ? 'submitted' : 'draft';
            const statusText = data.submitted ? 'Submitted' : 'Draft';
            html += '<span class="status-badge ' + statusClass + '">' + statusText + '</span>';
            html += '</div>';
            html += '</div>';
            html += '</div>';
            
            if (data.answers && data.answers.length > 0) {
                html += '<div class="answers-section">';
                html += '<h3><i class="fas fa-question-circle"></i> Evaluation Answers</h3>';
                data.answers.forEach((answer, index) => {
                    html += '<div class="answer-item">';
                    html += '<div class="question">' + (index + 1) + '. ' + (answer.question || 'N/A') + '</div>';
                    html += '<div class="answer">' + (answer.answer || 'No answer provided') + '</div>';
                    html += '</div>';
                });
                html += '</div>';
            }
            
            if (data.comments && String(data.comments).trim() !== '') {
                html += '<div class="comments-section">';
                html += '<h3><i class="fas fa-comments"></i> Additional Comments</h3>';
                html += '<p>' + data.comments + '</p>';
                html += '</div>';
            } else {
                html += '<div class="comments-section" style="opacity:0.85;"><p class="muted"><i class="fas fa-user-shield"></i> Free-text comments are not shown here to protect student anonymity.</p></div>';
            }
            
            document.getElementById('evaluationDetails').innerHTML = html;
            showModal('viewEvaluationModal');
        })
        .catch(error => {
            console.error('Error fetching evaluation:', error);
            document.getElementById('evaluationDetails').innerHTML = 
                '<div class="alert alert-error">Error loading evaluation details. Please try again.</div>';
            showModal('viewEvaluationModal');
        });
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        closeModal(event.target.id);
    }
    const courseEvalModal = document.getElementById('courseEvaluationModal');
    if (courseEvalModal && event.target === courseEvalModal && typeof closeCourseModal === 'function') {
        closeCourseModal();
    }
    const commentsModal = document.getElementById('commentsModal');
    if (commentsModal && event.target === commentsModal && typeof closeCommentsModal === 'function') {
        closeCommentsModal();
    }
}

// Check URL parameter on page load to show correct section
document.addEventListener('DOMContentLoaded', function() {
    // Ensure all modals are hidden on page load
    const allModals = document.querySelectorAll('.modal');
    allModals.forEach(modal => {
        modal.style.display = 'none';
        modal.classList.remove('show');
    });
    
    // Ensure showModal and closeModal are available globally
    if (typeof window.showModal !== 'function') {
        window.showModal = showModal;
    }
    if (typeof window.closeModal !== 'function') {
        window.closeModal = closeModal;
    }
    
    const urlParams = new URLSearchParams(window.location.search);
    const section = urlParams.get('section') || 'overview';
    
    const menuItems = document.querySelectorAll('.menu-item');
    const sections = document.querySelectorAll('.content-section');
    const pageTitle = document.getElementById('page-title');
    
    // Remove active class from all menu items and sections
    menuItems.forEach(item => item.classList.remove('active'));
    sections.forEach(sec => sec.classList.remove('active'));
    
    // Find and activate the menu item for this section using data-section attribute
    menuItems.forEach(item => {
        if (item.getAttribute('data-section') === section) {
            item.classList.add('active');
        }
    });
    
    // Show the selected section
    const targetSection = document.getElementById(section);
    if (targetSection) {
        targetSection.classList.add('active');
    }
    
    // Update page title
    const titles = {
        'overview': 'Dashboard Overview',
        'add-teacher': 'Add Teacher by Course',
        'users': 'User Management',
        'subjects': 'Subjects Management',
        'system-settings': 'Evaluation Settings',
        'evaluations': 'Evaluation Results'
    };
    if (pageTitle && titles[section]) {
        pageTitle.textContent = titles[section];
    }
    
    // Ensure all functions are globally accessible
    if (typeof showModal === 'function') window.showModal = showModal;
    if (typeof closeModal === 'function') window.closeModal = closeModal;
    if (typeof window.editUser === 'function') {
        // Already assigned
    } else if (typeof editUser === 'function') {
        window.editUser = editUser;
    }
    if (typeof toggleUserStatus === 'function') window.toggleUserStatus = toggleUserStatus;
    if (typeof editSubject === 'function') window.editSubject = editSubject;
    if (typeof deleteSubject === 'function') window.deleteSubject = deleteSubject;
    if (typeof loadSubjectsForAdd === 'function') window.loadSubjectsForAdd = loadSubjectsForAdd;
    if (typeof loadSubjectsForEdit === 'function') window.loadSubjectsForEdit = loadSubjectsForEdit;
    if (typeof toggleStudentFields === 'function') window.toggleStudentFields = toggleStudentFields;
    
    // Debug: Verify editUser is available
    console.log('editUser available:', typeof window.editUser);
    
    // Debug: Log available functions
    console.log('Admin functions loaded:', {
        showModal: typeof window.showModal,
        closeModal: typeof window.closeModal,
        editUser: typeof window.editUser,
        toggleUserStatus: typeof window.toggleUserStatus,
        editSubject: typeof window.editSubject,
        deleteSubject: typeof window.deleteSubject
    });
    
    // Add event listeners as fallback for edit buttons
    document.querySelectorAll('.edit-user-btn').forEach(button => {
        // Remove any existing listeners to avoid duplicates
        const newButton = button.cloneNode(true);
        button.parentNode.replaceChild(newButton, button);
        
        newButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            if (typeof window.editUser !== 'function') {
                AppNotify.error('Edit function not loaded. Please refresh the page.');
                return;
            }
            
            const userId = this.getAttribute('data-user-id');
            const userName = this.getAttribute('data-user-name');
            const userEmail = this.getAttribute('data-user-email');
            const userRole = this.getAttribute('data-user-role');
            const courseId = this.getAttribute('data-course-id') || null;
            const yearLevel = this.getAttribute('data-year-level') || null;
            const subjectIdsStr = this.getAttribute('data-subject-ids');
            
            let subjectIds = [];
            if (subjectIdsStr) {
                try {
                    subjectIds = JSON.parse(subjectIdsStr);
                } catch (e) {
                    subjectIds = [];
                }
            }
            
            window.editUser(
                parseInt(userId),
                userName,
                userEmail,
                userRole,
                courseId && courseId !== '' ? parseInt(courseId) : null,
                yearLevel && yearLevel !== '' ? parseInt(yearLevel) : null,
                subjectIds
            );
        });
    });
});
</script>
</body>
</html>