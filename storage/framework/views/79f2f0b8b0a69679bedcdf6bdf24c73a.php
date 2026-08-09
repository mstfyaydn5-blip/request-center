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


<?php $__env->startSection('title','الطلبات'); ?>


<div class="container-fluid">


<div class="d-flex justify-content-between align-items-center mb-4">


<div>

<h3 class="fw-bold">
الطلبات
</h3>

<p class="text-muted">
إدارة جميع طلبات النظام
</p>


</div>



<a href="<?php echo e(route('tickets.create')); ?>"
class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

طلب جديد

</a>



</div>


<?php if(session('success')): ?>
<div class="alert alert-success rounded-4 shadow-sm">
    <i class="bi bi-check-circle-fill"></i>
    <?php echo e(session('success')); ?>

</div>
<?php endif; ?>


<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">

    <div class="d-flex flex-wrap gap-2">

        <a href="<?php echo e(route('tickets.index', ['employee' => request('employee')])); ?>"
           class="btn btn-sm <?php echo e(is_null($filter) ? 'btn-primary' : 'btn-outline-secondary'); ?> rounded-pill px-3">
            الكل
        </a>

        <a href="<?php echo e(route('tickets.index', ['filter' => 'new', 'employee' => request('employee')])); ?>"
           class="btn btn-sm <?php echo e($filter === 'new' ? 'btn-primary' : 'btn-outline-secondary'); ?> rounded-pill px-3">
            جديدة
        </a>

        <a href="<?php echo e(route('tickets.index', ['filter' => 'in_progress', 'employee' => request('employee')])); ?>"
           class="btn btn-sm <?php echo e($filter === 'in_progress' ? 'btn-primary' : 'btn-outline-secondary'); ?> rounded-pill px-3">
            قيد المعالجة
        </a>

        <a href="<?php echo e(route('tickets.index', ['filter' => 'completed', 'employee' => request('employee')])); ?>"
           class="btn btn-sm <?php echo e($filter === 'completed' ? 'btn-primary' : 'btn-outline-secondary'); ?> rounded-pill px-3">
            مكتملة
        </a>

    </div>

    <?php if(auth()->user()->isManager() || auth()->user()->isAdmin()): ?>

        <form method="GET" action="<?php echo e(route('tickets.index')); ?>" class="d-flex">

            <?php if(request('filter')): ?>
                <input type="hidden" name="filter" value="<?php echo e(request('filter')); ?>">
            <?php endif; ?>

            <div class="input-group shadow-sm" style="width:260px;">

                <span class="input-group-text bg-white border-end-0 rounded-start-4">
                    <i class="bi bi-people-fill text-primary"></i>
                </span>

                <select
                    name="employee"
                    class="form-select border-start-0 rounded-end-4"
                    onchange="this.form.submit()">

                    <option value="">جميع الموظفين</option>

                    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($employee->id); ?>"
                            <?php echo e(request('employee') == $employee->id ? 'selected' : ''); ?>>
                            <?php echo e($employee->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </select>

            </div>

        </form>

    <?php endif; ?>

</div>



<div class="card shadow-sm border-0 rounded-4">


<div class="card-body">



<div class="table-responsive">


<table class="table align-middle">


<thead>

<tr>

<th>
رقم
</th>

<th>
العنوان
</th>

<?php if(auth()->user()->isManager() || auth()->user()->isAdmin()): ?>
<th>
الموظف
</th>
<?php endif; ?>

<th>
الحالة
</th>


<th>
الأولوية
</th>


<th>
التاريخ
</th>


<th>
إجراءات
</th>


</tr>

</thead>



<tbody>


<?php $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>


<tr>


<td>
#<?php echo e($ticket->id); ?>

</td>



<td>

<?php echo e($ticket->title); ?>


</td>

<?php if(auth()->user()->isManager() || auth()->user()->isAdmin()): ?>
<td>
<?php echo e($ticket->user->name); ?>

</td>
<?php endif; ?>


<td>


<?php if($ticket->status == 'new'): ?>

<span class="badge bg-primary">
جديد
</span>


<?php elseif($ticket->status == 'in_progress'): ?>


<span class="badge bg-warning text-dark">
قيد المعالجة
</span>


<?php elseif($ticket->status == 'waiting_employee'): ?>


<span class="badge bg-info text-dark">
بانتظار الموظف
</span>


<?php elseif($ticket->status == 'resolved'): ?>


<span class="badge bg-success">
تم الحل
</span>


<?php elseif($ticket->status == 'closed'): ?>


<span class="badge bg-secondary">
مغلق
</span>


<?php endif; ?>


</td>




<td>

<?php switch($ticket->priority):
    case ('low'): ?>
        <span class="badge bg-success">منخفضة</span>
        <?php break; ?>
    <?php case ('medium'): ?>
        <span class="badge bg-warning text-dark">متوسطة</span>
        <?php break; ?>
    <?php case ('high'): ?>
        <span class="badge bg-danger">عالية</span>
        <?php break; ?>
    <?php case ('urgent'): ?>
        <span class="badge bg-dark">عاجلة</span>
        <?php break; ?>
<?php endswitch; ?>

</td>




<td>

<?php echo e($ticket->created_at->format('Y-m-d')); ?>


</td>





<td>


<a href="<?php echo e(route('tickets.show', $ticket)); ?>"
   class="btn btn-sm btn-primary" title="عرض">

    <i class="bi bi-eye"></i>

</a>

<?php
    $canEdit = auth()->user()->isManager() || auth()->user()->isAdmin() || ($ticket->user_id === auth()->id() && $ticket->status === 'new');
?>

<?php if($canEdit): ?>
<a href="<?php echo e(route('tickets.edit', $ticket)); ?>"
   class="btn btn-sm btn-warning" title="تعديل">

    <i class="bi bi-pencil"></i>

</a>
<?php endif; ?>



</td>


</tr>



<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>



</tbody>



</table>


<?php if($tickets->isEmpty()): ?>
<div class="text-center text-muted py-5">
لا توجد طلبات حالياً.
</div>
<?php endif; ?>


</div>


<div class="mt-3">
<?php echo e($tickets->links()); ?>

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
<?php /**PATH /Users/a/Desktop/request-center_3/resources/views/tickets/index.blade.php ENDPATH**/ ?>