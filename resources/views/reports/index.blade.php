<x-app-layout>

@section('title', __('messages.reports_page_title'))

@php
    $statuses = [
        'new' => [__('messages.status_new'), 'bg-primary'],
        'in_progress' => [__('messages.status_in_progress'), 'bg-warning'],
        'waiting_employee' => [__('messages.status_waiting_employee'), 'bg-info'],
        'resolved' => [__('messages.status_resolved'), 'bg-success'],
        'closed' => [__('messages.status_closed'), 'bg-secondary'],
    ];

    $priorities = [
        'low' => [__('messages.priority_low'), 'bg-success'],
        'medium' => [__('messages.priority_medium'), 'bg-warning'],
        'high' => [__('messages.priority_high'), 'bg-danger'],
        'urgent' => [__('messages.priority_urgent'), 'bg-dark'],
    ];

    $maxMonthly = $monthlyCounts->max('count') ?: 1;
    $maxDept = $departmentCounts->max('tickets_count') ?: 1;
@endphp

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">{{ __('messages.reports_page_title') }}</h3>
        <p class="text-muted">{{ __('messages.reports_overview') }}</p>
    </div>

    {{-- Summary cards --}}
    <div class="row g-4 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">{{ __('messages.total_requests') }}</p>
                    <h3 class="fw-bold">{{ $totalTickets }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">{{ __('messages.no_dept_specified') }}</p>
                    <h3 class="fw-bold">{{ $unassignedCount }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">{{ __('messages.resolved_requests') }}</p>
                    <h3 class="fw-bold">{{ ($statusCounts['resolved'] ?? 0) + ($statusCounts['closed'] ?? 0) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">{{ __('messages.avg_resolution_time') }}</p>
                    <h3 class="fw-bold">
                        @if($avgResolutionHours)
                            {{ round($avgResolutionHours, 1) }} {{ __('messages.hours') }}
                        @else
                            —
                        @endif
                    </h3>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-4">

        {{-- Status breakdown --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 fw-bold">
                    {{ __('messages.requests_by_status') }}
                </div>
                <div class="card-body">
                    @foreach($statuses as $key => $meta)
                        @php $count = $statusCounts[$key] ?? 0; @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span>{{ $meta[0] }}</span>
                                <strong>{{ $count }}</strong>
                            </div>
                            <div class="progress" style="height:8px;">
                                <div class="progress-bar {{ $meta[1] }}"
                                     style="width: {{ $totalTickets > 0 ? round(($count / $totalTickets) * 100) : 0 }}%">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Priority breakdown --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 fw-bold">
                    {{ __('messages.requests_by_priority') }}
                </div>
                <div class="card-body">
                    @foreach($priorities as $key => $meta)
                        @php $count = $priorityCounts[$key] ?? 0; @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span>{{ $meta[0] }}</span>
                                <strong>{{ $count }}</strong>
                            </div>
                            <div class="progress" style="height:8px;">
                                <div class="progress-bar {{ $meta[1] }}"
                                     style="width: {{ $totalTickets > 0 ? round(($count / $totalTickets) * 100) : 0 }}%">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Monthly trend --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 fw-bold">
                    {{ __('messages.requests_last_6_months') }}
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-end gap-3" style="height:180px;">
                        @foreach($monthlyCounts as $m)
                            <div class="d-flex flex-column align-items-center flex-fill">
                                <div class="w-100 d-flex align-items-end justify-content-center" style="height:140px;">
                                    <div class="bg-primary rounded-top"
                                         style="width:60%; height: {{ $maxMonthly > 0 ? max(4, round(($m['count'] / $maxMonthly) * 140)) : 4 }}px;"
                                         title="{{ $m['count'] }}">
                                    </div>
                                </div>
                                <small class="text-muted mt-2">{{ $m['label'] }}</small>
                                <strong>{{ $m['count'] }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Departments --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 fw-bold">
                    {{ __('messages.requests_by_department') }}
                </div>
                <div class="card-body">
                    @forelse($departmentCounts as $department)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span>{{ $department->name }}</span>
                                <strong>{{ $department->tickets_count }}</strong>
                            </div>
                            <div class="progress" style="height:8px;">
                                <div class="progress-bar bg-primary"
                                     style="width: {{ $maxDept > 0 ? round(($department->tickets_count / $maxDept) * 100) : 0 }}%">
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">{{ __('messages.no_departments') }}</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

</div>

</x-app-layout>
