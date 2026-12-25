<?php $__env->startSection('title', 'لوحة التحكم'); ?>
<?php $__env->startSection('body'); ?>
<?php
  $chg = fn ($a, $b) => $b > 0 ? round(($a - $b) / $b * 100) : null;
  $revChg = $chg($now['revenue'], $before['revenue']);
?>
<div class="pagehead">
  <div><h1>لوحة تحكم آسية</h1><p class="sub">أرقام شهر <?php echo e(today()->translatedFormat('F Y')); ?> حتى النهارده</p></div>
  <div class="inline"><a class="btn line" href="<?php echo e(route('admin.export')); ?>">تصدير الأوردرات (Excel)</a><a class="btn" href="<?php echo e(route('admin.products.create')); ?>">+ منتج جديد</a></div>
</div>

<?php if($counts['new'] || $lowMaterials->count() || $noRecipe): ?>
<div class="note" style="background:#fff8e6;border-color:#f0d9a0;color:#7a5200">
  <b>محتاج انتباهك:</b>
  <?php if($counts['new']): ?> <a href="<?php echo e(route('admin.orders', ['status' => 'new'])); ?>"><?php echo e($counts['new']); ?> أوردر جديد مستني تأكيد</a> • <?php endif; ?>
  <?php if($lowMaterials->count()): ?> <a href="<?php echo e(route('admin.materials')); ?>"><?php echo e($lowMaterials->count()); ?> خامة قربت تخلص</a> • <?php endif; ?>
  <?php if($noRecipe): ?> <a href="<?php echo e(route('admin.products')); ?>"><?php echo e($noRecipe); ?> منتج من غير خامات (التكلفة مش دقيقة)</a> <?php endif; ?>
</div>
<?php endif; ?>

<div class="grid g4">
  <div class="card kpi"><small>إيراد الشهر</small><b><?php echo e(money($now['revenue'])); ?> <span style="font-size:1rem">ج.م</span></b>
    <i><?php if($revChg !== null): ?><span class="<?php echo e($revChg >= 0 ? 'pos' : 'neg'); ?>"><?php echo e($revChg >= 0 ? '▲' : '▼'); ?> <?php echo e(abs($revChg)); ?>%</span> عن الشهر اللي فات<?php else: ?> أوردرات مؤكدة فقط<?php endif; ?></i></div>
  <div class="card kpi <?php echo e($now['net'] >= 0 ? 'good' : 'badk'); ?>"><small>صافي الربح</small><b class="<?php echo e($now['net'] >= 0 ? 'pos' : 'neg'); ?>"><?php echo e(money($now['net'])); ?> <span style="font-size:1rem">ج.م</span></b>
    <i>هامش صافي <?php echo e($now['net_margin'] !== null ? $now['net_margin'].'%' : '-'); ?></i></div>
  <div class="card kpi wine"><small>مجمل الربح</small><b><?php echo e(money($now['gross'])); ?> <span style="font-size:1rem">ج.م</span></b>
    <i>هامش <?php echo e($now['gross_margin'] !== null ? $now['gross_margin'].'%' : '-'); ?> (قبل المصروفات)</i></div>
  <div class="card kpi"><small>أوردرات مؤكدة</small><b><?php echo e($now['orders']); ?></b><i><?php echo e($now['pieces']); ?> قطعة • متوسط الأوردر <?php echo e(money($now['average'])); ?> ج.م</i></div>
</div>
<div class="grid g4">
  <div class="card kpi"><small>تكلفة البضاعة المباعة</small><b><?php echo e(money($now['cogs'])); ?></b><i>خامات + مصنعية</i></div>
  <div class="card kpi"><small>مصروفات الشهر</small><b><?php echo e(money($now['expenses'])); ?></b><i><a href="<?php echo e(route('admin.expenses')); ?>">سجّل مصروف</a></i></div>
  <div class="card kpi"><small>قيمة مخزون الخامات</small><b><?php echo e(money($inventoryValue)); ?></b><i><a href="<?php echo e(route('admin.materials')); ?>">إدارة الخامات</a></i></div>
  <div class="card kpi"><small>أوردرات النهارده</small><b><?php echo e($counts['today']); ?></b><i><?php echo e($counts['new']); ?> جديد مستني تأكيد</i></div>
</div>

<div class="grid g21">
  <section class="card"><div class="ch"><h2>الإيراد وصافي الربح، آخر 12 شهر</h2><a href="<?php echo e(route('admin.report')); ?>">التقرير الكامل</a></div><?php echo $__env->make('admin._chart', ['months' => $months], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></section>
  <section class="card"><h2>أوردرات آخر 7 أيام</h2><div class="bars">
    <?php $__currentLoopData = $days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="row"><span><?php echo e($label); ?></span><span class="meter"><u style="width:<?php echo e($n / max(1, $days->max()) * 100); ?>%"></u></span><b><?php echo e($n); ?></b></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div></section>
</div>

<div class="grid g3">
  <section class="card"><div class="ch"><h2>خامات قربت تخلص</h2><a href="<?php echo e(route('admin.materials')); ?>">الكل</a></div>
    <?php $__empty_1 = true; $__currentLoopData = $lowMaterials->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="bars"><div class="row"><span><?php echo e($m->name); ?></span><span class="meter r"><u style="width:<?php echo e($m->min_stock > 0 ? min(100, $m->stock / $m->min_stock * 100) : 0); ?>%"></u></span><b><?php echo e(money($m->stock)); ?> <?php echo e($m->unit); ?></b></div></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="empty">كل الخامات كفاية.</p><?php endif; ?>
    <?php $__currentLoopData = $lowProducts->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p class="warn" style="margin:6px 0">⚠ <?php echo e($p->name_ar); ?>: باقي <?php echo e($p->stock); ?> قطعة</p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </section>
  <section class="card"><div class="ch"><h2>منتجات هامشها ضعيف</h2><a href="<?php echo e(route('admin.products')); ?>">المنتجات</a></div>
    <?php $__empty_1 = true; $__currentLoopData = $weak; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="bars"><div class="row"><a href="<?php echo e(route('admin.products.edit', $p)); ?>"><?php echo e(\Illuminate\Support\Str::limit($p->name_ar, 22)); ?></a><span class="meter <?php echo e($p->margin() < 0 ? 'r' : 'y'); ?>"><u style="width:<?php echo e(max(3, min(100, $p->margin() * 2.5))); ?>%"></u></span><b class="<?php echo e($p->margin() < 0 ? 'neg' : 'warn'); ?>"><?php echo e($p->margin()); ?>%</b></div></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="empty">مفيش منتجات هامشها أقل من 20%.</p><?php endif; ?>
  </section>
  <section class="card"><h2>الأكثر ربحية في المبيعات</h2>
    <?php $__empty_1 = true; $__currentLoopData = $top; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="bars"><div class="row"><span><?php echo e(\Illuminate\Support\Str::limit($t->product_name, 22)); ?></span><span class="meter g"><u style="width:<?php echo e($t->revenue / max(1, $top->max('revenue')) * 100); ?>%"></u></span><b><?php echo e(money($t->revenue)); ?></b></div></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="empty">لسه مفيش أوردرات مؤكدة.</p><?php endif; ?>
  </section>
</div>

<div class="grid g2">
  <section class="card"><div class="ch"><h2>آخر الأوردرات</h2><a href="<?php echo e(route('admin.orders')); ?>">كل الأوردرات</a></div>
    <div class="tw"><table class="t">
      <?php $__empty_1 = true; $__currentLoopData = $latest; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td class="nm" data-l="المنتج"><?php echo e(\Illuminate\Support\Str::limit($o->product_name, 26)); ?> <span class="mut">× <?php echo e($o->quantity); ?></span></td><td class="num" data-l="الإجمالي"><?php echo e(money($o->price)); ?> ج.م</td><td data-l="الحالة"><span class="pill <?php echo e(['new' => 'warn', 'confirmed' => 'ok', 'cancelled' => 'bad'][$o->status]); ?>"><?php echo e(\App\Models\Order::STATUSES[$o->status]); ?></span></td></tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td class="empty">لسه مفيش أوردرات.</td></tr><?php endif; ?>
    </table></div></section>
  <section class="card"><div class="ch"><h2>تقييمات مستنية المراجعة</h2><a href="<?php echo e(route('admin.reviews')); ?>">الكل</a></div>
    <?php $__empty_1 = true; $__currentLoopData = $pending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div style="padding:8px 0;border-bottom:1px solid #f0e8db"><b><?php echo e($r->name); ?></b> <span style="color:#c9a96e"><?php echo e(str_repeat('★', $r->stars)); ?></span><br><span class="mut"><?php echo e($r->comment); ?></span>
      <div class="inline" style="margin-top:6px"><form method="POST" action="<?php echo e(route('admin.reviews.approve', $r)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn sm">نشر</button></form>
      <form method="POST" action="<?php echo e(route('admin.reviews.destroy', $r)); ?>" data-confirm="حذف التقييم؟"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn sm red">حذف</button></form></div></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="empty">مفيش تقييمات مستنية.</p><?php endif; ?></section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/asya-store/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>