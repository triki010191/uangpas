@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="admin-page-title">
        <div>
            <h1>Create Permission</h1>
            <p>Tambahkan permission baru untuk pengaturan akses aplikasi.</p>
        </div>
        <a href="{{ route('permissions.index') }}" class="btn btn-light font-weight-bold">Back to Permissions</a>
    </div>

    <div class="card card-custom">
        <div class="card-body p-6 p-lg-8">
            <form method="POST" action="{{ route('permissions.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="font-weight-bold" for="title">Title</label>
                    <input class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" type="text" name="title" id="title" value="{{ old('title', '') }}" placeholder="contoh: user_management_access" required>
                    @if($errors->has('title'))
                        <div class="invalid-feedback">{{ $errors->first('title') }}</div>
                    @endif
                    <span class="text-muted font-size-sm">Gunakan nama permission yang jelas dan konsisten.</span>
                </div>

                <div class="action-group mt-6">
                    <button class="btn btn-primary font-weight-bold" type="submit">Save Permission</button>
                    <a href="{{ route('permissions.index') }}" class="btn btn-light font-weight-bold">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
