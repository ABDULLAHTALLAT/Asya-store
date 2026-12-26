<?php $__env->startSection('title', $p->exists ? 'تعديل '.$p->name_ar : 'إضافة منتج'); ?>
<?php $__env->startSection('body'); ?>
<?php ($isNew = ! $p->exists); ?>
<div class="pagehead"><div><h1><?php echo e($isNew ? 'إضافة منتج جديد' : 'تعديل: '.$p->name_ar); ?></h1>
  <p class="sub"><?php if (! ($isNew)): ?>لو خلّصت الخامات، <a href="<?php echo e(route('admin.production')); ?>">اعمل إنتاج</a> من صفحة الإنتاج.<?php else: ?> املا البيانات وضيف الخامات عشان تعرف الربح قبل ما تنشر.<?php endif; ?></p></div>
  <div class="inline"><?php if (! ($isNew)): ?><a class="btn line" href="<?php echo e(url('/ar/product/'.$p->id)); ?>" target="_blank" rel="noopener">عرض في الموقع</a><?php endif; ?><a class="btn line" href="<?php echo e(route('admin.products')); ?>">رجوع للمنتجات</a></div></div>

<form id="pf" method="POST" action="<?php echo e($isNew ? route('admin.store') : route('admin.update', $p)); ?>" enctype="multipart/form-data">
  <?php echo csrf_field(); ?> <?php if (! ($isNew)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
  <input type="hidden" name="recipe_present" value="1">
  <div class="cols">
    <div>
      <section class="card"><h2>بيانات المنتج</h2>
        <div class="form">
          <label class="f">الاسم بالعربي<input name="name_ar" value="<?php echo e(old('name_ar', $p->name_ar)); ?>" required></label>
          <label class="f">الاسم بالإنجليزي<input name="name_en" value="<?php echo e(old('name_en', $p->name_en)); ?>"></label>
          <label class="f">الخامة (للعرض في الموقع)<input name="fabric" value="<?php echo e(old('fabric', $p->fabric)); ?>" placeholder="كريب، فسكوز..."></label>
          <label class="f">المقاسات<input name="sizes" value="<?php echo e(old('sizes', $p->sizes)); ?>" placeholder="مقاس واحد، S, M, L"></label>
          <label class="f">الألوان<input name="colors" value="<?php echo e(old('colors', $p->colors)); ?>"></label>
          <label class="f">الكمية الجاهزة للبيع (المخزون)<input name="stock" type="number" min="0" value="<?php echo e(old('stock', $p->stock)); ?>"><span class="hint">سيبها فاضية لو مش بتتابع المخزون.</span></label>
          <label class="f full">الوصف بالعربي<textarea name="description_ar"><?php echo e(old('description_ar', $p->description_ar)); ?></textarea></label>
          <label class="f full">الوصف بالإنجليزي<textarea name="description_en"><?php echo e(old('description_en', $p->description_en)); ?></textarea></label>
        </div></section>

      <section class="card"><h2>الأسعار</h2>
        <div class="form">
          <label class="f">سعر البيع (ج.م)<input name="price" type="number" step="0.01" min="0" value="<?php echo e(old('price', $p->price)); ?>" required></label>
          <label class="f">السعر قبل الخصم<input name="old_price" type="number" step="0.01" min="0" value="<?php echo e(old('old_price', $p->old_price)); ?>"></label>
          <label class="f">مصنعية القطعة (خياطة وتشغيل)<input name="labor_cost" type="number" step="0.01" min="0" value="<?php echo e(old('labor_cost', $p->labor_cost)); ?>"></label>
          <label class="chk"><input type="checkbox" name="is_best_seller" value="1" <?php if(old('is_best_seller', $p->is_best_seller)): echo 'checked'; endif; ?>> يظهر في «الأكثر مبيعا»</label>
        </div></section>

      <section class="card"><div class="ch"><h2>الخامات والإكسسوارات في القطعة الواحدة</h2><button type="button" class="btn sm line" id="add-row">+ ضيف خامة</button></div>
        <p class="hint" style="margin-bottom:10px">مثال: قماش كريب 3.5 متر، سوستة 1 قطعة، دانتيل 0.5 متر. التكلفة بتتحسب لوحدها من أسعار الخامات.</p>
        <?php if($materials->isEmpty()): ?><p class="note bad">لسه مفيش خامات. <a href="<?php echo e(route('admin.materials')); ?>">ضيف الخامات الأول</a> وارجع هنا.</p><?php endif; ?>
        <div class="recipe" id="recipe">
          <?php $__currentLoopData = $p->materials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rrow"><select aria-label="الخامة"><?php $__currentLoopData = $materials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($opt->id); ?>" data-cost="<?php echo e($opt->cost); ?>" data-unit="<?php echo e($opt->unit); ?>" <?php if($opt->id === $m->id): echo 'selected'; endif; ?>><?php echo e($opt->name); ?> (<?php echo e(money($opt->cost)); ?> ج.م/<?php echo e($opt->unit); ?>)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
              <input type="number" step="0.001" min="0" value="<?php echo e($m->pivot->qty + 0); ?>" aria-label="الكمية"><span class="unit mut"></span><span class="cost"></span><button type="button" class="btn sm red del" aria-label="حذف">×</button></div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <template id="rrow-tpl"><div class="rrow"><select aria-label="الخامة"><option value="">اختار خامة...</option><?php $__currentLoopData = $materials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($opt->id); ?>" data-cost="<?php echo e($opt->cost); ?>" data-unit="<?php echo e($opt->unit); ?>"><?php echo e($opt->name); ?> (<?php echo e(money($opt->cost)); ?> ج.م/<?php echo e($opt->unit); ?>)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
          <input type="number" step="0.001" min="0" placeholder="الكمية" aria-label="الكمية"><span class="unit mut"></span><span class="cost"></span><button type="button" class="btn sm red del" aria-label="حذف">×</button></div></template>
      </section>

      <section class="card"><h2>صور المنتج</h2>
        <label class="f">ارفع صور جديدة (لحد 6، أول صورة تبقى الرئيسية لو مفيش)<input type="file" name="images[]" accept="image/*" multiple></label></section>
    </div>

    <aside style="position:sticky;top:64px">
      <section class="card preview"><h2>الربح والخسارة للقطعة</h2>
        <div class="ln"><span>تكلفة الخامات</span><b id="pv-mats">0</b></div>
        <div class="ln"><span>المصنعية</span><b id="pv-labor">0</b></div>
        <div class="ln"><span>إجمالي التكلفة</span><b id="pv-cost">0</b></div>
        <div class="ln"><span>سعر البيع</span><b id="pv-price">0</b></div>
        <div class="ln big"><span>الربح</span><b id="pv-profit">0</b></div>
        <div class="ln"><span>هامش الربح (من السعر)</span><b id="pv-margin">-</b></div>
        <div class="ln"><span>نسبة الربح على التكلفة</span><b id="pv-markup">-</b></div>
        <?php if (! ($isNew)): ?>
          <?php if(($cm = $p->canMake()) !== null): ?><div class="ln"><span>ينفع أعمل من المخزون</span><b><?php echo e($cm); ?> قطعة</b></div>
            <?php if($p->limitingMaterial()): ?><p class="hint">الأقل: <?php echo e($p->limitingMaterial()->name); ?> (<?php echo e(money($p->limitingMaterial()->stock)); ?> <?php echo e($p->limitingMaterial()->unit); ?> متاح)</p><?php endif; ?> <?php endif; ?>
        <?php endif; ?>
        <button class="btn" style="width:100%;margin-top:12px"><?php echo e($isNew ? 'نشر المنتج' : 'حفظ التعديلات'); ?></button>
      </section>
    </aside>
  </div>
</form>

<?php if (! ($isNew)): ?>
  <?php if($p->images->count()): ?>
  <section class="card"><h2>صور إضافية</h2><div class="gal">
    <?php $__currentLoopData = $p->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><figure><img src="<?php echo e($image->url()); ?>" alt="" loading="lazy"><form method="POST" action="<?php echo e(route('admin.images.destroy', $image)); ?>" data-confirm="حذف الصورة؟"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn sm red" style="margin-top:6px">حذف</button></form></figure><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div></section><?php endif; ?>
  <?php if($p->reviews->count()): ?>
  <section class="card"><h2>التقييمات</h2>
    <?php $__currentLoopData = $p->reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="inline" style="justify-content:space-between;padding:8px 0;border-bottom:1px solid #f0e8db"><span><b><?php echo e($r->name); ?></b> <span style="color:#c9a96e"><?php echo e(str_repeat('★', $r->stars)); ?></span> <?php echo e($r->comment); ?> <?php if (! ($r->approved)): ?><span class="pill warn">مستني</span><?php endif; ?></span>
      <span class="inline"><?php if (! ($r->approved)): ?><form method="POST" action="<?php echo e(route('admin.reviews.approve', $r)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn sm">نشر</button></form><?php endif; ?>
      <form method="POST" action="<?php echo e(route('admin.reviews.destroy', $r)); ?>" data-confirm="حذف التقييم؟"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn sm red">حذف</button></form></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></section><?php endif; ?>
  <form method="POST" action="<?php echo e(route('admin.destroy', $p)); ?>" data-confirm="حذف المنتج نهائيا؟ ده مش بيتراجع عنه."><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn red">حذف المنتج</button></form>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/asya-store/resources/views/admin/product_edit.blade.php ENDPATH**/ ?>