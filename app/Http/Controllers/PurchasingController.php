<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchasing;
use App\Models\User;
use Carbon\Carbon;

class PurchasingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $limit = $request->get('limit', 10);

        $purchasings = Purchasing::with('user')
            ->where('no', 'like', '%' . $search . '%')
            ->where('status', "draft")
            ->paginate($limit);

        return view('purchasing.main.purchasing', compact('purchasings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no' => 'required|string|max:255|unique:purchasing,no',
            'date' => 'required|date',
            'user_id' => 'required|exists:user,id',
        ]);

        $purchasings = Purchasing::create($validated);

        return view('purchasing.main.purchasing', compact('purchasings'));
    }

    public function edit($id)
    {
        $purchasing = Purchasing::with('user')->findOrFail($id);
        $user = User::all();
        $detail = true;

        session(['no' => $purchasing->no]);
        // return view('purchasing.detail.purchasingitem', compact('purchasing', 'user', 'detail'));
        return redirect()->route('purchasingitem.index', ['id' => $id]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'data_status' => 'required|in:0,1',
        ]);

        $purchasing = Purchasing::findOrFail($id);
        $purchasing->update($request->all());

        return redirect()->route('purchasing.index')->with('message', 'Purchasing Updated')->with('type', 'success');
    }

    public function destroy($id)
    {
        $purchasing = Purchasing::findOrFail($id);
        $purchasing->delete();

        return redirect()->back()->with('message', 'Purchasing deleted successfully!')->with('type', 'success');
    }

    public function addpurchasing()
    {
        $users = User::all();
        
        return view('purchasing.addpurchasing', compact('users'));
    }

    public function autoAdd()
    {
        $month = Carbon::now()->format('M');
        $day = Carbon::now()->format('d');
        $timestampInMilliseconds = Carbon::now()->timestamp * 1000;

        $no = $month . '-' . $day . $timestampInMilliseconds;

        $purchasing = Purchasing::create([
            'no' => $no,
            'date' => Carbon::now('Asia/Singapore'),
            'user_id' => 1,
            'status' => "draft",
        ]);

        session(['no' => $no]);

        // Redirect after creation
        // return redirect()->route('purchasingitem.index')->with('success', 'Purchasing created automatically!')->with('no', $no);
        return redirect()->route('purchasingitem.index', ['id' => $purchasing->id])->with('message', 'Purchasing created successfully!')->with('type', 'success');
    }

    public function changeStatus($id)
    {
        $purchasing = Purchasing::find($id);
        if (!$purchasing) {
            return redirect()->route('purchasing.index')->with('message', 'Purchasing Status Not Changed')->with('type', 'error');
        }

        $purchasing->status = "Done";
        $purchasing->save();

        return redirect()->route('purchasing.index')->with('message', 'Purchasing Status Completed')->with('type', 'success');
    }
}