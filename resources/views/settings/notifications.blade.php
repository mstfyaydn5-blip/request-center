<x-app-layout>

@section('title', __('messages.notifications'))

<div class="container-fluid" style="max-width:900px">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-bell text-primary"></i>
                {{ __('messages.notifications') }}
            </h2>

            <p class="text-muted mb-0">
                {{ __('messages.notifications_intro') }}
            </p>
        </div>

        <a href="{{ route('settings.index') }}"
           class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-right me-1"></i>
            {{ __('messages.back_to_settings') }}
        </a>

    </div>

    {{-- إشعارات النظام --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-sliders text-primary me-2"></i>
                {{ __('messages.notification_settings') }}
            </h5>

            <div class="d-flex justify-content-between align-items-center py-3 border-bottom">

                <div>
                    <div class="fw-semibold">
                        {{ __('messages.new_ticket_notif') }}
                    </div>

                    <small class="text-muted">
                        {{ __('messages.new_ticket_notif_desc') }}
                    </small>
                </div>

                <div class="form-check form-switch fs-5">

                    <input class="form-check-input"
                           type="checkbox"
                           checked
                           disabled>

                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center py-3 border-bottom">

                <div>
                    <div class="fw-semibold">
                        {{ __('messages.status_update_notif') }}
                    </div>

                    <small class="text-muted">
                        {{ __('messages.status_update_notif_desc') }}
                    </small>
                </div>

                <div class="form-check form-switch fs-5">

                    <input class="form-check-input"
                           type="checkbox"
                           checked
                           disabled>

                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center py-3 border-bottom">

                <div>
                    <div class="fw-semibold">
                        {{ __('messages.new_message_notif') }}
                    </div>

                    <small class="text-muted">
                        {{ __('messages.new_message_notif_desc') }}
                    </small>
                </div>

                <div class="form-check form-switch fs-5">

                    <input class="form-check-input"
                           type="checkbox"
                           checked
                           disabled>

                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center pt-3">

                <div>
                    <div class="fw-semibold">
                        {{ __('messages.email_notif') }}
                    </div>

                    <small class="text-muted">
                        {{ __('messages.email_notif_desc') }}
                    </small>
                </div>

                <div class="form-check form-switch fs-5">

                    <input class="form-check-input"
                           type="checkbox"
                           disabled>

                </div>

            </div>

        </div>

    </div>

    {{-- معلومات --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-info-circle text-info me-2"></i>
                {{ __('messages.info_label') }}
            </h5>

            <div class="alert alert-light border rounded-3 mb-0">

                <i class="bi bi-bell-fill text-warning me-2"></i>

                {{ __('messages.notifications_bell_hint') }}

            </div>

        </div>

    </div>

</div>

</x-app-layout>