@extends('layouts.teacher')

@php
    $pageTitle = 'Teacher Dashboard';
    $activeNav = 'dashboard';
    $heading = 'Welcome, ' . $teacher->name;
@endphp

@section('content')
    <div class="feature-grid">
        <div class="feature-box">
            <h3>Profile</h3>
            <p><strong>Email:</strong> {{ $teacher->email }}</p>
            <p><strong>Role:</strong> {{ ucfirst($teacher->role) }}</p>
        </div>
        <div class="feature-box">
            <h3>Total Evaluations</h3>
            <p style="font-size: 2em; font-weight: bold; color: #800020;">{{ $receivedEvaluations }}</p>
        </div>
        <div class="feature-box">
            <h3>Average Rating</h3>
            <p style="font-size: 2em; font-weight: bold; color: {{ $averageRating >= 4 ? '#800020' : ($averageRating >= 3 ? '#FF9800' : '#F44336') }};">
                {{ number_format($averageRating, 2) }} / 5.0
            </p>
        </div>
        <div class="feature-box">
            <h3>Rating Trend</h3>
            <p style="font-size: 1.5em; color: {{ $ratingTrend >= 0 ? '#800020' : '#F44336' }};">
                {{ $ratingTrend >= 0 ? '↑' : '↓' }} {{ abs($ratingTrend) > 0 ? number_format(abs($ratingTrend), 2) : 'No change' }}
            </p>
        </div>
    </div>

    <div class="chart-container">
        <h2>Performance Overview</h2>
        <div class="rating-bar">
            <div class="rating-fill" style="width: {{ ($averageRating / 5) * 100 }}%;">
                {{ round(($averageRating / 5) * 100) }}%
            </div>
        </div>
        <p style="text-align: center; margin-top: 10px;"><strong>Overall Performance Rating</strong></p>
    </div>

    @if(!empty($questionBreakdown))
        <div class="stats-box">
            <h2>Question-by-Question Analysis</h2>
            <table>
                <thead><tr><th style="width: 60%;">Question</th><th>Average Rating</th><th>Visual</th></tr></thead>
                <tbody>
                    @foreach($questionBreakdown as $qb)
                        <tr>
                            <td>{{ $qb['question'] }}</td>
                            <td><strong style="color: {{ $qb['average'] >= 4 ? '#800020' : ($qb['average'] >= 3 ? 'orange' : 'red') }};">{{ number_format($qb['average'], 2) }} / 5.0</strong></td>
                            <td><div class="rating-bar" style="width: 150px; height: 20px;"><div class="rating-fill" style="width: {{ ($qb['average'] / 5) * 100 }}%; font-size: 11px;">{{ round(($qb['average'] / 5) * 100) }}%</div></div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="stats-box">
        <h2>Who evaluated (aggregated)</h2>
        <p class="muted" style="margin-bottom: 12px;">Counts are for all evaluations you received. Individual students are not identified.</p>
        <table>
            <thead><tr><th>Year level</th><th style="text-align:center;">Students who evaluated</th><th style="text-align:center;">Submitted evaluations</th></tr></thead>
            <tbody>
                @forelse(($teacherEvaluationParticipationByYear ?? []) as $row)
                    <tr><td>{{ $row['year_level_label'] }}</td><td style="text-align:center;">{{ $row['distinct_student_evaluators'] }}</td><td style="text-align:center;">{{ $row['submitted_evaluation_count'] }}</td></tr>
                @empty
                    <tr><td colspan="3" class="muted" style="text-align:center;">No submitted evaluations yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
