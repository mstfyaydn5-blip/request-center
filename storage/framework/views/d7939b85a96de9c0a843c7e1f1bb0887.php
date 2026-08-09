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

<div class="ticket-page">

    
    <nav class="ticket-breadcrumb">

        <a href="<?php echo e(route('dashboard')); ?>">
            <?php echo e(__('messages.home')); ?>

        </a>

        <i class="bi bi-chevron-left"></i>

        <a href="<?php echo e(route('tickets.index')); ?>">
            <?php echo e(__('messages.tickets_page_title')); ?>

        </a>

        <i class="bi bi-chevron-left"></i>

        <span>
            #<?php echo e($ticket->id); ?>

        </span>

    </nav>



    

    <header class="ticket-header">

        <div class="header-left">

            <div class="ticket-number">

                <span>

                    <?php echo e(__('messages.ticket_label')); ?>


                </span>

                <strong>

                    #<?php echo e($ticket->id); ?>


                </strong>

            </div>

            <h1>

                <?php echo e($ticket->title); ?>


            </h1>

            <div class="ticket-created">

                <i class="bi bi-clock-history"></i>

                <?php echo e($ticket->created_at->diffForHumans()); ?>


            </div>

        </div>



        <div class="header-right">

            <?php

                $canEdit =
                    auth()->user()->isManager()
                    || auth()->user()->isAdmin()
                    || ($ticket->user_id==auth()->id() && $ticket->status=="new");

            ?>



            <?php if($canEdit): ?>

            <a

                href="<?php echo e(route('tickets.edit',$ticket)); ?>"

                class="btn btn-warning"

            >

                <i class="bi bi-pencil-square"></i>

                <?php echo e(__('messages.edit')); ?>


            </a>

            <?php endif; ?>



            <a

                href="<?php echo e(route('tickets.index')); ?>"

                class="btn btn-light"

            >

                <i class="bi bi-arrow-right"></i>

                <?php echo e(__('messages.back')); ?>


            </a>

        </div>

    </header>



    <?php if(session('success')): ?>

        <div class="alert alert-success mb-4">

            <?php echo e(session('success')); ?>


        </div>

    <?php endif; ?>



    <?php if($errors->any()): ?>

        <div class="alert alert-danger mb-4">

            <ul class="mb-0">

                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <li><?php echo e($error); ?></li>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </ul>

        </div>

    <?php endif; ?>



    <div class="ticket-layout">

        

        <aside class="ticket-sidebar">

            <?php echo $__env->make('tickets.partials.ticket-info', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        </aside>



        

        <section class="ticket-chat">

            <?php echo $__env->make('tickets.partials.chat', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        </section>

    </div>

</div>
<style>

.ticket-page{

padding:32px;

min-height:calc(100vh - 90px);

animation:pageFade .35s ease;

}

.ticket-breadcrumb{

display:flex;

align-items:center;

gap:8px;

font-size:13px;

margin-bottom:22px;

color:#94a3b8;

}

.ticket-breadcrumb a{

color:#64748b;

font-weight:600;

transition:.25s;

}

.ticket-breadcrumb a:hover{

color:#2563eb;

}

.ticket-breadcrumb span{

color:#2563eb;

font-weight:700;

}

.ticket-header{

display:flex;

justify-content:space-between;

align-items:flex-start;

gap:25px;

margin-bottom:34px;

padding-bottom:22px;

border-bottom:1px solid #e5e7eb;

}

.header-left{

display:flex;

flex-direction:column;

gap:10px;

}

.ticket-number{

display:flex;

align-items:center;

gap:10px;

font-size:14px;

}

.ticket-number span{

color:#94a3b8;

}

.ticket-number strong{

font-size:15px;

font-weight:800;

color:#2563eb;

}

.header-left h1{

margin:0;

font-size:34px;

font-weight:800;

line-height:1.35;

color:#0f172a;

}

.ticket-created{

display:flex;

align-items:center;

gap:8px;

color:#64748b;

font-size:14px;

}

.header-right{

display:flex;

gap:10px;

flex-shrink:0;

}

.ticket-layout{
    display:grid;
    grid-template-columns:340px 1fr;
    gap:24px;
    align-items:stretch;
    height:calc(100vh - 220px);
}

.ticket-sidebar{

position:sticky;

top:25px;

height:max-content;

padding-left:18px;

border-left:1px solid #e5e7eb;

}

.ticket-chat{
    min-width:0;
    min-height:0;
    display:flex;
}

@keyframes pageFade{

from{

opacity:0;

transform:translateY(12px);

}

to{

opacity:1;

transform:none;

}

}

@media(max-width:1200px){

.ticket-layout{

grid-template-columns:1fr;

}

.ticket-sidebar{

position:static;

border:none;

padding:0;

margin-bottom:25px;

}

}

@media(max-width:768px){

.ticket-page{

padding:20px;

}

.ticket-header{

flex-direction:column;

}

.header-right{

width:100%;

}

.header-right .btn{

flex:1;

}

.header-left h1{

font-size:26px;

}

}

</style>
<script>

document.addEventListener("DOMContentLoaded",()=>{

    // ظهور الصفحة
    document.body.classList.add("page-loaded");

    // تأثير للأزرار
    document.querySelectorAll(".btn").forEach(btn=>{

        btn.addEventListener("mouseenter",()=>{

            btn.style.transform="translateY(-2px)";

        });

        btn.addEventListener("mouseleave",()=>{

            btn.style.transform="translateY(0)";

        });

    });

});

</script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH /Users/a/Desktop/request-center_fixed_6/resources/views/tickets/show.blade.php ENDPATH**/ ?>