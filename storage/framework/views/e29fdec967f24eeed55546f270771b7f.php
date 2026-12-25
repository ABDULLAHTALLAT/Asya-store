<?php $__env->startSection('title', 'الأوردرات'); ?>
<?php $__env->startSection('body'); ?>
<div class="pagehead"><div><h1>الأوردرات</h1><p class="sub">لما تأكد الأوردر، التكلفة بتتثبت والمخزون بيقل. لو لغيته بيرجع.</p></div><a class="btn line" href="<?php echo e(route('admin.export')); ?>">تصدير Excel</a></div>
<div class="tabs">
  <a href="<?php echo e(route('admin.orders')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['on' => ! $status]); ?>">الكل (<?php echo e($counts->sum()); ?>)</a>
  <?php $__currentLoopData = \App\Models\Order::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route('admin.orders', ['status' => $k])); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['on' => $status === $k]); ?>"><?php echo e($label); ?> (<?php echo e($counts[$k] ?? 0); ?>)</a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<section class="card"><div class="tw"><table class="t">
  <thead><tr><th>#</th><th>المنتج</th><th class="num">الكمية</th><th class="num">الإجمالي</th><th class="num">التكلفة</th><th class="num">الربح</th><th>التاريخ</th><th>الحالة</th></tr></thead>
  <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <tr>
    <td data-l="رقم">#<?php echo e($o->id); ?></td>
    <td class="nm"><?php echo e($o->product_name); ?></td>
    <td class="num" data-l="الكمية"><?php echo e($o->quantity); ?></td>
    <td class="num" data-l="الإجمالي"><?php echo e(money($o->price)); ?></td>
    <td class="num" data-l="التكلفة"><?php if($o->status === 'confirmed'): ?><?php echo e(money($o->cost)); ?><?php else: ?><span class="mut">-</span><?php endif; ?></td>
    <td class="num" data-l="الربح"><?php if($o->status === 'confirmed'): ?><b class="<?php echo e($o->profit() >= 0 ? 'pos' : 'neg'); ?>"><?php echo e(money($o->profit())); ?></b><?php else: ?><span class="mut">-</span><?php endif; ?></td>
    <td data-l="التاريخ"><?php echo e($o->created_at->format('Y-m-d H:i')); ?></td>
    <td data-l="الحالة"><form class="inline" method="POST" action="<?php echo e(route('admin.orders.update', $o)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
      <select name="status" aria-label="الحالة" style="min-width:110px"><?php $__currentLoopData = \App\Models\Order::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $text): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($key); ?>" <?php if($o->status === $key): echo 'selected'; endif; ?>><?php echo e($text); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><button class="btn sm">حفظ</button></form></td>
  </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="8" class="empty">لسه مفيش أوردرات.</td></tr><?php endif; ?>
</table></div><div class="pager"><?php echo e($orders->links('pagination::simple-default')); ?></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/asya-store/resources/views/admin/orders.blade.php ENDPATH**/ ?>