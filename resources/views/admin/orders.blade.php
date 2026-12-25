@extends('admin.layout')
@section('title', 'الأوردرات')
@section('body')
<div class="pagehead"><div><h1>الأوردرات</h1><p class="sub">لما تأكد الأوردر، التكلفة بتتثبت والمخزون بيقل. لو لغيته بيرجع.</p></div><a class="btn line" href="{{ route('admin.export') }}">تصدير Excel</a></div>
<div class="tabs">
  <a href="{{ route('admin.orders') }}" @class(['on' => ! $status])>الكل ({{ $counts->sum() }})</a>
  @foreach(\App\Models\Order::STATUSES as $k => $label)<a href="{{ route('admin.orders', ['status' => $k]) }}" @class(['on' => $status === $k])>{{ $label }} ({{ $counts[$k] ?? 0 }})</a>@endforeach
</div>
<section class="card"><div class="tw"><table class="t">
  <thead><tr><th>#</th><th>المنتج</th><th class="num">الكمية</th><th class="num">الإجمالي</th><th class="num">التكلفة</th><th class="num">الربح</th><th>التاريخ</th><th>الحالة</th></tr></thead>
  @forelse($orders as $o)
  <tr>
    <td data-l="رقم">#{{ $o->id }}</td>
    <td class="nm">{{ $o->product_name }}</td>
    <td class="num" data-l="الكمية">{{ $o->quantity }}</td>
    <td class="num" data-l="الإجمالي">{{ money($o->price) }}</td>
    <td class="num" data-l="التكلفة">@if($o->status === 'confirmed'){{ money($o->cost) }}@else<span class="mut">-</span>@endif</td>
    <td class="num" data-l="الربح">@if($o->status === 'confirmed')<b class="{{ $o->profit() >= 0 ? 'pos' : 'neg' }}">{{ money($o->profit()) }}</b>@else<span class="mut">-</span>@endif</td>
    <td data-l="التاريخ">{{ $o->created_at->format('Y-m-d H:i') }}</td>
    <td data-l="الحالة"><form class="inline" method="POST" action="{{ route('admin.orders.update', $o) }}">@csrf @method('PATCH')
      <select name="status" aria-label="الحالة" style="min-width:110px">@foreach(\App\Models\Order::STATUSES as $key => $text)<option value="{{ $key }}" @selected($o->status === $key)>{{ $text }}</option>@endforeach</select><button class="btn sm">حفظ</button></form></td>
  </tr>
  @empty <tr><td colspan="8" class="empty">لسه مفيش أوردرات.</td></tr>@endforelse
</table></div><div class="pager">{{ $orders->links('pagination::simple-default') }}</div></section>
@endsection
