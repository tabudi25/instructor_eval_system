<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'Dean Dashboard' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f6f7fb; margin: 0; color: #222; }
        .sidebar { position: fixed; left: 0; top: 0; height: 100vh; width: 260px; background: linear-gradient(180deg, #800020 0%, #5a0015 100%); color: #fff; z-index: 1000; display: flex; flex-direction: column; }
        .sidebar-header { padding: 24px 20px; border-bottom: 1px solid rgba(255,255,255,.15); }
        .sidebar-header h2 { margin: 0; font-size: 30px; font-weight: 700; }
        .sidebar-header p { margin: 6px 0 0; opacity: .85; font-size: 12px; }
        .sidebar-menu { padding: 16px 0; }
        .menu-item { display: flex; align-items: center; gap: 10px; color: rgba(255,255,255,.9); text-decoration: none; padding: 12px 20px; border-left: 3px solid transparent; }
        .menu-item:hover, .menu-item.active { background: rgba(255,255,255,.12); border-left-color: #fff; color: #fff; }
        .sidebar-footer { margin-top: auto; padding: 16px 20px; border-top: 1px solid rgba(255,255,255,.15); }
        .main-content { margin-left: 260px; min-height: 100vh; }
        .topbar { background: #fff; padding: 16px 22px; box-shadow: 0 2px 10px rgba(0,0,0,.06); display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 20; }
        .topbar h1 { margin: 0; font-size: 24px; }
        .wrap { max-width: 1250px; margin: 20px auto; padding: 0 16px; }
        .timer-section { display: block; width: 100%; clear: both; margin-bottom: 14px; position: relative; z-index: 1; }
        .timer-section .evaluation-timer-bar { margin-bottom: 0; position: relative; z-index: 1; }
        .cards { display:grid; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); gap:12px; margin:16px 0; }
        .card { background:#fff; border-radius:10px; padding:16px; box-shadow:0 2px 10px rgba(0,0,0,.06); }
        .card h4 { margin:0 0 8px; color:#666; font-size:13px; text-transform:uppercase; }
        .card p { margin:0; font-size:26px; font-weight:700; color:#800020; }
        .panel { background:#fff; border-radius:10px; padding:14px; margin-bottom:14px; box-shadow:0 2px 10px rgba(0,0,0,.06); }
        .panel h3 { margin:0 0 12px; }
        .row { display:flex; gap:10px; flex-wrap:wrap; }
        input, select { padding:8px; border:1px solid #ddd; border-radius:6px; }
        button { background:#800020; color:#fff; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; }
        button.danger { background:#c62828; }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:10px; border-bottom:1px solid #eee; text-align:left; vertical-align:top; }
        th { background:#800020; color:#fff; }
        .muted { color:#777; font-size:12px; }
        .alert { padding:10px 12px; border-radius:8px; margin:8px 0; }
        .ok { background:#e8f5e9; color:#2e7d32; }
        .err { background:#ffebee; color:#c62828; }
        .chip { display:inline-block; padding:4px 8px; border-radius:12px; font-size:12px; }
        .chip.pending { background:#fff3cd; color:#856404; }
        .chip.sent { background:#d4edda; color:#155724; }
        form.inline { display:inline; }
        input[readonly] { pointer-events: none; background: #f5f5f5; color: #333; }
        .modal { display: none; position: fixed; z-index: 2000; inset: 0; background: rgba(0,0,0,.45); box-sizing: border-box; }
        .modal.show { display: flex; flex-direction: column; align-items: center; justify-content: flex-start; padding: 16px 12px; overflow-y: auto; overflow-x: hidden; }
        .modal-content { background: #fff; width: 92%; max-width: 620px; margin: 12px auto 24px; border-radius: 10px; overflow: hidden; box-shadow: 0 12px 35px rgba(0,0,0,.25); max-height: calc(100vh - 32px); display: flex; flex-direction: column; }
        .modal-header { background: linear-gradient(180deg, #800020 0%, #5a0015 100%); color: #fff; padding: 14px 16px; display:flex; justify-content:space-between; align-items:center; }
        .modal-body { padding: 16px; overflow-y: auto; overflow-x: hidden; }
        .modal-subjects-list { border: 1px solid #ddd; border-radius: 8px; padding: 12px; }
        .close { cursor: pointer; font-size: 24px; line-height: 1; }
        .form-group { margin-bottom: 12px; }
        .form-group label { display:block; margin-bottom:6px; font-weight: 600; }
        .full { width: 100%; }
        @media (max-width: 900px) {
            .sidebar { position: static; width: 100%; height: auto; }
            .main-content { margin-left: 0; }
        }
    </style>
    @yield('head')
</head>
<body>
@include('partials.shared.sweetalert')
<aside class="sidebar">
    <div class="sidebar-header">
        <h2>{{ $dean->name }}</h2>
        <p>Role: Dean</p>
        <p>Department/Course: {{ $department ? ($department->code . ' - ' . $department->name) : 'Not Assigned' }}</p>
    </div>
    <nav class="sidebar-menu">
        <a class="menu-item {{ ($activeNav ?? '') === 'overview' ? 'active' : '' }}" href="{{ route('dean.overview') }}"><i class="fas fa-chart-line"></i> Overview</a>
        <a class="menu-item {{ ($activeNav ?? '') === 'teachers' ? 'active' : '' }}" href="{{ route('dean.teachers') }}"><i class="fas fa-users"></i> Manage Teachers</a>
        <a class="menu-item {{ ($activeNav ?? '') === 'my-assigned-subjects' ? 'active' : '' }}" href="{{ route('dean.my-assigned-subjects') }}"><i class="fas fa-book-open"></i> My Assigned Subjects</a>
        <a class="menu-item {{ ($activeNav ?? '') === 'students' ? 'active' : '' }}" href="{{ route('dean.students') }}"><i class="fas fa-user-graduate"></i> Students Subjects</a>
        <a class="menu-item {{ ($activeNav ?? '') === 'activities' ? 'active' : '' }}" href="{{ route('dean.activities') }}"><i class="fas fa-clock"></i> Activities</a>
        <a class="menu-item {{ ($activeNav ?? '') === 'evaluations' ? 'active' : '' }}" href="{{ route('dean.evaluations') }}"><i class="fas fa-clipboard-list"></i> Evaluations</a>
        <a class="menu-item {{ ($activeNav ?? '') === 'evaluation-monitoring' ? 'active' : '' }}" href="{{ route('dean.evaluation-monitoring') }}"><i class="fas fa-clipboard-check"></i> Evaluation Monitoring</a>
    </nav>
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">@csrf <button>Logout</button></form>
    </div>
</aside>

<div class="main-content">
    <div class="topbar">
        <h1>{{ $pageHeading ?? 'Dean Dashboard' }}</h1>
        <span class="muted">Scoped to your assigned department</span>
    </div>
    <div class="wrap">
        @if(session('status')) <div class="alert ok">{{ session('status') }}</div> @endif
        @if(session('error')) <div class="alert err">{{ session('error') }}</div> @endif
        @if(!empty($departmentError)) <div class="alert err">{{ $departmentError }}</div> @endif

        <div class="timer-section">
            @include('partials.shared.evaluation-timer')
        </div>

        @yield('content')
    </div>
</div>

@include('partials.dean.modals-and-scripts')
@yield('scripts')
</body>
</html>
