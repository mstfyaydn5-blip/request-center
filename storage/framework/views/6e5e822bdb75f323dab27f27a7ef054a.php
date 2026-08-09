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
                    ? __('messages.today')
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

                    <?php echo e(__('messages.internal_note_badge')); ?>


                </div>

            <?php endif; ?>

            <div class="message-bubble">

            <?php if($message->user_id==auth()->id() || auth()->user()->isAdmin()): ?>

<form
    method="POST"
    action="<?php echo e(route('ticket-messages.destroy',$message)); ?>"
    class="delete-message-form"
    onsubmit="return confirm('<?php echo e(__('messages.delete_message_confirm')); ?>')"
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

        <?php echo e(__('messages.attached_file')); ?>


    </span>

</a>

<?php endif; ?>


<?php if($message->type=="voice"): ?>

<div class="voice-player" data-message-id="<?php echo e($message->id); ?>">

    <button type="button" class="voice-play-btn">
        <i class="bi bi-play-fill"></i>
    </button>

    <div class="voice-progress">
        <div class="voice-progress-fill"></div>
    </div>

    <span class="voice-duration">0:00</span>

    <audio preload="metadata" src="<?php echo e(asset('storage/'.$message->attachment)); ?>"></audio>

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

        <?php echo e(__('messages.no_messages')); ?>


    </h4>

    <p>

        <?php echo e(__('messages.start_first_message')); ?>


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

    display:block;

    text-align:start;

    max-width:62%;

}

.chat-message.me .message-content{

    text-align:end;

}

.message-name{

    font-size:12px;

    font-weight:700;

    color:#2563eb;

    margin-bottom:6px;

}

.internal-note{

    display:flex;

    gap:6px;

    align-items:center;

    width:max-content;

    margin-inline-end:auto;

    padding:5px 12px;

    background:#fff8db;

    color:#8a6b00;

    border-radius:999px;

    margin-bottom:8px;

    font-size:11px;

    font-weight:700;

}

.chat-message.me .internal-note{

    margin-inline-end:0;

    margin-inline-start:auto;

}

.message-bubble{

    position:relative;

    display:inline-block;

    max-width:420px;

    min-width:60px;

    padding:10px 14px;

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

    border-bottom-left-radius:4px;

}

.chat-message.other .message-bubble{

    border-bottom-right-radius:4px;

}

.message-bubble::after{

    content:"";

    position:absolute;

    bottom:-6px;

    width:0;

    height:0;

    border-left:7px solid transparent;

    border-right:7px solid transparent;

    border-top:7px solid #ffffff;

}

.chat-message.me .message-bubble::after{

    left:10px;

    border-top-color:#2563eb;

}

.chat-message.other .message-bubble::after{

    right:10px;

    border-top-color:#ffffff;

}

.message-text{

    font-size:14px;

    line-height:1.55;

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

.voice-player{

    display:flex;

    align-items:center;

    gap:10px;

    min-width:200px;

    padding:2px 0;

}

.voice-player audio{

    display:none;

}

.voice-play-btn{

    width:36px;

    height:36px;

    border:none;

    border-radius:50%;

    background:#2563eb;

    color:#fff;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:16px;

    cursor:pointer;

    flex-shrink:0;

    transition:.15s;

}

.chat-message.me .voice-play-btn{

    background:rgba(255,255,255,.25);

}

.voice-progress{

    flex:1;

    height:5px;

    border-radius:99px;

    background:rgba(0,0,0,.08);

    cursor:pointer;

    position:relative;

    overflow:hidden;

}

.chat-message.me .voice-progress{

    background:rgba(255,255,255,.25);

}

.voice-progress-fill{

    position:absolute;

    inset-inline-start:0;

    top:0;

    height:100%;

    width:0%;

    background:#2563eb;

    border-radius:99px;

    transition:width .1s linear;

}

.chat-message.me .voice-progress-fill{

    background:#fff;

}

.voice-duration{

    font-size:12px;

    font-variant-numeric:tabular-nums;

    color:#64748b;

    flex-shrink:0;

    min-width:32px;

}

.chat-message.me .voice-duration{

    color:rgba(255,255,255,.85);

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

body.dark-mode .message-bubble::after{

    border-top-color:#182741;

}

body.dark-mode .chat-message.me .message-bubble{

    background:#2563eb;

    color:#fff;

}

body.dark-mode .chat-message.me .message-bubble::after{

    border-top-color:#2563eb;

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

</style>

<script>

(() => {

    function formatVoiceTime(totalSeconds) {
        if (!isFinite(totalSeconds) || totalSeconds < 0) totalSeconds = 0;
        totalSeconds = Math.floor(totalSeconds);
        const m = Math.floor(totalSeconds / 60);
        const s = totalSeconds % 60;
        return m + ":" + String(s).padStart(2, "0");
    }

    document.querySelectorAll(".voice-player").forEach((player) => {

        const audio = player.querySelector("audio");
        const playBtn = player.querySelector(".voice-play-btn");
        const progress = player.querySelector(".voice-progress");
        const progressFill = player.querySelector(".voice-progress-fill");
        const durationLabel = player.querySelector(".voice-duration");

        if (!audio || !playBtn) return;

        audio.addEventListener("loadedmetadata", () => {
            if (isFinite(audio.duration)) {
                durationLabel.textContent = formatVoiceTime(audio.duration);
            }
        });

        playBtn.addEventListener("click", () => {

            const alreadyPlaying = !audio.paused;

            // Pause every other voice message currently playing.
            document.querySelectorAll(".voice-player audio").forEach((otherAudio) => {
                if (otherAudio !== audio && !otherAudio.paused) {
                    otherAudio.pause();
                }
            });

            document.querySelectorAll(".voice-play-btn").forEach((btn) => {
                if (btn !== playBtn) {
                    btn.innerHTML = '<i class="bi bi-play-fill"></i>';
                }
            });

            if (alreadyPlaying) {
                audio.pause();
                playBtn.innerHTML = '<i class="bi bi-play-fill"></i>';
            } else {
                audio.play();
                playBtn.innerHTML = '<i class="bi bi-pause-fill"></i>';
            }
        });

        audio.addEventListener("timeupdate", () => {
            if (audio.duration) {
                progressFill.style.width = (audio.currentTime / audio.duration * 100) + "%";
                durationLabel.textContent = formatVoiceTime(audio.currentTime);
            }
        });

        audio.addEventListener("ended", () => {
            playBtn.innerHTML = '<i class="bi bi-play-fill"></i>';
            progressFill.style.width = "0%";
            durationLabel.textContent = formatVoiceTime(audio.duration || 0);
        });

        progress?.addEventListener("click", (e) => {
            const rect = progress.getBoundingClientRect();
            const clickRatio = (e.clientX - rect.left) / rect.width;
            const ratio = Math.min(Math.max(clickRatio, 0), 1);
            if (audio.duration) {
                audio.currentTime = ratio * audio.duration;
            }
        });

    });

})();

</script><?php /**PATH /Users/a/Desktop/request-center_fixed_6/resources/views/tickets/partials/message.blade.php ENDPATH**/ ?>