@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="admin-page-title">
        <div>
            <h1>Edit Customer</h1>
            <p>Perbarui data customer dan nomor virtual account.</p>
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

            <form method="post" action="{{ route('clients.update', $client) }}">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="rfc" class="font-weight-bold">Customer ID / RFC</label>
                            <input id="rfc" type="text" class="form-control" value="{{ old('rfc', $client->rfc) }}" name="rfc" required readonly>
                            <span class="text-muted font-size-sm">ID customer tidak dapat diubah.</span>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="name" class="font-weight-bold">Customer Name</label>
                            <input id="name" type="text" value="{{ old('name', $client->name) }}" placeholder="Customer name" name="name" required class="form-control">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="email" class="font-weight-bold">Email</label>
                            <input id="email" value="{{ old('email', $client->email) }}" placeholder="email@example.com" type="email" name="email" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="phone" class="font-weight-bold">Phone</label>
                            <input id="phone" placeholder="Phone number" value="{{ old('phone', $client->phone) }}" type="tel" class="form-control" name="phone">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="address" class="font-weight-bold">Address</label>
                    <input id="address" placeholder="Address details" value="{{ old('address', $client->address) }}" type="text" class="form-control" name="address">
                </div>

                <div class="form-group">
                    <label for="vaNo" class="font-weight-bold">Virtual Account</label>
                    <input placeholder="Virtual Account" value="{{ old('vaNo', $client->vaNo) }}" type="text" class="form-control" id="vaNo" name="vaNo">
                </div>

                <div class="form-group d-none">
                    <input placeholder="Saldo" value="{{ old('saldo', $client->amount) }}" type="text" class="form-control" name="amount" id="saldo">
                </div>

                <div class="action-group mt-6">
                    <button onclick="return confirm('Are you sure want to update this customer?');" type="submit" class="btn btn-primary font-weight-bold">Update Customer</button>
                    <a href="{{ route('clients.index') }}" class="btn btn-light font-weight-bold">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
