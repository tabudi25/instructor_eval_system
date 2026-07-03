<!-- Evaluations Section -->
<div id="evaluations" class="content-section">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom: 20px;">
        <h2 style="margin:0; color: #333;">Evaluation Results</h2>
        <form method="GET" action="{{ route('admin.dashboard') }}" style="display:flex; align-items:center; gap:8px;">
            <label for="adminCycleFilter" style="font-size:12px; color:#666;">Cycle</label>
            <select id="adminCycleFilter" name="cycle_id" onchange="this.form.submit()" style="padding:8px 10px; border:1px solid #ddd; border-radius:8px; background:#fff;">
                @foreach(($availableCycles ?? collect()) as $cycle)
                    @php $cycleLabel = trim(($cycle->semester ?: 'Semester') . ' ' . ($cycle->school_year ?: '')); @endphp
                    <option value="{{ $cycle->id }}" {{ (int)($selectedCycleId ?? 0) === (int)$cycle->id ? 'selected' : '' }}>
                        {{ $cycleLabel }} @if($cycle->is_active) (Active) @endif
                    </option>
                @endforeach
            </select>
            <input type="hidden" name="section" value="evaluations">
        </form>
    </div>
    <div style="margin-bottom: 16px; padding: 12px 14px; background: #fff; border: 1px solid #e0e0e0; border-radius: 8px;">
        <p style="margin: 0 0 8px; color: #555;">
            Guidance handoff:
            @if($resultsForwardedToAdmin ?? false)
                <strong style="color: #2e7d32;">Received by Admin</strong>
            @else
                <strong style="color: #c62828;">Waiting for Guidance</strong>
            @endif
            &nbsp;|&nbsp;
            Dean handoff:
            @if($resultsForwardedToDeans ?? false)
                <strong style="color: #2e7d32;">Forwarded to Deans</strong>
            @else
                <strong style="color: #c62828;">Not forwarded yet</strong>
            @endif
        </p>
        <form method="POST" action="{{ route('admin.evaluations.forward-deans') }}">
            @csrf
            <button type="submit" class="btn" {{ !($resultsForwardedToAdmin ?? false) ? 'disabled' : '' }}>
                <i class="fas fa-share-square"></i> Forward Results to Deans
            </button>
        </form>
    </div>
    
    <div style="margin-bottom: 25px;">
        <h3 style="color: #333; margin-bottom: 15px; font-size: 1.1em;">Select a Course to View Evaluations:</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 15px;">
            @foreach($evaluationsByCourse as $courseId => $courseData)
                @php
                    $teacherCount = $courseData['department_teacher_count'] ?? count($courseData['teachers']);
                    $hasEvaluations = $teacherCount > 0;
                @endphp
                <button type="button" 
                        onclick="viewCourseEvaluations({{ $courseId === 'uncategorized' ? "'uncategorized'" : (is_numeric($courseId) ? $courseId : 'null') }}, '{{ addslashes($courseData['course_name']) }}');" 
                        class="btn course-evaluation-btn" 
                        style="width: 100%; min-height: 120px; padding: 20px; font-size: 15px; background: {{ $hasEvaluations ? '#800020' : '#999' }}; color: white; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s; font-weight: 600; box-shadow: 0 2px 8px rgba(0,0,0,0.15); display: flex; flex-direction: column; align-items: flex-start; justify-content: space-between; text-align: left;"
                        onmouseover="this.style.background='{{ $hasEvaluations ? '#5a0015' : '#777' }}'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.2)'" 
                        onmouseout="this.style.background='{{ $hasEvaluations ? '#800020' : '#999' }}'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.15)'">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px; width: 100%;">
                        <i class="fas fa-graduation-cap" style="font-size: 1.3em;"></i>
                        <span style="flex: 1; font-size: 16px; line-height: 1.3;">{{ $courseData['course_name'] }}</span>
                    </div>
                    <div style="width: 100%; padding-top: 10px; border-top: 1px solid rgba(255,255,255,0.2);">
                        <div style="background: rgba(255,255,255,0.25); padding: 6px 12px; border-radius: 6px; font-size: 0.9em; display: inline-block;">
                            <i class="fas fa-chalkboard-teacher" style="margin-right: 5px;"></i>
                            {{ $teacherCount }} {{ $teacherCount == 1 ? 'Teacher' : 'Teachers' }}
                        </div>
                        @if(!$hasEvaluations)
                            <div style="font-size: 0.8em; margin-top: 8px; opacity: 0.9; font-style: italic;">
                                No evaluations yet
                            </div>
                        @endif
                    </div>
                </button>
            @endforeach
        </div>
    </div>
</div>

<!-- Course Evaluation Modal -->
<div id="courseEvaluationModal" class="course-evaluation-modal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.7); align-items: center; justify-content: center;">
    <div class="course-modal-content" style="max-width: 95%; width: 95%; max-height: 90vh; overflow-y: auto; background: white; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.3); position: relative;">
        <div class="modal-header" style="background: #800020; color: white; padding: 20px; border-radius: 8px 8px 0 0; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100;">
            <h2 style="margin: 0; font-size: 1.5em; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-clipboard-list"></i>
                <span id="modalCourseName">Course Evaluations</span>
            </h2>
            <button onclick="closeCourseModal()" style="background: rgba(255,255,255,0.2); border: none; color: white; font-size: 24px; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s;" 
                    onmouseover="this.style.background='rgba(255,255,255,0.3)'" 
                    onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                &times;
            </button>
        </div>
        <div class="modal-body" style="padding: 20px;">
            <div id="courseEvaluationContent" style="min-height: 200px;">
                <div style="text-align: center; padding: 40px; color: #666;">
                    <i class="fas fa-spinner fa-spin" style="font-size: 2em; margin-bottom: 15px;"></i>
                    <p>Loading evaluation data...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Per-instructor anonymous comments (Admin) -->
<div id="commentsModal" style="display: none; position: fixed; z-index: 10050; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.55); align-items: center; justify-content: center;">
    <div style="background: #fff; width: 92%; max-width: 560px; max-height: 85vh; border-radius: 12px; box-shadow: 0 12px 40px rgba(0,0,0,0.25); display: flex; flex-direction: column; overflow: hidden;">
        <div style="background: linear-gradient(135deg, #800020 0%, #5a0015 100%); color: #fff; padding: 16px 18px; display: flex; justify-content: space-between; align-items: center; gap: 12px;">
            <h2 id="commentsModalTitle" style="margin: 0; font-size: 1.1em; font-weight: 600; line-height: 1.3;">Anonymous written comments</h2>
            <button type="button" onclick="closeCommentsModal()" style="background: rgba(255,255,255,0.2); border: none; color: white; font-size: 22px; width: 34px; height: 34px; border-radius: 50%; cursor: pointer; flex-shrink: 0;">&times;</button>
        </div>
        <div id="commentsContainer" style="padding: 16px 18px; overflow-y: auto; flex: 1; min-height: 120px;"></div>
    </div>
</div>

<style>
    .course-evaluation-btn {
        position: relative;
        z-index: 1;
    }
    
    .course-evaluation-btn:active {
        transform: scale(0.98);
    }
    
    .course-evaluation-btn:focus {
        outline: 3px solid rgba(255,255,255,0.5);
        outline-offset: 2px;
    }
    
    .modal {
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .modal-content {
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        position: relative;
    }
    
    .evaluation-table-wrapper {
        overflow-x: auto;
        overflow-y: visible;
        max-width: 100%;
        margin-top: 15px;
    }
    
    .evaluation-table-wrapper table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }
    
    .evaluation-table-wrapper table thead {
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .evaluation-table-wrapper table thead tr {
        background: #800020;
        color: white;
    }
    
    .evaluation-table-wrapper table th {
        padding: 15px 12px;
        text-align: left;
        border: 1px solid #ddd;
        font-weight: 600;
    }
    
    .evaluation-table-wrapper table th:first-child {
        position: sticky;
        left: 0;
        background: #800020;
        z-index: 11;
        min-width: 300px;
    }
    
    .evaluation-table-wrapper table td {
        padding: 12px;
        border: 1px solid #ddd;
        vertical-align: middle;
    }
    
    .evaluation-table-wrapper table td:first-child {
        position: sticky;
        left: 0;
        background: white;
        z-index: 5;
        min-width: 300px;
    }
    
    .evaluation-table-wrapper table tbody tr:nth-child(even) {
        background: #f8f9fa;
    }
    
    .evaluation-table-wrapper table tbody tr:nth-child(even) td:first-child {
        background: #f8f9fa;
    }
    
    .rating-display {
        text-align: center;
    }
    
    .rating-value {
        font-size: 1.2em;
        font-weight: 700;
        margin-bottom: 4px;
    }
    
    .rating-count {
        font-size: 0.75em;
        color: #666;
    }
</style>

<script>
// Make function globally accessible
window.viewCourseEvaluations = function(courseId, courseName) {
    console.log('Opening evaluations for course:', courseId, courseName);
    
    // Prevent event bubbling
    if (typeof event !== 'undefined' && event) {
        event.preventDefault();
        event.stopPropagation();
    }
    
    const modal = document.getElementById('courseEvaluationModal');
    const content = document.getElementById('courseEvaluationContent');
    const courseNameSpan = document.getElementById('modalCourseName');
    
    if (!modal) {
        console.error('Modal not found');
        AppNotify.error('Modal not found. Please refresh the page.');
        return false;
    }
    
    if (!content) {
        console.error('Modal content not found');
        AppNotify.error('Modal content not found. Please refresh the page.');
        return false;
    }
    
    courseNameSpan.textContent = courseName + ' - Evaluation Results';
    modal.classList.add('show');
    modal.style.display = 'flex';
    modal.style.zIndex = '9999';
    document.body.style.overflow = 'hidden'; // Prevent background scrolling
    
    // Show loading
    content.innerHTML = '<div style="text-align: center; padding: 40px; color: #666;"><i class="fas fa-spinner fa-spin" style="font-size: 2em; margin-bottom: 15px;"></i><p>Loading evaluation data...</p></div>';
    
    // Handle uncategorized course
    let url;
    if (courseId === null || courseId === 'null' || courseId === 'uncategorized' || courseId === "'uncategorized'") {
        url = '/admin/evaluations/course/uncategorized';
    } else {
        url = `/admin/evaluations/course/${courseId}`;
    }
    const cycleInput = document.getElementById('adminCycleFilter');
    if (cycleInput && cycleInput.value) {
        url += '?cycle_id=' + encodeURIComponent(String(cycleInput.value));
    }
    
    console.log('Fetching from URL:', url);
    
    // Fetch course evaluation data
    fetch(url, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Received data:', data);
            
            if (data.error) {
                content.innerHTML = `<div style="padding: 20px; text-align: center; color: #dc3545;"><i class="fas fa-exclamation-circle"></i> ${data.error}</div>`;
                return;
            }
            
            if (!data.teachers || data.teachers.length === 0) {
                content.innerHTML = `<div style="padding: 40px; text-align: center; color: #666;">
                    <i class="fas fa-info-circle" style="font-size: 3em; margin-bottom: 15px; color: #999;"></i>
                    <h3 style="color: #333; margin-bottom: 10px;">No Evaluations Available</h3>
                    <p>This course does not have any evaluation data yet. Teachers need to receive evaluations from students.</p>
                </div>`;
                return;
            }

            // Frontend safety net: ensure each instructor appears once by unique instructor_id.
            const teacherMap = new Map();
            data.teachers.forEach((teacherData) => {
                const instructorId = Number(teacherData?.teacher?.id || 0);
                if (!instructorId) {
                    return;
                }

                if (!teacherMap.has(instructorId)) {
                    teacherMap.set(instructorId, {
                        teacher: teacherData.teacher,
                        questions: teacherData.questions || {},
                        comments_count: Number(teacherData.comments_count || 0),
                        comments: Array.isArray(teacherData.comments) ? [...teacherData.comments] : [],
                    });
                    return;
                }

                const existing = teacherMap.get(instructorId);
                const incomingQuestions = teacherData.questions || {};

                Object.keys(incomingQuestions).forEach((qid) => {
                    const incoming = incomingQuestions[qid] || {};
                    const incomingCount = Number(incoming.count || 0);
                    const incomingAvg = Number(incoming.average || 0);

                    if (!existing.questions[qid]) {
                        existing.questions[qid] = {
                            average: incomingAvg,
                            count: incomingCount,
                        };
                        return;
                    }

                    const currentCount = Number(existing.questions[qid].count || 0);
                    const currentAvg = Number(existing.questions[qid].average || 0);
                    const totalCount = currentCount + incomingCount;
                    const weightedTotal = (currentAvg * currentCount) + (incomingAvg * incomingCount);

                    existing.questions[qid] = {
                        average: totalCount > 0 ? (weightedTotal / totalCount) : 0,
                        count: totalCount,
                    };
                });

                const incomingComments = Array.isArray(teacherData.comments) ? teacherData.comments : [];
                existing.comments.push(...incomingComments);
                existing.comments_count = Number(existing.comments_count || 0) + Number(teacherData.comments_count || 0);
                if (existing.comments.length > 5) {
                    existing.comments = existing.comments.slice(0, 5);
                }
            });

            data.teachers = Array.from(teacherMap.values());
            
            console.log('Displaying evaluations for', data.teachers.length, 'teachers');
            console.log('Questions count:', data.questions ? data.questions.length : 0);
            console.log('Sample teacher data:', data.teachers[0]);
            
            let html = '<div style="margin-bottom: 14px; padding: 12px 15px; background: #f8f9fa; border-radius: 5px; font-size: 0.9em; color: #666;">';
            html += '<strong>Rating Scale:</strong> 1 - Poor | 2 - Fair | 3 - Good | 4 - Very Good | 5 - Excellent';
            html += '</div>';
            if (data.evaluator_counts_by_year_level && data.evaluator_counts_by_year_level.length > 0) {
                html += '<div style="margin-bottom: 14px; padding: 14px 16px; background: #fff; border: 1px solid #e0e0e0; border-radius: 8px;">';
                html += '<div style="font-weight: 700; color: #800020; margin-bottom: 10px;"><i class="fas fa-user-shield"></i> Anonymous participation (by student year level)</div>';
                html += '<p style="font-size: 0.85em; color: #666; margin-bottom: 10px;">Distinct students who submitted at least one evaluation in this department view. Individual responses are not linked to names.</p>';
                html += '<table style="width:100%; border-collapse: collapse; font-size: 0.9em;"><thead><tr style="background:#f8f9fa;"><th style="text-align:left; padding:8px;">Year level</th><th style="text-align:right; padding:8px;">Students evaluated</th><th style="text-align:right; padding:8px;">Submitted evaluations</th></tr></thead><tbody>';
                data.evaluator_counts_by_year_level.forEach(function (row) {
                    html += '<tr><td style="padding:8px; border-bottom:1px solid #eee;">' + escapeHtml(row.year_level_label || '') + '</td>';
                    html += '<td style="padding:8px; border-bottom:1px solid #eee; text-align:right;">' + (row.distinct_student_evaluators ?? 0) + '</td>';
                    html += '<td style="padding:8px; border-bottom:1px solid #eee; text-align:right;">' + (row.submitted_evaluation_count ?? 0) + '</td></tr>';
                });
                html += '</tbody></table></div>';
            }
            html += '<div class="evaluation-table-wrapper">';
            html += '<table style="width: 100%; border-collapse: collapse;">';
            html += '<thead><tr>';
            html += '<th style="min-width: 300px; padding: 15px; background: #800020; color: white; text-align: left; position: sticky; left: 0; z-index: 10;">Question</th>';
            
            // Display instructor names as column headers
            data.teachers.forEach((teacherData, index) => {
                html += `<th style="text-align: center; min-width: 200px; vertical-align: top; padding: 15px 12px; background: #800020; color: white; border-left: 1px solid rgba(255,255,255,0.2);">
                    <div style="font-weight: 600; margin-bottom: 4px; font-size: 1em; line-height: 1.2;">${escapeHtml(teacherData.teacher.name)}</div>
                    <div style="font-size: 0.8em; font-weight: normal; opacity: 0.9; margin-bottom: 4px; word-break: break-word;">${escapeHtml(teacherData.teacher.email)}</div>
                    <div style="font-size: 0.7em; opacity: 0.8; font-style: italic; margin-top: 4px;">Instructor ${index + 1}</div>
                </th>`;
            });
            
            html += '</tr></thead><tbody>';
            
            // Questions rows - showing ratings per question for each instructor
            if (data.questions && data.questions.length > 0) {
                data.questions.forEach((question, qIndex) => {
                    html += '<tr style="border-bottom: 1px solid #e0e0e0;">';
                    html += `<td style="padding: 15px; background: white; position: sticky; left: 0; z-index: 5; border-right: 2px solid #ddd;">
                        <div style="font-weight: 700; color: #333; margin-bottom: 6px; font-size: 1em;">Q${qIndex + 1}</div>
                        <div style="font-size: 0.9em; color: #555; line-height: 1.5;">${escapeHtml(question.text)}</div>
                    </td>`;
                    
                    // Show rating for each instructor for this question
                    data.teachers.forEach((teacherData, teacherIndex) => {
                        // Access question data - handle both string and number keys
                        const questionId = question.id;
                        let questionData = null;
                        
                        if (teacherData.questions) {
                            // Try numeric key first
                            questionData = teacherData.questions[questionId] || teacherData.questions[String(questionId)] || null;
                        }
                        
                        if (questionData && questionData.average !== null && questionData.average !== undefined && questionData.average !== 0) {
                            const avg = parseFloat(questionData.average);
                            const count = questionData.count || 0;
                            const color = avg >= 4 ? '#28a745' : (avg >= 3 ? '#ffc107' : '#dc3545');
                            const bgColor = avg >= 4 ? '#f0f8f0' : (avg >= 3 ? '#fffbf0' : '#fff0f0');
                            html += `<td style="text-align: center; padding: 15px; vertical-align: middle; background: ${bgColor}; border-left: 1px solid #e0e0e0;" class="rating-display">
                                <div class="rating-value" style="color: ${color}; font-size: 1.5em; font-weight: 700; margin-bottom: 6px;">${avg.toFixed(2)}</div>
                                <div class="rating-count" style="font-size: 0.75em; color: #666; font-weight: 500;">${count} ${count == 1 ? 'rating' : 'ratings'}</div>
                            </td>`;
                        } else {
                            html += `<td style="text-align: center; padding: 15px; vertical-align: middle; background: #f9f9f9; border-left: 1px solid #e0e0e0;">
                                <div style="font-size: 0.85em; color: #999; font-style: italic;">No data</div>
                            </td>`;
                        }
                    });
                    
                    html += '</tr>';
                });
            } else {
                html += '<tr><td colspan="' + (data.teachers.length + 1) + '" style="text-align: center; padding: 40px; color: #999;">No questions available</td></tr>';
            }
            
            // Overall Average row
            html += '<tr style="background: #f8f9fa; border-top: 3px solid #800020;">';
            html += '<td style="font-weight: 700; color: #333; background: #f8f9fa; padding: 15px; font-size: 1.05em;">Overall Average</td>';
            
            data.teachers.forEach(teacherData => {
                let sumWeighted = 0;
                let countAll = 0;
                if (teacherData.questions) {
                    Object.values(teacherData.questions).forEach(qData => {
                        if (qData && qData.count > 0 && qData.average != null && qData.average !== undefined) {
                            const c = parseInt(qData.count, 10) || 0;
                            const avg = parseFloat(qData.average);
                            sumWeighted += avg * c;
                            countAll += c;
                        }
                    });
                }
                const overallAvg = countAll > 0 ? (sumWeighted / countAll).toFixed(2) : null;
                
                if (overallAvg !== null) {
                    const avg = parseFloat(overallAvg);
                    const color = avg >= 4 ? '#28a745' : (avg >= 3 ? '#ffc107' : '#dc3545');
                    html += `<td style="text-align: center; background: #f8f9fa; padding: 15px; vertical-align: middle;" class="rating-display">
                        <div class="rating-value" style="color: ${color}; font-size: 1.5em; font-weight: 700;">${overallAvg}</div>
                    </td>`;
                } else {
                    html += '<td style="text-align: center; background: #f8f9fa; padding: 15px;"><div style="font-size: 0.9em; color: #999; font-style: italic;">N/A</div></td>';
                }
            });
            
            html += '</tr>';

            // Open: all anonymous comments for this instructor (per column)
            html += '<tr style="background: #fafafa; border-top: 1px solid #e8e8e8;">';
            html += '<td style="padding: 12px 15px; font-weight: 600; color: #333; vertical-align: middle;">All comments</td>';
            data.teachers.forEach((teacherData) => {
                const tid = Number(teacherData?.teacher?.id || 0);
                html += '<td style="text-align: center; padding: 12px; vertical-align: middle; background: #fafafa;">';
                if (tid > 0) {
                    html += `<button type="button" class="btn" style="padding: 8px 16px; font-size: 13px; border-radius: 8px;" onclick="openComments(${tid})">Open</button>`;
                } else {
                    html += '<span style="color:#999;font-size:0.85em;">—</span>';
                }
                html += '</td>';
            });
            html += '</tr>';

            html += '</tbody></table></div>';
            
            content.innerHTML = html;
        })
        .catch(error => {
            console.error('Error fetching evaluations:', error);
            content.innerHTML = `<div style="padding: 20px; text-align: center; color: #dc3545;">
                <i class="fas fa-exclamation-circle" style="font-size: 2em; margin-bottom: 10px;"></i>
                <h3 style="margin-bottom: 10px;">Error Loading Evaluation Data</h3>
                <p>${error.message || 'Please try again or contact support if the problem persists.'}</p>
            </div>`;
        });
    
    return false;
}

// Helper function to escape HTML
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text ? text.replace(/[&<>"']/g, m => map[m]) : '';
}

function closeCourseModal() {
    const modal = document.getElementById('courseEvaluationModal');
    if (modal) {
        modal.classList.remove('show');
        modal.style.display = 'none';
        document.body.style.overflow = ''; // Restore scrolling
    }
}

window.openComments = function (instructorId) {
    const id = parseInt(instructorId, 10);
    if (!id) {
        return;
    }

    const modal = document.getElementById('commentsModal');
    const container = document.getElementById('commentsContainer');
    if (!modal || !container) {
        return;
    }

    container.innerHTML = '<div style="text-align:center; color:#666; padding:20px;"><i class="fas fa-spinner fa-spin"></i> Loading…</div>';
    modal.style.display = 'flex';

    const cycleInput = document.getElementById('adminCycleFilter');
    const cycleQuery = (cycleInput && cycleInput.value) ? ('?cycle_id=' + encodeURIComponent(String(cycleInput.value))) : '';
    fetch('/comments/' + encodeURIComponent(String(id)) + cycleQuery, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(function (res) {
            return res.json().then(function (body) {
                return { ok: res.ok, status: res.status, body: body };
            });
        })
        .then(function (_ref) {
            const ok = _ref.ok;
            const body = _ref.body;

            if (!ok) {
                const msg = (body && body.error) ? body.error : ('HTTP ' + _ref.status);
                container.innerHTML = '<p style="margin:0; color:#c62828; text-align:center;">' + escapeHtml(msg) + '</p>';
                modal.style.display = 'flex';
                return;
            }

            const data = Array.isArray(body) ? body : [];
            container.innerHTML = '';

            if (data.length === 0) {
                container.innerHTML = '<p>No comments available</p>';
            } else {
                data.forEach(function (comment) {
                    container.innerHTML += '\n                        <div class="comment" style="margin-bottom:14px; padding:12px; border:1px solid #eee; border-radius:8px; background:#fafafa;">\n                            <p style="margin:0; color:#333; line-height:1.5; white-space:pre-wrap;">' + escapeHtml(comment.text || '') + '</p>\n                            <small style="color:#888;">' + escapeHtml(comment.date || '') + '</small>\n                            <div style="margin-top:6px; font-size:12px; color:#666;"><i class="fas fa-user-shield"></i> Anonymous student</div>\n                        </div>\n                    ';
                });
            }

            modal.style.display = 'flex';
        })
        .catch(function (err) {
            container.innerHTML = '<p style="margin:0; color:#c62828; text-align:center;">' + escapeHtml(err.message || 'Could not load comments.') + '</p>';
            modal.style.display = 'flex';
        });
};

function closeCommentsModal() {
    const modal = document.getElementById('commentsModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

</script>
