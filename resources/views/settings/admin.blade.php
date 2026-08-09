<x-app-layout>

@section('title', __('messages.admin_panel'))

<div class="container-fluid" style="max-width:1400px">

<div class="d-flex justify-content-between align-items-center mb-5">

    <div>

        <h1 class="fw-bold d-flex align-items-center gap-3">

            <div class="rounded-4 bg-danger bg-opacity-10 p-3">

                <i class="bi bi-cpu-fill text-danger fs-2"></i>

            </div>

            {{ __('messages.admin_panel') }}

        </h1>

        <p class="text-muted mb-0">

            {{ __('messages.admin_tools_intro') }}

        </p>

    </div>

    <a href="{{ route('settings.index') }}"
       class="btn btn-outline-secondary rounded-pill px-4">

        <i class="bi bi-arrow-right me-2"></i>

        {{ __('messages.back_to_settings') }}

    </a>

</div>

@if(session('success'))

    <div class="alert alert-success rounded-4 mb-4">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
    </div>

@endif

@if(session('error'))

    <div class="alert alert-danger rounded-4 mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        {{ session('error') }}
    </div>

@endif

@if($isDownForMaintenance)

    <div class="alert alert-warning rounded-4 mb-4 d-flex align-items-center gap-2">
        <i class="bi bi-cone-striped fs-5"></i>
        <div>
            <strong>{{ __('messages.maintenance_notice_title') }}</strong>
            {{ __('messages.maintenance_notice_desc') }}
        </div>
    </div>

@endif

<div class="row g-4 mb-5">

    <div class="col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <small class="text-muted">
                            {{ __('messages.users') }}
                        </small>

                        <h2 class="fw-bold mt-2">
                            {{ \App\Models\User::count() }}
                        </h2>

                        <span class="badge bg-primary">
                            {{ __('messages.total_users') }}
                        </span>

                    </div>

                    <div class="rounded-4 bg-primary bg-opacity-10 p-3">

                        <i class="bi bi-people-fill text-primary fs-2"></i>

                    </div>

                </div>

                <hr>

                <a href="{{ route('users.index') }}"
                   class="btn btn-primary w-100 rounded-pill">

                    {{ __('messages.manage_users') }}

                </a>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <small class="text-muted">
                            {{ __('messages.departments') }}
                        </small>

                        <h2 class="fw-bold mt-2">
                            {{ \App\Models\Department::count() }}
                        </h2>

                        <span class="badge bg-success">
                            {{ __('messages.current_departments') }}
                        </span>

                    </div>

                    <div class="rounded-4 bg-success bg-opacity-10 p-3">

                        <i class="bi bi-diagram-3-fill text-success fs-2"></i>

                    </div>

                </div>

                <hr>

                <a href="{{ route('departments.index') }}"
                   class="btn btn-success w-100 rounded-pill">

                    {{ __('messages.manage_departments') }}

                </a>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <small class="text-muted">
                            {{ __('messages.requests') }}
                        </small>

                        <h2 class="fw-bold mt-2">
                            {{ \App\Models\Ticket::count() }}
                        </h2>

                        <span class="badge bg-warning text-dark">
                            {{ __('messages.all_requests_badge') }}
                        </span>

                    </div>

                    <div class="rounded-4 bg-warning bg-opacity-10 p-3">

                        <i class="bi bi-ticket-perforated-fill text-warning fs-2"></i>

                    </div>

                </div>

                <hr>

                <a href="{{ route('tickets.index') }}"
                   class="btn btn-warning w-100 rounded-pill">

                    {{ __('messages.view_requests') }}

                </a>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <small class="text-muted">
                            {{ __('messages.reports') }}
                        </small>

                        <h2 class="fw-bold mt-2">
                            {{ now()->format('Y') }}
                        </h2>

                        <span class="badge bg-danger">
                            {{ __('messages.system_statistics') }}
                        </span>

                    </div>

                    <div class="rounded-4 bg-danger bg-opacity-10 p-3">

                        <i class="bi bi-bar-chart-fill text-danger fs-2"></i>

                    </div>

                </div>

                <hr>

                <a href="{{ route('reports.index') }}"
                   class="btn btn-danger w-100 rounded-pill">

                    {{ __('messages.open_reports') }}

                </a>

            </div>

        </div>

    </div>

</div>

{{-- أدوات الإدارة --}}
<div class="card border-0 shadow-sm rounded-4 mb-5">

    <div class="card-header bg-transparent border-0 py-4">

        <div class="d-flex align-items-center gap-3">

            <div class="bg-primary bg-opacity-10 rounded-4 p-3">

                <i class="bi bi-tools text-primary fs-3"></i>

            </div>

            <div>

                <h4 class="fw-bold mb-1">
                    {{ __('messages.admin_tools') }}
                </h4>

                <small class="text-muted">
                    {{ __('messages.admin_tools_maintenance_desc') }}
                </small>

            </div>

        </div>

    </div>

    <div class="card-body">

        <div class="row g-4">

        <div class="col-lg-3 col-md-6">

    <div class="card border-0 shadow-sm rounded-4 h-100">

        <div class="card-body text-center p-4">

            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                 style="width:70px;height:70px">

                <i class="bi bi-trash3-fill text-warning fs-2"></i>

            </div>

            <h5 class="fw-bold">
                {{ __('messages.clear_cache') }}
            </h5>

            <p class="text-muted small">
                {{ __('messages.clear_cache_desc') }}
            </p>

            <form method="POST" action="{{ route('settings.admin.cache-clear') }}" class="admin-tool-form">
                @csrf

                <button type="submit" class="btn btn-warning rounded-pill w-100">
                    <span class="btn-label">{{ __('messages.clean_action') }}</span>
                    <span class="btn-spinner spinner-border spinner-border-sm ms-1" hidden></span>
                </button>
            </form>

        </div>

    </div>

</div>

<div class="col-lg-3 col-md-6">

    <div class="card border-0 shadow-sm rounded-4 h-100">

        <div class="card-body text-center p-4">

            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                 style="width:70px;height:70px">

                <i class="bi bi-lightning-charge-fill text-primary fs-2"></i>

            </div>

            <h5 class="fw-bold">
                Optimize
            </h5>

            <p class="text-muted small">
                {{ __('messages.optimize_app_desc') }}
            </p>

            <form method="POST" action="{{ route('settings.admin.optimize') }}" class="admin-tool-form">
                @csrf

                <button type="submit" class="btn btn-primary rounded-pill w-100">
                    <span class="btn-label">{{ __('messages.run_action') }}</span>
                    <span class="btn-spinner spinner-border spinner-border-sm ms-1" hidden></span>
                </button>
            </form>

        </div>

    </div>

</div>

<div class="col-lg-3 col-md-6">

    <div class="card border-0 shadow-sm rounded-4 h-100">

        <div class="card-body text-center p-4">

            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                 style="width:70px;height:70px">

                <i class="bi bi-database-fill text-success fs-2"></i>

            </div>

            <h5 class="fw-bold">
                Backup
            </h5>

            <p class="text-muted small">
                {{ __('messages.backup_desc') }}
            </p>

            <form method="POST"
      action="{{ route('settings.admin.backup') }}"
      class="admin-tool-form">

    @csrf

    <button
        type="submit"
        class="btn btn-success rounded-pill w-100">

        <span class="btn-label">
            {{ __('messages.create_and_download') }}
        </span>

        <span class="btn-spinner spinner-border spinner-border-sm ms-1" hidden></span>

    </button>

</form>

        </div>

    </div>

</div>

<div class="col-lg-3 col-md-6">

    <div class="card border-0 shadow-sm rounded-4 h-100">

        <div class="card-body text-center p-4">

            <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                 style="width:70px;height:70px">

                <i class="bi bi-{{ $isDownForMaintenance ? 'play-circle-fill' : 'exclamation-triangle-fill' }} text-danger fs-2"></i>

            </div>

            <h5 class="fw-bold">
                {{ __('messages.maintenance_mode') }}
            </h5>

            <p class="text-muted small">
                {{ $isDownForMaintenance ? __('messages.maintenance_stopped_desc') : __('messages.maintenance_toggle_desc') }}
            </p>

            <form
                method="POST"
                action="{{ $isDownForMaintenance
    ? route('settings.admin.maintenance-off')
    : route('settings.admin.maintenance-on') }}"
                class="admin-tool-form"
                data-confirm="{{ $isDownForMaintenance ? __('messages.restart_app_confirm') : __('messages.maintenance_on_confirm') }}"
            >
                @csrf

                <button type="submit" class="btn btn-danger rounded-pill w-100">
                    <span class="btn-label">{{ $isDownForMaintenance ? __('messages.restart') : __('messages.manage_action') }}</span>
                    <span class="btn-spinner spinner-border spinner-border-sm ms-1" hidden></span>
                </button>
            </form>

        </div>

    </div>

</div>

        </div>

    </div>

</div>

{{-- معلومات النظام --}}
<div class="card border-0 shadow-sm rounded-4 mb-5">

    <div class="card-header bg-transparent border-0 py-4">

        <div class="d-flex align-items-center gap-3">

            <div class="bg-secondary bg-opacity-10 rounded-4 p-3">

                <i class="bi bi-info-circle text-secondary fs-3"></i>

            </div>

            <div>

                <h4 class="fw-bold mb-1">
                    {{ __('messages.system_info') }}
                </h4>

                <small class="text-muted">
                    {{ __('messages.technical_info_title') }}
                </small>

            </div>

        </div>

    </div>

    <div class="card-body">

        <div class="row g-4">

            <div class="col-md-3 col-6">
                <small class="text-muted d-block mb-1">{{ __('messages.php_version') }}</small>
                <strong>{{ $phpVersion }}</strong>
            </div>

            <div class="col-md-3 col-6">
                <small class="text-muted d-block mb-1">{{ __('messages.laravel_version') }}</small>
                <strong>{{ $laravelVersion }}</strong>
            </div>

            <div class="col-md-3 col-6">
                <small class="text-muted d-block mb-1">{{ __('messages.environment') }}</small>
                <strong>{{ app()->environment() }}</strong>
            </div>

            <div class="col-md-3 col-6">
                <small class="text-muted d-block mb-1">{{ __('messages.maintenance_mode_status') }}</small>
                <strong class="{{ $isDownForMaintenance ? 'text-danger' : 'text-success' }}">
                    {{ $isDownForMaintenance ? __('messages.enabled') : __('messages.disabled') }}
                </strong>
            </div>

            @if($diskFreeSpace && $diskTotalSpace)
                <div class="col-12">
                    @php
                        $usedSpace = $diskTotalSpace - $diskFreeSpace;
                        $usedPercent = round(($usedSpace / $diskTotalSpace) * 100, 1);
                    @endphp

                    <small class="text-muted d-block mb-1">
                        {{ __('messages.used_storage') }}: {{ $usedPercent }}%
                        ({{ round($diskFreeSpace / 1073741824, 1) }} GB {{ __('messages.available_of') }} {{ round($diskTotalSpace / 1073741824, 1) }} GB)
                    </small>

                    <div class="progress" style="height:8px">
                        <div
                            class="progress-bar {{ $usedPercent > 85 ? 'bg-danger' : ($usedPercent > 60 ? 'bg-warning' : 'bg-success') }}"
                            style="width:{{ $usedPercent }}%"
                        ></div>
                    </div>
                </div>
            @endif

        </div>

    </div>

</div>

<script>

document.querySelectorAll(".admin-tool-form").forEach(function (form) {

    form.addEventListener("submit", function (e) {

        const confirmMessage = form.getAttribute("data-confirm");

        if (confirmMessage && !confirm(confirmMessage)) {
            e.preventDefault();
            return;
        }

        const btn = form.querySelector("button[type=submit]");

        if (!btn) return;

        const label = btn.querySelector(".btn-label");
        const spinner = btn.querySelector(".btn-spinner");

        btn.disabled = true;

        if (spinner) spinner.hidden = false;

        if (label) label.textContent = @json(__('messages.in_progress_text')) ;

    });

});


</script>

</div>

</x-app-layout>