<div class="ticket-side-card quick-actions-card">

    <label class="fw-bold small text-muted mb-3 d-block">
        إجراءات سريعة
    </label>

    <div class="d-flex flex-column gap-2">

        <button type="button" class="btn quick-action-btn" data-bs-toggle="modal" data-bs-target="#assignModal">
            <i class="bi bi-person-check"></i>
            تعيين للموظف
        </button>

        <button type="button" class="btn quick-action-btn" data-bs-toggle="modal" data-bs-target="#internalNoteModal">
            <i class="bi bi-journal-text"></i>
            إضافة ملاحظة داخلية
        </button>

        <button type="button" class="btn quick-action-btn quick-action-danger" data-bs-toggle="modal" data-bs-target="#deleteTicketModal">
            <i class="bi bi-trash"></i>
            حذف الطلب
        </button>

    </div>

</div>



<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">

            <form method="POST" action="<?php echo e(route('tickets.assign', $ticket)); ?>">
                <?php echo csrf_field(); ?>

                <div class="modal-body p-4">

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-person-check text-primary"></i>
                        تعيين الطلب لموظف
                    </h5>

                    <select name="assigned_to" class="form-select">
                        <option value="">-- بدون تعيين --</option>
                        <?php $__currentLoopData = $assignees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($assignee->id); ?>" <?php echo e($ticket->assigned_to == $assignee->id ? 'selected' : ''); ?>>
                                <?php echo e($assignee->name); ?>

                                (<?php echo e($assignee->role === 'admin' ? 'أدمن' : 'مدير'); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                </div>

                <div class="modal-footer border-0 p-3">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i>
                        حفظ التعيين
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>



<div class="modal fade" id="internalNoteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">

            <form method="POST" action="<?php echo e(route('tickets.messages.store', $ticket)); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="is_internal" value="1">

                <div class="modal-body p-4">

                    <h5 class="fw-bold mb-2">
                        <i class="bi bi-journal-text text-warning"></i>
                        إضافة ملاحظة داخلية
                    </h5>

                    <p class="text-muted small mb-3">
                        هذه الملاحظة تظهر للمدراء والأدمن فقط داخل المحادثة، ولا يراها صاحب الطلب.
                    </p>

                    <textarea name="message" rows="4" class="form-control" placeholder="اكتب ملاحظتك الداخلية هنا..." required></textarea>

                </div>

                <div class="modal-footer border-0 p-3">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-warning text-dark">
                        <i class="bi bi-journal-plus"></i>
                        إضافة الملاحظة
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>



<div class="modal fade" id="deleteTicketModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">

            <form method="POST" action="<?php echo e(route('tickets.destroy', $ticket)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>

                <div class="modal-body p-4">
                    <h5 class="fw-bold text-danger mb-2">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        حذف الطلب نهائياً؟
                    </h5>
                    <p class="text-muted small mb-0">
                        سيتم حذف الطلب وكل رسائله ومرفقاته بشكل نهائي ولا يمكن التراجع.
                    </p>
                </div>

                <div class="modal-footer border-0 p-3">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i>
                        حذف نهائياً
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<style>

.quick-action-btn{
    text-align:right;
    background:#f8fafc;
    border:1px solid #eef1f6;
    border-radius:14px;
    padding:11px 15px;
    font-weight:600;
    color:#334155;
    display:flex;
    align-items:center;
    gap:10px;
}

.quick-action-btn:hover{
    background:#eef2ff;
    color:#2563eb;
}

.quick-action-danger{
    color:#dc2626;
}

.quick-action-danger:hover{
    background:#fef2f2;
    color:#dc2626;
}

body.dark-mode .quick-action-btn{
    background:rgba(255,255,255,.04);
    border-color:rgba(255,255,255,.08);
    color:#e2e8f0;
}

</style>
<?php /**PATH /Users/a/Desktop/request-center_3/resources/views/tickets/partials/quick-actions.blade.php ENDPATH**/ ?>