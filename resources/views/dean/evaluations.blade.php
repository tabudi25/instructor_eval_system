@extends('layouts.dean')

@php
    $pageTitle = 'Evaluations';
    $pageHeading = 'Department Evaluations';
    $activeNav = 'evaluations';
@endphp

@section('content')
    <div class="panel">
        <h3>Anonymous participation (your department)</h3>
        <p class="muted" style="margin-bottom:10px;">Distinct students who submitted at least one evaluation for instructors in this department, by student year level.</p>
        <table style="margin-bottom:20px;">
            <thead><tr><th>Year level</th><th style="text-align:center;">Students who evaluated</th><th style="text-align:center;">Submitted evaluations</th></tr></thead>
            <tbody>
            @forelse($deanEvaluationParticipationByYear as $row)
                <tr><td>{{ $row['year_level_label'] }}</td><td style="text-align:center;">{{ $row['distinct_student_evaluators'] }}</td><td style="text-align:center;">{{ $row['submitted_evaluation_count'] }}</td></tr>
            @empty
                <tr><td colspan="3" class="muted" style="text-align:center;">No submitted evaluations yet.</td></tr>
            @endforelse
            </tbody>
        </table>

        <h3>Department Evaluations</h3>
        <form method="GET" action="{{ route('dean.evaluations') }}">
            <div class="row" style="margin-bottom:10px;">
                <select name="teacher_id"><option value="">All Teachers</option>@foreach(($departmentTeachersForFilter ?? $teachers) as $teacher)<option value="{{ $teacher->id }}" {{ (string)$teacherFilter === (string)$teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>@endforeach</select>
                <input type="date" name="date_from" value="{{ $dateFrom }}">
                <input type="date" name="date_to" value="{{ $dateTo }}">
                <button type="submit">Filter</button>
            </div>
        </form>

        <form method="POST" action="{{ route('dean.evaluations.forward-bulk') }}" style="margin-bottom:10px;">@csrf
            <input type="hidden" name="teacher_id" value="{{ $teacherFilter }}">
            <input type="hidden" name="date_from" value="{{ $dateFrom }}">
            <input type="hidden" name="date_to" value="{{ $dateTo }}">
            <button type="submit">Forward Filtered (Bulk)</button>
        </form>

        <table>
            <thead><tr><th>Evaluator</th><th>Teacher</th><th>Date</th><th>Rating</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($evaluations as $evaluation)
                @php $avg = (is_array($evaluation->answers) && count($evaluation->answers) > 0) ? array_sum($evaluation->answers) / count($evaluation->answers) : 0; @endphp
                <tr>
                    <td><span class="muted">Anonymous student</span></td>
                    <td>{{ $evaluation->teacher->name ?? 'Unknown' }}</td>
                    <td>{{ $evaluation->updated_at->format('M d, Y H:i') }}</td>
                    <td>{{ number_format($avg, 1) }} / 5.0</td>
                    <td>
                        <a href="{{ route('dean.evaluations.view', $evaluation->id) }}" style="display:inline-block; background:#800020; color:#fff; padding:6px 10px; border-radius:6px; text-decoration:none;">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No evaluations found.</td></tr>
            @endforelse
            </tbody>
        </table>
        @if(method_exists($evaluations, 'links'))<div style="margin-top:12px;">{{ $evaluations->links() }}</div>@endif
    </div>
@endsection
