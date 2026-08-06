@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="card card-custom overflow-hidden">
        <div class="card-body p-8 p-lg-12">
            <span class="text-success font-weight-bold text-uppercase">Bantuan & Saran</span>
            <h1 class="font-weight-bolder text-dark mt-3 mb-4">Butuh bantuan penggunaan Uangpas?</h1>
            <p class="text-muted font-size-lg mb-8">
                Gunakan halaman ini untuk menghubungi pengelola aplikasi ketika ada kendala transaksi,
                data customer, topup, atau permintaan perbaikan fitur.
            </p>

            <div class="row">
                <div class="col-lg-6 mb-6">
                    <div class="border rounded p-6 h-100">
                        <div class="font-weight-bolder text-dark mb-3">Kontak Bantuan</div>
                        <p class="text-muted mb-4">Hubungi tim support untuk bantuan teknis dan operasional aplikasi.</p>
                        <a href="mailto:support@laksanatech.com?subject=Bantuan%20POS%20Uangpas" class="btn btn-success font-weight-bold">
                            Kirim Email Bantuan
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 mb-6">
                    <div class="border rounded p-6 h-100">
                        <div class="font-weight-bolder text-dark mb-3">Saran Pengembangan</div>
                        <p class="text-muted mb-4">Kirim masukan agar aplikasi lebih mudah digunakan oleh admin.</p>
                        <a href="mailto:support@laksanatech.com?subject=Saran%20POS%20Uangpas" class="btn btn-light-primary font-weight-bold">
                            Kirim Saran
                        </a>
                    </div>
                </div>
            </div>

            <div class="alert alert-custom alert-light-primary mt-4 mb-0">
                <div class="alert-text">
                    Sertakan nama user, halaman yang bermasalah, dan langkah yang dilakukan agar bantuan lebih cepat diproses.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
