@extends('admin.layout')
@section('body')
<header class="head"><h1>لوحة تحكم آسية</h1><a class="cta" href="{{ route('admin.products') }}">إضافة منتج</a></header>
<div class="stats">@foreach($stats + $more as $label => $value)<div class="box"><b>{{ $value }}</b>{{ $label }}</div>@endforeach</div>
<a class="cta" href="{{ route('admin.export') }}">تصدير التقرير</a>
<section class="box"><h2>المبيعات المؤكدة، آخر ٣٠ يوم (أعلى يوم {{ number_format($sales->max()) }} ج.م)</h2>
  <svg class="area" viewBox="0 0 290 100" preserveAspectRatio="none"><polygon points="0,100 @foreach($sales as $v){{ $loop->index * 10 }},{{ round(100 - $v / max(1, $sales->max()) * 90, 1) }} @endforeach 290,100"/></svg>
</section>
@php($total = max(1, $statuses->sum()))
@php($first = $statuses->values()[0] / $total * 100)
@php($second = $first + $statuses->values()[1] / $total * 100)
<section class="box"><h2>توزيع الأوردرات</h2>
  <div class="donut" style="background:conic-gradient(#C9A96E 0 {{ $first }}%,#7A0C1E 0 {{ $second }}%,#A89F91 0)"></div>
  <p class="row">@foreach($statuses as $label => $n)<span>{{ $label }}: {{ $n }}</span>@endforeach</p>
</section>
<div class="panels">
@foreach(['أوردرات آخر ٧ أيام' => $days, 'أكثر المنتجات طلبا' => $top, 'حالة الأوردرات' => $statuses] as $title => $chart)
  <section class="box"><h2>{{ $title }}</h2>
    @forelse($chart as $label => $value)
      <div class="bar"><span>{{ $label }}</span><i><u style="width:{{ $value / max(1, $chart->max()) * 100 }}%"></u></i><b>{{ $value }}</b></div>
    @empty <p>لسه مفيش بيانات.</p>
    @endforelse
  </section>
@endforeach
  <section class="box"><h2>آخر الأوردرات</h2>
    @forelse($latest as $o)<div class="row"><span>{{ $o->product_name }}</span><span>{{ number_format($o->price) }} ج.م</span><span>{{ \App\Models\Order::STATUSES[$o->status] }}</span></div>
    @empty <p>لسه مفيش أوردرات.</p>@endforelse
  </section>
  <section class="box"><h2>منتجات قربت تخلص</h2>
    @forelse($low as $p)<div class="row"><span>{{ $p->name_ar }}</span><b>{{ $p->stock }}</b></div>
    @empty <p>مفيش منتجات ناقصة.</p>@endforelse
  </section>
</div>
@endsection
