<?php $__env->startSection('title', 'Admin | Asya'); ?>
<?php $__env->startSection('robots', 'noindex,nofollow'); ?>
<?php $__env->startSection('content'); ?>

<section class="block pad-top narrow">
  <h2>دخول الإدارة</h2>
  <form method="POST" action="<?php echo e(url('/admin/login')); ?>" class="form">
    <?php echo csrf_field(); ?>
    <input name="username" placeholder="اسم المستخدم" autocomplete="username" required>
    <input type="password" name="password" placeholder="كلمة المرور" required>
    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="err"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <button class="btn">دخول</button>
  </form>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/asya-store/resources/views/admin/login.blade.php ENDPATH**/ ?>