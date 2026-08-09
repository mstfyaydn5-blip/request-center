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

<?php $__env->startSection('title','المظهر'); ?>

<div class="container-fluid" style="max-width:900px">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-palette text-primary"></i>
                المظهر
            </h2>

            <p class="text-muted mb-0">
                تخصيص شكل النظام وتجربة الاستخدام.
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

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-moon-stars text-primary me-2"></i>
                        الوضع الليلي
                    </h5>

                    <p class="text-muted mb-0">
                        تشغيل أو إيقاف الوضع الداكن.
                    </p>

                </div>

                <button class="btn btn-primary rounded-pill px-4"
                        id="themeToggle">

                    <i class="bi bi-moon-stars-fill me-1"></i>

                    تبديل الوضع

                </button>

            </div>

        </div>

    </div>

    
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">

                <i class="bi bi-stars text-warning me-2"></i>

                قريباً

            </h5>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="border rounded-4 p-4 text-center">

                        <i class="bi bi-palette2 fs-2 text-primary"></i>

                        <h6 class="mt-3 fw-bold">
                            ألوان النظام
                        </h6>

                        <small class="text-muted">
                            قريباً
                        </small>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="border rounded-4 p-4 text-center">

                        <i class="bi bi-display fs-2 text-success"></i>

                        <h6 class="mt-3 fw-bold">
                            مظهر الواجهة
                        </h6>

                        <small class="text-muted">
                            قريباً
                        </small>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="border rounded-4 p-4 text-center">

                        <i class="bi bi-brightness-high fs-2 text-warning"></i>

                        <h6 class="mt-3 fw-bold">
                            إعدادات النظام
                        </h6>

                        <small class="text-muted">
                            قريباً
                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

document.getElementById('themeToggle').addEventListener('click', function () {

    document.getElementById('darkModeToggle').click();

});

</script>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH /Users/a/Desktop/request-center_3/resources/views/settings/appearance.blade.php ENDPATH**/ ?>