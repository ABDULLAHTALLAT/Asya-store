@extends('admin.layout')
@section('body')
<div class="stats">@foreach($stats as $label => $value)<div class="box"><b>{{ $value }}</b>{{ $label }}</div>@endforeach</div>
@foreach(['أوردرات آخر ٧ أيام' => $days, 'أكثر المنتجات طلبا' => $top, 'حالة الأوردرات' => $statuses] as $title => $chart)
  <section class="box"><h2>{{ $title }}</h2>
    @forelse($chart as $label => $value)
      <div class="bar"><span>{{ $label }}</span><i><u style="width:{{ $value / max(1, $chart->max()) * 100 }}%"></u></i><b>{{ $value }}</b></div>
    @empty <p>لسه مفيش بيانات.</p>
    @endforelse
  </section>
@endforeach
@endsection
