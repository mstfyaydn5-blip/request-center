<x-app-layout>

@section('title', __('messages.settings_page_title'))

<div class="container-fluid">

    <div class="mb-4">

        <h3 class="fw-bold">
            ⚙️ {{ __('messages.settings_page_title') }}
        </h3>

        <p class="text-muted">
            {{ __('messages.settings_manage_intro') }}
        </p>

    </div>

    <div class="row g-4">

        <div class="col-md-6 col-xl-4">
            <a href="{{ route('settings.account') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 setting-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-person-circle display-5 text-primary"></i>
                        <h5 class="mt-3 fw-bold">{{ __('messages.account') }}</h5>
                        <p class="text-muted mb-0">{{ __('messages.account_desc') }}</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-4">
            <a href="{{ route('settings.security') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 setting-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-shield-lock display-5 text-danger"></i>
                        <h5 class="mt-3 fw-bold">{{ __('messages.security') }}</h5>
                        <p class="text-muted mb-0">{{ __('messages.security_desc') }}</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-4">
            <a href="{{ route('settings.appearance') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 setting-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-palette display-5 text-warning"></i>
                        <h5 class="mt-3 fw-bold">{{ __('messages.appearance') }}</h5>
                        <p class="text-muted mb-0">{{ __('messages.appearance_desc') }}</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-4">
            <a href="{{ route('settings.notifications') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 setting-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-bell display-5 text-info"></i>
                        <h5 class="mt-3 fw-bold">{{ __('messages.notifications') }}</h5>
                        <p class="text-muted mb-0">{{ __('messages.notifications_desc') }}</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-4">
            <a href="{{ route('settings.tickets') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 setting-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-ticket-perforated display-5 text-success"></i>
                        <h5 class="mt-3 fw-bold">{{ __('messages.requests') }}</h5>
                        <p class="text-muted mb-0">{{ __('messages.tickets_settings_desc') }}</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-4">
            <a href="{{ route('settings.system') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 setting-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-gear display-5 text-secondary"></i>
                        <h5 class="mt-3 fw-bold">{{ __('messages.system') }}</h5>
                        <p class="text-muted mb-0">{{ __('messages.system_settings_desc') }}</p>
                    </div>
                </div>
            </a>
        </div>

        @if(auth()->user()->isAdmin())
        <div class="col-md-6 col-xl-4">
            <a href="{{ route('settings.admin') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 setting-card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-cpu display-5 text-dark"></i>
                        <h5 class="mt-3 fw-bold">{{ __('messages.admin_panel') }}</h5>
                        <p class="text-muted mb-0">{{ __('messages.admin_settings_desc') }}</p>
                    </div>
                </div>
            </a>
        </div>
        @endif

    </div>

</div>

<style>
.setting-card{
    transition:.25s;
}

.setting-card:hover{
    transform:translateY(-6px);
    box-shadow:0 18px 35px rgba(37,99,235,.15)!important;
}
</style>

</x-app-layout>