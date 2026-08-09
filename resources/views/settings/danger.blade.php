<x-app-layout>

@section('title', __('messages.danger_zone'))

<div class="container-fluid" style="max-width:900px">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1 d-flex align-items-center gap-2 text-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ __('messages.danger_zone') }}
            </h2>

            <p class="text-muted mb-0">
                {{ __('messages.danger_zone_intro') }}
            </p>
        </div>

        <a href="{{ route('settings.security') }}"
           class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-right me-1"></i>
            {{ __('messages.back') }}
        </a>

    </div>

    {{-- حذف الحساب --}}
    <div class="card border-danger shadow-sm rounded-4">

        <div class="card-header bg-danger text-white">

            <h5 class="mb-0">
                <i class="bi bi-trash3-fill me-2"></i>
                {{ __('messages.delete_account') }}
            </h5>

        </div>

        <div class="card-body p-4">

            <div class="alert alert-danger">

                <strong>{{ __('messages.warning_label') }}</strong>

                {{ __('messages.delete_account_warning') }}

            </div>

            <form method="POST" action="{{ route('profile.destroy') }}">

                @csrf
                @method('DELETE')

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        {{ __('messages.enter_password_confirm') }}
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control @error('password','userDeletion') is-invalid @enderror"
                        placeholder="••••••••">

                    @error('password','userDeletion')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <button class="btn btn-danger px-4">

                    <i class="bi bi-trash3 me-1"></i>

                    {{ __('messages.delete_account_permanently') }}

                </button>

            </form>

        </div>

    </div>

</div>

</x-app-layout>