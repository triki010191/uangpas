<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kartu Customer - {{ $client->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <style>
        @page {
            size: landscape;
            margin: 12mm;
        }

        body {
            background: #dbeafe;
            color: #111827;
            font-family: Poppins, Arial, sans-serif;
        }

        .card-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .customer-card {
            position: relative;
            width: 860px;
            min-height: 520px;
            border: 0;
            border-radius: 28px;
            overflow: hidden;
            background:
                radial-gradient(circle at 88% 14%, rgba(37, 99, 235, 0.16) 0 95px, transparent 96px),
                radial-gradient(circle at 5% 95%, rgba(14, 165, 233, 0.18) 0 125px, transparent 126px),
                linear-gradient(135deg, #f8fafc 0%, #dbe2ea 48%, #f1f5f9 100%);
            box-shadow: 0 28px 70px rgba(15, 23, 42, 0.22);
        }

        .customer-card::before {
            content: "";
            position: absolute;
            right: -90px;
            bottom: -140px;
            width: 430px;
            height: 430px;
            border: 38px solid rgba(37, 99, 235, 0.12);
            border-radius: 999px;
        }

        .customer-card::after {
            content: "";
            position: absolute;
            left: -70px;
            top: -85px;
            width: 260px;
            height: 260px;
            background: rgba(37, 99, 235, 0.08);
            border-radius: 999px;
        }

        .customer-card-inner {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 2rem;
            min-height: 520px;
            padding: 2.1rem;
            color: #0f172a;
        }

        .card-left {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
        }

        .brand-logos {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: nowrap;
        }

        .brand-logo-card {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            background: transparent;
            border: 0;
            border-radius: 0;
            box-shadow: none;
        }

        .brand-logo-card img {
            display: block;
            object-fit: contain;
        }

        .logo-uangpas {
            width: 135px;
            max-height: 44px;
        }

        .logo-bjb {
            width: 82px;
            max-height: 42px;
        }

        .card-title {
            color: #1d4ed8;
            font-size: 0.82rem;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-align: right;
            text-transform: uppercase;
        }

        .customer-info {
            margin-top: 3rem;
        }

        .customer-label {
            color: #64748b;
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin: 0;
        }

        .customer-name {
            color: #0f172a;
            font-size: 2.35rem;
            font-weight: 800;
            line-height: 1.15;
            margin: 0.55rem 0 0.75rem;
            text-shadow: 0 8px 18px rgba(255, 255, 255, 0.65);
        }

        .customer-meta {
            color: #334155;
            font-size: 1rem;
            font-weight: 600;
        }

        .va-box {
            width: fit-content;
            min-width: 360px;
            background: rgba(37, 99, 235, 0.1);
            border: 1px solid rgba(37, 99, 235, 0.18);
            border-radius: 18px;
            padding: 1rem 1.25rem;
            backdrop-filter: blur(8px);
        }

        .va-box span {
            display: block;
            color: #64748b;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .va-box strong {
            display: block;
            color: #1d4ed8;
            font-size: 1.65rem;
            margin-top: 0.25rem;
            word-break: break-all;
        }

        .qr-panel {
            align-self: center;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 24px;
            padding: 1.25rem;
            text-align: center;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.18);
        }

        .qr-code {
            display: inline-flex;
            padding: 0.7rem;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
        }

        .qr-code svg {
            width: 235px;
            height: 235px;
        }

        .qr-caption {
            color: #1d4ed8;
            font-size: 0.9rem;
            font-weight: 800;
            margin-top: 0.85rem;
        }

        .print-actions {
            margin-top: 1.5rem;
            text-align: center;
        }

        @media print {
            body {
                background: #fff;
            }

            .card-wrapper {
                min-height: auto;
                padding: 0;
            }

            .customer-card {
                box-shadow: none;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .print-actions {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="card-wrapper">
        <div>
            <div class="customer-card">
                <div class="customer-card-inner">
                    <div class="card-left">
                        <div>
                            <div class="card-top">
                                <div class="brand-logos">
                                    <div class="brand-logo-card">
                                        <img src="{{ asset('media/logos/logo-uangpas.png') }}" alt="Uangpas Rutan Pandeglang" class="logo-uangpas">
                                    </div>
                                    <div class="brand-logo-card">
                                        <img src="{{ asset('media/logos/logo-bank-bjb.png') }}" alt="Bank BJB" class="logo-bjb">
                                    </div>
                                </div>
                                <div class="card-title">Kartu Customer<br>POS Uang Pas</div>
                            </div>

                            <div class="customer-info">
                                <p class="customer-label">Nama Customer</p>
                                <div class="customer-name">{{ $client->name }}</div>
                                <div class="customer-meta">ID Customer: {{ $client->rfc }}</div>
                            </div>
                        </div>

                        <div class="va-box">
                            <span>No VA</span>
                            <strong>{{ $client->vaNo }}</strong>
                        </div>
                    </div>

                    <div class="qr-panel">
                        <div class="qr-code">
                            {!! $qrCode !!}
                        </div>
                        <div class="qr-caption">Scan untuk pembayaran</div>
                    </div>
                </div>
            </div>

            <div class="print-actions">
                <button type="button" class="btn btn-primary font-weight-bold" onclick="window.print()">Cetak Kartu</button>
                <a href="{{ route('clients.index') }}" class="btn btn-light font-weight-bold">Kembali</a>
            </div>
        </div>
    </div>
</body>
</html>
