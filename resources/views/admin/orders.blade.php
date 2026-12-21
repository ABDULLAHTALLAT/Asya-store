@extends('admin.layout')
@section('body')
@forelse($orders as $o)
  <div class="box row"><span>#{{ $o->id }} {{ $o->product_name }}، {{ number_format($o->price) }} ج.م<br>{{ $o->created_at->format('Y-m-d H:i') }}</span>
    <form class="row" method="POST" action="{{ route('admin.orders.update', $o) }}">@csrf @method('PATCH')
      <select name="status">@foreach(\App\Models\Order::STATUSES as $key => $text)<option value="{{ $key }}" @selected($o->status === $key)>{{ $text }}</option>@endforeach</select><button>حفظ</button></form></div>
@empty <p>لسه مفيش أوردرات.</p>
@endforelse
{{ $orders->links('pagination::simple-default') }}
@endsection
