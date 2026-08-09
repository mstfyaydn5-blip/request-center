<x-app-layout>

@section('title', __('messages.ticket_settings'))

<div class="container-fluid" style="max-width:900px">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-ticket-perforated text-primary"></i>
                {{ __('messages.ticket_settings') }}
            </h2>

            <p class="text-muted mb-0">
                {{ __('messages.tickets_settings_intro') }}
            </p>
        </div>

        <a href="{{ route('settings.index') }}"
           class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-right me-1"></i>
            {{ __('messages.back_to_settings') }}
        </a>

    </div>

    {{-- إنشاء الطلبات --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-plus-circle text-success me-2"></i>
                {{ __('messages.creating_requests') }}
            </h5>

            <div class="d-flex justify-content-between align-items-center py-3 border-bottom">

                <div>
                    <div class="fw-semibold">{{ __('messages.allow_creating_requests') }}</div>
                    <small class="text-muted">
                        {{ __('messages.allow_creating_requests_desc') }}
                    </small>
                </div>

                <div class="form-check form-switch fs-5">
                    <input class="form-check-input" checked disabled type="checkbox">
                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center py-3">

                <div>
                    <div class="fw-semibold">{{ __('messages.attach_files_to_request') }}</div>
                    <small class="text-muted">
                        {{ __('messages.coming_soon_future') }}
                    </small>
                </div>

                <div class="form-check form-switch fs-5">
                    <input class="form-check-input" disabled type="checkbox">
                </div>

            </div>

        </div>

    </div>

    {{-- الإعدادات الافتراضية --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-sliders text-primary me-2"></i>
                {{ __('messages.default_settings') }}
            </h5>

            <div class="row g-4">

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        {{ __('messages.default_priority') }}
                    </label>

                    <input class="form-control" value="{{ __('messages.priority_medium') }}" readonly>

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        {{ __('messages.default_status') }}
                    </label>

                    <input class="form-control" value="{{ __('messages.status_new') }}" readonly>

                </div>

            </div>

        </div>

    </div>

    {{-- الرسائل --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-chat-dots text-info me-2"></i>
                {{ __('messages.messages_in_ticket') }}
            </h5>

            <div class="d-flex justify-content-between align-items-center py-3 border-bottom">

                <div>
                    <div class="fw-semibold">
                        {{ __('messages.allow_replies') }}
                    </div>

                    <small class="text-muted">
                        {{ __('messages.allow_replies_desc') }}
                    </small>

                </div>

                <div class="form-check form-switch fs-5">
                    <input class="form-check-input" checked disabled type="checkbox">
                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center pt-3">

                <div>
                    <div class="fw-semibold">
                        {{ __('messages.attachments_in_chat') }}
                    </div>

                    <small class="text-muted">
                        {{ __('messages.coming_soon_dot') }}
                    </small>

                </div>

                <div class="form-check form-switch fs-5">
                    <input class="form-check-input" disabled type="checkbox">
                </div>

            </div>

        </div>

    </div>

    {{-- قريباً --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4 text-center">

            <i class="bi bi-stars fs-1 text-warning"></i>

            <h5 class="fw-bold mt-3">
                {{ __('messages.upcoming_features') }}
            </h5>

            <p class="text-muted mb-0">

                {{ __('messages.upcoming_features_intro') }}
                <br>
                • {{ __('messages.feature_templates') }}
                <br>
                • SLA
                <br>
                • {{ __('messages.feature_escalation') }}
                <br>
                • {{ __('messages.feature_routing') }}
                <br>
                • {{ __('messages.feature_working_hours') }}

            </p>

        </div>

    </div>

</div>

</x-app-layout>