@extends('layouts.app')
@section('content')
    <div class="admin-page">
        @if (isset($_SESSION['deleted']))
            <div class="alert alert-success">Success</div>
        @endif

        <div class="admin-page-title">
            <div>
                <h1>Topup Saldo</h1>
                <p>Kelola pengisian saldo customer, cetak bukti, dan pantau riwayat topup.</p>
            </div>
            <a class="btn btn-success font-weight-bolder" id="createTopup" href="#">New Topup</a>
        </div>

        <div class="card card-custom mb-6">
            <div class="card-body">
                <form action="{{ route('topups.index') }}" method="get">
                    <div class="row align-items-end">
                        <div class="col-lg-5 mb-4 mb-lg-0">
                            <label class="font-weight-bold">Filter Customer</label>
                            <select class="form-control" name="rfc" id="searchClient">
                                <option value="">Semua Customer</option>
                            </select>
                        </div>
                        <div class="col-lg-4">
                            <div class="action-group">
                                <button type="submit" class="btn btn-primary font-weight-bold">Filter</button>
                                <a href="{{ route('topups.index') }}" class="btn btn-light font-weight-bold">Reset</a>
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
                            <span class="font-weight-bolder font-size-sm">Total Topup</span>
                            <span class="font-weight-bolder font-size-h5">
                                <span class="text-dark-50 font-weight-bold">Rp </span>{{ number_format($sumAmount, 2, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                        <span class="mr-4">
                            <i class="flaticon-list-2 icon-2x text-success font-weight-bold"></i>
                        </span>
                        <div class="d-flex flex-column text-dark-75">
                            <span class="font-weight-bolder font-size-sm">Data Ditampilkan</span>
                            <span class="font-weight-bolder font-size-h5">{{ $topupapplications->total() }} topup</span>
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
                                <th>Nominal</th>
                                <th>Operator</th>
                                <th>Tanggal</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($topupapplications as $key => $value)
                                <tr>
                                    <td>{{ $topupapplications->firstItem() + $key }}</td>
                                    <td>
                                        <div class="font-weight-bolder text-dark">{{ optional($value->client)->name ?? '-' }}</div>
                                        <div class="text-muted font-size-sm">ID: {{ $value->rfc }}</div>
                                    </td>
                                    <td>
                                        <span class="label label-light-primary label-inline font-weight-bold">{{ optional($value->client)->vaNo ?? '-' }}</span>
                                    </td>
                                    <td class="font-weight-bolder">Rp {{ number_format($value->topup_amount, 0, ',', '.') }}</td>
                                    <td>{{ optional($value->created_by)->name ?? '-' }}</td>
                                    <td>{{ optional($value->created_at)->format('d M Y H:i') }}</td>
                                    <td class="text-right">
                                        <a href="{{ route('topups.reportReceipt', $value->id) }}" class="btn btn-sm btn-light-primary font-weight-bold">Print</a>
                                    </td>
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
            @if ($topupapplications->hasPages())
                <div class="card-footer">
                    {{ $topupapplications->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Modal:start -->
    <div class="modal fade" id="modalTopup" data-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form method="post" action="" class="form-horizontal" id="formTopup">
                    @method('POST')
                    <input type="hidden" id="customerId" value="" name="customerId">
                    <div class="modal-header">
                        <div>
                            <h4 class="modal-title font-weight-bolder" id="modalHeader">Add Topup</h4>
                            <div class="text-muted font-size-sm">Pilih customer lewat scan QR/VA atau nomor VA manual.</div>
                        </div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <i aria-hidden="true" class="ki ki-close"></i>
                        </button>
                    </div>

                    <div class="modal-body">
                        @csrf
                        <input type="hidden" name="topup_id" id="topup_id">
                        {{-- <input type="hidden" id="customerId" value="" name="customerId"> --}}
                        <div class="alert alert-danger print-error-msg" style="display: none">
                            <ul></ul>
                        </div>
                        <div class="alert alert-custom alert-light-primary mb-6">
                            <div class="alert-text">Aktifkan scan QR untuk membaca kartu/customer. Matikan toggle jika ingin memilih No VA manual.</div>
                        </div>
                        <div class="form-group row align-items-center">
                            <label class="col-md-4 col-form-label font-weight-bold">Gunakan Scan QR</label>
                            <div class="col-md-8">
                                <span class="switch">
                                    <label>
                                        <input type="checkbox" checked="checked" name="select" id="switchAdd" />
                                        <span></span>
                                    </label>
                                </span>
                            </div>
                        </div>
                        <div class="form-group row boxScan">
                            <label for="rfc" class="col-md-4 col-form-label font-weight-bold">Nama Customer</label>
                            <div class="col-md-8">
                                <select id="rfc" name="rfc" class="form-control" disabled>
                                    <option value="">Select Customer</option>
                                    @foreach ($clients as $client)
                                        <option value="{{ $client->rfc }}"> {{ $client->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row boxScan">
                            <label for="vaNo" class="control-label col-md-4 font-weight-bold">No VA</label>
                            <div class="col-md-8">
                                <input type="number" name="vaNo" id="vaNo" class="form-control"
                                    disabled="true" value="">

                                {{-- <span class="text-danger" id="passwordError"></span> --}}
                            </div>
                        </div>
                        <div class="form-group row boxVA" style="display: none">
                            <label for="selNoVa" class="control-label col-md-4 font-weight-bold">No VA</label>
                            <div class="col-md-8">
                                <select id='selNoVa' class="form-control">
                                    <option value='0'>-- Select Nomor Va --</option>
                                </select>
                                {{-- <span class="text-danger" id="passwordError"></span> --}}
                            </div>
                        </div>


                        {{-- <div class="form-group row">
                            <label for="password" class="control-label col-3">PIN Customer:</label>
                            <div class="col-9">
                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="Masukkan PIN" required autofocus autocomplete="off">

                                <span class="text-danger" id="passwordError"></span>
                            </div>
                        </div> --}}

                        <div class="form-group row">
                            <label for="topup" class="col-md-4 col-form-label font-weight-bold">
                                Nominal Topup
                            </label>
                            <div class="col-md-8">
                                <input type="number" class="form-control" value="{{ old('topup') }}" name="topup"
                                    id="topup" placeholder="Masukkan nominal topup" required autofocus autocomplete="off">
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">

                        <button id="btnQrCode" type="button" class="btn btn-light-primary font-weight-bold"
                            data-toggle="modal" data-target="#modalConfirmation2">Scan Qr
                            Code</button>
                        <button id="btnSave" type="button" class="btn btn-primary font-weight-bold">Save Topup</button>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal:start -->
    <div class="modal fade" id="modalConfirmation2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    {{-- <video id="preview"></video> --}}
                    <div class="row my-2">
                        <div class="col-12 d-flex justify-content-center">
                            <div style="width: 100%; max-width: 360px;" id="reader">
                            </div>
                        </div>
                    </div>
                    <div class="row my-2 d-flex justify-content-center">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="listCameraSelect" class="form-label">Select the camera to use:</label>
                                <div class="input-group">
                                    <select class="form-select" id="listCameraSelect"
                                        aria-label="Example select with button addon">
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row my-2 d-flex justify-content-center">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="listCameraSelect" class="form-label">Select the camera to use:</label>
                                <div class="input-group">
                                    <input type="file" id="qr-input-file" accept="image/*">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="result">
                        <p>Result: <span class="result-inline"></span></p>
                    </div>
                </div>
                <div class="modal-footer">

                    <button id="btnAction" data-scan-status="STOP" class="btn btn-primary" type="button" disabled>
                        Start Scanning
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal:end -->
    <!-- Modal:end -->
    <!-- Modal:start -->
    {{-- <div class="modal fade" id="modalPassword" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            - {{ $error }} <br>
                        @endforeach
                    </div>
                @endif

                <form method="post" action="" id="formPassword">
                    @method('POST')
                    <div class="modal-body">
                        @csrf
                        <input type="hidden" id="customerId" value="" name="customerId">
                        <div class="form-group row">
                            <label for="password" class="control-label col-3">PIN Customer:</label>
                            <div class="col-9">
                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="Masukkan PIN" required autofocus autocomplete="off">

                                <span class="text-danger" id="passwordError"></span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="form-group row">
                            <input id="btnPassword" type="submit" class="btn btn-primary" value="Confirmation">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div> --}}
    <!-- Modal:end -->
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.10.17/js/jquery.dataTables.min.js"></script>
    <!-- sweetalert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- <script src="{{ asset('public/js/instascan.min.js') }}"></script> --}}
    <script src="{{ asset('js/html5-qrcode.min.js') }}"></script>

    <script src="{{ asset('js/dist/js/select2.min.js') }}" type="text/javascript"></script>

    <script type="text/javascript">
        $(function() {
            // alert('data');
            // const modalPassword = $('#modalPassword');
            // modalPassword.on('shown.bs.modal', function() {
            //     setTimeout(function() {
            //         $('#password').focus();
            //     }, 100);
            // });

            var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
            var selectedClient = "{{ request('rfc') }}";
            $(document).ready(function() {
                $("#switchAdd").on('change', function() {
                    if (this.checked) {
                        $("#btnQrCode").removeAttr('disabled').css('cursor', 'pointer');
                        $(".boxScan").show();
                        $(".boxVA").hide();
                        createCookie("switchAdd", "on");
                    }
                    // alert('checked');
                    else {
                        $("#btnQrCode").attr('disabled', 'disabled').css('cursor', 'not-allowed');
                        $(".boxVA").show();
                        $(".boxScan").hide();
                        // $.cookie("switchAdd", 1);
                        // $.removeCookie("switchAdd");
                        createCookie("switchAdd", "off");
                        // eraseCookie("switchAdd");

                    }
                    // alert('unchecked');

                })

                $("#selNoVa").select2({
                    theme: 'bootstrap-5',
                    ajax: {
                        url: "{{ route('topups.getNoVa') }}",
                        type: "get",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                _token: CSRF_TOKEN,
                                search: params.term // search term
                            };
                        },
                        processResults: function(response) {
                            return {
                                results: response
                            };
                        },
                        cache: true
                    },
                    allowClear: true,
                    escapeMarkup: function(markup) {
                        return markup;
                    }, // let our custom formatter work
                    templateResult: formatDatalist,
                    templateSelection: formatDataSelection

                });

                $('#selNoVa').on("select2:select", function(e) {
                    var value = e.params.data;
                    $("#customerId").val(value.id);
                    // alert(value.id);
                });

            });

            function formatDatalist(datalist) {
                var loading_markup = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Loading...';
                if (datalist.loading) {
                    return loading_markup;
                }

                var markup = "<div class='clearfix'>";
                markup += "<div class='pull-left' style='padding-right: 10px;'>";
                // if (datalist.image) {
                markup += "<div style=''>" + datalist.text + ' - ' + datalist.name + "</div>";
                // } else {
                // markup += "<div style='height: 20px; width: 30px;'></div>";
                // }

                // markup += "</div><div>" + datalist.text + "</div>";
                markup += "</div>";
                return markup;
            }

            function formatDataSelection(datalist) {
                // This a heinous workaround for a known bug in Select2.
                // Without this, the rich selectlists are vulnerable to XSS.
                // Many thanks to @uberbrady for this fix. It ain't pretty,
                // but it resolves the issue until Select2 addresses it on their end.
                //
                // Bug was reported in 2016 :{
                // https://github.com/select2/select2/issues/4587

                return datalist.text.replace(/>/g, '&gt;')
                    .replace(/</g, '&lt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            $.ajax({
                url: "{{ route('clients.ajaxSearchClient') }}",
                beforeSend: function() {
                    // $('#loader').show();
                },
                // return the result
                success: function(result) {
                    if (result.status == 'success') {
                        $.each(result.data, function(index, item) {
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
                    alert("Data customer tidak dapat dibuka. Error:" + error);
                    // $('#loader').hide();
                },
            });

            function formatToCurrency(amount) {
                // console.log(amount);
                return Number(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, "$&,");
            };

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });


            //   tambah topup
            $('#createTopup').click(function(e) {
                e.preventDefault();
                $('#btnSave').html("Save Topup").prop('disabled', false);
                $('#topup_id').val('');
                $('#formTopup').trigger("reset");
                $('#modalHeader').html("Add Topup");
                $('#modalTopup').modal('show');
            });

            // update topup
            // $('body').on('click', '.editItem', function () {
            //     var Item_id = $(this).data('id');
            //     $.get("" +'/' + Item_id +'/edit', function (data) {
            //         $('#modelHeading').html("Edit Item");
            //         $('#saveBtn').val("edit-user");
            //         $('#ajaxModel').modal('show');
            //         $('#Item_id').val(data.id);
            //         $('#name').val(data.name);
            //         $('#description').val(data.description);
            //     })
            // });

            function createCookie(name, value, days) {
                if (days) {
                    var date = new Date();
                    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                    var expires = "; expires=" + date.toGMTString();
                } else
                    var expires = "";
                document.cookie = name + "=" + value + expires + "; path=/";
            }

            function readCookie(name) {
                var nameEQ = name + "=";
                var ca = document.cookie.split(';');
                for (var i = 0; i < ca.length; i++) {
                    var c = ca[i];
                    while (c.charAt(0) == ' ')
                        c = c.substring(1, c.length);
                    if (c.indexOf(nameEQ) == 0)
                        return c.substring(nameEQ.length, c.length);
                }
                return null;
            }

            function eraseCookie(name) {
                createCookie(name, "", -1);
            }

            $('#btnSave').click(function(e) {
                e.preventDefault();
                var button = $(this);
                button.html('<span class="spinner-border spinner-border-sm mr-2"></span>Processing...').prop('disabled', true);

                // modalPassword.modal('show');
                $.ajax({
                    data: $('#formTopup').serialize(),
                    url: "{{ route('topups.store') }}",
                    type: "POST",
                    dataType: 'json',
                    success: function(data) {
                        if ($.isEmptyObject(data.error) && data.success === true) {
                            button.html('Save Topup').prop('disabled', false);
                            $('#formTopup').trigger("reset");
                            $('#modalTopup').modal('hide');
                            Swal.fire({
                                icon: 'success',
                                title: 'Topup berhasil',
                                text: data.message,
                                allowOutsideClick: false,
                                showCancelButton: true,
                                confirmButtonText: "Add more",
                                cancelButtonText: "Cancel",
                                // confirmButtonColor: "#00ff99",
                                // cancelButtonColor: "#ff0099"
                            }).then((response) => {
                                // when click OK button
                                if (response.isConfirmed) {
                                    // get data sale from transaction id =""
                                    // $("#rfc").val('');
                                    // $("#password").val('');
                                    // $("#topup").val('');
                                    $("#reader").val('');
                                    $("#customerId").val('');
                                    $("#vaNo").val('');
                                    $('#formTopup').trigger("reset");
                                    $("#selNoVa").empty().trigger('change')
                                    if (readCookie("switchAdd") == 'on' || !readCookie(
                                            "switchAdd")) {
                                        $("#switchAdd").prop('checked', true);
                                    } else {
                                        $("#switchAdd").prop('checked', false);
                                    }
                                    // Attaching the click event on the button
                                    // $("#switchAdd").trigger('change');
                                    // $(document).on("change", "#switchAdd", alertStatus);
                                    // if ( $("#switchAdd").prop('checked') == true ) {
                                    // alert(1);
                                    // $( "#switchAdd" ).prop( "checked", true );
                                    // this.checked = true;
                                    // } else {
                                    // alert(2);
                                    // $( "#switchAdd" ).prop( "checked", false );
                                    // }
                                    $('#modalTopup').modal('show');

                                } else if (response.dismiss === "cancel") {
                                    location.reload();
                                }
                            });

                            // alert(data.success);
                        } else if (data.success === false && data.message ===
                            'Password is incorrect') {
                            button.html('Save Topup').prop('disabled', false);
                            $(".print-error-msg").find("ul").html('');
                            $(".print-error-msg").css('display', 'block');
                            // $.each(data.message, function(key, value) {
                            $(".print-error-msg").find("ul").append('<li>' + data.message +
                                '</li>');
                            // });
                        } else {
                            button.html('Save Topup').prop('disabled', false);
                            $(".print-error-msg").find("ul").html('');
                            $(".print-error-msg").css('display', 'block');
                            $.each(data.error, function(key, value) {
                                $(".print-error-msg").find("ul").append('<li>' + value +
                                    '</li>');
                            });
                        }
                    },
                    error: function(data) {
                        button.html('Save Topup').prop('disabled', false);
                        // alert(3);
                        // if (data.status === 422 ) {
                        //     $('#BtnSave').html('Save Changes');
                        //     var response = JSON.parse(data.responseText);
                        //     var errorString = '<ul>';
                        //     $.each(response.errors, function(key, value) {
                        //         errorString += '<li>' + value + '</li>';
                        //     });
                        //     errorString += '</ul>';
                        //     $(".alert ").html(errorString);
                        // }

                    }
                });
            });

            const modalConfirmation = $('#modalConfirmation');
            const modalConfirmation2 = $('#modalConfirmation2');
            const modalPassword = $('#modalPassword');
            const html5QrCode = new Html5Qrcode("reader");

            $("#modalTopup").on('shown.bs.modal', function() {
                // console.log('modal topup');
                $("#qr-input-file").val('');
                $('.result-inline').text('');
            })
            // $("#modalTopup").on("hidden.bs.modal", function() {
            //     // put your default event here
            //     location.reload();
            // });
            // reset
            // File based scanning
            const fileinput = document.getElementById('qr-input-file');
            fileinput.addEventListener('change', e => {
                if (e.target.files.length == 0) {
                    // No file selected, ignore
                    return;
                }

                const imageFile = e.target.files[0];
                // Scan QR Code
                html5QrCode.scanFile(imageFile, true)
                    .then(decodedText => {
                        // success, use decodedText
                        $('.result-inline').text(decodedText);
                        let url = "{{ url('sales') }}/" + encodeURIComponent(decodedText) + "/konfirmasi";

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                    'content')
                            }
                        });

                        $.ajax({
                            type: 'GET',
                            url: url,
                            contentType: false,
                            processData: false,
                            success: function(request) {
                                modalConfirmation2.modal('hide');
                                $('.modal-backdrop').remove();
                                if (request.status === 'sukses') {
                                    $('#totalBayar').removeAttr('disabled');
                                    var saldo = request.saldo;
                                    var rfc = request.rfc;
                                    // $(".result-inline").text(request.saldo);
                                    // $("#saldoTotal").text(formatToCurrency(request.saldo));
                                    $("#rfc").val(rfc);
                                    $("#customerId").val(rfc);
                                    // $("#phone").val(request.phone);
                                    $("#vaNo").val(request.vaNo);
                                    // $("#totalBayar").trigger('focus');
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: request.status,
                                        // text: response.message,
                                        allowOutsideClick: true
                                    }).then((result) => {
                                        if (html5QrCode.isScanning) {
                                            html5QrCode.resume();
                                        }
                                    });
                                }

                            }
                        }).fail(function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Scan gagal',
                                text: xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Nomor kartu / virtual account tidak ditemukan.',
                                allowOutsideClick: true
                            }).then(() => {
                                if (html5QrCode.isScanning) {
                                    html5QrCode.resume();
                                }
                            });
                        });
                    })
                    .catch(err => {
                        // failure, handle it.
                        Swal.fire({
                            icon: 'error',
                            title: 'Scan gagal',
                            text: 'Gambar QR tidak dapat dibaca.',
                            allowOutsideClick: true
                        });
                    });
            });
            const configQrCode = {
                fps: 10,
                qrbox: {
                    width: 250,
                    height: 250
                }
            };

            //  const modalConfirmation = new bootstrap.Modal($('#modalConfirmation'));
            let cameraId;

            Html5Qrcode.getCameras().then(devices => {
                if (devices && devices.length) {
                    const backCamera = devices.find(device => /back|rear|environment/i.test(device.label));
                    cameraId = backCamera ? backCamera.id : devices[0].id;
                    devices.forEach(function(item, index) {
                        $('#listCameraSelect').append($('<option>', {
                            value: item.id,
                            text: item.label
                        }));

                    });
                    $("#listCameraSelect").val(cameraId);
                    $('#btnAction').prop("disabled", false);
                } else {
                    $('#btnAction').prop("disabled", true);
                }
            }).catch(err => {
                // alert('no camera detected or no permission to access camera!!');
            });


            $('#listCameraSelect').on('change', function() {
                cameraId = this.value;
            });

            $('#modalConfirmation2').on('hidden.bs.modal', function() {
                if (html5QrCode.isScanning) {
                    html5QrCode.stop().catch(function(err) {
                        // Scanner stop can fail when the camera is already closed.
                    });
                }
                $('#listCameraSelect').prop("disabled", false);
                $('#btnAction')
                    .addClass('btn-primary')
                    .removeClass('btn-danger')
                    .attr('data-scan-status', 'STOP')
                    .html('Start Scanning');
            });


            $('#btnAction').on('click', function() {
                const scanStatus = {
                    START: "START",
                    STOP: "STOP"
                }
                let label = $(this).html();
                let dataScanStatus = $(this).attr('data-scan-status');
                if (cameraId) {
                    switch (dataScanStatus) {
                        case scanStatus.START:
                            html5QrCode.stop();
                            $('#listCameraSelect').prop("disabled", false);
                            $(this).addClass('btn-primary');
                            $(this).removeClass('btn-danger');
                            dataScanStatus = scanStatus.STOP;
                            label = "Start Scanning";
                            break;
                        case scanStatus.STOP:

                            html5QrCode.start(cameraId, configQrCode,
                                (decodedText, decodedResult) => {
                                    html5QrCode.pause();
                                    // alert(decodedText);
                                    $('.result-inline').text(decodedText);

                                    // let url = '../sales/ ${decodedText} + /konfirmasi';
                                    let url = "{{ url('sales') }}/" + encodeURIComponent(decodedText) + "/konfirmasi";

                                    $.ajaxSetup({
                                        headers: {
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                                'content')
                                        }
                                    });

                                    $.ajax({
                                        type: 'GET',
                                        url: url,
                                        contentType: false,
                                        processData: false,
                                        success: function(request) {
                                            modalConfirmation2.modal('hide');
                                            $('.modal-backdrop').remove();
                                            if (request.status === 'sukses') {
                                                $('#totalBayar').removeAttr('disabled');
                                                var saldo = request.saldo;
                                                var rfc = request.rfc;
                                                $(".result-inline").text(request.saldo);
                                                // $("#saldoTotal").text(request.saldo).replace(/,/g, "");
                                                $("#rfc").val(rfc);
                                                $("#customerId").val(rfc);
                                                // $("#phone").val(request.phone);
                                                $("#vaNo").val(request.vaNo);
                                                // $("#totalBayar").trigger('focus');
                                            } else {
                                                Swal.fire({
                                                    icon: 'error',
                                                    title: request.status,
                                                    // text: response.message,
                                                    allowOutsideClick: true
                                                }).then((result) => {
                                                    if (html5QrCode.isScanning) {
                                                        html5QrCode.resume();
                                                    }
                                                });
                                            }

                                        }
                                    }).fail(function(xhr) {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Scan gagal',
                                            text: xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Nomor kartu / virtual account tidak ditemukan.',
                                            allowOutsideClick: true
                                        }).then(() => {
                                            if (html5QrCode.isScanning) {
                                                html5QrCode.resume();
                                            }
                                        });
                                    });
                                },
                                (errorMessage) => {
                                    //   console.warn("An error: " + errorMessage);
                                }).catch((err) => {
                                alert("An error occurred while starting the scan!");
                            });

                            $('#listCameraSelect').prop("disabled", true);
                            $(this).addClass('btn-danger');
                            $(this).removeClass('btn-primary');
                            dataScanStatus = scanStatus.START;
                            label = "Stop Scanning";
                            break;

                        default:
                            break;
                    }
                    $(this).html(label);
                    $(this).attr('data-scan-status', dataScanStatus);
                } else {
                    alert('Please select and activate the camera to be used!');
                }

            });




        });
    </script>
@endsection
