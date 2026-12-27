@php
  $badge = [
    'orders' => \App\Models\Order::where('status', 'new')->count(),
    'reviews' => \App\Models\Review::where('approved', false)->count(),
    'stock' => \App\Models\Material::whereColumn('stock', '<=', 'min_stock')->count(),
  ];
  $menu = [
    ['group' => null, 'items' => [['admin.dashboard', 'لوحة التحكم', 'home', 'admin.dashboard']]],
    ['group' => 'المتجر', 'items' => [
      ['admin.products', 'المنتجات', 'box', 'admin.products*'],
      ['admin.products.create', 'إضافة منتج', 'plus', 'admin.products.create'],
      ['admin.orders', 'الأوردرات', 'cart', 'admin.orders*', $badge['orders']],
      ['admin.reviews', 'التقييمات', 'star', 'admin.reviews*', $badge['reviews']],
    ]],
    ['group' => 'المخزون والإنتاج', 'items' => [
      ['admin.materials', 'الخامات والإكسسوارات', 'layers', 'admin.materials*', $badge['stock']],
      ['admin.production', 'الإنتاج والتخطيط', 'factory', 'admin.production*'],
    ]],
    ['group' => 'الحسابات', 'items' => [
      ['admin.report', 'الأرباح والخسائر', 'chart', 'admin.report'],
      ['admin.expenses', 'المصروفات', 'wallet', 'admin.expenses*'],
      ['admin.calculator', 'حاسبة التسعير', 'calc', 'admin.calculator'],
    ]],
  ];
@endphp
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow"><title>@yield('title', 'لوحة التحكم') ‹ آسية</title>
  <link rel="icon" href="/favicon.ico">
  <link rel="stylesheet" href="/css/admin.css?v=7">
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="a-home" viewBox="0 0 24 24"><path d="M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10"/></symbol>
  <symbol id="a-box" viewBox="0 0 24 24"><path d="M3 7l9-4 9 4-9 4-9-4zM3 7v10l9 4 9-4V7M12 11v10"/></symbol>
  <symbol id="a-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
  <symbol id="a-cart" viewBox="0 0 24 24"><path d="M3 4h2l2.4 11h10.2L20 7H6M9 20h.01M17 20h.01"/></symbol>
  <symbol id="a-star" viewBox="0 0 24 24"><path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"/></symbol>
  <symbol id="a-layers" viewBox="0 0 24 24"><path d="M12 3l9 5-9 5-9-5 9-5zM3 13l9 5 9-5M3 17.5l9 5 9-5"/></symbol>
  <symbol id="a-factory" viewBox="0 0 24 24"><path d="M3 21V10l6 4V10l6 4V6h3l3 1v14H3zM8 17h2M13 17h2M18 17h1"/></symbol>
  <symbol id="a-chart" viewBox="0 0 24 24"><path d="M4 20V4M4 20h16M8 16v-4M12 16V8M16 16v-6M20 16v-9"/></symbol>
  <symbol id="a-wallet" viewBox="0 0 24 24"><path d="M3 7h16a2 2 0 0 1 2 2v10H5a2 2 0 0 1-2-2V7zm0 0l2-3h12M16 14h2"/></symbol>
  <symbol id="a-calc" viewBox="0 0 24 24"><path d="M6 3h12v18H6zM9 7h6M9 12h.01M12 12h.01M15 12h.01M9 16h.01M12 16h.01M15 16h.01"/></symbol>
  <symbol id="a-out" viewBox="0 0 24 24"><path d="M14 4h6v6M20 4l-9 9M18 14v6H4V6h6"/></symbol>
  <symbol id="a-menu" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></symbol>
  <symbol id="a-wa" viewBox="0 0 24 24"><path d="M3 21l1.6-4.8A8.5 8.5 0 1 1 8 19.5L3 21zM9 9c0 3 3 6 6 6l1-2-2-1-1 .7c-.8-.4-1.600-1.200-2-2l.7-1-1-2-1.700.3z"/></symbol>
</svg>

<header class="bar">
  <button class="burger" id="burger" aria-label="القائمة" aria-expanded="false"><svg class="i"><use href="#a-menu"/></svg></button>
  <a class="bar-site" href="{{ url('/ar') }}" target="_blank" rel="noopener"><svg class="i"><use href="#a-out"/></svg> عرض الموقع</a>
  <a class="bar-new" href="{{ route('admin.products.create') }}"><svg class="i"><use href="#a-plus"/></svg> منتج جديد</a>
  <span class="grow"></span>
  <a class="bar-link" href="https://wa.me/{{ config('asya.whatsapp') }}" target="_blank" rel="noopener"><svg class="i"><use href="#a-wa"/></svg><span>واتساب</span></a>
  <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="bar-link">خروج</button></form>
</header>

<div class="shell">
  <aside class="side" id="side">
    <a class="logo" href="{{ route('admin.dashboard') }}"><img src="/images/logo-beige.png" alt="آسية" width="110" height="74"></a>
    @foreach($menu as $block)
      @if($block['group'])<p class="grp">{{ $block['group'] }}</p>@endif
      @foreach($block['items'] as $it)
        <a href="{{ route($it[0]) }}" @class(['on' => request()->routeIs($it[3])])>
          <svg class="i"><use href="#a-{{ $it[2] }}"/></svg><span>{{ $it[1] }}</span>
          @if(!empty($it[4]))<em>{{ $it[4] }}</em>@endif
        </a>
      @endforeach
    @endforeach
    <button type="button" class="fold" id="fold" aria-label="تصغير القائمة">« تصغير القائمة</button>
  </aside>
  <div class="veil" id="veil"></div>

  <main class="main">
    @if(session('ok'))<div class="note ok" role="status">{{ session('ok') }}</div>@endif
    @if($errors->any())<div class="note bad" role="alert">{{ $errors->first() }}</div>@endif
    @yield('body')
  </main>
</div>
<script src="/js/admin.js?v=8" defer></script>
@stack('scripts')
</body>
</html>
