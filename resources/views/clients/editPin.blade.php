@extends('layouts.app')
@section('content')
<div class="admin-page">
    @if (session('created'))
        <div class="alert alert-success">Success edit PIN</div>
    @endif

    <div class="admin-page-title">
        <div>
            <h1>Edit Customer PIN</h1>
            <p>Ganti PIN untuk customer {{ $client->name ?? $client->rfc }}.</p>
        </div>
        <a href="{{ route('clients.index') }}" class="btn btn-light font-weight-bold">Back to Customers</a>
    </div>

    <div class="card card-custom">
        <div class="card-body p-6 p-lg-8">
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        - {{ $error }} <br>
                    @endforeach
                </div>
            @endif

            <form method="post" action="{{ route('clients.storePin') }}">
                @csrf
                <input type="hidden" value="{{ $client->rfc }}" name="rfc">

                <div class="alert alert-custom alert-light-primary">
                    <div class="alert-text">PIN digunakan saat customer melakukan pembayaran. Gunakan angka minimal 6 digit.</div>
                </div>

                <div class="form-group">
                    <label for="password" class="font-weight-bold">New PIN</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" value="{{ old('password') }}" name="password" placeholder="Masukkan PIN baru" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <span class="text-muted font-size-sm">PIN must be 6 digit number.</span>
                </div>

                <div class="action-group mt-6">
                    <button onclick="return confirm('Are you sure to save this PIN?');" type="submit" class="btn btn-primary font-weight-bold">Save PIN</button>
                    <a href="{{ route('clients.index') }}" class="btn btn-light font-weight-bold">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
