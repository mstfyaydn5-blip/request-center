<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" dir="<?php echo e(app()->getLocale() === 'ar' ? 'rtl' : 'ltr'); ?>">

<head>

<meta charset="utf-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

<title><?php echo $__env->yieldContent('title', config('app.name','Request Center')); ?></title>

<?php if(app()->getLocale() === 'ar'): ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<?php else: ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<?php endif; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

:root{

--primary:#2563eb;
--primary-hover:#1d4ed8;

--bg:#fafafa;
--surface:#ffffff;

--border:#e5e7eb;

--text:#0f172a;
--muted:#64748b;

--radius:12px;

--transition:.25s;

}

*{

margin:0;
padding:0;
box-sizing:border-box;

}

html{

scroll-behavior:smooth;

}

body{

font-family:'Cairo',sans-serif;

background:var(--bg);

color:var(--text);

overflow-x:hidden;

animation:pageLoad .25s ease;

}

@keyframes pageLoad{

from{

opacity:0;

transform:translateY(8px);

}

to{

opacity:1;

transform:none;

}

}

a{

text-decoration:none;

transition:var(--transition);

}

.main-wrapper{

min-height:100vh;

margin-inline-start:270px;

transition:.3s;

}

@media(max-width:992px){

.main-wrapper{

margin-inline-start:0;

}

}

.content-area{

padding:30px;

}

.btn{

height:42px;

border-radius:10px;

font-weight:600;

padding-inline:18px;

transition:.25s;

}

.btn-primary{

background:var(--primary);

border:none;

}

.btn-primary:hover{

background:var(--primary-hover);

transform:translateY(-1px);

}

.btn-light{

background:#fff;

border:1px solid var(--border);

}

.btn-light:hover{

background:#f8fafc;

}

.form-control,

.form-select{

height:46px;

border-radius:10px;

border:1px solid var(--border);

}

.form-control:focus,

.form-select:focus{

border-color:var(--primary);

box-shadow:0 0 0 .18rem rgba(37,99,235,.12);

}

.alert{

border:none;

border-radius:10px;

}

hr{

margin:22px 0;

border-color:var(--border);

opacity:1;

}

::-webkit-scrollbar{

width:8px;

}

::-webkit-scrollbar-thumb{

background:#cbd5e1;

border-radius:20px;

}

::-webkit-scrollbar-track{

background:transparent;

}

.page-enter{

animation:fadePage .25s ease;

}

@keyframes fadePage{

from{

opacity:0;

transform:translateY(12px);

}

to{

opacity:1;

transform:none;

}

}

</style>

<?php echo $__env->yieldPushContent('styles'); ?>

</head>

<body class="page-enter">
    <?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="main-wrapper">

    <?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="content-area">

        <?php if (! empty(trim($__env->yieldContent('header')))): ?>

            <header class="mb-4">

                <?php echo $__env->yieldContent('header'); ?>

            </header>

        <?php endif; ?>

        <?php if(session('success')): ?>

            <div class="alert alert-success d-flex align-items-center gap-2 mb-4">

                <i class="bi bi-check-circle-fill"></i>

                <?php echo e(session('success')); ?>


            </div>

        <?php endif; ?>

        <?php if(session('error')): ?>

            <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">

                <i class="bi bi-exclamation-triangle-fill"></i>

                <?php echo e(session('error')); ?>


            </div>

        <?php endif; ?>

        <div id="pageContent">

            <?php echo e($slot); ?>


        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.addEventListener("DOMContentLoaded",()=>{

    const links=document.querySelectorAll("a[href]");

    links.forEach(link=>{

        const href=link.getAttribute("href");

        if(

            !href ||

            href.startsWith("#") ||

            href.startsWith("javascript") ||

            link.target==="_blank"

        ) return;

        link.addEventListener("click",function(){

            document.body.style.opacity=".92";

            document.body.style.transition=".18s";

        });

    });

});

document.querySelectorAll("button").forEach(btn=>{

    btn.addEventListener("mousedown",()=>{

        btn.style.transform="scale(.97)";

    });

    btn.addEventListener("mouseup",()=>{

        btn.style.transform="";

    });

    btn.addEventListener("mouseleave",()=>{

        btn.style.transform="";

    });

});

window.addEventListener("pageshow",()=>{

    document.body.style.opacity="1";

});

</script>

<?php echo $__env->yieldPushContent('scripts'); ?>

</body>

</html><?php /**PATH /Users/a/Desktop/request-center_fixed_6/resources/views/layouts/app.blade.php ENDPATH**/ ?>