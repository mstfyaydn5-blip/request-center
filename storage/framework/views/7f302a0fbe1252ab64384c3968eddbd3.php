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

    <i class="bi bi-mic-fill"></i>

    <span>

        جاري تسجيل الرسالة...

    </span>

    <button
        type="button"
        id="voiceCancelBtn"
        class="voice-cancel-btn"
    >

        <i class="bi bi-x-lg"></i>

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
        placeholder="اكتب رسالتك..."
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

.voice-cancel-btn{

margin-right:auto;

border:none;

background:none;

cursor:pointer;

font-size:16px;

color:#dc2626;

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

})();

</script><?php /**PATH /Users/a/Desktop/request-center_3/resources/views/tickets/partials/message-form.blade.php ENDPATH**/ ?>