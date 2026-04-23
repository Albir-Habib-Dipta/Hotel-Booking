<?php $__env->startSection('title', 'Login - LuxStay Hotel'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .auth-wrapper {
        min-height: calc(100vh - 200px);
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #1a3c5e 0%, #2d6a9f 100%);
        padding: 40px 0;
    }
    .auth-card { border-radius: 16px; overflow: hidden; max-width: 440px; width: 100%; }
    .auth-header {
        background: var(--primary);
        color: white;
        padding: 2rem;
        text-align: center;
    }
    .auth-header i { font-size: 2.5rem; color: var(--accent); margin-bottom: .5rem; }
    .auth-body { padding: 2rem; }
    .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 .2rem rgba(201,168,76,.25); }
    .btn-login { background: var(--primary); color: white; font-weight: 600; padding: .75rem; }
    .btn-login:hover { background: #132d48; color: white; }
    .divider { position: relative; text-align: center; margin: 1.2rem 0; }
    .divider::before, .divider::after { content: ''; position: absolute; top: 50%; width: 45%; height: 1px; background: #dee2e6; }
    .divider::before { left: 0; }
    .divider::after  { right: 0; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card auth-card shadow-lg">
                    <div class="auth-header">
                        <div><i class="fas fa-hotel"></i></div>
                        <h4 class="mb-0 fw-bold">Welcome Back</h4>
                        <p class="small mb-0 mt-1" style="opacity:.75">Sign in to your LuxStay account</p>
                    </div>
                    <div class="auth-body">

                        
                        <?php if($errors->any()): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php echo e($error); ?><br>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>

                        <form action="/login" method="POST">
                            <?php echo csrf_field(); ?>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           value="<?php echo e(old('email')); ?>" placeholder="you@example.com" required autofocus>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           placeholder="••••••••" required>
                                </div>
                            </div>

                            <div class="mb-4 d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label small" for="remember">Remember me</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-login w-100 mb-3">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </button>

                            <div class="divider"><span class="bg-white px-2 text-muted small">New here?</span></div>

                            <div class="text-center mt-3">
                                <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-user-plus me-2"></i>Create an Account
                                </a>
                            </div>
                        </form>

                        
                        <div class="mt-4 p-3 rounded" style="background:#f8f9fa; font-size:.82rem;">
                            <p class="mb-1 fw-semibold text-muted">Demo Credentials:</p>
                            <p class="mb-0">Guest: <code>guest@hotel.com</code> / <code>password</code></p>
                            <p class="mb-0">Admin: <code>admin@hotel.com</code> / <code>password</code></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Hotel_Management_Upgraded\Hotel_Management_Upgraded\resources\views/auth/login.blade.php ENDPATH**/ ?>