@extends('admin.layout')
@section('body')
<details class="box"><summary>إضافة منتج جديد</summary>
  <form class="fields" method="POST" action="{{ route('admin.store') }}" enctype="multipart/form-data">@csrf @include('admin.fields', ['p' => new \App\Models\Product])</form>
</details>
@foreach($products as $p)
  <details class="box">
    <summary>@if($p->imageUrl())<img src="{{ $p->imageUrl() }}" alt="">@endif {{ $p->name_ar }}، {{ number_format($p->price) }} ج.م</summary>
    <form class="fields" method="POST" action="{{ route('admin.update', $p) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('admin.fields')</form>
    @foreach($p->images as $image)
      <form class="row" method="POST" action="{{ route('admin.images.destroy', $image) }}">@csrf @method('DELETE')<img src="/storage/{{ $image->path }}" alt=""><button>حذف الصورة</button></form>
    @endforeach
    @foreach($p->reviews as $r)
      <div class="row"><span>{{ $r->name }} {{ str_repeat('★', $r->stars) }} {{ $r->comment }}</span>
        @unless($r->approved)<form method="POST" action="{{ route('admin.reviews.approve', $r) }}">@csrf @method('PATCH')<button>نشر</button></form>@endunless
        <form method="POST" action="{{ route('admin.reviews.destroy', $r) }}">@csrf @method('DELETE')<button>حذف</button></form></div>
    @endforeach
    <form method="POST" action="{{ route('admin.destroy', $p) }}">@csrf @method('DELETE')<button>حذف المنتج</button></form>
  </details>
@endforeach
@endsection
