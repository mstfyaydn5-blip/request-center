<form
    id="messageForm"
    action="<?php echo e(route('tickets.messages.store',$ticket)); ?>"
    method="POST"
    enctype="multipart/form-data"
>

<?php echo csrf_field(); ?>

<input
    type="hidden"
    name="type"
    id="messageType"
    value="text"
>

<div
    id="voiceStatus"
    class="voice-status"
    hidden
>

    <i class="bi bi-mic-fill voice-pulse-icon"></i>

    <span>

        <?php echo e(__('messages.recording_message')); ?>


    </span>

    <span id="voiceTimer" class="voice-timer">00:00</span>

    <button
        type="button"
        id="voiceCancelBtn"
        class="voice-cancel-btn"
        title="<?php echo e(__('messages.cancel')); ?>"
    >

        <i class="bi bi-trash3"></i>

    </button>

    <button
        type="button"
        id="voiceSendBtn"
        class="voice-send-btn"
        title="<?php echo e(__('messages.submit_request')); ?>"
    >

        <i class="bi bi-send-fill"></i>

    </button>

</div>

<div class="message-form">

    <div class="emoji-wrapper">

        <button
            type="button"
            id="emojiBtn"
            class="chat-icon"
        >

            😊

        </button>

        <div
            id="emojiPanel"
            class="emoji-panel"
            hidden
        >

            <span class="emoji-option">😀</span>
            <span class="emoji-option">😁</span>
            <span class="emoji-option">😂</span>
            <span class="emoji-option">😍</span>
            <span class="emoji-option">❤️</span>
            <span class="emoji-option">👍</span>
            <span class="emoji-option">👏</span>
            <span class="emoji-option">🔥</span>
            <span class="emoji-option">😢</span>
            <span class="emoji-option">🙏</span>
            <span class="emoji-option">🎉</span>
            <span class="emoji-option">💯</span>

        </div>

    </div>

    <label class="chat-icon">

        <i class="bi bi-paperclip"></i>

        <input
            hidden
            id="attachment"
            type="file"
            name="attachment"
        >

    </label>

    <button
        id="voiceBtn"
        class="chat-icon"
        type="button"
    >

        <i class="bi bi-mic-fill"></i>

    </button>

    <input
        id="messageInput"
        class="chat-input"
        type="text"
        name="message"
        placeholder="<?php echo e(__('messages.type_message_placeholder')); ?>"
        autocomplete="off"
    >

    <button
        class="send-btn"
        type="submit"
    >

        <i class="bi bi-send-fill"></i>

    </button>

</div>

<div
    id="attachmentPreview"
    class="attachment-preview"
    hidden
>

    <i class="bi bi-paperclip"></i>

    <span id="attachmentPreviewName"></span>

    <button
        type="button"
        id="attachmentClearBtn"
    >

        <i class="bi bi-x-lg"></i>

    </button>

</div>

</form>

<style>

.message-form{

display:flex;
align-items:center;
gap:10px;

}

.chat-input{

flex:1;
height:46px;

padding:0 18px;

border:1px solid #dbe3ef;

border-radius:30px;

background:#f8fafc;

font-size:14px;

outline:none;

transition:.2s;

}

.chat-input:focus{

background:#fff;

border-color:#2563eb;

box-shadow:0 0 0 4px rgba(37,99,235,.08);

}

.chat-icon{

width:44px;
height:44px;

border:none;

border-radius:50%;

background:#f1f5f9;

display:flex;

justify-content:center;

align-items:center;

cursor:pointer;

font-size:18px;

transition:.2s;

color:#475569;

flex-shrink:0;

}

.chat-icon:hover{

background:#2563eb;

color:#fff;

}

.send-btn{

width:48px;
height:48px;

border:none;

border-radius:50%;

background:#2563eb;

color:#fff;

font-size:18px;

display:flex;

justify-content:center;

align-items:center;

cursor:pointer;

transition:.2s;

flex-shrink:0;

}

.send-btn:hover{

transform:scale(1.05);

}

.emoji-wrapper{

position:relative;

}

.emoji-panel{

position:absolute;

bottom:55px;

right:0;

display:grid;

grid-template-columns:repeat(4,1fr);

gap:6px;

padding:12px;

background:#fff;

border-radius:16px;

box-shadow:0 12px 30px rgba(0,0,0,.12);

border:1px solid #e5e7eb;

width:180px;

z-index:999;

}

.emoji-option{

font-size:20px;

cursor:pointer;

text-align:center;

padding:6px;

border-radius:8px;

transition:.15s;

}

.emoji-option:hover{

background:#f3f4f6;

}

.voice-status{

display:flex;

align-items:center;

gap:10px;

padding:12px 16px;

margin-bottom:12px;

border-radius:12px;

background:#fff1f2;

color:#dc2626;

font-weight:600;

}

.voice-pulse-icon{

animation:voicePulse 1.2s ease-in-out infinite;

}

@keyframes voicePulse{

0%,100%{ opacity:1; transform:scale(1); }

50%{ opacity:.5; transform:scale(1.15); }

}

.voice-timer{

font-variant-numeric:tabular-nums;

color:#64748b;

font-weight:700;

}

.voice-cancel-btn{

margin-inline-start:auto;

width:36px;

height:36px;

border:none;

border-radius:50%;

background:#fff;

cursor:pointer;

font-size:15px;

color:#dc2626;

display:flex;

align-items:center;

justify-content:center;

flex-shrink:0;

}

.voice-send-btn{

width:36px;

height:36px;

border:none;

border-radius:50%;

background:#16a34a;

cursor:pointer;

font-size:14px;

color:#fff;

display:flex;

align-items:center;

justify-content:center;

flex-shrink:0;

}

.message-form.is-recording .chat-icon,

.message-form.is-recording .chat-input{

display:none;

}

.message-form.is-recording #voiceBtn{

background:#dc2626;

color:#fff;

}

.attachment-preview{

display:flex;

align-items:center;

gap:8px;

margin-top:10px;

padding:10px 14px;

border-radius:12px;

background:#eef4ff;

color:#2563eb;

width:fit-content;

}

.attachment-preview button{

border:none;

background:none;

cursor:pointer;

color:#64748b;

}

</style>

<script>

(() => {

const form=document.getElementById("messageForm");
const input=document.getElementById("messageInput");

const attachment=document.getElementById("attachment");
const preview=document.getElementById("attachmentPreview");
const previewName=document.getElementById("attachmentPreviewName");
const clearBtn=document.getElementById("attachmentClearBtn");

const type=document.getElementById("messageType");

const emojiBtn=document.getElementById("emojiBtn");
const emojiPanel=document.getElementById("emojiPanel");

attachment?.addEventListener("change",()=>{

    if(!attachment.files.length){

        preview.hidden=true;
        type.value="text";
        return;

    }

    preview.hidden=false;

    previewName.innerText=attachment.files[0].name;

    const file=attachment.files[0];

    if(file.type.startsWith("image/")){

        type.value="image";

    }else if(file.type.startsWith("audio/")){

        type.value="voice";

    }else{

        type.value="file";

    }

});

clearBtn?.addEventListener("click",()=>{

    attachment.value="";

    preview.hidden=true;

    type.value="text";

});

emojiBtn?.addEventListener("click",(e)=>{

    e.stopPropagation();

    emojiPanel.hidden=!emojiPanel.hidden;

});

document.querySelectorAll(".emoji-option").forEach(item=>{

    item.addEventListener("click",()=>{

        input.value+=item.textContent;

        input.focus();

        emojiPanel.hidden=true;

    });

});

document.addEventListener("click",(e)=>{

    if(!emojiPanel.contains(e.target) && e.target!==emojiBtn){

        emojiPanel.hidden=true;

    }

});

window.scrollChatToBottom?.();

// ================== Voice recording (WhatsApp-style) ==================

const voiceBtn = document.getElementById("voiceBtn");
const voiceStatus = document.getElementById("voiceStatus");
const voiceTimer = document.getElementById("voiceTimer");
const voiceCancelBtn = document.getElementById("voiceCancelBtn");
const voiceSendBtn = document.getElementById("voiceSendBtn");
const messageFormRow = document.querySelector(".message-form");

let mediaRecorder = null;
let recordedChunks = [];
let mediaStream = null;
let recordingSeconds = 0;
let recordingTimerId = null;
let isRecording = false;

function formatSeconds(totalSeconds) {
    const m = Math.floor(totalSeconds / 60);
    const s = totalSeconds % 60;
    return String(m).padStart(2, "0") + ":" + String(s).padStart(2, "0");
}

function resetVoiceUi() {
    isRecording = false;
    recordedChunks = [];
    recordingSeconds = 0;

    if (recordingTimerId) {
        clearInterval(recordingTimerId);
        recordingTimerId = null;
    }

    if (voiceTimer) voiceTimer.textContent = "00:00";

    voiceStatus.hidden = true;
    messageFormRow?.classList.remove("is-recording");

    if (mediaStream) {
        mediaStream.getTracks().forEach(track => track.stop());
        mediaStream = null;
    }
}

async function startRecording() {

    if (!navigator.mediaDevices?.getUserMedia || typeof MediaRecorder === "undefined") {
        alert(<?php echo json_encode(__('messages.voice_not_supported'), 15, 512) ?>);
        return;
    }

    try {
        mediaStream = await navigator.mediaDevices.getUserMedia({ audio: true });
    } catch (err) {
        alert(<?php echo json_encode(__('messages.mic_permission_needed'), 15, 512) ?>);
        return;
    }

    const mimeType = MediaRecorder.isTypeSupported("audio/webm")
        ? "audio/webm"
        : (MediaRecorder.isTypeSupported("audio/mp4") ? "audio/mp4" : "");

    mediaRecorder = mimeType
        ? new MediaRecorder(mediaStream, { mimeType })
        : new MediaRecorder(mediaStream);

    recordedChunks = [];

    mediaRecorder.addEventListener("dataavailable", (e) => {
        if (e.data && e.data.size > 0) {
            recordedChunks.push(e.data);
        }
    });

    mediaRecorder.start();
    isRecording = true;
    recordingSeconds = 0;

    voiceStatus.hidden = false;
    messageFormRow?.classList.add("is-recording");

    recordingTimerId = setInterval(() => {
        recordingSeconds++;
        if (voiceTimer) voiceTimer.textContent = formatSeconds(recordingSeconds);
    }, 1000);
}

function stopRecordingAndSend() {

    if (!mediaRecorder || mediaRecorder.state === "inactive") {
        resetVoiceUi();
        return;
    }

    mediaRecorder.addEventListener("stop", () => {

        const blob = new Blob(recordedChunks, { type: mediaRecorder.mimeType || "audio/webm" });

        if (blob.size === 0) {
            resetVoiceUi();
            return;
        }

        const extension = (mediaRecorder.mimeType || "audio/webm").includes("mp4") ? "m4a" : "webm";
        const file = new File([blob], "voice-message." + extension, { type: blob.type });

        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        attachment.files = dataTransfer.files;
        type.value = "voice";

        resetVoiceUi();

        form.requestSubmit ? form.requestSubmit() : form.submit();

    }, { once: true });

    mediaRecorder.stop();
}

function cancelRecording() {

    if (mediaRecorder && mediaRecorder.state !== "inactive") {
        // Discard chunks so the "stop" handler (if any) has nothing to send.
        recordedChunks = [];
        mediaRecorder.stop();
    }

    resetVoiceUi();
}

voiceBtn?.addEventListener("click", () => {
    if (isRecording) {
        stopRecordingAndSend();
    } else {
        startRecording();
    }
});

voiceSendBtn?.addEventListener("click", () => {
    stopRecordingAndSend();
});

voiceCancelBtn?.addEventListener("click", () => {
    cancelRecording();
});

})();

</script><?php /**PATH /Users/a/Desktop/request-center_fixed_6/resources/views/tickets/partials/message-form.blade.php ENDPATH**/ ?>