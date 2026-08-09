<x-app-layout>

@section('title', __('messages.profile_page_title'))

<div class="container-fluid" style="max-width:900px">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-person-circle text-primary"></i>
                {{ __('messages.profile_page_title') }}
            </h2>

            <p class="text-muted mb-0">
                {{ __('messages.profile_page_subtitle') }}
            </p>
        </div>

        <a href="{{ route('settings.index') }}"
           class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-right me-1"></i>
            {{ __('messages.back_to_settings') }}
        </a>

    </div>

    @if(session('status') === 'profile-updated')
        <div class="alert alert-success rounded-4 shadow-sm">
            <i class="bi bi-check-circle-fill"></i>
            {{ __('messages.profile_updated') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-4 shadow-sm">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <div class="d-flex align-items-center mb-4">

                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                     style="width:70px;height:70px;font-size:26px;">
                    {{ strtoupper(substr($user->name,0,1)) }}
                </div>

                <div class="ms-3">
                    <h4 class="fw-bold mb-1">
                        {{ __('messages.profile_information') }}
                    </h4>
                    <div class="text-muted">
                        {{ __('messages.profile_information_hint') }}
                    </div>
                </div>

            </div>

            <hr class="my-4">

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-person me-1"></i>
                            {{ __('messages.name') }}
                        </label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $user->name) }}" required autofocus>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-envelope me-1"></i>
                            {{ __('messages.email') }}
                        </label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        @if($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="mt-2 small">
                                <span class="text-warning">
                                    <i class="bi bi-exclamation-triangle"></i>
                                    {{ __('messages.email_unverified') }}
                                </span>
                            </div>
                        @endif
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-primary px-4">
                        <i class="bi bi-check-circle"></i>
                        {{ __('messages.save_changes') }}
                    </button>
                </div>

            </form>

            @if($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <form method="POST" action="{{ route('verification.send') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-link btn-sm p-0 align-baseline">
                        {{ __('messages.resend_verification') }}
                    </button>

                    @if(session('status') === 'verification-link-sent')
                        <div class="text-success small mt-1">
                            {{ __('messages.verification_link_sent') }}
                        </div>
                    @endif
                </form>
            @endif

        </div>

    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 d-flex flex-wrap gap-2 align-items-center">
            <i class="bi bi-shield-lock text-muted"></i>
            <span class="text-muted">
                {{ __('messages.change_password_hint') }}
                <a href="{{ route('settings.security') }}">{{ __('messages.security') }}</a>.
            </span>

            <span class="text-muted ms-auto">
                {{ __('messages.delete_account_hint') }}
                <a href="{{ route('settings.danger') }}" class="text-danger">{{ __('messages.danger_zone') }}</a>.
            </span>
        </div>
    </div>

</div>

</x-app-layout>
