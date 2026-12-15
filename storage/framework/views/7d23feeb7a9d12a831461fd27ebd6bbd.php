<?php $__env->startSection('title','Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<div class="card"><h1>Welcome, <?php echo e(auth()->user()->name); ?></h1><p class="muted">Role: <?php echo e(ucfirst(auth()->user()->role)); ?></p>
<?php if(auth()->user()->role === 'student'): ?>
<h2>Apply for Academic Document</h2>
<form method="POST" action="<?php echo e(route('documents.store')); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?>
<label>Application Type</label>
<select name="application_type" required>
<option value="">Select document type</option>
<?php $__currentLoopData = ['Academic Transcript','Original Certificate','Provisional Certificate','Testimonial','Enrollment Certificate','Migration Certificate','Student ID Card','Character Certificate','Name Correction','Duplicate Certificate','Result Correction']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<option value="<?php echo e($type); ?>" <?php if(old('application_type') === $type): echo 'selected'; endif; ?>><?php echo e($type); ?></option>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</select>
<label>Additional title/details (optional)</label><input name="title" value="<?php echo e(old('title')); ?>" maxlength="160" placeholder="e.g. Transcript for Fall 2026">
<label>Upload supporting file (PDF/JPG/PNG, max 5 MB)</label><input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" required>
<button>Submit Application</button></form>
<?php endif; ?>
</div>
<?php if(auth()->user()->role !== 'student'): ?>
<div class="card"><h2>Overview</h2><p>Waiting for Teacher: <strong><?php echo e(\App\Models\Document::where('status','pending')->count()); ?></strong> · Waiting for Registrar: <strong><?php echo e(\App\Models\Document::where('status','teacher_verified')->count()); ?></strong> <?php if(!is_null($userCount)): ?> · Total users: <strong><?php echo e($userCount); ?></strong><?php endif; ?></p></div>
<?php endif; ?>
<div class="card"><h2><?php echo e(auth()->user()->role === 'student' ? 'My Applications' : 'Submitted Applications'); ?></h2>
<?php if($documents->isEmpty()): ?><p class="muted">No applications found.</p><?php else: ?>
<div style="overflow-x:auto"><table><thead><tr><th>Application</th><th>Student</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr>
<td><?php echo e($doc->application_type ?: $doc->title); ?><br><small><?php echo e($doc->title); ?></small></td><td><?php echo e($doc->user->name ?? '—'); ?></td>
<td><?php echo e(['pending'=>'Waiting for Teacher','teacher_verified'=>'Waiting for Registrar','approved'=>'Approved / Issued','rejected'=>'Rejected'][$doc->status] ?? ucfirst($doc->status)); ?></td>
<td><a class="btn secondary" href="<?php echo e(route('documents.download',$doc)); ?>">View file</a>
<?php if($doc->status === 'approved'): ?><a class="btn" href="<?php echo e(route('certificates.download',$doc)); ?>">Certificate PDF</a> <a href="<?php echo e(route('certificates.verify',$doc->verification_code)); ?>">Verify</a><?php endif; ?>
<?php if(auth()->user()->role === 'teacher' && $doc->status === 'pending'): ?>
<form method="POST" action="<?php echo e(route('documents.review',$doc)); ?>" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="decision" value="teacher_approved"><button>Verify & Forward</button></form>
<form method="POST" action="<?php echo e(route('documents.review',$doc)); ?>" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="decision" value="rejected"><button class="danger">Reject</button></form>
<?php endif; ?>
<?php if(auth()->user()->role === 'admin' && $doc->status === 'teacher_verified'): ?>
<form method="POST" action="<?php echo e(route('documents.review',$doc)); ?>" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="decision" value="approved"><button>Final Approve & Issue</button></form>
<form method="POST" action="<?php echo e(route('documents.review',$doc)); ?>" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="decision" value="rejected"><button class="danger">Reject</button></form>
<?php endif; ?>
</td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody></table></div><?php endif; ?>
</div>
<?php if(auth()->user()->role === 'admin'): ?>
<div class="card"><h2>Recent Activity</h2><div style="overflow-x:auto"><table><tr><th>User</th><th>Event</th><th>Description</th><th>Time</th></tr>
<?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($log->user->name ?? 'Guest'); ?></td><td><?php echo e($log->event); ?></td><td><?php echo e($log->description); ?></td><td><?php echo e($log->created_at); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table></div></div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\EduChainVeriDocs\resources\views/dashboard.blade.php ENDPATH**/ ?>