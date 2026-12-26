@extends('admin.layout')
@section('title', 'التقييمات')
@section('body')
<div class="pagehead"><div><h1>التقييمات</h1><p class="sub">التقييم الجديد مبيظهرش في الموقع غير بعد ما تنشره.</p></div></div>
<section class="card"><div class="tw"><table class="t">
  <thead><tr><th>المنتج</th><th>الاسم</th><th>التقييم</th><th>الرأي</th><th>الحالة</th><th></th></tr></thead>
  @forelse($reviews as $r)<tr>
    <td class="nm">{{ $r->product?->name_ar ?? '-' }}</td><td data-l="الاسم">{{ $r->name }}</td>
    <td data-l="التقييم" style="color:#c9a96e;white-space:nowrap">{{ str_repeat('★', $r->stars) }}</td><td data-l="الرأي">{{ $r->comment }}</td>
    <td data-l="الحالة"><span class="pill {{ $r->approved ? 'ok' : 'warn' }}">{{ $r->approved ? 'منشور' : 'مستني' }}</span></td>
    <td><div class="acts">@unless($r->approved)<form method="POST" action="{{ route('admin.reviews.approve', $r) }}">@csrf @method('PATCH')<button class="btn sm">نشر</button></form>@endunless
      <form method="POST" action="{{ route('admin.reviews.destroy', $r) }}" data-confirm="حذف التقييم؟">@csrf @method('DELETE')<button class="btn sm red">حذف</button></form></div></td></tr>
  @empty <tr><td colspan="6" class="empty">مفيش تقييمات.</td></tr>@endforelse
</table></div><div class="pager">{{ $reviews->links('pagination::simple-default') }}</div></section>
@endsection
