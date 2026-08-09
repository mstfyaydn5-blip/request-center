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


<?php $__env->startSection('title','لوحة التحكم'); ?>


<?php
    $isStaff = auth()->user()->isManager() || auth()->user()->isAdmin();
?>


<div class="container-fluid">


<div class="mb-4">

    <h3 class="fw-bold">
        لوحة التحكم
    </h3>

    <p class="text-muted">
        مرحباً <?php echo e(auth()->user()->name); ?> 👋
        إليك ملخص <?php echo e($isStaff ? 'النظام' : 'طلباتك'); ?> اليوم
    </p>

</div>




<div class="row g-4">


<div class="col-xl-3 col-md-6">
<div class="card border-0 shadow-sm rounded-4">
<div class="card-body">
<div class="d-flex justify-content-between">
<div>
<p class="text-muted mb-1">إجمالي الطلبات</p>
<h3 class="fw-bold"><?php echo e($stats['total']); ?></h3>
</div>
<div class="icon-box bg-primary">
<i class="bi bi-ticket-perforated"></i>
</div>
</div>
</div>
</div>
</div>


<div class="col-xl-3 col-md-6">
<div class="card border-0 shadow-sm rounded-4">
<div class="card-body">
<div class="d-flex justify-content-between">
<div>
<p class="text-muted mb-1">جديدة</p>
<h3 class="fw-bold"><?php echo e($stats['new']); ?></h3>
</div>
<div class="icon-box bg-info">
<i class="bi bi-stars"></i>
</div>
</div>
</div>
</div>
</div>


<div class="col-xl-3 col-md-6">
<div class="card border-0 shadow-sm rounded-4">
<div class="card-body">
<div class="d-flex justify-content-between">
<div>
<p class="text-muted mb-1">قيد المعالجة</p>
<h3 class="fw-bold"><?php echo e($stats['in_progress'] + $stats['waiting_employee']); ?></h3>
</div>
<div class="icon-box bg-warning">
<i class="bi bi-clock"></i>
</div>
</div>
</div>
</div>
</div>


<div class="col-xl-3 col-md-6">
<div class="card border-0 shadow-sm rounded-4">
<div class="card-body">
<div class="d-flex justify-content-between">
<div>
<p class="text-muted mb-1">تم حلها</p>
<h3 class="fw-bold"><?php echo e($stats['resolved'] + $stats['closed']); ?></h3>
</div>
<div class="icon-box bg-success">
<i class="bi bi-check-circle"></i>
</div>
</div>
</div>
</div>
</div>


</div>





<div class="card border-0 shadow-sm rounded-4 mt-5">


<div class="card-header bg-white border-0 fw-bold d-flex justify-content-between align-items-center">

    <span><?php echo e($isStaff ? 'آخر الطلبات (كل الموظفين)' : 'آخر طلباتك'); ?></span>

    <a href="<?php echo e(route('tickets.index')); ?>" class="btn btn-sm btn-outline-primary">
        عرض الكل
    </a>

</div>



<div class="table-responsive">


<table class="table align-middle mb-0">


<thead>

<tr>

<th>#</th>

<th>العنوان</th>

<?php if($isStaff): ?>
<th>الموظف</th>
<?php endif; ?>

<th>القسم</th>

<th>الحالة</th>

<th>التاريخ</th>

</tr>

</thead>



<tbody>

<?php $__empty_1 = true; $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

<tr>

<td>#<?php echo e($ticket->id); ?></td>

<td>
    <a href="<?php echo e(route('tickets.show', $ticket)); ?>" class="text-decoration-none">
        <?php echo e($ticket->title); ?>

    </a>
</td>

<?php if($isStaff): ?>
<td><?php echo e($ticket->user->name); ?></td>
<?php endif; ?>

<td><?php echo e($ticket->department?->name ?? '—'); ?></td>

<td>

<?php switch($ticket->status):
    case ('new'): ?>
        <span class="badge bg-primary">جديد</span>
        <?php break; ?>
    <?php case ('in_progress'): ?>
        <span class="badge bg-warning text-dark">قيد المعالجة</span>
        <?php break; ?>
    <?php case ('waiting_employee'): ?>
        <span class="badge bg-info text-dark">بانتظار الموظف</span>
        <?php break; ?>
    <?php case ('resolved'): ?>
        <span class="badge bg-success">تم الحل</span>
        <?php break; ?>
    <?php case ('closed'): ?>
        <span class="badge bg-secondary">مغلق</span>
        <?php break; ?>
<?php endswitch; ?>

</td>

<td><?php echo e($ticket->created_at->format('Y-m-d')); ?></td>

</tr>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

<tr>
    <td colspan="<?php echo e($isStaff ? 6 : 5); ?>" class="text-center text-muted py-4">
        لا توجد طلبات بعد.
    </td>
</tr>

<?php endif; ?>



</tbody>



</table>


</div>


</div>


</div>


<style>


.icon-box{
width:50px;
height:50px;
border-radius:15px;
display:flex;
align-items:center;
justify-content:center;
color:white;
font-size:22px;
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
<?php endif; ?>
<?php /**PATH /Users/a/Desktop/request-center_3/resources/views/dashboard.blade.php ENDPATH**/ ?>