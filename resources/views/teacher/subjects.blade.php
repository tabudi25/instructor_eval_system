@extends('layouts.teacher')

@php
    $pageTitle = 'Assigned Subjects';
    $activeNav = 'subjects';
    $heading = 'Assigned Subjects';
@endphp

@section('content')
    <div class="stats-box">
        <h2>Assigned Subjects</h2>
        <p class="muted" style="margin-bottom: 12px;">Subjects your Dean assigned to you appear here. This list updates when assignments are saved.</p>
        @if($assignedSubjects->isEmpty())
            <p style="color: #666;">You have no subjects assigned yet. When your Dean assigns you to subjects, they will show up in this list.</p>
        @else
            <table>
                <thead><tr><th>Code</th><th>Subject</th><th>Course</th><th>Year</th><th>Semester</th></tr></thead>
                <tbody>
                    @foreach($assignedSubjects as $subj)
                        <tr>
                            <td><strong>{{ $subj->code }}</strong></td>
                            <td>{{ $subj->name }}</td>
                            <td>@if($subj->course){{ $subj->course->code }} - {{ $subj->course->name }}@else<span class="muted">-</span>@endif</td>
                            <td>@if($subj->year_level){{ $subj->year_level }}{{ $subj->year_level == 1 ? 'st' : ($subj->year_level == 2 ? 'nd' : ($subj->year_level == 3 ? 'rd' : 'th')) }} Year @else <span class="muted">-</span> @endif</td>
                            <td>{{ $subj->semester ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if(method_exists($assignedSubjects, 'links'))
                <div style="margin-top: 12px;">{{ $assignedSubjects->appends(request()->query())->links() }}</div>
            @endif
        @endif
    </div>
@endsection
