@php $accent = $resume->primary_color ?: '#149ddd'; $fs = (int) ($resume->font_size ?: 11); @endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>{{ $portfolio->full_name }} — Resume</title>
  <style>
    @page { size: A4; margin: 12mm 14mm; }
    * { box-sizing: border-box; }
    body { font-family: "{{ $resume->font_family ?: 'DejaVu Sans' }}", sans-serif; font-size: {{ $fs }}pt; color: #1e293b; line-height: 1.42; margin: 0; padding: {{ $isPreview ? '20px' : '0' }}; background: {{ $isPreview ? '#e2e8f0' : '#fff' }}; }
    .a4-page { max-width: 210mm; margin: 0 auto; background: #fff; {{ $isPreview ? 'box-shadow: 0 8px 30px rgba(0,0,0,.12);' : '' }} }
    .banner { background: #0f172a; color: #fff; padding: 14px 18px; border-bottom: 4px solid {{ $accent }}; margin-bottom: 14px; }
    .banner-tbl { width: 100%; border-collapse: collapse; }
    .photo { width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 2px solid {{ $accent }}; }
    h1 { margin: 0 0 2px 0; font-size: {{ $fs + 8 }}pt; color: #fff; }
    .headline { color: {{ $accent }}; font-weight: bold; font-size: {{ $fs + 1 }}pt; margin-bottom: 4px; }
    .contact-line { color: #cbd5e1; font-size: {{ max($fs - 1.5, 8.5) }}pt; }
    .body-wrap { padding: {{ $isPreview ? '0 16px 16px 16px' : '0' }}; }
    .sec { margin-bottom: 12px; }
    .sec-title { font-size: {{ $fs + 1 }}pt; font-weight: bold; text-transform: uppercase; color: #0f172a; border-left: 4px solid {{ $accent }}; padding-left: 8px; margin-bottom: 7px; }
    .item { margin-bottom: 8px; page-break-inside: avoid; }
    .item-title { font-weight: bold; }
    .item-date { float: right; font-size: {{ max($fs - 1.5, 8.5) }}pt; color: {{ $accent }}; font-weight: bold; }
    .item-sub { font-size: {{ max($fs - 1, 9) }}pt; color: #475569; margin-bottom: 3px; }
    .item-desc, .summary-text { margin: 0 0 4px 0; }
    .item-meta { font-size: {{ max($fs - 1.5, 8.5) }}pt; color: #475569; }
    ul.bullets { margin: 2px 0 4px 16px; padding: 0; }
    .skill-pill { display: inline-block; background: #e0f2fe; color: #0f172a; border-radius: 3px; padding: 2px 7px; margin: 0 4px 4px 0; font-size: {{ max($fs - 1, 8.5) }}pt; }
    @media print { body { background: #fff; padding: 0; } .a4-page { box-shadow: none; } }
  </style>
</head>
<body>
  <div class="a4-page">
    <div class="banner">
      <table class="banner-tbl">
        <tr>
          @if($photoDataUri)
            <td style="width:76px;"><img src="{{ $photoDataUri }}" class="photo" alt=""></td>
          @endif
          <td>
            <h1>{{ $portfolio->full_name }}</h1>
            @if($portfolio->headline)<div class="headline">{{ $portfolio->headline }}</div>@endif
            <div class="contact-line">{{ implode('  •  ', array_filter([$portfolio->email, $portfolio->phone, $portfolio->city, $portfolio->website])) }}</div>
          </td>
        </tr>
      </table>
    </div>
    <div class="body-wrap">
      @include('resumes.partials.sections')
    </div>
  </div>
</body>
</html>
