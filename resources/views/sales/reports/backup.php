<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="style.css">
    <title>Pos Rutan IIB</title>
    <style type="text/css">
        * {
            font-size: 12px;
            font-family: 'Times New Roman';
        }

        td,
        th,
        tr,
        table {
            border-top: 1px solid none;
            border-collapse: collapse;
        }

        td.description,
        th.description {
            width: 75px;
            max-width: 75px;
        }
        .text-right {
            text-align: right;
        }

        td.quantity,
        th.quantity {
            width: 40px;
            max-width: 40px;
            word-break: break-all;
        }

        td.price,
        th.price {
            width: 40px;
            max-width: 40px;
            word-break: break-all;
        }

        .centered {
            text-align: center;
            align-content: center;
        }

        .ticket {
            width: 155px;
            max-width: 155px;
        }

        img {
            max-width: inherit;
            width: inherit;
        }

        @media print {

            .hidden-print,
            .hidden-print * {
                display: none !important;
            }
        }
    </style>
</head>

<body class="print-content-only">
    <div class="ticket">
        <img src="{{ asset('public/media/logos/uangpas.jpeg') }}" class="logo-default" />
        <img src="{{ asset('public/media/logos/bjb.jpeg') }}" class="logo-default "/>
        <p class="centered">Invoice No: {{ $sale->sale_id }}
        </p>
        <div class="content">
            <div class="">
                <div class="invoice p-3 mb-3">
                    <div class="row">
                        <div class="col-12">
                            <p class="centered"> Pos Rutan <br><small class="">                                    {{ date_format($sale->created_at, 'd-M-Y H:i:s') }}</small> <br />
                                <small class="">{{ $sale->user->name }}</small> <br>
                            </p>
                            <hr>
                        </div>
                    </div>
                    <div class="row invoice-info">
                        <div class="col-sm-5 invoice-col">Nama Cust: <br/>
                                <strong>{{ $sale->client->name }}</strong>
                                <br/> No Va: {{ $sale->client->vaNo }}
                        </div>
                        {{-- <div class="col-sm-4 invoice-col"> <b>Invoice :{{ $sale->sale_id }}</b> <br> <br></div> --}}
                    </div>
                    <hr>
                    {{-- <div class="row">
                        <div class="col-12 table-responsive">

                        </div>
                    </div> --}}
                    <div class="row">
                        {{-- <div class="col-6"></div> --}}
                        <div class="col-12">
                            <table border="0" cellspacing="0" cellpadding="0">
                                {{-- <thead>
                                    <tr>
                                        <th class="quantity">Q.</th>
                                        <th class="description">Description</th>
                                        <th class="price">$$</th>
                                    </tr>
                                </thead> --}}
                                <tbody>
                                    <tr>
                                        <td class="description">Saldo awal</td>
                                        <td class="description text-right">Rp.{{ number_format($sale->client->before_amount, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="description">Total Bayar</td>
                                        <td class="description text-right">Rp.{{ number_format($sale->total, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="description">Saldo</td>
                                        <td class="description text-right">Rp.{{ number_format($sale->client->amount, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            {{-- Saldo awal: <span class="float-right">Rp.{{ number_format($sale->client->before_amount, 2, ',', '.') }}</span> --}}
                            {{-- <br /> --}}
                            {{-- Total Bayar: <span class="float-right">Rp.{{ number_format($sale->total, 2, ',', '.') }}</span> --}}
                            {{-- <br /> --}}
                            {{-- Saldo: <span class="float-right">Rp.{{ number_format($sale->client->amount, 2, ',', '.') }}</span> --}}

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p class="centered">Thanks for your purchase!

        </p>
    </div>
    {{-- <button id="btnPrint" class="hidden-print">Print</button> --}}
    <script type="text/javascript">
        const $btnPrint = document.querySelector("#btnPrint");
        $btnPrint.addEventListener("click", () => {
            window.print();
        });
    </script>
</body>

</html>
