<?php $__env->startSection('title','EduChain VeriDocs'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
<h1>Academic Document & Certificate Verification</h1>
<p class="muted">A secure platform to submit academic documents, review them, issue downloadable certificates and verify authenticity using QR codes.</p>
<a class="btn" href="<?php echo e(route('register')); ?>">Create Student Account</a>
<a class="btn secondary" href="<?php echo e(route('login')); ?>">Sign In</a>
</div>
<div class="card"><h2>How it works</h2><p>Students upload documents → Teachers/Admin review → Approved documents receive a certificate PDF with a QR code → Anyone can scan the QR code to verify the certificate online.</p></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\EduChainVeriDocs\resources\views/welcome.blade.php ENDPATH**/ ?>