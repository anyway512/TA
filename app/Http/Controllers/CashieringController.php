<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cashiering;
use App\Models\User;
use Carbon\Carbon;

class CashieringController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $limit = $request->get('limit', 10);

        $cashierings = Cashiering::with('user')
            ->where('no', 'like', '%' . $search . '%')
            ->where('status', "draft")
            // ->whereDate('date', Carbon::today()) Untuk liatin hari ini saja
            ->paginate($limit);

        return view('cashiering.main.cashiering', compact('cashierings'));
    }

    public function autoAdd()
    {
        $month = Carbon::now()->format('M');
        $day = Carbon::now()->format('d');
        $timestampInMilliseconds = Carbon::now()->timestamp * 1000;

        $no = 'TR-' . $month . '-' . $day . $timestampInMilliseconds;

        $cashiering = Cashiering::create([
            'no' => $no,
            'date' => Carbon::now('Asia/Singapore'),
            'user_id' => 1,
            'status' => "draft",
        ]);

        session(['no' => $no]);

        // return redirect()->back()->with('message', 'Transaction created successfully!')->with('type', 'success');
        return redirect()->route('cashieringitem.index', ['id' => $cashiering->id])->with('success', 'Cashiering created automatically!');
    }

    public function edit($id)
    {
        $cashiering = Cashiering::with('user')->findOrFail($id);
        $user = User::all();
        $detail = true;

        session(['no' => $cashiering->no]);
        // return view('purchasing.detail.purchasingitem', compact('purchasing', 'user', 'detail'));
        return redirect()->route('cashieringitem.index', ['id' => $id]);
    }

    public function payment(Request $request, $id)
    {
        $cashiering = Cashiering::find($id);
        if (!$cashiering) {
            return redirect()->route('cashiering.index')->with('message', 'Purchasing Status Not Changed')->with('type', 'error');
        }

        $paidAmount = $request->input('paid');
        
        $cashiering->status = "Done";
        $cashiering->transaction_price = $paidAmount;
        $cashiering->save();

        return redirect()->route('cashiering.index')->with('message', 'Purchasing Status Completed')->with('type', 'success');
    }
}