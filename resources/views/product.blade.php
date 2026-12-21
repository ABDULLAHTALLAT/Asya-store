@extends('layouts.app')
@section('title', $product->title().' | Asya')
@section('desc', \Illuminate\Support\Str::limit($product->about() ?: $product->title(), 155))
@section('og_type', 'product')
@if($product->imageUrl())@section('og_image', $product->imageUrl())@endif
{{-- Structured data so Google can show price and image --}}
@push('head')
<script type="application/ld+json">{!! json_encode([
  '@context' => 'https://schema.org', '@type' => 'Product', 'name' => $product->title(),
  'description' => $product->about(), 'image' => $product->imageUrl(), 'brand' => ['@type' => 'Brand', 'name' => 'Asya'],
  'offers' => ['@type' => 'Offer', 'priceCurrency' => 'EGP', 'price' => (string) $product->price, 'availability' => 'https://schema.org/InStock', 'url' => url()->current()],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
@section('content')
@php($ar = app()->getLocale() === 'ar')
@php($reviews = $product->reviews->where('approved', true))
@php($photos = collect([$product->imageUrl()])->merge($product->images->map->url())->filter()->values())
<div class="p-banner"><h1>{{ $product->title() }}</h1><p><a href="{{ l() }}">{{ __('home') }}</a> / <a href="{{ l('/shop') }}">{{ __('shop') }}</a> / {{ $product->title() }}</p></div>
<section class="block p-top">
  <div class="p-gallery">
    <div class="p-thumbs">@foreach($photos as $url)<button type="button" data-i="{{ $loop->index }}"><img src="{{ $url }}" alt=""></button>@endforeach</div>
    <button type="button" class="p-main" data-i="0">
      @if($product->old_price > $product->price)<span class="sale">-{{ round(100 - $product->price / $product->old_price * 100) }}%</span>@endif
      <img src="{{ $photos->first() }}" alt="{{ $product->title() }}" fetchpriority="high">
    </button>
  </div>
  <div>
    <h2 class="p-name">{{ $product->title() }}</h2>
    <p class="p-price">@if($product->old_price > $product->price)<del>{{ number_format($product->old_price) }} {{ __('currency') }}</del>@endif <b>{{ number_format($product->price) }} {{ __('currency') }}</b></p>
    <form class="p-buy" action="{{ l('/order/'.$product->id) }}" target="_blank"><input type="number" name="qty" value="1" min="1" max="10" aria-label="qty"><button class="btn">{{ __('order') }}</button></form>
    <p class="p-share">{{ $ar ? 'شاركي:' : 'Share:' }} <a href="https://wa.me/?text={{ urlencode(url()->current()) }}" target="_blank" rel="noopener">WhatsApp</a> <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener">Facebook</a></p>
  </div>
</section>
<section class="p-tabs">
  <input type="radio" name="tab" id="t1" checked><label for="t1">{{ $ar ? 'الوصف' : 'Description' }}</label>
  <input type="radio" name="tab" id="t2"><label for="t2">{{ $ar ? 'معلومات إضافية' : 'Additional information' }}</label>
  <input type="radio" name="tab" id="t3" @checked(session('ok') || $errors->any())><label for="t3">{{ $ar ? 'التقييمات' : 'Reviews' }} ({{ $reviews->count() }})</label>
  <div class="pane">{{ $product->about() }}</div>
  <div class="pane"><table class="specs-table">@foreach([($ar ? 'الخامة' : 'Fabric') => $product->fabric, ($ar ? 'المقاسات' : 'Sizes') => $product->sizes, ($ar ? 'الألوان' : 'Colors') => $product->colors] as $label => $value)@if($value)<tr><th>{{ $label }}</th><td>{{ $value }}</td></tr>@endif @endforeach</table></div>
  <div class="pane">@include('partials_details')</div>
</section>
@if($related->count())<section class="block"><h2>{{ $ar ? 'منتجات مشابهة' : 'Related products' }}</h2><div class="grid">@foreach($related as $p) @include('partials_card') @endforeach</div></section>@endif
<dialog id="box"><button type="button" data-go="close">✕</button><img alt=""><button type="button" data-go="-1">‹</button><button type="button" data-go="1">›</button></dialog>
<script src="{{ asset('js/product.js') }}" defer></script>
@endsection
