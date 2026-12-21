@extends('admin.layout')
@section('body')
<header class="head"><h1>لوحة تحكم آسية</h1><a class="cta" href="{{ route('admin.products') }}">إضافة منتج</a></header>
<div class="stats">@foreach($stats + $more as $label => $value)<div class="box"><b>{{ $value }}</b>{{ $label }}</div>@endforeach</div>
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
