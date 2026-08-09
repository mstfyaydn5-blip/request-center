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

<?php $__env->startSection('title','تعديل الطلب'); ?>

<?php
    $isStaff = auth()->user()->isManager() || auth()->user()->isAdmin();
?>

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">
            تعديل الطلب #<?php echo e($ticket->id); ?>

        </h3>
        <p class="text-muted">
            <?php echo e($isStaff ? 'كمدير/أدمن يمكنك تعديل كل بيانات الطلب بما فيها الحالة' : 'يمكنك التعديل طالما الطلب لم تتم معالجته بعد'); ?>

        </p>
    </div>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger rounded-4 shadow-sm">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form method="POST" action="<?php echo e(route('tickets.update', $ticket)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div class="mb-3">
                    <label class="form-label fw-bold">عنوان الطلب</label>
                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        value="<?php echo e(old('title', $ticket->title)); ?>"
                    >
                    <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <small class="text-danger"><?php echo e($message); ?></small>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="mb-3">
                    <label class="form-label fw-bold">تفاصيل الطلب</label>
                    <textarea
                        name="description"
                        rows="5"
                        class="form-control"
                    ><?php echo e(old('description', $ticket->description)); ?></textarea>
                    <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <small class="text-danger"><?php echo e($message); ?></small>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="mb-3">
                    <label class="form-label fw-bold">القسم المعني</label>
                    <select name="department_id" class="form-select">
                        <option value="">-- بدون تحديد --</option>
                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($department->id); ?>"
                                <?php echo e(old('department_id', $ticket->department_id) == $department->id ? 'selected' : ''); ?>>
                                <?php echo e($department->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['department_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <small class="text-danger"><?php echo e($message); ?></small>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="row">

                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">الأولوية</label>
                        <select name="priority" class="form-select">
                            <?php $priority = old('priority', $ticket->priority); ?>
                            <option value="low" <?php echo e($priority == 'low' ? 'selected' : ''); ?>>منخفضة</option>
                            <option value="medium" <?php echo e($priority == 'medium' ? 'selected' : ''); ?>>متوسطة</option>
                            <option value="high" <?php echo e($priority == 'high' ? 'selected' : ''); ?>>عالية</option>
                            <option value="urgent" <?php echo e($priority == 'urgent' ? 'selected' : ''); ?>>عاجلة</option>
                        </select>
                        <?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small class="text-danger"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <?php if($isStaff): ?>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">الحالة</label>
                        <select name="status" class="form-select">
                            <?php $status = old('status', $ticket->status); ?>
                            <option value="new" <?php echo e($status == 'new' ? 'selected' : ''); ?>>جديد</option>
                            <option value="in_progress" <?php echo e($status == 'in_progress' ? 'selected' : ''); ?>>قيد المعالجة</option>
                            <option value="waiting_employee" <?php echo e($status == 'waiting_employee' ? 'selected' : ''); ?>>بانتظار الموظف</option>
                            <option value="resolved" <?php echo e($status == 'resolved' ? 'selected' : ''); ?>>تم الحل</option>
                            <option value="closed" <?php echo e($status == 'closed' ? 'selected' : ''); ?>>مغلق</option>
                        </select>
                        <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small class="text-danger"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <?php endif; ?>

                </div>

                
                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-primary px-4">
                        <i class="bi bi-check-circle"></i>
                        حفظ التعديلات
                    </button>

                    <a href="<?php echo e(route('tickets.show', $ticket)); ?>" class="btn btn-light px-4">
                        إلغاء
                    </a>

                    <?php if($isStaff): ?>
                    <form method="POST" action="<?php echo e(route('tickets.destroy', $ticket)); ?>"
                          class="ms-auto"
                          onsubmit="return confirm('هل أنت متأكد من حذف هذا الطلب؟')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-outline-danger px-4">
                            <i class="bi bi-trash"></i>
                            حذف الطلب
                        </button>
                    </form>
                    <?php endif; ?>
                </div>

            </form>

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
<?php /**PATH /Users/a/Desktop/request-center_3/resources/views/tickets/edit.blade.php ENDPATH**/ ?>