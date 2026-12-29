@extends('layouts.app')

@section('title', 'My profile')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> ACCOUNT</span>
        <h1 class="page-title">My profile</h1>
        <p class="page-subtitle">Manage your account details and password.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <section class="management-section">
            <h2>Profile details</h2>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input id="name" name="name" maxlength="30" required
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $user->name) }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" class="form-control"
                        value="{{ $user->email }}" readonly>
                    <div class="form-text">Email changes are managed separately.</div>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <input id="role" class="form-control"
                        value="{{ $user->role?->name ?? 'No role assigned' }}" readonly>
                    <div class="form-text">Only an authorized administrator can change your role.</div>
                </div>

                <button type="submit" class="btn btn-primary">Save profile</button>
            </form>
        </section>

        <section class="management-section mt-4">
            <h2>Change password</h2>

            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label">Current password</label>
                    <input id="current_password" name="current_password" type="password"
                        class="form-control @error('current_password') is-invalid @enderror" required>
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">New password</label>
                    <input id="password" name="password" type="password"
                        class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm new password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                        class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Change password</button>
            </form>
        </section>

        <section class="management-section mt-4 border border-danger">
            <h2 class="text-danger">Delete account</h2>
            <p>This permanently deletes your account, projects, and their tasks.</p>

            <form method="POST" action="{{ route('profile.destroy') }}"
                onsubmit="return confirm('Delete your account and projects permanently?')">
                @csrf
                @method('DELETE')

                <label for="delete_current_password" class="form-label">Confirm with your password</label>
                <input id="delete_current_password" name="current_password" type="password"
                    class="form-control @error('current_password') is-invalid @enderror" required>
                @error('current_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <button type="submit" class="btn btn-danger mt-3">Delete my account</button>
            </form>
        </section>
    </div>
</div>
@endsection