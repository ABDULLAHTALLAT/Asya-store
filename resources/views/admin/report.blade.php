@extends('admin.layout')
@section('title', 'الأرباح والخسائر')
@section('body')
@php($q = fn ($a, $b) => route('admin.report', ['from' => $a->toDateString(), 'to' => $b->toDateString()]))
<div class="pagehead"><div><h1>الأرباح والخسائر</h1><p class="sub">من {{ $from->format('Y-m-d') }} إلى {{ $to->format('Y-m-d') }}، من الأوردرات المؤكدة فقط</p></div></div>
<div class="tabs">
  <a href="{{ $q(today()->startOfMonth(), today()) }}">هذا الشهر</a>
  <a href="{{ $q(today()->subMonthNoOverflow()->startOfMonth(), today()->subMonthNoOverflow()->endOfMonth()) }}">الشهر اللي فات</a>
  <a href="{{ $q(today()->subDays(29), today()) }}">آخر 30 يوم</a>
  <a href="{{ $q(today()->startOfYear(), today()) }}">السنة دي</a>
</div>
<form class="card inline" method="GET"><label class="f" style="flex:1 1 150px">من<input type="date" name="from" value="{{ $from->toDateString() }}"></label><label class="f" style="flex:1 1 150px">إلى<input type="date" name="to" value="{{ $to->toDateString() }}"></label><button class="btn" style="align-self:end">عرض التقرير</button></form>

<div class="grid g21">
  <section class="card"><h2>قائمة الدخل</h2><div class="tw"><table class="t" style="min-width:0">
    <tr><td class="nm">إيراد المبيعات <span class="mut">({{ $s['orders'] }} أوردر، {{ $s['pieces'] }} قطعة)</span></td><td class="num" data-l="المبلغ">{{ money($s['revenue']) }}</td></tr>
    <tr><td>− تكلفة البضاعة المباعة (خامات + مصنعية)</td><td class="num neg" data-l="المبلغ">{{ money($s['cogs']) }}</td></tr>
    <tr style="background:#faf6ee"><td class="nm">= مجمل الربح <span class="mut">(هامش {{ $s['gross_margin'] ?? '-' }}%)</span></td><td class="num" data-l="المبلغ"><b class="{{ $s['gross'] >= 0 ? 'pos' : 'neg' }}">{{ money($s['gross']) }}</b></td></tr>
    @foreach($expenseRows as $c => $amt)<tr><td>− {{ \App\Models\Expense::CATEGORIES[$c] ?? $c }}</td><td class="num neg" data-l="المبلغ">{{ money($amt) }}</td></tr>@endforeach
    @if($expenseRows->isEmpty())<tr><td class="mut">− المصروفات</td><td class="num" data-l="المبلغ">0</td></tr>@endif
    <tr style="background:#faf6ee"><td class="nm" style="font-size:1.15rem">= صافي {{ $s['net'] >= 0 ? 'الربح' : 'الخسارة' }} <span class="mut">(هامش {{ $s['net_margin'] ?? '-' }}%)</span></td><td class="num" data-l="المبلغ"><b style="font-size:1.4rem" class="{{ $s['net'] >= 0 ? 'pos' : 'neg' }}">{{ money($s['net']) }} ج.م</b></td></tr>
  </table></div></section>
  <section class="card"><h2>نقطة التعادل</h2>
    @if($breakEven !== null && $s['expenses'] > 0)
      <p>متوسط ربح القطعة <b>{{ money($avgProfit) }} ج.م</b>. عشان تغطي مصروفات الفترة ({{ money($s['expenses']) }} ج.م) لازم تبيع <b style="font-size:1.4rem">{{ $breakEven }}</b> قطعة.</p>
      <p class="{{ $s['pieces'] >= $breakEven ? 'pos' : 'neg' }}">{{ $s['pieces'] >= $breakEven ? 'عديت نقطة التعادل ✔' : 'لسه ناقصك '.($breakEven - $s['pieces']).' قطعة' }}</p>
      <div class="meter {{ $s['pieces'] >= $breakEven ? 'g' : 'y' }}"><u style="width:{{ min(100, $s['pieces'] / max(1, $breakEven) * 100) }}%"></u></div>
    @else <p class="empty">سجّل مصروفات وأكد أوردرات عشان تتحسب نقطة التعادل.</p>@endif
  </section>
</div>

<section class="card"><h2>الربح لكل منتج</h2><div class="tw"><table class="t">
  <thead><tr><th>المنتج</th><th class="num">قطع</th><th class="num">إيراد</th><th class="num">تكلفة</th><th class="num">ربح</th><th class="num">هامش</th></tr></thead>
  @forelse($perProduct as $name => $r)<tr><td class="nm">{{ $name }}</td><td class="num" data-l="قطع">{{ $r['pieces'] }}</td><td class="num" data-l="إيراد">{{ money($r['revenue']) }}</td><td class="num" data-l="تكلفة">{{ money($r['cost']) }}</td>
    <td class="num" data-l="ربح"><b class="{{ $r['profit'] >= 0 ? 'pos' : 'neg' }}">{{ money($r['profit']) }}</b></td><td class="num" data-l="هامش">{{ $r['margin'] ?? '-' }}%</td></tr>
  @empty <tr><td colspan="6" class="empty">مفيش أوردرات مؤكدة في الفترة دي.</td></tr>@endforelse
</table></div></section>

<section class="card"><h2>آخر 12 شهر</h2>@include('admin._chart', ['months' => $months])
  <div class="tw" style="margin-top:14px"><table class="t"><thead><tr><th>الشهر</th><th class="num">إيراد</th><th class="num">تكلفة</th><th class="num">مصروفات</th><th class="num">صافي</th></tr></thead>
  @foreach(array_reverse($months) as $m)<tr><td class="nm">{{ $m['label'] }}</td><td class="num" data-l="إيراد">{{ money($m['revenue']) }}</td><td class="num" data-l="تكلفة">{{ money($m['cogs']) }}</td><td class="num" data-l="مصروفات">{{ money($m['expenses']) }}</td><td class="num" data-l="صافي"><b class="{{ $m['net'] >= 0 ? 'pos' : 'neg' }}">{{ money($m['net']) }}</b></td></tr>@endforeach
  </table></div></section>
@endsection
