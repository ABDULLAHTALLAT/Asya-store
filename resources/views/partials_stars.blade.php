{{-- Star rating from REAL approved reviews. Pass $p (product with reviews loaded). Grey stars = no reviews yet. --}}
@php($n = $p->ratingCount())
<span class="rating" @if($n) title="{{ $p->ratingAvg() }} / 5" @endif>
  <span class="rate" style="--p:{{ $n ? $p->ratingAvg() / 5 * 100 : 0 }}%" role="img" aria-label="{{ $n ? $p->ratingAvg().' / 5' : (app()->getLocale() === 'ar' ? 'لا توجد تقييمات بعد' : 'No reviews yet') }}">★★★★★</span>
  @if($n)<b>{{ number_format($p->ratingAvg(), 1) }}</b> <small>({{ $n }})</small>@else<small>{{ app()->getLocale() === 'ar' ? 'لا تقييمات بعد' : 'No reviews yet' }}</small>@endif
</span>
