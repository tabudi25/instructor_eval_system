<!-- Overview Section -->
<div id="overview" class="content-section active">
    <h2 style="margin-bottom: 20px; color: #333;">Overview</h2>
    <div class="feature-grid">
        <div class="feature-box">
            <h3>Teachers</h3>
            <p>Total: {{ $teachersCount }}</p>
        </div>
        <div class="feature-box">
            <h3>Deans</h3>
            <p>Total: {{ $deansCount ?? 0 }}</p>
        </div>
        <div class="feature-box">
            <h3>Students</h3>
            <p>Total: {{ $studentsCount }}</p>
        </div>
        <div class="feature-box">
            <h3>Questions</h3>
            <p>Total: {{ $questionsCount }}</p>
        </div>
        <div class="feature-box">
            <h3>Evaluations</h3>
            <p>Total: {{ $evaluationsCount }}</p>
        </div>
    </div>
</div>
