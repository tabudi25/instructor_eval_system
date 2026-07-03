@extends('layouts.dean')

@php
    $pageTitle = 'Manage Teachers';
    $pageHeading = 'Manage Teachers';
    $activeNav = 'teachers';
    $tv = $teacherView ?? 'major';
@endphp

@section('head')
<style>
    .dean-teacher-tabs { display: flex; gap: 0; margin-bottom: 16px; border-radius: 10px; overflow: hidden; border: 1px solid #ddd; max-width: 520px; }
    .dean-teacher-tabs a {
        flex: 1; text-align: center; padding: 12px 16px; text-decoration: none; font-weight: 600; color: #555; background: #f0f0f0; border-right: 1px solid #ddd;
    }
    .dean-teacher-tabs a:last-child { border-right: none; }
    .dean-teacher-tabs a.active { background: linear-gradient(180deg, #800020 0%, #5a0015 100%); color: #fff; }
    .dean-teacher-tabs a:hover:not(.active) { background: #e8e8e8; color: #222; }
    .dean-teacher-panel { display: none; }
    .dean-teacher-panel.active { display: block; }
    .dean-teacher-search { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 12px; }
    .dean-teacher-search input[type="text"] { min-width: 200px; flex: 1; max-width: 320px; }
</style>
@endsection

@section('content')
    <div class="panel">
        <h3>Add Teacher</h3>
        <p class="muted" style="margin-top:0;">Adds a teacher account in <strong>your department</strong> only.</p>
        <button type="button" onclick="showModal('addTeacherModal')"><i class="fas fa-user-plus"></i> Add Teacher</button>
    </div>

    <div class="panel">
        <h3>Teachers &amp; subject assignment</h3>
        <p class="muted" style="margin-top:0;">Use <strong>Major</strong> for department-only staff. Use <strong>Minor</strong> to browse all teachers (e.g. shared GEC / NSTP instructors).</p>

        <div class="dean-teacher-tabs">
            <a href="{{ request()->fullUrlWithQuery(['teacher_view' => 'major']) }}" class="{{ $tv === 'major' ? 'active' : '' }}"><i class="fas fa-building"></i> Major (department)</a>
            <a href="{{ request()->fullUrlWithQuery(['teacher_view' => 'minor']) }}" class="{{ $tv === 'minor' ? 'active' : '' }}"><i class="fas fa-globe"></i> Minor (all departments)</a>
        </div>

        <div class="dean-teacher-panel {{ $tv === 'major' ? 'active' : '' }}" id="dean-panel-major">
            <h4 style="margin:0 0 10px; color:#800020;">Department teachers</h4>
            <form method="get" action="{{ route('dean.teachers') }}" class="dean-teacher-search">
                <input type="hidden" name="teacher_view" value="major">
                @if(request()->filled('minor_q'))
                    <input type="hidden" name="minor_q" value="{{ request('minor_q') }}">
                @endif
                <input type="text" name="major_q" value="{{ request('major_q') }}" placeholder="Search name or email…" autocomplete="off">
                <button type="submit"><i class="fas fa-search"></i> Search</button>
                @if(request()->filled('major_q'))
                    <a href="{{ route('dean.teachers', array_merge(request()->except(['major_q', 'major_page']), ['teacher_view' => 'major'])) }}" class="muted" style="text-decoration:underline;">Clear</a>
                @endif
            </form>
            <div class="row" style="margin: 0 0 12px;">
                <button type="button" onclick="openAssignTeacherModal('major')"><i class="fas fa-user-check"></i> Assign teacher to subjects (major mode)</button>
            </div>
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                @forelse($teachers as $teacher)
                    <tr>
                        <td>{{ $teacher->name }}</td>
                        <td>{{ $teacher->email }}</td>
                        <td>{{ ($teacher->active ?? true) ? 'Active' : 'Inactive' }}</td>
                        <td>
                            <button type="button" class="update-teacher-btn" onclick="openUpdateTeacherModal(this)" data-id="{{ $teacher->id }}" data-name="{{ e($teacher->name) }}" data-email="{{ e($teacher->email) }}" data-active="{{ ($teacher->active ?? true) ? '1' : '0' }}">Update</button>
                            <button type="button" onclick="openViewTeacherSubjectsModal({{ $teacher->id }})">View Subjects</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">No teachers match your search in your department.</td></tr>
                @endforelse
                </tbody>
            </table>
            @if(method_exists($teachers, 'links'))
                <div style="margin-top:12px;">{{ $teachers->onEachSide(1)->links() }}</div>
            @endif
        </div>

        <div class="dean-teacher-panel {{ $tv === 'minor' ? 'active' : '' }}" id="dean-panel-minor">
            <h4 style="margin:0 0 10px; color:#800020;">All teachers (cross-department)</h4>
            <form method="get" action="{{ route('dean.teachers') }}" class="dean-teacher-search">
                <input type="hidden" name="teacher_view" value="minor">
                @if(request()->filled('major_q'))
                    <input type="hidden" name="major_q" value="{{ request('major_q') }}">
                @endif
                <input type="text" name="minor_q" value="{{ request('minor_q') }}" placeholder="Search name or email…" autocomplete="off">
                <button type="submit"><i class="fas fa-search"></i> Search</button>
                @if(request()->filled('minor_q'))
                    <a href="{{ route('dean.teachers', array_merge(request()->except(['minor_q', 'minor_page']), ['teacher_view' => 'minor'])) }}" class="muted" style="text-decoration:underline;">Clear</a>
                @endif
            </form>
            <div class="row" style="margin: 0 0 12px;">
                <button type="button" onclick="openAssignTeacherModal('minor')"><i class="fas fa-user-check"></i> Assign teacher to subjects (minor mode)</button>
            </div>
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Department</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                @forelse(($minorTeachersPaginated ?? collect()) as $teacher)
                    <tr>
                        <td>{{ $teacher->name }}</td>
                        <td>{{ $teacher->email }}</td>
                        <td>
                            @if(!empty($teacher->department_name) || !empty($teacher->department_code))
                                {{ $teacher->department_code ?? '—' }} — {{ $teacher->department_name ?? '—' }}
                            @elseif($teacher->relationLoaded('course') && $teacher->course)
                                {{ $teacher->course->code }} — {{ $teacher->course->name }}
                            @elseif($teacher->course_id)
                                <span class="muted">Course #{{ $teacher->course_id }}</span>
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ ($teacher->active ?? true) ? 'Active' : 'Inactive' }}</td>
                        <td>
                            @if((int)($teacher->course_id ?? 0) === (int)($dean->course_id ?? 0))
                                <button type="button" class="update-teacher-btn" onclick="openUpdateTeacherModal(this)" data-id="{{ $teacher->id }}" data-name="{{ e($teacher->name) }}" data-email="{{ e($teacher->email) }}" data-active="{{ ($teacher->active ?? true) ? '1' : '0' }}">Update</button>
                            @else
                                <span class="muted" style="font-size:12px;">View / assign only</span>
                            @endif
                            <button type="button" onclick="openViewTeacherSubjectsModal({{ $teacher->id }})">View Subjects</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No teachers found.</td></tr>
                @endforelse
                </tbody>
            </table>
            @if(isset($minorTeachersPaginated) && method_exists($minorTeachersPaginated, 'links'))
                <div style="margin-top:12px;">{{ $minorTeachersPaginated->onEachSide(1)->links() }}</div>
            @endif
        </div>
    </div>
@endsection
