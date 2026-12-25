<?php $__env->startSection('title', $product->title().' | Asya'); ?>
<?php $__env->startSection('desc', \Illuminate\Support\Str::limit($product->title().' - '.($product->about() ?: __('meta_shop')), 155)); ?>
<?php $__env->startSection('og_type', 'product'); ?>
<?php if($product->imageUrl()): ?><?php $__env->startSection('og_image', $product->imageUrl()); ?><?php endif; ?>

<?php $__env->startPush('head'); ?>
<script type="application/ld+json"><?php echo json_encode([
  '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org', '@type' => 'Product', 'name' => $product->title(),
  'description' => $product->about(), 'image' => $product->imageUrl(), 'brand' => ['@type' => 'Brand', 'name' => 'Asya'],
  'offers' => ['@type' => 'Offer', 'priceCurrency' => 'EGP', 'price' => (string) $product->price, 'availability' => 'https://schema.org/InStock', 'url' => url()->current()],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG); ?></script>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<?php ($ar = app()->getLocale() === 'ar'); ?>
<?php ($reviews = $product->reviews->where('approved', true)); ?>
<?php ($photos = collect([$product->imageUrl()])->merge($product->images->map->url())->filter()->values()); ?>
<div class="p-banner"><h1><?php echo e($product->title()); ?></h1><p><a href="<?php echo e(l()); ?>"><?php echo e(__('home')); ?></a> / <a href="<?php echo e(l('/shop')); ?>"><?php echo e(__('shop')); ?></a> / <?php echo e($product->title()); ?></p></div>
<section class="block p-top">
  <div class="p-gallery">
    <div class="p-thumbs"><?php $__currentLoopData = $photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button type="button" data-i="<?php echo e($loop->index); ?>"><img src="<?php echo e($url); ?>" alt=""></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
    <button type="button" class="p-main" data-i="0">
      <?php if($product->old_price > $product->price): ?><span class="sale">-<?php echo e(round(100 - $product->price / $product->old_price * 100)); ?>%</span><?php endif; ?>
      <img src="<?php echo e($photos->first()); ?>" alt="<?php echo e($product->title()); ?>" fetchpriority="high">
    </button>
  </div>
  <div>
    <h2 class="p-name"><?php echo e($product->title()); ?></h2>
    <p class="p-price"><?php if($product->old_price > $product->price): ?><del><?php echo e(number_format($product->old_price)); ?> <?php echo e(__('currency')); ?></del><?php endif; ?> <b><?php echo e(number_format($product->price)); ?> <?php echo e(__('currency')); ?></b></p>
    
    <form class="p-buy" action="<?php echo e(l('/order/'.$product->id)); ?>" target="_blank">
      <div class="p-qty"><button type="button" data-step="-1" aria-label="-">−</button><input type="number" name="qty" value="1" min="1" max="10" aria-label="qty"><button type="button" data-step="1" aria-label="+">+</button></div>
      <button class="btn"><?php echo e(__('order')); ?></button>
    </form>
    
    <a class="p-wide" href="<?php echo e($product->whatsappUrl()); ?>" target="_blank" rel="noopener"><?php echo e($ar ? 'اسألي عن المنتج على واتساب' : 'Ask about it on WhatsApp'); ?></a>
    <p class="p-cat"><?php echo e($ar ? 'القسم: إسدالات' : 'Category: Isdals'); ?></p>
    
    <?php ($u = urlencode(url()->current())); ?>
    <p class="p-share"><?php $__currentLoopData = ['f' => "https://www.facebook.com/sharer/sharer.php?u=$u", '𝕏' => "https://twitter.com/intent/tweet?url=$u", 'in' => "https://www.linkedin.com/sharing/share-offsite/?url=$u", '➤' => "https://t.me/share/url?url=$u", '✆' => "https://wa.me/?text=$u"]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $icon => $href): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e($href); ?>" target="_blank" rel="noopener"><?php echo e($icon); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></p>
  </div>
</section>
<section class="p-tabs">
  <input type="radio" name="tab" id="t1" checked><label for="t1"><?php echo e($ar ? 'الوصف' : 'Description'); ?></label>
  <input type="radio" name="tab" id="t2"><label for="t2"><?php echo e($ar ? 'معلومات إضافية' : 'Additional information'); ?></label>
  <input type="radio" name="tab" id="t3" <?php if(session('ok') || $errors->any()): echo 'checked'; endif; ?>><label for="t3"><?php echo e($ar ? 'التقييمات' : 'Reviews'); ?> (<?php echo e($reviews->count()); ?>)</label>
  <div class="pane"><?php echo e($product->about()); ?></div>
  <div class="pane"><table class="specs-table"><?php $__currentLoopData = [($ar ? 'الخامة' : 'Fabric') => $product->fabric, ($ar ? 'المقاسات' : 'Sizes') => $product->sizes, ($ar ? 'الألوان' : 'Colors') => $product->colors]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if($value): ?><tr><th><?php echo e($label); ?></th><td><?php echo e($value); ?></td></tr><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></table></div>
  <div class="pane"><?php echo $__env->make('partials_details', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
</section>
<?php if($related->count()): ?><section class="block"><h2><?php echo e($ar ? 'منتجات مشابهة' : 'Related products'); ?></h2><div class="p-slider"><button type="button" data-slide="-1" aria-label="prev">←</button><div class="p-track" dir="ltr"><?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php echo $__env->make('partials_card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><button type="button" data-slide="1" aria-label="next">→</button></div></section><?php endif; ?>
<dialog id="box"><button type="button" data-go="close">✕</button><img alt=""><button type="button" data-go="-1">‹</button><button type="button" data-go="1">›</button><div class="box-strip"><?php $__currentLoopData = $photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><img src="<?php echo e($url); ?>" alt=""><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></dialog>
<script src="<?php echo e(asset('js/product.js')); ?>?v=2" defer></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/asya-store/resources/views/product.blade.php ENDPATH**/ ?>