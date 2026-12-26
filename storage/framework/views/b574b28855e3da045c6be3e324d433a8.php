<?php $__env->startSection('title', 'الخامات والإكسسوارات'); ?>
<?php $__env->startSection('body'); ?>
<div class="pagehead"><div><h1>الخامات والإكسسوارات</h1><p class="sub">قماش، دانتيل، سوست، تغليف: الكمية المتاحة وسعر الوحدة. سجّل كل شراء وتكلفتك بتتحدث لوحدها.</p></div></div>
<div class="grid g3">
  <div class="card kpi"><small>قيمة المخزون</small><b><?php echo e(money($allValue)); ?> <span style="font-size:1rem">ج.م</span></b><i><?php echo e($materials->count()); ?> صنف</i></div>
  <div class="card kpi <?php echo e($materials->filter->isLow()->count() ? 'badk' : 'good'); ?>"><small>أصناف قربت تخلص</small><b><?php echo e($materials->filter->isLow()->count()); ?></b><i>الكمية أقل من أو تساوي حد التنبيه</i></div>
  <div class="card kpi wine"><small>أصناف القماش</small><b><?php echo e($materials->where('type', 'fabric')->count()); ?></b><i>الإكسسوارات: <?php echo e($materials->where('type', 'accessory')->count()); ?></i></div>
</div>

<details class="card" <?php if($errors->any() || $materials->isEmpty()): ?> open <?php endif; ?>><summary style="cursor:pointer;font-weight:700;font-size:1.1rem;min-height:40px;display:flex;align-items:center">+ إضافة خامة جديدة</summary>
  <form class="form" method="POST" action="<?php echo e(route('admin.materials.store')); ?>" style="margin-top:14px"><?php echo csrf_field(); ?>
    <label class="f">الاسم<input name="name" required placeholder="مثال: كريب سعودي بيج"></label>
    <label class="f">النوع<select name="type"><?php $__currentLoopData = \App\Models\Material::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
    <label class="f">الوحدة<select name="unit"><?php $__currentLoopData = \App\Models\Material::UNITS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option><?php echo e($u); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
    <label class="f">الكمية الحالية<input name="stock" type="number" step="0.01" min="0" value="0"></label>
    <label class="f">سعر الوحدة (ج.م)<input name="cost" type="number" step="0.01" min="0" required></label>
    <label class="f">نبّهني لما تقل عن<input name="min_stock" type="number" step="0.01" min="0" value="0"></label>
    <label class="f">المورد<input name="supplier"></label>
    <label class="f full">ملاحظات<input name="notes"></label>
    <div class="full"><button class="btn">حفظ الخامة</button></div>
  </form></details>

<div class="tabs"><a href="<?php echo e(route('admin.materials')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['on' => ! $type]); ?>">الكل</a><?php $__currentLoopData = \App\Models\Material::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route('admin.materials', ['type' => $k])); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['on' => $type === $k]); ?>"><?php echo e($l); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>

<div class="grid g3">
<?php $__empty_1 = true; $__currentLoopData = $materials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <section class="card" style="margin:0">
    <div class="ch"><h2 style="font-size:1.1rem"><?php echo e($m->name); ?></h2><span class="pill <?php echo e($m->isLow() ? 'bad' : ''); ?>"><?php echo e($m->isLow() ? 'قربت تخلص' : $m->typeLabel()); ?></span></div>
    <div style="font-size:1.9rem;font-weight:700;line-height:1.2" class="<?php echo e($m->isLow() ? 'neg' : ''); ?>"><?php echo e(money($m->stock)); ?> <span style="font-size:1rem;font-weight:400" class="mut"><?php echo e($m->unit); ?></span></div>
    <div class="meter <?php echo e($m->isLow() ? 'r' : 'g'); ?>" style="margin:8px 0"><u style="width:<?php echo e($m->min_stock > 0 ? min(100, $m->stock / ($m->min_stock * 3) * 100) : ($m->stock > 0 ? 100 : 0)); ?>%"></u></div>
    <div class="inline" style="justify-content:space-between"><span class="mut">سعر الوحدة</span><b><?php echo e(money($m->cost)); ?> ج.م</b></div>
    <div class="inline" style="justify-content:space-between"><span class="mut">قيمة الموجود</span><b><?php echo e(money($m->value())); ?> ج.م</b></div>
    <div class="inline" style="justify-content:space-between"><span class="mut">داخلة في</span><b><?php echo e($m->products_count); ?> منتج</b></div>
    <?php if($m->supplier): ?><div class="inline" style="justify-content:space-between"><span class="mut">المورد</span><span><?php echo e($m->supplier); ?></span></div><?php endif; ?>

    <details class="edit"><summary>+ تسجيل شراء كمية</summary>
      <form class="form" method="POST" action="<?php echo e(route('admin.materials.purchase', $m)); ?>" style="margin-top:8px"><?php echo csrf_field(); ?>
        <label class="f">الكمية المشتراة (<?php echo e($m->unit); ?>)<input name="qty" type="number" step="0.01" min="0.01" required></label>
        <label class="f">إجمالي السعر المدفوع (ج.م)<input name="total" type="number" step="0.01" min="0" required></label>
        <label class="f full">ملاحظة<input name="note" placeholder="رقم الفاتورة أو المورد"></label>
        <div class="full"><button class="btn sm">تسجيل الشراء</button><p class="hint">سعر الوحدة بيتحسب بمتوسط السعر القديم والجديد.</p></div>
      </form></details>
    <details class="edit"><summary>تعديل البيانات</summary>
      <form class="form" method="POST" action="<?php echo e(route('admin.materials.update', $m)); ?>" style="margin-top:8px"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <label class="f full">الاسم<input name="name" value="<?php echo e($m->name); ?>" required></label>
        <label class="f">النوع<select name="type"><?php $__currentLoopData = \App\Models\Material::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($m->type === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
        <label class="f">الوحدة<select name="unit"><?php $__currentLoopData = array_unique(array_merge(\App\Models\Material::UNITS, [$m->unit])); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if($m->unit === $u): echo 'selected'; endif; ?>><?php echo e($u); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
        <label class="f">الكمية<input name="stock" type="number" step="0.01" min="0" value="<?php echo e($m->stock + 0); ?>"></label>
        <label class="f">سعر الوحدة<input name="cost" type="number" step="0.01" min="0" value="<?php echo e($m->cost + 0); ?>" required></label>
        <label class="f">حد التنبيه<input name="min_stock" type="number" step="0.01" min="0" value="<?php echo e($m->min_stock + 0); ?>"></label>
        <label class="f">المورد<input name="supplier" value="<?php echo e($m->supplier); ?>"></label>
        <label class="f full">ملاحظات<input name="notes" value="<?php echo e($m->notes); ?>"></label>
        <div class="full inline"><button class="btn sm">حفظ</button></div>
      </form>
      <form method="POST" action="<?php echo e(route('admin.materials.destroy', $m)); ?>" data-confirm="حذف الخامة؟ هتتشال من وصفة المنتجات كمان." style="margin-top:8px"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn sm red">حذف الخامة</button></form>
    </details>
  </section>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <section class="card"><p class="empty">لسه مفيش خامات. ضيف أول خامة من فوق.</p></section><?php endif; ?>
</div>

<section class="card" style="margin-top:18px"><h2>آخر حركات المخزون</h2><div class="tw"><table class="t">
  <thead><tr><th>التاريخ</th><th>الخامة</th><th>النوع</th><th class="num">الكمية</th><th class="num">المبلغ</th><th>ملاحظة</th></tr></thead>
  <?php $__empty_1 = true; $__currentLoopData = $movements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td data-l="التاريخ"><?php echo e($mv->created_at->format('m/d H:i')); ?></td><td class="nm"><?php echo e($mv->material?->name ?? '-'); ?></td><td data-l="النوع"><span class="pill"><?php echo e(\App\Models\StockMovement::KINDS[$mv->kind] ?? $mv->kind); ?></span></td>
    <td class="num <?php echo e($mv->qty < 0 ? 'neg' : 'pos'); ?>" data-l="الكمية"><?php echo e($mv->qty > 0 ? '+' : ''); ?><?php echo e(money($mv->qty)); ?></td><td class="num" data-l="المبلغ"><?php echo e($mv->amount ? money($mv->amount) : '-'); ?></td><td data-l="ملاحظة"><?php echo e($mv->note); ?></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="6" class="empty">لسه مفيش حركات.</td></tr><?php endif; ?>
</table></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/asya-store/resources/views/admin/materials.blade.php ENDPATH**/ ?>