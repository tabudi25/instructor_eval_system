<!-- Users Section -->
<div id="users" class="content-section">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0; color: #333;">User Management</h2>
        <button class="btn" onclick="showModal('addUserModal')">Add New User</button>
    </div>

    <h3 style="margin-top: 30px;">Teachers</h3>
    <div style="margin-top: 12px;">
        @php
            $allCourses = \App\Models\Course::orderBy('name')->get();
            $teachersCollection = method_exists($teachers, 'getCollection') ? $teachers->getCollection() : collect($teachers);
            $teachersByCourseId = $teachersCollection->groupBy('course_id');
        @endphp

        @foreach($allCourses as $course)
            @php
                $courseTeachers = $teachersByCourseId->get($course->id, collect());
            @endphp
            @if($courseTeachers->count() > 0)
                <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08); margin-bottom: 16px;">
                    <h4
                        style="color: #800020; margin: 0 0 15px; cursor: pointer; display: flex; align-items: center; justify-content: space-between; user-select: none;"
                        role="button"
                        tabindex="0"
                        aria-expanded="false"
                        aria-controls="manage-course-{{ $course->id }}-teachers"
                        onclick="toggleCourseTeachers('manage-course-{{ $course->id }}-teachers', this)"
                        onkeypress="if(event.key==='Enter' || event.key===' ') { event.preventDefault(); toggleCourseTeachers('manage-course-{{ $course->id }}-teachers', this); }"
                    >
                        <span><i class="fas fa-book"></i> {{ $course->code }} - {{ $course->name }}</span>
                        <span class="caret" style="transition: transform 0.2s ease; display: inline-flex; align-items: center;">
                            <i class="fas fa-chevron-down"></i>
                        </span>
                    </h4>
                    <div id="manage-course-{{ $course->id }}-teachers" style="display: none;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($courseTeachers as $teacher)
                                    <tr>
                                        <td>{{ $teacher->name }}</td>
                                        <td>{{ $teacher->email }}</td>
                                        <td>{{ ucfirst($teacher->role ?? 'Teacher') }}</td>
                                        <td>
                                            <span class="status-badge {{ $teacher->active ?? true ? 'active' : 'inactive' }}">
                                                {{ ($teacher->active ?? true) ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>{{ $teacher->created_at->format('M d, Y') }}</td>
                                        <td style="white-space: nowrap;">
                                            <button type="button" 
                                                    class="btn btn-small edit-user-btn" 
                                                    data-user-id="{{ $teacher->id }}"
                                                    data-user-name="{{ $teacher->name }}"
                                                    data-user-email="{{ $teacher->email }}"
                                                    data-user-role="{{ $teacher->role }}"
                                                    data-course-id="{{ $teacher->course_id ?? '' }}"
                                                    onclick="if(window.editUser){window.editUser({{ $teacher->id }}, @json($teacher->name), @json($teacher->email), @json($teacher->role), {{ $teacher->course_id ?? 'null' }})}else{AppNotify.info('Please wait for the page to load completely.');}">Update</button>
                                            @if($teacher->active ?? true)
                                                <button class="btn btn-small btn-warning" onclick="toggleUserStatus({{ $teacher->id }})" title="Deactivate User">
                                                    <i class="fas fa-ban"></i> Deactivate
                                                </button>
                                            @else
                                                <button class="btn btn-small btn-success" onclick="toggleUserStatus({{ $teacher->id }})" title="Activate User">
                                                    <i class="fas fa-check"></i> Activate
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        @endforeach

        @php
            $noCourseTeachers = $teachersByCourseId->get(null, collect());
        @endphp
        @if($noCourseTeachers->count() > 0)
            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08); margin-bottom: 16px;">
                <h4
                    style="color: #800020; margin: 0 0 15px; cursor: pointer; display: flex; align-items: center; justify-content: space-between; user-select: none;"
                    role="button"
                    tabindex="0"
                    aria-expanded="false"
                    aria-controls="manage-course-uncategorized-teachers"
                    onclick="toggleCourseTeachers('manage-course-uncategorized-teachers', this)"
                    onkeypress="if(event.key==='Enter' || event.key===' ') { event.preventDefault(); toggleCourseTeachers('manage-course-uncategorized-teachers', this); }"
                >
                    <span><i class="fas fa-book"></i> No Course Assigned</span>
                    <span class="caret" style="transition: transform 0.2s ease; display: inline-flex; align-items: center;">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </h4>
                <div id="manage-course-uncategorized-teachers" style="display: none;">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($noCourseTeachers as $teacher)
                                <tr>
                                    <td>{{ $teacher->name }}</td>
                                    <td>{{ $teacher->email }}</td>
                                    <td>{{ ucfirst($teacher->role ?? 'Teacher') }}</td>
                                    <td>
                                        <span class="status-badge {{ $teacher->active ?? true ? 'active' : 'inactive' }}">
                                            {{ ($teacher->active ?? true) ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>{{ $teacher->created_at->format('M d, Y') }}</td>
                                    <td style="white-space: nowrap;">
                                        <button type="button" 
                                                class="btn btn-small edit-user-btn" 
                                                data-user-id="{{ $teacher->id }}"
                                                data-user-name="{{ $teacher->name }}"
                                                data-user-email="{{ $teacher->email }}"
                                                data-user-role="{{ $teacher->role }}"
                                                data-course-id="{{ $teacher->course_id ?? '' }}"
                                                onclick="if(window.editUser){window.editUser({{ $teacher->id }}, @json($teacher->name), @json($teacher->email), @json($teacher->role), {{ $teacher->course_id ?? 'null' }})}else{AppNotify.info('Please wait for the page to load completely.');}">Update</button>
                                        @if($teacher->active ?? true)
                                            <button class="btn btn-small btn-warning" onclick="toggleUserStatus({{ $teacher->id }})" title="Deactivate User">
                                                <i class="fas fa-ban"></i> Deactivate
                                            </button>
                                        @else
                                            <button class="btn btn-small btn-success" onclick="toggleUserStatus({{ $teacher->id }})" title="Activate User">
                                                <i class="fas fa-check"></i> Activate
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
    @if(method_exists($teachers, 'links'))
        <div style="margin-top: 12px;">{{ $teachers->appends(request()->query())->links() }}</div>
    @endif
    <script>
        if (typeof window.toggleCourseTeachers !== 'function') {
            window.toggleCourseTeachers = function(elementId, headerEl) {
                var container = document.getElementById(elementId);
                if (!container) return;
                var isHidden = container.style.display === 'none' || container.style.display === '';
                container.style.display = isHidden ? 'block' : 'none';
                if (headerEl) {
                    headerEl.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                    var caret = headerEl.querySelector('.caret');
                    if (caret) {
                        caret.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
                    }
                }
            };
        }
    </script>

    <h3 style="margin-top: 30px;">Students</h3>
    @php
        $allCoursesForStudents = \App\Models\Course::orderBy('name')->get();
    @endphp
    <div style="display: flex; align-items: center; gap: 12px; margin: 10px 0 16px;">
        <label for="student-course-filter" style="font-weight: 600; color: #333;">Filter by course:</label>
        <select id="student-course-filter" style="padding: 6px 10px; border: 1px solid #ddd; border-radius: 6px;">
            <option value="">All Courses</option>
            @foreach($allCoursesForStudents as $c)
                <option value="{{ $c->id }}">{{ $c->code }} - {{ $c->name }}</option>
            @endforeach
            <option value="__none__">No Course Assigned</option>
        </select>
    </div>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Year Level</th>
                <th>Subjects</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            @php
                // Ensure course is loaded
                if (!$student->relationLoaded('course') && $student->course_id) {
                    $student->load('course');
                }
            @endphp
            <tr data-course-id="{{ $student->course_id ?? '__none__' }}">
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
                <td style="vertical-align: middle;">
                    @php
                        $subjectsForModal = $student->subjects->map(function ($s) {
                            return [
                                'code' => $s->code,
                                'name' => $s->name,
                                'semester' => $s->pivot->semester ?? $s->semester ?? 'Not set',
                            ];
                        })->values()->all();
                        $subCount = count($subjectsForModal);
                    @endphp
                    @if($subCount > 0)
                        <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 6px;">
                            <span style="font-size: 12px; color: #666;">{{ $subCount }} subject{{ $subCount === 1 ? '' : 's' }}</span>
                            <button type="button"
                                    class="btn btn-small admin-student-subjects-open"
                                    data-student-name="{{ e($student->name) }}"
                                    data-subjects='@json($subjectsForModal)'>
                                Open
                            </button>
                        </div>
                    @else
                        <span style="color: #999; font-size: 13px;">None</span>
                    @endif
                </td>
                <td>
                    <span class="status-badge {{ $student->active ?? true ? 'active' : 'inactive' }}">
                        {{ ($student->active ?? true) ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>{{ $student->created_at->format('M d, Y') }}</td>
                <td style="white-space: nowrap;">
                    @php
                        $subjectIds = $student->subjects->pluck('id')->toArray();
                    @endphp
                    <button type="button" 
                            class="btn btn-small edit-user-btn" 
                            data-user-id="{{ $student->id }}"
                            data-user-name="{{ $student->name }}"
                            data-user-email="{{ $student->email }}"
                            data-user-role="{{ $student->role }}"
                            data-course-id="{{ $student->course_id ?? '' }}"
                            data-year-level="{{ $student->year_level ?? '' }}"
                            data-subject-ids="{{ json_encode($subjectIds) }}"
                            onclick="if(window.editUser){window.editUser({{ $student->id }}, @json($student->name), @json($student->email), @json($student->role), {{ $student->course_id ?? 'null' }}, {{ $student->year_level ?? 'null' }}, @json($subjectIds))}else{AppNotify.info('Please wait for the page to load completely.');}">Update</button>
                    @if($student->active ?? true)
                        <button class="btn btn-small btn-warning" onclick="toggleUserStatus({{ $student->id }})" title="Deactivate User">
                            <i class="fas fa-ban"></i> Deactivate
                        </button>
                    @else
                        <button class="btn btn-small btn-success" onclick="toggleUserStatus({{ $student->id }})" title="Activate User">
                            <i class="fas fa-check"></i> Activate
                        </button>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if(method_exists($students, 'links'))
        <div style="margin-top: 12px;">{{ $students->appends(request()->query())->links() }}</div>
    @endif

    <!-- Student subjects (read-only, by semester) -->
    <div id="studentSubjectsAdminModal" class="modal">
        <div class="modal-content" style="max-width: 520px;">
            <div class="modal-header">
                <h2 style="margin: 0;"><i class="fas fa-book"></i> <span id="studentSubjectsAdminModalTitle">Subjects</span></h2>
                <span class="close" onclick="closeModal('studentSubjectsAdminModal')" role="button" tabindex="0">&times;</span>
            </div>
            <div class="modal-body" id="studentSubjectsAdminModalBody" style="max-height: 70vh; overflow-y: auto;"></div>
        </div>
    </div>

    <script>
        if (typeof window.openAdminStudentSubjectsModal !== 'function') {
            window.openAdminStudentSubjectsModal = function (studentName, subjects) {
                var body = document.getElementById('studentSubjectsAdminModalBody');
                var titleEl = document.getElementById('studentSubjectsAdminModalTitle');
                if (!body) return;
                if (titleEl) titleEl.textContent = studentName || 'Subjects';

                if (!subjects || !subjects.length) {
                    body.innerHTML = '<p style="color:#888; margin:0;">No subjects assigned.</p>';
                    if (typeof showModal === 'function') showModal('studentSubjectsAdminModal');
                    return;
                }

                var bySem = {};
                subjects.forEach(function (s) {
                    var sem = (s && s.semester) ? String(s.semester) : 'Not set';
                    if (!bySem[sem]) bySem[sem] = [];
                    bySem[sem].push(s);
                });

                var order = ['1st Semester', '2nd Semester', 'Mid Year', 'Summer', 'Not set'];
                var sems = Object.keys(bySem).sort(function (a, b) {
                    var ia = order.indexOf(a);
                    var ib = order.indexOf(b);
                    if (ia === -1) ia = 100;
                    if (ib === -1) ib = 100;
                    if (ia !== ib) return ia - ib;
                    return a.localeCompare(b);
                });

                function esc(t) {
                    if (t == null || t === '') return '';
                    var d = document.createElement('div');
                    d.textContent = String(t);
                    return d.innerHTML;
                }

                var html = '';
                sems.forEach(function (sem) {
                    html += '<section style="margin-bottom:22px;">';
                    html += '<h4 style="margin:0 0 10px; color:#800020; font-size:15px; font-weight:600; padding-bottom:8px; border-bottom:2px solid #eee;">' + esc(sem) + '</h4>';
                    html += '<ul style="list-style:none; margin:0; padding:0;">';
                    bySem[sem].forEach(function (s) {
                        html += '<li style="margin-bottom:8px; padding:10px 12px; background:#f8f9fb; border-radius:8px; border:1px solid #eee;">';
                        html += '<strong style="color:#333;">' + esc(s.code) + '</strong>';
                        if (s.name) html += '<span style="color:#555; margin-left:6px;"> — ' + esc(s.name) + '</span>';
                        html += '</li>';
                    });
                    html += '</ul></section>';
                });
                body.innerHTML = html;
                if (typeof showModal === 'function') showModal('studentSubjectsAdminModal');
            };
        }

        (function () {
            var usersEl = document.getElementById('users');
            if (!usersEl || usersEl.dataset.subjectsModalBound === '1') return;
            usersEl.dataset.subjectsModalBound = '1';
            usersEl.addEventListener('click', function (e) {
                var btn = e.target.closest('.admin-student-subjects-open');
                if (!btn) return;
                var name = btn.getAttribute('data-student-name') || '';
                var raw = btn.getAttribute('data-subjects') || '[]';
                var subjects = [];
                try {
                    subjects = JSON.parse(raw);
                } catch (err) {
                    subjects = [];
                }
                window.openAdminStudentSubjectsModal(name, subjects);
            });
        })();
    </script>
    <script>
        (function () {
            var select = document.getElementById('student-course-filter');
            if (!select) return;
            var table = select.closest('.content-section').querySelectorAll('table')[1] || select.closest('.content-section').querySelector('table');
            var tbody = table ? table.querySelector('tbody') : null;
            if (!tbody) return;
            function applyStudentFilter() {
                var val = select.value;
                var rows = tbody.querySelectorAll('tr');
                rows.forEach(function (row) {
                    var cid = row.getAttribute('data-course-id') || '';
                    var show = !val || cid === val || (val === '__none__' && (cid === '' || cid === '__none__'));
                    row.style.display = show ? '' : 'none';
                });
            }
            select.addEventListener('change', applyStudentFilter);
        })();
    </script>
</div>
