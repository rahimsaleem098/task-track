@extends('layouts.app')

@section('title', 'Create account')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="card auth-card">
            <div class="card-body p-4">
                <h1 class="h3 mb-4">Create your TaskTrack account</h1>
                <p class="auth-intro">A little structure goes a long way. Set up your workspace.</p>

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input id="name" maxlength="30" name="name" type="text"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" required autofocus>
                        <div id="name-warning" class="text-danger small d-none">
                                Numbers and special symbols are not allowed in names.
                        </div>
                        @push('scripts')
                            <script>
                                 const nameInput = document.getElementById('name');
                                 const nameWarning = document.getElementById('name-warning');

                                 nameInput.addEventListener('input', function () {
                                  const containsNumber = /\d/.test(this.value);

                                     nameWarning.classList.toggle('d-none', !containsNumber);
                                      this.classList.toggle('is-invalid', containsNumber);
                                            });
                            </script>
                        @endpush
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input id="email" name="email" type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="password-field">
                            <input id="password" name="password" type="password" autocomplete="new-password"
                                class="form-control @error('password') is-invalid @enderror" required>
                            <button type="button" class="password-toggle" data-password-toggle="password" aria-label="Show password" aria-pressed="false">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                            <div id="password-strength" class="small mt-1"></div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirm password</label>
                        <div class="password-field">
                            <input id="password_confirmation" name="password_confirmation" type="password"
                                class="form-control" required>
                            <button type="button" class="password-toggle" data-password-toggle="password_confirmation" aria-label="Show confirm password" aria-pressed="false">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                            <div id="password-match-warning" class="small mt-1"></div>
                            <script>
                                const confirmationInput = document.getElementById('password_confirmation');
                                const matchWarning = document.getElementById('password-match-warning');

                                confirmationInput.addEventListener('input', function () {
                                    if (this.value === '') {
                                        matchWarning.textContent = '';
                                    } else if (this.value !== passwordInput.value) {
                                        matchWarning.textContent = 'Passwords do not match.';
                                        matchWarning.className = 'small mt-1 text-danger';
                                    } else {
                                        matchWarning.textContent = 'Passwords match.';
                                        matchWarning.className = 'small mt-1 text-success';
                                    }
                                });
                            </script>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Create account</button>
                </form>
                <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
