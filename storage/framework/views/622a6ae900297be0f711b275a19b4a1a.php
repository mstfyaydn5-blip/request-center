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

<?php $__env->startSection('title','المستخدمين'); ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">المستخدمين</h3>
            <p class="text-muted">إدارة حسابات المستخدمين وأدوارهم وأقسامهم</p>
        </div>

        <a href="<?php echo e(route('invite-codes.index')); ?>" class="btn btn-primary">
            <i class="bi bi-person-plus"></i>
            دعوة مستخدم جديد
        </a>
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
        <div class="card-body p-3">
            <form method="GET" action="<?php echo e(route('users.index')); ?>" class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label fw-bold">الدور</label>
                    <select name="role" class="form-select" onchange="this.form.submit()">
                        <option value="">-- الكل --</option>
                        <option value="employee" <?php echo e(request('role') == 'employee' ? 'selected' : ''); ?>>موظف</option>
                        <option value="manager" <?php echo e(request('role') == 'manager' ? 'selected' : ''); ?>>مدير</option>
                        <option value="admin" <?php echo e(request('role') == 'admin' ? 'selected' : ''); ?>>أدمن</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">القسم</label>
                    <select name="department_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- الكل --</option>
                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($department->id); ?>" <?php echo e(request('department_id') == $department->id ? 'selected' : ''); ?>>
                                <?php echo e($department->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <?php if(request()->hasAny(['role', 'department_id'])): ?>
                        <a href="<?php echo e(route('users.index')); ?>" class="btn btn-light w-100">
                            <i class="bi bi-x-circle"></i>
                            إلغاء الفلترة
                        </a>
                    <?php endif; ?>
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
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>الدور</th>
                            <th>القسم</th>
                            <th>تاريخ الانضمام</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <strong><?php echo e($user->name); ?></strong>
                                <?php if($user->id === auth()->id()): ?>
                                    <span class="badge bg-light text-dark border">أنت</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($user->email); ?></td>
                            <td>
                                <?php switch($user->role):
                                    case ('employee'): ?> <span class="badge bg-primary">موظف</span> <?php break; ?>
                                    <?php case ('manager'): ?> <span class="badge bg-warning text-dark">مدير</span> <?php break; ?>
                                    <?php case ('admin'): ?> <span class="badge bg-danger">أدمن</span> <?php break; ?>
                                <?php endswitch; ?>
                            </td>
                            <td><?php echo e($user->department?->name ?? '—'); ?></td>
                            <td><?php echo e($user->created_at->format('Y-m-d')); ?></td>
                            <td>
                                <?php if($user->id !== auth()->id()): ?>
                                    <a href="<?php echo e(route('users.edit', $user)); ?>" class="btn btn-sm btn-warning" title="تعديل">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="<?php echo e(route('users.destroy', $user)); ?>"
                                          class="d-inline"
                                          onsubmit="return confirm('حذف المستخدم سيحذف أيضاً كل طلباته ورسائله. هل أنت متأكد؟')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-sm btn-outline-danger" title="حذف">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-sm btn-outline-secondary" title="ملفك الشخصي">
                                        <i class="bi bi-person"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">لا يوجد مستخدمون مطابقون.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                <?php echo e($users->links()); ?>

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
<?php /**PATH /Users/a/Desktop/request-center_3/resources/views/users/index.blade.php ENDPATH**/ ?>