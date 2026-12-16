@php $accent = $resume->primary_color ?: '#149ddd'; $fs = (int) ($resume->font_size ?: 11); @endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>{{ $portfolio->full_name }} — Resume</title>
  <style>
    @page { size: A4; margin: 14mm 16mm; }
    * { box-sizing: border-box; }
    body { font-family: "{{ $resume->font_family ?: 'DejaVu Sans' }}", sans-serif; font-size: {{ $fs }}pt; color: #1e293b; line-height: 1.45; margin: 0; padding: {{ $isPreview ? '20px' : '0' }}; background: {{ $isPreview ? '#e2e8f0' : '#fff' }}; }
    .a4-page { max-width: 210mm; margin: 0 auto; background: #fff; {{ $isPreview ? 'padding: 16mm; box-shadow: 0 8px 30px rgba(0,0,0,.12);' : '' }} }
    .header-tbl { width: 100%; border-bottom: 2px solid {{ $accent }}; padding-bottom: 10px; margin-bottom: 14px; border-collapse: collapse; }
    .header-tbl td { vertical-align: middle; }
    .photo { width: 68px; height: 68px; border-radius: 50%; object-fit: cover; border: 2px solid {{ $accent }}; }
    h1 { margin: 0 0 2px 0; font-size: {{ $fs + 9 }}pt; color: #0f172a; }
    .headline { font-size: {{ $fs + 1 }}pt; color: {{ $accent }}; font-weight: bold; margin-bottom: 4px; }
    .contact-line { font-size: {{ max($fs - 1.5, 8.5) }}pt; color: #475569; }
    .sec { margin-bottom: 12px; }
    .sec-title { font-size: {{ $fs + 1 }}pt; font-weight: bold; text-transform: uppercase; color: {{ $accent }}; border-bottom: 1px solid #cbd5e1; padding-bottom: 3px; margin-bottom: 7px; letter-spacing: 0.4px; }
    .item { margin-bottom: 8px; page-break-inside: avoid; }
    .item-head { width: 100%; margin-bottom: 2px; }
    .item-title { font-weight: bold; color: #0f172a; }
    .item-date { float: right; font-size: {{ max($fs - 1.5, 8.5) }}pt; color: #64748b; }
    .item-sub { font-style: italic; font-size: {{ max($fs - 1, 9) }}pt; color: #475569; margin-bottom: 3px; }
    .item-desc, .summary-text { margin: 0 0 4px 0; }
    .item-meta { font-size: {{ max($fs - 1.5, 8.5) }}pt; color: #475569; }
    ul.bullets { margin: 2px 0 4px 16px; padding: 0; }
    ul.bullets li { margin-bottom: 2px; }
    .skill-pill { display: inline-block; background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 4px; padding: 2px 7px; margin: 0 4px 4px 0; font-size: {{ max($fs - 1, 8.5) }}pt; }
    @media print { body { background: #fff; padding: 0; } .a4-page { box-shadow: none; padding: 0; } }
  </style>
</head>
<body>
  <div class="a4-page">
    <table class="header-tbl">
      <tr>
        <td>
          <h1>{{ $portfolio->full_name }}</h1>
          @if($portfolio->headline)<div class="headline">{{ $portfolio->headline }}</div>@endif
          <div class="contact-line">
            {{ implode('  |  ', array_filter([$portfolio->email, $portfolio->phone, $portfolio->city, $portfolio->website])) }}
          </div>
        </td>
        @if($photoDataUri)
          <td style="width:80px;text-align:right;"><img src="{{ $photoDataUri }}" class="photo" alt=""></td>
        @endif
      </tr>
    </table>
    @include('resumes.partials.sections')
  </div>
</body>
</html>
