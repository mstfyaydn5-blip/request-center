<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

<?php $__env->startSection('title','الأمان'); ?>

<div class="container-fluid" style="max-width:900px">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-shield-lock text-primary"></i>
                الأمان
            </h2>

            <p class="text-muted mb-0">
                إدارة كلمة المرور وإعدادات حماية الحساب.
            </p>
        </div>

        <a href="<?php echo e(route('settings.index')); ?>"
           class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-right me-1"></i>
            رجوع للإعدادات
        </a>

    </div>

    
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-key-fill text-primary me-2"></i>
                تغيير كلمة المرور
            </h5>

            <form method="POST" action="<?php echo e(route('password.update')); ?>">

                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="row g-4">

                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            كلمة المرور الحالية
                        </label>

                        <input
                            type="password"
                            name="current_password"
                            class="form-control <?php $__errorArgs = ['current_password','updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">

                        <?php $__errorArgs = ['current_password','updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback">
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            كلمة المرور الجديدة
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control <?php $__errorArgs = ['password','updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">

                        <?php $__errorArgs = ['password','updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback">
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            تأكيد كلمة المرور
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control">

                    </div>

                </div>

                <div class="mt-4 d-flex align-items-center gap-3">

                    <button class="btn btn-primary px-4">

                        <i class="bi bi-check-circle me-1"></i>

                        حفظ التغييرات

                    </button>

                    <?php if(session('status') === 'password-updated'): ?>

                        <span class="text-success fw-semibold">

                            <i class="bi bi-check-circle-fill"></i>

                            تم تحديث كلمة المرور بنجاح.

                        </span>

                    <?php endif; ?>

                </div>

            </form>

        </div>

    </div>

    
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">

                <i class="bi bi-shield-check text-success me-2"></i>

                حالة الأمان

            </h5>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="border rounded-4 p-4 text-center h-100">

                        <i class="bi bi-envelope-check-fill text-success fs-2"></i>

                        <h6 class="fw-bold mt-3">
                            البريد الإلكتروني
                        </h6>

                        <span class="badge bg-success">

                            <?php echo e(auth()->user()->email_verified_at ? 'موثق' : 'غير موثق'); ?>


                        </span>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="border rounded-4 p-4 text-center h-100">

                        <i class="bi bi-lock-fill text-primary fs-2"></i>

                        <h6 class="fw-bold mt-3">
                            كلمة المرور
                        </h6>

                        <span class="badge bg-primary">

                            محمية

                        </span>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="border rounded-4 p-4 text-center h-100">

                        <i class="bi bi-laptop text-warning fs-2"></i>

                        <h6 class="fw-bold mt-3">
                            الأجهزة
                        </h6>

                        <span class="badge bg-warning text-dark">

                            قريباً

                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

    
    <div class="card border-danger shadow-sm rounded-4">

        <div class="card-header bg-danger text-white">

            <h5 class="mb-0">

                <i class="bi bi-exclamation-triangle-fill me-2"></i>

                المنطقة الخطرة

            </h5>

        </div>

        <div class="card-body p-4">

            <div class="alert alert-danger">

                <i class="bi bi-exclamation-circle-fill me-2"></i>

                العمليات الموجودة هنا لا يمكن التراجع عنها، يرجى استخدامها بحذر.

            </div>

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h6 class="fw-bold mb-1">

                        حذف الحساب وإدارة العمليات الحساسة

                    </h6>

                    <p class="text-muted mb-0">

                        تحتوي هذه الصفحة على حذف الحساب وإعادة ضبط الإعدادات وتسجيل الخروج من جميع الأجهزة.

                    </p>

                </div>

                <a href="<?php echo e(route('settings.danger')); ?>"
                   class="btn btn-danger rounded-pill px-4">

                    <i class="bi bi-arrow-left-circle me-2"></i>

                    دخول  

                </a>

            </div>

        </div>

    </div>

</div>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH /Users/a/Desktop/request-center_3/resources/views/settings/security.blade.php ENDPATH**/ ?>