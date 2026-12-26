<?php $__env->startSection('title', 'المنتجات'); ?>
<?php $__env->startSection('body'); ?>
<div class="pagehead"><div><h1>المنتجات</h1><p class="sub">السعر والتكلفة والربح والمخزون لكل إسدال</p></div>
  <a class="btn" href="<?php echo e(route('admin.products.create')); ?>">+ إضافة منتج</a></div>
<section class="card">
  <form class="inline" method="GET" style="margin-bottom:14px"><input type="search" name="q" value="<?php echo e($q); ?>" placeholder="ابحث باسم المنتج..." aria-label="بحث"><button class="btn line">بحث</button><?php if($q): ?><a class="btn sm line" href="<?php echo e(route('admin.products')); ?>">مسح</a><?php endif; ?></form>
  <div class="tw"><table class="t">
    <thead><tr><th></th><th>المنتج</th><th class="num">السعر</th><th class="num">التكلفة</th><th class="num">الربح / قطعة</th><th class="num">المخزون</th><th class="num">ينفع أعمل</th><th></th></tr></thead>
    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <?php ($cost = $p->unitCost()); ?>
      <tr>
        <td class="pic"><?php if($p->imageUrl()): ?><img class="th" src="<?php echo e($p->imageUrl()); ?>" alt="" loading="lazy"><?php endif; ?></td>
        <td class="nm"><a href="<?php echo e(route('admin.products.edit', $p)); ?>"><?php echo e($p->name_ar); ?></a><?php if($p->is_best_seller): ?> <span class="pill">الأكثر مبيعا</span><?php endif; ?><br><span class="mut" style="font-weight:400;font-size:.88rem"><?php echo e($p->fabric); ?></span></td>
        <td class="num" data-l="السعر"><?php echo e(money($p->price)); ?><?php if($p->old_price): ?> <s class="mut"><?php echo e(money($p->old_price)); ?></s><?php endif; ?></td>
        <td class="num" data-l="التكلفة"><?php if($cost > 0): ?><?php echo e(money($cost)); ?><?php else: ?><span class="mut">غير محسوبة</span><?php endif; ?></td>
        <td class="num" data-l="الربح / قطعة"><?php if($cost > 0): ?><b class="<?php echo e($p->profit() >= 0 ? 'pos' : 'neg'); ?>"><?php echo e(money($p->profit())); ?></b> <span class="mut">(<?php echo e($p->margin()); ?>%)</span><?php else: ?><span class="mut">-</span><?php endif; ?></td>
        <td class="num" data-l="المخزون"><?php if($p->stock === null): ?><span class="mut">-</span><?php else: ?><span class="pill <?php echo e($p->stock <= 0 ? 'bad' : ($p->stock <= 3 ? 'warn' : 'ok')); ?>"><?php echo e($p->stock); ?></span><?php endif; ?></td>
        <td class="num" data-l="ينفع أعمل"><?php if(($cm = $p->canMake()) === null): ?><span class="mut">ضيف الخامات</span><?php else: ?><b><?php echo e($cm); ?></b> <span class="mut">قطعة</span><?php endif; ?></td>
        <td data-l=""><div class="acts"><a class="btn sm line" href="<?php echo e(route('admin.products.edit', $p)); ?>">تعديل</a><a class="btn sm line" href="<?php echo e(url('/ar/product/'.$p->id)); ?>" target="_blank" rel="noopener">عرض</a></div></td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="8" class="empty">مفيش منتجات.</td></tr><?php endif; ?>
  </table></div>
  <div class="pager"><?php echo e($products->links('pagination::simple-default')); ?></div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/asya-store/resources/views/admin/products.blade.php ENDPATH**/ ?>