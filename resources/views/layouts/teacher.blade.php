<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'Teacher Dashboard' }}</title>
    <link rel="stylesheet" href="{{ asset('css/evaluate.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f7fa; color: #333; min-height: 100vh; }
        .sidebar { position: fixed; left: 0; top: 0; height: 100vh; width: 260px; background: linear-gradient(180deg, #800020 0%, #5a0015 100%); color: white; z-index: 1000; transition: all 0.3s ease; box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
        .sidebar-header { padding: 25px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h2 { font-size: 22px; font-weight: 600; color: white; margin: 0; }
        .sidebar-menu { padding: 20px 0; }
        .menu-item { display: flex; align-items: center; padding: 15px 20px; color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease; border-left: 3px solid transparent; }
        .menu-item:hover { background: rgba(255,255,255,0.1); color: white; border-left-color: white; }
        .menu-item.active { background: rgba(255,255,255,0.15); color: white; border-left-color: white; font-weight: 600; }
        .menu-item i { width: 24px; margin-right: 12px; font-size: 18px; }
        .sidebar-footer { position: absolute; bottom: 0; width: 100%; padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .logout-btn { width: 100%; padding: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; color: white; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .logout-btn:hover { background: rgba(255,255,255,0.2); }
        .main-content { margin-left: 260px; min-height: 100vh; transition: all 0.3s ease; }
        .topbar { background: white; padding: 20px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
        .topbar h1 { font-size: 24px; font-weight: 600; color: #333; margin: 0; }
        .user-info { display: flex; align-items: center; gap: 15px; }
        .user-avatar { width: 40px; height: 40px; border-radius: 50%; background: #800020; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; }
        .content-wrapper { padding: 30px; }
        .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 20px 0; }
        .feature-box { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .feature-box:hover { transform: translateY(-5px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .feature-box h3 { color: #800020; margin-bottom: 10px; font-size: 18px; }
        .feature-box p { color: #666; font-size: 16px; margin: 0; }
        .stats-box { background: white; padding: 15px; border-radius: 8px; margin: 10px 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; background: white; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #800020; color: white; }
        tr:hover { background: #f5f5f5; }
        .btn-small { padding: 5px 10px; margin: 0 2px; font-size: 14px; }
        .rating-bar { background: #e0e0e0; height: 25px; border-radius: 10px; overflow: hidden; margin: 10px 0; position: relative; }
        .rating-fill { background: linear-gradient(to right, #800020, #a00028); height: 100%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 14px; }
        .chart-container { margin: 20px 0; padding: 20px; background: white; border-radius: 8px; }
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
        .modal-content { background-color: white; margin: 5% auto; padding: 20px; border-radius: 5px; width: 90%; max-width: 800px; max-height: 80vh; overflow-y: auto; }
        .close { float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .menu-toggle { display: none; position: fixed; top: 20px; left: 20px; z-index: 1001; background: #800020; color: white; border: none; padding: 10px 15px; border-radius: 8px; cursor: pointer; font-size: 20px; }
        @media (max-width: 768px) {
            .menu-toggle { display: block; }
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @yield('head')
</head>
<body>
    @include('partials.shared.sweetalert')
    <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-chalkboard-teacher"></i> Teacher Panel</h2>
        </div>
        <nav class="sidebar-menu">
            <a href="{{ route('teacher.dashboard') }}" class="menu-item {{ ($activeNav ?? '') === 'dashboard' ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('teacher.subjects') }}" class="menu-item {{ ($activeNav ?? '') === 'subjects' ? 'active' : '' }}">
                <i class="fas fa-book"></i><span>Assigned Subjects</span>
            </a>
            <a href="{{ route('teacher.evaluations') }}" class="menu-item {{ ($activeNav ?? '') === 'evaluations' ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i><span>All Evaluations</span>
            </a>
        </nav>
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i><span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="main-content">
        <div class="topbar">
            <h1>{{ $heading ?? ('Welcome, ' . $teacher->name) }}</h1>
            <div class="user-info">
                <div class="user-avatar">{{ substr($teacher->name, 0, 1) }}</div>
                <div>
                    <div style="font-weight: 600; color: #333;">{{ $teacher->name }}</div>
                    <div style="font-size: 12px; color: #666;">Teacher</div>
                </div>
            </div>
        </div>

        <div class="content-wrapper">
            @include('partials.shared.evaluation-timer')
            @yield('content')
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }
    </script>
    @yield('scripts')
</body>
</html>
