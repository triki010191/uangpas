@extends('layouts.app')

@section('content')
<div class="admin-page">
    @if (session('deleted'))
        <div class="alert alert-success">User deleted successfully</div>
    @endif

    <div class="admin-page-title">
        <div>
            <h1>User Management</h1>
            <p>Kelola akun admin, role, email, dan akses aplikasi.</p>
        </div>
        <a class="btn btn-primary font-weight-bold" href="{{ route('register') }}">Create New User</a>
    </div>

    <div class="card card-custom">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-admin table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 70px;">No</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $users->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-40 symbol-light-primary mr-3">
                                            <span class="symbol-label font-weight-bolder">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                        </div>
                                        <div>
                                            <div class="font-weight-bolder text-dark">{{ $user->name }}</div>
                                            <div class="text-muted font-size-sm">Profile user</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @forelse ($user->roles as $role)
                                        <span class="badge badge-light-primary font-weight-bold mr-1 mb-1">{{ $role->title }}</span>
                                    @empty
                                        <span class="text-muted">No role</span>
                                    @endforelse
                                </td>
                                <td>{{ optional($user->created_at)->format('d M Y') ?? '-' }}</td>
                                <td class="text-right">
                                    <div class="action-group justify-content-end">
                                        <a class="btn btn-sm btn-light-primary font-weight-bold" href="{{ route('users.edit', $user) }}">Edit Profile</a>
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Hapus user ini?');" type="submit" class="btn btn-sm btn-light-danger font-weight-bold">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-8">Belum ada user.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($users->hasPages())
            <div class="card-footer">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
