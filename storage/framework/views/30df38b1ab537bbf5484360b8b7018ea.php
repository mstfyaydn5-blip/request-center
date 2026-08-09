<?php
    $lastDate = null;
?>

<?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

    <?php
        $msgDate = $message->created_at->format('Y-m-d');
    ?>

    <?php if($msgDate !== $lastDate): ?>

        <div class="chat-date">

            <span>

                <?php echo e($message->created_at->isToday()
                    ? 'اليوم'
                    : $message->created_at->translatedFormat('d F Y')); ?>


            </span>

        </div>

        <?php
            $lastDate = $msgDate;
        ?>

    <?php endif; ?>

    <div class="chat-message <?php echo e($message->user_id == auth()->id() ? 'me' : 'other'); ?> <?php echo e($message->is_internal ? 'internal' : ''); ?>">

        <?php if($message->user_id != auth()->id()): ?>

            <div class="message-avatar">

                <?php echo e(strtoupper(substr($message->user->name,0,1))); ?>


            </div>

        <?php endif; ?>

        <div class="message-content">

            <?php if($message->user_id != auth()->id()): ?>

                <div class="message-name">

                    <?php echo e($message->user->name); ?>


                </div>

            <?php endif; ?>

            <?php if($message->is_internal): ?>

                <div class="internal-note">

                    <i class="bi bi-lock-fill"></i>

                    ملاحظة داخلية

                </div>

            <?php endif; ?>

            <div class="message-bubble">

            <?php if($message->user_id==auth()->id() || auth()->user()->isAdmin()): ?>

<form
    method="POST"
    action="<?php echo e(route('ticket-messages.destroy',$message)); ?>"
    class="delete-message-form"
    onsubmit="return confirm('هل تريد حذف الرسالة؟')"
>

    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>

    <button
        type="submit"
        class="delete-message-btn"
    >

        <i class="bi bi-trash"></i>

    </button>

</form>

<?php endif; ?>


<?php if($message->type=="text"): ?>

<div class="message-text">

<?php echo nl2br(e($message->message)); ?>


</div>

<?php endif; ?>


<?php if($message->type=="image"): ?>

<a
    href="<?php echo e(asset('storage/'.$message->attachment)); ?>"
    target="_blank"
    class="message-image"
>

    <img
        src="<?php echo e(asset('storage/'.$message->attachment)); ?>"
        alt=""
        loading="lazy"
    >

</a>

<?php endif; ?>


<?php if($message->type=="file"): ?>

<a
    href="<?php echo e(asset('storage/'.$message->attachment)); ?>"
    target="_blank"
    class="message-file"
>

    <i class="bi bi-file-earmark-fill"></i>

    <span>

        ملف مرفق

    </span>

</a>

<?php endif; ?>


<?php if($message->type=="voice"): ?>

<div class="message-voice">

    <i class="bi bi-mic-fill"></i>

    <audio controls preload="metadata">

        <source
            src="<?php echo e(asset('storage/'.$message->attachment)); ?>"
            type="audio/webm"
        >

    </audio>

</div>

<?php endif; ?>


<div class="message-time">

    <?php echo e($message->created_at->format('H:i')); ?>


    <?php if($message->user_id==auth()->id()): ?>

        <?php if($message->seen): ?>

            <i class="bi bi-check2-all"></i>

        <?php else: ?>

            <i class="bi bi-check2"></i>

        <?php endif; ?>

    <?php endif; ?>

</div>

</div>

</div>

<?php if($message->user_id==auth()->id()): ?>

<div class="message-avatar my-avatar">

<?php echo e(strtoupper(substr($message->user->name,0,1))); ?>


</div>

<?php endif; ?>

</div>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

<div class="chat-empty">

    <div class="chat-empty-icon">

        <i class="bi bi-chat-dots"></i>

    </div>

    <h4>

        لا توجد رسائل

    </h4>

    <p>

        ابدأ أول رسالة داخل هذه التذكرة.

    </p>

</div>

<?php endif; ?>

<style>

.chat-date{

    display:flex;
    align-items:center;
    gap:14px;
    margin:22px 0;

}

.chat-date::before,
.chat-date::after{

    content:"";
    flex:1;
    height:1px;
    background:#dbe3ef;

}

.chat-date span{

    padding:6px 16px;
    border-radius:30px;
    background:#eef3fb;
    color:#64748b;
    font-size:12px;
    font-weight:700;

}

.chat-message{

    display:flex;
    gap:12px;
    align-items:flex-end;
    margin-bottom:16px;

}

.chat-message.me{

    justify-content:flex-end;

}

.chat-message.other{

    justify-content:flex-start;

}

.message-avatar{

    width:42px;
    height:42px;

    border-radius:50%;

    background:#2563eb;

    color:#fff;

    display:flex;

    align-items:center;

    justify-content:center;

    font-weight:700;

    flex-shrink:0;

}

.my-avatar{

    background:#1e293b;

}

.message-content{

    display:flex;

    flex-direction:column;

    max-width:70%;

}

.message-name{

    font-size:12px;

    font-weight:700;

    color:#2563eb;

    margin-bottom:6px;

}

.internal-note{

    display:inline-flex;

    gap:6px;

    align-items:center;

    width:max-content;

    padding:5px 12px;

    background:#fff8db;

    color:#8a6b00;

    border-radius:999px;

    margin-bottom:8px;

    font-size:11px;

    font-weight:700;

}

.message-bubble{

    position:relative;

    display:inline-block;

    width:fit-content;

    max-width:520px;

    min-width:80px;

    padding:12px 15px;

    border-radius:18px;

    background:#ffffff;

    border:1px solid #e5e7eb;

    box-shadow:0 3px 12px rgba(0,0,0,.05);

    word-break:break-word;

    overflow-wrap:anywhere;

}

.chat-message.me .message-bubble{

    background:#2563eb;

    color:#fff;

    border:none;

    border-bottom-right-radius:6px;

}

.chat-message.other .message-bubble{

    border-bottom-left-radius:6px;

}

.message-text{

    font-size:14px;

    line-height:1.8;

    white-space:pre-wrap;

    word-break:break-word;

    overflow-wrap:anywhere;

}

.message-time{

    margin-top:8px;

    display:flex;

    justify-content:flex-end;

    align-items:center;

    gap:6px;

    font-size:11px;

    opacity:.75;

}

.chat-message.me .message-time{

    color:#fff;

}

.message-image img{

    display:block;

    max-width:280px;

    border-radius:12px;

}

.message-file{

    display:flex;

    align-items:center;

    gap:10px;

    text-decoration:none;

    color:inherit;

    font-weight:600;

}

.message-file i{

    font-size:22px;

}

.message-voice{

    display:flex;

    align-items:center;

    gap:10px;

}

.message-voice audio{

    max-width:240px;

}

.delete-message-form{

    position:absolute;

    top:-10px;

    right:-10px;

    opacity:0;

    transition:.2s;

}

.chat-message.me .delete-message-form{

    left:-10px;

    right:auto;

}

.chat-message:hover .delete-message-form{

    opacity:1;

}

.delete-message-btn{

    width:28px;

    height:28px;

    border:none;

    border-radius:50%;

    background:#fff;

    color:#64748b;

    cursor:pointer;

    box-shadow:0 4px 10px rgba(0,0,0,.15);

}

.delete-message-btn:hover{

    background:#ef4444;

    color:#fff;

}

.chat-empty{

    display:flex;

    flex-direction:column;

    align-items:center;

    justify-content:center;

    text-align:center;

    padding:70px 20px;

    color:#94a3b8;

}

.chat-empty-icon{

    width:74px;

    height:74px;

    border-radius:50%;

    background:#eef4ff;

    color:#2563eb;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:30px;

    margin-bottom:16px;

}

.chat-empty h4{

    margin-bottom:6px;

    font-size:18px;

    font-weight:700;

    color:#334155;

}

.chat-empty p{

    margin:0;

    font-size:14px;

}

@media(max-width:768px){

    .message-content{

        max-width:88%;

    }

    .message-bubble{

        max-width:100%;

    }

    .message-image img{

        max-width:220px;

    }

}

body.dark-mode .message-bubble{

    background:#182741;

    color:#e8edf7;

    border-color:rgba(255,255,255,.08);

}

body.dark-mode .chat-message.me .message-bubble{

    background:#2563eb;

    color:#fff;

}

body.dark-mode .message-name{

    color:#8db7ff;

}

body.dark-mode .chat-date span{

    background:#223454;

    color:#cbd5e1;

}

body.dark-mode .delete-message-btn{

    background:#223454;

    color:#cbd5e1;

}

body.dark-mode .delete-message-btn:hover{

    background:#ef4444;

    color:#fff;

}

</style><?php /**PATH /Users/a/Desktop/request-center_3/resources/views/tickets/partials/message.blade.php ENDPATH**/ ?>