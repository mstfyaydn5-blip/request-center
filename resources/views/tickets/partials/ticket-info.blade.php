<div class="ticket-side-card">

    <div class="ticket-cover">

        <div class="ticket-icon">

            <i class="bi bi-ticket-detailed-fill"></i>

        </div>

        <h4>

            #{{ $ticket->id }}

        </h4>

        <p>

            {{ $ticket->title }}

        </p>

    </div>



    <div class="ticket-info-list">

        <div class="ticket-item">

            <span>

                <i class="bi bi-person"></i>

                {{ __('messages.ticket_owner') }}

            </span>

            <strong>

                {{ $ticket->user->name }}

            </strong>

        </div>



        <div class="ticket-item">

            <span>

                <i class="bi bi-diagram-3"></i>

                {{ __('messages.department') }}

            </span>

            <strong>

                {{ $ticket->department?->name ?? __('messages.not_specified') }}

            </strong>

        </div>


        @if($isStaff)
        <div class="ticket-item">

            <span>

                <i class="bi bi-person-badge"></i>

                {{ __('messages.assigned_to') }}

            </span>

            <strong>

                {{ $ticket->assignedTo?->name ?? __('messages.not_assigned') }}

            </strong>

        </div>
        @endif



        <div class="ticket-item">

            <span>

                <i class="bi bi-calendar-event"></i>

                {{ __('messages.request_creation_date') }}

            </span>

            <strong>

                {{ $ticket->created_at->format('Y-m-d') }}

            </strong>

        </div>



        <div class="ticket-item">

            <span>

                <i class="bi bi-clock-history"></i>

                {{ __('messages.updated_at') }}

            </span>

            <strong>

                {{ $ticket->updated_at->diffForHumans() }}

            </strong>

        </div>



        <div class="ticket-item">

            <span>

                <i class="bi bi-paperclip"></i>

                {{ __('messages.attachments') }}

            </span>

            <strong class="badge bg-primary rounded-pill">
                {{ $ticket->attachmentsCount() }}
            </strong>

        </div>

    </div>



    <hr>


    @if($isStaff)

        {{-- تحديث سريع للحالة --}}

        <div class="mb-3">

            <label class="form-label fw-bold small text-muted mb-2">
                {{ __('messages.update_status') }}
            </label>

            <form method="POST" action="{{ route('tickets.status.update', $ticket) }}" id="quickStatusForm">
                @csrf
                @method('PATCH')

                <select name="status" class="form-select" onchange="document.getElementById('quickStatusForm').submit()">
                    <option value="new" {{ $ticket->status === 'new' ? 'selected' : '' }}>{{ __('messages.status_new') }}</option>
                    <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>{{ __('messages.status_in_progress') }}</option>
                    <option value="waiting_employee" {{ $ticket->status === 'waiting_employee' ? 'selected' : '' }}>{{ __('messages.status_waiting_employee') }}</option>
                    <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>{{ __('messages.status_resolved') }}</option>
                    <option value="closed" {{ $ticket->status === 'closed' ? 'selected' : '' }}>{{ __('messages.status_closed') }}</option>
                </select>

            </form>

        </div>

    @else

        <div class="status-box">

            <label>

                {{ __('messages.request_status') }}

            </label>

            @switch($ticket->status)

                @case('new')
                    <span class="badge bg-primary">{{ __('messages.status_new') }}</span>
                @break

                @case('in_progress')
                    <span class="badge bg-warning text-dark">{{ __('messages.status_in_progress') }}</span>
                @break

                @case('waiting_employee')
                    <span class="badge bg-info text-dark">{{ __('messages.waiting_for_your_reply') }}</span>
                @break

                @case('resolved')
                    <span class="badge bg-success">{{ __('messages.status_resolved') }}</span>
                @break

                @case('closed')
                    <span class="badge bg-dark">{{ __('messages.status_closed') }}</span>
                @break

            @endswitch

        </div>

    @endif



    <div class="status-box">

        <label>

            {{ __('messages.priority') }}

        </label>

        @switch($ticket->priority)

            @case('low')
                <span class="badge bg-success">{{ __('messages.priority_low') }}</span>
            @break

            @case('medium')
                <span class="badge bg-warning text-dark">{{ __('messages.priority_medium') }}</span>
            @break

            @case('high')
                <span class="badge bg-danger">{{ __('messages.priority_high') }}</span>
            @break

            @case('urgent')
                <span class="badge bg-dark">{{ __('messages.priority_urgent') }}</span>
            @break

        @endswitch

    </div>



    @if($ticket->description)

        <hr>

        <label class="mb-2">

            {{ __('messages.description') }}

        </label>

        <div class="ticket-description">

            {{ $ticket->description }}

        </div>

    @endif

</div>


@if($isStaff)
    @include('tickets.partials.quick-actions')
@endif


<style>

.ticket-side-card{

background:#fff;

border-radius:25px;

padding:25px;

box-shadow:0 15px 45px rgba(0,0,0,.08);

margin-bottom:20px;

}



.ticket-cover{

text-align:center;

padding-bottom:20px;

border-bottom:1px solid #edf2f7;

margin-bottom:20px;

}



.ticket-icon{

width:75px;

height:75px;

margin:auto;

border-radius:50%;

background:linear-gradient(135deg,#2563eb,#60a5fa);

display:flex;

align-items:center;

justify-content:center;

font-size:30px;

color:#fff;

margin-bottom:15px;

}



.ticket-cover h4{

font-weight:800;

margin-bottom:5px;

}



.ticket-cover p{

color:#64748b;

}



.ticket-info-list{

display:flex;

flex-direction:column;

gap:15px;

}



.ticket-item{

display:flex;

justify-content:space-between;

align-items:center;

}



.ticket-item span{

color:#64748b;

display:flex;

gap:8px;

align-items:center;

}



.status-box{

display:flex;

justify-content:space-between;

align-items:center;

margin-top:18px;

}



.ticket-description{

background:#f8fafc;

padding:15px;

border-radius:15px;

line-height:1.9;

}


body.dark-mode .ticket-side-card,
body.dark-mode .quick-actions-card{
    background:#1e293b;
}

body.dark-mode .ticket-cover{
    border-bottom-color:rgba(255,255,255,.08);
}

body.dark-mode .ticket-item span{
    color:#94a3b8;
}

body.dark-mode .ticket-description{
    background:rgba(255,255,255,.04);
    color:#e2e8f0;
}

</style>
