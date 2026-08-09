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

<?php $__env->startSection('title','إنشاء طلب جديد'); ?>


<div class="container-fluid">


    <div class="mb-4">

        <h3 class="fw-bold">
            إنشاء طلب جديد
        </h3>

        <p class="text-muted">
            قم بإدخال معلومات الطلب
        </p>

    </div>





    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">


            <form method="POST" action="<?php echo e(route('tickets.store')); ?>">

                <?php echo csrf_field(); ?>



                

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        عنوان الطلب
                    </label>


                    <input 
                    type="text"
                    name="title"
                    class="form-control"
                    placeholder="مثال: مشكلة في النظام"
                    value="<?php echo e(old('title')); ?>"
                    >


                    <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>

                    <small class="text-danger">
                        <?php echo e($message); ?>

                    </small>

                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>


                </div>






                

                <div class="mb-3">


                    <label class="form-label fw-bold">
                        تفاصيل الطلب
                    </label>


                    <textarea
                    name="description"
                    rows="5"
                    class="form-control"
                    placeholder="اكتب تفاصيل الطلب..."
                    ><?php echo e(old('description')); ?></textarea>



                </div>






                

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        القسم المعني
                    </label>

                    <select
                    name="department_id"
                    class="form-select"
                    >

                        <option value="">
                            -- بدون تحديد --
                        </option>

                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($department->id); ?>" <?php echo e(old('department_id') == $department->id ? 'selected' : ''); ?>>
                            <?php echo e($department->name); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </select>

                    <?php $__errorArgs = ['department_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <small class="text-danger">
                        <?php echo e($message); ?>

                    </small>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                </div>




                


                <div class="mb-3">


                    <label class="form-label fw-bold">
                        الأولوية
                    </label>


                    <select 
                    name="priority"
                    class="form-select"
                    >


                        <option value="low">
                            منخفضة
                        </option>


                        <option value="medium" selected>
                            متوسطة
                        </option>


                        <option value="high">
                            عالية
                        </option>


                        <option value="urgent">
                            عاجلة
                        </option>


                    </select>


                </div>







                


                <div class="d-flex gap-2">


                    <button class="btn btn-primary px-4">

                        <i class="bi bi-check-circle"></i>

                        حفظ الطلب

                    </button>



                    <a 
                    href="<?php echo e(route('tickets.index')); ?>"
                    class="btn btn-light px-4">

                        إلغاء

                    </a>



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
<?php endif; ?><?php /**PATH /Users/a/Desktop/request-center_3/resources/views/tickets/create.blade.php ENDPATH**/ ?>