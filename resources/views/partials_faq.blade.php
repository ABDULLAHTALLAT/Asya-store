@php
$faq = app()->getLocale() === 'ar'
  ? ['إزاي أطلب إسدال من آسية؟' => 'اضغطي على زر الطلب في المنتج وهيتفتح واتساب برسالة جاهزة.', 'هل التوصيل لكل المحافظات؟' => 'أيوه، بنوصل لجميع محافظات مصر.', 'إيه خامة الإسدالات؟' => 'خامات قطنية بتصميمات مريحة.']
  : ['How do I order?' => 'Tap the order button and WhatsApp opens with a ready message.', 'Do you deliver everywhere?' => 'Yes, to all governorates in Egypt.', 'What fabric is used?' => 'Cotton fabrics in comfortable cuts.'];
@endphp
<section class="block faq">
  <h2>{{ app()->getLocale() === 'ar' ? 'أسئلة شائعة' : 'Questions' }}</h2>
  @foreach($faq as $q => $a)<details><summary>{{ $q }}</summary><p>{{ $a }}</p></details>@endforeach
</section>
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($a, $q) => ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]])->values()], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
