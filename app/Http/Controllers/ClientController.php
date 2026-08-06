<?php

namespace App\Http\Controllers;

use Auth;
use App\Client;
use App\TopupApplication;
use Illuminate\Http\Request;
use App\Http\Requests\TopupRequest;
use App\Http\Requests\ClientRequest;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\PasswordRequest;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ClientUpdateRequest;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
// use Flash;

class ClientController extends Controller
{
    /*
     * Display a listing of the resource.
     */
    public function index(Request  $request)
    {

        $sumTopUp = Client::whereNull('deleted_at')->sum('amount');
        $clients = Client::query()
            ->when($request->filled('rfc'), function ($query) use ($request) {
                $query->where('rfc', $request->get('rfc'));
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->get('q');
                $query->where(function ($query) use ($keyword) {
                    $query->where('name', 'like', '%' . $keyword . '%')
                        ->orWhere('email', 'like', '%' . $keyword . '%')
                        ->orWhere('phone', 'like', '%' . $keyword . '%')
                        ->orWhere('vaNo', 'like', '%' . $keyword . '%')
                        ->orWhere('rfc', 'like', '%' . $keyword . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->appends($request->only(['rfc', 'q']));


        return view('clients.index', compact('clients', 'sumTopUp'));
    }

    public function ajaxSearchClient(Request $request)
    {
        $clients = Client::all();
        $data = [];
        // dd($client);
        foreach ($clients as $client) {
            $data[] = array(
                "name" => $client->name,
                "rfc" => $client->rfc
            );
        }

        // dd($data);

        // return view('clients.showqrcode', compact('client'));
        return response()->json(
            [
                "status" => "success",
                // "saldo" => $cl->amount,
                "data" => $data,
                "record_count" => sizeof($clients)
            ]
        );
    }

    /*
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $maxId = Client::max('id');
        return view('clients.create', compact('maxId'));
    }

    /*
     * Store a newly created resource in storage.
     */
    public function store(ClientRequest $request)
    {

        // $findMaxId = Client::max('id');

        // if ( $findMaxId )
        // {
        try {
            Client::create($request->all());
        } catch (QueryException $exception) {
            // dd($exception->errorInfo);
            $error_code = $exception->errorInfo[1];
            if ($error_code == 1062) {
                // dd($exception->errorInfo[2]);
                // return 'houston, we have a duplicate entry problem';
                return back()->with('err', $exception->errorInfo[2]);
            }
        }
        // }

        return back()->with('created', true);
    }

    public function showqrcode($rfc)
    {

        $client = Client::findOrFail($rfc);

        // dd($client->qrcode_path);

        if ($client->qrcode_path) {
            // return view('clients.showqrcode', compact('client'));
            return response()->json(
                [
                    "status" => "sukses",
                    // "saldo" => $cl->amount,
                    "qrcode_path" => $client->qrcode_path
                ]
            );
        }

        return response()->json(
            [
                "status" => "failed"
            ]
        );

        // $data = Data::findOrFail($id);

    }

    public function topup($request)
    {
        // dd($request);
        $client = Client::where('rfc', $request)->first();
        return view('clients.topup', compact('client'));
    }

    public function editPin(Request $request)
    {
        // dd($request);
        $client = Client::where('rfc', $request->get('rfc'))->first();
        return view('clients.editPin', compact('client'));
    }

    public function storePin(Request $request)
    {
        $validated = $request->validate([
            "password" => "required|numeric|min:6"

        ]);
        if ($validated) {
            $client = Client::where('rfc', request()->get('rfc'))->first();
            // dd($client);
            // if(is_null($client->password)) {
            $client->password = Hash::make($request->password);
            $client->update();
            // }
            // else {
            //     $client = new Client([
            //         'password' =>  Hash::make($request->password),
            //     ]);
            //     $client->save();
            // }
        }
        // TopupApplication::create($request->all());

        // $client = Client::updateOrCreate(
        //     ['password' =>  Hash::make($request->password)]
        // );



        return back()->with('created', true);
    }


    public function storeTopup(TopupRequest $request)
    {
        // dd($request);
        // TopupApplication::create($request->all());
        $topupapplication = new Topupapplication;
        $topupapplication->topup_amount = $request->topup;
        $topupapplication->created_by_id = Auth::user()->id;
        $topupapplication->rfc = $request->rfc;
        $topupapplication->save();

        if ($topupapplication) {
            $client =  Client::findOrFail($request->rfc);
            $client->amount = $client->amount + $request->topup;
            $client->save();
        }

        return back()->with('created', true);
    }
    // generate qr code
    public function generate($rfc)
    {
        $qrcode = Client::findOrFail($rfc);

        if (!$qrcode->vaNo) {
            return redirect()->route('clients.index')->with('error', 'Nomor VA customer belum tersedia.');
        }

        $newQrcode = QrCode::format('png')
            ->size(150)
            ->generate($qrcode->vaNo);

        $output_file = 'qrcode/img-' . time() . '.png';
        Storage::disk('public')->put($output_file, $newQrcode);

        Client::where('rfc', $qrcode->rfc)
            ->update([
                'qrcode_path' => $output_file
            ]);

        return redirect()->route('clients.index')->with('generate', true);
    }

    public function card($rfc)
    {
        $client = Client::findOrFail($rfc);

        if (!$client->vaNo) {
            return redirect()->route('clients.index')->with('error', 'Nomor VA customer belum tersedia.');
        }

        $qrCode = QrCode::format('svg')
            ->size(300)
            ->margin(1)
            ->generate($client->vaNo);

        return view('clients.card', compact('client', 'qrCode'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function show(Client $client)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    /*
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function update(ClientUpdateRequest $request, Client $client)
    {
        // dd($request);
        $client->update($request->all());

        return redirect()->route('clients.index')->with('updated', true);
    }

    /*
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        // dd( $client->sales()->count() );
        if ($client->sales()->count()) {
            return back()->with('message', true);
        }
        $client->delete();
        return back()->with('deleted', true);
    }
}
