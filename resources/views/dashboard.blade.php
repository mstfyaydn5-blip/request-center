<x-app-layout>


@section('title', __('messages.dashboard'))


@php
    $isStaff = auth()->user()->isManager() || auth()->user()->isAdmin();
@endphp


<div class="container-fluid">


<div class="mb-4">

    <h3 class="fw-bold">
        {{ __('messages.dashboard') }}
    </h3>

    <p class="text-muted">
        {{ __('messages.dashboard_welcome', ['name' => auth()->user()->name]) }}
        {{ $isStaff ? __('messages.dashboard_summary_staff') : __('messages.dashboard_summary_employee') }}
    </p>

</div>


{{-- Statistics --}}

<div class="row g-4">


<div class="col-xl-3 col-md-6">
<div class="card border-0 shadow-sm rounded-4">
<div class="card-body">
<div class="d-flex justify-content-between">
<div>
<p class="text-muted mb-1">{{ __('messages.total_requests') }}</p>
<h3 class="fw-bold">{{ $stats['total'] }}</h3>
</div>
<div class="icon-box bg-primary">
<i class="bi bi-ticket-perforated"></i>
</div>
</div>
</div>
</div>
</div>


<div class="col-xl-3 col-md-6">
<div class="card border-0 shadow-sm rounded-4">
<div class="card-body">
<div class="d-flex justify-content-between">
<div>
<p class="text-muted mb-1">{{ __('messages.new_requests') }}</p>
<h3 class="fw-bold">{{ $stats['new'] }}</h3>
</div>
<div class="icon-box bg-info">
<i class="bi bi-stars"></i>
</div>
</div>
</div>
</div>
</div>


<div class="col-xl-3 col-md-6">
<div class="card border-0 shadow-sm rounded-4">
<div class="card-body">
<div class="d-flex justify-content-between">
<div>
<p class="text-muted mb-1">{{ __('messages.in_progress') }}</p>
<h3 class="fw-bold">{{ $stats['in_progress'] + $stats['waiting_employee'] }}</h3>
</div>
<div class="icon-box bg-warning">
<i class="bi bi-clock"></i>
</div>
</div>
</div>
</div>
</div>


<div class="col-xl-3 col-md-6">
<div class="card border-0 shadow-sm rounded-4">
<div class="card-body">
<div class="d-flex justify-content-between">
<div>
<p class="text-muted mb-1">{{ __('messages.resolved_requests') }}</p>
<h3 class="fw-bold">{{ $stats['resolved'] + $stats['closed'] }}</h3>
</div>
<div class="icon-box bg-success">
<i class="bi bi-check-circle"></i>
</div>
</div>
</div>
</div>
</div>


</div>


{{-- Latest Tickets --}}


<div class="card border-0 shadow-sm rounded-4 mt-5">


<div class="card-header bg-white border-0 fw-bold d-flex justify-content-between align-items-center">

    <span>{{ $isStaff ? __('messages.latest_requests_staff') : __('messages.latest_requests_employee') }}</span>

    <a href="{{ route('tickets.index') }}" class="btn btn-sm btn-outline-primary">
        {{ __('messages.show_all') }}
    </a>

</div>



<div class="table-responsive">


<table class="table align-middle mb-0">


<thead>

<tr>

<th>#</th>

<th>{{ __('messages.title') }}</th>

@if($isStaff)
<th>{{ __('messages.employee') }}</th>
@endif

<th>{{ __('messages.department') }}</th>

<th>{{ __('messages.status') }}</th>

<th>{{ __('messages.date') }}</th>

</tr>

</thead>



<tbody>

@forelse($tickets as $ticket)

<tr>

<td>#{{ $ticket->id }}</td>

<td>
    <a href="{{ route('tickets.show', $ticket) }}" class="text-decoration-none">
        {{ $ticket->title }}
    </a>
</td>

@if($isStaff)
<td>{{ $ticket->user->name }}</td>
@endif

<td>{{ $ticket->department?->name ?? '—' }}</td>

<td>

@switch($ticket->status)
    @case('new')
        <span class="badge bg-primary">{{ __('messages.status_new') }}</span>
        @break
    @case('in_progress')
        <span class="badge bg-warning text-dark">{{ __('messages.status_in_progress') }}</span>
        @break
    @case('waiting_employee')
        <span class="badge bg-info text-dark">{{ __('messages.status_waiting_employee') }}</span>
        @break
    @case('resolved')
        <span class="badge bg-success">{{ __('messages.status_resolved') }}</span>
        @break
    @case('closed')
        <span class="badge bg-secondary">{{ __('messages.status_closed') }}</span>
        @break
@endswitch

</td>

<td>{{ $ticket->created_at->format('Y-m-d') }}</td>

</tr>

@empty

<tr>
    <td colspan="{{ $isStaff ? 6 : 5 }}" class="text-center text-muted py-4">
        {{ __('messages.no_requests_yet') }}
    </td>
</tr>

@endforelse



</tbody>



</table>


</div>


</div>


</div>


<style>


.icon-box{
width:50px;
height:50px;
border-radius:15px;
display:flex;
align-items:center;
justify-content:center;
color:white;
font-size:22px;
}


</style>


</x-app-layout>
