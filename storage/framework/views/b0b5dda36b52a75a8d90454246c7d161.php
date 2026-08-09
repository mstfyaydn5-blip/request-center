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

<?php $__env->startSection('title','إدارة النظام'); ?>

<div class="container-fluid" style="max-width:1400px">

<div class="d-flex justify-content-between align-items-center mb-5">

    <div>

        <h1 class="fw-bold d-flex align-items-center gap-3">

            <div class="rounded-4 bg-danger bg-opacity-10 p-3">

                <i class="bi bi-cpu-fill text-danger fs-2"></i>

            </div>

            إدارة النظام

        </h1>

        <p class="text-muted mb-0">

            أدوات خاصة بمسؤول النظام لإدارة التطبيق.

        </p>

    </div>

    <a href="<?php echo e(route('settings.index')); ?>"
       class="btn btn-outline-secondary rounded-pill px-4">

        <i class="bi bi-arrow-right me-2"></i>

        رجوع للإعدادات

    </a>

</div>

<?php if(session('success')): ?>

    <div class="alert alert-success rounded-4 mb-4">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?php echo e(session('success')); ?>

    </div>

<?php endif; ?>

<?php if(session('error')): ?>

    <div class="alert alert-danger rounded-4 mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?php echo e(session('error')); ?>

    </div>

<?php endif; ?>

<?php if($isDownForMaintenance): ?>

    <div class="alert alert-warning rounded-4 mb-4 d-flex align-items-center gap-2">
        <i class="bi bi-cone-striped fs-5"></i>
        <div>
            <strong>التطبيق حالياً في وضع الصيانة.</strong>
            المستخدمون العاديون لا يستطيعون الوصول للنظام حالياً.
        </div>
    </div>

<?php endif; ?>

<div class="row g-4 mb-5">

    <div class="col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <small class="text-muted">
                            المستخدمون
                        </small>

                        <h2 class="fw-bold mt-2">
                            <?php echo e(\App\Models\User::count()); ?>

                        </h2>

                        <span class="badge bg-primary">
                            إجمالي المستخدمين
                        </span>

                    </div>

                    <div class="rounded-4 bg-primary bg-opacity-10 p-3">

                        <i class="bi bi-people-fill text-primary fs-2"></i>

                    </div>

                </div>

                <hr>

                <a href="<?php echo e(route('users.index')); ?>"
                   class="btn btn-primary w-100 rounded-pill">

                    إدارة المستخدمين

                </a>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <small class="text-muted">
                            الأقسام
                        </small>

                        <h2 class="fw-bold mt-2">
                            <?php echo e(\App\Models\Department::count()); ?>

                        </h2>

                        <span class="badge bg-success">
                            الأقسام الحالية
                        </span>

                    </div>

                    <div class="rounded-4 bg-success bg-opacity-10 p-3">

                        <i class="bi bi-diagram-3-fill text-success fs-2"></i>

                    </div>

                </div>

                <hr>

                <a href="<?php echo e(route('departments.index')); ?>"
                   class="btn btn-success w-100 rounded-pill">

                    إدارة الأقسام

                </a>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <small class="text-muted">
                            الطلبات
                        </small>

                        <h2 class="fw-bold mt-2">
                            <?php echo e(\App\Models\Ticket::count()); ?>

                        </h2>

                        <span class="badge bg-warning text-dark">
                            جميع الطلبات
                        </span>

                    </div>

                    <div class="rounded-4 bg-warning bg-opacity-10 p-3">

                        <i class="bi bi-ticket-perforated-fill text-warning fs-2"></i>

                    </div>

                </div>

                <hr>

                <a href="<?php echo e(route('tickets.index')); ?>"
                   class="btn btn-warning w-100 rounded-pill">

                    عرض الطلبات

                </a>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <small class="text-muted">
                            التقارير
                        </small>

                        <h2 class="fw-bold mt-2">
                            <?php echo e(now()->format('Y')); ?>

                        </h2>

                        <span class="badge bg-danger">
                            إحصائيات النظام
                        </span>

                    </div>

                    <div class="rounded-4 bg-danger bg-opacity-10 p-3">

                        <i class="bi bi-bar-chart-fill text-danger fs-2"></i>

                    </div>

                </div>

                <hr>

                <a href="<?php echo e(route('reports.index')); ?>"
                   class="btn btn-danger w-100 rounded-pill">

                    فتح التقارير

                </a>

            </div>

        </div>

    </div>

</div>


<div class="card border-0 shadow-sm rounded-4 mb-5">

    <div class="card-header bg-transparent border-0 py-4">

        <div class="d-flex align-items-center gap-3">

            <div class="bg-primary bg-opacity-10 rounded-4 p-3">

                <i class="bi bi-tools text-primary fs-3"></i>

            </div>

            <div>

                <h4 class="fw-bold mb-1">
                    أدوات الإدارة
                </h4>

                <small class="text-muted">
                    صيانة وإدارة النظام.
                </small>

            </div>

        </div>

    </div>

    <div class="card-body">

        <div class="row g-4">

        <div class="col-lg-3 col-md-6">

    <div class="card border-0 shadow-sm rounded-4 h-100">

        <div class="card-body text-center p-4">

            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                 style="width:70px;height:70px">

                <i class="bi bi-trash3-fill text-warning fs-2"></i>

            </div>

            <h5 class="fw-bold">
                تنظيف Cache
            </h5>

            <p class="text-muted small">
                حذف ملفات الكاش المؤقتة.
            </p>

            <form method="POST" action="<?php echo e(route('settings.admin.cache-clear')); ?>" class="admin-tool-form">
                <?php echo csrf_field(); ?>

                <button type="submit" class="btn btn-warning rounded-pill w-100">
                    <span class="btn-label">تنظيف</span>
                    <span class="btn-spinner spinner-border spinner-border-sm ms-1" hidden></span>
                </button>
            </form>

        </div>

    </div>

</div>

<div class="col-lg-3 col-md-6">

    <div class="card border-0 shadow-sm rounded-4 h-100">

        <div class="card-body text-center p-4">

            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                 style="width:70px;height:70px">

                <i class="bi bi-lightning-charge-fill text-primary fs-2"></i>

            </div>

            <h5 class="fw-bold">
                Optimize
            </h5>

            <p class="text-muted small">
                تحسين أداء التطبيق.
            </p>

            <form method="POST" action="<?php echo e(route('settings.admin.optimize')); ?>" class="admin-tool-form">
                <?php echo csrf_field(); ?>

                <button type="submit" class="btn btn-primary rounded-pill w-100">
                    <span class="btn-label">تشغيل</span>
                    <span class="btn-spinner spinner-border spinner-border-sm ms-1" hidden></span>
                </button>
            </form>

        </div>

    </div>

</div>

<div class="col-lg-3 col-md-6">

    <div class="card border-0 shadow-sm rounded-4 h-100">

        <div class="card-body text-center p-4">

            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                 style="width:70px;height:70px">

                <i class="bi bi-database-fill text-success fs-2"></i>

            </div>

            <h5 class="fw-bold">
                Backup
            </h5>

            <p class="text-muted small">
                إنشاء نسخة احتياطية وتنزيلها.
            </p>

            <a href="<?php echo e(route('settings.admin.backup')); ?>" class="btn btn-success rounded-pill w-100" id="backupBtn">
                <span class="btn-label">إنشاء وتنزيل</span>
                <span class="btn-spinner spinner-border spinner-border-sm ms-1" hidden></span>
            </a>

        </div>

    </div>

</div>

<div class="col-lg-3 col-md-6">

    <div class="card border-0 shadow-sm rounded-4 h-100">

        <div class="card-body text-center p-4">

            <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                 style="width:70px;height:70px">

                <i class="bi bi-<?php echo e($isDownForMaintenance ? 'play-circle-fill' : 'exclamation-triangle-fill'); ?> text-danger fs-2"></i>

            </div>

            <h5 class="fw-bold">
                وضع الصيانة
            </h5>

            <p class="text-muted small">
                <?php echo e($isDownForMaintenance ? 'التطبيق متوقف حالياً. اضغط للإعادة.' : 'تشغيل أو إيقاف وضع الصيانة.'); ?>

            </p>

            <form
                method="POST"
                action="<?php echo e($isDownForMaintenance
    ? route('settings.admin.maintenance-off')
    : route('settings.admin.maintenance-on')); ?>"
                class="admin-tool-form"
                data-confirm="<?php echo e($isDownForMaintenance ? 'هل تريد إعادة تشغيل التطبيق؟' : 'سيتم إيقاف الوصول للتطبيق عن جميع المستخدمين ما عدا الأدمن. هل أنت متأكد؟'); ?>"
            >
                <?php echo csrf_field(); ?>

                <button type="submit" class="btn btn-danger rounded-pill w-100">
                    <span class="btn-label"><?php echo e($isDownForMaintenance ? 'إعادة التشغيل' : 'إدارة'); ?></span>
                    <span class="btn-spinner spinner-border spinner-border-sm ms-1" hidden></span>
                </button>
            </form>

        </div>

    </div>

</div>

        </div>

    </div>

</div>


<div class="card border-0 shadow-sm rounded-4 mb-5">

    <div class="card-header bg-transparent border-0 py-4">

        <div class="d-flex align-items-center gap-3">

            <div class="bg-secondary bg-opacity-10 rounded-4 p-3">

                <i class="bi bi-info-circle text-secondary fs-3"></i>

            </div>

            <div>

                <h4 class="fw-bold mb-1">
                    معلومات النظام
                </h4>

                <small class="text-muted">
                    تفاصيل تقنية عن بيئة التشغيل الحالية.
                </small>

            </div>

        </div>

    </div>

    <div class="card-body">

        <div class="row g-4">

            <div class="col-md-3 col-6">
                <small class="text-muted d-block mb-1">إصدار PHP</small>
                <strong><?php echo e($phpVersion); ?></strong>
            </div>

            <div class="col-md-3 col-6">
                <small class="text-muted d-block mb-1">إصدار Laravel</small>
                <strong><?php echo e($laravelVersion); ?></strong>
            </div>

            <div class="col-md-3 col-6">
                <small class="text-muted d-block mb-1">بيئة التشغيل</small>
                <strong><?php echo e(app()->environment()); ?></strong>
            </div>

            <div class="col-md-3 col-6">
                <small class="text-muted d-block mb-1">وضع الصيانة</small>
                <strong class="<?php echo e($isDownForMaintenance ? 'text-danger' : 'text-success'); ?>">
                    <?php echo e($isDownForMaintenance ? 'مفعّل' : 'غير مفعّل'); ?>

                </strong>
            </div>

            <?php if($diskFreeSpace && $diskTotalSpace): ?>
                <div class="col-12">
                    <?php
                        $usedSpace = $diskTotalSpace - $diskFreeSpace;
                        $usedPercent = round(($usedSpace / $diskTotalSpace) * 100, 1);
                    ?>

                    <small class="text-muted d-block mb-1">
                        مساحة التخزين المستخدمة: <?php echo e($usedPercent); ?>%
                        (<?php echo e(round($diskFreeSpace / 1073741824, 1)); ?> GB متاحة من <?php echo e(round($diskTotalSpace / 1073741824, 1)); ?> GB)
                    </small>

                    <div class="progress" style="height:8px">
                        <div
                            class="progress-bar <?php echo e($usedPercent > 85 ? 'bg-danger' : ($usedPercent > 60 ? 'bg-warning' : 'bg-success')); ?>"
                            style="width:<?php echo e($usedPercent); ?>%"
                        ></div>
                    </div>
                </div>
            <?php endif; ?>

        </div>

    </div>

</div>

<script>

document.querySelectorAll(".admin-tool-form").forEach(function (form) {

    form.addEventListener("submit", function (e) {

        const confirmMessage = form.getAttribute("data-confirm");

        if (confirmMessage && !confirm(confirmMessage)) {
            e.preventDefault();
            return;
        }

        const btn = form.querySelector("button[type=submit]");

        if (!btn) return;

        const label = btn.querySelector(".btn-label");
        const spinner = btn.querySelector(".btn-spinner");

        btn.disabled = true;

        if (spinner) spinner.hidden = false;

        if (label) label.textContent = "جاري التنفيذ...";

    });

});

const backupBtn = document.getElementById("backupBtn");

if (backupBtn) {

    backupBtn.addEventListener("click", function () {

        const label = backupBtn.querySelector(".btn-label");
        const spinner = backupBtn.querySelector(".btn-spinner");

        if (spinner) spinner.hidden = false;

        if (label) label.textContent = "جاري إنشاء النسخة...";

        backupBtn.classList.add("disabled");

        setTimeout(function () {

            backupBtn.classList.remove("disabled");

            if (spinner) spinner.hidden = true;

            if (label) label.textContent = "إنشاء وتنزيل";

        }, 6000);

    });

}

</script>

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
<?php endif; ?><?php /**PATH /Users/a/Desktop/request-center_3/resources/views/settings/admin.blade.php ENDPATH**/ ?>