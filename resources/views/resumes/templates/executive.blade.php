@php $accent = $resume->primary_color ?: '#0f766e'; $fs = (int) ($resume->font_size ?: 11); @endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>{{ $portfolio->full_name }} — Executive Resume</title>
  <style>
    @page { size: A4; margin: 15mm 18mm; }
    body { font-family: "{{ $resume->font_family ?: 'Times-Roman' }}", serif; font-size: {{ $fs }}pt; color: #111827; line-height: 1.45; margin: 0; padding: {{ $isPreview ? '20px' : '0' }}; background: {{ $isPreview ? '#e2e8f0' : '#fff' }}; }
    .a4-page { max-width: 210mm; margin: 0 auto; background: #fff; {{ $isPreview ? 'padding: 16mm; box-shadow: 0 8px 30px rgba(0,0,0,.12);' : '' }} }
    .top-center { text-align: center; border-bottom: 2px solid #111827; padding-bottom: 10px; margin-bottom: 14px; }
    .photo { width: 64px; height: 64px; border-radius: 6px; object-fit: cover; margin-bottom: 6px; }
    h1 { margin: 0; font-size: {{ $fs + 10 }}pt; letter-spacing: 0.5px; }
    .headline { color: {{ $accent }}; font-weight: bold; font-size: {{ $fs + 1 }}pt; margin: 3px 0; }
    .contact-line { font-size: {{ max($fs - 1.5, 8.5) }}pt; color: #374151; }
    .sec { margin-bottom: 12px; }
    .sec-title { font-size: {{ $fs + 1 }}pt; font-weight: bold; text-transform: uppercase; color: {{ $accent }}; border-bottom: 1px solid {{ $accent }}; padding-bottom: 2px; margin-bottom: 6px; }
    .item { margin-bottom: 8px; page-break-inside: avoid; }
    .item-title { font-weight: bold; }
    .item-date { float: right; font-size: {{ max($fs - 1.5, 8.5) }}pt; color: #4b5563; }
    .item-sub { font-style: italic; font-size: {{ max($fs - 1, 9) }}pt; color: #4b5563; margin-bottom: 2px; }
    .item-desc, .summary-text { margin: 0 0 4px 0; }
    .item-meta { font-size: {{ max($fs - 1.5, 8.5) }}pt; color: #4b5563; }
    ul.bullets { margin: 2px 0 4px 16px; padding: 0; }
    .skill-pill { display: inline-block; margin-right: 10px; font-size: {{ max($fs - 0.5, 9) }}pt; }
    @media print { body { background: #fff; padding: 0; } .a4-page { box-shadow: none; padding: 0; } }
  </style>
</head>
<body>
  <div class="a4-page">
    <div class="top-center">
      @if($photoDataUri)<div><img src="{{ $photoDataUri }}" class="photo" alt=""></div>@endif
      <h1>{{ $portfolio->full_name }}</h1>
      @if($portfolio->headline)<div class="headline">{{ $portfolio->headline }}</div>@endif
      <div class="contact-line">{{ implode('  |  ', array_filter([$portfolio->email, $portfolio->phone, $portfolio->city, $portfolio->website])) }}</div>
    </div>
    @include('resumes.partials.sections')
  </div>
</body>
</html>
