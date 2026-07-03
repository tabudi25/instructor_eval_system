@extends('layouts.dean')

@php
    $pageTitle = 'Students Subjects';
    $pageHeading = 'Students Subjects';
    $activeNav = 'students';
    $yearFilter = $deanStudentYearLevel ?? null;
@endphp

@section('head')
    <style>
        .dean-student-year-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
            align-items: center;
        }
        .dean-student-year-filter-label {
            font-size: 12px;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-right: 4px;
            width: 100%;
            margin-bottom: 4px;
        }
        @media (min-width: 520px) {
            .dean-student-year-filter-label {
                width: auto;
                margin-bottom: 0;
            }
        }
        .dean-student-year-filter a {
            display: inline-flex;
            align-items: center;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #ddd;
            background: #fff;
            color: #333;
            transition: background 0.2s, color 0.2s, border-color 0.2s;
        }
        .dean-student-year-filter a:hover {
            border-color: #800020;
            color: #800020;
        }
        .dean-student-year-filter a.active {
            background: linear-gradient(180deg, #800020 0%, #5a0015 100%);
            color: #fff;
            border-color: #800020;
        }
    </style>
@endsection

@section('content')
    <div class="panel">
        <h3>Assign Student Subjects (Year 1 - 4)</h3>

        @if(empty($departmentError))
            <p class="dean-student-year-filter-label">Filter by year level</p>
            <div class="dean-student-year-filter">
                <a href="{{ route('dean.students') }}" class="{{ $yearFilter === null ? 'active' : '' }}">All years</a>
                @foreach ([1 => '1st Year', 2 => '2nd Year', 3 => '3rd Year', 4 => '4th Year'] as $num => $label)
                    <a href="{{ route('dean.students', ['year_level' => $num]) }}" class="{{ $yearFilter === $num ? 'active' : '' }}">{{ $label }}</a>
                @endforeach
            </div>
        @endif

        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Year Level</th><th>Subjects</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>
                        @if($student->year_level)
                            {{ $student->year_level }}{{ $student->year_level == 1 ? 'st' : ($student->year_level == 2 ? 'nd' : ($student->year_level == 3 ? 'rd' : 'th')) }} Year
                        @else
                            <span class="muted">Not set</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $studentSubjects = $student->subjects->map(function ($s) {
                                return ['code' => $s->code, 'name' => $s->name, 'semester' => $s->pivot->semester ?? $s->semester, 'year_level' => $s->year_level];
                            })->values();
                        @endphp
                        <button type="button" data-student-name="{{ e($student->name) }}" data-subjects='@json($studentSubjects)' onclick="openStudentSubjectsModalFromButton(this)">Open</button>
                    </td>
                    <td>{{ ($student->active ?? true) ? 'Active' : 'Inactive' }}</td>
                </tr>
            @empty
                <tr><td colspan="5">
                    @if($yearFilter !== null)
                        No students found for this year level in your department.
                    @else
                        No students found in your department.
                    @endif
                </td></tr>
            @endforelse
            </tbody>
        </table>
        @if(method_exists($students, 'links'))
            <div style="margin-top:12px;">{{ $students->onEachSide(1)->links() }}</div>
        @endif
    </div>
@endsection
