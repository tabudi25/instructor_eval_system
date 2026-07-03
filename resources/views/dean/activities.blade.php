@extends('layouts.dean')

@php
    $pageTitle = 'Activities';
    $pageHeading = 'Recent Activities';
    $activeNav = 'activities';
@endphp

@section('content')
    <div class="panel">
        <h3>Recent Evaluation Activities</h3>
        <table>
            <thead><tr><th>Evaluator</th><th>Teacher</th><th>Date</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($recentActivities as $activity)
                <tr>
                    <td><span class="muted">Anonymous student</span></td>
                    <td>{{ $activity->teacher->name ?? 'Unknown' }}</td>
                    <td>{{ $activity->updated_at->format('M d, Y H:i') }}</td>
                    <td>@if($activity->sent_to_teacher)<span class="chip sent">Sent to Teacher</span>@else<span class="chip pending">Pending Forward</span>@endif</td>
                </tr>
            @empty
                <tr><td colspan="4">No recent activity.</td></tr>
            @endforelse
            </tbody>
        </table>
        @if(method_exists($recentActivities, 'links'))
            <div style="margin-top:12px;">{{ $recentActivities->appends(request()->query())->links() }}</div>
        @endif
    </div>
@endsection
