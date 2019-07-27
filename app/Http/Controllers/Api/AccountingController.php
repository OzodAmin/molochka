<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Model\Accounting;
use App\Model\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\Client;

class AccountingController extends Controller
{
    private $client;

    public function __construct()
    {
        $this->client = Client::find(1);
    }

    public function store(Request $request)
    {
        $userId = Auth::user()->id;

        $accounting = new Accounting();
        $accounting->user_id = $userId;
        $accounting->field_1 = $request->input('field_1');
        $accounting->field_2 = $request->input('field_2');
        $accounting->field_3 = $request->input('field_3');
        $accounting->field_4 = $request->input('field_4');
        $accounting->field_5 = $request->input('field_2') - $request->input('field_1') - $request->input('field_3') - $request->input('field_4');
        $accounting->save();

        return response()->json(Carbon::now()->format('d/m/Y'), 200);
    }

    public function isAccounting(){
        $userId = Auth::user()->id;
        $accounting = Accounting::whereDate('created_at', '=', Carbon::today()->toDateString())->where('user_id', $userId)->first();
        if (empty($accounting))
            return response()->json('', 404);
        else
            return response()->json(Carbon::parse($accounting->created_at)->format('d/m/Y'), 200);
    }

    public function isOrder(){
        $userId = Auth::user()->id;
        $date = Carbon::today()->toDateString();
        $order = Order::whereDate('created_at', '=', $date)->where('user_id', $userId)->first();
        if (empty($order))
            return response()->json('', 404);
        else
            return response()->json($order->total_price, 200);
    }
}
