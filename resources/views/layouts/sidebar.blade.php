<aside id="sidebar" class="sidebar">

    {{-- Header --}}
    <div class="sidebar-header">

        <div>

            <h4 class="fw-bold sidebar-brand mb-1">
                <i class="bi bi-chat-dots-fill"></i>
                {{ __('messages.request_center') }}
            </h4>

            <small class="sidebar-muted">
                {{ __('messages.request_system') }}
            </small>

        </div>

        <button
            class="btn sidebar-icon-btn d-lg-none"
            onclick="toggleSidebar()">

            <i class="bi bi-x-lg"></i>

        </button>

    </div>





    {{-- Menu --}}
    <nav class="sidebar-menu">

        {{-- Dashboard --}}

        <a
            href="{{ route('dashboard') }}"
            class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

            <i class="bi bi-house-door"></i>

            <span>
                {{ __('messages.dashboard') }}
            </span>

        </a>





        {{-- Requests --}}

        <div class="menu-title">
            {{ __('messages.requests') }}
        </div>


        <a href="{{ route('tickets.index') }}"
           class="sidebar-link {{ request()->routeIs('tickets.*') && !request('filter') ? 'active' : '' }}">

            <i class="bi bi-ticket-perforated"></i>

            <span>
                {{ __('messages.all_requests') }}
            </span>

            <span class="count-badge">{{ $ticketCounts['all'] ?? 0 }}</span>

        </a>



        <a href="{{ route('tickets.index',['filter'=>'incomplete']) }}"
           class="sidebar-link {{ request()->routeIs('tickets.index') && request('filter')==='incomplete' ? 'active' : '' }}">

            <i class="bi bi-exclamation-circle"></i>

            <span>
                {{ __('messages.incomplete') }}
            </span>

            <span class="count-badge">{{ $ticketCounts['incomplete'] ?? 0 }}</span>

        </a>



        <a href="{{ route('tickets.index',['filter'=>'in_progress']) }}"
           class="sidebar-link {{ request()->routeIs('tickets.index') && request('filter')==='in_progress' ? 'active' : '' }}">

            <i class="bi bi-hourglass-split"></i>

            <span>
                {{ __('messages.in_progress') }}
            </span>

            <span class="count-badge">{{ $ticketCounts['in_progress'] ?? 0 }}</span>

        </a>



        <a href="{{ route('tickets.index',['filter'=>'completed']) }}"
           class="sidebar-link {{ request()->routeIs('tickets.index') && request('filter')==='completed' ? 'active' : '' }}">

            <i class="bi bi-check-circle"></i>

            <span>
                {{ __('messages.completed') }}
            </span>

            <span class="count-badge">{{ $ticketCounts['completed'] ?? 0 }}</span>

        </a>

        {{-- Management --}}

@if(auth()->user()->isManager() || auth()->user()->isAdmin())

<div class="menu-title">
    {{ __('messages.management') }}
</div>

@php
    $managementOpen =
        request()->routeIs('departments.*') ||
        request()->routeIs('invite-codes.*') ||
        request()->routeIs('users.*');
@endphp

<button
    class="sidebar-link submenu-btn {{ $managementOpen ? 'active' : '' }}"
    onclick="toggleSubmenu()">

    <i class="bi bi-building"></i>

    <span>
        {{ __('messages.organization') }}
    </span>

    <i class="bi bi-chevron-down ms-auto"></i>

</button>

<div id="submenu" class="submenu {{ $managementOpen ? 'show' : '' }}">

    <a href="{{ route('departments.index') }}"
       class="sidebar-link small-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">

        <i class="bi bi-diagram-3"></i>

        {{ __('messages.departments') }}

    </a>

    <a href="{{ route('invite-codes.index') }}"
       class="sidebar-link small-link {{ request()->routeIs('invite-codes.*') ? 'active' : '' }}">

        <i class="bi bi-person-plus"></i>

        {{ __('messages.invite_codes') }}

    </a>

    <a href="{{ route('users.index') }}"
       class="sidebar-link small-link {{ request()->routeIs('users.*') ? 'active' : '' }}">

        <i class="bi bi-people"></i>

        {{ __('messages.users') }}

    </a>

</div>

@endif



{{-- Reports --}}

@if(auth()->user()->isManager() || auth()->user()->isAdmin())

<div class="menu-title">
    {{ __('messages.reports') }}
</div>

<a href="{{ route('reports.index') }}"
   class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">

    <i class="bi bi-bar-chart"></i>

    <span>
        {{ __('messages.reports_statistics') }}
    </span>

</a>

@endif



{{-- Settings --}}

<div class="menu-title">
    {{ __('messages.system') }}
</div>

<a href="{{ route('settings.index') }}"
   class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">

    <i class="bi bi-gear"></i>

    <span>
        {{ __('messages.settings') }}
    </span>

</a>

{{-- User Area --}}

<div class="sidebar-user">

    <div class="d-flex align-items-center gap-2">

        <div class="avatar">

            {{ strtoupper(substr(auth()->user()->name,0,1)) }}

        </div>

        <div>

            <strong>
                {{ auth()->user()->name }}
            </strong>

            <small class="d-block sidebar-muted">
                {{ auth()->user()->email }}
            </small>

        </div>

    </div>

    <form method="POST" action="{{ route('logout') }}" class="mt-3">

        @csrf

        <button class="btn btn-outline-danger w-100 sidebar-logout-btn">

            <i class="bi bi-box-arrow-right"></i>

            {{ __('messages.logout') }}

        </button>

    </form>

</div>

</aside>



{{-- Mobile Overlay --}}

<div id="sidebarOverlay"
onclick="toggleSidebar()">
</div>







<style>


.sidebar{

    width:270px;

    height:100vh;

    position:fixed;

    inset-inline-start:0;

    top:0;

    z-index:1050;

    display:flex;

    flex-direction:column;

    transition:.3s;

    background:linear-gradient(180deg,rgba(15,23,42,.97),rgba(30,58,138,.92));

    backdrop-filter:blur(20px);

    border-inline-end:1px solid rgba(255,255,255,.08);

    box-shadow:0 0 40px rgba(0,0,0,.25);

    color:#d7e4f8;

}




.sidebar-header{

    padding:20px;

    flex-shrink:0;

    display:flex;

    justify-content:space-between;

    align-items:center;

    border-bottom:1px solid rgba(255,255,255,.08);

}


.sidebar-brand{

    color:#ffffff;

}


.sidebar-muted{

    color:#93a5c9;

}


.sidebar-icon-btn{

    color:#d7e4f8;

    background:rgba(255,255,255,.08);

}


.sidebar-icon-btn:hover{

    background:rgba(255,255,255,.16);

    color:white;

}





.sidebar-menu{

    flex:1;

    overflow-y:auto;

    padding:15px;

}



.sidebar-menu::-webkit-scrollbar{

    width:5px;

}


.sidebar-menu::-webkit-scrollbar-thumb{

    background:rgba(255,255,255,.15);

    border-radius:20px;

}





.menu-title{

    font-size:12px;

    color:#6f85b3;

    margin:20px 10px 10px;

    font-weight:bold;

}





.sidebar-link{


    width:100%;

    display:flex;

    align-items:center;

    gap:12px;

    padding:12px 15px;

    margin-bottom:6px;

    border:none;

    background:none;

    color:#d7e4f8;

    text-decoration:none;

    border-radius:12px;

    transition:.2s;

}



.sidebar-link i{

    font-size:19px;

}



.sidebar-link:hover,
.sidebar-link.active{

    background:#2563eb;

    color:white;

}


.count-badge{

    margin-inline-start:auto;
    background:rgba(255,255,255,.12);
    color:#d7e4f8;
    font-size:12px;
    font-weight:700;
    min-width:24px;
    height:22px;
    padding:0 7px;
    border-radius:8px;
    display:inline-flex;
    align-items:center;
    justify-content:center;

}


.sidebar-link.active .count-badge,
.sidebar-link:hover .count-badge{

    background:rgba(255,255,255,.25);
    color:white;

}





.submenu{

    display:none;

}



.submenu.show{

    display:block;

}



.small-link{

    padding-inline-start:35px;

}





.sidebar-user{

    padding:20px;

    flex-shrink:0;

    background:rgba(255,255,255,.04);

    border-top:1px solid rgba(255,255,255,.08);

    color:#d7e4f8;

}


.sidebar-user strong{

    color:white;

}


.sidebar-logout-btn{

    color:#ff9b9b;

    border-color:rgba(255,155,155,.4);

}


.sidebar-logout-btn:hover{

    background:#dc3545;

    border-color:#dc3545;

    color:white;

}





.avatar{


    width:45px;

    height:45px;

    border-radius:50%;

    background:linear-gradient(135deg,#2563eb,#4da3ff);

    color:white;

    display:flex;

    justify-content:center;

    align-items:center;

    font-weight:bold;

}






#sidebarOverlay{


    display:none;

    position:fixed;

    inset:0;

    background:rgba(0,0,0,.4);

    z-index:1040;

}




@media(max-width:991px){


.sidebar{

    transform:translateX({{ app()->getLocale() === 'ar' ? '100%' : '-100%' }});

}


.sidebar.show{

    transform:translateX(0);

}



#sidebarOverlay.show{

    display:block;

}


}




</style>








<script>

function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('sidebarOverlay').classList.toggle('show');
}

function toggleSubmenu() {

    const submenu = document.getElementById('submenu');

    submenu.classList.toggle('show');

    localStorage.setItem(
        'submenuOpen',
        submenu.classList.contains('show')
    );
}

document.addEventListener('DOMContentLoaded', function () {

    const submenu = document.getElementById('submenu');
    const menu = document.querySelector('.sidebar-menu');

    // استرجاع حالة القائمة
    if (submenu && localStorage.getItem('submenuOpen') === 'true') {
        submenu.classList.add('show');
    }

    // استرجاع السكرول
    if (menu) {

        const saved = localStorage.getItem('sidebarScroll');

        if (saved !== null) {
            menu.scrollTop = parseInt(saved);
        }

        // حفظ السكرول أول بأول
        menu.addEventListener('scroll', function () {
            localStorage.setItem('sidebarScroll', menu.scrollTop);
        });

    }

});

</script>