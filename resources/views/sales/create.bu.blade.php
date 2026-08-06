@extends('layouts.app') @section('content')
    <div class="col-12 col-md-12 p-3 p-md-5"></div>
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0 text-dark"> <svg class="bi bi-cart3" width="1em" height="1em" viewBox="0 0 16 16"
                            fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .49.598l-1 5a.5.5 0 0 1-.465.401l-9.397.472L4.415 11H13a.5.5 0 0 1 0 1H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l.84 4.479 9.144-.459L13.89 4H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm7 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2z" />
                        </svg> Point Of Sale <a class="btn btn-dark btn-lg py-3 px-6 mr-2"
                            href="{{ route('sales.create') }}">New Sales </a></h1>

                </div>
                <div class="col-12 text-center">
                    <h5>Income to day: <strong>Rp.{{ number_format($totalSalesPerDay, 2) }}</strong></h5>
                </div>
            </div>
            @if (session('created'))
                <div class="row">
                    <div class="col-12">
                        <div class="alert alert-success"> Transaction Success</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <div class="content">
        <div class="container-fluid lead">
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-dark">
                        <div class="card-body">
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
                                <fieldset>
                                    <legend>Customer Info
                                        <div class="float-right">Saldo: Rp.
                                            <span id="saldoTotal"
                                                class="label label-xl label-inline font-weight-boldest label-rounded label-info">0</span>
                                        </div>
                                    </legend>
                                    <div class="form-group row">
                                        <label for="rfc" class="col-3 col-form-label">Nama:</label>
                                        <div class="col-9">
                                            <select id="rfc" name="rfc" class="form-control" disabled>
                                                <option value="">Select Customer</option>
                                                @foreach ($clients as $client)
                                                    <option value="{{ $client->rfc }}"> {{ $client->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="vaNo" class="col-3 col-form-label">Virtual No.:</label>
                                        <div class="col-9">
                                            <input type="text" class="form-control" value="" id="vaNo" disabled />
                                        </div>
                                    </div>
                                    <div class="form-group row" style="display: none">
                                        <label for="phone" class="col-3 col-form-label">Phone:</label>
                                        <div class="col-9">
                                            <input type="text" class="form-control" value="" id="phone" disabled />
                                        </div>
                                    </div>

                                    <div class="form-group row" style="display:none">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Product</th>
                                                    <th>Qty</th>
                                                    <th>Set</th>
                                                </tr>
                                            </thead>
                                            <tbody id="cartTable"></tbody>
                                        </table>
                                    </div>
                                </fieldset>
                                <div class="form-group row">
                                    <label for="rfc" class="col-3 col-form-label">Total Belanja:</label>
                                    <div class="col-9">
                                        <input type="text" class="form-control" value="" id="totalBayar" disabled />
                                    </div>
                                </div>
                                <div class="form-group text-right" style="display:none">
                                    <h5>TOTAL Rp.<span id="cartTotal" class="text-bold">0</span></h5>
                                    {{-- <h5>SALDO Rp.<span id="saldoTotal" class="text-bold">0</span></h5> --}}
                                </div>
                                <button type="submit" class="btn btn-dark btn-block btn-lg">Bayar</button>
                                {{-- <a href="" class="btn btn-dark btn-block btn-lg" id="testing">testing</a> --}}
                                {{-- <button data-toggle="modal" data-target="#modalConfirmation" type="button" class="btn btn-primary btn-block btn-lg">Scan Qr Code</button> --}}
                                <button data-toggle="modal" data-target="#modalConfirmation2" type="button"
                                    class="btn btn-primary btn-block btn-lg">Scan Qr Code</button>
                                {{-- <button type="button" class="btn btn-secondary btn-block btn-lg">Print</button> --}}
                                {{-- <button data-toggle="modal" data-target="#modalPassword" type="button" --}}
                                {{-- class="btn btn-secondary btn-block btn-lg">Password</button> --}}
                                <input type="hidden" id="user-id" value="{{ Auth::user()->id }}">

                            </form>

                        </div>

                        {{-- card body --}}
                    </div>
                </div>
                <div class="col-md-6" style="display: none">
                    <div class="card bg-dark">
                        <div class="card-header">
                            <h3 class="card-title">List Product</h3>
                        </div>
                        <div class="card-body table-responsive p-0 text-white" style="height: 300px;">
                            <table class="table table-head-fixed text-nowrap text-white">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Product</th>
                                        <th>Add</th>
                                    </tr>
                                </thead>
                                <tbody id="products-table">
                                    @foreach ($products as $product)
                                        <tr>
                                            <td>{{ $product->product_id }}</td>
                                            <td>{{ $product->name }}</td>
                                            <td> <button class="btn btn-success btn-sm" data-name="{{ $product->name }}"
                                                    data-price="{{ $product->price }}"
                                                    data-id="{{ $product->product_id }}"
                                                    data-left="{{ $product->product_left }}"> <i
                                                        class="fas fa-plus"></i> Add </button></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal:start -->
    <div class="modal fade" id="modalConfirmation2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-default" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Choose Scanning:</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- <video id="preview"></video> --}}
                    <div class="row my-2">
                        <div class="col-12 d-flex justify-content-center">
                            <div style=" width: 400px;" id="reader">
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
    </div>
    <!-- Modal:end -->


@endsection

@section('script')
    <script src="{{ asset('public/js/bos.js') }}"></script>
    <script src="{{ asset('public/js/app.js') }}"></script>
    <script src="{{ asset('public/js/print.min.js') }}"></script>
    <script src="{{ asset('public/js/app.js') }}"></script>
    <!-- sweetalert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- <script src="{{ asset('public/js/instascan.min.js') }}"></script> --}}
    <script src="{{ asset('public/js/html5-qrcode.min.js') }}"></script>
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
                console.log(3);
                var $this = $(this),
                    value = (parseFloat($this.val()) != 0) ? $this.val().replace(/,/g, "") : "0";
                $this.val(value);
            });

            function sanitasi(val) {
                return parseFloat(val.replace(/,/g, ""));
            }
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
                        console.log(decodedText);
                        $('.result-inline').text(decodedText);
                        let url = "sales/" + decodedText + "/konfirmasi";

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
                                console.log(request.saldo);
                                modalConfirmation2.modal('hide');
                                $('.modal-backdrop').remove();
                                if (request.status === 'sukses') {
                                    $('#totalBayar').removeAttr('disabled');
                                    // var audio = new Audio('../sound/beep.mp3');
                                    var audio = new Audio('public/sound/beep.mp3');
                                    audio.play();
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
                                        // when click OK button
                                        // if (result.isConfirmed) {
                                        //     html5QrCode.resume();
                                        // }
                                    });
                                }

                            }
                        });
                    })
                    .catch(err => {
                        // failure, handle it.
                        console.log(`Error scanning file. Reason: ${err}`)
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
                    cameraId = devices[0].id;
                    devices.forEach(function(item, index) {
                        $('#listCameraSelect').append($('<option>', {
                            value: item.id,
                            text: item.label
                        }));

                    });
                    $("#listCameraSelect option:eq(0)").prop('selected', true);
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
                                    let url = "sales/" + decodedText + "/konfirmasi";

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
                                            console.log(request.saldo);
                                            modalConfirmation2.modal('hide');
                                            $('.modal-backdrop').remove();
                                            if (request.status === 'sukses') {
                                                $('#totalBayar').removeAttr('disabled');
                                                // var audio = new Audio('../sound/beep.mp3');
                                                var audio = new Audio(
                                                    'public/sound/beep.mp3');
                                                audio.play();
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
                                                    // when click OK button
                                                    // if (result.isConfirmed) {
                                                    //     html5QrCode.resume();
                                                    // }
                                                });
                                            }

                                        }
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
                        console.log(response);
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
                            formData.append('_token', token);
                            formData.append('id',
                                userid); //Create the AJAX request

                            var xhr = new XMLHttpRequest();
                            xhr.open('POST', route,
                                true); //Header with the CSRF protection

                            xhr.setRequestHeader('X-CSRF-TOKEN',
                                token); //Header specifying AJAX request
                            xhr.setRequestHeader('X-Requested-With',
                                'XMLHttpRequest');
                            xhr.onload = function() {
                                var response = JSON.parse(this.response);
                                $('#sale_id').val(response.last_insert_id);
                                // console.log("test"+response.last_insert_id);
                                if (response.success) {
                                    showRequestsMessages('Success create',
                                        'success');
                                    // location.reload();
                                } //Backend verification errors
                            }; //Send the information

                            xhr.send(formData);


                            modalPassword.modal('hide');
                            $('.modal-backdrop').remove();
                            Swal.fire({
                                icon: 'success',
                                title: 'Transaksi berhasil <br/>Apakah Anda mau mencetak bukti transaksi?',
                                text: response.message,
                                allowOutsideClick: false,
                                showCancelButton: true,
                                confirmButtonText: "Print",
                                cancelButtonText: "Cancel",
                                // confirmButtonColor: "#00ff99",
                                // cancelButtonColor: "#ff0099"
                            }).then((response) => {
                                console.log(response);
                                // when click OK button
                                if (response.isConfirmed) {
                                    $("#modalPrint").modal('show');
                                    // url Reports Receipt
                                    let url = "sales/reports/receipt/" + $("#sale_id").val();
                                    $.ajaxSetup({
                                        headers: {
                                            'X-CSRF-TOKEN': $(
                                                    'meta[name="csrf-token"]')
                                                .attr(
                                                    'content')
                                        }
                                    });

                                    $.ajax({
                                        type: 'GET',
                                        url: url,
                                        contentType: false,
                                        processData: false,
                                        success: function(request) {
                                            //    console.log(request);
                                            $(".printArea").append(request);
                                        }
                                    });
                                    // alert('print');
                                    // get data sale from transaction id =""




                                    // // alert(22);
                                    // var route = "{{ route('sales.store') }}";
                                    // // Get all the fields and values
                                    // var formData = new FormData(); //Fill the formdata
                                    // var clientRfc = document.querySelector('#rfc')
                                    //     .value;
                                    // var token = document.getElementsByName('_token')[0]
                                    //     .value;
                                    // var totalBayar = document.querySelector(
                                    //         '#totalBayar')
                                    //     .value.replace(/,/g,
                                    //     ""); //Fill the product array with every product data
                                    // var saldoTotal = document.querySelector(
                                    //         '#saldoTotal')
                                    //     .innerText.replace(/,/g,
                                    //     ""); //Fill the product array with every product data
                                    // formData.append('rfc', clientRfc);
                                    // formData.append('total', totalBayar);
                                    // formData.append('_token', token);
                                    // formData.append('id',
                                    //     userid); //Create the AJAX request

                                    // var xhr = new XMLHttpRequest();
                                    // xhr.open('POST', route,
                                    //     true); //Header with the CSRF protection

                                    // xhr.setRequestHeader('X-CSRF-TOKEN',
                                    //     token); //Header specifying AJAX request
                                    // xhr.setRequestHeader('X-Requested-With',
                                    //     'XMLHttpRequest');
                                    // xhr.onload = function() {
                                    //     if (this.status === 201) {
                                    //         showRequestsMessages('Success create',
                                    //             'success');
                                    //         location.reload();
                                    //     } //Backend verification errors
                                    // }; //Send the information

                                    // xhr.send(formData);

                                } else if (response.dismiss = 'cancel') {
                                    console.log('cancel clicked');
                                    $("#modalPrint").modal('hide');
                                    // alert('cancel');
                                    location.reload();
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: response.status,
                                text: response.message,
                                allowOutsideClick: true
                            }).then((response) => {
                                document.getElementById("#passwordError").focus();
                                // when click OK button
                                // if (result.isConfirmed) {
                                //     html5QrCode.resume();
                                // }
                            });
                        }
                    },
                    error: function(response) {
                        $('#passwordError').text(response.responseJSON.errors.password);
                        document.getElementById("#passwordError").focus();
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
