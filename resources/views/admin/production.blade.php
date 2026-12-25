@extends('admin.layout')
@section('title', 'الإنتاج والتخطيط')
@section('body')
@php($withRecipe = $products->filter(fn ($p) => $p->materials->isNotEmpty()))
<div class="pagehead"><div><h1>الإنتاج والتخطيط</h1><p class="sub">اعرف تطلع كام إسدال من الخامات اللي عندك، وخطط لكمية جديدة قبل ما تشتري.</p></div></div>

<div class="grid g2">
  <section class="card"><h2>سجّل إنتاج</h2>
    <p class="hint" style="margin-bottom:10px">بيخصم الخامات من المخزون ويضيف القطع الجاهزة لمخزون المنتج.</p>
    <form class="form" method="POST" action="{{ route('admin.production.store') }}">@csrf
      <label class="f">المنتج<select name="product_id" required>@foreach($withRecipe as $p)<option value="{{ $p->id }}">{{ $p->name_ar }} (ينفع {{ $p->canMake() }})</option>@endforeach</select></label>
      <label class="f">عدد القطع<input name="qty" type="number" min="1" value="1" required></label>
      <div class="full"><button class="btn" @disabled($withRecipe->isEmpty())>تسجيل الإنتاج</button></div>
    </form></section>

  <section class="card"><h2>خطط لكمية: محتاج إيه وهتكلفني كام؟</h2>
    <form class="form" method="GET">
      <label class="f">المنتج<select name="plan_product">@foreach($withRecipe as $p)<option value="{{ $p->id }}" @selected(request('plan_product') == $p->id)>{{ $p->name_ar }}</option>@endforeach</select></label>
      <label class="f">عايز أعمل كام قطعة<input name="plan_qty" type="number" min="1" value="{{ request('plan_qty', 20) }}"></label>
      <div class="full"><button class="btn line" @disabled($withRecipe->isEmpty())>احسب</button></div>
    </form></section>
</div>

@if($plan)
<section class="card"><h2>خطة إنتاج {{ $plan['qty'] }} × {{ $plan['product']->name_ar }}
  <span class="pill {{ $plan['ok'] ? 'ok' : 'bad' }}">{{ $plan['ok'] ? 'الخامات كفاية' : 'ناقص خامات' }}</span></h2>
  <div class="tw"><table class="t"><thead><tr><th>الخامة</th><th class="num">المطلوب</th><th class="num">المتاح</th><th class="num">الناقص</th><th class="num">تكلفة الناقص</th></tr></thead>
  @foreach($plan['lines'] as $l)<tr><td class="nm">{{ $l['material']->name }}</td><td class="num" data-l="المطلوب">{{ money($l['need']) }} {{ $l['material']->unit }}</td><td class="num" data-l="المتاح">{{ money($l['have']) }}</td>
    <td class="num {{ $l['missing'] > 0 ? 'neg' : 'pos' }}" data-l="الناقص">{{ $l['missing'] > 0 ? money($l['missing']) : 'كفاية' }}</td><td class="num" data-l="تكلفة الناقص">{{ $l['buy_cost'] > 0 ? money($l['buy_cost']).' ج.م' : '-' }}</td></tr>@endforeach
  <tfoot><tr><td colspan="4">ميزانية الشراء المطلوبة</td><td class="num">{{ money($plan['buy_total']) }} ج.م</td></tr></tfoot></table></div>
  <div class="grid g3" style="margin:16px 0 0">
    <div class="card kpi"><small>تكلفة الإنتاج الكاملة</small><b>{{ money($plan['cost']) }}</b></div>
    <div class="card kpi"><small>إيراد لو اتباعت كله</small><b>{{ money($plan['revenue']) }}</b></div>
    <div class="card kpi {{ $plan['profit'] >= 0 ? 'good' : 'badk' }}"><small>الربح المتوقع</small><b class="{{ $plan['profit'] >= 0 ? 'pos' : 'neg' }}">{{ money($plan['profit']) }}</b></div>
  </div></section>
@endif

<section class="card"><h2>ينفع أعمل كام قطعة دلوقتي؟</h2><div class="tw"><table class="t">
  <thead><tr><th>المنتج</th><th class="num">ينفع أعمل</th><th>الخامة اللي هتخلص الأول</th><th class="num">تكلفة القطعة</th><th class="num">ربح القطعة</th><th class="num">ربح لو عملت الكل</th></tr></thead>
  @forelse($withRecipe->sortByDesc(fn ($p) => $p->canMake()) as $p)
    @php($lm = $p->limitingMaterial())
    <tr><td class="nm"><a href="{{ route('admin.products.edit', $p) }}">{{ $p->name_ar }}</a></td>
      <td class="num" data-l="ينفع أعمل"><b style="font-size:1.2rem" class="{{ $p->canMake() == 0 ? 'neg' : '' }}">{{ $p->canMake() }}</b> قطعة</td>
      <td data-l="الأقل">{{ $lm?->name }} <span class="mut">({{ money($lm?->stock) }} {{ $lm?->unit }})</span></td>
      <td class="num" data-l="تكلفة القطعة">{{ money($p->unitCost()) }}</td>
      <td class="num" data-l="ربح القطعة"><b class="{{ $p->profit() >= 0 ? 'pos' : 'neg' }}">{{ money($p->profit()) }}</b> <span class="mut">({{ $p->margin() }}%)</span></td>
      <td class="num" data-l="ربح لو عملت الكل"><b class="{{ $p->profit() >= 0 ? 'pos' : 'neg' }}">{{ money($p->profit() * $p->canMake()) }}</b></td></tr>
  @empty <tr><td colspan="6" class="empty">لسه مفيش منتج عنده خامات. افتح أي منتج وضيف الخامات في «تعديل».</td></tr>@endforelse
</table></div>
@php($none = $products->filter(fn ($p) => $p->materials->isEmpty()))
@if($none->count())<p class="hint" style="margin-top:12px">من غير خامات (مش محسوبين): @foreach($none as $p)<a href="{{ route('admin.products.edit', $p) }}">{{ $p->name_ar }}</a>{{ $loop->last ? '' : '، ' }}@endforeach</p>@endif
</section>

<section class="card"><h2>آخر عمليات الإنتاج</h2><div class="tw"><table class="t"><thead><tr><th>التاريخ</th><th>العملية</th></tr></thead>
  @forelse($runs as $r)<tr><td data-l="التاريخ">{{ $r->created_at->format('m/d H:i') }}</td><td data-l="العملية">{{ $r->note }}</td></tr>@empty <tr><td colspan="2" class="empty">لسه مفيش إنتاج متسجل.</td></tr>@endforelse
</table></div></section>
@endsection
