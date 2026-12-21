@php($ar = app()->getLocale() === 'ar')
@php($reviews = $product->reviews->where('approved', true))
<section class="block">
  @if($product->images->count())<div class="gallery-strip">@foreach($product->images as $image)<img src="{{ asset('storage/'.$image->path) }}" alt="{{ $product->title() }}" loading="lazy">@endforeach</div>@endif
  <dl class="specs">
    @foreach(($ar ? ['الخامة' => $product->fabric, 'المقاسات' => $product->sizes, 'الألوان' => $product->colors] : ['Fabric' => $product->fabric, 'Sizes' => $product->sizes, 'Colors' => $product->colors]) as $label => $value)
      @if($value)<dt>{{ $label }}</dt><dd>{{ $value }}</dd>@endif
    @endforeach
  </dl>
  <h2>{{ $ar ? 'تقييمات العملاء' : 'Customer reviews' }}</h2>
  @forelse($reviews as $r)<p><b>{{ $r->name }}</b> <span class="stars">{{ str_repeat('★', $r->stars) }}{{ str_repeat('☆', 5 - $r->stars) }}</span><br>{{ $r->comment }}</p>
  @empty <p>{{ $ar ? 'كوني أول من يقيم المنتج.' : 'Be the first to review.' }}</p>
  @endforelse
  @if(session('ok'))<p class="ok">{{ session('ok') }}</p>@endif
  <form class="form" method="POST" action="{{ l('/product/'.$product->id.'/review') }}">@csrf
    <input name="name" placeholder="{{ $ar ? 'الاسم' : 'Name' }}" required maxlength="60">
    <select name="stars">@for($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ str_repeat('★', $i) }}</option>@endfor</select>
    <textarea name="comment" maxlength="500" placeholder="{{ $ar ? 'رأيك' : 'Your review' }}"></textarea>
    <button class="btn">{{ $ar ? 'إرسال التقييم' : 'Send review' }}</button>
  </form>
</section>
