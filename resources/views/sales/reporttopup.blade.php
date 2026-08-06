@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="admin-page-title">
        <div>
            <h1>Report Topup Daily</h1>
            <p>Lihat topup harian, filter customer/tanggal, dan export laporan.</p>
        </div>
    </div>

    <div class="card card-custom mb-6">
        <div class="card-body">
            <form action="{{ route('sales.reportTopupDaily') }}" method="get">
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
                            <button type="submit" class="btn btn-light-primary font-weight-bold" formaction="{{ route('reports.topup') }}">Excel</button>
                            <button type="submit" class="btn btn-light-info font-weight-bold" formaction="{{ route('reports.topup.pdf') }}">PDF</button>
                            <a href="{{ route('sales.reportTopupDaily') }}" class="btn btn-light font-weight-bold">Reset</a>
                        </div>
                    </div>
                </div>
            </form>

            <div class="separator separator-solid my-7"></div>

            <div class="d-flex align-items-center flex-wrap">
                <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                    <span class="mr-4"><i class="flaticon-piggy-bank icon-2x text-primary font-weight-bold"></i></span>
                    <div class="d-flex flex-column text-dark-75">
                        <span class="font-weight-bolder font-size-sm">Total Topup</span>
                        <span class="font-weight-bolder font-size-h5">Rp {{ number_format($total, 2, ',', '.') }}</span>
                    </div>
                </div>
                <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                    <span class="mr-4"><i class="flaticon-list-2 icon-2x text-success font-weight-bold"></i></span>
                    <div class="d-flex flex-column text-dark-75">
                        <span class="font-weight-bolder font-size-sm">Jumlah Transaksi</span>
                        <span class="font-weight-bolder font-size-h5">{{ $topups->total() }} topup</span>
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
                            <th>ID Topup</th>
                            <th>Customer</th>
                            <th>No VA</th>
                            <th>Nominal</th>
                            <th>Operator</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topups as $topup)
                            <tr>
                                <td>{{ $topups->firstItem() + $loop->index }}</td>
                                <td><span class="label label-light-primary label-inline font-weight-bold">#{{ $topup->id }}</span></td>
                                <td>
                                    <div class="font-weight-bolder text-dark">{{ optional($topup->client)->name ?? '-' }}</div>
                                    <div class="text-muted font-size-sm">ID: {{ $topup->rfc }}</div>
                                </td>
                                <td>{{ optional($topup->client)->vaNo ?? '-' }}</td>
                                <td class="font-weight-bolder">Rp {{ number_format($topup->topup_amount, 0, ',', '.') }}</td>
                                <td>{{ optional($topup->created_by)->name ?? '-' }}</td>
                                <td>{{ optional($topup->created_at)->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-8">Data topup tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($topups->hasPages())
            <div class="card-footer">
                {{ $topups->links() }}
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
