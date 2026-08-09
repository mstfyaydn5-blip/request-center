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

<?php $__env->startSection('title','الحساب'); ?>

<div class="container-fluid" style="max-width:900px">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-person-circle text-primary"></i>
                الحساب
            </h2>

            <p class="text-muted mb-0">
                إدارة معلومات حسابك الشخصية.
            </p>
        </div>

        <a href="<?php echo e(route('settings.index')); ?>"
           class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-right me-1"></i>
            رجوع للإعدادات
        </a>

    </div>

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <div class="d-flex align-items-center mb-4">

                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                     style="width:70px;height:70px;font-size:26px;">
                    <?php echo e(strtoupper(substr(auth()->user()->name,0,1))); ?>

                </div>

                <div class="ms-3">

                    <h4 class="fw-bold mb-1">
                        <?php echo e(auth()->user()->name); ?>

                    </h4>

                    <div class="text-muted">
                        <?php echo e(auth()->user()->email); ?>

                    </div>

                </div>

            </div>

            <hr class="my-4">

            <div class="row g-4">

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        <i class="bi bi-shield-check me-1"></i>
                        الدور
                    </label>

                    <div class="form-control bg-light">

                        <?php switch(auth()->user()->role):
                            case ('admin'): ?>
                                أدمن
                                <?php break; ?>

                            <?php case ('manager'): ?>
                                مدير
                                <?php break; ?>

                            <?php default: ?>
                                موظف
                        <?php endswitch; ?>

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        <i class="bi bi-building me-1"></i>
                        القسم
                    </label>

                    <div class="form-control bg-light">
                        <?php echo e(auth()->user()->department?->name ?? 'غير محدد'); ?>

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        <i class="bi bi-calendar-event me-1"></i>
                        تاريخ إنشاء الحساب
                    </label>

                    <div class="form-control bg-light">
                        <?php echo e(auth()->user()->created_at->format('Y-m-d')); ?>

                    </div>

                </div>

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
<?php endif; ?><?php /**PATH /Users/a/Desktop/request-center_3/resources/views/settings/account.blade.php ENDPATH**/ ?>