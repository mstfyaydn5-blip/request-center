<nav class="navbar navbar-expand-lg app-navbar shadow-sm sticky-top">

    <div class="container-fluid">


        

        <button
            class="btn navbar-icon-btn d-lg-none"
            onclick="toggleSidebar()"
        >

            <i class="bi bi-list fs-4"></i>

        </button>



        

        <div class="d-flex align-items-center gap-2 ms-auto">


            

            <button type="button" class="btn navbar-icon-btn" id="darkModeToggle" title="<?php echo e(__('messages.appearance')); ?>">
                <i class="bi bi-moon-stars" id="darkModeIcon"></i>
            </button>



<div class="dropdown">

    <button
        class="btn navbar-icon-btn"
        data-bs-toggle="dropdown"
        title="Language"
    >
        <i class="bi bi-translate"></i>
    </button>

    <ul class="dropdown-menu dropdown-menu-end shadow">

        <li>
            <a class="dropdown-item"
               href="<?php echo e(route('language.switch','ar')); ?>">
                🇸🇦 العربية
            </a>
        </li>

        <li>
            <a class="dropdown-item"
               href="<?php echo e(route('language.switch','en')); ?>">
                🇺🇸 English
            </a>
        </li>

    </ul>

</div>


            

            <div class="dropdown">

                <button class="btn navbar-icon-btn position-relative" data-bs-toggle="dropdown">


                    <i class="bi bi-bell fs-5"></i>


                    <?php if($notifCount > 0): ?>
                    <span
                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                    >

                        <?php echo e($notifCount); ?>


                    </span>
                    <?php endif; ?>


                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow notif-dropdown">

                    <li class="px-3 py-2 fw-bold border-bottom">
                        <?php echo e(__('messages.notifications')); ?>

                    </li>

                    <?php $__empty_1 = true; $__currentLoopData = $notifTickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notifTicket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li>
                            <a class="dropdown-item py-2" href="<?php echo e(route('tickets.show', $notifTicket)); ?>">
                                <div class="fw-bold small"><?php echo e($notifTicket->title); ?></div>
                                <div class="text-muted small">
                                    <?php if(auth()->user()->isManager() || auth()->user()->isAdmin()): ?>
                                        <?php echo e(__('messages.new_request')); ?> — <?php echo e($notifTicket->user->name); ?>

                                    <?php else: ?>
                                        <?php echo e(__('messages.waiting_for_your_reply')); ?>

                                    <?php endif; ?>
                                </div>
                            </a>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li class="px-3 py-3 text-muted small text-center">
                            <?php echo e(__('messages.no_notifications')); ?>

                        </li>
                    <?php endif; ?>

                </ul>

            </div>


            

            <div class="dropdown">


                <button
                class="btn navbar-user-btn d-flex align-items-center gap-2"
                data-bs-toggle="dropdown"
                >


                    <div class="avatar-small">

                        <?php echo e(strtoupper(substr(auth()->user()->name,0,1))); ?>


                    </div>


                    <span class="d-none d-md-block text-start">
                        <span class="d-block fw-bold" style="line-height:1.2"><?php echo e(auth()->user()->name); ?></span>
                        <small class="d-block text-muted" style="line-height:1.2">
                            <?php switch(auth()->user()->role):
                                case ('admin'): ?> <?php echo e(__('messages.role_admin')); ?> <?php break; ?>
                                <?php case ('manager'): ?> <?php echo e(__('messages.role_manager')); ?> <?php break; ?>
                                <?php default: ?> <?php echo e(__('messages.role_employee')); ?>

                            <?php endswitch; ?>
                        </small>
                    </span>


                    <i class="bi bi-chevron-down small"></i>


                </button>


                <ul class="dropdown-menu dropdown-menu-end shadow">


                    <li>

                        <a
                        class="dropdown-item"
                        href="<?php echo e(route('profile.edit')); ?>"
                        >

                            <i class="bi bi-person"></i>

                            <?php echo e(__('messages.profile_page_title')); ?>


                        </a>


                    </li>


                    <li>
                        <hr class="dropdown-divider">
                    </li>


                    <li>


                        <form method="POST" action="<?php echo e(route('logout')); ?>">

                            <?php echo csrf_field(); ?>


                            <button class="dropdown-item text-danger">


                                <i class="bi bi-box-arrow-right"></i>


                                <?php echo e(__('messages.logout')); ?>



                            </button>


                        </form>


                    </li>


                </ul>


            </div>


        </div>

    </div>


</nav>


<style>


.avatar-small{


    width:38px;

    height:38px;

    border-radius:50%;

    background:linear-gradient(135deg,#2563eb,#4da3ff);

    color:white;

    display:flex;

    align-items:center;

    justify-content:center;

    font-weight:bold;
    flex-shrink:0;


}




.app-navbar{

    background:#ffffff;

    border-bottom:1px solid #eef1f6;

}


.navbar-search{

    position:relative;
    align-items:center;
    background:#f1f5f9;
    border-radius:12px;
    padding:0 14px;
    width:340px;
    max-width:100%;
    height:44px;

}

.navbar-search i{

    color:#94a3b8;
    font-size:15px;

}

.navbar-search input{

    border:none;
    background:transparent;
    outline:none;
    width:100%;
    padding:0 10px;
    font-family:'Cairo',sans-serif;
    font-size:14.5px;

}


.navbar-brand-text{

    color:#0f172a!important;

}


.navbar-icon-btn{

    color:#475569;

    background:#f1f5f9;

}


.navbar-icon-btn:hover{

    background:#e2e8f0;

    color:#0f172a;

}


.navbar-user-btn{

    color:#0f172a;

}


.navbar-user-btn:hover{

    color:#2563eb;

}


.navbar{

    min-height:70px;

}



.dropdown-item{

    padding:10px 15px;

}



.notif-dropdown{

    min-width:280px;
    max-height:320px;
    overflow-y:auto;

}



/* ===== Dark Mode ===== */

body.dark-mode{
    background:#0f172a;
    color:#e2e8f0;
}

body.dark-mode .app-navbar{
    background:#111827;
    border-bottom-color:rgba(255,255,255,.06);
}

body.dark-mode .navbar-search{
    background:rgba(255,255,255,.06);
}

body.dark-mode .navbar-search input{
    color:#e2e8f0;
}

body.dark-mode .navbar-icon-btn{
    background:rgba(255,255,255,.06);
    color:#cbd5e1;
}

body.dark-mode .navbar-user-btn,
body.dark-mode .navbar-brand-text{
    color:#e2e8f0!important;
}

body.dark-mode .card,
body.dark-mode .page-header,
body.dark-mode .stat-card{
    background:#1e293b !important;
    border-color:rgba(255,255,255,.06) !important;
    color:#e2e8f0;
}

body.dark-mode .table{
    color:#e2e8f0;
}

body.dark-mode .table thead th{
    color:#94a3b8;
    border-color:rgba(255,255,255,.08);
}

body.dark-mode .table td{
    border-color:rgba(255,255,255,.06);
}

body.dark-mode .form-control,
body.dark-mode .form-select{
    background:#0f172a;
    border-color:rgba(255,255,255,.1);
    color:#e2e8f0;
}

body.dark-mode .text-muted{
    color:#94a3b8 !important;
}

body.dark-mode .dropdown-menu{
    background:#1e293b;
    color:#e2e8f0;
}

body.dark-mode .dropdown-item{
    color:#e2e8f0;
}

body.dark-mode .dropdown-item:hover{
    background:rgba(255,255,255,.06);
    color:#fff;
}

.dropdown-item.active{

    background:#2563eb;

    color:#fff;

    font-weight:700;

}

body.dark-mode .dropdown-item.active{

    background:#2563eb;

    color:#fff;

}


</style>


<script>

(function(){

    var body = document.body;
    var icon = document.getElementById('darkModeIcon');
    var toggle = document.getElementById('darkModeToggle');

    function applyTheme(theme){
        if(theme === 'dark'){
            body.classList.add('dark-mode');
            icon.classList.remove('bi-moon-stars');
            icon.classList.add('bi-sun');
        } else {
            body.classList.remove('dark-mode');
            icon.classList.remove('bi-sun');
            icon.classList.add('bi-moon-stars');
        }
    }

    var saved = localStorage.getItem('rc-theme') || 'light';
    applyTheme(saved);

    toggle.addEventListener('click', function(){
        var current = body.classList.contains('dark-mode') ? 'dark' : 'light';
        var next = current === 'dark' ? 'light' : 'dark';
        localStorage.setItem('rc-theme', next);
        applyTheme(next);
    });

})();

</script>
<?php /**PATH /Users/a/Desktop/request-center_fixed_6/resources/views/layouts/navbar.blade.php ENDPATH**/ ?>