@extends('layouts.app')

@section('content')
<h1 class="page-title">User Roles & Access Control</h1>

<div class="card">
    <div class="card-header-flex">
        <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem;">User Directory</h2>
        <span style="font-size: 0.85rem; color: var(--text-muted);">Only system administrators can modify user roles.</span>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>User Details</th>
                    <th>Email Address</th>
                    <th>Current Roles</th>
                    <th>Assign New Roles</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>
                            <strong style="font-size: 1rem; color: var(--text-main);">{{ $user->name }}</strong>
                            <br>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">Registered: {{ $user->created_at->format('Y-m-d') }}</span>
                        </td>
                        <td style="font-family: monospace; color: var(--text-muted);">{{ $user->email }}</td>
                        <td>
                            @foreach($user->roles as $role)
                                <span class="role-badge role-{{ $role->name }}">{{ $role->name }}</span>
                            @endforeach
                        </td>
                        <td>
                            <!-- Form to sync user roles -->
                            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                @csrf
                                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; background: rgba(15, 23, 42, 0.4); padding: 0.35rem 0.75rem; border-radius: 6px; border: 1px solid var(--card-border);">
                                    @foreach($roles as $role)
                                        <label style="display: inline-flex; align-items: center; gap: 0.25rem; font-size: 0.8rem; cursor: pointer; color: #cbd5e1;">
                                            <input type="checkbox" name="roles[]" value="{{ $role->id }}" 
                                                {{ $user->roles->contains('id', $role->id) ? 'checked' : '' }} 
                                                style="accent-color: var(--primary);">
                                            {{ ucfirst($role->name) }}
                                        </label>
                                    @endforeach
                                </div>
                                <button type="submit" class="btn" style="padding: 0.35rem 0.8rem; font-size: 0.8rem; box-shadow: none;">
                                    Save
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="background: rgba(239, 68, 68, 0.05); border-color: rgba(239, 68, 68, 0.25);">
    <h3 style="font-size: 1.1rem; color: #f87171; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.25rem;">
        <span>⚠️</span> Security Compliance Warning
    </h3>
    <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.5;">
        As per administrative security policies, the roles of <strong>Instructor</strong> and <strong>Course Admin</strong> grant extensive course creation, grading, and document upload privileges. Any assignments of these roles are logged, and strictly restricted to users with direct <strong>System Administrator</strong> clearance.
    </p>
</div>
@endsection
