<?php $__env->startSection('title','Login'); ?>
<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:520px;margin:auto"><h1>Login</h1>
<form method="POST" action="<?php echo e(route('login')); ?>"><?php echo csrf_field(); ?>
<label>Email</label><input type="email" name="email" value="<?php echo e(old('email')); ?>" required autocomplete="username">
<label>Password</label><input type="password" name="password" required autocomplete="current-password">
<button>Continue with OTP</button>
</form><p><a href="<?php echo e(route('password.request')); ?>">Forgot password?</a> · <a href="<?php echo e(route('register')); ?>">Create account</a></p></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\EduChainVeriDocs\resources\views/auth/login.blade.php ENDPATH**/ ?>