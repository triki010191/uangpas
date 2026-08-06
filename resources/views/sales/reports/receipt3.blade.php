<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>
    <title>POS Rutan IIB</title>
    <link rel="stylesheet" href="{{ asset('public/css/app.css') }}">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"
        integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/1.10.17/css/jquery.dataTables.min.css" rel="stylesheet">
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Global Theme Styles(used by all pages)-->
    <link href="{{ asset('public/css/plugins/global/plugins.bundle.css?v=7.0.6') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('public/css/plugins/custom/prismjs/prismjs.bundle.css?v=7.0.6') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('public/css/css/style.bundle.css?v=7.0.6') }}" rel="stylesheet" type="text/css" />
    <!--end::Global Theme Styles-->
    <link rel="shortcut icon" href="{{ asset('public/favicon.ico') }}" />
    <base href="{{ asset('public//') }}" />
    <style>
        #preview {
            width: 450px;
            height: 450px;
            margin: 0px auto;
        }

        @media print {
            .d-print-none {
                display: none !important;
            }
        }

        .print .d-print-none {
            display: none !important;
        }

    </style>
</head>

<body id="kt_body"
    class="print-content-only quick-panel-right demo-panel-right offcanvas-right header-fixed subheader-enabled page-loading">
    <script>
        function printPage(id) {
            var html = "<html>";
            html += document.getElementById(id).innerHTML;
            document.documentElement.className += " print";
            html += "</html>";
            var printWin = window.open('', '', 'left=0,top=0,width=600,height=600,toolbar=0,scrollbars=0,status =0');
            printWin.document.write(html);
            printWin.document.close();
            printWin.focus();
            printWin.print();
            printWin.close();
        }
    </script>
    <div class="col-12 col-md-12 p-3 p-md-5"></div>
    <div id="print" class=" p-3 p-md-5 bg-white">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <div class="header-logo m-2">
                            <img src="{{ asset('public/media/logos/uangpas.jpeg') }}" class="logo-default max-h-40px" />
                            <img src="{{ asset('public/media/logos/bjb.jpeg') }}" class="logo-default max-h-40px float-right"/>
                        </div>
                        <h1 class="m-0 text-dark">Invoice No: {{ $sale->sale_id }}</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="content">
            <div class="container-fluid">
                <div class="invoice p-3 mb-3">
                    <div class="row">
                        <div class="col-12">
                            <h4> Pos Rutan <small class="float-right">Date:
                                    {{ date_format($sale->created_at, 'd-M-Y H:i:s') }}</small> <br />
                                <small class="float-right">{{ $sale->user->name }}</small> <br>
                            </h4>
                            <hr>
                        </div>
                    </div>
                    <div class="row invoice-info">
                        <div class="col-sm-5 invoice-col">Customer: <br/>
                                <strong>{{ $sale->client->name }}</strong>
                                <br/> Virtual Account: {{ $sale->client->vaNo }}
                        </div>
                        {{-- <div class="col-sm-4 invoice-col"> <b>Invoice :{{ $sale->sale_id }}</b> <br> <br></div> --}}
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-12 table-responsive">
                            {{-- <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($carts as $cart)
                                    <tr>
                                        <td>{{ $cart->product_id }}</td>
                                        <td>{{ $cart->products[0]->name }}</td>
                                        <td>{{ $cart->amount }}</td>
                                        <td>{{ $cart->products[0]->price }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table> --}}
                        </div>
                    </div>
                    <div class="row">
                        {{-- <div class="col-6"></div> --}}
                        <div class="col-12">
                            Saldo awal: <span class="float-right">Rp.{{ number_format($sale->client->before_amount, 2, ',', '.') }}</span>
                            <br />
                            Total Bayar: <span class="float-right">Rp.{{ number_format($sale->total, 2, ',', '.') }}</span>
                            <br />
                            Saldo: <span class="float-right">Rp.{{ number_format($sale->client->amount, 2, ',', '.') }}</span>
                            {{-- <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th>Total:</th>
                                        <td><strong>Rp.{{ $sale->total }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <p class="text-center">Thank you</p>
        {{-- <p class="text-center d-print-none"> <input type="button"
                class="btn text-center rounded-pill btn-light d-print-none" value="Receipt Print"
                onclick="printPage('print');"></input> / For invoice print just presh ctrl + P</p> --}}
    </div>
</body>

</html>
