@extends('layouts.app')
@section('title', 'Dashboard | Asya')
@section('robots', 'noindex,nofollow')
@section('content')
<section class="block pad-top">
  <header class="dash-head"><h2>لوحة تحكم آسية</h2><a class="btn" href="/ar/shop" target="_blank">عرض المتجر</a></header>
  @if(session('ok'))<p class="ok">{{ session('ok') }}</p>@endif

  {{-- Quick stats --}}
  <div class="stats"><div><b>{{ $total }}</b> منتج</div><div><b>{{ $best }}</b> الأكثر مبيعاً</div></div>

  {{-- Add product form --}}
  <form method="POST" action="{{ route('admin.store') }}" enctype="multipart/form-data" class="form">
    @csrf
    <input name="name_ar" placeholder="اسم المنتج بالعربي" required>
    <input name="name_en" placeholder="Product name (English)">
    <input name="price" type="number" step="0.01" placeholder="السعر" required>
    <textarea name="description_ar" placeholder="الوصف بالعربي"></textarea>
    <textarea name="description_en" placeholder="Description (English)"></textarea>
    <input type="file" name="image" accept="image/*">
    <label><input type="checkbox" name="is_best_seller" value="1"> الأكثر مبيعاً</label>
    @if($errors->any())<p class="err">{{ $errors->first() }}</p>@endif
    <button class="btn">إضافة</button>
  </form>

  <form class="form dash-search"><input name="q" value="{{ request('q') }}" placeholder="ابحثي باسم المنتج"><button class="btn">بحث</button></form>
  <div class="dash-grid">
    @forelse($products as $p)
      <article class="dash-card">
        @if($p->imageUrl())<img src="{{ $p->imageUrl() }}" alt="{{ $p->name_ar }}" loading="lazy">@endif
        <form method="POST" action="{{ route('admin.update', $p) }}" enctype="multipart/form-data">
          @csrf @method('PUT')
          <input name="name_ar" value="{{ $p->name_ar }}" required>
          <input name="price" type="number" step="0.01" value="{{ $p->price }}" required>
          <input type="file" name="image" accept="image/*">
          <label><input type="checkbox" name="is_best_seller" value="1" @checked($p->is_best_seller)> الأكثر مبيعاً</label>
          <button class="btn">حفظ</button>
        </form>
        <form method="POST" action="{{ route('admin.destroy', $p) }}">@csrf @method('DELETE')<button class="link">حذف</button></form>
      </article>
    @empty
      <p>لا توجد منتجات. أضيفي أول منتج من النموذج بالأعلى.</p>
    @endforelse
  </div>

  <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="link">تسجيل الخروج</button></form>
</section>
@endsection
