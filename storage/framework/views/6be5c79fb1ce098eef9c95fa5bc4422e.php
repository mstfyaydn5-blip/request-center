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

<?php $__env->startSection('title','المنطقة الخطرة'); ?>

<div class="container-fluid" style="max-width:900px">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1 d-flex align-items-center gap-2 text-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                المنطقة الخطرة
            </h2>

            <p class="text-muted mb-0">
                العمليات الموجودة هنا لا يمكن التراجع عنها.
            </p>
        </div>

        <a href="<?php echo e(route('settings.security')); ?>"
           class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-right me-1"></i>
            رجوع
        </a>

    </div>

    
    <div class="card border-danger shadow-sm rounded-4">

        <div class="card-header bg-danger text-white">

            <h5 class="mb-0">
                <i class="bi bi-trash3-fill me-2"></i>
                حذف الحساب
            </h5>

        </div>

        <div class="card-body p-4">

            <div class="alert alert-danger">

                <strong>تحذير!</strong>

                حذف الحساب إجراء نهائي، وسيتم حذف جميع بياناتك المرتبطة بالحساب بشكل دائم.

            </div>

            <form method="POST" action="<?php echo e(route('profile.destroy')); ?>">

                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        أدخل كلمة المرور للتأكيد
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control <?php $__errorArgs = ['password','userDeletion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        placeholder="••••••••">

                    <?php $__errorArgs = ['password','userDeletion'];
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

                <button class="btn btn-danger px-4">

                    <i class="bi bi-trash3 me-1"></i>

                    حذف الحساب نهائياً

                </button>

            </form>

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
<?php endif; ?><?php /**PATH /Users/a/Desktop/request-center_3/resources/views/settings/danger.blade.php ENDPATH**/ ?>