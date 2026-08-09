<div class="ticket-side-card quick-actions-card">

    <label class="fw-bold small text-muted mb-3 d-block">
        <?php echo e(__('messages.quick_actions')); ?>

    </label>

    <div class="d-flex flex-column gap-2">

        <?php if(in_array($ticket->status, ['resolved', 'closed'])): ?>
            <form method="POST" action="<?php echo e(route('tickets.status.update', $ticket)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <input type="hidden" name="status" value="in_progress">
                <button type="submit" class="btn quick-action-btn quick-action-btn-full">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    <?php echo e(__('messages.reopen_request')); ?>

                </button>
            </form>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('tickets.status.update', $ticket)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <input type="hidden" name="status" value="resolved">
                <button type="submit" class="btn quick-action-btn quick-action-btn-full quick-action-success">
                    <i class="bi bi-check-circle"></i>
                    <?php echo e(__('messages.mark_as_completed')); ?>

                </button>
            </form>
        <?php endif; ?>

        <button type="button" class="btn quick-action-btn" data-open-modal="assignModal">
            <i class="bi bi-person-check"></i>
            <?php echo e(__('messages.assign_to_employee')); ?>

        </button>

        <button type="button" class="btn quick-action-btn" data-open-modal="internalNoteModal">
            <i class="bi bi-journal-text"></i>
            <?php echo e(__('messages.add_internal_note')); ?>

        </button>

        <button type="button" class="btn quick-action-btn quick-action-danger" data-open-modal="deleteTicketModal">
            <i class="bi bi-trash"></i>
            <?php echo e(__('messages.delete_request')); ?>

        </button>

    </div>

</div>



<div class="app-modal" id="assignModal" hidden>
    <div class="app-modal-backdrop" data-close-modal></div>
    <div class="app-modal-dialog">
        <div class="app-modal-content">

            <form method="POST" action="<?php echo e(route('tickets.assign', $ticket)); ?>">
                <?php echo csrf_field(); ?>

                <div class="app-modal-body">

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-person-check text-primary"></i>
                        <?php echo e(__('messages.assign_request_to_employee')); ?>

                    </h5>

                    <select name="assigned_to" class="form-select">
                        <option value=""><?php echo e(__('messages.no_assignment')); ?></option>
                        <?php $__currentLoopData = $assignees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($assignee->id); ?>" <?php echo e($ticket->assigned_to == $assignee->id ? 'selected' : ''); ?>>
                                <?php echo e($assignee->name); ?>

                                (<?php echo e($assignee->role === 'admin' ? __('messages.role_admin') : __('messages.role_manager')); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                </div>

                <div class="app-modal-footer">
                    <button type="button" class="btn btn-light" data-close-modal><?php echo e(__('messages.cancel')); ?></button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i>
                        <?php echo e(__('messages.save_assignment')); ?>

                    </button>
                </div>

            </form>

        </div>
    </div>
</div>



<div class="app-modal" id="internalNoteModal" hidden>
    <div class="app-modal-backdrop" data-close-modal></div>
    <div class="app-modal-dialog">
        <div class="app-modal-content">

            <form method="POST" action="<?php echo e(route('tickets.messages.store', $ticket)); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="is_internal" value="1">

                <div class="app-modal-body">

                    <h5 class="fw-bold mb-2">
                        <i class="bi bi-journal-text text-warning"></i>
                        <?php echo e(__('messages.add_internal_note')); ?>

                    </h5>

                    <p class="text-muted small mb-3">
                        <?php echo e(__('messages.internal_note_hint')); ?>

                    </p>

                    <textarea name="message" rows="4" class="form-control" placeholder="<?php echo e(__('messages.internal_note_placeholder')); ?>" required></textarea>

                </div>

                <div class="app-modal-footer">
                    <button type="button" class="btn btn-light" data-close-modal><?php echo e(__('messages.cancel')); ?></button>
                    <button type="submit" class="btn btn-warning text-dark">
                        <i class="bi bi-journal-plus"></i>
                        <?php echo e(__('messages.add_note')); ?>

                    </button>
                </div>

            </form>

        </div>
    </div>
</div>



<div class="app-modal" id="deleteTicketModal" hidden>
    <div class="app-modal-backdrop" data-close-modal></div>
    <div class="app-modal-dialog">
        <div class="app-modal-content">

            <form method="POST" action="<?php echo e(route('tickets.destroy', $ticket)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>

                <div class="app-modal-body">
                    <h5 class="fw-bold text-danger mb-2">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <?php echo e(__('messages.delete_request_confirm_title')); ?>

                    </h5>
                    <p class="text-muted small mb-0">
                        <?php echo e(__('messages.delete_request_confirm_body')); ?>

                    </p>
                </div>

                <div class="app-modal-footer">
                    <button type="button" class="btn btn-light" data-close-modal><?php echo e(__('messages.cancel')); ?></button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i>
                        <?php echo e(__('messages.delete_permanently')); ?>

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

.quick-action-btn-full{
    justify-content:center;
    text-align:center;
    color:#0f172a;
}

.quick-action-success{
    background:#ecfdf5;
    border-color:#bbf7d0;
    color:#15803d;
}

.quick-action-success:hover{
    background:#dcfce7;
    color:#15803d;
}

/* Self-contained modal system (no dependency on Bootstrap's JS bundle) */

.app-modal{
    position:fixed;
    inset:0;
    z-index:1080;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
}

.app-modal[hidden]{
    display:none;
}

.app-modal-backdrop{
    position:absolute;
    inset:0;
    background:rgba(15,23,42,.55);
}

.app-modal-dialog{
    position:relative;
    width:100%;
    max-width:480px;
}

.app-modal-content{
    background:#fff;
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 25px 60px rgba(0,0,0,.25);
}

.app-modal-body{
    padding:26px;
}

.app-modal-footer{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    padding:16px 26px;
    border-top:1px solid #eef1f6;
}

body.dark-mode .app-modal-content{
    background:#182741;
    color:#e8edf7;
}

body.dark-mode .app-modal-footer{
    border-color:rgba(255,255,255,.08);
}

</style>

<script>

document.querySelectorAll("[data-open-modal]").forEach((trigger) => {
    trigger.addEventListener("click", () => {
        const modal = document.getElementById(trigger.dataset.openModal);
        if (modal) {
            modal.hidden = false;
            document.body.style.overflow = "hidden";
        }
    });
});

document.querySelectorAll(".app-modal").forEach((modal) => {
    modal.querySelectorAll("[data-close-modal]").forEach((closer) => {
        closer.addEventListener("click", () => {
            modal.hidden = true;
            document.body.style.overflow = "";
        });
    });
});

document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
        document.querySelectorAll(".app-modal:not([hidden])").forEach((modal) => {
            modal.hidden = true;
        });
        document.body.style.overflow = "";
    }
});

</script>
<?php /**PATH /Users/a/Desktop/request-center_fixed_6/resources/views/tickets/partials/quick-actions.blade.php ENDPATH**/ ?>