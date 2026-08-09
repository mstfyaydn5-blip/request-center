<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>استعادة كلمة المرور | Request Center</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">

<style>

*{ margin:0; padding:0; box-sizing:border-box; font-family:'Cairo',sans-serif; }

body{
    min-height:100vh;
    background: linear-gradient(135deg,#0f172a,#1e293b,#2563eb);
}

.page{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:30px;
    position:relative;
    overflow:hidden;
}

.bg-circle{ position:absolute; border-radius:50%; filter:blur(90px); opacity:.45; animation:float 10s ease-in-out infinite; }
.bg1{ width:300px; height:300px; background:#3b82f6; top:-90px; right:-90px; }
.bg2{ width:240px; height:240px; background:#06b6d4; bottom:-70px; left:-70px; }

@keyframes float{ 0%{transform:translateY(0);} 50%{transform:translateY(-25px);} 100%{transform:translateY(0);} }

.card-box{
    width:460px;
    max-width:100%;
    background:rgba(255,255,255,.97);
    border-radius:24px;
    padding:45px 40px;
    box-shadow:0 25px 60px rgba(0,0,0,.3);
    position:relative;
}

.logo{
    width:64px; height:64px; border-radius:18px;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white; display:flex; align-items:center; justify-content:center;
    font-size:28px; margin-bottom:22px;
}

h2{ font-size:28px; font-weight:800; color:#0f172a; }
.sub{ color:#64748b; margin:8px 0 26px; font-size:14.5px; line-height:1.8; }

.form-label{ font-weight:700; margin-bottom:7px; display:block; color:#334155; font-size:14.5px; }

.input-box{ position:relative; margin-bottom:20px; }
.input-box i{ position:absolute; right:16px; top:50%; transform:translateY(-50%); color:#64748b; }

.form-control{
    height:52px; border-radius:14px; border:1px solid #dbe4ef;
    padding:0 48px; font-size:15px; outline:none; transition:.25s;
}

.form-control:focus{ border-color:#2563eb; box-shadow:0 0 0 4px rgba(37,99,235,.1); }

.btn-primary{
    width:100%; height:52px; border:none; border-radius:14px;
    background:linear-gradient(135deg,#2563eb,#1d4ed8); color:white;
    font-weight:700; font-size:16px; transition:.25s;
}

.btn-primary:hover{ transform:translateY(-2px); box-shadow:0 15px 30px rgba(37,99,235,.35); }

.back-link{ text-align:center; margin-top:22px; font-size:14.5px; }
.back-link a{ color:#2563eb; text-decoration:none; font-weight:700; }
.back-link a:hover{ text-decoration:underline; }

.status-msg{
    background:#ecfdf5; color:#047857; border-radius:12px;
    padding:12px 16px; font-size:14px; margin-bottom:18px;
}

</style>

</head>

<body>

<div class="page">

    <div class="bg-circle bg1"></div>
    <div class="bg-circle bg2"></div>

    <div class="card-box">

        <div class="logo"><i class="bi bi-key-fill"></i></div>

        <h2>نسيت كلمة المرور؟</h2>
        <p class="sub">لا مشكلة، أدخل بريدك الإلكتروني وسنرسل لك رابط لإعادة تعيين كلمة المرور.</p>

        @if(session('status'))
            <div class="status-msg">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="form-label">البريد الإلكتروني</div>
            <div class="input-box">
                <i class="bi bi-envelope"></i>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>
            @error('email')
                <div class="text-danger small mb-3">{{ $message }}</div>
            @enderror

            <button class="btn-primary">إرسال رابط إعادة التعيين</button>

        </form>

        <div class="back-link">
            <a href="{{ route('login') }}"><i class="bi bi-arrow-right"></i> رجوع لتسجيل الدخول</a>
        </div>

    </div>

</div>

</body>

</html>
