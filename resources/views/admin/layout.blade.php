<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow"><title>لوحة تحكم آسية</title>
  <link rel="stylesheet" href="/css/admin.css?v=3">
</head>
<body>
  <nav>
    <img src="/images/logo-beige.png" alt="آسية">
    <a href="{{ route('admin.dashboard') }}" @class(['on' => request()->routeIs('admin.dashboard')])>التحليلات</a>
    <a href="{{ route('admin.products') }}" @class(['on' => request()->routeIs('admin.products')])>المنتجات</a>
    <a href="{{ route('admin.orders') }}" @class(['on' => request()->routeIs('admin.orders')])>الأوردرات</a>
    <a href="https://wa.me/{{ config('asya.whatsapp') }}" target="_blank" rel="noopener">واتساب</a>
    <form method="POST" action="{{ route('admin.logout') }}">@csrf<button>خروج</button></form>
  </nav>
  <main>
    @if(session('ok'))<p class="note">{{ session('ok') }}</p>@endif
    @if($errors->any())<p class="note">{{ $errors->first() }}</p>@endif
    @yield('body')
  </main>
</body>
</html>
