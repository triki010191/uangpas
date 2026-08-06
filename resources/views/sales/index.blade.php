@extends('layouts.app')

@section('content')
<div class="admin-page">
    @if (session('deleted'))
        <div class="alert alert-success">Transaction deleted successfully</div>
    @endif

    <div class="admin-page-title">
        <div>
            <h1>Report Transactions</h1>
            <p>Lihat transaksi pembayaran, filter customer/tanggal, dan export laporan.</p>
        </div>
        <a class="btn btn-success font-weight-bolder" href="{{ route('sales.create') }}">New Payment</a>
    </div>

    <div class="card card-custom mb-6">
        <div class="card-body">
            <form action="{{ route('sales.index') }}" method="get">
                <div class="row align-items-end">
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <label class="font-weight-bold">Customer</label>
                        <select class="form-control" name="rfc">
                            <option value="">Semua Customer</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->rfc }}" {{ request('rfc') == $client->rfc ? 'selected' : '' }}>{{ $client->name }}</option>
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
                            <button type="submit" class="btn btn-primary font-weight-bold">Search</button>
                            <button type="submit" class="btn btn-light-primary font-weight-bold" formaction="{{ route('reports.sales') }}">Excel</button>
                            <button type="submit" class="btn btn-light-info font-weight-bold" formaction="{{ route('reports.sales.pdf') }}">PDF</button>
                            <a href="{{ route('sales.index') }}" class="btn btn-light font-weight-bold">Reset</a>
                        </div>
                    </div>
                </div>
            </form>

            <div class="separator separator-solid my-7"></div>

            <div class="d-flex align-items-center flex-wrap">
                <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                    <span class="mr-4"><i class="flaticon-piggy-bank icon-2x text-primary font-weight-bold"></i></span>
                    <div class="d-flex flex-column text-dark-75">
                        <span class="font-weight-bolder font-size-sm">Total Transaksi</span>
                        <span class="font-weight-bolder font-size-h5">Rp {{ number_format($total, 2, ',', '.') }}</span>
                    </div>
                </div>
                <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                    <span class="mr-4"><i class="flaticon-list-2 icon-2x text-success font-weight-bold"></i></span>
                    <div class="d-flex flex-column text-dark-75">
                        <span class="font-weight-bolder font-size-sm">Data Ditampilkan</span>
                        <span class="font-weight-bolder font-size-h5">{{ $sales->total() }} transaksi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-admin table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>No VA</th>
                            <th>Nominal</th>
                            <th>Kasir</th>
                            <th>Tanggal</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sales as $sale)
                            <tr>
                                <td>{{ $sales->firstItem() + $loop->index }}</td>
                                <td><span class="label label-light-primary label-inline font-weight-bold">#{{ $sale->sale_id }}</span></td>
                                <td>
                                    <div class="font-weight-bolder text-dark">{{ optional($sale->client)->name ?? '-' }}</div>
                                    <div class="text-muted font-size-sm">ID: {{ $sale->rfc }}</div>
                                </td>
                                <td>{{ optional($sale->client)->vaNo ?? '-' }}</td>
                                <td class="font-weight-bolder">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                                <td>{{ optional($sale->user)->name ?? '-' }}</td>
                                <td>{{ optional($sale->created_at)->format('d M Y H:i') }}</td>
                                <td class="text-right">
                                    <div class="action-group justify-content-end">
                                        <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-light-primary font-weight-bold">View</a>
                                        <a href="{{ route('sales.reportReceipt', $sale) }}" class="btn btn-sm btn-light-info font-weight-bold">Print</a>
                                        <form action="{{ route('sales.destroy', $sale) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Delete transaction?');" type="submit" class="btn btn-sm btn-light-danger font-weight-bold">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-8">No record found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($sales->hasPages())
            <div class="card-footer">
                {{ $sales->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@section('script')
    {{-- <script src="{{ asset('js/pages/crud/forms/widgets/bootstrap-daterangepicker.js') }}"></script> --}}
    <script type="text/javascript">
        $(document).ready(function() {
            // predefined ranges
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
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1,
                        'month').endOf('month')]
                }
            }, function(start, end, label) {
                $('#kt_daterangepicker_6 .form-control').val(start.format('YYYY/MM/DD') + ' - ' + end
                    .format('YYYY/MM/DD'));
            });

            if (currentRange) {
                $('#kt_daterangepicker_6 .form-control').val(currentRange);
            }
        })
    </script>
@endsection
