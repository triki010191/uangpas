<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Topup Uangpas</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #111827; font-size: 12px; }
        h1 { margin: 0 0 4px; color: #1d4ed8; font-size: 22px; }
        .meta { color: #4b5563; margin-bottom: 18px; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 8px; }
        th { background: #eff6ff; color: #1e40af; text-align: left; }
        .text-right { text-align: right; }
        .summary { margin-top: 14px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Laporan Topup Uangpas</h1>
    <div class="meta">
        Uangpas by laksantech.com & CV. Laksana Solution<br>
        Rutan Pandeglang bekerja sama dengan bank bjb Pandeglang<br>
        Dicetak: {{ now()->format('d-m-Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Topup</th>
                <th>Customer</th>
                <th>No VA / Kartu</th>
                <th>Tanggal</th>
                <th class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($topups as $topup)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $topup->id }}</td>
                    <td>{{ optional($topup->client)->name ?? $topup->rfc }}</td>
                    <td>{{ optional($topup->client)->vaNo ?? '-' }}</td>
                    <td>{{ $topup->created_at->format('d-m-Y H:i') }}</td>
                    <td class="text-right">Rp {{ number_format($topup->topup_amount, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tidak ada data topup.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary text-right">
        Total Topup: Rp {{ number_format($total, 2, ',', '.') }}
    </div>
</body>
</html>
