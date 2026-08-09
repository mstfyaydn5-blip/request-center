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

<?php $__env->startSection('title','إعدادات الطلبات'); ?>

<div class="container-fluid" style="max-width:900px">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-ticket-perforated text-primary"></i>
                إعدادات الطلبات
            </h2>

            <p class="text-muted mb-0">
                إدارة إعدادات نظام الطلبات وسير العمل.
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
                <i class="bi bi-plus-circle text-success me-2"></i>
                إنشاء الطلبات
            </h5>

            <div class="d-flex justify-content-between align-items-center py-3 border-bottom">

                <div>
                    <div class="fw-semibold">السماح بإنشاء الطلبات</div>
                    <small class="text-muted">
                        جميع الموظفين يستطيعون إنشاء طلب جديد.
                    </small>
                </div>

                <div class="form-check form-switch fs-5">
                    <input class="form-check-input" checked disabled type="checkbox">
                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center py-3">

                <div>
                    <div class="fw-semibold">إرفاق ملفات مع الطلب</div>
                    <small class="text-muted">
                        سيتم دعمها مستقبلاً.
                    </small>
                </div>

                <div class="form-check form-switch fs-5">
                    <input class="form-check-input" disabled type="checkbox">
                </div>

            </div>

        </div>

    </div>

    
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-sliders text-primary me-2"></i>
                الإعدادات الافتراضية
            </h5>

            <div class="row g-4">

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        الأولوية الافتراضية
                    </label>

                    <input class="form-control" value="متوسطة" readonly>

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        الحالة الافتراضية
                    </label>

                    <input class="form-control" value="جديد" readonly>

                </div>

            </div>

        </div>

    </div>

    
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-chat-dots text-info me-2"></i>
                الرسائل داخل الطلب
            </h5>

            <div class="d-flex justify-content-between align-items-center py-3 border-bottom">

                <div>
                    <div class="fw-semibold">
                        السماح بالردود
                    </div>

                    <small class="text-muted">
                        الرد داخل الطلب متاح لجميع الأطراف.
                    </small>

                </div>

                <div class="form-check form-switch fs-5">
                    <input class="form-check-input" checked disabled type="checkbox">
                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center pt-3">

                <div>
                    <div class="fw-semibold">
                        المرفقات داخل المحادثة
                    </div>

                    <small class="text-muted">
                        قريباً.
                    </small>

                </div>

                <div class="form-check form-switch fs-5">
                    <input class="form-check-input" disabled type="checkbox">
                </div>

            </div>

        </div>

    </div>

    
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4 text-center">

            <i class="bi bi-stars fs-1 text-warning"></i>

            <h5 class="fw-bold mt-3">
                ميزات قادمة
            </h5>

            <p class="text-muted mb-0">

                قريباً سيتم إضافة:
                <br>
                • قوالب جاهزة للطلبات
                <br>
                • SLA
                <br>
                • التصعيد التلقائي
                <br>
                • قواعد توزيع الطلبات
                <br>
                • أوقات العمل الرسمية

            </p>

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
<?php endif; ?><?php /**PATH /Users/a/Desktop/request-center_3/resources/views/settings/tickets.blade.php ENDPATH**/ ?>