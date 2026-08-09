<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>تسجيل الدخول | Request Center</title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css','resources/js/app.js']); ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">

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
    linear-gradient(
        135deg,
        #0f172a,
        #1e3a8a,
        #2563eb
    );

}

.login-page{

    min-height:100vh;

    display:flex;

    align-items:center;

    justify-content:center;

    padding:40px;

    position:relative;

    overflow:hidden;

}

.bg-circle{

    position:absolute;

    border-radius:50%;

    filter:blur(70px);

    animation:float 10s infinite ease-in-out;

}

.bg1{

    width:350px;
    height:350px;

    background:#3b82f6;

    top:-100px;

    right:-100px;

}

.bg2{

    width:280px;
    height:280px;

    background:#06b6d4;

    bottom:-80px;

    left:-80px;

}

.bg3{

    width:220px;
    height:220px;

    background:#60a5fa;

    top:45%;

    left:40%;

}

@keyframes float{

0%{

transform:translateY(0);

}

50%{

transform:translateY(-35px);

}

100%{

transform:translateY(0);

}

}

.login-box{

    width:1180px;

    max-width:100%;

    min-height:680px;

    background:rgba(255,255,255,.08);

    border:1px solid rgba(255,255,255,.15);

    backdrop-filter:blur(30px);

    border-radius:28px;

    overflow:hidden;

    display:grid;

    grid-template-columns:1fr 520px;

    box-shadow:

    0 25px 60px rgba(0,0,0,.35);

}

.left-side{

    padding:70px;

    color:white;

    display:flex;

    flex-direction:column;

    justify-content:center;

    position:relative;

}

.logo{

    width:90px;

    height:90px;

    border-radius:24px;

    background:rgba(255,255,255,.12);

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:38px;

    margin-bottom:30px;

}

.left-side h1{

    font-size:48px;

    font-weight:800;

    margin-bottom:20px;

}

.left-side p{

    font-size:18px;

    opacity:.9;

    line-height:2;

    max-width:500px;

}

.features{

    margin-top:50px;

    display:grid;

    gap:18px;

}

.feature{

    display:flex;

    align-items:center;

    gap:15px;

    font-size:17px;

}

.feature i{

    width:45px;

    height:45px;

    background:rgba(255,255,255,.12);

    border-radius:50%;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:20px;

}

.right-side{

    background:white;

    padding:60px;

    display:flex;

    flex-direction:column;

    justify-content:center;

}

.login-title{

    font-size:34px;

    font-weight:800;

    color:#0f172a;

}

.login-sub{

    color:#64748b;

    margin-top:8px;

    margin-bottom:35px;

}

.form-group{

    margin-bottom:22px;

}

.form-label{

    font-weight:700;

    margin-bottom:8px;

    display:block;

    color:#334155;

}

.input-box{

    position:relative;

}

.input-box i{

    position:absolute;

    right:18px;

    top:50%;

    transform:translateY(-50%);

    color:#64748b;

    font-size:18px;

}

.form-control{

    width:100%;

    height:58px;

    border-radius:15px;

    border:1px solid #dbe4ef;

    padding-right:52px;

    padding-left:52px;

    transition:.25s;

}

.form-control:focus{

    border-color:#2563eb;

    box-shadow:0 0 0 4px rgba(37,99,235,.12);

}

.toggle-password{

    position:absolute;

    left:18px;

    top:50%;

    transform:translateY(-50%);

    cursor:pointer;

    color:#64748b;

}

.login-btn{

    width:100%;

    height:58px;

    border:none;

    border-radius:15px;

    background:#2563eb;

    color:white;

    font-size:18px;

    font-weight:700;

    transition:.25s;

}

.login-btn:hover{

    transform:translateY(-2px);

    background:#1d4ed8;

    box-shadow:0 15px 30px rgba(37,99,235,.35);

}

.bottom-links{

    margin-top:28px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    font-size:14px;

}

.bottom-links a{

    text-decoration:none;

}

@media(max-width:991px){

.login-box{

grid-template-columns:1fr;

}

.left-side{

display:none;

}

.right-side{

padding:35px;

}

body{

overflow:auto;

}

}
</style>

</head>

<body>

<div class="login-page">

    <div class="bg-circle bg1"></div>
    <div class="bg-circle bg2"></div>
    <div class="bg-circle bg3"></div>

    <div class="login-box">

        <!-- Left Side -->

        <div class="left-side">

            <div class="logo">

                <i class="bi bi-grid-1x2-fill"></i>

            </div>

            <h1>
                Request Center
            </h1>

            <p>

                نظام احترافي لإدارة الطلبات والمحادثات بين الموظفين والمدراء.

                تابع الطلبات، أرسل الملفات، وتواصل مع فريقك بسهولة.

            </p>

            <div class="features">

                <div class="feature">

                    <i class="bi bi-chat-dots-fill"></i>

                    محادثات مباشرة داخل كل طلب

                </div>

                <div class="feature">

                    <i class="bi bi-folder2-open"></i>

                    إرسال الملفات والصور

                </div>

                <div class="feature">

                    <i class="bi bi-building"></i>

                    تنظيم الأقسام والصلاحيات

                </div>

                <div class="feature">

                    <i class="bi bi-graph-up-arrow"></i>

                    متابعة حالة الطلب لحظة بلحظة

                </div>

            </div>

        </div>

        <!-- Right Side -->

        <div class="right-side">

            <h2 class="login-title">

                تسجيل الدخول

            </h2>

            <p class="login-sub">

                أدخل بيانات حسابك للوصول إلى النظام

            </p>

            <?php if (isset($component)) { $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth-session-status','data' => ['class' => 'mb-3','status' => session('status')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-session-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-3','status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('status'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $attributes = $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $component = $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>

            <form
                method="POST"
                action="<?php echo e(route('login')); ?>"
                id="loginForm"
            >

                <?php echo csrf_field(); ?>

                <div class="form-group">

                    <label class="form-label">

                        البريد الإلكتروني

                    </label>

                    <div class="input-box">

                        <i class="bi bi-envelope"></i>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?php echo e(old('email')); ?>"
                            required
                            autocomplete="username"
                        >

                    </div>

                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>

                    <small class="text-danger">

                        <?php echo e($message); ?>


                    </small>

                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                </div>

                <div class="form-group">

                    <label class="form-label">

                        كلمة المرور

                    </label>

                    <div class="input-box">

                        <i class="bi bi-lock"></i>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            required
                        >

                        <span
                            class="toggle-password"
                            id="togglePassword"
                        >

                            <i class="bi bi-eye"></i>

                        </span>

                    </div>

                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>

                    <small class="text-danger">

                        <?php echo e($message); ?>


                    </small>

                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div class="form-check">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remember"
                            id="remember"
                        >

                        <label
                            class="form-check-label"
                            for="remember"
                        >

                            تذكرني

                        </label>

                    </div>

                    <?php if(Route::has('password.request')): ?>

                    <a
                        href="<?php echo e(route('password.request')); ?>"
                        class="text-decoration-none"
                    >

                        نسيت كلمة المرور؟

                    </a>

                    <?php endif; ?>

                </div>

                <button
                    class="login-btn"
                    id="loginButton"
                >

                    <span id="btnText">

                        تسجيل الدخول

                    </span>

                </button>

            </form>

        </div>

    </div>

</div>

<script>

const toggle=document.getElementById("togglePassword");

const password=document.getElementById("password");

toggle.onclick=function(){

    if(password.type==="password"){

        password.type="text";

        toggle.innerHTML='<i class="bi bi-eye-slash"></i>';

    }else{

        password.type="password";

        toggle.innerHTML='<i class="bi bi-eye"></i>';

    }

};

document.getElementById("loginForm").onsubmit=function(){

    document.getElementById("btnText").innerHTML=

    '<span class="spinner-border spinner-border-sm"></span> جاري تسجيل الدخول...';

};

</script>

</body>

</html><?php /**PATH /Users/a/Desktop/request-center_fixed_6/resources/views/auth/login.blade.php ENDPATH**/ ?>