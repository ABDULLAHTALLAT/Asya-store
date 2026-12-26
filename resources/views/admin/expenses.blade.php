@extends('admin.layout')
@section('title', 'المصروفات')
@section('body')
<div class="pagehead"><div><h1>المصروفات</h1><p class="sub">إعلانات، شحن، إيجار، مرتبات: كل اللي بتصرفه غير الخامات. بتتخصم من الأرباح في التقرير.</p></div></div>
<div class="grid g21">
  <section class="card"><h2>تسجيل مصروف</h2>
    <form class="form" method="POST" action="{{ route('admin.expenses.store') }}">@csrf
      <label class="f full">البيان<input name="title" required placeholder="مثال: إعلان فيسبوك أسبوع 3"></label>
      <label class="f">النوع<select name="category">@foreach(\App\Models\Expense::CATEGORIES as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></label>
      <label class="f">المبلغ (ج.م)<input name="amount" type="number" step="0.01" min="0.01" required></label>
      <label class="f">التاريخ<input name="spent_on" type="date" value="{{ today()->toDateString() }}" required></label>
      <div class="full"><button class="btn">حفظ المصروف</button></div>
    </form></section>
  <section class="card kpi wine"><small>إجمالي المصروفات في الفترة</small><b>{{ money($total) }} <span style="font-size:1rem">ج.م</span></b>
    @foreach($byCategory as $c => $amt)<div class="bars"><div class="row"><span>{{ \App\Models\Expense::CATEGORIES[$c] ?? $c }}</span><span class="meter y"><u style="width:{{ $amt / max(1, $byCategory->max()) * 100 }}%"></u></span><b>{{ money($amt) }}</b></div></div>@endforeach</section>
</div>
<section class="card"><form class="inline" method="GET" style="margin-bottom:14px"><label class="f" style="flex:1 1 150px">من<input type="date" name="from" value="{{ $from->toDateString() }}"></label><label class="f" style="flex:1 1 150px">إلى<input type="date" name="to" value="{{ $to->toDateString() }}"></label><button class="btn line" style="align-self:end">عرض</button></form>
<div class="tw"><table class="t"><thead><tr><th>التاريخ</th><th>البيان</th><th>النوع</th><th class="num">المبلغ</th><th></th></tr></thead>
  @forelse($rows as $e)<tr><td data-l="التاريخ">{{ $e->spent_on->format('Y-m-d') }}</td><td class="nm">{{ $e->title }}</td><td data-l="النوع"><span class="pill">{{ $e->categoryLabel() }}</span></td><td class="num" data-l="المبلغ">{{ money($e->amount) }}</td>
    <td><form method="POST" action="{{ route('admin.expenses.destroy', $e) }}" data-confirm="حذف المصروف؟">@csrf @method('DELETE')<button class="btn sm red">حذف</button></form></td></tr>
  @empty <tr><td colspan="5" class="empty">مفيش مصروفات في الفترة دي.</td></tr>@endforelse
  @if($rows->count())<tfoot><tr><td colspan="3">الإجمالي</td><td class="num">{{ money($total) }}</td><td></td></tr></tfoot>@endif
</table></div></section>
@endsection
