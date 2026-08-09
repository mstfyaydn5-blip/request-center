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

<?php $__env->startSection('title','الإشعارات'); ?>

<div class="container-fluid" style="max-width:900px">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-bell text-primary"></i>
                الإشعارات
            </h2>

            <p class="text-muted mb-0">
                تحكم بطريقة استلام الإشعارات داخل النظام.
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
                <i class="bi bi-sliders text-primary me-2"></i>
                إعدادات الإشعارات
            </h5>

            <div class="d-flex justify-content-between align-items-center py-3 border-bottom">

                <div>
                    <div class="fw-semibold">
                        إشعارات الطلبات الجديدة
                    </div>

                    <small class="text-muted">
                        إشعار عند إنشاء طلب جديد.
                    </small>
                </div>

                <div class="form-check form-switch fs-5">

                    <input class="form-check-input"
                           type="checkbox"
                           checked
                           disabled>

                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center py-3 border-bottom">

                <div>
                    <div class="fw-semibold">
                        تحديثات حالة الطلب
                    </div>

                    <small class="text-muted">
                        إشعار عند تغيير حالة الطلب.
                    </small>
                </div>

                <div class="form-check form-switch fs-5">

                    <input class="form-check-input"
                           type="checkbox"
                           checked
                           disabled>

                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center py-3 border-bottom">

                <div>
                    <div class="fw-semibold">
                        الرسائل الجديدة
                    </div>

                    <small class="text-muted">
                        إشعار عند وصول رسالة داخل الطلب.
                    </small>
                </div>

                <div class="form-check form-switch fs-5">

                    <input class="form-check-input"
                           type="checkbox"
                           checked
                           disabled>

                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center pt-3">

                <div>
                    <div class="fw-semibold">
                        إشعارات البريد الإلكتروني
                    </div>

                    <small class="text-muted">
                        سيتم دعمها في إصدار قادم.
                    </small>
                </div>

                <div class="form-check form-switch fs-5">

                    <input class="form-check-input"
                           type="checkbox"
                           disabled>

                </div>

            </div>

        </div>

    </div>

    
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-info-circle text-info me-2"></i>
                معلومات
            </h5>

            <div class="alert alert-light border rounded-3 mb-0">

                <i class="bi bi-bell-fill text-warning me-2"></i>

                يتم عرض الإشعارات الحالية من خلال أيقونة الجرس الموجودة في الشريط العلوي.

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
<?php endif; ?><?php /**PATH /Users/a/Desktop/request-center_3/resources/views/settings/notifications.blade.php ENDPATH**/ ?>