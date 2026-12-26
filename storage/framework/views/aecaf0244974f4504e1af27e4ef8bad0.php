<?php $__env->startSection('title', 'الأرباح والخسائر'); ?>
<?php $__env->startSection('body'); ?>
<?php ($q = fn ($a, $b) => route('admin.report', ['from' => $a->toDateString(), 'to' => $b->toDateString()])); ?>
<div class="pagehead"><div><h1>الأرباح والخسائر</h1><p class="sub">من <?php echo e($from->format('Y-m-d')); ?> إلى <?php echo e($to->format('Y-m-d')); ?>، من الأوردرات المؤكدة فقط</p></div></div>
<div class="tabs">
  <a href="<?php echo e($q(today()->startOfMonth(), today())); ?>">هذا الشهر</a>
  <a href="<?php echo e($q(today()->subMonthNoOverflow()->startOfMonth(), today()->subMonthNoOverflow()->endOfMonth())); ?>">الشهر اللي فات</a>
  <a href="<?php echo e($q(today()->subDays(29), today())); ?>">آخر 30 يوم</a>
  <a href="<?php echo e($q(today()->startOfYear(), today())); ?>">السنة دي</a>
</div>
<form class="card inline" method="GET"><label class="f" style="flex:1 1 150px">من<input type="date" name="from" value="<?php echo e($from->toDateString()); ?>"></label><label class="f" style="flex:1 1 150px">إلى<input type="date" name="to" value="<?php echo e($to->toDateString()); ?>"></label><button class="btn" style="align-self:end">عرض التقرير</button></form>

<div class="grid g21">
  <section class="card"><h2>قائمة الدخل</h2><div class="tw"><table class="t" style="min-width:0">
    <tr><td class="nm">إيراد المبيعات <span class="mut">(<?php echo e($s['orders']); ?> أوردر، <?php echo e($s['pieces']); ?> قطعة)</span></td><td class="num" data-l="المبلغ"><?php echo e(money($s['revenue'])); ?></td></tr>
    <tr><td>− تكلفة البضاعة المباعة (خامات + مصنعية)</td><td class="num neg" data-l="المبلغ"><?php echo e(money($s['cogs'])); ?></td></tr>
    <tr style="background:#faf6ee"><td class="nm">= مجمل الربح <span class="mut">(هامش <?php echo e($s['gross_margin'] ?? '-'); ?>%)</span></td><td class="num" data-l="المبلغ"><b class="<?php echo e($s['gross'] >= 0 ? 'pos' : 'neg'); ?>"><?php echo e(money($s['gross'])); ?></b></td></tr>
    <?php $__currentLoopData = $expenseRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $amt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td>− <?php echo e(\App\Models\Expense::CATEGORIES[$c] ?? $c); ?></td><td class="num neg" data-l="المبلغ"><?php echo e(money($amt)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php if($expenseRows->isEmpty()): ?><tr><td class="mut">− المصروفات</td><td class="num" data-l="المبلغ">0</td></tr><?php endif; ?>
    <tr style="background:#faf6ee"><td class="nm" style="font-size:1.15rem">= صافي <?php echo e($s['net'] >= 0 ? 'الربح' : 'الخسارة'); ?> <span class="mut">(هامش <?php echo e($s['net_margin'] ?? '-'); ?>%)</span></td><td class="num" data-l="المبلغ"><b style="font-size:1.4rem" class="<?php echo e($s['net'] >= 0 ? 'pos' : 'neg'); ?>"><?php echo e(money($s['net'])); ?> ج.م</b></td></tr>
  </table></div></section>
  <section class="card"><h2>نقطة التعادل</h2>
    <?php if($breakEven !== null && $s['expenses'] > 0): ?>
      <p>متوسط ربح القطعة <b><?php echo e(money($avgProfit)); ?> ج.م</b>. عشان تغطي مصروفات الفترة (<?php echo e(money($s['expenses'])); ?> ج.م) لازم تبيع <b style="font-size:1.4rem"><?php echo e($breakEven); ?></b> قطعة.</p>
      <p class="<?php echo e($s['pieces'] >= $breakEven ? 'pos' : 'neg'); ?>"><?php echo e($s['pieces'] >= $breakEven ? 'عديت نقطة التعادل ✔' : 'لسه ناقصك '.($breakEven - $s['pieces']).' قطعة'); ?></p>
      <div class="meter <?php echo e($s['pieces'] >= $breakEven ? 'g' : 'y'); ?>"><u style="width:<?php echo e(min(100, $s['pieces'] / max(1, $breakEven) * 100)); ?>%"></u></div>
    <?php else: ?> <p class="empty">سجّل مصروفات وأكد أوردرات عشان تتحسب نقطة التعادل.</p><?php endif; ?>
  </section>
</div>

<section class="card"><h2>الربح لكل منتج</h2><div class="tw"><table class="t">
  <thead><tr><th>المنتج</th><th class="num">قطع</th><th class="num">إيراد</th><th class="num">تكلفة</th><th class="num">ربح</th><th class="num">هامش</th></tr></thead>
  <?php $__empty_1 = true; $__currentLoopData = $perProduct; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td class="nm"><?php echo e($name); ?></td><td class="num" data-l="قطع"><?php echo e($r['pieces']); ?></td><td class="num" data-l="إيراد"><?php echo e(money($r['revenue'])); ?></td><td class="num" data-l="تكلفة"><?php echo e(money($r['cost'])); ?></td>
    <td class="num" data-l="ربح"><b class="<?php echo e($r['profit'] >= 0 ? 'pos' : 'neg'); ?>"><?php echo e(money($r['profit'])); ?></b></td><td class="num" data-l="هامش"><?php echo e($r['margin'] ?? '-'); ?>%</td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="6" class="empty">مفيش أوردرات مؤكدة في الفترة دي.</td></tr><?php endif; ?>
</table></div></section>

<section class="card"><h2>آخر 12 شهر</h2><?php echo $__env->make('admin._chart', ['months' => $months], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <div class="tw" style="margin-top:14px"><table class="t"><thead><tr><th>الشهر</th><th class="num">إيراد</th><th class="num">تكلفة</th><th class="num">مصروفات</th><th class="num">صافي</th></tr></thead>
  <?php $__currentLoopData = array_reverse($months); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td class="nm"><?php echo e($m['label']); ?></td><td class="num" data-l="إيراد"><?php echo e(money($m['revenue'])); ?></td><td class="num" data-l="تكلفة"><?php echo e(money($m['cogs'])); ?></td><td class="num" data-l="مصروفات"><?php echo e(money($m['expenses'])); ?></td><td class="num" data-l="صافي"><b class="<?php echo e($m['net'] >= 0 ? 'pos' : 'neg'); ?>"><?php echo e(money($m['net'])); ?></b></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </table></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/asya-store/resources/views/admin/report.blade.php ENDPATH**/ ?>