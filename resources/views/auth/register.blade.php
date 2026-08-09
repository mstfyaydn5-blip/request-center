<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width,initial-scale=1">

    <title>إنشاء حساب | Request Center</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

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
    radial-gradient(circle at top right,#3b82f655 0%,transparent 35%),
    radial-gradient(circle at bottom left,#06b6d455 0%,transparent 35%),
    linear-gradient(135deg,#0f172a,#16213d,#2563eb);

}

.register-page{

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    padding:25px;

    position:relative;

}

.bg-circle{

    position:absolute;

    border-radius:50%;

    filter:blur(100px);

    opacity:.45;

    animation:float 10s ease-in-out infinite;

}

.bg1{

    width:320px;

    height:320px;

    background:#3b82f6;

    top:-100px;

    right:-100px;

}

.bg2{

    width:260px;

    height:260px;

    background:#06b6d4;

    left:-80px;

    bottom:-80px;

}

.bg3{

    width:220px;

    height:220px;

    background:#60a5fa;

    left:45%;

    top:45%;

}

@keyframes float{

0%{transform:translateY(0);}
50%{transform:translateY(-25px);}
100%{transform:translateY(0);}

}

.register-card{

    width:1050px;

    max-width:100%;

    min-height:640px;

    display:grid;

    grid-template-columns:1fr 470px;

    border-radius:28px;

    overflow:hidden;

    backdrop-filter:blur(30px);

    background:rgba(255,255,255,.08);

    border:1px solid rgba(255,255,255,.12);

    box-shadow:0 25px 70px rgba(0,0,0,.30);

}

.left-side{

    color:white;

    padding:55px;

    display:flex;

    flex-direction:column;

    justify-content:center;

}

.logo{

    width:75px;

    height:75px;

    border-radius:22px;

    background:rgba(255,255,255,.10);

    display:flex;

    justify-content:center;

    align-items:center;

    font-size:34px;

    margin-bottom:25px;

}

.left-side h1{

    font-size:44px;

    font-weight:800;

    margin-bottom:18px;

}

.left-side p{

    font-size:17px;

    line-height:1.9;

    opacity:.92;

}

.features{

    margin-top:35px;

    display:grid;

    gap:15px;

}

.feature{

    display:flex;

    align-items:center;

    gap:14px;

    font-size:16px;

}

.feature i{

    width:42px;

    height:42px;

    border-radius:50%;

    background:rgba(255,255,255,.12);

    display:flex;

    justify-content:center;

    align-items:center;

}

.right-side{

    background:white;

    padding:40px;

    display:flex;

    justify-content:center;

    flex-direction:column;

}

.title{

    font-size:42px;

    font-weight:800;

    color:#0f172a;

}

.sub{

    color:#64748b;

    margin:8px 0 28px;

    font-size:15px;

}

.form-group{

    margin-bottom:16px;

}

.form-label{

    display:block;

    margin-bottom:7px;

    font-weight:700;

    color:#334155;

    font-size:15px;

}

.input-box{

    position:relative;

}

.input-box i{

    position:absolute;

    right:16px;

    top:50%;

    transform:translateY(-50%);

    color:#64748b;

    font-size:16px;

}

.form-control{

    width:100%;

    height:52px;

    border-radius:14px;

    border:1px solid #dbe4ef;

    padding:0 48px;

    font-size:15px;

    transition:.25s;

    outline:none;

}

.form-control:focus{

    border-color:#2563eb;

    box-shadow:0 0 0 4px rgba(37,99,235,.10);

}

.toggle-password{

    position:absolute;

    left:16px;

    top:50%;

    transform:translateY(-50%);

    cursor:pointer;

    color:#64748b;

}

.register-btn{

    width:100%;

    height:54px;

    border:none;

    border-radius:14px;

    background:linear-gradient(135deg,#2563eb,#1d4ed8);

    color:white;

    font-size:17px;

    font-weight:700;

    cursor:pointer;

    transition:.25s;

}

.register-btn:hover{

    transform:translateY(-2px);

    box-shadow:0 18px 35px rgba(37,99,235,.35);

}

.login-link{

    margin-top:18px;

    text-align:center;

    font-size:15px;

}

.login-link a{

    color:#2563eb;

    text-decoration:none;

    font-weight:700;

}

.login-link a:hover{

    text-decoration:underline;

}

.text-danger{

    color:#dc2626;

    font-size:13px;

    margin-top:5px;

}

@media(max-width:992px){

body{

    overflow:auto;

}

.register-page{

    padding:18px;

}

.register-card{

    width:100%;

    min-height:auto;

    grid-template-columns:1fr;

}

.left-side{

    display:none;

}

.right-side{

    padding:30px 24px;

}

.title{

    font-size:34px;

}

.form-control{

    height:50px;

}

.register-btn{

    height:50px;

}

}

</style>

</head>

<body>

<div class="register-page">

    <div class="bg-circle bg1"></div>
    <div class="bg-circle bg2"></div>
    <div class="bg-circle bg3"></div>

    <div class="register-card">

        <div class="left-side">

            <div class="logo">

                <i class="bi bi-building"></i>

            </div>

            <h1>Request Center</h1>

            <p>

                أنشئ حسابك للوصول إلى نظام إدارة الطلبات والدعم الفني.

            </p>

            <div class="features">

                <div class="feature">

                    <i class="bi bi-chat-dots-fill"></i>

                    محادثات مباشرة بين الموظفين

                </div>

                <div class="feature">

                    <i class="bi bi-folder-fill"></i>

                    رفع ملفات وصور

                </div>

                <div class="feature">

                    <i class="bi bi-shield-check"></i>

                    صلاحيات حسب الدور

                </div>

                <div class="feature">

                    <i class="bi bi-speedometer2"></i>

                    متابعة الطلبات لحظة بلحظة

                </div>

            </div>

        </div>

        <div class="right-side">

            <h2 class="title">

                إنشاء حساب

            </h2>

            <p class="sub">

                أدخل معلوماتك لإنشاء حساب جديد

            </p>

            <form method="POST"
                  action="{{ route('register') }}"
                  id="registerForm">

                @csrf

                @unless($isFirstUser)

                <div class="form-group">

                    <label class="form-label">

                        كود الدعوة

                    </label>

                    <div class="input-box">

                        <i class="bi bi-key-fill"></i>

                        <input
                            type="text"
                            class="form-control"
                            name="invite_code"
                            value="{{ old('invite_code') }}"
                            required
                        >

                    </div>

                    @error('invite_code')

                    <div class="text-danger">

                        {{ $message }}

                    </div>

                    @enderror

                </div>

                @endunless

                <div class="form-group">

                    <label class="form-label">

                        الاسم الكامل

                    </label>

                    <div class="input-box">

                        <i class="bi bi-person-fill"></i>

                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            value="{{ old('name') }}"
                            required
                        >

                    </div>

                    @error('name')

                    <div class="text-danger">

                        {{ $message }}

                    </div>

                    @enderror

                </div>

                <div class="form-group">

                    <label class="form-label">

                        البريد الإلكتروني

                    </label>

                    <div class="input-box">

                        <i class="bi bi-envelope-fill"></i>

                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            value="{{ old('email') }}"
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

                        كلمة المرور

                    </label>

                    <div class="input-box">

                        <i class="bi bi-lock-fill"></i>

                        <input
                            type="password"
                            id="password"
                            class="form-control"
                            name="password"
                            required
                        >

                        <span class="toggle-password"
                              onclick="togglePassword('password',this)">

                            <i class="bi bi-eye"></i>

                        </span>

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

                        <i class="bi bi-lock-fill"></i>

                        <input
                            type="password"
                            id="password_confirmation"
                            class="form-control"
                            name="password_confirmation"
                            required
                        >

                        <span class="toggle-password"
                              onclick="togglePassword('password_confirmation',this)">

                            <i class="bi bi-eye"></i>

                        </span>

                    </div>

                </div>

                <button
                    type="submit"
                    class="register-btn"
                    id="registerBtn">

                    إنشاء الحساب

                </button>

                <div class="login-link">

                    لديك حساب بالفعل؟

                    <a href="{{ route('login') }}">

                        تسجيل الدخول

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

function togglePassword(id,btn){

    const input=document.getElementById(id);

    const icon=btn.querySelector("i");

    if(input.type==="password"){

        input.type="text";

        icon.className="bi bi-eye-slash";

    }else{

        input.type="password";

        icon.className="bi bi-eye";

    }

}

document
.getElementById("registerForm")
.addEventListener("submit",function(){

    const btn=document.getElementById("registerBtn");

    btn.disabled=true;

    btn.innerHTML='<span class="spinner-border spinner-border-sm"></span> جاري إنشاء الحساب...';

});

</script>

</body>

</html>