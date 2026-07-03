<!-- Add Teacher Section -->
<div id="add-teacher" class="content-section">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0; color: #333;">Teachers by Course</h2>
        <button class="btn" onclick="showModal('addTeacherModal')">
            <i class="fas fa-user-plus"></i> Add Teacher
        </button>
    </div>

    <!-- Display Teachers by Course -->
    <div style="margin-top: 20px;">
        @foreach($courses as $course)
            @php
                $courseTeachers = $teachers->where('course_id', $course->id);
            @endphp
            @if($courseTeachers->count() > 0)
                <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08); margin-bottom: 20px;">
                    <h4
                        style="color: #800020; margin-bottom: 15px; cursor: pointer; display: flex; align-items: center; justify-content: space-between; user-select: none;"
                        role="button"
                        tabindex="0"
                        aria-expanded="false"
                        aria-controls="course-{{ $course->id }}-teachers"
                        onclick="toggleCourseTeachers('course-{{ $course->id }}-teachers', this)"
                        onkeypress="if(event.key==='Enter' || event.key===' ') { event.preventDefault(); toggleCourseTeachers('course-{{ $course->id }}-teachers', this); }"
                    >
                        <span><i class="fas fa-book"></i> {{ $course->code }} - {{ $course->name }}</span>
                        <span class="caret" style="transition: transform 0.2s ease; display: inline-flex; align-items: center;">
                            <i class="fas fa-chevron-down"></i>
                        </span>
                    </h4>
                    <div id="course-{{ $course->id }}-teachers" style="display: none;">
                    <table style="width: 100%;">
                        <thead>
                            <tr style="background: #f5f5f5;">
                                <th style="padding: 10px; text-align: left;">Name</th>
                                <th style="padding: 10px; text-align: left;">Email</th>
                                <th style="padding: 10px; text-align: left;">Role</th>
                                <th style="padding: 10px; text-align: left;">Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courseTeachers as $teacher)
                                <tr>
                                    <td style="padding: 10px;">{{ $teacher->name }}</td>
                                    <td style="padding: 10px;">{{ $teacher->email }}</td>
                                    <td style="padding: 10px;">{{ ucfirst($teacher->role ?? 'Teacher') }}</td>
                                    <td style="padding: 10px;">{{ $teacher->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>
<script>
    function toggleCourseTeachers(elementId, headerEl) {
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
    }
</script>