@extends('admin.layout')
@section('title', 'لوحة التحكم')
@section('body')
@php
  $chg = fn ($a, $b) => $b > 0 ? round(($a - $b) / $b * 100) : null;
  $revChg = $chg($now['revenue'], $before['revenue']);
@endphp
<div class="pagehead">
  <div><h1>لوحة تحكم آسية</h1><p class="sub">أرقام شهر {{ today()->translatedFormat('F Y') }} حتى النهارده</p></div>
  <div class="inline"><a class="btn line" href="{{ route('admin.export') }}">تصدير الأوردرات (Excel)</a><a class="btn" href="{{ route('admin.products.create') }}">+ منتج جديد</a></div>
</div>

@if($counts['new'] || $lowMaterials->count() || $noRecipe)
<div class="note" style="background:#fff8e6;border-color:#f0d9a0;color:#7a5200">
  <b>محتاج انتباهك:</b>
  @if($counts['new']) <a href="{{ route('admin.orders', ['status' => 'new']) }}">{{ $counts['new'] }} أوردر جديد مستني تأكيد</a> • @endif
  @if($lowMaterials->count()) <a href="{{ route('admin.materials') }}">{{ $lowMaterials->count() }} خامة قربت تخلص</a> • @endif
  @if($noRecipe) <a href="{{ route('admin.products') }}">{{ $noRecipe }} منتج من غير خامات (التكلفة مش دقيقة)</a> @endif
</div>
@endif

<div class="grid g4">
  <div class="card kpi"><small>إيراد الشهر</small><b>{{ money($now['revenue']) }} <span style="font-size:1rem">ج.م</span></b>
    <i>@if($revChg !== null)<span class="{{ $revChg >= 0 ? 'pos' : 'neg' }}">{{ $revChg >= 0 ? '▲' : '▼' }} {{ abs($revChg) }}%</span> عن الشهر اللي فات@else أوردرات مؤكدة فقط@endif</i></div>
  <div class="card kpi {{ $now['net'] >= 0 ? 'good' : 'badk' }}"><small>صافي الربح</small><b class="{{ $now['net'] >= 0 ? 'pos' : 'neg' }}">{{ money($now['net']) }} <span style="font-size:1rem">ج.م</span></b>
    <i>هامش صافي {{ $now['net_margin'] !== null ? $now['net_margin'].'%' : '-' }}</i></div>
  <div class="card kpi wine"><small>مجمل الربح</small><b>{{ money($now['gross']) }} <span style="font-size:1rem">ج.م</span></b>
    <i>هامش {{ $now['gross_margin'] !== null ? $now['gross_margin'].'%' : '-' }} (قبل المصروفات)</i></div>
  <div class="card kpi"><small>أوردرات مؤكدة</small><b>{{ $now['orders'] }}</b><i>{{ $now['pieces'] }} قطعة • متوسط الأوردر {{ money($now['average']) }} ج.م</i></div>
</div>
<div class="grid g4">
  <div class="card kpi"><small>تكلفة البضاعة المباعة</small><b>{{ money($now['cogs']) }}</b><i>خامات + مصنعية</i></div>
  <div class="card kpi"><small>مصروفات الشهر</small><b>{{ money($now['expenses']) }}</b><i><a href="{{ route('admin.expenses') }}">سجّل مصروف</a></i></div>
  <div class="card kpi"><small>قيمة مخزون الخامات</small><b>{{ money($inventoryValue) }}</b><i><a href="{{ route('admin.materials') }}">إدارة الخامات</a></i></div>
  <div class="card kpi"><small>أوردرات النهارده</small><b>{{ $counts['today'] }}</b><i>{{ $counts['new'] }} جديد مستني تأكيد</i></div>
</div>

<div class="grid g21">
  <section class="card"><div class="ch"><h2>الإيراد وصافي الربح، آخر 12 شهر</h2><a href="{{ route('admin.report') }}">التقرير الكامل</a></div>@include('admin._chart', ['months' => $months])</section>
  <section class="card"><h2>أوردرات آخر 7 أيام</h2><div class="bars">
    @foreach($days as $label => $n)<div class="row"><span>{{ $label }}</span><span class="meter"><u style="width:{{ $n / max(1, $days->max()) * 100 }}%"></u></span><b>{{ $n }}</b></div>@endforeach
  </div></section>
</div>

<div class="grid g3">
  <section class="card"><div class="ch"><h2>خامات قربت تخلص</h2><a href="{{ route('admin.materials') }}">الكل</a></div>
    @forelse($lowMaterials->take(6) as $m)<div class="bars"><div class="row"><span>{{ $m->name }}</span><span class="meter r"><u style="width:{{ $m->min_stock > 0 ? min(100, $m->stock / $m->min_stock * 100) : 0 }}%"></u></span><b>{{ money($m->stock) }} {{ $m->unit }}</b></div></div>
    @empty <p class="empty">كل الخامات كفاية.</p>@endforelse
    @foreach($lowProducts->take(4) as $p)<p class="warn" style="margin:6px 0">⚠ {{ $p->name_ar }}: باقي {{ $p->stock }} قطعة</p>@endforeach
  </section>
  <section class="card"><div class="ch"><h2>منتجات هامشها ضعيف</h2><a href="{{ route('admin.products') }}">المنتجات</a></div>
    @forelse($weak as $p)<div class="bars"><div class="row"><a href="{{ route('admin.products.edit', $p) }}">{{ \Illuminate\Support\Str::limit($p->name_ar, 22) }}</a><span class="meter {{ $p->margin() < 0 ? 'r' : 'y' }}"><u style="width:{{ max(3, min(100, $p->margin() * 2.5)) }}%"></u></span><b class="{{ $p->margin() < 0 ? 'neg' : 'warn' }}">{{ $p->margin() }}%</b></div></div>
    @empty <p class="empty">مفيش منتجات هامشها أقل من 20%.</p>@endforelse
  </section>
  <section class="card"><h2>الأكثر ربحية في المبيعات</h2>
    @forelse($top as $t)<div class="bars"><div class="row"><span>{{ \Illuminate\Support\Str::limit($t->product_name, 22) }}</span><span class="meter g"><u style="width:{{ $t->revenue / max(1, $top->max('revenue')) * 100 }}%"></u></span><b>{{ money($t->revenue) }}</b></div></div>
    @empty <p class="empty">لسه مفيش أوردرات مؤكدة.</p>@endforelse
  </section>
</div>

<div class="grid g2">
  <section class="card"><div class="ch"><h2>آخر الأوردرات</h2><a href="{{ route('admin.orders') }}">كل الأوردرات</a></div>
    <div class="tw"><table class="t">
      @forelse($latest as $o)<tr><td class="nm" data-l="المنتج">{{ \Illuminate\Support\Str::limit($o->product_name, 26) }} <span class="mut">× {{ $o->quantity }}</span></td><td class="num" data-l="الإجمالي">{{ money($o->price) }} ج.م</td><td data-l="الحالة"><span class="pill {{ ['new' => 'warn', 'confirmed' => 'ok', 'cancelled' => 'bad'][$o->status] }}">{{ \App\Models\Order::STATUSES[$o->status] }}</span></td></tr>
      @empty <tr><td class="empty">لسه مفيش أوردرات.</td></tr>@endforelse
    </table></div></section>
  <section class="card"><div class="ch"><h2>تقييمات مستنية المراجعة</h2><a href="{{ route('admin.reviews') }}">الكل</a></div>
    @forelse($pending as $r)<div style="padding:8px 0;border-bottom:1px solid #f0e8db"><b>{{ $r->name }}</b> <span style="color:#c9a96e">{{ str_repeat('★', $r->stars) }}</span><br><span class="mut">{{ $r->comment }}</span>
      <div class="inline" style="margin-top:6px"><form method="POST" action="{{ route('admin.reviews.approve', $r) }}">@csrf @method('PATCH')<button class="btn sm">نشر</button></form>
      <form method="POST" action="{{ route('admin.reviews.destroy', $r) }}" data-confirm="حذف التقييم؟">@csrf @method('DELETE')<button class="btn sm red">حذف</button></form></div></div>
    @empty <p class="empty">مفيش تقييمات مستنية.</p>@endforelse</section>
</div>
@endsection
