@extends('layouts.dean')

@php
    $pageTitle = 'Dean Overview';
    $pageHeading = 'Dean Dashboard';
    $activeNav = 'overview';
@endphp

@section('content')
    <div class="cards">
        <div class="card"><h4>Teachers in Department</h4><p>{{ $totalTeachers }}</p></div>
        <div class="card"><h4>Total Evaluations</h4><p>{{ $totalEvaluations }}</p></div>
        <div class="card"><h4>Pending Forward</h4><p>{{ $pendingForwardCount }}</p></div>
    </div>
@endsection
