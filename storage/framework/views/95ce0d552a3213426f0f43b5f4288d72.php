<div class="chat-wrapper">

    <!-- Header -->

    <div class="chat-header">

        <div class="chat-user">

            <div class="chat-avatar">
                <?php echo e(strtoupper(substr($ticket->user->name,0,1))); ?>

            </div>

            <div>

                <h3 class="chat-title">

                    <?php echo e($ticket->title); ?>


                </h3>

                <div class="chat-meta">

                    <span>

                        <i class="bi bi-person"></i>

                        <?php echo e($ticket->user->name); ?>


                    </span>

                    <span>

                        <i class="bi bi-clock-history"></i>

                        <?php echo e($ticket->created_at->diffForHumans()); ?>


                    </span>

                </div>

            </div>

        </div>

        <div class="chat-status">

            <?php switch($ticket->status):

                case ('new'): ?>

                    <span class="badge bg-primary">
                        <?php echo e(__('messages.status_new')); ?>

                    </span>

                <?php break; ?>

                <?php case ('in_progress'): ?>

                    <span class="badge bg-warning text-dark">
                        <?php echo e(__('messages.status_in_progress')); ?>

                    </span>

                <?php break; ?>

                <?php case ('waiting_employee'): ?>

                    <span class="badge bg-info text-dark">
                        <?php echo e(__('messages.status_waiting_employee')); ?>

                    </span>

                <?php break; ?>

                <?php case ('resolved'): ?>

                    <span class="badge bg-success">
                        <?php echo e(__('messages.status_resolved')); ?>

                    </span>

                <?php break; ?>

                <?php case ('closed'): ?>

                    <span class="badge bg-secondary">
                        <?php echo e(__('messages.status_closed')); ?>

                    </span>

                <?php break; ?>

            <?php endswitch; ?>

        </div>

    </div>

    <!-- Messages -->

    <div
        class="chat-body"
        id="chatBody"
    >

        <div class="messages-container">

            <?php echo $__env->make('tickets.partials.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        </div>

    </div>

    <!-- Footer -->

    <div class="chat-footer">

        <?php echo $__env->make('tickets.partials.message-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    </div>

</div>

<style>

    .chat-wrapper{

    display:flex;
    flex-direction:column;

    width:100%;
    height:100%;

    min-height:0;

    background:#fff;

    border-radius:18px;

    overflow:hidden;

    border:1px solid #e5e7eb;

    box-shadow:0 10px 30px rgba(0,0,0,.05);

}

.chat-header{

    flex:0 0 auto;

    height:82px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:18px 22px;

    background:#fff;

    border-bottom:1px solid #e5e7eb;

}

.chat-user{

    display:flex;

    align-items:center;

    gap:14px;

}

.chat-avatar{

    width:50px;

    height:50px;

    border-radius:50%;

    background:#2563eb;

    color:#fff;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:18px;

    font-weight:700;

}

.chat-title{

    margin:0;

    font-size:18px;

    font-weight:800;

    color:#0f172a;

}

.chat-meta{

    display:flex;

    gap:16px;

    margin-top:6px;

    font-size:13px;

    color:#64748b;

}

.chat-meta span{

    display:flex;

    align-items:center;

    gap:5px;

}

.chat-status .badge{

    padding:9px 16px;

    border-radius:999px;

    font-size:12px;

}

.chat-body{

    flex:1;

    min-height:0;

    overflow-y:auto;

    overflow-x:hidden;

    background:#f8fafc;

    padding:24px;

}

.messages-container{

    display:flex;

    flex-direction:column;

    width:100%;

    min-height:100%;

}

.chat-footer{

    flex:0 0 auto;

    padding:18px;

    background:#fff;

    border-top:1px solid #e5e7eb;

}

.chat-body::-webkit-scrollbar{

    width:8px;

}

.chat-body::-webkit-scrollbar-thumb{

    background:#cbd5e1;

    border-radius:20px;

}

.chat-body::-webkit-scrollbar-track{

    background:transparent;

}

</style>

<script>

function scrollChatToBottom(smooth = false){

    const chat = document.getElementById("chatBody");

    if(!chat) return;

    if(smooth){

        chat.scrollTo({

            top: chat.scrollHeight,

            behavior: "smooth"

        });

    }else{

        chat.scrollTop = chat.scrollHeight;

    }

}

window.scrollChatToBottom = scrollChatToBottom;

document.addEventListener("DOMContentLoaded",function(){

    scrollChatToBottom(false);

    const container = document.querySelector(".messages-container");

    if(container){

        const observer = new MutationObserver(function(){

            scrollChatToBottom(true);

        });

        observer.observe(container,{

            childList:true,

            subtree:true

        });

    }

});

</script><?php /**PATH /Users/a/Desktop/request-center_fixed_6/resources/views/tickets/partials/chat.blade.php ENDPATH**/ ?>