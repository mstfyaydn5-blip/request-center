<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Request Center</title>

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

html{
    scroll-behavior:smooth;
}

body{

    background:#08111f;

    color:white;

    overflow-x:hidden;

}

a{
    text-decoration:none;
}

section{

    padding:100px 0;

}

/* ===========================
   NAVBAR
=========================== */

.navbar{

    position:fixed;

    top:0;

    width:100%;

    z-index:1000;

    background:rgba(8,17,31,.75);

    backdrop-filter:blur(18px);

    border-bottom:1px solid rgba(255,255,255,.08);

}

.navbar-brand{

    font-size:28px;

    font-weight:800;

    color:white!important;

}

.nav-link{

    color:#d6e4ff!important;

    font-weight:600;

    transition:.3s;

}

.nav-link:hover{

    color:#4da3ff!important;

}

.btn-login{

    border:1px solid rgba(255,255,255,.2);

    color:white;

    padding:10px 22px;

    border-radius:12px;

    transition:.3s;

}

.btn-login:hover{

    background:white;

    color:#0d6efd;

}

.btn-start{

    background:#0d6efd;

    color:white;

    padding:10px 24px;

    border-radius:12px;

    margin-right:12px;

    transition:.3s;

}

.btn-start:hover{

    background:#0b5ed7;

    color:white;

}

/* ===========================
 HERO
=========================== */

.hero{

    min-height:100vh;

    display:flex;

    align-items:center;

    position:relative;

    overflow:hidden;

}

.hero::before{

    content:"";

    position:absolute;

    width:700px;

    height:700px;

    background:#2563eb;

    border-radius:50%;

    filter:blur(180px);

    top:-250px;

    right:-180px;

    opacity:.35;

}

.hero::after{

    content:"";

    position:absolute;

    width:500px;

    height:500px;

    background:#06b6d4;

    border-radius:50%;

    filter:blur(180px);

    bottom:-180px;

    left:-180px;

    opacity:.25;

}

.hero h1{

    font-size:64px;

    font-weight:900;

    line-height:1.3;

}

.hero p{

    margin-top:25px;

    color:#d7e4f8;

    font-size:20px;

    line-height:2;

}

.hero-buttons{

    margin-top:40px;

}

.hero-buttons .btn{

    padding:14px 28px;

    border-radius:14px;

    font-size:18px;

    font-weight:700;

}

.hero-image{

    text-align:center;

}

.hero-image i{

    font-size:270px;

    color:#4da3ff;

    animation:float 5s infinite ease-in-out;

}

/* ===========================
 GLASS CARD
=========================== */

.glass-card{

    background:rgba(255,255,255,.05);

    border:1px solid rgba(255,255,255,.08);

    border-radius:22px;

    backdrop-filter:blur(16px);

    transition:.35s;

}

.glass-card:hover{

    transform:translateY(-10px);

    border-color:#3b82f6;

    box-shadow:0 20px 45px rgba(59,130,246,.20);

}

/* ===========================
 FEATURES
=========================== */

.feature-box{

    padding:40px 30px;

    text-align:center;

    height:100%;

}

.feature-box i{

    font-size:50px;

    color:#4da3ff;

}

.feature-box h4{

    margin-top:20px;

    font-weight:800;

}

.feature-box p{

    margin-top:15px;

    color:#cbd5e1;

}

/* ===========================
 STATS
=========================== */

.stat{

    text-align:center;

}

.stat h2{

    font-size:50px;

    font-weight:900;

    color:#4da3ff;

}

.stat p{

    color:#cbd5e1;

}

/* ===========================
 FOOTER
=========================== */

footer{

    padding:35px 0;

    border-top:1px solid rgba(255,255,255,.08);

    text-align:center;

    color:#94a3b8;

}

/* ===========================
 ANIMATION
=========================== */

@keyframes float{

0%{

transform:translateY(0);

}

50%{

transform:translateY(-18px);

}

100%{

transform:translateY(0);

}

}

/* ===========================
 MOBILE
=========================== */

@media(max-width:992px){

.hero{

text-align:center;

padding-top:120px;

}

.hero h1{

font-size:42px;

}

.hero p{

font-size:17px;

}

.hero-image{

margin-top:40px;

}

.hero-image i{

font-size:180px;

}

section{

padding:70px 0;

}

}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

    <div class="container">

        <a class="navbar-brand" href="#">
            <i class="bi bi-layers-fill"></i>
            Request Center
        </a>

        <button
            class="navbar-toggler"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">

            <i class="bi bi-list text-white"></i>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="#features">
                        المميزات
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#stats">
                        الإحصائيات
                    </a>
                </li>

                <li class="nav-item ms-lg-3">

                    <a href="<?php echo e(route('login')); ?>" class="btn-login">

                        تسجيل الدخول

                    </a>

                </li>

                <?php if(Route::has('register')): ?>

                <li class="nav-item">

                    <a href="<?php echo e(route('register')); ?>" class="btn-start">

                        إنشاء حساب

                    </a>

                </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>

<section class="hero">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <span class="badge bg-primary mb-4 fs-6">

                    نظام إدارة الطلبات

                </span>

                <h1>

                    منصة احترافية لإدارة
                    الطلبات والدعم الفني

                </h1>

                <p>

                    نظام متكامل لإدارة طلبات الموظفين،
                    المحادثات، الملفات، والإشعارات
                    داخل شركتك بسهولة وسرعة.

                </p>

                <div class="hero-buttons">

                    <a href="<?php echo e(route('login')); ?>" class="btn btn-primary">

                        <i class="bi bi-box-arrow-in-right"></i>

                        تسجيل الدخول

                    </a>

                    <?php if(Route::has('register')): ?>

                    <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-light">

                        إنشاء حساب

                    </a>

                    <?php endif; ?>

                </div>

            </div>

            <div class="col-lg-6 hero-image">

                <i class="bi bi-chat-dots-fill"></i>

            </div>

        </div>

    </div>

</section>

<section id="features">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">

                مميزات النظام

            </h2>

            <p class="text-secondary">

                كل الأدوات التي تحتاجها لإدارة العمل.

            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="glass-card feature-box">

                    <i class="bi bi-ticket-detailed-fill"></i>

                    <h4>إدارة الطلبات</h4>

                    <p>

                        إنشاء ومتابعة جميع الطلبات بسهولة.

                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="glass-card feature-box">

                    <i class="bi bi-chat-left-text-fill"></i>

                    <h4>محادثات مباشرة</h4>

                    <p>

                        دردشة فورية مع إرسال الملفات والصور.

                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="glass-card feature-box">

                    <i class="bi bi-graph-up-arrow"></i>

                    <h4>تقارير وإحصائيات</h4>

                    <p>

                        متابعة أداء الموظفين والطلبات.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<section id="stats">

    <div class="container">

        <div class="row text-center">

            <div class="col-md-3 stat">

                <h2 class="counter" data-count="500">0</h2>

                <p>طلب</p>

            </div>

            <div class="col-md-3 stat">

                <h2 class="counter" data-count="120">0</h2>

                <p>موظف</p>

            </div>

            <div class="col-md-3 stat">

                <h2 class="counter" data-count="35">0</h2>

                <p>قسم</p>

            </div>

            <div class="col-md-3 stat">

                <h2 class="counter" data-count="99">0</h2>

                <p>% رضا العملاء</p>

            </div>

        </div>

    </div>

</section>

<footer>

    © <?php echo e(date('Y')); ?>


    Request Center

    جميع الحقوق محفوظة.

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>

// تغيير لون النافبار عند النزول

window.addEventListener("scroll",()=>{

    const nav=document.querySelector(".navbar");

    if(window.scrollY>60){

        nav.style.background="rgba(8,17,31,.95)";
        nav.style.boxShadow="0 10px 30px rgba(0,0,0,.35)";

    }else{

        nav.style.background="rgba(8,17,31,.75)";
        nav.style.boxShadow="none";

    }

});


// عدادات الإحصائيات

const counters=document.querySelectorAll(".counter");

const observer=new IntersectionObserver((entries)=>{

entries.forEach(entry=>{

if(entry.isIntersecting){

const counter=entry.target;

const target=+counter.dataset.count;

let current=0;

const speed=Math.max(1,Math.ceil(target/80));

const update=()=>{

current+=speed;

if(current>=target){

counter.innerText=target;

}else{

counter.innerText=current;

requestAnimationFrame(update);

}

};

update();

observer.unobserve(counter);

}

});

});

counters.forEach(counter=>observer.observe(counter));


// ظهور العناصر عند النزول

const cards=document.querySelectorAll(".glass-card,.stat");

cards.forEach(card=>{

card.style.opacity="0";

card.style.transform="translateY(50px)";

});

const reveal=new IntersectionObserver(entries=>{

entries.forEach(entry=>{

if(entry.isIntersecting){

entry.target.style.opacity="1";

entry.target.style.transform="translateY(0)";

entry.target.style.transition=".8s";

}

});

});

cards.forEach(card=>reveal.observe(card));

</script>

</body>

</html><?php /**PATH /Users/a/Desktop/request-center_fixed_6/resources/views/welcome.blade.php ENDPATH**/ ?>