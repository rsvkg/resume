<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>{{ $user->name }} — Career Intelligence Report</title>
  <style>
    @page { size: A4; margin: 14mm 16mm; }
    body { font-family: "DejaVu Sans", sans-serif; font-size: 10pt; color: #1e293b; line-height: 1.45; }
    h1 { font-size: 18pt; color: #0f172a; margin: 0 0 4px; }
    h2 { font-size: 12pt; color: #149ddd; border-bottom: 1px solid #cbd5e1; padding-bottom: 3px; margin: 14px 0 8px; text-transform: uppercase; }
    .meta { font-size: 9pt; color: #475569; margin-bottom: 12px; }
    .box { background: #f8fafc; border: 1px solid #cbd5e1; padding: 8px 10px; border-radius: 4px; margin-bottom: 8px; page-break-inside: avoid; }
    .badge { display: inline-block; background: #e0f2fe; padding: 2px 6px; border-radius: 3px; font-size: 8.5pt; margin: 2px 3px 2px 0; }
    ul { margin: 4px 0 6px 16px; padding: 0; }
  </style>
</head>
<body>
  <h1>AI Career Intelligence Report — {{ $user->portfolio?->full_name ?? $user->name }}</h1>
  <div class="meta">Generated {{ now()->format('Y-m-d H:i') }} &bull; Target Role: {{ $user->careerPreference?->target_role ?: ($user->portfolio?->headline ?: 'Software Developer') }} &bull; Location: {{ $user->careerPreference?->city ?: 'India' }}</div>

  <h2>1. ATS Resume Evaluation (Estimated Compatibility)</h2>
  @if($latestAnalysis)
    <div class="box">
      <strong>Estimated Overall ATS Score: {{ $latestAnalysis->ats_score }}/100</strong> ({{ $latestAnalysis->ai_provider_used }})<br>
      <small>Note: This is an estimated compatibility score, not a guarantee of passing any specific employer's ATS.</small>
      <ul>
        @foreach(($latestAnalysis->recommendations ?? []) as $rec)<li>{{ $rec }}</li>@endforeach
      </ul>
    </div>
  @else
    <p>No CV analysis recorded yet.</p>
  @endif

  <h2>2. Skills &amp; Gap Analysis</h2>
  @if($latestGap)
    <div class="box">
      <strong>Target Role: {{ $latestGap->target_role }}</strong> (Est. {{ $latestGap->estimated_hours }} learning hours)<br>
      <div><strong>Mastered:</strong> {{ implode(', ', $latestGap->mastered_skills ?: ['None']) }}</div>
      <div><strong>Missing:</strong> {{ implode(', ', $latestGap->missing_skills ?: ['None']) }}</div>
    </div>
  @endif

  <h2>3. Top Career Recommendations</h2>
  @foreach($user->careerRecommendations->take(4) as $rec)
    <div class="box">
      <strong>{{ $rec->role_title }}</strong> — Readiness: {{ $rec->readiness_percentage }}% ({{ $rec->experience_required }})<br>
      <small>{{ $rec->match_reason }}</small>
    </div>
  @endforeach

  <h2>4. Learning Roadmap</h2>
  @foreach($user->learningRoadmaps as $rm)
    <div class="box">
      <strong>{{ $rm->horizon_days }}-Day Plan:</strong>
      <ul>@foreach(($rm->milestones ?? []) as $m)<li>{{ $m }}</li>@endforeach</ul>
    </div>
  @endforeach

  <h2>5. Market Benchmarks &amp; Future Outlook</h2>
  @foreach($snapshots as $snap)
    <div class="box">
      <strong>{{ $snap->role_title }} ({{ $snap->city }})</strong> — Demand Score: {{ $snap->demand_score }}/100 &bull; Confidence: {{ $snap->confidence_level }}<br>
      <small>Source: {{ $snap->source?->name }} ({{ $snap->collected_at?->format('Y-m-d') }})</small>
    </div>
  @endforeach
</body>
</html>
