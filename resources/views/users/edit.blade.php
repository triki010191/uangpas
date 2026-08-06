@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="admin-page-title">
        <div>
            <h1>Edit User</h1>
            <p>Perbarui profil, password opsional, dan role akses user.</p>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-light font-weight-bold">Back to Users</a>
    </div>

    <div class="card card-custom">
        <div class="card-body p-6 p-lg-8">
            <form method="POST" action="{{ route('users.update', [$user->id]) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="name" class="font-weight-bold">Name</label>
                            <input id="name" placeholder="User name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name" autofocus>
                            @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="email" class="font-weight-bold">Email</label>
                            <input id="email" placeholder="email@example.com" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email">
                            @error('email')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="font-weight-bold">New Password</label>
                    <input id="password" type="password" placeholder="Kosongkan jika tidak ingin mengubah password" class="form-control @error('password') is-invalid @enderror" name="password">
                    @error('password')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="roles" class="font-weight-bold">Roles</label>
                    <select class="form-control {{ $errors->has('roles') ? 'is-invalid' : '' }}" name="roles[]" id="roles" multiple required>
                        @foreach($roles as $id => $roleTitle)
                            <option value="{{ $id }}" {{ (in_array($id, old('roles', [])) || $user->roles->contains($id)) ? 'selected' : '' }}>{{ $roleTitle }}</option>
                        @endforeach
                    </select>
                    @if ($errors->has('roles'))
                        <div class="invalid-feedback">{{ $errors->first('roles') }}</div>
                    @endif
                    <span class="text-muted font-size-sm">Gunakan Cmd/Ctrl untuk memilih lebih dari satu role.</span>
                </div>

                <div class="action-group mt-6">
                    <button type="submit" class="btn btn-primary font-weight-bold">Save Changes</button>
                    <a href="{{ route('users.index') }}" class="btn btn-light font-weight-bold">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
