<div class="ticket-side-card">

    <div class="ticket-cover">

        <div class="ticket-icon">

            <i class="bi bi-ticket-detailed-fill"></i>

        </div>

        <h4>

            #<?php echo e($ticket->id); ?>


        </h4>

        <p>

            <?php echo e($ticket->title); ?>


        </p>

    </div>



    <div class="ticket-info-list">

        <div class="ticket-item">

            <span>

                <i class="bi bi-person"></i>

                مقدم الطلب

            </span>

            <strong>

                <?php echo e($ticket->user->name); ?>


            </strong>

        </div>



        <div class="ticket-item">

            <span>

                <i class="bi bi-diagram-3"></i>

                القسم

            </span>

            <strong>

                <?php echo e($ticket->department?->name ?? 'غير محدد'); ?>


            </strong>

        </div>


        <?php if($isStaff): ?>
        <div class="ticket-item">

            <span>

                <i class="bi bi-person-badge"></i>

                معيّن إلى

            </span>

            <strong>

                <?php echo e($ticket->assignedTo?->name ?? 'غير معيّن'); ?>


            </strong>

        </div>
        <?php endif; ?>



        <div class="ticket-item">

            <span>

                <i class="bi bi-calendar-event"></i>

                الإنشاء

            </span>

            <strong>

                <?php echo e($ticket->created_at->format('Y-m-d')); ?>


            </strong>

        </div>



        <div class="ticket-item">

            <span>

                <i class="bi bi-clock-history"></i>

                آخر تحديث

            </span>

            <strong>

                <?php echo e($ticket->updated_at->diffForHumans()); ?>


            </strong>

        </div>



        <div class="ticket-item">

            <span>

                <i class="bi bi-paperclip"></i>

                الملفات المرفقة

            </span>

            <strong class="badge bg-primary rounded-pill">
                <?php echo e($ticket->attachmentsCount()); ?>

            </strong>

        </div>

    </div>



    <hr>


    <?php if($isStaff): ?>

        

        <div class="mb-3">

            <label class="form-label fw-bold small text-muted mb-2">
                تحديث الحالة
            </label>

            <form method="POST" action="<?php echo e(route('tickets.status.update', $ticket)); ?>" id="quickStatusForm">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>

                <select name="status" class="form-select" onchange="document.getElementById('quickStatusForm').submit()">
                    <option value="new" <?php echo e($ticket->status === 'new' ? 'selected' : ''); ?>>جديد</option>
                    <option value="in_progress" <?php echo e($ticket->status === 'in_progress' ? 'selected' : ''); ?>>قيد المعالجة</option>
                    <option value="waiting_employee" <?php echo e($ticket->status === 'waiting_employee' ? 'selected' : ''); ?>>بانتظار العميل</option>
                    <option value="resolved" <?php echo e($ticket->status === 'resolved' ? 'selected' : ''); ?>>مكتمل</option>
                    <option value="closed" <?php echo e($ticket->status === 'closed' ? 'selected' : ''); ?>>مغلق</option>
                </select>

            </form>

        </div>

    <?php else: ?>

        <div class="status-box">

            <label>

                حالة الطلب

            </label>

            <?php switch($ticket->status):

                case ('new'): ?>
                    <span class="badge bg-primary">جديد</span>
                <?php break; ?>

                <?php case ('in_progress'): ?>
                    <span class="badge bg-warning text-dark">قيد المعالجة</span>
                <?php break; ?>

                <?php case ('waiting_employee'): ?>
                    <span class="badge bg-info text-dark">بانتظار الرد منك</span>
                <?php break; ?>

                <?php case ('resolved'): ?>
                    <span class="badge bg-success">مكتمل</span>
                <?php break; ?>

                <?php case ('closed'): ?>
                    <span class="badge bg-dark">مغلق</span>
                <?php break; ?>

            <?php endswitch; ?>

        </div>

    <?php endif; ?>



    <div class="status-box">

        <label>

            الأولوية

        </label>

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

    </div>



    <?php if($ticket->description): ?>

        <hr>

        <label class="mb-2">

            الوصف

        </label>

        <div class="ticket-description">

            <?php echo e($ticket->description); ?>


        </div>

    <?php endif; ?>

</div>


<?php if($isStaff): ?>
    <?php echo $__env->make('tickets.partials.quick-actions', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>


<style>

.ticket-side-card{

background:#fff;

border-radius:25px;

padding:25px;

box-shadow:0 15px 45px rgba(0,0,0,.08);

margin-bottom:20px;

}



.ticket-cover{

text-align:center;

padding-bottom:20px;

border-bottom:1px solid #edf2f7;

margin-bottom:20px;

}



.ticket-icon{

width:75px;

height:75px;

margin:auto;

border-radius:50%;

background:linear-gradient(135deg,#2563eb,#60a5fa);

display:flex;

align-items:center;

justify-content:center;

font-size:30px;

color:#fff;

margin-bottom:15px;

}



.ticket-cover h4{

font-weight:800;

margin-bottom:5px;

}



.ticket-cover p{

color:#64748b;

}



.ticket-info-list{

display:flex;

flex-direction:column;

gap:15px;

}



.ticket-item{

display:flex;

justify-content:space-between;

align-items:center;

}



.ticket-item span{

color:#64748b;

display:flex;

gap:8px;

align-items:center;

}



.status-box{

display:flex;

justify-content:space-between;

align-items:center;

margin-top:18px;

}



.ticket-description{

background:#f8fafc;

padding:15px;

border-radius:15px;

line-height:1.9;

}


body.dark-mode .ticket-side-card,
body.dark-mode .quick-actions-card{
    background:#1e293b;
}

body.dark-mode .ticket-cover{
    border-bottom-color:rgba(255,255,255,.08);
}

body.dark-mode .ticket-item span{
    color:#94a3b8;
}

body.dark-mode .ticket-description{
    background:rgba(255,255,255,.04);
    color:#e2e8f0;
}

</style>
<?php /**PATH /Users/a/Desktop/request-center_3/resources/views/tickets/partials/ticket-info.blade.php ENDPATH**/ ?>