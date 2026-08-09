<x-app-layout>


@section('title', __('messages.tickets_page_title'))


<div class="container-fluid">


<div class="d-flex justify-content-between align-items-center mb-4">


<div>

<h3 class="fw-bold">
{{ __('messages.tickets_page_title') }}
</h3>

<p class="text-muted">
{{ __('messages.tickets_page_subtitle') }}
</p>


</div>



<a href="{{ route('tickets.create') }}"
class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

{{ __('messages.new_request') }}

</a>



</div>


@if(session('success'))
<div class="alert alert-success rounded-4 shadow-sm">
    <i class="bi bi-check-circle-fill"></i>
    {{ session('success') }}
</div>
@endif


<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">

    <div class="d-flex flex-wrap gap-2">

        <a href="{{ route('tickets.index', ['employee' => request('employee')]) }}"
           class="btn btn-sm {{ is_null($filter) ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">
            {{ __('messages.all') }}
        </a>

        <a href="{{ route('tickets.index', ['filter' => 'new', 'employee' => request('employee')]) }}"
           class="btn btn-sm {{ $filter === 'new' ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">
            {{ __('messages.new_requests') }}
        </a>

        <a href="{{ route('tickets.index', ['filter' => 'in_progress', 'employee' => request('employee')]) }}"
           class="btn btn-sm {{ $filter === 'in_progress' ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">
            {{ __('messages.in_progress') }}
        </a>

        <a href="{{ route('tickets.index', ['filter' => 'completed', 'employee' => request('employee')]) }}"
           class="btn btn-sm {{ $filter === 'completed' ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">
            {{ __('messages.completed') }}
        </a>

    </div>

    @if(auth()->user()->isManager() || auth()->user()->isAdmin())

        <form method="GET" action="{{ route('tickets.index') }}" class="d-flex">

            @if(request('filter'))
                <input type="hidden" name="filter" value="{{ request('filter') }}">
            @endif

            <div class="input-group shadow-sm" style="width:260px;">

                <span class="input-group-text bg-white border-end-0 rounded-start-4">
                    <i class="bi bi-people-fill text-primary"></i>
                </span>

                <select
                    name="employee"
                    class="form-select border-start-0 rounded-end-4"
                    onchange="this.form.submit()">

                    <option value="">{{ __('messages.all_employees') }}</option>

                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}"
                            {{ request('employee') == $employee->id ? 'selected' : '' }}>
                            {{ $employee->name }}
                        </option>
                    @endforeach

                </select>

            </div>

        </form>

    @endif

</div>



<div class="card shadow-sm border-0 rounded-4">


<div class="card-body">



<div class="table-responsive">


<table class="table align-middle">


<thead>

<tr>

<th>
{{ __('messages.ticket_number') }}
</th>

<th>
{{ __('messages.title') }}
</th>

@if(auth()->user()->isManager() || auth()->user()->isAdmin())
<th>
{{ __('messages.employee') }}
</th>
@endif

<th>
{{ __('messages.status') }}
</th>


<th>
{{ __('messages.priority') }}
</th>


<th>
{{ __('messages.date') }}
</th>


<th>
{{ __('messages.actions') }}
</th>


</tr>

</thead>



<tbody>


@foreach($tickets as $ticket)


<tr>


<td>
#{{ $ticket->id }}
</td>



<td>

{{ $ticket->title }}

</td>

@if(auth()->user()->isManager() || auth()->user()->isAdmin())
<td>
{{ $ticket->user->name }}
</td>
@endif


<td>


@if($ticket->status == 'new')

<span class="badge bg-primary">
{{ __('messages.status_new') }}
</span>


@elseif($ticket->status == 'in_progress')


<span class="badge bg-warning text-dark">
{{ __('messages.status_in_progress') }}
</span>


@elseif($ticket->status == 'waiting_employee')


<span class="badge bg-info text-dark">
{{ __('messages.status_waiting_employee') }}
</span>


@elseif($ticket->status == 'resolved')


<span class="badge bg-success">
{{ __('messages.status_resolved') }}
</span>


@elseif($ticket->status == 'closed')


<span class="badge bg-secondary">
{{ __('messages.status_closed') }}
</span>


@endif


</td>




<td>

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

</td>




<td>

{{ $ticket->created_at->format('Y-m-d') }}

</td>





<td>


<a href="{{ route('tickets.show', $ticket) }}"
   class="btn btn-sm btn-primary" title="{{ __('messages.view') }}">

    <i class="bi bi-eye"></i>

</a>

@php
    $canEdit = auth()->user()->isManager() || auth()->user()->isAdmin() || ($ticket->user_id === auth()->id() && $ticket->status === 'new');
@endphp

@if($canEdit)
<a href="{{ route('tickets.edit', $ticket) }}"
   class="btn btn-sm btn-warning" title="{{ __('messages.edit') }}">

    <i class="bi bi-pencil"></i>

</a>
@endif



</td>


</tr>



@endforeach



</tbody>



</table>


@if($tickets->isEmpty())
<div class="text-center text-muted py-5">
{{ __('messages.no_requests_currently') }}
</div>
@endif


</div>


<div class="mt-3">
{{ $tickets->links() }}
</div>


</div>


</div>


</div>


</x-app-layout>
