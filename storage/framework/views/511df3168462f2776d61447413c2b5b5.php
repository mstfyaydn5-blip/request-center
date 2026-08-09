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

<?php $__env->startSection('title','النظام'); ?>

<div class="container-fluid" style="max-width:900px">

    <?php if(session('success')): ?>
        <div class="alert alert-success rounded-4 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('settings.system.update')); ?>">
        <?php echo csrf_field(); ?>

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold mb-1 d-flex align-items-center gap-2">
                    <i class="bi bi-cpu text-primary"></i>
                    إدارة النظام
                </h2>

                <p class="text-muted mb-0">
                    تعديل الإعدادات العامة الخاصة بالنظام.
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

                    الإعدادات العامة

                </h5>

                <div class="row g-4">

                <div class="col-md-6">

    <label class="form-label fw-semibold">
        اسم النظام
    </label>

    <input
        type="text"
        name="system_name"
        class="form-control"
        value="<?php echo e(old('system_name', $settings['system_name'])); ?>">

</div>

<div class="col-md-6">

    <label class="form-label fw-semibold">
        بريد النظام
    </label>

    <input
        type="email"
        name="system_email"
        class="form-control"
        value="<?php echo e(old('system_email', $settings['system_email'])); ?>">

</div>

<div class="col-md-6">

    <label class="form-label fw-semibold">
        المنطقة الزمنية
    </label>

    <select
        name="timezone"
        class="form-select">

        <option value="Asia/Baghdad"
            <?php echo e($settings['timezone'] == 'Asia/Baghdad' ? 'selected' : ''); ?>>
            بغداد
        </option>

        <option value="Asia/Riyadh"
            <?php echo e($settings['timezone'] == 'Asia/Riyadh' ? 'selected' : ''); ?>>
            الرياض
        </option>

        <option value="UTC"
            <?php echo e($settings['timezone'] == 'UTC' ? 'selected' : ''); ?>>
            UTC
        </option>

    </select>

</div>

<div class="col-md-6">

    <label class="form-label fw-semibold">
        لغة النظام
    </label>

    <select
        name="language"
        class="form-select">

        <option value="ar"
            <?php echo e($settings['language'] == 'ar' ? 'selected' : ''); ?>>
            العربية
        </option>

        <option value="en"
            <?php echo e($settings['language'] == 'en' ? 'selected' : ''); ?>>
            English
        </option>

    </select>

</div>

<div class="col-md-6">

    <label class="form-label fw-semibold">
        عدد الطلبات بكل صفحة
    </label>

    <input
        type="number"
        name="tickets_per_page"
        min="5"
        max="100"
        class="form-control"
        value="<?php echo e(old('tickets_per_page', $settings['tickets_per_page'])); ?>">

</div>

<div class="col-md-6">

    <label class="form-label fw-semibold">
        الأولوية الافتراضية
    </label>

    <select
        name="default_priority"
        class="form-select">

        <option value="low" <?php echo e($settings['default_priority'] == 'low' ? 'selected' : ''); ?>>
            منخفضة
        </option>

        <option value="medium" <?php echo e($settings['default_priority'] == 'medium' ? 'selected' : ''); ?>>
            متوسطة
        </option>

        <option value="high" <?php echo e($settings['default_priority'] == 'high' ? 'selected' : ''); ?>>
            عالية
        </option>

        <option value="urgent" <?php echo e($settings['default_priority'] == 'urgent' ? 'selected' : ''); ?>>
            عاجلة
        </option>

    </select>

</div>

<div class="col-12">

    <div class="form-check form-switch mt-2">

        <input
            class="form-check-input"
            type="checkbox"
            id="mail_notifications"
            name="mail_notifications"
            value="1"
            <?php echo e($settings['mail_notifications'] ? 'checked' : ''); ?>>

        <label
            class="form-check-label fw-semibold"
            for="mail_notifications">

            تفعيل إشعارات البريد الإلكتروني

        </label>

    </div>

</div>

                </div>

            </div>

        </div>

        
        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-info-circle text-primary me-2"></i>
                    معلومات النظام
                </h5>

                <div class="row g-4">

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            الإصدار
                        </label>

                        <input
                            class="form-control"
                            value="v1.0.0"
                            readonly>

                    </div>

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Laravel
                        </label>

                        <input
                            class="form-control"
                            value="<?php echo e(app()->version()); ?>"
                            readonly>

                    </div>

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            PHP
                        </label>

                        <input
                            class="form-control"
                            value="<?php echo e(PHP_VERSION); ?>"
                            readonly>

                    </div>

                </div>

            </div>

        </div>

        
        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-activity text-success me-2"></i>
                    حالة النظام
                </h5>

                <div class="row g-3">

                    <div class="col-md-4">

                        <div class="border rounded-4 p-4 text-center h-100">

                            <i class="bi bi-check-circle-fill text-success fs-1"></i>

                            <h6 class="fw-bold mt-3">
                                النظام
                            </h6>

                            <span class="badge bg-success">
                                يعمل
                            </span>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="border rounded-4 p-4 text-center h-100">

                            <i class="bi bi-database-fill text-primary fs-1"></i>

                            <h6 class="fw-bold mt-3">
                                قاعدة البيانات
                            </h6>

                            <span class="badge bg-primary">
                                متصلة
                            </span>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="border rounded-4 p-4 text-center h-100">

                            <i class="bi bi-shield-check text-warning fs-1"></i>

                            <h6 class="fw-bold mt-3">
                                الأمان
                            </h6>

                            <span class="badge bg-warning text-dark">
                                جيد
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        
        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-tools me-2"></i>
                    معلومات إضافية
                </h5>

                <table class="table align-middle mb-0">

                    <tbody>

                        <tr>
                            <td class="fw-semibold">بيئة التشغيل</td>
                            <td><?php echo e(app()->environment()); ?></td>
                        </tr>

                        <tr>
                            <td class="fw-semibold">المنطقة الزمنية الحالية</td>
                            <td><?php echo e($settings['timezone']); ?></td>
                        </tr>

                        <tr>
                            <td class="fw-semibold">لغة النظام</td>
                            <td><?php echo e(strtoupper($settings['language'])); ?></td>
                        </tr>

                        <tr>
                            <td class="fw-semibold">آخر تحديث</td>
                            <td><?php echo e(now()->format('Y-m-d H:i')); ?></td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

        <div class="d-flex justify-content-end gap-2">

            <a href="<?php echo e(route('settings.index')); ?>"
               class="btn btn-light border rounded-pill px-4">

                إلغاء

            </a>

            <button
                type="submit"
                class="btn btn-primary rounded-pill px-5">

                <i class="bi bi-check-circle me-2"></i>

                حفظ الإعدادات

            </button>

        </div>

    </form>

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
<?php endif; ?><?php /**PATH /Users/a/Desktop/request-center_3/resources/views/settings/system.blade.php ENDPATH**/ ?>