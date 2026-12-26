
<article class="card">
  <a href="<?php echo e(l('/product/'.$p->id)); ?>" class="thumb">
    
    <?php if($p->old_price > $p->price): ?><span class="sale">-<?php echo e(round(100 - $p->price / $p->old_price * 100)); ?>%</span><?php endif; ?>
    <?php if($p->imageUrl()): ?><img src="<?php echo e($p->imageUrl()); ?>" alt="<?php echo e($p->title()); ?>" width="600" height="800" loading="lazy"><?php endif; ?>
  </a>
  <h3><a href="<?php echo e(l('/product/'.$p->id)); ?>"><?php echo e($p->title()); ?></a></h3>
  <?php if($p->reviews->where('approved', true)->count()): ?><p class="stars">★ <?php echo e(number_format($p->reviews->where('approved', true)->avg('stars'), 1)); ?> (<?php echo e($p->reviews->where('approved', true)->count()); ?>)</p><?php endif; ?>
  <p class="price"><?php if($p->old_price > $p->price): ?><del><?php echo e(number_format($p->old_price)); ?></del> <?php endif; ?><?php echo e(number_format($p->price)); ?> <?php echo e(__('currency')); ?></p>
  <a class="btn" href="<?php echo e(l('/order/'.$p->id)); ?>" rel="nofollow" target="_blank" rel="noopener"><?php echo e(__('order')); ?></a>
</article>
<?php /**PATH /home/claude/asya-store/resources/views/partials_card.blade.php ENDPATH**/ ?>