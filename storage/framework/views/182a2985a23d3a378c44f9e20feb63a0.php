
<?php
  $W = 720; $H = 250; $top = 14; $bot = 30; $ph = $H - $top - $bot;
  $max = max(1, collect($months)->max('revenue'));
  $min = min(0, collect($months)->min('net'));
  $y = fn ($v) => round($top + ($max - $v) / ($max - $min) * $ph, 1);
  $slot = $W / count($months); $bw = $slot * .5;
  $pts = [];
?>
<svg class="chart" viewBox="0 0 <?php echo e($W); ?> <?php echo e($H); ?>" role="img" aria-label="الإيراد وصافي الربح لآخر 12 شهر">
  <?php $__currentLoopData = [0, .5, 1]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php ($gy = round($top + $g * $ph, 1)); ?><line x1="0" x2="<?php echo e($W); ?>" y1="<?php echo e($gy); ?>" y2="<?php echo e($gy); ?>" stroke="#eee3d3" stroke-width="1"/><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <line x1="0" x2="<?php echo e($W); ?>" y1="<?php echo e($y(0)); ?>" y2="<?php echo e($y(0)); ?>" stroke="#bda98f" stroke-width="1.3"/>
  <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php ($x = $i * $slot + ($slot - $bw) / 2); ?>
    <?php ($cx = $i * $slot + $slot / 2); ?>
    <?php ($pts[] = $cx.','.$y($m['net'])); ?>
    <rect x="<?php echo e($x); ?>" y="<?php echo e($y($m['revenue'])); ?>" width="<?php echo e($bw); ?>" height="<?php echo e(max(0, $y(0) - $y($m['revenue']))); ?>" rx="4" fill="#c9a96e"><title><?php echo e($m['label']); ?>: إيراد <?php echo e(money($m['revenue'])); ?></title></rect>
    <text x="<?php echo e($cx); ?>" y="<?php echo e($H - 10); ?>" text-anchor="middle"><?php echo e(substr($m['label'], 5)); ?></text>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <polyline points="<?php echo e(implode(' ', $pts)); ?>" fill="none" stroke="#7a0c1e" stroke-width="2.5" stroke-linejoin="round"/>
  <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><circle cx="<?php echo e($i * $slot + $slot / 2); ?>" cy="<?php echo e($y($m['net'])); ?>" r="4" fill="<?php echo e($m['net'] < 0 ? '#b3261e' : '#7a0c1e'); ?>"><title><?php echo e($m['label']); ?>: صافي ربح <?php echo e(money($m['net'])); ?></title></circle><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</svg>
<div class="legend"><span><i style="background:#c9a96e"></i>الإيراد</span><span><i style="background:#7a0c1e"></i>صافي الربح</span></div>
<?php /**PATH /home/claude/asya-store/resources/views/admin/_chart.blade.php ENDPATH**/ ?>