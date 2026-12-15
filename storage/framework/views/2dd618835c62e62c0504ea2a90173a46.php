<?php $__env->startSection('title','OTP Verification'); ?>
<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:520px;margin:auto"><h1>OTP Verification</h1><p>Enter the 6-digit code sent to your email. In local mode, find it in <code>storage/logs/laravel.log</code>.</p>
<form method="POST" action="<?php echo e(route('otp.verify')); ?>"><?php echo csrf_field(); ?>
<label>6-digit OTP</label><input name="otp" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required>
<button>Verify & Continue</button></form></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\EduChainVeriDocs\resources\views/auth/otp.blade.php ENDPATH**/ ?>