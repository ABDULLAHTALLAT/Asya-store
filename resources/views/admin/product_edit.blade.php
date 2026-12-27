@extends('admin.layout')
@section('title', $p->exists ? 'تعديل '.$p->name_ar : 'إضافة منتج')
@section('body')
@php($isNew = ! $p->exists)
<div class="pagehead"><div><h1>{{ $isNew ? 'إضافة منتج جديد' : 'تعديل: '.$p->name_ar }}</h1>
  <p class="sub">@unless($isNew)لو خلّصت الخامات، <a href="{{ route('admin.production') }}">اعمل إنتاج</a> من صفحة الإنتاج.@else املا البيانات وضيف الخامات عشان تعرف الربح قبل ما تنشر.@endunless</p></div>
  <div class="inline">@unless($isNew)<a class="btn line" href="{{ url('/ar/product/'.$p->id) }}" target="_blank" rel="noopener">عرض في الموقع</a>@endunless<a class="btn line" href="{{ route('admin.products') }}">رجوع للمنتجات</a></div></div>

<form id="pf" method="POST" action="{{ $isNew ? route('admin.store') : route('admin.update', $p) }}" enctype="multipart/form-data">
  @csrf @unless($isNew) @method('PUT') @endunless
  <input type="hidden" name="recipe_present" value="1">
  <div class="cols">
    <div>
      <section class="card"><h2>بيانات المنتج</h2>
        <div class="form">
          <label class="f">الاسم بالعربي<input name="name_ar" value="{{ old('name_ar', $p->name_ar) }}" required></label>
          <label class="f">الاسم بالإنجليزي<input name="name_en" value="{{ old('name_en', $p->name_en) }}"></label>
          <label class="f">الخامة (للعرض في الموقع)<input name="fabric" value="{{ old('fabric', $p->fabric) }}" placeholder="كريب، فسكوز..."></label>
          <label class="f">المقاسات<input name="sizes" value="{{ old('sizes', $p->sizes) }}" placeholder="مقاس واحد، S, M, L"></label>
          <label class="f">الألوان<input name="colors" value="{{ old('colors', $p->colors) }}"></label>
          <label class="f">الكمية الجاهزة للبيع (المخزون)<input name="stock" type="number" min="0" value="{{ old('stock', $p->stock) }}"><span class="hint">سيبها فاضية لو مش بتتابع المخزون.</span></label>
          <label class="f full">الوصف بالعربي<textarea name="description_ar">{{ old('description_ar', $p->description_ar) }}</textarea></label>
          <label class="f full">الوصف بالإنجليزي<textarea name="description_en">{{ old('description_en', $p->description_en) }}</textarea></label>
        </div></section>

      <section class="card"><h2>الأسعار</h2>
        <div class="form">
          <label class="f">سعر البيع (ج.م)<input name="price" type="number" step="0.01" min="0" value="{{ old('price', $p->price) }}" required></label>
          <label class="f">السعر قبل الخصم<input name="old_price" type="number" step="0.01" min="0" value="{{ old('old_price', $p->old_price) }}"></label>
          <label class="f">مصنعية القطعة (خياطة وتشغيل)<input name="labor_cost" type="number" step="0.01" min="0" value="{{ old('labor_cost', $p->labor_cost) }}"></label>
          <label class="chk"><input type="checkbox" name="is_best_seller" value="1" @checked(old('is_best_seller', $p->is_best_seller))> يظهر في «الأكثر مبيعا»</label>
        </div></section>

      <section class="card"><div class="ch"><h2>الخامات والإكسسوارات في القطعة الواحدة</h2><button type="button" class="btn sm line" id="add-row">+ ضيف خامة</button></div>
        <p class="hint" style="margin-bottom:10px">مثال: قماش كريب 3.5 متر، سوستة 1 قطعة، دانتيل 0.5 متر. التكلفة بتتحسب لوحدها من أسعار الخامات.</p>
        @if($materials->isEmpty())<p class="note bad">لسه مفيش خامات. <a href="{{ route('admin.materials') }}">ضيف الخامات الأول</a> وارجع هنا.</p>@endif
        <div class="recipe" id="recipe">
          @foreach($p->materials as $m)
            <div class="rrow"><select aria-label="الخامة">@foreach($materials as $opt)<option value="{{ $opt->id }}" data-cost="{{ $opt->cost }}" data-unit="{{ $opt->unit }}" @selected($opt->id === $m->id)>{{ $opt->name }} ({{ money($opt->cost) }} ج.م/{{ $opt->unit }})</option>@endforeach</select>
              <input type="number" step="0.001" min="0" value="{{ $m->pivot->qty + 0 }}" aria-label="الكمية"><span class="unit mut"></span><span class="cost"></span><button type="button" class="btn sm red del" aria-label="حذف">×</button></div>
          @endforeach
        </div>
        <template id="rrow-tpl"><div class="rrow"><select aria-label="الخامة"><option value="">اختار خامة...</option>@foreach($materials as $opt)<option value="{{ $opt->id }}" data-cost="{{ $opt->cost }}" data-unit="{{ $opt->unit }}">{{ $opt->name }} ({{ money($opt->cost) }} ج.م/{{ $opt->unit }})</option>@endforeach</select>
          <input type="number" step="0.001" min="0" placeholder="الكمية" aria-label="الكمية"><span class="unit mut"></span><span class="cost"></span><button type="button" class="btn sm red del" aria-label="حذف">×</button></div></template>
      </section>

      <section class="card"><h2>صور المنتج</h2>
        <div class="inline" style="align-items:flex-start;gap:16px">
          @if($p->imageUrl())<figure style="margin:0;text-align:center"><img id="main-preview" src="{{ $p->imageUrl() }}" alt="" style="width:130px;height:165px;object-fit:cover;border-radius:10px;display:block"><figcaption class="hint" id="main-cap">الصورة الرئيسية الحالية</figcaption></figure>
          @else<figure style="margin:0;text-align:center"><img id="main-preview" alt="" style="width:130px;height:165px;object-fit:cover;border-radius:10px;display:none;background:#eee"><figcaption class="hint" id="main-cap"></figcaption></figure>@endif
          <label class="f" style="flex:1 1 240px">{{ $p->imageUrl() ? 'غيّر الصورة الرئيسية' : 'الصورة الرئيسية' }}<input type="file" name="main_image" id="main-input" accept="image/*"><span class="hint">بتظهر قدامك فورًا، وبتتحفظ لما تدوس «حفظ» (لحد 4 ميجا).</span></label>
        </div>
        <label class="f" style="margin-top:14px">ضيف صور إضافية (لحد 6)<input type="file" name="images[]" id="extra-input" accept="image/*" multiple></label>
        <div class="gal" id="extra-preview" style="margin-top:10px"></div></section>
    </div>

    <aside style="position:sticky;top:64px">
      <section class="card preview"><h2>الربح والخسارة للقطعة</h2>
        <div class="ln"><span>تكلفة الخامات</span><b id="pv-mats">0</b></div>
        <div class="ln"><span>المصنعية</span><b id="pv-labor">0</b></div>
        <div class="ln"><span>إجمالي التكلفة</span><b id="pv-cost">0</b></div>
        <div class="ln"><span>سعر البيع</span><b id="pv-price">0</b></div>
        <div class="ln big"><span>الربح</span><b id="pv-profit">0</b></div>
        <div class="ln"><span>هامش الربح (من السعر)</span><b id="pv-margin">-</b></div>
        <div class="ln"><span>نسبة الربح على التكلفة</span><b id="pv-markup">-</b></div>
        @unless($isNew)
          @if(($cm = $p->canMake()) !== null)<div class="ln"><span>ينفع أعمل من المخزون</span><b>{{ $cm }} قطعة</b></div>
            @if($p->limitingMaterial())<p class="hint">الأقل: {{ $p->limitingMaterial()->name }} ({{ money($p->limitingMaterial()->stock) }} {{ $p->limitingMaterial()->unit }} متاح)</p>@endif @endif
        @endunless
        <button class="btn" style="width:100%;margin-top:12px">{{ $isNew ? 'نشر المنتج' : 'حفظ التعديلات' }}</button>
      </section>
    </aside>
  </div>
</form>

@unless($isNew)
  @if($p->images->count())
  <section class="card"><h2>صور إضافية</h2><div class="gal">
    @foreach($p->images as $image)<figure><img src="{{ $image->url() }}" alt="" loading="lazy">
      <form method="POST" action="{{ route('admin.images.main', $image) }}" style="margin-top:6px">@csrf<button class="btn sm line">رئيسية</button></form>
      <form method="POST" action="{{ route('admin.images.destroy', $image) }}" data-confirm="حذف الصورة؟">@csrf @method('DELETE')<button class="btn sm red" style="margin-top:4px">حذف</button></form></figure>@endforeach
  </div></section>@endif
  @if($p->reviews->count())
  <section class="card"><h2>التقييمات</h2>
    @foreach($p->reviews as $r)<div class="inline" style="justify-content:space-between;padding:8px 0;border-bottom:1px solid #f0e8db"><span><b>{{ $r->name }}</b> <span style="color:#c9a96e">{{ str_repeat('★', $r->stars) }}</span> {{ $r->comment }} @unless($r->approved)<span class="pill warn">مستني</span>@endunless</span>
      <span class="inline">@unless($r->approved)<form method="POST" action="{{ route('admin.reviews.approve', $r) }}">@csrf @method('PATCH')<button class="btn sm">نشر</button></form>@endunless
      <form method="POST" action="{{ route('admin.reviews.destroy', $r) }}" data-confirm="حذف التقييم؟">@csrf @method('DELETE')<button class="btn sm red">حذف</button></form></span></div>@endforeach</section>@endif
  <form method="POST" action="{{ route('admin.destroy', $p) }}" data-confirm="حذف المنتج نهائيا؟ ده مش بيتراجع عنه.">@csrf @method('DELETE')<button class="btn red">حذف المنتج</button></form>
@endunless
@endsection
