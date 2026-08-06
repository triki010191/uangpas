@extends('layouts.app')

@section('style')
<style>
    .pos-hero {
        overflow: hidden;
        border-radius: 1.5rem;
        padding: 2rem;
        background: linear-gradient(135deg, #111827 0%, #1d4ed8 100%);
        color: #fff;
        box-shadow: 0 20px 45px rgba(29, 78, 216, 0.18);
    }

    .pos-payment-card {
        border: 0;
        border-radius: 1.25rem;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
    }

    .pos-stat {
        border-radius: 1rem;
        padding: 1rem;
        background: #f8fbff;
    }

    .pos-amount-input {
        height: 4rem;
        font-size: 1.7rem;
        font-weight: 800;
        letter-spacing: -0.03em;
    }

    @media (max-width: 767.98px) {
        .pos-hero {
            padding: 1.4rem;
        }

        .pos-amount-input {
            height: 3.4rem;
            font-size: 1.35rem;
        }
    }
</style>
@endsection

@section('content')
    <div class="admin-page">
        @if (session('created'))
            <div class="alert alert-success">Transaction Success</div>
        @endif

        <div class="pos-hero mb-6">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between">
                <div class="mb-4 mb-lg-0">
                    <span class="font-weight-bold text-uppercase">POS Payment</span>
                    <h1 class="font-weight-bolder mb-2 mt-2">Pembayaran Uangpas</h1>
                    <p class="mb-0 opacity-80">Scan kartu/QR, masukkan nominal pembayaran, lalu konfirmasi PIN customer.</p>
                </div>
                <div class="text-lg-right">
                    <div class="font-size-sm opacity-80">Income Today</div>
                    <div class="font-size-h3 font-weight-bolder">Rp {{ number_format($totalSalesPerDay, 2, ',', '.') }}</div>
                    <a class="btn btn-light-primary font-weight-bold mt-3" href="{{ route('sales.create') }}">New Payment</a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-8 mb-6">
                <div class="card pos-payment-card">
                    <div class="card-body p-6 p-lg-8">
                        <div id="js-requests-messages"></div>
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                @foreach ($errors->all() as $error)
                                    - {{ $error }} <br>
                                @endforeach
                            </div>
                        @endif

                        <form method="post" action="#" id="createSaleForm">
                            @csrf
                            <input type="hidden" id="user-id" value="{{ Auth::user()->id }}">
                            <input type="hidden" id="customerId" value="">

                            <div class="row">
                                <div class="col-md-6 mb-5">
                                    <label for="rfc" class="font-weight-bold">Customer</label>
                                    <select id="rfc" name="rfc" class="form-control" disabled>
                                        <option value="">Scan customer terlebih dahulu</option>
                                        @foreach ($clients as $client)
                                            <option value="{{ $client->rfc }}"> {{ $client->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-5">
                                    <label for="vaNo" class="font-weight-bold">Virtual Account</label>
                                    <input type="text" class="form-control" value="" id="vaNo" disabled />
                                </div>
                            </div>

                            <div class="row mb-6">
                                <div class="col-md-6 mb-4 mb-md-0">
                                    <div class="pos-stat">
                                        <div class="text-muted font-weight-bold">Saldo Customer</div>
                                        <div class="font-size-h3 font-weight-bolder text-primary">
                                            Rp <span id="saldoTotal">0</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="pos-stat">
                                        <div class="text-muted font-weight-bold">Status</div>
                                        <div class="font-size-h5 font-weight-bolder text-dark">Siap pembayaran</div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="totalBayar" class="font-weight-bold">Nominal Pembayaran</label>
                                <input type="text" class="form-control pos-amount-input" value="" id="totalBayar" disabled placeholder="0" />
                                <span class="text-muted font-size-sm">Nominal aktif setelah customer berhasil discan.</span>
                            </div>

                            <div class="form-group row" style="display: none">
                                <input type="text" class="form-control" value="" id="phone" disabled />
                                <table class="table">
                                    <tbody id="cartTable"></tbody>
                                </table>
                                <h5>TOTAL Rp.<span id="cartTotal" class="text-bold">0</span></h5>
                            </div>

                            <div class="d-flex flex-column flex-md-row">
                                <button data-toggle="modal" data-target="#modalConfirmation2" type="button" class="btn btn-primary font-weight-bold py-3 px-6 mr-md-3 mb-3 mb-md-0">
                                    Scan QR / Kartu
                                </button>
                                <button id="btnPay" type="submit" class="btn btn-success font-weight-bold py-3 px-6">
                                    Bayar Sekarang
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 mb-6">
                <div class="card card-custom h-100">
                    <div class="card-body">
                        <h4 class="font-weight-bolder text-dark mb-4">Panduan Cepat</h4>
                        <div class="d-flex mb-5">
                            <span class="label label-lg label-rounded label-light-primary mr-3">1</span>
                            <div>Scan QR/kartu customer sampai saldo tampil.</div>
                        </div>
                        <div class="d-flex mb-5">
                            <span class="label label-lg label-rounded label-light-primary mr-3">2</span>
                            <div>Masukkan nominal pembayaran sesuai tagihan.</div>
                        </div>
                        <div class="d-flex">
                            <span class="label label-lg label-rounded label-light-primary mr-3">3</span>
                            <div>Konfirmasi PIN, lalu cetak bukti pembayaran.</div>
                        </div>
                    </div>
                </div>
            </div>
            <div style="display: none">
                <table>
                    <tbody id="products-table">
                        @foreach ($products as $product)
                            <tr>
                                <td>{{ $product->product_id }}</td>
                                <td>{{ $product->name }}</td>
                                <td><button class="btn btn-success btn-sm" data-name="{{ $product->name }}" data-price="{{ $product->price }}" data-id="{{ $product->product_id }}" data-left="{{ $product->product_left }}">Add</button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal:start -->
    <div class="modal fade" id="modalConfirmation2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-default" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title font-weight-bolder" id="exampleModalLabel">Scan QR / Kartu</h5>
                        <div class="text-muted font-size-sm">Pilih kamera belakang jika tersedia, lalu mulai scanning.</div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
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
                                <label for="listCameraSelect" class="form-label font-weight-bold">Pilih kamera</label>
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
                                <label for="qr-input-file" class="form-label font-weight-bold">Atau upload gambar QR</label>
                                <div class="input-group">
                                    <input type="file" id="qr-input-file" accept="image/*">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="result">
                        <p class="mb-0">Hasil scan: <span class="result-inline font-weight-bold"></span></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="btnAction" data-scan-status="STOP" class="btn btn-primary font-weight-bold" type="button" disabled>
                        Start Scanning
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal:end -->

    <!-- Modal:start -->
    <div class="modal fade" id="modalPrint" data-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <input type="hidden" name="sale_id" id="sale_id">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Print:</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="printArea" id="printArea"></div>
                    {{-- <video id="preview"></video> --}}
                    {{-- <div id="resultPrint"> --}}

                    {{-- </div> --}}
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" type="button" id="btnPrint" onClick=printForm()>Print</button>
                    {{-- <button id="cancelButton" type="button" class="btn btn-primary" data-bs-dismiss="modal">Done</button> --}}
                </div>
            </div>
        </div>
    </div>
    <!-- Modal:end -->


    <!-- Modal:start -->
    <div class="modal fade" id="modalPassword" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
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
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title font-weight-bolder">Konfirmasi PIN</h5>
                            <div class="text-muted font-size-sm">Masukkan PIN customer untuk menyelesaikan pembayaran.</div>
                        </div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <i aria-hidden="true" class="ki ki-close"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        @csrf
                        <div class="form-group row">
                            <label for="password" class="control-label col-md-4 font-weight-bold">PIN Customer</label>
                            <div class="col-md-8">
                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="Masukkan PIN" required autofocus autocomplete="off">

                                <span class="text-danger" id="passwordError"></span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="btnPassword" type="submit" class="btn btn-primary font-weight-bold">Konfirmasi Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal:end -->


@endsection

@section('script')
    <script src="{{ asset('js/bos.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/print.min.js') }}"></script>
    <!-- sweetalert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- <script src="{{ asset('public/js/instascan.min.js') }}"></script> --}}
    <script src="{{ asset('js/html5-qrcode.min.js') }}"></script>
    {{-- <script src="{{ asset('public/js/pages/crud/forms/widgets/input-mask.js') }}"></script> --}}
    {{-- <script src="https://unpkg.com/html5-qrcode@2.2.1/html5-qrcode.min.js" type="text/javascript"> --}}
    {{-- <script src="https://rawgit.com/RobinHerbots/jquery.inputmask/3.x/dist/jquery.inputmask.bundle.js"></script> --}}



    <script type="text/javascript">
        var productsTable = document.querySelector('#products-table');
        var cartTable = document.querySelector('#cartTable');
        var createSaleForm = document.querySelector('#createSaleForm');
        // var printForm = document.querySelector('#printForm');
        var errorSectionForm = document.querySelector('#js-requests-messages');
        var userid = document.querySelector('#user-id').value;


        function formatToCurrency(amount) {
            // console.log(amount);
            return Number(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, "$&,");
        };

        function printForm() {
            printJS({
            printable: 'printArea',
            type: 'html',
            targetStyles: ['*'],
            header: ''
        })
        }


        $(document).ready(function() {
            function showRequestsMessages(message, level) {
                var html = "\n    <div class=\"alert alert-".concat(level, "\">\n        ").concat(message,
                    "\n    </div>\n    ");
                errorSectionForm.innerHTML += html;
                setTimeout(function() {
                    errorSectionForm.innerHTML = '';
                }, 3500);
            }

            $("#totalBayar").focus(function() {
                var $this = $(this),
                    value = (parseFloat($this.val()) != 0) ? $this.val().replace(/,/g, "") : "0";
                $this.val(value);
            });

            function sanitasi(val) {
                return parseFloat(val.replace(/,/g, ""));
            }

            createSaleForm.addEventListener('submit', function(event) {
                event.preventDefault();
                event.stopImmediatePropagation();

                var rfc = $('#customerId').val();
                var totalBayar = $('#totalBayar').val().replace(/,/g, '');
                var saldoTotal = $('#saldoTotal').text().replace(/,/g, '');

                if (!rfc) {
                    showRequestsMessages('Silakan scan kartu / virtual account terlebih dahulu.', 'danger');
                    return false;
                }

                if (!totalBayar || isNaN(parseFloat(totalBayar)) || parseFloat(totalBayar) <= 0) {
                    showRequestsMessages('Masukkan total belanja yang valid.', 'danger');
                    $('#totalBayar').focus();
                    return false;
                }

                if (parseFloat(totalBayar) > parseFloat(saldoTotal)) {
                    showRequestsMessages('Saldo kartu tidak mencukupi.', 'danger');
                    $('#totalBayar').focus();
                    return false;
                }

                $('#passwordError').text('');
                $('#password').val('');
                modalPassword.modal('show');
                return false;
            }, true);

            $("#totalBayar").blur(function() {
                // saldo 860,834.00
                var $this = $(this);
                // 860834.00
                var saldoTotal = $('#saldoTotal').text().replace(/,/g, "");
                var totalBayar, totalBayar_sanitasi;
                // alert($this.val().replace(",",""));
                if (!isNaN(parseFloat(saldoTotal)) && parseFloat(saldoTotal) > 0) {
                    // console.log("saldoTotal" + saldoTotal);
                    $this.val(formatToCurrency($this.val()));
                    totalBayar_sanitasi = $this.val().replace(/,/g, "");
                    totalBayar = $this.val();
                    // console.log("totalBayar"+totalBayar);
                    if (totalBayar_sanitasi > parseFloat(saldoTotal)) {
                        showRequestsMessages('Saldo Anda tidak mencukupi', 'danger');
                        $this.val(totalBayar);
                        // document.getElementById("#totalBayar").focus();
                        // return false;
                        // resetCart();
                        // createSaleForm.reset();
                        // location.reload();
                    }
                }
                // else if( $this.val() < 500 ) {
                //     showRequestsMessages('Anda belum mencapai minimum belanja', 'danger');


                // }
                 else {
                    // console.log(2);
                    showRequestsMessages('Anda belum memilih customer atau cart masih kosong', 'danger');
                }
                // alert(1);
            })


            const modalConfirmation = $('#modalConfirmation');
            const modalConfirmation2 = $('#modalConfirmation2');
            const modalPassword = $('#modalPassword');
            const html5QrCode = new Html5Qrcode("reader");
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
                                    $(".result-inline").text(request.saldo);
                                    $("#saldoTotal").text(formatToCurrency(request.saldo));
                                    $("#rfc").val(rfc);
                                    $("#customerId").val(rfc);
                                    $("#phone").val(request.phone);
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
                        showRequestsMessages('Gambar QR tidak dapat dibaca.', 'danger');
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


            //  auto start camera
            // setCamera('START');

            $('#modalPrint').on('hidden.bs.modal', function() {
                // do something…
                // alert('stop');
                // html5QrCode.stop();
                createSaleForm.reset();
                location.reload();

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

            // $("#btnPrint").on('click', function() {
            //     location.reload();
            // });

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
                                                $("#saldoTotal").text(formatToCurrency(
                                                    request.saldo));
                                                $("#rfc").val(rfc);
                                                $("#customerId").val(rfc);
                                                $("#phone").val(request.phone);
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

            $('#modalPassword').on('shown.bs.modal', function() {

                setTimeout(function() {
                    $('#password').focus();
                }, 100);

            });


            // submit password
            $("#formPassword").on("submit", function(e) {
                e.preventDefault();
                let url = "{{ route('sales.inputpassword') }}";
                let pass = $("#password").val();
                let rfc = $("#customerId").val();
                let passwordButton = $('#btnPassword');

                passwordButton.html('<span class="spinner-border spinner-border-sm mr-2"></span>Memproses...').prop('disabled', true);

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: 'post',
                    url: url,
                    data: {
                        "rfc": rfc,
                        "password": pass,
                        "_token": "{{ csrf_token() }}"
                    },
                    onBeforeSend: function(response) {
                        // Form errors are rendered below the PIN input.
                    },
                    success: function(response) {
                        if (response.status) {

                            // alert(22);
                            var route = "{{ route('sales.store') }}";
                            // Get all the fields and values
                            var formData = new FormData(); //Fill the formdata
                            var clientRfc = document.querySelector('#rfc')
                                .value;
                            var token = document.getElementsByName('_token')[0]
                                .value;
                            var totalBayar = document.querySelector(
                                '#totalBayar').value.replace(/,/g,
                            ""); //Fill the product array with every product data
                            var saldoTotal = document.querySelector('#saldoTotal').innerText
                                .replace(/,/g,
                                ""); //Fill the product array with every product data
                            formData.append('rfc', clientRfc);
                            formData.append('total', totalBayar);
                            formData.append('password', pass);
                            formData.append('_token', token);
                            //Create the AJAX request

                            var xhr = new XMLHttpRequest();
                            xhr.open('POST', route,
                                true); //Header with the CSRF protection

                            xhr.setRequestHeader('X-CSRF-TOKEN',
                                token); //Header specifying AJAX request
                            xhr.setRequestHeader('X-Requested-With',
                                'XMLHttpRequest');
                            xhr.onload = function() {
                                var storeResponse;
                                passwordButton.html('Konfirmasi Pembayaran').prop('disabled', false);

                                try {
                                    storeResponse = JSON.parse(this.response);
                                } catch (error) {
                                    storeResponse = {
                                        success: false,
                                        message: 'Response transaksi tidak valid.'
                                    };
                                }

                                if (this.status === 201 && storeResponse.success) {
                                    $('#sale_id').val(storeResponse.last_insert_id);
                                    showRequestsMessages('Success create',
                                        'success');
                                    modalPassword.modal('hide');
                                    $('.modal-backdrop').remove();
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Transaksi berhasil <br/>Apakah Anda mau mencetak bukti transaksi?',
                                        allowOutsideClick: false,
                                        confirmButtonText: "Print",
                                    }).then(() => {
                                        window.location.href = "{{ url('sales/reports/receipt') }}/" + storeResponse.last_insert_id;
                                    });
                                    return;
                                }

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Transaksi gagal',
                                    text: storeResponse.message || 'Transaksi gagal diproses.',
                                    allowOutsideClick: true
                                });
                            }; //Send the information

                            xhr.onerror = function() {
                                passwordButton.html('Konfirmasi Pembayaran').prop('disabled', false);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Transaksi gagal',
                                    text: 'Koneksi transaksi bermasalah. Silakan coba lagi.',
                                    allowOutsideClick: true
                                });
                            };

                            xhr.send(formData);
                        } else {
                            passwordButton.html('Konfirmasi Pembayaran').prop('disabled', false);
                            Swal.fire({
                                icon: 'error',
                                title: response.status,
                                text: response.message,
                                allowOutsideClick: true
                            }).then((response) => {
                                $('#passwordError').focus();
                                // when click OK button
                                // if (result.isConfirmed) {
                                //     html5QrCode.resume();
                                // }
                            });
                        }
                    },
                    error: function(response) {
                        passwordButton.html('Konfirmasi Pembayaran').prop('disabled', false);
                        var message = 'PIN tidak valid.';
                        if (response.responseJSON && response.responseJSON.errors && response.responseJSON.errors.password) {
                            message = response.responseJSON.errors.password[0];
                        }
                        $('#passwordError').text(message).focus();
                        // $('#emailError').text(response.responseJSON.errors.email);
                        // $('#subjectError').text(response.responseJSON.errors.subject);
                        // $('#mobileNumberError').text(response.responseJSON.errors.mobile_number);
                        // $('#messageError').text(response.responseJSON.errors.message);
                    }

                });
                // end ajax
            })

        })
    </script>
@endsection
