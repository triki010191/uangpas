@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="card card-custom overflow-hidden">
        <div class="card-body p-8 p-lg-12">
            <span class="text-primary font-weight-bold text-uppercase">Tentang Aplikasi</span>
            <h1 class="font-weight-bolder text-dark mt-3 mb-4">POS Uangpas</h1>
            <p class="text-muted font-size-lg mb-6">
                POS Uangpas adalah aplikasi pembayaran non-tunai sederhana untuk membantu admin mengelola customer,
                saldo, topup, transaksi, dan laporan operasional dengan cepat.
            </p>

            <div class="row">
                <div class="col-md-4 mb-5">
                    <div class="bg-light-primary rounded p-5 h-100">
                        <div class="font-weight-bolder text-dark mb-2">Mudah Dipakai</div>
                        <div class="text-muted">Tampilan dibuat ringkas agar admin cepat menemukan menu yang dibutuhkan.</div>
                    </div>
                </div>
                <div class="col-md-4 mb-5">
                    <div class="bg-light-success rounded p-5 h-100">
                        <div class="font-weight-bolder text-dark mb-2">Terpusat</div>
                        <div class="text-muted">Data customer, saldo, transaksi, dan topup berada dalam satu aplikasi.</div>
                    </div>
                </div>
                <div class="col-md-4 mb-5">
                    <div class="bg-light-warning rounded p-5 h-100">
                        <div class="font-weight-bolder text-dark mb-2">Siap Laporan</div>
                        <div class="text-muted">Admin dapat memantau aktivitas dan menyiapkan laporan operasional.</div>
                    </div>
                </div>
            </div>

            <a href="{{ route('home') }}" class="btn btn-primary font-weight-bold">Kembali ke Dashboard</a>
        </div>
    </div>
</div>
@endsection
