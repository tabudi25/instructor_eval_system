<!-- Subjects Management Section -->
<div id="subjects" class="content-section">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0; color: #333;">Subjects Management</h2>
        <button class="btn" onclick="openAddSubjectModal()">
            <i class="fas fa-plus"></i> Add New Subject
        </button>
    </div>

    <!-- Organized Course View -->
    <div style="margin-top: 20px;">
                @foreach($courses as $course)
            @php
                $courseData = $organizedSubjects[$course->id] ?? null;
                $totalSubjects = $courseData['total_subjects'] ?? 0;
            @endphp
            <div class="course-section" style="margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: white;">
                <div class="course-header" 
                     onclick="toggleCourse({{ $course->id }})" 
                     style="padding: 15px 20px; background: linear-gradient(135deg, #800020 0%, #5a0015 100%); color: white; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: background 0.3s;">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <i class="fas fa-chevron-down course-chevron" id="chevron-{{ $course->id }}" style="transition: transform 0.3s;"></i>
                        <div>
                            <h3 style="margin: 0; font-size: 18px; font-weight: 600;">{{ $course->code }} - {{ $course->name }}</h3>
                            <p style="margin: 5px 0 0 0; font-size: 14px; opacity: 0.9;">Total Subjects: {{ $totalSubjects }}</p>
                        </div>
                    </div>
                    <button class="btn btn-small" 
                            onclick="event.stopPropagation(); addSubjectForCourse({{ $course->id }});" 
                            style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); color: white;">
                        <i class="fas fa-plus"></i> Add Subject
                    </button>
                </div>
                
                <div class="course-content" id="course-content-{{ $course->id }}" style="display: none; padding: 20px;">
                    @if($totalSubjects > 0 && $courseData && isset($courseData['years']))
                        @for($year = 1; $year <= 4; $year++)
                            <div class="year-section" style="margin-bottom: 25px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 2px solid #800020;">
                                    <h4 style="color: #800020; font-size: 16px; margin: 0;">
                                        <i class="fas fa-graduation-cap"></i> {{ $year }}{{ $year == 1 ? 'st' : ($year == 2 ? 'nd' : ($year == 3 ? 'rd' : 'th')) }} Year
                                    </h4>
                                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                        <button class="btn btn-small semester-btn" 
                                                id="sem-btn-{{ $course->id }}-{{ $year }}-1st"
                                                onclick="event.stopPropagation(); filterSemester({{ $course->id }}, {{ $year }}, '1st Semester', this);"
                                                style="background: #800020; color: white; border: none; padding: 6px 15px; font-size: 13px;">
                                            <i class="fas fa-filter"></i> First Sem
                                        </button>
                                        <button class="btn btn-small semester-btn" 
                                                id="sem-btn-{{ $course->id }}-{{ $year }}-2nd"
                                                onclick="event.stopPropagation(); filterSemester({{ $course->id }}, {{ $year }}, '2nd Semester', this);"
                                                style="background: #800020; color: white; border: none; padding: 6px 15px; font-size: 13px;">
                                            <i class="fas fa-filter"></i> Second Sem
                                        </button>
                                        <button class="btn btn-small semester-btn" 
                                                id="sem-btn-{{ $course->id }}-{{ $year }}-all"
                                                onclick="event.stopPropagation(); showAllSemesters({{ $course->id }}, {{ $year }}, this);"
                                                style="background: #6c757d; color: white; border: none; padding: 6px 15px; font-size: 13px; display: none;">
                                            <i class="fas fa-list"></i> Show All
                                        </button>
                                        <button class="btn btn-small" 
                                                onclick="event.stopPropagation(); addSubjectForSemester({{ $course->id }}, {{ $year }}, '1st Semester');"
                                                style="background: #28a745; color: white; border: none; padding: 6px 15px; font-size: 13px;">
                                            <i class="fas fa-plus"></i> Add to 1st Sem
                                        </button>
                                        <button class="btn btn-small" 
                                                onclick="event.stopPropagation(); addSubjectForSemester({{ $course->id }}, {{ $year }}, '2nd Semester');"
                                                style="background: #28a745; color: white; border: none; padding: 6px 15px; font-size: 13px;">
                                            <i class="fas fa-plus"></i> Add to 2nd Sem
                                        </button>
                                    </div>
                                </div>
                                
                                @php
                                    $semesters = ['1st Semester', '2nd Semester', 'Summer'];
                                @endphp
                                
                                @foreach($semesters as $semester)
                                    @php
                                        $hasSubjects = isset($courseData['years'][$year][$semester]) && count($courseData['years'][$year][$semester]) > 0;
                                        $subjectCount = $hasSubjects ? count($courseData['years'][$year][$semester]) : 0;
                                    @endphp
                                    <div class="semester-section" 
                                         data-course="{{ $course->id }}" 
                                         data-year="{{ $year }}" 
                                         data-semester="{{ $semester }}" 
                                         style="margin-bottom: 20px; margin-left: 20px;">
                                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                            <h5 style="color: #555; font-size: 14px; font-weight: 600; margin: 0;">
                                                <i class="fas fa-calendar-alt"></i> {{ $semester }} 
                                                @if($hasSubjects)
                                                    ({{ $subjectCount }} subjects)
                                                @else
                                                    <span style="color: #999; font-weight: normal;">(No subjects)</span>
                                                @endif
                                            </h5>
                                            <button class="btn btn-small" 
                                                    onclick="addSubjectForSemester({{ $course->id }}, {{ $year }}, '{{ $semester }}');"
                                                    style="background: #28a745; color: white; border: none; padding: 5px 12px; font-size: 12px;">
                                                <i class="fas fa-plus"></i> Add Subject
                                            </button>
                                        </div>
                                        @if($hasSubjects)
                                            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 10px;">
                                                @foreach($courseData['years'][$year][$semester] as $subject)
                                                    <div style="background: #f8f9fa; padding: 12px; border-radius: 6px; border-left: 4px solid #800020; display: flex; justify-content: space-between; align-items: center;">
                                                        <div style="flex: 1;">
                                                            <div style="font-weight: 600; color: #333; margin-bottom: 4px;">{{ $subject->code }}</div>
                                                            <div style="font-size: 13px; color: #666; margin-bottom: 4px;">{{ $subject->name }}</div>
                                                            <div style="font-size: 12px; color: #800020; font-weight: 500;">
                                                                <i class="fas fa-chalkboard-teacher"></i> 
                                                                @if($subject->teacher)
                                                                    {{ $subject->teacher->name }}
                                                                @else
                                                                    <span style="color: #dc3545; font-style: italic;">No instructor assigned</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div style="display: flex; gap: 5px; margin-left: 10px;">
                                                            <button class="btn btn-small" 
                                                                    onclick="editSubject({{ $subject->id }}, '{{ $subject->code }}', '{{ addslashes($subject->name) }}', {{ $subject->course_id ?? 'null' }}, {{ $subject->teacher_id ?? 'null' }}, {{ $subject->year_level ?? 'null' }}, '{{ $subject->semester ?? '' }}', '{{ addslashes($subject->description ?? '') }}', '{{ $subject->subject_type ?? 'major' }}')"
                                                                    style="padding: 5px 10px; font-size: 12px;">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <button class="btn btn-small" 
                                                                    onclick="deleteSubject({{ $subject->id }})"
                                                                    style="padding: 5px 10px; font-size: 12px; background: #dc3545;">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div style="text-align: center; padding: 20px; background: #f8f9fa; border-radius: 6px; color: #999; font-style: italic;">
                                                No subjects in this semester yet. Click "Add Subject" to add one.
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
    </div>
                        @endfor
                    @else
                        <div style="text-align: center; padding: 40px; color: #999;">
                            <i class="fas fa-book-open" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3;"></i>
                            <p>No subjects assigned to this course yet.</p>
                            <button class="btn btn-small" onclick="addSubjectForCourse({{ $course->id }});" style="margin-top: 10px;">
                                <i class="fas fa-plus"></i> Add First Subject
                            </button>
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        
        @if($courses->count() == 0)
            <div style="text-align: center; padding: 40px; color: #999;">
                <i class="fas fa-graduation-cap" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3;"></i>
                <p>No courses available. Please add courses first.</p>
            </div>
            @endif
    </div>
</div>

<style>
.course-header:hover {
    background: linear-gradient(135deg, #900025 0%, #6a001a 100%) !important;
}

.course-chevron.rotated {
    transform: rotate(180deg);
}

.semester-btn {
    transition: all 0.3s ease;
    cursor: pointer;
}

.semester-btn:hover {
    background: #5a0015 !important;
    transform: translateY(-2px);
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.semester-btn.active {
    background: #5a0015 !important;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    font-weight: 600;
}

.semester-section {
    transition: all 0.3s ease;
}
</style>

<script>
function toggleCourse(courseId) {
    const content = document.getElementById('course-content-' + courseId);
    const chevron = document.getElementById('chevron-' + courseId);
    
    if (content.style.display === 'none' || content.style.display === '') {
        content.style.display = 'block';
        chevron.classList.add('rotated');
    } else {
        content.style.display = 'none';
        chevron.classList.remove('rotated');
    }
}

function filterSemester(courseId, yearLevel, semester, buttonElement) {
    // Get all semester sections for this course and year
    const semesterSections = document.querySelectorAll(
        `.semester-section[data-course="${courseId}"][data-year="${yearLevel}"]`
    );
    
    // Get all buttons for this course and year
    const allButtons = document.querySelectorAll(
        `[id^="sem-btn-${courseId}-${yearLevel}-"]`
    );
    
    // Remove active class from all buttons
    allButtons.forEach(btn => {
        btn.classList.remove('active');
        btn.style.background = '#800020';
    });
    
    // Add active class to clicked button
    buttonElement.classList.add('active');
    buttonElement.style.background = '#5a0015';
    
    // Show "Show All" button
    const showAllBtn = document.getElementById(`sem-btn-${courseId}-${yearLevel}-all`);
    if (showAllBtn) {
        showAllBtn.style.display = 'block';
        showAllBtn.style.background = '#6c757d';
    }
    
    // Show/hide semester sections
    semesterSections.forEach(section => {
        if (section.getAttribute('data-semester') === semester) {
            section.style.display = 'block';
        } else {
            section.style.display = 'none';
        }
    });
}

function showAllSemesters(courseId, yearLevel, buttonElement) {
    // Get all semester sections for this course and year
    const semesterSections = document.querySelectorAll(
        `.semester-section[data-course="${courseId}"][data-year="${yearLevel}"]`
    );
    
    // Get all buttons for this course and year
    const allButtons = document.querySelectorAll(
        `[id^="sem-btn-${courseId}-${yearLevel}-"]`
    );
    
    // Remove active class from all buttons
    allButtons.forEach(btn => {
        btn.classList.remove('active');
        if (btn.id.includes('-all')) {
            btn.style.display = 'none';
        } else {
            btn.style.background = '#800020';
        }
    });
    
    // Show all semester sections
    semesterSections.forEach(section => {
        section.style.display = 'block';
    });
}

function openAddSubjectModal() {
    const modal = document.getElementById('addSubjectModal');
    if (modal) {
        modal.style.display = 'block';
    } else if (typeof showModal === 'function') {
        showModal('addSubjectModal');
    } else {
        AppNotify.error('Unable to open modal. Please refresh the page.');
    }
}

function addSubjectForCourse(courseId) {
    // Open the modal first
    const modal = document.getElementById('addSubjectModal');
    if (!modal) {
        if (typeof showModal === 'function') {
            showModal('addSubjectModal');
        } else {
            AppNotify.error('Modal not found. Please refresh the page.');
            return;
        }
    } else {
        modal.style.display = 'block';
    }
    
    // Pre-fill the course field
    setTimeout(function() {
        const modalForm = modal.querySelector('form');
        if (modalForm) {
            const courseSelect = modalForm.querySelector('select[name="course_id"]');
            if (courseSelect) {
                courseSelect.value = courseId;
                courseSelect.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }
    }, 100);
}

function addSubjectForSemester(courseId, yearLevel, semester) {
    // Open the modal first
    const modal = document.getElementById('addSubjectModal');
    if (!modal) {
        AppNotify.error('Modal not found. Please refresh the page.');
        return;
    }
    
    // Show the modal
    if (typeof showModal === 'function') {
        showModal('addSubjectModal');
    } else {
        modal.style.display = 'block';
    }
    
    // Pre-fill the form fields after a short delay to ensure modal is visible
    setTimeout(function() {
        // Find the form inside the modal
        const modalForm = modal.querySelector('form');
        if (!modalForm) {
            console.error('Form not found in modal');
            return;
        }
        
        // Get select elements from the modal form
        const courseSelect = modalForm.querySelector('select[name="course_id"]');
        const yearSelect = modalForm.querySelector('select[name="year_level"]');
        const semesterSelect = modalForm.querySelector('select[name="semester"]');
        
        if (courseSelect) {
            courseSelect.value = courseId;
            // Trigger change event
            const changeEvent = new Event('change', { bubbles: true });
            courseSelect.dispatchEvent(changeEvent);
        } else {
            console.error('Course select not found');
        }
        
        if (yearSelect) {
            yearSelect.value = yearLevel;
            const changeEvent = new Event('change', { bubbles: true });
            yearSelect.dispatchEvent(changeEvent);
        } else {
            console.error('Year select not found');
        }
        
        if (semesterSelect) {
            semesterSelect.value = semester;
            const changeEvent = new Event('change', { bubbles: true });
            semesterSelect.dispatchEvent(changeEvent);
        } else {
            console.error('Semester select not found');
        }
    }, 100);
}

// Auto-expand first course by default
document.addEventListener('DOMContentLoaded', function() {
    const firstCourse = document.querySelector('.course-section');
    if (firstCourse) {
        const courseId = firstCourse.querySelector('.course-content').id.replace('course-content-', '');
        toggleCourse(courseId);
    }
});
</script>
