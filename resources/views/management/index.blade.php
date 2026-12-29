@extends('layouts.app')

@section('title', 'Access control')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> MANAGER TOOLS</span>
        <h1 class="page-title">Access control</h1>
        <p class="page-subtitle">Assign user roles and choose what each role can do.</p>
    </div>
</div>

@if (auth()->user()->hasPermission('users.manage_roles'))
<section class="management-section mb-4" aria-labelledby="user-roles-heading">
    <div class="management-section-heading">
        <div>
            <h2 id="user-roles-heading">User roles</h2>
            <p>Each user has one role. You cannot change your own role here.</p>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle management-table mb-0">
            <thead><tr><th>User</th><th>Email</th><th>Current role</th><th>Change role</th></tr></thead>
            <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role?->name ?? 'No role assigned' }}</td>
                    <td>
                        @if ($user->is(auth()->user()))
                            <span class="text-secondary small">Your own role</span>
                        @else
                            <form method="POST" action="{{ route('management.users.role', $user) }}" class="d-flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="role_id" class="form-select form-select-sm" aria-label="Role for {{ $user->name }}">
                                    @foreach ($roles as $role)
                                        @if ($role->slug !== 'superadmin' || auth()->user()->role?->slug === 'superadmin')
                                            <option value="{{ $role->id }}" @selected($user->role_id === $role->id)>
                                                {{ $role->name }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links('pagination::bootstrap-5') }}
</section>
@endif

@if (auth()->user()->hasPermission('roles.manage_permissions'))
<section class="management-section" aria-labelledby="role-permissions-heading">
    <div class="management-section-heading">
        <div>
            <h2 id="role-permissions-heading">Role permissions</h2>
            <p>Changes here take effect immediately for the next request.</p>
        </div>
    </div>

    <div class="row g-3">
        @foreach ($roles as $role)
            <div class="col-lg-6">
                <form method="POST" action="{{ route('management.roles.permissions', $role) }}" class="role-permission-card">
                    @csrf
                    @method('PUT')
                    <h3>{{ $role->name }}</h3>
                    <p class="text-secondary small">Role code: <code>{{ $role->slug }}</code></p>
                    @foreach ($permissions as $permission)
                        <label class="form-check management-permission-row">
                            <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                @checked($role->permissions->contains('id', $permission->id))>
                            <span class="form-check-label">
                                <strong>{{ $permission->name }}</strong>
                                <small>{{ $permission->slug }}</small>
                            </span>
                        </label>
                    @endforeach
                    <button type="submit" class="btn btn-primary mt-3">Save {{ $role->name }} permissions</button>
                </form>
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection
