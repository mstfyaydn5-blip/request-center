<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>إعادة تعيين كلمة المرور</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">

<style>

*{

    margin:0;

    padding:0;

    box-sizing:border-box;

    font-family:'Cairo',sans-serif;

}

body{

    min-height:100vh;

    overflow:hidden;

    background:
    linear-gradient(135deg,#0f172a,#1e293b,#2563eb);

}

.wrapper{

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    padding:30px;

    position:relative;

}

.wrapper::before{

    content:"";

    position:absolute;

    width:420px;

    height:420px;

    background:#2563eb;

    border-radius:50%;

    filter:blur(160px);

    top:-120px;

    right:-120px;

    opacity:.35;

}

.wrapper::after{

    content:"";

    position:absolute;

    width:320px;

    height:320px;

    background:#06b6d4;

    border-radius:50%;

    filter:blur(150px);

    left:-100px;

    bottom:-100px;

    opacity:.30;

}

.reset-card{

    width:1000px;

    max-width:100%;

    min-height:620px;

    border-radius:28px;

    overflow:hidden;

    display:grid;

    grid-template-columns:1fr 480px;

    background:rgba(255,255,255,.08);

    backdrop-filter:blur(25px);

    border:1px solid rgba(255,255,255,.12);

    box-shadow:0 25px 60px rgba(0,0,0,.30);

}

.left-side{

    color:white;

    padding:55px;

    display:flex;

    flex-direction:column;

    justify-content:center;

}

.logo{

    width:85px;

    height:85px;

    border-radius:22px;

    background:rgba(255,255,255,.12);

    display:flex;

    justify-content:center;

    align-items:center;

    font-size:40px;

    margin-bottom:30px;

}

.left-side h1{

    font-size:42px;

    font-weight:800;

    margin-bottom:20px;

}

.left-side p{

    line-height:2;

    color:#dbeafe;

    font-size:17px;

}

.tips{

    margin-top:40px;

}

.tip{

    display:flex;

    gap:14px;

    align-items:center;

    margin-bottom:18px;

}

.tip i{

    width:42px;

    height:42px;

    border-radius:50%;

    background:rgba(255,255,255,.10);

    display:flex;

    justify-content:center;

    align-items:center;

}

.right-side{

    background:white;

    padding:45px;

    display:flex;

    justify-content:center;

    flex-direction:column;

}

.title{

    font-size:32px;

    font-weight:800;

    color:#0f172a;

}

.sub{

    margin:8px 0 30px;

    color:#64748b;

}

.form-group{

    margin-bottom:18px;

}

.form-label{

    display:block;

    margin-bottom:8px;

    font-weight:700;

    color:#334155;

}

.input-box{

    position:relative;

}

.input-box i{

    position:absolute;

    top:50%;

    right:16px;

    transform:translateY(-50%);

    color:#64748b;

}

.form-control{

    height:54px;

    border-radius:14px;

    padding-right:48px;

    padding-left:48px;

}

.form-control:focus{

    border-color:#2563eb;

    box-shadow:0 0 0 4px rgba(37,99,235,.12);

}

.toggle-password{

    position:absolute;

    left:16px;

    top:50%;

    transform:translateY(-50%);

    cursor:pointer;

    color:#64748b;

}

.reset-btn{

    width:100%;

    height:54px;

    border:none;

    border-radius:14px;

    background:#2563eb;

    color:white;

    font-size:17px;

    font-weight:700;

    transition:.25s;

}

.reset-btn:hover{

    background:#1d4ed8;

    transform:translateY(-2px);

}

.back-login{

    margin-top:20px;

    text-align:center;

}

.back-login a{

    text-decoration:none;

    font-weight:700;

    color:#2563eb;

}

.text-danger{

    font-size:13px;

    margin-top:6px;

}

@media(max-width:992px){

.reset-card{

grid-template-columns:1fr;

}

.left-side{

display:none;

}

.right-side{

padding:30px;

}

body{

overflow:auto;

}

}
}

.input-box .toggle-password:hover{

    color:#2563eb;

}

@media(max-width:576px){

.right-side{

padding:22px;

}

.title{

font-size:26px;

}

.form-control{

height:50px;

}

.reset-btn{

height:50px;

}

}

</style>

</head>

<body>

<div class="wrapper">

<div class="reset-card">

<div class="left-side">

<div class="logo">

<i class="bi bi-shield-lock-fill"></i>

</div>

<h1>

إعادة تعيين كلمة المرور

</h1>

<p>

أنشئ كلمة مرور جديدة وآمنة لحسابك حتى تتمكن من متابعة استخدام نظام
<strong>Request Center</strong> بأمان.

</p>

<div class="tips">

<div class="tip">

<i class="bi bi-check-circle-fill"></i>

<span>

استخدم كلمة مرور قوية.

</span>

</div>

<div class="tip">

<i class="bi bi-check-circle-fill"></i>

<span>

لا تشارك كلمة المرور مع أي شخص.

</span>

</div>

<div class="tip">

<i class="bi bi-check-circle-fill"></i>

<span>

احرص على تحديثها بشكل دوري.

</span>

</div>

</div>

</div>

<div class="right-side">

<h2 class="title">

تعيين كلمة مرور جديدة

</h2>

<p class="sub">

أدخل البيانات التالية لإكمال العملية.

</p>

<form method="POST" action="{{ route('password.store') }}">

@csrf

<input
type="hidden"
name="token"
value="{{ $request->route('token') }}">

<div class="form-group">

<label class="form-label">

البريد الإلكتروني

</label>

<div class="input-box">

<i class="bi bi-envelope-fill"></i>

<input

type="email"

name="email"

value="{{ old('email',$request->email) }}"

class="form-control"

required

>

</div>

@error('email')

<div class="text-danger">

{{ $message }}

</div>

@enderror

</div>

<div class="form-group">

    <label class="form-label">
        كلمة المرور الجديدة
    </label>

    <div class="input-box">

        <i class="bi bi-lock-fill"></i>

        <input
            type="password"
            name="password"
            id="password"
            class="form-control"
            required
            autocomplete="new-password"
        >

        <i class="bi bi-eye toggle-password"
           data-target="password"></i>

    </div>

    @error('password')
        <div class="text-danger">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="form-group">

    <label class="form-label">
        تأكيد كلمة المرور
    </label>

    <div class="input-box">

        <i class="bi bi-shield-lock-fill"></i>

        <input
            type="password"
            name="password_confirmation"
            id="password_confirmation"
            class="form-control"
            required
            autocomplete="new-password"
        >

        <i class="bi bi-eye toggle-password"
           data-target="password_confirmation"></i>

    </div>

</div>

<button
    type="submit"
    class="reset-btn">

    <i class="bi bi-check-circle-fill"></i>

    تحديث كلمة المرور

</button>

<div class="back-login">

    <a href="{{ route('login') }}">

        <i class="bi bi-arrow-right"></i>

        العودة إلى تسجيل الدخول

    </a>

</div>

</form>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.querySelectorAll(".toggle-password").forEach(btn=>{

    btn.addEventListener("click",()=>{

        const input=document.getElementById(btn.dataset.target);

        if(input.type==="password"){

            input.type="text";

            btn.classList.remove("bi-eye");

            btn.classList.add("bi-eye-slash");

        }else{

            input.type="password";

            btn.classList.remove("bi-eye-slash");

            btn.classList.add("bi-eye");

        }

    });

});

</script>

</body>

</html>