<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Sheet;
use PhpOffice\PhpSpreadsheet\Exception;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Sale;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FilterSalesExport implements FromCollection, WithHeadings,
                                                 WithMapping,
                                                 WithColumnFormatting
{
    protected $sales;
    public function headings(): array
    {
        //Add the first row with the headers
        return [
            '# No',
            'Customer',
            'Total',
            'Date',

        ];
    }

    // Retrieve the data and passes them to map method
    public function collection()
    {

        //Retrive the last sale of the day
        // $lastSale = Sale::latest()->first();
        // Retrieve the information with the cart relation inside
        if ( empty(request()->get('date')) && empty(request()->get('rfc')) ) {
            $sales = Sale::with('client')->latest()->get();
        }
        else if ( empty(request()->get('date')) && !empty(request()->get('rfc')) )
        {
            $sales = Sale::with('client')->where('rfc', request()->get('rfc'))
                         ->orderBy('created_at', 'desc')
                         ->get();
        }
        else if ( !empty(request()->get('date')) && empty(request()->get('rfc')) )
        {
            $date = $this->normalizeDateRange(request()->get('date'));
            $sales = Sale::with('client')->whereDate('created_at', '>=', $date[0])
                         ->whereDate('created_at', '<=', $date[1])
                         ->orderBy('created_at', 'desc')
                         ->get();
        }
        else {
            $date = $this->normalizeDateRange(request()->get('date'));
            $sales = Sale::with('client')->where('rfc', request()->get('rfc'))
                        ->whereDate('created_at', '>=', $date[0])
                        ->whereDate('created_at', '<=', $date[1])
                        ->orderBy('created_at', 'desc')
                        ->get();
        }

        // dd($sales);

        // $sales = Sale::where('rfc', request()->get('rfc'))->get();
        return $sales;
        // return Sale::with('carts')->where('created', $lastSale->created)->get();
    }

    //Map the data inside the file
    public function map($sale): array
    {
        //Create the primary rows with the sale information
        $rows = [
            $sale->sale_id,
            optional($sale->client)->name ?? $sale->rfc,
            $sale->total,
            $sale->created_at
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
            'C' => NumberFormat::FORMAT_CURRENCY_IDR_SIMPLE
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
