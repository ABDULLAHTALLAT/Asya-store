<?php $__env->startSection('title', 'المصروفات'); ?>
<?php $__env->startSection('body'); ?>
<div class="pagehead"><div><h1>المصروفات</h1><p class="sub">إعلانات، شحن، إيجار، مرتبات: كل اللي بتصرفه غير الخامات. بتتخصم من الأرباح في التقرير.</p></div></div>
<div class="grid g21">
  <section class="card"><h2>تسجيل مصروف</h2>
    <form class="form" method="POST" action="<?php echo e(route('admin.expenses.store')); ?>"><?php echo csrf_field(); ?>
      <label class="f full">البيان<input name="title" required placeholder="مثال: إعلان فيسبوك أسبوع 3"></label>
      <label class="f">النوع<select name="category"><?php $__currentLoopData = \App\Models\Expense::CATEGORIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
      <label class="f">المبلغ (ج.م)<input name="amount" type="number" step="0.01" min="0.01" required></label>
      <label class="f">التاريخ<input name="spent_on" type="date" value="<?php echo e(today()->toDateString()); ?>" required></label>
      <div class="full"><button class="btn">حفظ المصروف</button></div>
    </form></section>
  <section class="card kpi wine"><small>إجمالي المصروفات في الفترة</small><b><?php echo e(money($total)); ?> <span style="font-size:1rem">ج.م</span></b>
    <?php $__currentLoopData = $byCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $amt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="bars"><div class="row"><span><?php echo e(\App\Models\Expense::CATEGORIES[$c] ?? $c); ?></span><span class="meter y"><u style="width:<?php echo e($amt / max(1, $byCategory->max()) * 100); ?>%"></u></span><b><?php echo e(money($amt)); ?></b></div></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></section>
</div>
<section class="card"><form class="inline" method="GET" style="margin-bottom:14px"><label class="f" style="flex:1 1 150px">من<input type="date" name="from" value="<?php echo e($from->toDateString()); ?>"></label><label class="f" style="flex:1 1 150px">إلى<input type="date" name="to" value="<?php echo e($to->toDateString()); ?>"></label><button class="btn line" style="align-self:end">عرض</button></form>
<div class="tw"><table class="t"><thead><tr><th>التاريخ</th><th>البيان</th><th>النوع</th><th class="num">المبلغ</th><th></th></tr></thead>
  <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td data-l="التاريخ"><?php echo e($e->spent_on->format('Y-m-d')); ?></td><td class="nm"><?php echo e($e->title); ?></td><td data-l="النوع"><span class="pill"><?php echo e($e->categoryLabel()); ?></span></td><td class="num" data-l="المبلغ"><?php echo e(money($e->amount)); ?></td>
    <td><form method="POST" action="<?php echo e(route('admin.expenses.destroy', $e)); ?>" data-confirm="حذف المصروف؟"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn sm red">حذف</button></form></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="5" class="empty">مفيش مصروفات في الفترة دي.</td></tr><?php endif; ?>
  <?php if($rows->count()): ?><tfoot><tr><td colspan="3">الإجمالي</td><td class="num"><?php echo e(money($total)); ?></td><td></td></tr></tfoot><?php endif; ?>
</table></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/asya-store/resources/views/admin/expenses.blade.php ENDPATH**/ ?>