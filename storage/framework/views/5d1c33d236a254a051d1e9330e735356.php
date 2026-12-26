<?php ($ar = app()->getLocale() === 'ar'); ?>
<?php ($reviews = $product->reviews->where('approved', true)); ?>
  <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><p><b><?php echo e($r->name); ?></b> <span class="stars"><?php echo e(str_repeat('★', $r->stars)); ?><?php echo e(str_repeat('☆', 5 - $r->stars)); ?></span><br><?php echo e($r->comment); ?></p>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p><?php echo e($ar ? 'كوني أول من يقيم المنتج.' : 'Be the first to review.'); ?></p>
  <?php endif; ?>
  <?php if(session('ok')): ?><p class="ok"><?php echo e(session('ok')); ?></p><?php endif; ?>
  <form class="form" method="POST" action="<?php echo e(l('/product/'.$product->id.'/review')); ?>"><?php echo csrf_field(); ?>
    <input name="name" placeholder="<?php echo e($ar ? 'الاسم' : 'Name'); ?>" required maxlength="60">
    <select name="stars"><?php for($i = 5; $i >= 1; $i--): ?><option value="<?php echo e($i); ?>"><?php echo e(str_repeat('★', $i)); ?></option><?php endfor; ?></select>
    <textarea name="comment" maxlength="500" placeholder="<?php echo e($ar ? 'رأيك' : 'Your review'); ?>"></textarea>
    <button class="btn"><?php echo e($ar ? 'إرسال التقييم' : 'Send review'); ?></button>
  </form>
<?php /**PATH /home/claude/asya-store/resources/views/partials_details.blade.php ENDPATH**/ ?>