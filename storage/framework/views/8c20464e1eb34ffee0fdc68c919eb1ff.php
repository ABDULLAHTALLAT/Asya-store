<?php $__env->startSection('title', 'التقييمات'); ?>
<?php $__env->startSection('body'); ?>
<div class="pagehead"><div><h1>التقييمات</h1><p class="sub">التقييم الجديد مبيظهرش في الموقع غير بعد ما تنشره.</p></div></div>
<section class="card"><div class="tw"><table class="t">
  <thead><tr><th>المنتج</th><th>الاسم</th><th>التقييم</th><th>الرأي</th><th>الحالة</th><th></th></tr></thead>
  <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr>
    <td class="nm"><?php echo e($r->product?->name_ar ?? '-'); ?></td><td data-l="الاسم"><?php echo e($r->name); ?></td>
    <td data-l="التقييم" style="color:#c9a96e;white-space:nowrap"><?php echo e(str_repeat('★', $r->stars)); ?></td><td data-l="الرأي"><?php echo e($r->comment); ?></td>
    <td data-l="الحالة"><span class="pill <?php echo e($r->approved ? 'ok' : 'warn'); ?>"><?php echo e($r->approved ? 'منشور' : 'مستني'); ?></span></td>
    <td><div class="acts"><?php if (! ($r->approved)): ?><form method="POST" action="<?php echo e(route('admin.reviews.approve', $r)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn sm">نشر</button></form><?php endif; ?>
      <form method="POST" action="<?php echo e(route('admin.reviews.destroy', $r)); ?>" data-confirm="حذف التقييم؟"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn sm red">حذف</button></form></div></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="6" class="empty">مفيش تقييمات.</td></tr><?php endif; ?>
</table></div><div class="pager"><?php echo e($reviews->links('pagination::simple-default')); ?></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/asya-store/resources/views/admin/reviews.blade.php ENDPATH**/ ?>