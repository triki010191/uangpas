<?php

namespace App\Http\Controllers;

use Validator;
use Auth;
use App\Client;
use App\Http\Requests\AddTopupRequest;
use App\TopupApplication;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use yajra\Datatables\Datatables;
// use Datatables;


class TopupController extends Controller
{
    //
    public function index(Request $request)
    {

        $query = TopupApplication::with(['client', 'created_by'])
            ->when($request->filled('rfc'), function ($query) use ($request) {
                $query->where('rfc', $request->get('rfc'));
            });

        $sumAmount = (clone $query)->sum('topup_amount');
        $clients = Client::orderBy('name')->get();
        $topupapplications = $query->latest()
            ->paginate(10)
            ->appends($request->only('rfc'));

        return view('topups.index', compact('topupapplications', 'sumAmount', 'clients'));
    }

    public function ajaxReportReceipt($topupapplication)
    {
        // dd($topupapplication);
        $topup = TopupApplication::where('id', $topupapplication)->first();
        // dd($topup->client->before_amount);
        // dd($topup);

        return view('topups.reports.receipt', compact('topup'));
    }

    public function getNoVa(Request $request) {
        $search = $request->search;

        if($search == ''){
           $Clients = Client::orderby('vaNo','asc')->select('rfc','vaNo', 'name')->limit(5)->get();
        }else{
           $Clients = Client::orderby('vaNo','asc')->select('rfc','vaNo','name')->where('vaNo', 'like', '%' .$search . '%')->limit(5)->get();
        }

        // dd($Clients);

        $response = array();
        foreach($Clients as $client){
           $response[] = array(
                "id"=>$client->rfc,
                "text"=>$client->vaNo,
                "name"=>$client->name
           );
        }

        return response()->json($response);
     }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),  [
            'customerId' => ['required', 'exists:clients,rfc'],
            'topup' => ['required', 'integer', 'gt:500']
        ]);


        if($validator->passes()) {
            try {
                $client = DB::transaction(function () use ($request) {
                    $client = Client::where('rfc', $request->customerId)
                        ->lockForUpdate()
                        ->firstOrFail();

                    TopupApplication::create([
                        'topup_amount' => (int) $request->topup,
                        'rfc' => $client->rfc,
                        'created_by_id' => Auth::id(),
                    ]);

                    $client->before_amount = $client->amount;
                    $client->amount = (float) $client->amount + (int) $request->topup;
                    $client->save();

                    return $client;
                });
            } catch (\Throwable $exception) {
                report($exception);

                return response()->json([
                    'success' => false,
                    'message' => 'Topup gagal diproses. Silakan coba lagi.',
                ], 500);
            }

             return response()->json(['success'=> true, 'message'=> 'Topup Pelanggan ' . $client->name . ' berhasil']);
        }

        return response()->json(['error'=>$validator->errors()->all()]);



    }
}
