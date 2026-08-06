@extends('layouts.app')
@section('content')
    <div class="col-12 col-md-12 p-3 p-md-5"></div>
    <div class="content-header">
        <div class="container-fluid lead text-center " style="padding: 0">
            <h1 class="m-0 text-dark">Topup Menu</h1>

            <div class="" style="padding-left: 185px;padding-top: 15px;">
                {{-- <p>Topup Menu</p> --}}
                <a class="btn btn-dark btn-lg" id="createTopup" href="#">New Topup </a>
                </a>

                <div class="float-right">
                    <span
                        class="sumtopup label label-xl label-inline font-weight-boldest label-rounded label-info font-weight-bold py-3 px-6"
                        style="margin-bottom: 28px;
                        margin-top: 10px;">
                        Total Rp. {{ number_format($sumTopUp, 2) }}
                    </span>

                </div>
            </div>
            @if (isset($_SESSION['deleted']))
                <div class="alert alert-success"> Success</div>
            @endif
        </div>
    </div>
    <div class="content">
        <div class="text-center">
            <div class="table-responsive-lg">
                <table class="table table-bordered datatable">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Topup Amount</th>
                            <th>Customer</th>
                            <th>Created Date</th>
                            {{-- <th width="15%">Action</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfood>
                        <tr>
                            <th width="5%">No</th>
                            <th>Topup Amount</th>
                            <th>Customer</th>
                            <th>Created Date</th>
                            {{-- <th width="15%">Action</th> --}}
                        </tr>
                    </tfood>

                </table>
            </div>
        </div>
    </div>

    <!-- Modal:start -->
    <div class="modal fade" id="modalTopup" data-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                {{-- @if ($errors->any()) --}}

                {{-- @endif --}}

                <form method="post" action="" class="form-horizontal" id="formTopup">
                    @method('POST')
                    <div class="modal-header">
                        <h1 class="modal-title" id="modalHeader">Add Topup</h1>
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
                        <div class="form-group row">
                            <label for="rfc" class="col-3 col-form-label">Nama Customer:</label>
                            <div class="col-9">
                                <select id="rfc" name="rfc" class="form-control">
                                    <option value="">Select Customer</option>
                                    @foreach ($clients as $client)
                                        <option value="{{ $client->rfc }}"> {{ $client->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="control-label col-3">PIN Customer:</label>
                            <div class="col-9">
                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="Masukkan PIN" required autofocus autocomplete="off">

                                <span class="text-danger" id="passwordError"></span>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="topup" class="col-3 col-form-label">
                                Amount
                            </label>
                            <div class="col-9">
                                <input type="number" class="form-control" value="{{ old('topup') }}" name="topup"
                                    id="topup" placeholder="topup" required autofocus autocomplete="off">
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">

                        <button id="btnQrCode" type="button" class="btn btn-light-primary font-weight-bold"
                            data-toggle="modal" data-target="#modalConfirmation2">Scan Qr
                            Code</button>
                        <input id="btnSave" type="submit" class="btn btn-primary font-weight-bold" value="Save">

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
    <script src="{{ asset('public/js/html5-qrcode.min.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            // alert('data');
            // const modalPassword = $('#modalPassword');
            // modalPassword.on('shown.bs.modal', function() {
            //     setTimeout(function() {
            //         $('#password').focus();
            //     }, 100);
            // });

            function formatToCurrency(amount) {
            // console.log(amount);
                return Number(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, "$&,");
            };

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var table = $('.datatable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('topups.index') }}",
                order: [
                    [3, "desc"]
                ],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'topup_amount',
                        name: 'topup_amount',
                        render: $.fn.dataTable.render.number(',', '.', 2, '')
                    },
                    {
                        data: 'rfc',
                        name: 'rfc'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    //   {data: 'rfc', name: 'rfc'},
                    //   {data: 'action', name: 'action', orderable: false, searchable: false},
                ],
                "footerCallback": function(row, data, start, end, display) {
                    var api = this.api(),
                        data;

                    // Remove the formatting to get integer data for summation
                    var intVal = function(i) {
                        return typeof i === 'string' ?
                            i.replace(/[\$,]/g, '') * 1 :
                            typeof i === 'number' ?
                            i : 0;
                    };

                    // Total over all pages
                    total = api
                        .rows( { selected: true } ).indexes()
                        .column(1, {page:'all'})
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    // Total of search results
                    pageTotal = api
                        .column(1, {
                            search: 'applied'
                        }) // Only changed this line
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    // Update footer
                    // $(api.column(1).footer()).html(
                    //     pageTotal + ' ( ' + total + ' total)'
                    // );
                    $(".sumtopup").html(formatToCurrency(total));
                }
            });

            //   tambah topup
            $('#createTopup').click(function(e) {
                e.preventDefault();
                $('#btnSave').val("Add Topup");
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

            $('#btnSave').click(function(e) {
                e.preventDefault();
                $(this).html('Sending..');

                // modalPassword.modal('show');
                $.ajax({
                    data: $('#formTopup').serialize(),
                    url: "{{ route('topups.store') }}",
                    type: "POST",
                    dataType: 'json',
                    success: function(data) {
                        if ($.isEmptyObject(data.error) && data.success === true) {
                            $('#formTopup').trigger("reset");
                            $('#modalTopup').modal('hide');
                            Swal.fire({
                                icon: 'success',
                                title: 'Topup berhasil',
                                text: data.message,
                                allowOutsideClick: false,
                                // showCancelButton: true,
                                // confirmButtonText: "Print",
                                // cancelButtonText: "Cancel",
                                // confirmButtonColor: "#00ff99",
                                // cancelButtonColor: "#ff0099"
                            }).then((response) => {
                                console.log(response);
                                // when click OK button
                                if (response.isConfirmed) {
                                    // get data sale from transaction id =""
                                    // $("#rfc").val('');
                                    // $("#password").val('');
                                    // $("#topup").val('');
                                    $('#modalTopup').modal('show');
                                    $('#formTopup').trigger("reset");

                                }
                            });
                            table.draw();
                            // alert(data.success);
                        } else if (data.success === false && data.message ===
                            'Password is incorrect') {
                            $(".print-error-msg").find("ul").html('');
                            $(".print-error-msg").css('display', 'block');
                            // $.each(data.message, function(key, value) {
                            $(".print-error-msg").find("ul").append('<li>' + data.message +
                                '</li>');
                            // });
                        } else {
                            console.log(data.error);
                            $(".print-error-msg").find("ul").html('');
                            $(".print-error-msg").css('display', 'block');
                            $.each(data.error, function(key, value) {
                                $(".print-error-msg").find("ul").append('<li>' + value +
                                    '</li>');
                            });
                        }
                    },
                    error: function(data) {
                        console.log('Error:', data);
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
                console.log('modal topup');
                $("#qr-input-file").val('');
                $('.result-inline').text('');
            })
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
                                    // $(".result-inline").text(request.saldo);
                                    // $("#saldoTotal").text(formatToCurrency(request.saldo));
                                    $("#rfc").val(rfc);
                                    // $("#customerId").val(rfc);
                                    // $("#phone").val(request.phone);
                                    // $("#vaNo").val(request.vaNo);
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
                                                $("#rfc").val(rfc);
                                                // $("#customerId").val(rfc);
                                                // $("#phone").val(request.phone);
                                                // $("#vaNo").val(request.vaNo);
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




        });
    </script>
@endsection
