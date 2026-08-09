<x-app-layout>

@section('title', __('messages.system'))

<div class="container-fluid" style="max-width:900px">

    @if(session('success'))
        <div class="alert alert-success rounded-4 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('settings.system.update') }}">
        @csrf

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold mb-1 d-flex align-items-center gap-2">
                    <i class="bi bi-cpu text-primary"></i>
                    {{ __('messages.system_management') }}
                </h2>

                <p class="text-muted mb-0">
                    {{ __('messages.system_settings_intro') }}
                </p>

            </div>

            <a href="{{ route('settings.index') }}"
               class="btn btn-outline-secondary rounded-pill px-4">

                <i class="bi bi-arrow-right me-1"></i>

                {{ __('messages.back_to_settings') }}

            </a>

        </div>

        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">

                    <i class="bi bi-sliders text-primary me-2"></i>

                    {{ __('messages.general_settings') }}

                </h5>

                <div class="row g-4">

                <div class="col-md-6">

    <label class="form-label fw-semibold">
        {{ __('messages.system_name') }}
    </label>

    <input
        type="text"
        name="system_name"
        class="form-control"
        value="{{ old('system_name', $settings['system_name']) }}">

</div>

<div class="col-md-6">

    <label class="form-label fw-semibold">
        {{ __('messages.system_email') }}
    </label>

    <input
        type="email"
        name="system_email"
        class="form-control"
        value="{{ old('system_email', $settings['system_email']) }}">

</div>

<div class="col-md-6">

    <label class="form-label fw-semibold">
        {{ __('messages.timezone') }}
    </label>

    <select
        name="timezone"
        class="form-select">

        <option value="Asia/Baghdad"
            {{ $settings['timezone'] == 'Asia/Baghdad' ? 'selected' : '' }}>
            {{ app()->getLocale() === 'ar' ? 'بغداد' : 'Baghdad' }}
        </option>

        <option value="Asia/Riyadh"
            {{ $settings['timezone'] == 'Asia/Riyadh' ? 'selected' : '' }}>
            {{ app()->getLocale() === 'ar' ? 'الرياض' : 'Riyadh' }}
        </option>

        <option value="UTC"
            {{ $settings['timezone'] == 'UTC' ? 'selected' : '' }}>
            UTC
        </option>

    </select>

</div>

<div class="col-md-6">

    <label class="form-label fw-semibold">
        {{ __('messages.system_language') }}
    </label>

    <select
        name="language"
        class="form-select">

        <option value="ar"
            {{ $settings['language'] == 'ar' ? 'selected' : '' }}>
            العربية
        </option>

        <option value="en"
            {{ $settings['language'] == 'en' ? 'selected' : '' }}>
            English
        </option>

    </select>

</div>

<div class="col-md-6">

    <label class="form-label fw-semibold">
        {{ __('messages.tickets_per_page') }}
    </label>

    <input
        type="number"
        name="tickets_per_page"
        min="5"
        max="100"
        class="form-control"
        value="{{ old('tickets_per_page', $settings['tickets_per_page']) }}">

</div>

<div class="col-md-6">

    <label class="form-label fw-semibold">
        {{ __('messages.default_priority') }}
    </label>

    <select
        name="default_priority"
        class="form-select">

        <option value="low" {{ $settings['default_priority'] == 'low' ? 'selected' : '' }}>
            {{ __('messages.priority_low') }}
        </option>

        <option value="medium" {{ $settings['default_priority'] == 'medium' ? 'selected' : '' }}>
            {{ __('messages.priority_medium') }}
        </option>

        <option value="high" {{ $settings['default_priority'] == 'high' ? 'selected' : '' }}>
            {{ __('messages.priority_high') }}
        </option>

        <option value="urgent" {{ $settings['default_priority'] == 'urgent' ? 'selected' : '' }}>
            {{ __('messages.priority_urgent') }}
        </option>

    </select>

</div>

<div class="col-12">

    <div class="form-check form-switch mt-2">

        <input
            class="form-check-input"
            type="checkbox"
            id="mail_notifications"
            name="mail_notifications"
            value="1"
            {{ $settings['mail_notifications'] ? 'checked' : '' }}>

        <label
            class="form-check-label fw-semibold"
            for="mail_notifications">

            {{ __('messages.enable_mail_notifications') }}

        </label>

    </div>

</div>

                </div>

            </div>

        </div>

        {{-- معلومات النظام --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-info-circle text-primary me-2"></i>
                    {{ __('messages.system_info') }}
                </h5>

                <div class="row g-4">

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            {{ __('messages.version') }}
                        </label>

                        <input
                            class="form-control"
                            value="v1.0.0"
                            readonly>

                    </div>

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Laravel
                        </label>

                        <input
                            class="form-control"
                            value="{{ app()->version() }}"
                            readonly>

                    </div>

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            PHP
                        </label>

                        <input
                            class="form-control"
                            value="{{ PHP_VERSION }}"
                            readonly>

                    </div>

                </div>

            </div>

        </div>

        {{-- حالة النظام --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-activity text-success me-2"></i>
                    {{ __('messages.system_status') }}
                </h5>

                <div class="row g-3">

                    <div class="col-md-4">

                        <div class="border rounded-4 p-4 text-center h-100">

                            <i class="bi bi-check-circle-fill text-success fs-1"></i>

                            <h6 class="fw-bold mt-3">
                                {{ __('messages.system_word') }}
                            </h6>

                            <span class="badge bg-success">
                                {{ __('messages.running') }}
                            </span>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="border rounded-4 p-4 text-center h-100">

                            <i class="bi bi-database-fill text-primary fs-1"></i>

                            <h6 class="fw-bold mt-3">
                                {{ __('messages.database') }}
                            </h6>

                            <span class="badge bg-primary">
                                {{ __('messages.connected') }}
                            </span>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="border rounded-4 p-4 text-center h-100">

                            <i class="bi bi-shield-check text-warning fs-1"></i>

                            <h6 class="fw-bold mt-3">
                                {{ __('messages.security') }}
                            </h6>

                            <span class="badge bg-warning text-dark">
                                {{ __('messages.good') }}
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- معلومات إضافية --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-tools me-2"></i>
                    {{ __('messages.additional_info') }}
                </h5>

                <table class="table align-middle mb-0">

                    <tbody>

                        <tr>
                            <td class="fw-semibold">{{ __('messages.environment') }}</td>
                            <td>{{ app()->environment() }}</td>
                        </tr>

                        <tr>
                            <td class="fw-semibold">{{ __('messages.current_timezone') }}</td>
                            <td>{{ $settings['timezone'] }}</td>
                        </tr>

                        <tr>
                            <td class="fw-semibold">{{ __('messages.system_language') }}</td>
                            <td>{{ strtoupper($settings['language']) }}</td>
                        </tr>

                        <tr>
                            <td class="fw-semibold">{{ __('messages.updated_at') }}</td>
                            <td>{{ now()->format('Y-m-d H:i') }}</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('settings.index') }}"
               class="btn btn-light border rounded-pill px-4">

                {{ __('messages.cancel') }}

            </a>

            <button
                type="submit"
                class="btn btn-primary rounded-pill px-5">

                <i class="bi bi-check-circle me-2"></i>

                {{ __('messages.save_settings') }}

            </button>

        </div>

    </form>

</div>

</x-app-layout>