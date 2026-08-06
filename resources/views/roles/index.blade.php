@extends('layouts.app')
@section('content')
<div class="admin-page">
    <div class="admin-page-title">
        <div>
            <h1>Role List</h1>
            <p>Kelola grup role dan permission yang melekat pada setiap role.</p>
        </div>
        @can('role_create')
            <a class="btn btn-primary font-weight-bold" href="{{ route('roles.create') }}">Add Role</a>
        @endcan
    </div>

    <div class="card card-custom">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-admin table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 70px;">ID</th>
                            <th>Title</th>
                            <th>Permissions</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $key => $role)
                            <tr data-entry-id="{{ $role->id }}">
                                <td>{{ $role->id ?? '' }}</td>
                                <td>
                                    <div class="font-weight-bolder text-dark">{{ $role->title ?? '' }}</div>
                                    <div class="text-muted font-size-sm">{{ $role->permissions->count() }} permissions</div>
                                </td>
                                <td>
                                    @forelse ($role->permissions as $item)
                                        <span class="badge badge-light-primary font-weight-bold mr-1 mb-1">{{ $item->title }}</span>
                                    @empty
                                        <span class="text-muted">No permission</span>
                                    @endforelse
                                </td>
                                <td class="text-right">
                                    <div class="action-group justify-content-end">
                                        @can('role_show')
                                            <a class="btn btn-sm btn-light-primary font-weight-bold" href="{{ route('roles.show', $role->id) }}">View</a>
                                        @endcan

                                        @can('role_edit')
                                            <a class="btn btn-sm btn-light-info font-weight-bold" href="{{ route('roles.edit', $role->id) }}">Edit</a>
                                        @endcan

                                        @can('role_delete')
                                            <form action="{{ route('roles.destroy', $role->id) }}" method="POST" onsubmit="return confirm('Are you sure want to delete this role?')">
                                                <input type="hidden" name="_method" value="DELETE">
                                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                <button type="submit" class="btn btn-sm btn-light-danger font-weight-bold">Delete</button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-8">Belum ada role.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
