@php $accent = $resume->primary_color ?: '#111827'; $fs = (int) ($resume->font_size ?: 11); @endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>{{ $portfolio->full_name }} — ATS Minimal Resume</title>
  <style>
    @page { size: A4; margin: 14mm 16mm; }
    body { font-family: "{{ $resume->font_family ?: 'Helvetica' }}", sans-serif; font-size: {{ $fs }}pt; color: #111827; line-height: 1.4; margin: 0; padding: {{ $isPreview ? '20px' : '0' }}; background: {{ $isPreview ? '#e2e8f0' : '#fff' }}; }
    .a4-page { max-width: 210mm; margin: 0 auto; background: #fff; {{ $isPreview ? 'padding: 16mm; box-shadow: 0 8px 30px rgba(0,0,0,.12);' : '' }} }
    h1 { margin: 0 0 2px 0; font-size: {{ $fs + 8 }}pt; color: {{ $accent }}; }
    .headline { font-size: {{ $fs + 0.5 }}pt; font-weight: bold; color: #374151; margin-bottom: 3px; }
    .contact-line { font-size: {{ max($fs - 1.5, 8.5) }}pt; color: #4b5563; border-bottom: 1px solid #d1d5db; padding-bottom: 8px; margin-bottom: 12px; }
    .sec { margin-bottom: 11px; }
    .sec-title { font-size: {{ $fs + 0.5 }}pt; font-weight: bold; text-transform: uppercase; color: {{ $accent }}; border-bottom: 1px solid #e5e7eb; padding-bottom: 2px; margin-bottom: 5px; }
    .item { margin-bottom: 7px; page-break-inside: avoid; }
    .item-title { font-weight: bold; }
    .item-date { float: right; font-size: {{ max($fs - 1.5, 8.5) }}pt; color: #4b5563; }
    .item-sub { font-size: {{ max($fs - 1, 9) }}pt; color: #4b5563; }
    .item-desc, .summary-text { margin: 2px 0 4px 0; }
    .item-meta { font-size: {{ max($fs - 1.5, 8.5) }}pt; color: #4b5563; }
    ul.bullets { margin: 2px 0 4px 16px; padding: 0; }
    .skill-pill { display: inline-block; margin-right: 8px; font-size: {{ max($fs - 0.5, 9) }}pt; }
    @media print { body { background: #fff; padding: 0; } .a4-page { box-shadow: none; padding: 0; } }
  </style>
</head>
<body>
  <div class="a4-page">
    <h1>{{ $portfolio->full_name }}</h1>
    @if($portfolio->headline)<div class="headline">{{ $portfolio->headline }}</div>@endif
    <div class="contact-line">{{ implode('  |  ', array_filter([$portfolio->email, $portfolio->phone, $portfolio->city, $portfolio->website])) }}</div>
    @include('resumes.partials.sections')
  </div>
</body>
</html>
