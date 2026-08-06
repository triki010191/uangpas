@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="admin-page-title">
        <div>
            <h1>Finance Reports</h1>
            <p>Ringkasan transaksi, topup, saldo customer, dan ledger per customer.</p>
        </div>
    </div>

    <div class="card card-custom mb-6">
        <div class="card-body">
            <form action="{{ route('sales.financeReports') }}" method="get">
                <div class="row align-items-end">
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <label class="font-weight-bold">Customer untuk Ledger</label>
                        <select class="form-control" name="rfc">
                            <option value="">Pilih customer untuk melihat ledger</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->rfc }}" {{ request('rfc') == $client->rfc ? 'selected' : '' }}>{{ $client->name }} - {{ $client->vaNo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <label class="font-weight-bold">Tanggal</label>
                        <div class="input-group" id="kt_daterangepicker_6">
                            <input type="text" class="form-control" readonly placeholder="Select date range" name="date" value="{{ request('date') }}" />
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="action-group">
                            <button type="submit" class="btn btn-primary font-weight-bold">Filter</button>
                            <a href="{{ route('sales.financeReports') }}" class="btn btn-light font-weight-bold">Reset</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6 mb-6">
            <div class="card card-custom h-100">
                <div class="card-header border-0 pt-6">
                    <h3 class="card-title font-weight-bolder">Ringkasan Transaksi Harian</h3>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive">
                        <table class="table table-admin table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($salesDaily as $row)
                                    <tr>
                                        <td>{{ \Illuminate\Support\Carbon::parse($row->report_date)->format('d M Y') }}</td>
                                        <td>{{ $row->total_count }}</td>
                                        <td class="font-weight-bolder">Rp {{ number_format($row->total_amount, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-6">Belum ada transaksi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 mb-6">
            <div class="card card-custom h-100">
                <div class="card-header border-0 pt-6">
                    <h3 class="card-title font-weight-bolder">Ringkasan Topup Harian</h3>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive">
                        <table class="table table-admin table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topupDaily as $row)
                                    <tr>
                                        <td>{{ \Illuminate\Support\Carbon::parse($row->report_date)->format('d M Y') }}</td>
                                        <td>{{ $row->total_count }}</td>
                                        <td class="font-weight-bolder">Rp {{ number_format($row->total_amount, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-6">Belum ada topup.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-6">
        <div class="card-header border-0 pt-6">
            <h3 class="card-title font-weight-bolder">Report Saldo Customer</h3>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table table-admin table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>No VA</th>
                            <th>Kontak</th>
                            <th>Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($balances as $client)
                            <tr>
                                <td>
                                    <div class="font-weight-bolder text-dark">{{ $client->name }}</div>
                                    <div class="text-muted font-size-sm">ID: {{ $client->rfc }}</div>
                                </td>
                                <td>{{ $client->vaNo ?: '-' }}</td>
                                <td>
                                    <div>{{ $client->phone ?: '-' }}</div>
                                    <div class="text-muted font-size-sm">{{ $client->email ?: '-' }}</div>
                                </td>
                                <td class="font-weight-bolder">Rp {{ number_format($client->amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-6">Belum ada customer.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($balances->hasPages())
            <div class="card-footer">
                {{ $balances->links() }}
            </div>
        @endif
    </div>

    <div class="card card-custom">
        <div class="card-header border-0 pt-6">
            <h3 class="card-title font-weight-bolder">Ledger Customer</h3>
        </div>
        <div class="card-body pt-0">
            @if (!request('rfc'))
                <div class="alert alert-custom alert-light-primary mb-0">
                    <div class="alert-text">Pilih customer pada filter untuk melihat ledger topup dan transaksi.</div>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-admin table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Tipe</th>
                                <th>Deskripsi</th>
                                <th>Kredit</th>
                                <th>Debit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ledger as $item)
                                <tr>
                                    <td>{{ optional($item->date)->format('d M Y H:i') }}</td>
                                    <td>{{ $item->type }}</td>
                                    <td>{{ $item->description }}</td>
                                    <td class="font-weight-bolder text-success">Rp {{ number_format($item->credit, 0, ',', '.') }}</td>
                                    <td class="font-weight-bolder text-danger">Rp {{ number_format($item->debit, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-6">Ledger customer kosong pada filter ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('script')
<script type="text/javascript">
    $(document).ready(function() {
        var currentRange = "{{ request('date') }}";
        var start = moment().subtract(29, 'days');
        var end = moment();

        if (currentRange.indexOf(' - ') !== -1) {
            var dates = currentRange.split(' - ');
            start = moment(dates[0], 'YYYY/MM/DD');
            end = moment(dates[1], 'YYYY/MM/DD');
        }

        $('#kt_daterangepicker_6').daterangepicker({
            buttonClasses: ' btn',
            applyClass: 'btn-primary',
            cancelClass: 'btn-secondary',
            startDate: start,
            endDate: end,
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        }, function(start, end) {
            $('#kt_daterangepicker_6 .form-control').val(start.format('YYYY/MM/DD') + ' - ' + end.format('YYYY/MM/DD'));
        });

        if (currentRange) {
            $('#kt_daterangepicker_6 .form-control').val(currentRange);
        }
    });
</script>
@endsection
