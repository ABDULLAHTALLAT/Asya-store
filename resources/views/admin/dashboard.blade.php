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
{{-- المبيعات الشهرية ومتوسط الأوردر --}}
<section class="box wide"><h2>مبيعات آخر ١٢ شهر، متوسط الأوردر {{ number_format($average) }} ج.م</h2>
  @foreach($months as $label => $value)<div class="bar"><span>{{ $label }}</span><i><u style="width:{{ $value / max(1, $months->max()) * 100 }}%"></u></i><b>{{ number_format($value) }}</b></div>@endforeach
</section>
{{-- مراجعة التقييمات من نفس الصفحة --}}
<section class="box wide"><h2>تقييمات مستنية المراجعة</h2>
  @forelse($pending as $r)<div class="row"><span>{{ $r->name }} ({{ $r->stars }}★) {{ $r->comment }}</span>
    <form method="POST" action="{{ route('admin.reviews.approve', $r) }}">@csrf @method('PATCH')<button>نشر</button></form>
    <form method="POST" action="{{ route('admin.reviews.destroy', $r) }}">@csrf @method('DELETE')<button>حذف</button></form>
  </div>@empty <p>مفيش تقييمات مستنية.</p>@endforelse
</section>
{{-- جدول كل المنتجات --}}
<section class="box wide"><h2>كل المنتجات</h2>
  <table><tr><th></th><th>المنتج</th><th>السعر</th><th>المخزون</th><th>التقييم</th></tr>
  @foreach($catalog as $p)<tr><td>@if($p->imageUrl())<img src="{{ $p->imageUrl() }}" alt="">@endif</td><td>{{ $p->name_ar }}</td><td>{{ number_format($p->price) }}</td><td>{{ $p->stock ?? '-' }}</td><td>{{ $p->reviews_count ? number_format($p->reviews_avg_stars, 1).' ★ ('.$p->reviews_count.')' : '-' }}</td></tr>@endforeach
  </table>
</section>
@endsection
