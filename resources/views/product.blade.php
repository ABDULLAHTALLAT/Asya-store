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
<section class="block pad-top product">
  <h1 class="ptitle">{{ $product->title() }}</h1>
  <div class="shots">
    @if($product->imageUrl())<img src="{{ $product->imageUrl() }}" alt="{{ $product->title() }}" fetchpriority="high">@endif
    @foreach($product->images as $image)<img src="{{ asset('storage/'.$image->path) }}" alt="{{ $product->title() }}" loading="lazy">@endforeach
  </div>
  <p class="price big-price">{{ number_format($product->price) }} {{ __('currency') }}
    @if($product->old_price > $product->price)<del>{{ number_format($product->old_price) }} {{ __('currency') }}</del>@endif</p>
  <div class="actions">
    <a class="btn" href="{{ l('/order/'.$product->id) }}" rel="nofollow noopener" target="_blank">{{ __('order') }}</a>
    <a class="btn ghost" href="{{ l('/shop') }}">{{ __('back') }}</a>
  </div>
</section>
@include('partials_details')

{{-- Related products --}}
@if($related->count())
<section class="block">
  <h2>{{ __('shop') }}</h2>
  <div class="grid">@foreach($related as $p) @include('partials_card') @endforeach</div>
</section>
@endif
@endsection
