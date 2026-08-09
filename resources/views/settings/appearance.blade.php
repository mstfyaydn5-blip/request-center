<x-app-layout>

@section('title', __('messages.appearance'))

<div class="container-fluid" style="max-width:900px">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-palette text-primary"></i>
                {{ __('messages.appearance') }}
            </h2>

            <p class="text-muted mb-0">
                {{ __('messages.appearance_intro') }}
            </p>
        </div>

        <a href="{{ route('settings.index') }}"
           class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-right me-1"></i>
            {{ __('messages.back_to_settings') }}
        </a>

    </div>

    {{-- الوضع --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-moon-stars text-primary me-2"></i>
                        {{ __('messages.dark_mode') }}
                    </h5>

                    <p class="text-muted mb-0">
                        {{ __('messages.dark_mode_desc') }}
                    </p>

                </div>

                <button class="btn btn-primary rounded-pill px-4"
                        id="themeToggle">

                    <i class="bi bi-moon-stars-fill me-1"></i>

                    {{ __('messages.toggle_mode') }}

                </button>

            </div>

        </div>

    </div>

    {{-- قريباً --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">

                <i class="bi bi-stars text-warning me-2"></i>

                {{ __('messages.coming_soon_section') }}

            </h5>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="border rounded-4 p-4 text-center">

                        <i class="bi bi-palette2 fs-2 text-primary"></i>

                        <h6 class="mt-3 fw-bold">
                            {{ __('messages.system_colors') }}
                        </h6>

                        <small class="text-muted">
                            {{ __('messages.coming_soon') }}
                        </small>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="border rounded-4 p-4 text-center">

                        <i class="bi bi-display fs-2 text-success"></i>

                        <h6 class="mt-3 fw-bold">
                            {{ __('messages.interface_look') }}
                        </h6>

                        <small class="text-muted">
                            {{ __('messages.coming_soon') }}
                        </small>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="border rounded-4 p-4 text-center">

                        <i class="bi bi-brightness-high fs-2 text-warning"></i>

                        <h6 class="mt-3 fw-bold">
                            {{ __('messages.system_settings_option') }}
                        </h6>

                        <small class="text-muted">
                            {{ __('messages.coming_soon') }}
                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

document.getElementById('themeToggle').addEventListener('click', function () {

    document.getElementById('darkModeToggle').click();

});

</script>

</x-app-layout>