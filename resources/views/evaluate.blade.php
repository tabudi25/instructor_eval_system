<!DOCTYPE html>
<html>
<head>
    <title>Evaluation Form</title>
    <link rel="stylesheet" href="{{ asset('css/evaluate.css') }}">
</head>
<body>
    @include('partials.sweetalert')
    @include('partials.evaluation-timer')

<h2>Instructor Evaluation Form for {{ $teacher->name }}</h2>

@if(!empty($evaluationLocked))
    <p style="padding:12px 16px;background:#fff3e0;border-left:4px solid #ef6c00;color:#5d4037;margin:16px 0;max-width:640px;">
        <strong>Evaluation already submitted.</strong> You cannot edit or resubmit this form.
    </p>
    @if($evaluation)
        @foreach($questions as $index => $question)
            <p>{{ $index + 1 }}. {{ $question->text }}</p>
            @php
                $existing = $evaluation->answers[$question->id] ?? null;
            @endphp
            <p style="margin-bottom:12px;"><strong>Rating:</strong> {{ $existing ?? '—' }} / 5</p>
        @endforeach
        <p>Additional Comments</p>
        <p style="white-space:pre-wrap;border:1px solid #ddd;padding:10px;background:#fafafa;">{{ $evaluation->comments ?: '—' }}</p>
    @endif
@else
<form method="POST" action="{{ route('evaluation.submit', $teacher) }}">
    @csrf

    @foreach($questions as $index => $question)
        <p>{{ $index + 1 }}. {{ $question->text }}</p>
        @php
            $existing = $evaluation?->answers[$question->id] ?? null;
        @endphp
        <select name="answers[{{ $question->id }}]">
            @for($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" @if($existing == $i) selected @endif>{{ $i }}</option>
            @endfor
        </select>
    @endforeach

    <p>Additional Comments</p>
    <textarea name="comments" rows="3" style="width:100%;">{{ $evaluation?->comments ?? '' }}</textarea>

    <button type="submit">Submit Evaluation</button>
</form>
@endif

</body>
</html>
