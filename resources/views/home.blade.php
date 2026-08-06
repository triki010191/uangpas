@extends('layouts.app')

@section('style')
<style>
    .dashboard-page {
        padding: 2rem 0 3rem;
    }

    .dashboard-hero {
        position: relative;
        overflow: hidden;
        border-radius: 1.5rem;
        padding: 2.25rem;
        margin-bottom: 1.75rem;
        background:
            radial-gradient(circle at top right, rgba(255, 255, 255, 0.25), transparent 20rem),
            linear-gradient(135deg, #2563eb 0%, #1d4ed8 55%, #1e40af 100%);
        color: #fff;
        box-shadow: 0 18px 40px rgba(37, 99, 235, 0.22);
    }

    .dashboard-hero h1 {
        margin: 0;
        font-size: clamp(1.8rem, 4vw, 3rem);
        font-weight: 800;
        letter-spacing: -0.04em;
    }

    .dashboard-hero p {
        max-width: 42rem;
        margin: 0.75rem 0 0;
        color: rgba(255, 255, 255, 0.84);
        font-size: 1rem;
        line-height: 1.7;
    }

    .dashboard-badge {
        display: inline-flex;
        align-items: center;
        margin-bottom: 1rem;
        padding: 0.45rem 0.8rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.18);
        color: #fff;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .dashboard-card {
        position: relative;
        overflow: hidden;
        display: flex;
        height: 100%;
        min-height: 190px;
        flex-direction: column;
        justify-content: space-between;
        border: 1px solid #dbeafe;
        border-radius: 1.25rem;
        padding: 1.5rem;
        background: #fff;
        color: #111827;
        text-decoration: none;
        box-shadow: 0 12px 30px rgba(37, 99, 235, 0.07);
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }

    .dashboard-card::after {
        content: "";
        position: absolute;
        right: -2.5rem;
        bottom: -2.5rem;
        width: 8rem;
        height: 8rem;
        border-radius: 999px;
        background: rgba(37, 99, 235, 0.08);
    }

    .dashboard-card:hover,
    .dashboard-card:focus {
        color: #111827;
        text-decoration: none;
        transform: translateY(-4px);
        border-color: rgba(37, 99, 235, 0.3);
        box-shadow: 0 20px 38px rgba(37, 99, 235, 0.15);
    }

    .dashboard-card-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
    }

    .dashboard-icon {
        display: inline-flex;
        width: 3.2rem;
        height: 3.2rem;
        align-items: center;
        justify-content: center;
        border-radius: 1rem;
        background: #eff6ff;
        color: #2563eb;
        font-size: 1.35rem;
        font-weight: 800;
    }

    .dashboard-illustration {
        width: 4.6rem;
        height: 4.6rem;
        padding: 1rem;
        border-radius: 1.25rem;
        background: #f8fbff;
        object-fit: contain;
    }

    .dashboard-card h3 {
        margin: 1.2rem 0 0.35rem;
        font-size: 1.2rem;
        font-weight: 800;
    }

    .dashboard-card p {
        margin: 0;
        color: #6b7280;
        font-size: 0.92rem;
        line-height: 1.55;
    }

    .dashboard-stat {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        margin-top: 1rem;
        padding: 0.45rem 0.75rem;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .dashboard-arrow {
        position: relative;
        z-index: 1;
        align-self: flex-end;
        color: #2563eb;
        font-weight: 800;
        font-size: 1.15rem;
    }

    @media (max-width: 767.98px) {
        .dashboard-page {
            padding-top: 1rem;
        }

        .dashboard-hero {
            border-radius: 1rem;
            padding: 1.5rem;
        }

        .dashboard-card {
            min-height: auto;
            padding: 1.25rem;
        }
    }
</style>
@endsection

@section('content')
<div class="dashboard-page">
    <div class="dashboard-hero">
        <span class="dashboard-badge">Dashboard POS</span>
        <h1>POS UANGPAS</h1>
        <p>Kelola user, customer, topup, transaksi, dan laporan dalam satu halaman yang cepat diakses.</p>
    </div>

    <div class="row">
        @can('user_management_access')
            <div class="col-xl-4 col-md-6 mb-6">
                <a href="{{ route('users.index') }}" class="dashboard-card">
                    <div>
                        <div class="dashboard-card-top">
                            <span class="dashboard-icon">U</span>
                            <img src="{{ asset('media/svg/icons/Communication/Group.svg') }}" alt="Users" class="dashboard-illustration">
                        </div>
                        <h3>Users</h3>
                        <p>Kelola akun pengguna, role, dan akses aplikasi.</p>
                        <span class="dashboard-stat">Role & akses</span>
                    </div>
                    <span class="dashboard-arrow">&rarr;</span>
                </a>
            </div>
        @endcan

        @can('client_access')
            <div class="col-xl-4 col-md-6 mb-6">
                <a href="{{ route('clients.index') }}" class="dashboard-card">
                    <div>
                        <div class="dashboard-card-top">
                            <span class="dashboard-icon">C</span>
                            <img src="{{ asset('media/svg/icons/Communication/Adress-book2.svg') }}" alt="Customers" class="dashboard-illustration">
                        </div>
                        <h3>Customers</h3>
                        <p>Lihat dan kelola data customer beserta saldo.</p>
                        <span class="dashboard-stat">Data & saldo</span>
                    </div>
                    <span class="dashboard-arrow">&rarr;</span>
                </a>
            </div>
        @endcan

        @can('topup_access')
            <div class="col-xl-4 col-md-6 mb-6">
                <a href="{{ route('topups.index') }}" class="dashboard-card">
                    <div>
                        <div class="dashboard-card-top">
                            <span class="dashboard-icon">T</span>
                            <img src="{{ asset('media/svg/icons/Shopping/Wallet3.svg') }}" alt="Topup" class="dashboard-illustration">
                        </div>
                        <h3>Topup</h3>
                        <p>Catat dan pantau pengisian saldo customer.</p>
                        <span class="dashboard-stat">Isi saldo</span>
                    </div>
                    <span class="dashboard-arrow">&rarr;</span>
                </a>
            </div>
        @endcan

        @can('sale_access')
            <div class="col-xl-4 col-md-6 mb-6">
                <a href="{{ route('sales.create') }}" class="dashboard-card">
                    <div>
                        <div class="dashboard-card-top">
                            <span class="dashboard-icon">P</span>
                            <img src="{{ asset('media/svg/icons/Shopping/Credit-card.svg') }}" alt="Payment" class="dashboard-illustration">
                        </div>
                        <h3>Transaction</h3>
                        <p>Mulai transaksi penjualan dengan alur kasir.</p>
                        <span class="dashboard-stat">Pembayaran</span>
                    </div>
                    <span class="dashboard-arrow">&rarr;</span>
                </a>
            </div>
        @endcan

        @can('report_access')
            <div class="col-xl-4 col-md-6 mb-6">
                <a href="{{ route('sales.index') }}" class="dashboard-card">
                    <div>
                        <div class="dashboard-card-top">
                            <span class="dashboard-icon">R</span>
                            <img src="{{ asset('media/svg/icons/Shopping/Chart-line1.svg') }}" alt="Reports" class="dashboard-illustration">
                        </div>
                        <h3>Report</h3>
                        <p>Buka laporan transaksi dan topup harian.</p>
                        <span class="dashboard-stat">Grafik sederhana</span>
                    </div>
                    <span class="dashboard-arrow">&rarr;</span>
                </a>
            </div>
        @endcan
    </div>
</div>
@endsection
