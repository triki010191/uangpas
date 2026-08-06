@extends('layouts.app')

@section('content')
<div class="admin-page">
    @if (session('message'))
        <div class="alert alert-warning">Cannot delete: this customer has transactions</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if (session('updated'))
        <div class="alert alert-success">Success Update Customer</div>
    @endif
    @if (session('generate'))
        <div class="alert alert-success">Success Generate Qr Code</div>
    @endif
    @if (session('deleted'))
        <div class="alert alert-success">Customer Deleted</div>
    @endif

    <div class="admin-page-title">
        <div>
            <h1>Customer</h1>
            <p>Kelola data customer, saldo, nomor VA, QR code, dan PIN.</p>
        </div>
        <a class="btn btn-success font-weight-bolder" href="{{ route('clients.create') }}">New Customer</a>
    </div>

    <div class="card card-custom mb-6">
        <div class="card-body">
            <form action="{{ route('clients.index') }}" method="get">
                <div class="row align-items-end">
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <label class="font-weight-bold">Cari Cepat</label>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama, email, phone, VA, atau ID customer">
                    </div>
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <label class="font-weight-bold">Pilih Customer</label>
                        <select class="form-control" name="rfc" id="searchClient">
                            <option value="">Semua Customer</option>
                        </select>
                    </div>
                    <div class="col-lg-4">
                        <div class="action-group">
                            <button type="submit" class="btn btn-primary font-weight-bold">Filter</button>
                            <a href="{{ route('clients.index') }}" class="btn btn-light font-weight-bold">Reset</a>
                        </div>
                    </div>
                </div>
            </form>

            <div class="separator separator-solid my-7"></div>

            <div class="d-flex align-items-center flex-wrap">
                <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                    <span class="mr-4">
                        <i class="flaticon-piggy-bank icon-2x text-primary font-weight-bold"></i>
                    </span>
                    <div class="d-flex flex-column text-dark-75">
                        <span class="font-weight-bolder font-size-sm">Total Saldo Customer</span>
                        <span class="font-weight-bolder font-size-h5">
                            <span class="text-dark-50 font-weight-bold">Rp </span>{{ number_format($sumTopUp, 2, ',', '.') }}
                        </span>
                    </div>
                </div>
                <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                    <span class="mr-4">
                        <i class="flaticon-users icon-2x text-success font-weight-bold"></i>
                    </span>
                    <div class="d-flex flex-column text-dark-75">
                        <span class="font-weight-bolder font-size-sm">Data Ditampilkan</span>
                        <span class="font-weight-bolder font-size-h5">{{ $clients->total() }} customer</span>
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
                            <th style="width: 70px;">No</th>
                            <th>Customer</th>
                            <th>No VA</th>
                            <th>Kontak</th>
                            <th>Saldo</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($clients as $client)
                            <tr>
                                <td>{{ $clients->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="font-weight-bolder text-dark">{{ $client->name }}</div>
                                    <div class="text-muted font-size-sm">ID: {{ $client->rfc }}</div>
                                </td>
                                <td>
                                    <span class="label label-light-primary label-inline font-weight-bold">{{ $client->vaNo ?: '-' }}</span>
                                </td>
                                <td>
                                    <div>{{ $client->phone ?: '-' }}</div>
                                    <div class="text-muted font-size-sm">{{ $client->email ?: '-' }}</div>
                                </td>
                                <td class="font-weight-bolder">Rp {{ number_format($client->amount, 0, ',', '.') }}</td>
                                <td class="text-right">
                                    <div class="action-group justify-content-end">
                                        <a href="#" title="Show Qr Code" class="btn btn-sm btn-light-info font-weight-bold showQrCodeModal"
                                            data-toggle="modal" data-target="#showQrCodeModal"
                                            id="showQrCodeModal_{{ $client->rfc }}"
                                            data-attr="{{ route('clients.showqrcode', [$client->rfc]) }}">
                                            QR
                                        </a>
                                        <a class="btn btn-sm btn-light-primary font-weight-bold" href="{{ route('clients.generate', $client->rfc) }}">Generate QR</a>
                                        <a class="btn btn-sm btn-light-success font-weight-bold" href="{{ route('clients.card', $client->rfc) }}" target="_blank">Buat Kartu</a>
                                        <a class="btn btn-sm btn-light-warning font-weight-bold" href="{{ route('clients.edit', $client) }}">Edit</a>
                                        <a class="btn btn-sm btn-light-dark font-weight-bold" href="{{ route('clients.editPin', ['rfc' => $client->rfc]) }}">PIN</a>
                                        <form action="{{ route('clients.destroy', $client) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Yakin menghapus customer ini?');" type="submit" class="btn btn-sm btn-light-danger font-weight-bold">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-8">Data customer tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($clients->hasPages())
            <div class="card-footer">
                {{ $clients->links() }}
            </div>
        @endif
    </div>

    <!--begin::Modal Body Overlay-->
    <div class="modal fade" id="showQrCodeModal" tabindex="-1" role="dialog" aria-labelledby="showQrCodeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    {{-- <h5 class="modal-title" id="showQrCodeModalLabel">Modal Title</h5> --}}
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>

                <!--begin::Overlay-->
                <div class="modal-body text-center" id="mediumBody">


                </div>
                <!--end::Overlay-->

                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                    {{-- <button type="button" class="btn btn-primary font-weight-bold">Save changes</button> --}}
                </div>
            </div>
        </div>
    </div>
    <!--end::Modal Body Overlay-->
</div>
@endsection

@section('script')
    <script type="text/javascript">
        $(document).ready(function() {
            var selectedClient = "{{ request('rfc') }}";
            // alert(base_url);
            // alert(1);
            // $('#showQrCodeModal').on('shown.bs.modal', function() {

            //     let href = $(this).attr('data-attr');
            //     alert(href);

            // });

            $.ajax({
                url: "{{ route('clients.ajaxSearchClient') }}",
                beforeSend: function() {
                    // $('#loader').show();
                },
                // return the result
                success: function(result) {
                    if (result.status == 'success') {
                        $.each(result.data, function(index, item){
                            var selected = selectedClient === item.rfc ? ' selected' : '';
                            $("#searchClient").append('<option value="' + item.rfc + '"' + selected + '>' + item.name + '</option>');
                        })
                    }
                    // let img_url = result.qrcode_path;
                    // var qrcode = "<img src='{{ URL::asset('public/uploads') }}" + "/" +
                        // img_url + "'/>";
                    // console.log(result);
                    // $('#mediumBody').modal("show");
                    // $('#mediumBody').html(qrcode).show();
                    $('.modal-backdrop').remove();
                },
                complete: function() {
                    // $('#loader').hide();
                },
                error: function(jqXHR, testStatus, error) {
                    console.log(error);
                    alert("Data customer tidak dapat dibuka. Error:" + error);
                    // $('#loader').hide();
                },
            });

            $(document).on('click', '.showQrCodeModal', function(event) {
                event.preventDefault();
                // alert(1);
                let href = $(this).attr('data-attr');
                // alert(href);
                $.ajax({
                    url: href,
                    beforeSend: function() {
                        // $('#loader').show();
                    },
                    // return the result
                    success: function(result) {
                        var  qrcode;
                        var img_url;
                        if (result.status=== 'sukses') {
                            img_url = result.qrcode_path;
                            qrcode = "<img class='img-fluid' src='{{ asset('uploads') }}" + "/" + img_url + "'/>";
                        } else {
                            qrcode = "<strong>Anda belum Generate code</strong>";
                        }
                        $('#mediumBody').html(qrcode).show();
                        $('#showQrCodeModal').modal("show");
                    },
                    complete: function() {
                        // $('#loader').hide();
                    },
                    error: function(jqXHR, testStatus, error) {
                        console.log(error);
                        alert("Page " + href + " cannot open. Error:" + error);
                        // $('#loader').hide();
                    },
                    timeout: 8000
                })
            });
        })
    </script>
@endsection
