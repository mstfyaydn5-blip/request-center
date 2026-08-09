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

<?php $__env->startSection('title','أكواد الدعوة'); ?>

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">أكواد الدعوة</h3>
        <p class="text-muted">ولّد كود دعوة وأعطه للموظف الجديد ليسجل حساب على النظام</p>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success rounded-4 shadow-sm">
            <i class="bi bi-check-circle-fill"></i>
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger rounded-4 shadow-sm">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">
                <i class="bi bi-plus-circle text-primary"></i>
                توليد كود جديد
            </h5>

            <form method="POST" action="<?php echo e(route('invite-codes.store')); ?>" class="row g-3 align-items-end">
                <?php echo csrf_field(); ?>

                <div class="col-md-3">
                    <label class="form-label fw-bold">الدور</label>
                    <select name="role" class="form-select" required>
                        <option value="employee" selected>موظف</option>
                        <option value="manager">مدير</option>
                        <option value="admin">أدمن</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">القسم</label>
                    <select name="department_id" class="form-select">
                        <option value="">-- بدون تحديد --</option>
                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($department->id); ?>"><?php echo e($department->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">تاريخ الانتهاء (اختياري)</label>
                    <input type="datetime-local" name="expires_at" class="form-control">
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-magic"></i>
                        توليد الكود
                    </button>
                </div>

            </form>
        </div>
    </div>

    
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>الكود</th>
                            <th>الدور</th>
                            <th>القسم</th>
                            <th>الحالة</th>
                            <th>تم استخدامه من</th>
                            <th>ينتهي في</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $inviteCodes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <code class="fs-6 user-select-all"><?php echo e($code->code); ?></code>
                                <button type="button" class="btn btn-sm btn-link p-0 ms-1"
                                        onclick="navigator.clipboard.writeText('<?php echo e($code->code); ?>')" title="نسخ">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </td>
                            <td>
                                <?php switch($code->role):
                                    case ('employee'): ?> <span class="badge bg-primary">موظف</span> <?php break; ?>
                                    <?php case ('manager'): ?> <span class="badge bg-warning text-dark">مدير</span> <?php break; ?>
                                    <?php case ('admin'): ?> <span class="badge bg-danger">أدمن</span> <?php break; ?>
                                <?php endswitch; ?>
                            </td>
                            <td><?php echo e($code->department?->name ?? '—'); ?></td>
                            <td>
                                <?php if($code->used_by): ?>
                                    <span class="badge bg-secondary">مستخدم</span>
                                <?php elseif($code->expires_at && $code->expires_at->isPast()): ?>
                                    <span class="badge bg-dark">منتهي</span>
                                <?php else: ?>
                                    <span class="badge bg-success">متاح</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($code->usedBy?->name ?? '—'); ?></td>
                            <td><?php echo e($code->expires_at?->format('Y-m-d H:i') ?? 'بدون انتهاء'); ?></td>
                            <td>
                                <?php if(!$code->used_by): ?>
                                <form method="POST" action="<?php echo e(route('invite-codes.destroy', $code)); ?>"
                                      onsubmit="return confirm('حذف هذا الكود؟')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">لا توجد أكواد بعد. ولّد أول كود من الأعلى.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                <?php echo e($inviteCodes->links()); ?>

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
<?php /**PATH /Users/a/Desktop/request-center_3/resources/views/invite-codes/index.blade.php ENDPATH**/ ?>