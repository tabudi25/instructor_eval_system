<!-- Add Teacher Modal -->
<div id="addTeacherModal" class="modal">
    <div class="modal-content">
        <div class="modal-header"><h3 style="margin:0;">Add Teacher</h3><span class="close" onclick="closeModal('addTeacherModal')">&times;</span></div>
        <div class="modal-body">
            <form method="POST" action="{{ route('dean.teachers.store') }}">
                @csrf
                <div class="form-group"><label>Name</label><input class="full" name="name" placeholder="Teacher name" required></div>
                <div class="form-group"><label>Email</label><input class="full" type="email" name="email" placeholder="Teacher email" required></div>
                <div class="form-group"><label>Password</label><input class="full" type="password" name="password" placeholder="Password" required></div>
                <button type="submit" class="full">Add Teacher</button>
            </form>
        </div>
    </div>
</div>

<!-- Update Teacher Modal -->
<div id="updateTeacherModal" class="modal">
    <div class="modal-content">
        <div class="modal-header"><h3 style="margin:0;">Update Teacher</h3><span class="close" onclick="closeModal('updateTeacherModal')">&times;</span></div>
        <div class="modal-body">
            <form method="POST" id="updateTeacherForm">
                @csrf
                @method('PUT')
                <div class="form-group"><label>Name</label><input class="full" id="update_teacher_name" name="name" required readonly="readonly"></div>
                <div class="form-group"><label>Email</label><input class="full" type="email" id="update_teacher_email" name="email" required></div>
                <div class="form-group"><label>New Password (optional)</label><input class="full" type="password" name="password" placeholder="New password (optional)"></div>
                <div class="form-group"><label><input type="checkbox" id="update_teacher_active" name="active" value="1"> Active</label></div>
                <button type="submit" class="full">Update Teacher</button>
            </form>
        </div>
    </div>
</div>

<!-- Assign Subjects Modal -->
<div id="assignSubjectsModal" class="modal">
    <div class="modal-content">
        <div class="modal-header"><h3 style="margin:0;">Assign Student Subjects</h3><span class="close" onclick="closeModal('assignSubjectsModal')">&times;</span></div>
        <div class="modal-body">
            <form method="POST" action="{{ route('dean.students.assign-subjects') }}" id="assignSubjectsForm">
                @csrf
                <input type="hidden" name="student_id" id="assign_student_id">
                <div class="form-group"><label>Year Level</label><select id="assign_year_level" name="year_level" class="full" onchange="loadAssignSubjects()"><option value="1">1st Year</option><option value="2">2nd Year</option><option value="3">3rd Year</option><option value="4">4th Year</option></select></div>
                <div class="form-group"><label>Semester</label><select id="assign_semester" name="semester" class="full" onchange="loadAssignSubjects()"><option value="1st Semester">1st Sem</option><option value="2nd Semester">2nd Sem</option></select></div>
                <div class="form-group"><label>Subjects</label><div id="assign_subjects_list" class="full modal-subjects-list"><div class="muted">Select year level to load subjects.</div></div></div>
                <button type="submit" class="full">Save Subjects</button>
            </form>
        </div>
    </div>
</div>

<!-- Assign Teacher to Subjects Modal -->
<div id="assignTeacherModal" class="modal">
    <div class="modal-content">
        <div class="modal-header"><h3 style="margin:0;">Assign Teacher to Subjects</h3><span class="close" onclick="closeModal('assignTeacherModal')">&times;</span></div>
        <div class="modal-body">
            <form method="POST" action="{{ route('dean.subjects.assign-teacher') }}" id="assignTeacherForm">
                @csrf
                <div class="form-group"><label>Year Level</label><select id="assign_teacher_year_level" class="full" onchange="loadTeacherSubjects()"><option value="1">1st Year</option><option value="2">2nd Year</option><option value="3">3rd Year</option><option value="4">4th Year</option></select></div>
                <div class="form-group"><label>Semester</label><select id="assign_teacher_semester" class="full" onchange="loadTeacherSubjects()"><option value="1st Semester">1st Sem</option><option value="2nd Semester">2nd Sem</option></select></div>
                <div class="form-group"><label>Teacher</label><select id="assign_teacher_teacher_id" name="teacher_id" class="full" onchange="loadTeacherSubjects()"></select></div>
                <div id="assign_teacher_scope_hint" class="muted" style="margin-top:-8px; margin-bottom:10px;"></div>
                <div id="assign_teacher_filter_note" class="muted" style="margin-top:-8px; margin-bottom:10px;"></div>
                <div class="form-group"><label>Subjects</label><div id="assign_teacher_subjects_list" class="full modal-subjects-list"><div class="muted">Select year/semester/teacher to load subjects.</div></div></div>
                <button type="submit" class="full">Save Teacher Assignments</button>
            </form>
        </div>
    </div>
</div>

<div id="viewTeacherSubjectsModal" class="modal"><div class="modal-content"><div class="modal-header"><h3 style="margin:0;">Assigned Subjects</h3><span class="close" onclick="closeModal('viewTeacherSubjectsModal')">&times;</span></div><div class="modal-body"><div id="view_teacher_subjects_container" class="muted">Loading...</div></div></div></div>
<div id="viewStudentSubjectsModal" class="modal"><div class="modal-content"><div class="modal-header"><h3 style="margin:0;">Student Subject Details</h3><span class="close" onclick="closeModal('viewStudentSubjectsModal')">&times;</span></div><div class="modal-body"><div id="view_student_subjects_container" class="muted">Loading...</div></div></div></div>

<script>
window.deanTeacherPoolMajor = @json($deanTeacherPoolMajor ?? []);
window.deanTeacherPoolMinor = @json($deanTeacherPoolMinor ?? []);
window.deanAssignTeacherDefaultScope = @json($teacherView ?? 'major');
window.deanTeachersAssignOptionsUrl = @json(route('dean.teachers.assign-options'));
function showModal(modalId) { const m = document.getElementById(modalId); if (m) m.classList.add('show'); }
function closeModal(modalId) { const m = document.getElementById(modalId); if (m) m.classList.remove('show'); }
function openUpdateTeacherModal(btn) { const id = btn ? btn.getAttribute('data-id') : null; if (!id) return; document.getElementById('updateTeacherForm').action = '/dean/teachers/' + id; document.getElementById('update_teacher_name').value = btn.getAttribute('data-name') || ''; document.getElementById('update_teacher_email').value = btn.getAttribute('data-email') || ''; document.getElementById('update_teacher_active').checked = btn.getAttribute('data-active') === '1'; showModal('updateTeacherModal'); }
window.onclick = function(event) { if (event.target.classList && event.target.classList.contains('modal')) event.target.classList.remove('show'); };
let assignSubjectIdsCache = [];
function openAssignSubjectsModal(studentId, yearLevel, subjectSemesters) { assignSubjectIdsCache = Array.isArray(subjectSemesters) ? subjectSemesters : []; document.getElementById('assign_student_id').value = studentId; document.getElementById('assign_year_level').value = yearLevel || 1; showModal('assignSubjectsModal'); loadAssignSubjects(); }
function loadAssignSubjects() { const y = document.getElementById('assign_year_level').value; const sem = document.getElementById('assign_semester').value; const list = document.getElementById('assign_subjects_list'); if (!list) return; list.innerHTML = '<div class="muted">Loading subjects...</div>'; fetch(`/dean/subjects/by-course-year?year_level=${encodeURIComponent(y)}&semester=${encodeURIComponent(sem)}`).then(r => r.json()).then(subjects => { if (!Array.isArray(subjects) || subjects.length === 0) { list.innerHTML = '<div class="muted">No subjects found for this year level.</div>'; return; } let html = ''; subjects.forEach(s => { const checked = assignSubjectIdsCache.some(x => String(x.id) === String(s.id) && x.semester === s.semester); html += `<label style="display:flex; align-items:center; gap:10px; margin:8px 0;"><input type="checkbox" name="subject_ids[]" value="${s.id}" ${checked ? 'checked' : ''}><span>${s.code} - ${s.name}</span></label>`; }); list.innerHTML = html; }).catch(() => { list.innerHTML = '<div class="muted" style="color:#c62828;">Error loading subjects.</div>'; }); }
var assignTeacherSubjectsCache = {}; var assignTeacherLastRenderedContext = null;
var assignTeacherAssignmentScope = 'major';
var deanDepartmentId = @json($dean->course_id ?? null);
function populateDeanAssignTeacherSelectFromPool(pool) {
    var sel = document.getElementById('assign_teacher_teacher_id');
    if (!sel) return;
    sel.innerHTML = '';
    if (!pool || !pool.length) {
        var o = document.createElement('option');
        o.value = '';
        o.textContent = 'No teachers available';
        sel.appendChild(o);
        return;
    }
    pool.forEach(function (t) {
        var o = document.createElement('option');
        o.value = String(t.id);
        o.setAttribute('data-course-id', t.course_id != null ? String(t.course_id) : '');
        var isDean = t.is_dean_self === true || t.role === 'dean';
        o.textContent = (isDean ? 'Dean - ' : '') + (t.name || ('Teacher #' + t.id));
        sel.appendChild(o);
    });
}
function assignTeacherCacheKey(t, y, s) { return String(t) + '|' + String(y) + '|' + String(s); }
function snapshotAssignTeacherListToCache(ctx) { if (!ctx || !ctx.teacherId) return; var list = document.getElementById('assign_teacher_subjects_list'); if (!list) return; var key = assignTeacherCacheKey(ctx.teacherId, ctx.year, ctx.sem); var selected = []; list.querySelectorAll('input[type="checkbox"][data-subject-id]').forEach(cb => { if (cb.checked) selected.push(parseInt(cb.getAttribute('data-subject-id'), 10)); }); assignTeacherSubjectsCache[key] = selected; }
function collectAssignTeacherSubjectIdsForTeacher(teacherId) { var tid = String(teacherId), set = {}; Object.keys(assignTeacherSubjectsCache).forEach(k => { var p = k.split('|'); if (p[0] !== tid) return; assignTeacherSubjectsCache[k].forEach(id => set[id] = true); }); return Object.keys(set).map(id => parseInt(id, 10)); }
function openAssignTeacherModalAfterPoolReady() {
    var hint = document.getElementById('assign_teacher_scope_hint');
    if (hint) {
        hint.textContent = assignTeacherAssignmentScope === 'minor'
            ? 'Assignment mode: minor / shared subjects — full teacher list (no department filter).'
            : 'Assignment mode: major subjects — only teachers from your department are listed.';
    }
    var t = document.getElementById('assign_teacher_teacher_id');
    if (t && t.options.length > 0) t.value = t.options[0].value;
    showModal('assignTeacherModal');
    loadTeacherSubjects();
}
function openAssignTeacherModal(scope) {
    assignTeacherSubjectsCache = {};
    assignTeacherLastRenderedContext = null;
    assignTeacherAssignmentScope = scope || window.deanAssignTeacherDefaultScope || 'major';
    if (assignTeacherAssignmentScope !== 'major' && assignTeacherAssignmentScope !== 'minor') {
        assignTeacherAssignmentScope = 'major';
    }
    var sel = document.getElementById('assign_teacher_teacher_id');
    if (assignTeacherAssignmentScope === 'minor') {
        if (sel) {
            sel.innerHTML = '';
            var loading = document.createElement('option');
            loading.value = '';
            loading.textContent = 'Loading all teachers…';
            sel.appendChild(loading);
        }
        var url = (window.deanTeachersAssignOptionsUrl || '/dean/teachers/assign-options') + '?scope=minor';
        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                populateDeanAssignTeacherSelectFromPool(data.teachers || []);
                openAssignTeacherModalAfterPoolReady();
            })
            .catch(function () {
                populateDeanAssignTeacherSelectFromPool(window.deanTeacherPoolMinor || []);
                openAssignTeacherModalAfterPoolReady();
            });
        return;
    }
    var pool = window.deanTeacherPoolMajor || [];
    populateDeanAssignTeacherSelectFromPool(pool);
    openAssignTeacherModalAfterPoolReady();
}
function updateTeacherOptionsBySelectedSubjectTypes() {
    var list = document.getElementById('assign_teacher_subjects_list');
    var teacherSelect = document.getElementById('assign_teacher_teacher_id');
    var note = document.getElementById('assign_teacher_filter_note');
    if (!list || !teacherSelect) return;
    var scopeMinor = assignTeacherAssignmentScope === 'minor';
    if (scopeMinor) {
        Array.from(teacherSelect.options).forEach(function (opt) { opt.hidden = false; });
        if (note) {
            note.textContent = 'Minor mode: every teacher stays visible. Major/minor subject rules are still enforced when you save.';
        }
        return;
    }
    var checked = Array.from(list.querySelectorAll('input[type="checkbox"][data-subject-id]:checked'));
    var hasMajor = checked.some(function (cb) { return (cb.getAttribute('data-subject-type') || 'major') === 'major'; });
    Array.from(teacherSelect.options).forEach(function (opt) {
        if (!opt.value) {
            opt.hidden = false;
            return;
        }
        var teacherCourseId = opt.getAttribute('data-course-id');
        var sameDepartment = String(teacherCourseId || '') === String(deanDepartmentId || '');
        var allow = !hasMajor || sameDepartment;
        opt.hidden = !allow;
    });
    if (teacherSelect.selectedOptions.length > 0 && teacherSelect.selectedOptions[0].hidden) {
        var firstVisible = Array.from(teacherSelect.options).find(function (opt) { return !opt.hidden; });
        teacherSelect.value = firstVisible ? firstVisible.value : '';
    }
    if (note) {
        note.textContent = hasMajor
            ? 'You selected a major subject: only teachers from your department are shown.'
            : 'Minor subjects only: all teachers in the list are available.';
    }
}
function loadTeacherSubjects() { snapshotAssignTeacherListToCache(assignTeacherLastRenderedContext); var y = document.getElementById('assign_teacher_year_level').value; var sem = document.getElementById('assign_teacher_semester').value; var tid = document.getElementById('assign_teacher_teacher_id').value; var list = document.getElementById('assign_teacher_subjects_list'); if (!list) return; list.innerHTML = '<div class="muted">Loading subjects...</div>'; fetch('/dean/subjects/by-course-year?year_level=' + encodeURIComponent(y) + '&semester=' + encodeURIComponent(sem)).then(r => r.json()).then(subjects => { if (!Array.isArray(subjects) || subjects.length === 0) { list.innerHTML = '<div class="muted">No subjects found for this year/semester.</div>'; assignTeacherLastRenderedContext = null; updateTeacherOptionsBySelectedSubjectTypes(); return; } var key = assignTeacherCacheKey(tid, y, sem); var hasCache = Object.prototype.hasOwnProperty.call(assignTeacherSubjectsCache, key); var html = ''; subjects.forEach(s => { var sid = parseInt(s.id, 10); var assignedTid = s.teacher_id != null ? parseInt(s.teacher_id, 10) : null; var curTid = parseInt(tid, 10); var checked = hasCache ? assignTeacherSubjectsCache[key].indexOf(sid) !== -1 : assignedTid === curTid; var subjectType = (s.subject_type || 'major'); html += '<label style="display:flex; align-items:center; gap:10px; margin:8px 0;"><input type="checkbox" data-subject-id="' + sid + '" data-subject-type="' + subjectType + '" value="' + sid + '"' + (checked ? ' checked' : '') + '><span>' + s.code + ' - ' + s.name + ' <span class="muted">(' + subjectType.toUpperCase() + ')</span></span></label>'; }); list.innerHTML = html; list.querySelectorAll('input[type="checkbox"][data-subject-id]').forEach(function (cb) { cb.addEventListener('change', updateTeacherOptionsBySelectedSubjectTypes); }); assignTeacherLastRenderedContext = { teacherId: String(tid), year: String(y), sem: sem }; updateTeacherOptionsBySelectedSubjectTypes(); }).catch(() => { list.innerHTML = '<div class="muted" style="color:#c62828;">Error loading subjects.</div>'; assignTeacherLastRenderedContext = null; updateTeacherOptionsBySelectedSubjectTypes(); }); }
function escapeHtml(str) { return String(str ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;', "'":'&#039;'}[m])); }
function openViewTeacherSubjectsModal(teacherId) { const c = document.getElementById('view_teacher_subjects_container'); if (c) c.innerHTML = 'Loading...'; showModal('viewTeacherSubjectsModal'); fetch('/dean/teachers/' + teacherId + '/subjects').then(r => r.json()).then(data => { if (!c) return; const subs = (data && Array.isArray(data.subjects)) ? data.subjects : []; if (subs.length === 0) { c.innerHTML = '<div class="muted">No subjects assigned to this teacher.</div>'; return; } let html = '<table style="width:100%; border-collapse:collapse;"><thead><tr><th style="background:#800020; color:#fff; padding:10px; text-align:left;">Code</th><th style="background:#800020; color:#fff; padding:10px; text-align:left;">Name</th><th style="background:#800020; color:#fff; padding:10px; text-align:left;">Year</th><th style="background:#800020; color:#fff; padding:10px; text-align:left;">Semester</th></tr></thead><tbody>'; subs.forEach(s => { html += `<tr><td style="padding:10px; border-bottom:1px solid #eee;">${escapeHtml(s.code)}</td><td style="padding:10px; border-bottom:1px solid #eee;">${escapeHtml(s.name)}</td><td style="padding:10px; border-bottom:1px solid #eee;">${escapeHtml(s.year_level)}</td><td style="padding:10px; border-bottom:1px solid #eee;">${escapeHtml(s.semester)}</td></tr>`; }); html += '</tbody></table>'; c.innerHTML = html; }).catch(() => { if (c) c.innerHTML = '<div class="muted" style="color:#c62828;">Error loading subjects.</div>'; }); }
function openStudentSubjectsModal(studentName, subjects) { const c = document.getElementById('view_student_subjects_container'); if (!c) return; const list = Array.isArray(subjects) ? subjects : []; let html = '<h4 style="margin-top:0; margin-bottom:12px;">' + escapeHtml(studentName || 'Student') + '</h4>'; if (list.length === 0) { c.innerHTML = html + '<div class="muted">No subjects assigned.</div>'; showModal('viewStudentSubjectsModal'); return; } html += '<table style="width:100%; border-collapse:collapse;"><thead><tr><th style="background:#800020; color:#fff; padding:10px; text-align:left;">Code</th><th style="background:#800020; color:#fff; padding:10px; text-align:left;">Name</th><th style="background:#800020; color:#fff; padding:10px; text-align:left;">Year</th><th style="background:#800020; color:#fff; padding:10px; text-align:left;">Semester</th></tr></thead><tbody>'; list.forEach(s => { html += `<tr><td style="padding:10px; border-bottom:1px solid #eee;">${escapeHtml(s.code || '-')}</td><td style="padding:10px; border-bottom:1px solid #eee;">${escapeHtml(s.name || '-')}</td><td style="padding:10px; border-bottom:1px solid #eee;">${escapeHtml(s.year_level || '-')}</td><td style="padding:10px; border-bottom:1px solid #eee;">${escapeHtml(s.semester || '-')}</td></tr>`; }); html += '</tbody></table>'; c.innerHTML = html; showModal('viewStudentSubjectsModal'); }
function openStudentSubjectsModalFromButton(button) { if (!button) return; const name = button.getAttribute('data-student-name') || 'Student'; const raw = button.getAttribute('data-subjects') || '[]'; let subjects = []; try { subjects = JSON.parse(raw); } catch (e) { console.error('Invalid subjects payload', e); } openStudentSubjectsModal(name, subjects); }
document.addEventListener('DOMContentLoaded', function () {
    var assignTeacherForm = document.getElementById('assignTeacherForm');
    if (assignTeacherForm) {
        assignTeacherForm.addEventListener('submit', function (e) {
            e.preventDefault();
            snapshotAssignTeacherListToCache(assignTeacherLastRenderedContext);
            var teacherId = document.getElementById('assign_teacher_teacher_id').value;
            if (!teacherId) { if (typeof AppNotify !== 'undefined') AppNotify.warning('Please select a teacher.'); return; }
            var ids = collectAssignTeacherSubjectIdsForTeacher(teacherId);
            if (ids.length === 0) { if (typeof AppNotify !== 'undefined') AppNotify.warning('Select at least one subject to assign.'); return; }
            assignTeacherForm.querySelectorAll('input.assign-teacher-subject-hidden').forEach(n => n.remove());
            ids.forEach(function (id) { var h = document.createElement('input'); h.type = 'hidden'; h.name = 'subject_ids[]'; h.className = 'assign-teacher-subject-hidden'; h.value = String(id); assignTeacherForm.appendChild(h); });
            assignTeacherForm.submit();
        });
    }
});
</script>
