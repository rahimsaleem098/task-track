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
                        <input id="name" name="name" type="text"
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
                        <input id="password" name="password" type="password" autocomplete="new-password"
                            class="form-control @error('password') is-invalid @enderror" required>
                            <div id="password-strength" class="small mt-1"></div>
                         <script>
                            const passwordInput = document.getElementById('password');
                            const strengthMessage = document.getElementById('password-strength');

                            passwordInput.addEventListener('input', function () {
                                const password = this.value;
                                let score = 0;

                                if (password.length >= 8) score++;
                                if (/[a-z]/.test(password)) score++;
                                if (/[A-Z]/.test(password)) score++;
                                if (/\d/.test(password)) score++;
                                if (/[^A-Za-z0-9]/.test(password)) score++;

                                if (password.length === 0) {
                                    strengthMessage.textContent = '';
                                    strengthMessage.className = 'small mt-1';
                                } else if (score <= 2) {
                                    strengthMessage.textContent = 'Weak password';
                                    strengthMessage.className = 'small mt-1 text-danger';
                                } else if (score <= 4) {
                                    strengthMessage.textContent = 'Medium password';
                                    strengthMessage.className = 'small mt-1 text-warning';
                                } else {
                                    strengthMessage.textContent = 'Strong password';
                                    strengthMessage.className = 'small mt-1 text-success';
                                }
                            });
                        </script>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirm password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                            class="form-control" required>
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
