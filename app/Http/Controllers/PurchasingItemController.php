<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\PurchasingItem;
use App\Models\Product;

class PurchasingItemController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $purchasingId = $request->get('id');

        // Retrieve all purchasing items without pagination
        $purchasingitems = PurchasingItem::with(['purchasing', 'product'])
            ->where('purchasing_id', $purchasingId)
            ->get();

        $products = Product::all(); 
        $no = session('no');

        return view('purchasing.detail.purchasingitem', compact('purchasingitems', 'no', 'products', 'purchasingId'));
    }

    public function store(Request $request)
    {
        $purchasingId = $request->input('purchasingId');

        try {
            $validated = $request->validate([
                'product_id' => [
                    'required',
                    'integer',
                    Rule::unique('purchasing_item', 'product_id')->where(function ($query) use ($purchasingId) {
                        return $query->where('purchasing_id', $purchasingId);
                    }),
                ],
                'qty' => 'required|integer|min:1',
            ], [
                'product_id.unique' => 'Product already inserted. Please edit those instead',
                'qty.min' => 'Quantity must be at least 1',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->with('message', 'Ada Salah')->with('type', 'error');
        }

        PurchasingItem::create([
            'purchasing_id' => $purchasingId,
            'product_id' => $request->input('product_id'),
            'price' => $request->input('price'),
            'qty' => $request->input('qty'),
            'total_price' => $request->input('price') * $request->input('qty'),
        ]);

        return redirect()->back()->with('message', 'Product Added Succesfullly')->with('type', 'success');
    }

    public function edit($id)
    {
        $productId = request()->query('productId');
        $item = PurchasingItem::with('product')
        ->where('id', $id)
        ->where('product_id', $productId)
        ->firstOrFail();

        if (!$item) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        return response()->json([
            'id' => $item->id,
            'product_name' => $item->product->name,
            'purchasing_id' => $item->purchasing_id,
            'product_id' => $item->product_id,
            'price' => $item->price,
            'qty' => $item->qty,
        ]);
    }

    public function update(Request $request, $id)
    {
        $purchasingItem = PurchasingItem::findOrFail($id);
        

        $purchasingItem->update([
            'purchasing_id' => $request->input('purchasingId'),
            'product_id' => $request->input('product_id'),
            'price' => $request->input('price'),
            'qty' => $request->input('qty'),
            'total_price' => $request->input('price') * $request->input('qty'),
        ]);
        
        return redirect()->back()->with('message', 'Product updated successfully!')->with('type', 'success');
    }

    public function destroy($id)
    {
        $purchasingItem = PurchasingItem::findOrFail($id);
        $purchasingItem->delete();

        return redirect()->back()->with('message', 'Product deleted successfully!')->with('type', 'success');
    }
}