<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تفعيل البريد الإلكتروني | Request Center</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">

<style>

*{ margin:0; padding:0; box-sizing:border-box; font-family:'Cairo',sans-serif; }

body{ min-height:100vh; background: linear-gradient(135deg,#0f172a,#1e293b,#2563eb); }

.page{
    min-height:100vh; display:flex; align-items:center; justify-content:center;
    padding:30px; position:relative; overflow:hidden;
}

.bg-circle{ position:absolute; border-radius:50%; filter:blur(90px); opacity:.45; animation:float 10s ease-in-out infinite; }
.bg1{ width:300px; height:300px; background:#3b82f6; top:-90px; right:-90px; }
.bg2{ width:240px; height:240px; background:#06b6d4; bottom:-70px; left:-70px; }

@keyframes float{ 0%{transform:translateY(0);} 50%{transform:translateY(-25px);} 100%{transform:translateY(0);} }

.card-box{
    width:480px; max-width:100%; background:rgba(255,255,255,.97);
    border-radius:24px; padding:45px 40px; box-shadow:0 25px 60px rgba(0,0,0,.3);
    text-align:center;
}

.logo{
    width:70px; height:70px; border-radius:20px;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white; display:flex; align-items:center; justify-content:center;
    font-size:30px; margin:0 auto 22px;
}

h2{ font-size:26px; font-weight:800; color:#0f172a; }
.sub{ color:#64748b; margin:10px 0 26px; font-size:14.5px; line-height:1.9; }

.status-msg{
    background:#ecfdf5; color:#047857; border-radius:12px;
    padding:12px 16px; font-size:14px; margin-bottom:20px;
}

.btn-primary{
    width:100%; height:52px; border:none; border-radius:14px;
    background:linear-gradient(135deg,#2563eb,#1d4ed8); color:white;
    font-weight:700; font-size:16px; transition:.25s; margin-bottom:14px;
}

.btn-primary:hover{ transform:translateY(-2px); box-shadow:0 15px 30px rgba(37,99,235,.35); }

.btn-light-link{ color:#64748b; text-decoration:none; font-size:14.5px; font-weight:600; }
.btn-light-link:hover{ color:#2563eb; }

</style>

</head>

<body>

<div class="page">

    <div class="bg-circle bg1"></div>
    <div class="bg-circle bg2"></div>

    <div class="card-box">

        <div class="logo"><i class="bi bi-envelope-check-fill"></i></div>

        <h2>فعّل بريدك الإلكتروني</h2>
        <p class="sub">
            شكراً لتسجيلك! قبل البدء، الرجاء تفعيل بريدك الإلكتروني عن طريق الرابط الذي أرسلناه لك.
            إذا لم يصلك البريد، نقدر نرسله لك مرة أخرى.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="status-msg">
                <i class="bi bi-check-circle-fill"></i>
                تم إرسال رابط تفعيل جديد إلى بريدك الإلكتروني.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn-primary">إعادة إرسال رابط التفعيل</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn-light-link" style="background:none;border:none;">تسجيل الخروج</button>
        </form>

    </div>

</div>

</body>

</html>
