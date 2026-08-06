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
            font-size: 11px;
        }

        td.description,
        th.description {
            width: 53px;
            max-width: 60px;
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
        <div class="centered">
            <img src="{{ asset('public/media/logos/uangpas-hitam-putih.png') }}" class="logo-default" style="width:113px" />
            <img src="{{ asset('public/media/logos/bjb-hitam-putih.png') }}" class="logo-default " style="width:90px" />
        </div>
        <hr/>
        <p class="centered">Topup No: {{ $topup->id }}
        </p>
        <div class="content">
            <div class="">
                <div class="invoice mb-3">
                    <div class="row">
                        <div class="col-12">
                            <p class="centered"> Pos Rutan <br><small class="">
                                    {{ date_format($topup->created_at, 'd-M-Y H:i:s') }}</small> <br />
                                <small class="">{{ $topup->user->name }}</small>
                                 <br>
                            </p>
                            <hr>
                        </div>
                    </div>
                    <div class="row">
                        {{-- <div class="col-6"></div> --}}
                        <div class="col-12">
                            <table style="width:100%" border="0" cellspacing="0" cellpadding="0">
                                {{-- <thead>
                                    <tr>
                                        <th class="quantity">Q.</th>
                                        <th class="description">Description</th>
                                        <th class="price">$$</th>
                                    </tr>
                                </thead> --}}
                                <tbody>
                                    <tr>
                                        <td class="description">Nama:</td>
                                        <td class="description text-right">
                                            {{ $topup->client->name }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="description">No. Va:</td>
                                        <td class="description text-right">
                                            {{ $topup->client->vaNo }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="description">Saldo awal</td>
                                        <td class="description text-right">Rp.{{ number_format($topup->client->before_amount, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="description">Total Bayar</td>
                                        <td class="description text-right">Rp.{{ number_format($topup->topup_amount, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="description">Saldo</td>
                                        <td class="description text-right">Rp.{{ number_format($topup->client->amount, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            {{-- Saldo awal: <span class="float-right">Rp.{{ number_format($topup->client->before_amount, 2, ',', '.') }}</span> --}}
                            {{-- <br /> --}}
                            {{-- Total Bayar: <span class="float-right">Rp.{{ number_format($topup->total, 2, ',', '.') }}</span> --}}
                            {{-- <br /> --}}
                            {{-- Saldo: <span class="float-right">Rp.{{ number_format($topup->client->amount, 2, ',', '.') }}</span> --}}

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p class="centered">Thanks for your purchase!

        </p>
    </div>
    <button id="btnPrint" class="hidden-print">Print</button>
    <a href="{{ route('topups.index') }}"  class="btn btn-primary hidden-print">Back</a>
    <script type="text/javascript">
        const $btnPrint = document.querySelector("#btnPrint");
        $btnPrint.addEventListener("click", () => {
            window.print();
        });
    </script>
</body>

</html>
