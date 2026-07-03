@extends('layouts.dean')

@php
    $pageTitle = 'My Assigned Subjects';
    $pageHeading = 'My Assigned Subjects';
    $activeNav = 'my-assigned-subjects';
@endphp

@section('content')
    <div class="panel">
        <h3>Subjects assigned to me</h3>
        <p class="muted" style="margin: 0 0 10px;">Only subjects where you are the assigned instructor are listed here.</p>

        <form method="GET" action="{{ route('dean.my-assigned-subjects') }}">
            <div class="row" style="margin-bottom:10px;">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search subject code or name">
                @if(\Illuminate\Support\Facades\Schema::hasColumn('subjects', 'subject_type'))
                    <select name="subject_type">
                        <option value="">All Types</option>
                        <option value="major" {{ request('subject_type') === 'major' ? 'selected' : '' }}>Major</option>
                        <option value="minor" {{ request('subject_type') === 'minor' ? 'selected' : '' }}>Minor</option>
                    </select>
                @endif
                <button type="submit">Filter</button>
            </div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Subject Code</th>
                    <th>Subject Name</th>
                    <th>Type</th>
                    <th>Department</th>
                    <th>Schedule</th>
                </tr>
            </thead>
            <tbody>
                @forelse($myAssignedSubjects as $subject)
                    <tr>
                        <td><strong>{{ $subject->code }}</strong></td>
                        <td>{{ $subject->name }}</td>
                        <td>
                            @if(isset($subject->subject_type))
                                {{ ucfirst($subject->subject_type) }}
                            @else
                                Major
                            @endif
                        </td>
                        <td>
                            @if($subject->course)
                                {{ $subject->course->code }} - {{ $subject->course->name }}
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if($subject->year_level)
                                {{ $subject->year_level }}{{ $subject->year_level == 1 ? 'st' : ($subject->year_level == 2 ? 'nd' : ($subject->year_level == 3 ? 'rd' : 'th')) }} Year
                            @else
                                —
                            @endif
                            @if($subject->semester)
                                • {{ $subject->semester }}
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No assigned subjects found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if(method_exists($myAssignedSubjects, 'links'))
            <div style="margin-top:12px;">{{ $myAssignedSubjects->onEachSide(1)->links() }}</div>
        @endif
    </div>
@endsection

