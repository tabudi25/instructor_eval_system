@extends('layouts.teacher')

@php
    $pageTitle = 'All Evaluations';
    $activeNav = 'evaluations';
    $heading = 'All Evaluations';
@endphp

@section('content')
    <div class="stats-box">
        <p class="muted" style="margin-bottom: 10px;">Each row is one anonymous submission. Course shown is your department only (not the student program). Written comments in details are anonymous (no student names).</p>
        <table>
            <thead><tr><th>Submission</th><th>Department (your course)</th><th>Submitted</th><th>Average</th><th></th></tr></thead>
            <tbody>
                @forelse($allEvaluations as $evaluation)
                    <tr>
                        <td>#{{ $loop->iteration }}</td>
                        <td>
                            @php
                                $courseLabel = 'N/A';
                                if ($evaluation->teacher) {
                                    if ($evaluation->teacher->course) {
                                        $courseLabel = $evaluation->teacher->course->code . ' - ' . $evaluation->teacher->course->name;
                                    } elseif ($evaluation->teacher->taughtSubjects && $evaluation->teacher->taughtSubjects->count() > 0) {
                                        $teacherSubject = $evaluation->teacher->taughtSubjects->first();
                                        if ($teacherSubject && $teacherSubject->course) {
                                            $courseLabel = $teacherSubject->course->code . ' - ' . $teacherSubject->course->name;
                                        }
                                    }
                                }
                            @endphp
                            {{ $courseLabel }}
                        </td>
                        <td>{{ $evaluation->updated_at->format('M d, Y H:i') }}</td>
                        <td>
                            @php $ans = $evaluation->answers; $avg = is_array($ans) && count($ans) > 0 ? array_sum($ans) / count($ans) : 0; @endphp
                            <strong style="color: {{ $avg >= 4 ? '#800020' : ($avg >= 3 ? 'orange' : 'red') }};">{{ number_format($avg, 1) }} / 5.0</strong>
                        </td>
                        <td><button type="button" class="btn-small" onclick="viewEvaluationDetails({{ $evaluation->id }})">Details</button></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted" style="text-align:center;">No evaluations available yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if(method_exists($allEvaluations, 'links'))
            <div style="margin-top: 12px;">{{ $allEvaluations->appends(request()->query())->links() }}</div>
        @endif
    </div>

    <div id="evaluationDetailsModal" class="modal"><div class="modal-content"><span class="close" onclick="closeModal('evaluationDetailsModal')">&times;</span><h2>Evaluation Details</h2><div id="evaluationDetailsContent"></div></div></div>
@endsection

@section('scripts')
<script>
function showModal(modalId) { document.getElementById(modalId).style.display = 'block'; }
function closeModal(modalId) { document.getElementById(modalId).style.display = 'none'; }

var teacherWrittenComments = [];
var teacherWrittenCommentIndex = 0;

function escapeHtmlTeacher(text) {
    if (text == null) return '';
    var map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return String(text).replace(/[&<>"']/g, function (m) { return map[m]; });
}

function teacherWrittenCommentRender() {
    var box = document.getElementById('teacherCommentBox');
    var prevBtn = document.getElementById('teacherCommentPrev');
    var nextBtn = document.getElementById('teacherCommentNext');
    if (!box) return;
    if (!teacherWrittenComments.length) {
        box.innerHTML = '<p class="muted" style="margin:0;">No written comments for your visible evaluations yet.</p>';
        if (prevBtn) prevBtn.style.visibility = 'hidden';
        if (nextBtn) nextBtn.style.visibility = 'hidden';
        return;
    }
    if (prevBtn) prevBtn.style.visibility = 'visible';
    if (nextBtn) nextBtn.style.visibility = 'visible';
    var c = teacherWrittenComments[teacherWrittenCommentIndex];
    box.innerHTML = '<p style="margin:0; line-height:1.55; white-space:pre-wrap;">' + escapeHtmlTeacher(c.text) + '</p>' +
        '<small style="display:block; margin-top:10px; color:#666;">' + escapeHtmlTeacher(c.date || '') + '</small>';
}

function teacherWrittenCommentPrev() {
    if (!teacherWrittenComments.length) return;
    teacherWrittenCommentIndex = (teacherWrittenCommentIndex - 1 + teacherWrittenComments.length) % teacherWrittenComments.length;
    teacherWrittenCommentRender();
}

function teacherWrittenCommentNext() {
    if (!teacherWrittenComments.length) return;
    teacherWrittenCommentIndex = (teacherWrittenCommentIndex + 1) % teacherWrittenComments.length;
    teacherWrittenCommentRender();
}

function viewEvaluationDetails(evaluationId) {
    fetch('/teacher/evaluation/' + evaluationId + '/details')
        .then(function (response) { return response.json(); })
        .then(function (data) {
            if (data.error) {
                AppNotify.error(data.error || 'Unable to load details');
                return;
            }
            teacherWrittenComments = Array.isArray(data.written_comments) ? data.written_comments : [];
            var startIdx = teacherWrittenComments.findIndex(function (c) { return Number(c.evaluation_id) === Number(evaluationId); });
            teacherWrittenCommentIndex = startIdx >= 0 ? startIdx : 0;

            var html = '<div class="stats-box">';
            html += '<p><strong>Evaluator:</strong> ' + escapeHtmlTeacher(data.evaluator || 'Anonymous student') + '</p>';
            html += '<p><strong>Department (your course):</strong> ' + escapeHtmlTeacher(data.course) + '</p>';
            html += '<p><strong>Submitted:</strong> ' + escapeHtmlTeacher(data.submitted_at) + '</p>';
            html += '<p><strong>Average Rating:</strong> <span style="font-size:1.5em; color:' + (data.average_rating >= 4 ? '#800020' : (data.average_rating >= 3 ? 'orange' : 'red')) + ';">' + Number(data.average_rating).toFixed(2) + ' / 5.0</span></p>';
            html += '</div>';
            html += '<h3 style="margin:16px 0 8px;">Detailed Responses:</h3><table style="width:100%;"><thead><tr><th>Question</th><th>Rating</th></tr></thead><tbody>';
            (data.answers || []).forEach(function (answer) {
                html += '<tr><td>' + escapeHtmlTeacher(answer.question) + '</td><td><strong>' + escapeHtmlTeacher(answer.answer) + '</strong></td></tr>';
            });
            html += '</tbody></table>';
            html += '<div style="margin-top:20px; padding-top:16px; border-top:1px solid #e8e8e8;">';
            html += '<h3 style="margin:0 0 8px; font-size:1.05em;">Anonymous written comments</h3>';
            html += '<div style="display:flex; align-items:stretch; gap:10px; margin-top:6px; flex-wrap:nowrap;">';
            html += '<button type="button" id="teacherCommentPrev" onclick="teacherWrittenCommentPrev()" style="flex:0 0 auto; min-width:40px; font-size:18px; font-weight:bold;" aria-label="Previous comment">←</button>';
            html += '<div id="teacherCommentBox" style="flex:1; min-width:0; border:1px solid #e0e0e0; border-radius:8px; padding:12px 14px; min-height:72px; overflow:hidden; word-wrap:break-word; background:#fafafa;"></div>';
            html += '<button type="button" id="teacherCommentNext" onclick="teacherWrittenCommentNext()" style="flex:0 0 auto; min-width:40px; font-size:18px; font-weight:bold;" aria-label="Next comment">→</button>';
            html += '</div>';
            html += '<p class="muted" style="margin:8px 0 0; font-size:12px;"><i class="fas fa-user-shield"></i> Student identities are not shown.</p>';
            html += '</div>';
            document.getElementById('evaluationDetailsContent').innerHTML = html;
            teacherWrittenCommentRender();
            showModal('evaluationDetailsModal');
        })
        .catch(function (error) { AppNotify.error('Error loading evaluation details'); console.error(error); });
}
window.onclick = function(event) { if (event.target.classList.contains('modal')) event.target.style.display = 'none'; };
</script>
@endsection
