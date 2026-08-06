@extends('layouts.app')
@section('content')
<div class="admin-page">
    @if (session('created'))
        <div class="alert alert-success">Customer successfully created</div>
    @endif
    @if (session('err'))
        <div class="alert alert-danger">{{ session('err') }}</div>
    @endif

    <div class="admin-page-title">
        <div>
            <h1>Register New Customer</h1>
            <p>Tambahkan data customer dan nomor virtual account untuk transaksi.</p>
        </div>
        <a href="{{ route('clients.index') }}" class="btn btn-light font-weight-bold">Back to Customers</a>
    </div>

    <div class="card card-custom">
        <div class="card-body p-6 p-lg-8">
            <form method="post" action="{{ route('clients.store') }}">
                @csrf
                <input type="hidden" name="id" value="{{ $maxId + 1 }}">

                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="rfc" class="font-weight-bold">Customer ID / RFC</label>
                            <input id="rfc" type="text" class="form-control @error('rfc') is-invalid @enderror" value="{{ old('rfc') }}" name="rfc" placeholder="Unique customer ID" required>
                            <span class="text-muted font-size-sm">Harus unik dan tanpa spasi.</span>
                            @error('rfc')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="name" class="font-weight-bold">Customer Name</label>
                            <input id="name" type="text" value="{{ old('name') }}" placeholder="Customer name" name="name" required class="form-control @error('name') is-invalid @enderror">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="email" class="font-weight-bold">Email</label>
                            <input id="email" placeholder="email@example.com" value="{{ old('email') }}" type="email" name="email" class="form-control @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="phone" class="font-weight-bold">Phone</label>
                            <input id="phone" placeholder="Phone number" value="{{ old('phone') }}" type="tel" class="form-control @error('phone') is-invalid @enderror" name="phone">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="address" class="font-weight-bold">Address</label>
                    <input id="address" placeholder="Address details" value="{{ old('address') }}" type="text" class="form-control @error('address') is-invalid @enderror" name="address">
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="vaNo" class="font-weight-bold">Virtual Account</label>
                    <input placeholder="Virtual Account" value="{{ old('vaNo') }}" type="number" class="form-control @error('vaNo') is-invalid @enderror" id="vaNo" name="vaNo">
                    @error('vaNo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group d-none">
                    <input placeholder="Saldo" value="{{ old('saldo') }}" type="number" class="form-control" name="amount" id="saldo">
                </div>

                <div class="action-group mt-6">
                    <button onclick="return confirm('Are you sure to save this customer?');" type="submit" class="btn btn-success font-weight-bold">Save Customer</button>
                    <a href="{{ route('clients.index') }}" class="btn btn-light font-weight-bold">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
