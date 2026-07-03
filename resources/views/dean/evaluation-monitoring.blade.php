@extends('layouts.dean')

@php
    $pageTitle = 'Evaluation Monitoring';
    $pageHeading = 'Evaluation Monitoring';
    $activeNav = 'evaluation-monitoring';
@endphp

@section('head')
    <style>
        @include('partials.evaluation-monitoring-dept-styles')
    </style>
@endsection

@section('content')
    <div class="panel">
        <p style="color: #666; margin: 0 0 20px; font-size: 14px;">
            Share of <strong>active students</strong> in your department (including those enrolled in your subjects) who have submitted at least one evaluation.
        </p>
        @include('partials.evaluation-monitoring-by-department')
    </div>
@endsection
