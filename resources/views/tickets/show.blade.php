<x-app-layout>

<div class="ticket-page">

    {{-- Breadcrumb --}}
    <nav class="ticket-breadcrumb">

        <a href="{{ route('dashboard') }}">
            {{ __('messages.home') }}
        </a>

        <i class="bi bi-chevron-left"></i>

        <a href="{{ route('tickets.index') }}">
            {{ __('messages.tickets_page_title') }}
        </a>

        <i class="bi bi-chevron-left"></i>

        <span>
            #{{ $ticket->id }}
        </span>

    </nav>



    {{-- Header --}}

    <header class="ticket-header">

        <div class="header-left">

            <div class="ticket-number">

                <span>

                    {{ __('messages.ticket_label') }}

                </span>

                <strong>

                    #{{ $ticket->id }}

                </strong>

            </div>

            <h1>

                {{ $ticket->title }}

            </h1>

            <div class="ticket-created">

                <i class="bi bi-clock-history"></i>

                {{ $ticket->created_at->diffForHumans() }}

            </div>

        </div>



        <div class="header-right">

            @php

                $canEdit =
                    auth()->user()->isManager()
                    || auth()->user()->isAdmin()
                    || ($ticket->user_id==auth()->id() && $ticket->status=="new");

            @endphp



            @if($canEdit)

            <a

                href="{{ route('tickets.edit',$ticket) }}"

                class="btn btn-warning"

            >

                <i class="bi bi-pencil-square"></i>

                {{ __('messages.edit') }}

            </a>

            @endif



            <a

                href="{{ route('tickets.index') }}"

                class="btn btn-light"

            >

                <i class="bi bi-arrow-right"></i>

                {{ __('messages.back') }}

            </a>

        </div>

    </header>



    @if(session('success'))

        <div class="alert alert-success mb-4">

            {{ session('success') }}

        </div>

    @endif



    @if($errors->any())

        <div class="alert alert-danger mb-4">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif



    <div class="ticket-layout">

        {{-- معلومات الطلب --}}

        <aside class="ticket-sidebar">

            @include('tickets.partials.ticket-info')

        </aside>



        {{-- المحادثة --}}

        <section class="ticket-chat">

            @include('tickets.partials.chat')

        </section>

    </div>

</div>
<style>

.ticket-page{

padding:32px;

min-height:calc(100vh - 90px);

animation:pageFade .35s ease;

}

.ticket-breadcrumb{

display:flex;

align-items:center;

gap:8px;

font-size:13px;

margin-bottom:22px;

color:#94a3b8;

}

.ticket-breadcrumb a{

color:#64748b;

font-weight:600;

transition:.25s;

}

.ticket-breadcrumb a:hover{

color:#2563eb;

}

.ticket-breadcrumb span{

color:#2563eb;

font-weight:700;

}

.ticket-header{

display:flex;

justify-content:space-between;

align-items:flex-start;

gap:25px;

margin-bottom:34px;

padding-bottom:22px;

border-bottom:1px solid #e5e7eb;

}

.header-left{

display:flex;

flex-direction:column;

gap:10px;

}

.ticket-number{

display:flex;

align-items:center;

gap:10px;

font-size:14px;

}

.ticket-number span{

color:#94a3b8;

}

.ticket-number strong{

font-size:15px;

font-weight:800;

color:#2563eb;

}

.header-left h1{

margin:0;

font-size:34px;

font-weight:800;

line-height:1.35;

color:#0f172a;

}

.ticket-created{

display:flex;

align-items:center;

gap:8px;

color:#64748b;

font-size:14px;

}

.header-right{

display:flex;

gap:10px;

flex-shrink:0;

}

.ticket-layout{
    display:grid;
    grid-template-columns:340px 1fr;
    gap:24px;
    align-items:stretch;
    height:calc(100vh - 220px);
}

.ticket-sidebar{

position:sticky;

top:25px;

height:max-content;

padding-left:18px;

border-left:1px solid #e5e7eb;

}

.ticket-chat{
    min-width:0;
    min-height:0;
    display:flex;
}

@keyframes pageFade{

from{

opacity:0;

transform:translateY(12px);

}

to{

opacity:1;

transform:none;

}

}

@media(max-width:1200px){

.ticket-layout{

grid-template-columns:1fr;

}

.ticket-sidebar{

position:static;

border:none;

padding:0;

margin-bottom:25px;

}

}

@media(max-width:768px){

.ticket-page{

padding:20px;

}

.ticket-header{

flex-direction:column;

}

.header-right{

width:100%;

}

.header-right .btn{

flex:1;

}

.header-left h1{

font-size:26px;

}

}

</style>
<script>

document.addEventListener("DOMContentLoaded",()=>{

    // ظهور الصفحة
    document.body.classList.add("page-loaded");

    // تأثير للأزرار
    document.querySelectorAll(".btn").forEach(btn=>{

        btn.addEventListener("mouseenter",()=>{

            btn.style.transform="translateY(-2px)";

        });

        btn.addEventListener("mouseleave",()=>{

            btn.style.transform="translateY(0)";

        });

    });

});

</script>
</x-app-layout>