<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2><i class="fas fa-shield-alt"></i> Admin Panel</h2>
    </div>
    <nav class="sidebar-menu">
        <a href="#" class="menu-item" data-section="overview" onclick="showSection('overview', this); return false;">
            <i class="fas fa-tachometer-alt"></i>
            <span>Overview</span>
        </a>
        <a href="#" class="menu-item" data-section="add-teacher" onclick="showSection('add-teacher', this); return false;">
            <i class="fas fa-user-plus"></i>
            <span>Add Teacher</span>
        </a>
        <a href="#" class="menu-item" data-section="users" onclick="showSection('users', this); return false;">
            <i class="fas fa-users"></i>
            <span>Manage Users</span>
        </a>
        <a href="#" class="menu-item" data-section="subjects" onclick="showSection('subjects', this); return false;">
            <i class="fas fa-book"></i>
            <span>Manage Subjects</span>
        </a>
        <a href="#" class="menu-item" data-section="system-settings" onclick="showSection('system-settings', this); return false;">
            <i class="fas fa-cog"></i>
            <span>Evaluation Settings</span>
        </a>
        <a href="#" class="menu-item" data-section="evaluations" onclick="showSection('evaluations', this); return false;">
            <i class="fas fa-clipboard-list"></i>
            <span>View Evaluations</span>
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
