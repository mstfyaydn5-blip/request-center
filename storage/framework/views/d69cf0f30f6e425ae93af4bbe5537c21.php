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

<?php $__env->startSection('title','التقارير والإحصائيات'); ?>

<?php
    $statuses = [
        'new' => ['جديد', 'bg-primary'],
        'in_progress' => ['قيد المعالجة', 'bg-warning'],
        'waiting_employee' => ['بانتظار الموظف', 'bg-info'],
        'resolved' => ['تم الحل', 'bg-success'],
        'closed' => ['مغلق', 'bg-secondary'],
    ];

    $priorities = [
        'low' => ['منخفضة', 'bg-success'],
        'medium' => ['متوسطة', 'bg-warning'],
        'high' => ['عالية', 'bg-danger'],
        'urgent' => ['عاجلة', 'bg-dark'],
    ];

    $maxMonthly = $monthlyCounts->max('count') ?: 1;
    $maxDept = $departmentCounts->max('tickets_count') ?: 1;
?>

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">التقارير والإحصائيات</h3>
        <p class="text-muted">نظرة عامة على أداء النظام والطلبات</p>
    </div>

    
    <div class="row g-4 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">إجمالي الطلبات</p>
                    <h3 class="fw-bold"><?php echo e($totalTickets); ?></h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">بدون قسم محدد</p>
                    <h3 class="fw-bold"><?php echo e($unassignedCount); ?></h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">تم حلها</p>
                    <h3 class="fw-bold"><?php echo e(($statusCounts['resolved'] ?? 0) + ($statusCounts['closed'] ?? 0)); ?></h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">متوسط وقت الحل</p>
                    <h3 class="fw-bold">
                        <?php if($avgResolutionHours): ?>
                            <?php echo e(round($avgResolutionHours, 1)); ?> ساعة
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </h3>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-4">

        
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 fw-bold">
                    الطلبات حسب الحالة
                </div>
                <div class="card-body">
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $count = $statusCounts[$key] ?? 0; ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span><?php echo e($meta[0]); ?></span>
                                <strong><?php echo e($count); ?></strong>
                            </div>
                            <div class="progress" style="height:8px;">
                                <div class="progress-bar <?php echo e($meta[1]); ?>"
                                     style="width: <?php echo e($totalTickets > 0 ? round(($count / $totalTickets) * 100) : 0); ?>%">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 fw-bold">
                    الطلبات حسب الأولوية
                </div>
                <div class="card-body">
                    <?php $__currentLoopData = $priorities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $count = $priorityCounts[$key] ?? 0; ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span><?php echo e($meta[0]); ?></span>
                                <strong><?php echo e($count); ?></strong>
                            </div>
                            <div class="progress" style="height:8px;">
                                <div class="progress-bar <?php echo e($meta[1]); ?>"
                                     style="width: <?php echo e($totalTickets > 0 ? round(($count / $totalTickets) * 100) : 0); ?>%">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 fw-bold">
                    الطلبات خلال آخر 6 أشهر
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-end gap-3" style="height:180px;">
                        <?php $__currentLoopData = $monthlyCounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="d-flex flex-column align-items-center flex-fill">
                                <div class="w-100 d-flex align-items-end justify-content-center" style="height:140px;">
                                    <div class="bg-primary rounded-top"
                                         style="width:60%; height: <?php echo e($maxMonthly > 0 ? max(4, round(($m['count'] / $maxMonthly) * 140)) : 4); ?>px;"
                                         title="<?php echo e($m['count']); ?>">
                                    </div>
                                </div>
                                <small class="text-muted mt-2"><?php echo e($m['label']); ?></small>
                                <strong><?php echo e($m['count']); ?></strong>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 fw-bold">
                    الطلبات حسب القسم
                </div>
                <div class="card-body">
                    <?php $__empty_1 = true; $__currentLoopData = $departmentCounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span><?php echo e($department->name); ?></span>
                                <strong><?php echo e($department->tickets_count); ?></strong>
                            </div>
                            <div class="progress" style="height:8px;">
                                <div class="progress-bar bg-primary"
                                     style="width: <?php echo e($maxDept > 0 ? round(($department->tickets_count / $maxDept) * 100) : 0); ?>%">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-muted mb-0">لا توجد أقسام بعد.</p>
                    <?php endif; ?>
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
<?php endif; ?>
<?php /**PATH /Users/a/Desktop/request-center_3/resources/views/reports/index.blade.php ENDPATH**/ ?>