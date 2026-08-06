@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="admin-page-title">
        <div>
            <h1>Create New User</h1>
            <p>Tambahkan akun admin dan tentukan role aksesnya.</p>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-light font-weight-bold">Back to Users</a>
    </div>

    <div class="card card-custom">
        <div class="card-body p-6 p-lg-8">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="name" class="font-weight-bold">Name</label>
                            <input id="name" placeholder="User name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                            @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="email" class="font-weight-bold">Email</label>
                            <input id="email" placeholder="email@example.com" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                            @error('email')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="password" class="font-weight-bold">Password</label>
                            <input id="password" type="password" placeholder="Minimum 6 character" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="password-confirm" class="font-weight-bold">Confirm Password</label>
                            <input id="password-confirm" placeholder="Repeat password" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="roles" class="font-weight-bold">Role</label>
                    <select class="form-control {{ $errors->has('roles') ? 'is-invalid' : '' }}" name="roles[]" id="roles" required>
                        <option value="">Select Role</option>
                        @foreach ($roles as $id => $roleTitle)
                            <option value="{{ $id }}" {{ in_array($id, old('roles', [])) ? 'selected' : '' }}>{{ $roleTitle }}</option>
                        @endforeach
                    </select>
                    @if ($errors->has('roles'))
                        <div class="invalid-feedback">{{ $errors->first('roles') }}</div>
                    @endif
                </div>

                <div class="action-group mt-6">
                    <button type="submit" class="btn btn-primary font-weight-bold">Save User</button>
                    <a href="{{ route('users.index') }}" class="btn btn-light font-weight-bold">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
