@extends('admin.layout')
@section('title', 'الخامات والإكسسوارات')
@section('body')
<div class="pagehead"><div><h1>الخامات والإكسسوارات</h1><p class="sub">قماش، دانتيل، سوست، تغليف: الكمية المتاحة وسعر الوحدة. سجّل كل شراء وتكلفتك بتتحدث لوحدها.</p></div></div>
<div class="grid g3">
  <div class="card kpi"><small>قيمة المخزون</small><b>{{ money($allValue) }} <span style="font-size:1rem">ج.م</span></b><i>{{ $materials->count() }} صنف</i></div>
  <div class="card kpi {{ $materials->filter->isLow()->count() ? 'badk' : 'good' }}"><small>أصناف قربت تخلص</small><b>{{ $materials->filter->isLow()->count() }}</b><i>الكمية أقل من أو تساوي حد التنبيه</i></div>
  <div class="card kpi wine"><small>أصناف القماش</small><b>{{ $materials->where('type', 'fabric')->count() }}</b><i>الإكسسوارات: {{ $materials->where('type', 'accessory')->count() }}</i></div>
</div>

<details class="card" @if($errors->any() || $materials->isEmpty()) open @endif><summary style="cursor:pointer;font-weight:700;font-size:1.1rem;min-height:40px;display:flex;align-items:center">+ إضافة خامة جديدة</summary>
  <form class="form" method="POST" action="{{ route('admin.materials.store') }}" style="margin-top:14px">@csrf
    <label class="f">الاسم<input name="name" required placeholder="مثال: كريب سعودي بيج"></label>
    <label class="f">النوع<select name="type">@foreach(\App\Models\Material::TYPES as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></label>
    <label class="f">الوحدة<select name="unit">@foreach(\App\Models\Material::UNITS as $u)<option>{{ $u }}</option>@endforeach</select></label>
    <label class="f">الكمية الحالية<input name="stock" type="number" step="0.01" min="0" value="0"></label>
    <label class="f">سعر الوحدة (ج.م)<input name="cost" type="number" step="0.01" min="0" required></label>
    <label class="f">نبّهني لما تقل عن<input name="min_stock" type="number" step="0.01" min="0" value="0"></label>
    <label class="f">المورد<input name="supplier"></label>
    <label class="f full">ملاحظات<input name="notes"></label>
    <div class="full"><button class="btn">حفظ الخامة</button></div>
  </form></details>

<div class="tabs"><a href="{{ route('admin.materials') }}" @class(['on' => ! $type])>الكل</a>@foreach(\App\Models\Material::TYPES as $k => $l)<a href="{{ route('admin.materials', ['type' => $k]) }}" @class(['on' => $type === $k])>{{ $l }}</a>@endforeach</div>

<div class="grid g3">
@forelse($materials as $m)
  <section class="card" style="margin:0">
    <div class="ch"><h2 style="font-size:1.1rem">{{ $m->name }}</h2><span class="pill {{ $m->isLow() ? 'bad' : '' }}">{{ $m->isLow() ? 'قربت تخلص' : $m->typeLabel() }}</span></div>
    <div style="font-size:1.9rem;font-weight:700;line-height:1.2" class="{{ $m->isLow() ? 'neg' : '' }}">{{ money($m->stock) }} <span style="font-size:1rem;font-weight:400" class="mut">{{ $m->unit }}</span></div>
    <div class="meter {{ $m->isLow() ? 'r' : 'g' }}" style="margin:8px 0"><u style="width:{{ $m->min_stock > 0 ? min(100, $m->stock / ($m->min_stock * 3) * 100) : ($m->stock > 0 ? 100 : 0) }}%"></u></div>
    <div class="inline" style="justify-content:space-between"><span class="mut">سعر الوحدة</span><b>{{ money($m->cost) }} ج.م</b></div>
    <div class="inline" style="justify-content:space-between"><span class="mut">قيمة الموجود</span><b>{{ money($m->value()) }} ج.م</b></div>
    <div class="inline" style="justify-content:space-between"><span class="mut">داخلة في</span><b>{{ $m->products_count }} منتج</b></div>
    @if($m->supplier)<div class="inline" style="justify-content:space-between"><span class="mut">المورد</span><span>{{ $m->supplier }}</span></div>@endif

    <details class="edit"><summary>+ تسجيل شراء كمية</summary>
      <form class="form" method="POST" action="{{ route('admin.materials.purchase', $m) }}" style="margin-top:8px">@csrf
        <label class="f">الكمية المشتراة ({{ $m->unit }})<input name="qty" type="number" step="0.01" min="0.01" required></label>
        <label class="f">إجمالي السعر المدفوع (ج.م)<input name="total" type="number" step="0.01" min="0" required></label>
        <label class="f full">ملاحظة<input name="note" placeholder="رقم الفاتورة أو المورد"></label>
        <div class="full"><button class="btn sm">تسجيل الشراء</button><p class="hint">سعر الوحدة بيتحسب بمتوسط السعر القديم والجديد.</p></div>
      </form></details>
    <details class="edit"><summary>تعديل البيانات</summary>
      <form class="form" method="POST" action="{{ route('admin.materials.update', $m) }}" style="margin-top:8px">@csrf @method('PUT')
        <label class="f full">الاسم<input name="name" value="{{ $m->name }}" required></label>
        <label class="f">النوع<select name="type">@foreach(\App\Models\Material::TYPES as $k => $l)<option value="{{ $k }}" @selected($m->type === $k)>{{ $l }}</option>@endforeach</select></label>
        <label class="f">الوحدة<select name="unit">@foreach(array_unique(array_merge(\App\Models\Material::UNITS, [$m->unit])) as $u)<option @selected($m->unit === $u)>{{ $u }}</option>@endforeach</select></label>
        <label class="f">الكمية<input name="stock" type="number" step="0.01" min="0" value="{{ $m->stock + 0 }}"></label>
        <label class="f">سعر الوحدة<input name="cost" type="number" step="0.01" min="0" value="{{ $m->cost + 0 }}" required></label>
        <label class="f">حد التنبيه<input name="min_stock" type="number" step="0.01" min="0" value="{{ $m->min_stock + 0 }}"></label>
        <label class="f">المورد<input name="supplier" value="{{ $m->supplier }}"></label>
        <label class="f full">ملاحظات<input name="notes" value="{{ $m->notes }}"></label>
        <div class="full inline"><button class="btn sm">حفظ</button></div>
      </form>
      <form method="POST" action="{{ route('admin.materials.destroy', $m) }}" data-confirm="حذف الخامة؟ هتتشال من وصفة المنتجات كمان." style="margin-top:8px">@csrf @method('DELETE')<button class="btn sm red">حذف الخامة</button></form>
    </details>
  </section>
@empty <section class="card"><p class="empty">لسه مفيش خامات. ضيف أول خامة من فوق.</p></section>@endforelse
</div>

<section class="card" style="margin-top:18px"><h2>آخر حركات المخزون</h2><div class="tw"><table class="t">
  <thead><tr><th>التاريخ</th><th>الخامة</th><th>النوع</th><th class="num">الكمية</th><th class="num">المبلغ</th><th>ملاحظة</th></tr></thead>
  @forelse($movements as $mv)<tr><td data-l="التاريخ">{{ $mv->created_at->format('m/d H:i') }}</td><td class="nm">{{ $mv->material?->name ?? '-' }}</td><td data-l="النوع"><span class="pill">{{ \App\Models\StockMovement::KINDS[$mv->kind] ?? $mv->kind }}</span></td>
    <td class="num {{ $mv->qty < 0 ? 'neg' : 'pos' }}" data-l="الكمية">{{ $mv->qty > 0 ? '+' : '' }}{{ money($mv->qty) }}</td><td class="num" data-l="المبلغ">{{ $mv->amount ? money($mv->amount) : '-' }}</td><td data-l="ملاحظة">{{ $mv->note }}</td></tr>
  @empty <tr><td colspan="6" class="empty">لسه مفيش حركات.</td></tr>@endforelse
</table></div></section>
@endsection
