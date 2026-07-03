@extends('layouts.dean')

@php
    $pageTitle = 'Evaluation Result';
    $pageHeading = 'Evaluation Result';
    $activeNav = 'evaluations';
@endphp

@section('content')
    <div class="panel">
        <div style="display:flex; justify-content:space-between; gap:12px; align-items:center; flex-wrap:wrap; margin-bottom:12px;">
            <h3 style="margin:0;">Evaluation Details</h3>
            <a href="{{ route('dean.evaluations') }}" style="text-decoration:none; background:#800020; color:#fff; padding:8px 12px; border-radius:6px;">Back to Evaluations</a>
        </div>

        <div class="row" style="margin-bottom:12px;">
            <div class="card" style="min-width:220px;">
                <h4>Teacher</h4>
                <p style="font-size:18px;">{{ $evaluation->teacher->name ?? 'Unknown' }}</p>
            </div>
            <div class="card" style="min-width:220px;">
                <h4>Date Submitted</h4>
                <p style="font-size:18px;">{{ $evaluation->updated_at->format('M d, Y H:i') }}</p>
            </div>
            <div class="card" style="min-width:220px;">
                <h4>Overall Average</h4>
                @php
                    $avg = (is_array($evaluation->answers) && count($evaluation->answers) > 0)
                        ? array_sum($evaluation->answers) / count($evaluation->answers)
                        : 0;
                @endphp
                <p style="font-size:18px;">{{ number_format($avg, 2) }} / 5.0</p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:60%;">Question</th>
                    <th style="text-align:center;">Rating</th>
                    <th style="text-align:center;">Label</th>
                </tr>
            </thead>
            <tbody>
                @forelse($answerRows as $row)
                    <tr>
                        <td>{{ $row['question'] }}</td>
                        <td style="text-align:center;">{{ $row['rating'] }} / 5</td>
                        <td style="text-align:center;">{{ $row['label'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">No answers recorded for this evaluation.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px; background:#fff9e6; border:1px solid #ffe082; border-radius:10px; padding:14px;">
            <h4 style="margin:0 0 10px; color:#800020;"><i class="fas fa-comments"></i> Anonymous written comments</h4>
            <p style="margin:0 0 10px; font-size:13px; color:#666;">Comments from all forwarded evaluations for this instructor in your department.</p>
            <div id="deanCommentCarousel" style="display:flex; align-items:stretch; gap:10px; max-width:100%;">
                <button type="button" id="deanCommentPrev" style="flex:0 0 auto; min-width:44px; font-size:18px; font-weight:bold; align-self:center;" aria-label="Previous comment">←</button>
                <div id="commentBox" style="flex:1; min-width:0; background:#fff; border:1px solid #ffe082; border-radius:8px; padding:14px 16px; min-height:88px; overflow:hidden; word-wrap:break-word;"></div>
                <button type="button" id="deanCommentNext" style="flex:0 0 auto; min-width:44px; font-size:18px; font-weight:bold; align-self:center;" aria-label="Next comment">→</button>
            </div>
            <p style="margin:10px 0 0; font-size:12px; color:#666;"><i class="fas fa-user-shield"></i> Anonymous — student identity is hidden.</p>
        </div>
    </div>
@endsection

@section('scripts')
<script>
(function () {
    let currentIndex = 0;
    let comments = @json($teacherWrittenComments ?? []);

    function escapeHtml(text) {
        if (text == null) return '';
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(text).replace(/[&<>"']/g, function (m) { return map[m]; });
    }

    function renderComment() {
        var box = document.getElementById('commentBox');
        var prevBtn = document.getElementById('deanCommentPrev');
        var nextBtn = document.getElementById('deanCommentNext');
        if (!box) return;

        if (!comments.length) {
            box.innerHTML = '<p style="margin:0; color:#888;">No comments available</p>';
            if (prevBtn) prevBtn.style.visibility = 'hidden';
            if (nextBtn) nextBtn.style.visibility = 'hidden';
            return;
        }

        if (prevBtn) prevBtn.style.visibility = 'visible';
        if (nextBtn) nextBtn.style.visibility = 'visible';

        var c = comments[currentIndex];
        box.innerHTML =
            '<p style="margin:0; color:#333; line-height:1.6; white-space:pre-wrap;">' + escapeHtml(c.text) + '</p>' +
            '<small style="display:block; margin-top:10px; color:#888;">' + escapeHtml(c.date || '') + '</small>';
    }

    function nextComment() {
        if (!comments.length) return;
        currentIndex = (currentIndex + 1) % comments.length;
        renderComment();
    }

    function prevComment() {
        if (!comments.length) return;
        currentIndex = (currentIndex - 1 + comments.length) % comments.length;
        renderComment();
    }

    document.addEventListener('DOMContentLoaded', function () {
        renderComment();
        var p = document.getElementById('deanCommentPrev');
        var n = document.getElementById('deanCommentNext');
        if (p) p.addEventListener('click', prevComment);
        if (n) n.addEventListener('click', nextComment);
    });
})();
</script>
@endsection
