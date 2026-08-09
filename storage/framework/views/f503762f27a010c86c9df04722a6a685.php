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

<?php $__env->startSection('title','الإعدادات'); ?>

<div class="container-fluid">

    <div class="mb-4">

        <h3 class="fw-bold">
            ⚙️ الإعدادات
        </h3>

        <p class="text-muted">
            إدارة إعدادات الحساب والنظام.
        </p>

    </div>

    <div class="row g-4">

        <div class="col-md-6 col-xl-4">
            <a href="<?php echo e(route('settings.account')); ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 setting-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-person-circle display-5 text-primary"></i>
                        <h5 class="mt-3 fw-bold">الحساب</h5>
                        <p class="text-muted mb-0">إدارة بيانات حسابك الشخصي.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-4">
            <a href="<?php echo e(route('settings.security')); ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 setting-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-shield-lock display-5 text-danger"></i>
                        <h5 class="mt-3 fw-bold">الأمان</h5>
                        <p class="text-muted mb-0">كلمة المرور وأمان الحساب.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-4">
            <a href="<?php echo e(route('settings.appearance')); ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 setting-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-palette display-5 text-warning"></i>
                        <h5 class="mt-3 fw-bold">المظهر</h5>
                        <p class="text-muted mb-0">الوضع الليلي والألوان.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-4">
            <a href="<?php echo e(route('settings.notifications')); ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 setting-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-bell display-5 text-info"></i>
                        <h5 class="mt-3 fw-bold">الإشعارات</h5>
                        <p class="text-muted mb-0">إدارة إشعارات النظام.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-4">
            <a href="<?php echo e(route('settings.tickets')); ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 setting-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-ticket-perforated display-5 text-success"></i>
                        <h5 class="mt-3 fw-bold">الطلبات</h5>
                        <p class="text-muted mb-0">إعدادات عرض الطلبات.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-4">
            <a href="<?php echo e(route('settings.system')); ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 setting-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-gear display-5 text-secondary"></i>
                        <h5 class="mt-3 fw-bold">النظام</h5>
                        <p class="text-muted mb-0">إعدادات اللغة والتاريخ.</p>
                    </div>
                </div>
            </a>
        </div>

        <?php if(auth()->user()->isAdmin()): ?>
        <div class="col-md-6 col-xl-4">
            <a href="<?php echo e(route('settings.admin')); ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 setting-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-cpu display-5 text-dark"></i>
                        <h5 class="mt-3 fw-bold">إدارة النظام</h5>
                        <p class="text-muted mb-0">إعدادات خاصة بالأدمن.</p>
                    </div>
                </div>
            </a>
        </div>
        <?php endif; ?>

    </div>

</div>

<style>
.setting-card{
    transition:.25s;
}

.setting-card:hover{
    transform:translateY(-6px);
    box-shadow:0 18px 35px rgba(37,99,235,.15)!important;
}
</style>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH /Users/a/Desktop/request-center_3/resources/views/settings/index.blade.php ENDPATH**/ ?>