<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
<?php $__currentLoopData = ['ar', 'en']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <url>
    <loc><?php echo e(url('/'.$loc.$path)); ?></loc>
    <?php $__currentLoopData = ['ar', 'en']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><xhtml:link rel="alternate" hreflang="<?php echo e($alt); ?>" href="<?php echo e(url('/'.$alt.$path)); ?>"/><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </url>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <url>
    <loc><?php echo e(url('/'.$loc.'/product/'.$pr->id)); ?></loc>
    <lastmod><?php echo e($pr->updated_at->toAtomString()); ?></lastmod>
    <?php $__currentLoopData = ['ar', 'en']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><xhtml:link rel="alternate" hreflang="<?php echo e($alt); ?>" href="<?php echo e(url('/'.$alt.'/product/'.$pr->id)); ?>"/><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </url>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</urlset>
<?php /**PATH /home/claude/asya-store/resources/views/sitemap.blade.php ENDPATH**/ ?>