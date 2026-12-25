<?php
$faq = app()->getLocale() === 'ar'
  ? ['إزاي أطلب إسدال من آسية؟' => 'اضغطي على زر الطلب في المنتج وهيتفتح واتساب برسالة جاهزة.', 'هل التوصيل لكل المحافظات؟' => 'أيوه، بنوصل لجميع محافظات مصر.', 'إيه خامة الإسدالات؟' => 'خامات قطنية بتصميمات مريحة.']
  : ['How do I order?' => 'Tap the order button and WhatsApp opens with a ready message.', 'Do you deliver everywhere?' => 'Yes, to all governorates in Egypt.', 'What fabric is used?' => 'Cotton fabrics in comfortable cuts.'];
?>
<section class="block faq">
  <h2><?php echo e(app()->getLocale() === 'ar' ? 'أسئلة شائعة' : 'Questions'); ?></h2>
  <?php $__currentLoopData = $faq; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q => $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><details><summary><?php echo e($q); ?></summary><p><?php echo e($a); ?></p></details><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</section>
<script type="application/ld+json"><?php echo json_encode(['<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($a, $q) => ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]])->values()], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>
<?php /**PATH /home/claude/asya-store/resources/views/partials_faq.blade.php ENDPATH**/ ?>