<?php

namespace App\Http\Controllers;

use Auth;
use Hash;
use App\Cart;
use App\Sale;
use App\Client;
use App\Product;
use App\TopupApplication;
use App\Exports\SalesExport;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Exports\FilterSalesExport;
use App\Exports\FilterTopupExport;
use App\Http\Requests\SaleRequest;
use App\Http\Requests\TopupRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\PasswordRequest;

class SaleController extends Controller
{
    /*
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $sales = $this->salesReportQuery($request)
            ->paginate(10)
            ->appends($request->only('rfc', 'date'));

        $total = $this->salesReportQuery($request)->sum('total');
        $clients = Client::orderBy('name')->get();

        return view('sales.index', compact('sales', 'clients', 'total'));
    }

    public function reportTopupDaily(Request $request)
    {
        $topups = $this->topupReportQuery($request)
            ->paginate(15)
            ->appends($request->only('rfc', 'date'));

        $total = $this->topupReportQuery($request)->sum('topup_amount');
        $clients = Client::orderBy('name')->get();

        return view('sales.reporttopup', compact('clients', 'topups', 'total'));
    }

    public function financeReports(Request $request)
    {
        $clients = Client::orderBy('name')->get();
        $dateRange = $this->normalizeDateRange($request->get('date'));

        $salesQuery = $this->salesReportQuery($request);
        $topupQuery = $this->topupReportQuery($request);

        $salesDaily = (clone $salesQuery)
            ->reorder()
            ->selectRaw('DATE(created_at) as report_date, COUNT(*) as total_count, SUM(total) as total_amount')
            ->groupBy('report_date')
            ->orderBy('report_date', 'desc')
            ->get();

        $topupDaily = (clone $topupQuery)
            ->reorder()
            ->selectRaw('DATE(created_at) as report_date, COUNT(*) as total_count, SUM(topup_amount) as total_amount')
            ->groupBy('report_date')
            ->orderBy('report_date', 'desc')
            ->get();

        $balances = Client::orderBy('name')->paginate(15)->appends($request->only('rfc', 'date'));
        $ledger = collect();

        if ($request->filled('rfc')) {
            $saleLedger = Sale::with('client')
                ->where('rfc', $request->get('rfc'))
                ->when($dateRange, function ($query) use ($dateRange) {
                    $query->whereDate('created_at', '>=', $dateRange[0])
                        ->whereDate('created_at', '<=', $dateRange[1]);
                })
                ->get()
                ->map(function ($sale) {
                    return (object) [
                        'date' => $sale->created_at,
                        'type' => 'Debit Transaksi',
                        'description' => 'Pembayaran #' . $sale->sale_id,
                        'credit' => 0,
                        'debit' => $sale->total,
                    ];
                });

            $topupLedger = TopupApplication::with('client')
                ->where('rfc', $request->get('rfc'))
                ->when($dateRange, function ($query) use ($dateRange) {
                    $query->whereDate('created_at', '>=', $dateRange[0])
                        ->whereDate('created_at', '<=', $dateRange[1]);
                })
                ->get()
                ->map(function ($topup) {
                    return (object) [
                        'date' => $topup->created_at,
                        'type' => 'Kredit Topup',
                        'description' => 'Topup #' . $topup->id,
                        'credit' => $topup->topup_amount,
                        'debit' => 0,
                    ];
                });

            $ledger = $topupLedger->merge($saleLedger)->sortByDesc('date')->values();
        }

        return view('sales.finance', compact('clients', 'salesDaily', 'topupDaily', 'balances', 'ledger'));
    }

    /*
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //Get the clients information
        $clients = Client::orderBy('rfc', 'DESC')->get();
        //Get the products information
        $products = Product::orderBy('name', 'DESC')->get();
        //Total of sales today
        $totalSalesPerDay = 0;
        $salesToday = Sale::select('total')->where('created', date('Y-m-d'))
            ->get();

        foreach ($salesToday as $sale) {
            $totalSalesPerDay += $sale->total;
        }

        return view(
            'sales.create',
            compact('clients', 'products', 'totalSalesPerDay')
        );
    }

    /*
     * Store a newly created resource in storage.
     */
    public function store(SaleRequest $request)
    {
        $total = (float) $request->input('total');

        try {
            $sale = DB::transaction(function () use ($request, $total) {
                $client = Client::where('rfc', $request->input('rfc'))
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!Hash::check($request->input('password'), $client->password)) {
                    return [
                        'status' => 'invalid_pin',
                    ];
                }

                if ((float) $client->amount < $total) {
                    return [
                        'status' => 'insufficient_balance',
                    ];
                }

                $sale = Sale::create([
                    'total' => $total,
                    'rfc' => $client->rfc,
                    'id' => Auth::id(),
                    'created' => now()->toDateString(),
                    'status' => 'paid',
                    'created_by_id' => Auth::id(),
                ]);

                $client->before_amount = $client->amount;
                $client->amount = (float) $client->amount - $total;
                $client->save();

                return [
                    'status' => 'success',
                    'sale' => $sale,
                ];
            });
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'Transaksi gagal diproses. Silakan coba lagi.',
            ], 500);
        }

        if ($sale['status'] === 'invalid_pin') {
            return response()->json([
                'success' => false,
                'message' => 'PIN customer tidak sesuai.',
            ], 422);
        }

        if ($sale['status'] === 'insufficient_balance') {
            return response()->json([
                'success' => false,
                'message' => 'Saldo kartu tidak mencukupi.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'last_insert_id' => $sale['sale']->sale_id,
        ], 201);
    }

    /*
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        // dd($sale->sale_id);
        //Cart information
        $carts = Cart::where('sale_id', $sale->sale_id)->get();

        return view('sales.single', compact('sale', 'carts'));
    }

    public function ajaxReportReceipt(Sale $sale)
    {
        $carts = Cart::where('sale_id', $sale->sale_id)->get();

        return view('sales.reports.receipt', compact('sale', 'carts'));
    }

    public function konfirmasi($request)
    {
        $scanValue = trim(urldecode($request));
        $candidates = array_filter([$scanValue]);

        $path = parse_url($scanValue, PHP_URL_PATH);
        if ($path) {
            $candidates[] = basename($path);
        }

        $query = parse_url($scanValue, PHP_URL_QUERY);
        if ($query) {
            parse_str($query, $queryParams);
            foreach (['vaNo', 'rfc', 'card', 'id'] as $key) {
                if (!empty($queryParams[$key])) {
                    $candidates[] = trim($queryParams[$key]);
                }
            }
        }

        $candidates = array_values(array_unique(array_filter($candidates)));
        $cl = Client::whereIn('vaNo', $candidates)
            ->orWhereIn('rfc', $candidates)
            ->first();

        if (!$cl) {
            return response()->json([
                "status" => "gagal",
                "message" => "Nomor kartu / virtual account tidak ditemukan."
            ], 404);
        }

        return response()->json(
            [
                "status" => "sukses",
                "saldo" => $cl->amount,
                "rfc" => $cl->rfc,
                "vaNo" => $cl->vaNo,
                "phone" => $cl->phone
            ]
        );
        // dd ($carts);
    }

    public function inputpassword(PasswordRequest $request)
    {

        try {
            $client = Client::findOrFail($request->rfc);

            $password = $request->password;

            if (\Hash::check($password, $client->password)) {

                return response()->json(['status' => true, 'message' => 'password is correct']);
            } else {
                return response()->json(['status' => false, 'message' => 'password is incorrect']);
            }
        } catch (\Exception $e) {
            return back()->with('errors', 'Errors');
        }
    }


    /*
     * Returns a response with the file provided by SalesExport
     * */
    public function export()
    {
        if (Sale::all()->count() > 0) {
            return Excel::download(new FilterSalesExport(), 'sales.xlsx');
        }
        return back();
    }

    public function exportTopup()
    {
        if (TopupApplication::query()->exists()) {
            return Excel::download(new FilterTopupExport(), 'topup.xlsx');
        }

        return back();
    }

    public function exportPdf(Request $request)
    {
        $sales = $this->salesReportQuery($request)->get();
        $total = $sales->sum('total');

        return Pdf::loadView('reports.sales-pdf', compact('sales', 'total'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-transaksi.pdf');
    }

    public function exportTopupPdf(Request $request)
    {
        $topups = $this->topupReportQuery($request)->get();
        $total = $topups->sum('topup_amount');

        return Pdf::loadView('reports.topups-pdf', compact('topups', 'total'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-topup.pdf');
    }

    /*
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        try {
            $sale->delete();
        } catch (\Exception $e) {
            return back()->with('error', 'Error');
        }
        return back()->with('deleted', true);
    }

    private function salesReportQuery(Request $request)
    {
        $query = Sale::with(['client', 'user'])->latest();

        if ($request->filled('rfc')) {
            $query->where('rfc', $request->get('rfc'));
        }

        if ($dateRange = $this->normalizeDateRange($request->get('date'))) {
            $query->whereDate('created_at', '>=', $dateRange[0])
                ->whereDate('created_at', '<=', $dateRange[1]);
        }

        return $query;
    }

    private function topupReportQuery(Request $request)
    {
        $query = TopupApplication::with(['client', 'created_by'])->latest();

        if ($request->filled('rfc')) {
            $query->where('rfc', $request->get('rfc'));
        }

        if ($dateRange = $this->normalizeDateRange($request->get('date'))) {
            $query->whereDate('created_at', '>=', $dateRange[0])
                ->whereDate('created_at', '<=', $dateRange[1]);
        }

        return $query;
    }

    private function normalizeDateRange($dateRange)
    {
        if (empty($dateRange)) {
            return null;
        }

        [$startDate, $endDate] = array_pad(explode(' - ', $dateRange), 2, null);

        if (!$startDate || !$endDate) {
            return null;
        }

        try {
            return [
                Carbon::parse(trim($startDate))->toDateString(),
                Carbon::parse(trim($endDate))->toDateString(),
            ];
        } catch (\Throwable $exception) {
            return null;
        }
    }
}
