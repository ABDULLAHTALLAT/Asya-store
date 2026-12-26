{{-- 12-month chart: bars = revenue, line = net profit. $months comes from Finance::months(). --}}
@php
  $W = 720; $H = 250; $top = 14; $bot = 30; $ph = $H - $top - $bot;
  $max = max(1, collect($months)->max('revenue'));
  $min = min(0, collect($months)->min('net'));
  $y = fn ($v) => round($top + ($max - $v) / ($max - $min) * $ph, 1);
  $slot = $W / count($months); $bw = $slot * .5;
  $pts = [];
@endphp
<svg class="chart" viewBox="0 0 {{ $W }} {{ $H }}" role="img" aria-label="الإيراد وصافي الربح لآخر 12 شهر">
  @foreach([0, .5, 1] as $g)@php($gy = round($top + $g * $ph, 1))<line x1="0" x2="{{ $W }}" y1="{{ $gy }}" y2="{{ $gy }}" stroke="#eee3d3" stroke-width="1"/>@endforeach
  <line x1="0" x2="{{ $W }}" y1="{{ $y(0) }}" y2="{{ $y(0) }}" stroke="#bda98f" stroke-width="1.3"/>
  @foreach($months as $i => $m)
    @php($x = $i * $slot + ($slot - $bw) / 2)
    @php($cx = $i * $slot + $slot / 2)
    @php($pts[] = $cx.','.$y($m['net']))
    <rect x="{{ $x }}" y="{{ $y($m['revenue']) }}" width="{{ $bw }}" height="{{ max(0, $y(0) - $y($m['revenue'])) }}" rx="4" fill="#c9a96e"><title>{{ $m['label'] }}: إيراد {{ money($m['revenue']) }}</title></rect>
    <text x="{{ $cx }}" y="{{ $H - 10 }}" text-anchor="middle">{{ substr($m['label'], 5) }}</text>
  @endforeach
  <polyline points="{{ implode(' ', $pts) }}" fill="none" stroke="#7a0c1e" stroke-width="2.5" stroke-linejoin="round"/>
  @foreach($months as $i => $m)<circle cx="{{ $i * $slot + $slot / 2 }}" cy="{{ $y($m['net']) }}" r="4" fill="{{ $m['net'] < 0 ? '#b3261e' : '#7a0c1e' }}"><title>{{ $m['label'] }}: صافي ربح {{ money($m['net']) }}</title></circle>@endforeach
</svg>
<div class="legend"><span><i style="background:#c9a96e"></i>الإيراد</span><span><i style="background:#7a0c1e"></i>صافي الربح</span></div>
