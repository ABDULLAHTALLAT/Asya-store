<?php $__env->startSection('title', 'حاسبة التسعير'); ?>
<?php $__env->startSection('body'); ?>
<div class="pagehead"><div><h1>حاسبة التسعير</h1><p class="sub">جرّب أرقام من غير ما تحفظ حاجة: تكلفة القطعة، السعر المناسب، الربح، ونقطة التعادل.</p></div></div>
<div class="cols">
  <form id="pricecalc" class="card" onsubmit="return false">
    <h2>تكلفة القطعة</h2>
    <div class="form">
      <label class="f">أمتار القماش في القطعة<input name="meters" type="number" step="0.01" min="0" value="3.5"></label>
      <label class="f">سعر المتر (ج.م)<input name="meter_price" type="number" step="0.01" min="0" value="120"></label>
      <label class="f">هدر القماش %<input name="waste" type="number" step="1" min="0" value="5"></label>
      <label class="f">إكسسوارات (دانتيل، سوست، أزرار)<input name="accessories" type="number" step="0.01" min="0" value="25"></label>
      <label class="f">مصنعية<input name="labor" type="number" step="0.01" min="0" value="80"></label>
      <label class="f">تغليف<input name="packaging" type="number" step="0.01" min="0" value="15"></label>
      <label class="f">شحن على القطعة<input name="shipping" type="number" step="0.01" min="0" value="0"></label>
      <label class="f">إعلان على القطعة<input name="ads" type="number" step="0.01" min="0" value="30"></label>
    </div>
    <?php if($materials->where('type', 'fabric')->count()): ?>
      <p class="hint" style="margin-top:10px">سعر المتر من مخزونك:
      <?php $__currentLoopData = $materials->where('type', 'fabric'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button type="button" class="btn sm line" data-fill="<?php echo e($m->cost + 0); ?>" style="margin:2px"><?php echo e($m->name); ?> (<?php echo e(money($m->cost)); ?>)</button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></p><?php endif; ?>
    <h2 style="margin-top:22px">التسعير</h2>
    <div class="form">
      <label class="f">هامش الربح المطلوب %<input name="margin" type="number" step="1" min="0" max="95" value="40"></label>
      <label class="f">سعر البيع اللي ناوي عليه (اختياري)<input name="sell" type="number" step="0.01" min="0" placeholder="سيبه فاضي لاستخدام المقترح"></label>
      <label class="f">مصروفات ثابتة في الشهر<input name="fixed" type="number" step="0.01" min="0" value="<?php echo e(round($monthlyExpenses)); ?>"></label>
      <label class="f">عايز تعمل كام قطعة<input name="batch" type="number" min="1" value="20"></label>
    </div>
  </form>
  <aside style="position:sticky;top:64px">
    <section class="card preview"><h2>النتيجة</h2>
      <div class="ln"><span>تكلفة القماش (بالهدر)</span><b id="c-fabric">0</b></div>
      <div class="ln"><span>إجمالي تكلفة القطعة</span><b id="c-cost">0</b></div>
      <div class="ln"><span>السعر المقترح للهامش ده</span><b id="c-price">0</b></div>
      <div class="ln"><span>مقرّب لأقرب 5 جنيه</span><b id="c-round">0</b></div>
      <div class="ln big"><span>ربح القطعة</span><b id="c-profit">0</b></div>
      <div class="ln"><span>هامش الربح</span><b id="c-margin">-</b></div>
      <div class="ln"><span>نسبة الربح على التكلفة</span><b id="c-markup">-</b></div>
      <div class="ln"><span>نقطة التعادل (للمصروفات الثابتة)</span><b id="c-even">-</b></div>
    </section>
    <section class="card preview"><h2>الدفعة كلها</h2>
      <div class="ln"><span>تكلفة الإنتاج</span><b id="c-batch-cost">0</b></div>
      <div class="ln"><span>الإيراد المتوقع</span><b id="c-batch-rev">0</b></div>
      <div class="ln big"><span>الربح المتوقع</span><b id="c-batch-profit">0</b></div>
    </section>
  </aside>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/asya-store/resources/views/admin/calculator.blade.php ENDPATH**/ ?>