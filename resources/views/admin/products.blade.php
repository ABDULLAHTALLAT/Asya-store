@extends('admin.layout')
@section('title', 'المنتجات')
@section('body')
<div class="pagehead"><div><h1>المنتجات</h1><p class="sub">السعر والتكلفة والربح والمخزون لكل إسدال</p></div>
  <a class="btn" href="{{ route('admin.products.create') }}">+ إضافة منتج</a></div>
<section class="card">
  <form class="inline" method="GET" style="margin-bottom:14px"><input type="search" name="q" value="{{ $q }}" placeholder="ابحث باسم المنتج..." aria-label="بحث"><button class="btn line">بحث</button>@if($q)<a class="btn sm line" href="{{ route('admin.products') }}">مسح</a>@endif</form>
  <div class="tw"><table class="t">
    <thead><tr><th></th><th>المنتج</th><th class="num">السعر</th><th class="num">التكلفة</th><th class="num">الربح / قطعة</th><th class="num">المخزون</th><th class="num">ينفع أعمل</th><th></th></tr></thead>
    @forelse($products as $p)
      @php($cost = $p->unitCost())
      <tr>
        <td class="pic">@if($p->imageUrl())<img class="th" src="{{ $p->imageUrl() }}" alt="" loading="lazy">@endif</td>
        <td class="nm"><a href="{{ route('admin.products.edit', $p) }}">{{ $p->name_ar }}</a>@if($p->is_best_seller) <span class="pill">الأكثر مبيعا</span>@endif<br><span class="mut" style="font-weight:400;font-size:.88rem">{{ $p->fabric }}</span></td>
        <td class="num" data-l="السعر">{{ money($p->price) }}@if($p->old_price) <s class="mut">{{ money($p->old_price) }}</s>@endif</td>
        <td class="num" data-l="التكلفة">@if($cost > 0){{ money($cost) }}@else<span class="mut">غير محسوبة</span>@endif</td>
        <td class="num" data-l="الربح / قطعة">@if($cost > 0)<b class="{{ $p->profit() >= 0 ? 'pos' : 'neg' }}">{{ money($p->profit()) }}</b> <span class="mut">({{ $p->margin() }}%)</span>@else<span class="mut">-</span>@endif</td>
        <td class="num" data-l="المخزون">@if($p->stock === null)<span class="mut">-</span>@else<span class="pill {{ $p->stock <= 0 ? 'bad' : ($p->stock <= 3 ? 'warn' : 'ok') }}">{{ $p->stock }}</span>@endif</td>
        <td class="num" data-l="ينفع أعمل">@if(($cm = $p->canMake()) === null)<span class="mut">ضيف الخامات</span>@else<b>{{ $cm }}</b> <span class="mut">قطعة</span>@endif</td>
        <td data-l=""><div class="acts"><a class="btn sm line" href="{{ route('admin.products.edit', $p) }}">تعديل</a><a class="btn sm line" href="{{ url('/ar/product/'.$p->id) }}" target="_blank" rel="noopener">عرض</a></div></td>
      </tr>
    @empty <tr><td colspan="8" class="empty">مفيش منتجات.</td></tr>@endforelse
  </table></div>
  <div class="pager">{{ $products->links('pagination::simple-default') }}</div>
</section>
@endsection
