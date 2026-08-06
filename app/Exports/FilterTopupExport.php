<?php

namespace App\Exports;

use App\Client;
use App\TopupApplication;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Sheet;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Exception;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class FilterTopupExport implements FromCollection, WithHeadings,
                                                 WithMapping,
                                                 WithColumnFormatting
{
    protected $sales;
    public function headings(): array
    {
        //Add the first row with the headers
        return [
            '# No',
            'Topup Amount',
            'Customer',
            'Created'

        ];
    }

    // Retrieve the data and passes them to map method
    public function collection()
    {

        if ( empty(request()->get('date')) && empty(request()->get('rfc')) ) {
            $reportTopup = TopupApplication::with('client')->latest()->get();
        }
        else if ( empty(request()->get('date')) && !empty(request()->get('rfc')) )
        {
            $reportTopup = TopupApplication::with('client')
                            ->where('rfc', request()->get('rfc'))
                            ->orderBy('created_at', 'desc')
                            ->get();
        }
        else if ( !empty(request()->get('date')) && empty(request()->get('rfc')) )
        {
            $date = $this->normalizeDateRange(request()->get('date'));
            $reportTopup = TopupApplication::with('client')
                            ->whereDate('created_at', '>=', $date[0])
                            ->whereDate('created_at', '<=', $date[1])
                            ->get();
        }
        else {
            $date = $this->normalizeDateRange(request()->get('date'));
            $reportTopup = TopupApplication::with('client')
                            ->where('rfc', request()->get('rfc'))
                            ->whereDate('created_at', '>=', $date[0])
                            ->whereDate('created_at', '<=', $date[1])
                            ->get();
        }

        // $date = explode(" - ", request()->get('date'));

        // $reportTopup = DB::table('topup_applications')
        //         ->join('clients', 'clients.rfc', '=', 'topup_applications.rfc')
        //         ->selectRaw('topup_applications.id, topup_applications.topup_amount, clients.name as name,  topup_applications.created_at')
        //         ->whereDate('topup_applications.created_at', '>=', $date[0])
        //         ->whereDate('topup_applications.created_at', '<=', $date[1])
        //         ->get();


        // dd($reportTopup);
        return $reportTopup;
        // return Sale::with('carts')->where('created', $lastSale->created)->get();
    }

    //Map the data inside the file
    public function map($topup): array
    {
        //Create the primary rows with the sale information
        $rows = [
            $topup->id,
            $topup->topup_amount,
            optional($topup->client)->name ?? $topup->rfc,
            $topup->created_at
            // [
            //     '',
            //     ''
            // ],
            // [
            //     '',
            //     'Product',
            //     'Price',
            //     'Qty'
            // ]
        ];

        // Go through the carts and retrieve the product information
        // foreach ($sale->carts as $cart) {
        //     foreach ($cart->products as $product) {
        //         $rows[] = [
        //             '',
        //             $product->name,
        //             $product->price,
        //             $cart->amount
        //         ];
        //     }
        // }

        // // Add a blank space
        // $rows[] = [
        //     '',
        //     '',
        //     '',
        //     ''
        // ];

        //Add new headers
        // $rows[] = [
        //     '# No',
        //     'Customer',
        //     'Total',
        //     'Date',

        // ];

        //Return the data
        return $rows;
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_CURRENCY_IDR_SIMPLE
        ];
    }

    private function normalizeDateRange($dateRange): array
    {
        [$startDate, $endDate] = array_pad(explode(' - ', $dateRange), 2, null);

        return [
            Carbon::parse(trim($startDate))->toDateString(),
            Carbon::parse(trim($endDate))->toDateString(),
        ];
    }


}
