<?php $__env->startSection('title', 'الإنتاج والتخطيط'); ?>
<?php $__env->startSection('body'); ?>
<?php ($withRecipe = $products->filter(fn ($p) => $p->materials->isNotEmpty())); ?>
<div class="pagehead"><div><h1>الإنتاج والتخطيط</h1><p class="sub">اعرف تطلع كام إسدال من الخامات اللي عندك، وخطط لكمية جديدة قبل ما تشتري.</p></div></div>

<div class="grid g2">
  <section class="card"><h2>سجّل إنتاج</h2>
    <p class="hint" style="margin-bottom:10px">بيخصم الخامات من المخزون ويضيف القطع الجاهزة لمخزون المنتج.</p>
    <form class="form" method="POST" action="<?php echo e(route('admin.production.store')); ?>"><?php echo csrf_field(); ?>
      <label class="f">المنتج<select name="product_id" required><?php $__currentLoopData = $withRecipe; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p->id); ?>"><?php echo e($p->name_ar); ?> (ينفع <?php echo e($p->canMake()); ?>)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
      <label class="f">عدد القطع<input name="qty" type="number" min="1" value="1" required></label>
      <div class="full"><button class="btn" <?php if($withRecipe->isEmpty()): echo 'disabled'; endif; ?>>تسجيل الإنتاج</button></div>
    </form></section>

  <section class="card"><h2>خطط لكمية: محتاج إيه وهتكلفني كام؟</h2>
    <form class="form" method="GET">
      <label class="f">المنتج<select name="plan_product"><?php $__currentLoopData = $withRecipe; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p->id); ?>" <?php if(request('plan_product') == $p->id): echo 'selected'; endif; ?>><?php echo e($p->name_ar); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
      <label class="f">عايز أعمل كام قطعة<input name="plan_qty" type="number" min="1" value="<?php echo e(request('plan_qty', 20)); ?>"></label>
      <div class="full"><button class="btn line" <?php if($withRecipe->isEmpty()): echo 'disabled'; endif; ?>>احسب</button></div>
    </form></section>
</div>

<?php if($plan): ?>
<section class="card"><h2>خطة إنتاج <?php echo e($plan['qty']); ?> × <?php echo e($plan['product']->name_ar); ?>

  <span class="pill <?php echo e($plan['ok'] ? 'ok' : 'bad'); ?>"><?php echo e($plan['ok'] ? 'الخامات كفاية' : 'ناقص خامات'); ?></span></h2>
  <div class="tw"><table class="t"><thead><tr><th>الخامة</th><th class="num">المطلوب</th><th class="num">المتاح</th><th class="num">الناقص</th><th class="num">تكلفة الناقص</th></tr></thead>
  <?php $__currentLoopData = $plan['lines']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td class="nm"><?php echo e($l['material']->name); ?></td><td class="num" data-l="المطلوب"><?php echo e(money($l['need'])); ?> <?php echo e($l['material']->unit); ?></td><td class="num" data-l="المتاح"><?php echo e(money($l['have'])); ?></td>
    <td class="num <?php echo e($l['missing'] > 0 ? 'neg' : 'pos'); ?>" data-l="الناقص"><?php echo e($l['missing'] > 0 ? money($l['missing']) : 'كفاية'); ?></td><td class="num" data-l="تكلفة الناقص"><?php echo e($l['buy_cost'] > 0 ? money($l['buy_cost']).' ج.م' : '-'); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <tfoot><tr><td colspan="4">ميزانية الشراء المطلوبة</td><td class="num"><?php echo e(money($plan['buy_total'])); ?> ج.م</td></tr></tfoot></table></div>
  <div class="grid g3" style="margin:16px 0 0">
    <div class="card kpi"><small>تكلفة الإنتاج الكاملة</small><b><?php echo e(money($plan['cost'])); ?></b></div>
    <div class="card kpi"><small>إيراد لو اتباعت كله</small><b><?php echo e(money($plan['revenue'])); ?></b></div>
    <div class="card kpi <?php echo e($plan['profit'] >= 0 ? 'good' : 'badk'); ?>"><small>الربح المتوقع</small><b class="<?php echo e($plan['profit'] >= 0 ? 'pos' : 'neg'); ?>"><?php echo e(money($plan['profit'])); ?></b></div>
  </div></section>
<?php endif; ?>

<section class="card"><h2>ينفع أعمل كام قطعة دلوقتي؟</h2><div class="tw"><table class="t">
  <thead><tr><th>المنتج</th><th class="num">ينفع أعمل</th><th>الخامة اللي هتخلص الأول</th><th class="num">تكلفة القطعة</th><th class="num">ربح القطعة</th><th class="num">ربح لو عملت الكل</th></tr></thead>
  <?php $__empty_1 = true; $__currentLoopData = $withRecipe->sortByDesc(fn ($p) => $p->canMake()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <?php ($lm = $p->limitingMaterial()); ?>
    <tr><td class="nm"><a href="<?php echo e(route('admin.products.edit', $p)); ?>"><?php echo e($p->name_ar); ?></a></td>
      <td class="num" data-l="ينفع أعمل"><b style="font-size:1.2rem" class="<?php echo e($p->canMake() == 0 ? 'neg' : ''); ?>"><?php echo e($p->canMake()); ?></b> قطعة</td>
      <td data-l="الأقل"><?php echo e($lm?->name); ?> <span class="mut">(<?php echo e(money($lm?->stock)); ?> <?php echo e($lm?->unit); ?>)</span></td>
      <td class="num" data-l="تكلفة القطعة"><?php echo e(money($p->unitCost())); ?></td>
      <td class="num" data-l="ربح القطعة"><b class="<?php echo e($p->profit() >= 0 ? 'pos' : 'neg'); ?>"><?php echo e(money($p->profit())); ?></b> <span class="mut">(<?php echo e($p->margin()); ?>%)</span></td>
      <td class="num" data-l="ربح لو عملت الكل"><b class="<?php echo e($p->profit() >= 0 ? 'pos' : 'neg'); ?>"><?php echo e(money($p->profit() * $p->canMake())); ?></b></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="6" class="empty">لسه مفيش منتج عنده خامات. افتح أي منتج وضيف الخامات في «تعديل».</td></tr><?php endif; ?>
</table></div>
<?php ($none = $products->filter(fn ($p) => $p->materials->isEmpty())); ?>
<?php if($none->count()): ?><p class="hint" style="margin-top:12px">من غير خامات (مش محسوبين): <?php $__currentLoopData = $none; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route('admin.products.edit', $p)); ?>"><?php echo e($p->name_ar); ?></a><?php echo e($loop->last ? '' : '، '); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></p><?php endif; ?>
</section>

<section class="card"><h2>آخر عمليات الإنتاج</h2><div class="tw"><table class="t"><thead><tr><th>التاريخ</th><th>العملية</th></tr></thead>
  <?php $__empty_1 = true; $__currentLoopData = $runs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td data-l="التاريخ"><?php echo e($r->created_at->format('m/d H:i')); ?></td><td data-l="العملية"><?php echo e($r->note); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="2" class="empty">لسه مفيش إنتاج متسجل.</td></tr><?php endif; ?>
</table></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/asya-store/resources/views/admin/production.blade.php ENDPATH**/ ?>