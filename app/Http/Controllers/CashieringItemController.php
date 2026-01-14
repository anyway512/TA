<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\CashieringItem;
use App\Models\Product;
use App\Models\Service;

class CashieringItemController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $cashieringId = $request->get('id');

        $cashieringItems = CashieringItem::with(['cashiering', 'product', 'service'])
            ->where('cashiering_id', $cashieringId)
            ->get();

        $products = Product::all(); 
        $services = Service::all(); 
        $no = session('no');

        return view('cashiering.detail.cashieringitem', compact('cashieringItems', 'no', 'products', 'cashieringId', 'services'));
    }
    
    public function store(Request $request)
    {
        $cashieringId = $request->input('cashieringId');
        $itemId = $request->input('item_id');
        $itemType = $request->input('item_type');

        $existingItem = CashieringItem::where('cashiering_id', $cashieringId)
            ->where('item_id', $itemId)
            ->where('item_type', $itemType)
            ->first();

        if ($existingItem) {
            return redirect()->back()
                ->with('message', 'Item sudah ada')
                ->with('type', 'warning');
        }

        // Proceed to store if not duplicate
        CashieringItem::create([
            'cashiering_id' => $cashieringId,
            'item_id' => $itemId,
            'item_type' => $itemType,
            'price' => $request->input('price'),
            'qty' => $request->input('qty'),
            'total_price' => $request->input('price') * $request->input('qty'),
        ]);

        return redirect()->back()
            ->with('message', 'Item added successfully.')
            ->with('type', 'success');
    }

    public function edit($id)
    {
        $itemId = request()->query('itemId');
        $itemType = request()->query('itemType');

        $item = CashieringItem::with(['product', 'service'])
            ->where('id', $id)
            ->where('item_id', $itemId)
            ->where('item_type', $itemType)
            ->firstOrFail();

        // Decide which name to show based on the item_type
        $name = $itemType === 'product'
            ? ($item->product->name ?? 'Unknown Product')
            : ($item->service->name ?? 'Unknown Service');

        return response()->json([
            'id' => $item->id,
            'name' => $name,
            'cashiering_id' => $item->cashiering_id,
            'item_id' => $item->item_id,
            'price' => $item->price,
            'qty' => $item->qty,
            'item_type' => $item->item_type,
        ]);
    }

    public function update(Request $request, $id)
    {
        $cashieringItem = CashieringItem::findOrFail($id);

        $cashieringItem->update([
            'cashiering_id' => $request->input('cashieringId'),
            'item_id' => $request->input('item_id'),
            'price' => $request->input('price'),
            'qty' => $request->input('qty'),
            'total_price' => $request->input('price') * $request->input('qty'),
        ]);
        
        return redirect()->back()->with('message', 'Product updated successfully!')->with('type', 'success');
    }

    public function destroy($id)
    {
        $cashering = CashieringItem::findOrFail($id);
        $cashering->delete();

        return redirect()->back()->with('message', 'Product deleted successfully!')->with('type', 'success');
    }
}