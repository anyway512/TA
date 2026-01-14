<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cashiering;
use App\Models\Purchasing;
use App\Models\Product;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function cashieringIndex(Request $request)
    {
        $search = $request->get('search', '');
        $limit = $request->get('limit', 10);
        $fromDate = $request->get('from_date');
        $toDate = $request->get('to_date');

        $query = Cashiering::query();

        if (!empty($search)) {
            $query->where('no', 'like', '%' . $search . '%');
        }

        $query->where('status', 'done');

        if (!empty($fromDate) && !empty($toDate)) {
            $query->whereBetween('date', [
                $fromDate . ' 00:00:00',
                $toDate . ' 23:59:59'
            ]);
        }

        $cashierings = $query->orderBy('date', 'desc')->paginate($limit);

        return view('report.cashiering', compact('cashierings'));
    }

    public function purchasingIndex(Request $request)
    {
        $search = $request->get('search', '');
        $limit = $request->get('limit', 10);
        $fromDate = $request->get('from_date');
        $toDate = $request->get('to_date');

        // Load sum of total_price from items relationship
        $query = Purchasing::withSum('items', 'total_price');

        if (!empty($search)) {
            $query->where('invoice_no', 'like', '%' . $search . '%'); // example field
        }

        $query->where('status', 'done'); // adjust as needed

        if (!empty($fromDate) && !empty($toDate)) {
            $query->whereBetween('date', [
                $fromDate . ' 00:00:00',
                $toDate . ' 23:59:59'
            ]);
        }

        $purchasings = $query->orderBy('date', 'desc')->paginate($limit);

        return view('report.purchasing', compact('purchasings'));
    }

    public function stockIndex(Request $request)
    {
        $products = Product::withSum('purchasingItems', 'qty')
        ->withSum('cashieringProductItems', 'qty')
        ->with('purchasingItems') // Required to calculate avg, min, max
        ->get()
        ->map(function ($product) {
            $purchasedQty = $product->purchasing_items_sum_qty ?? 0;
            $soldQty = $product->cashiering_product_items_sum_qty ?? 0;

            $totalQty = 0;
            $totalPrice = 0;
            $minPrice = 0;
            $maxPrice = 0;

            $priceQtyMap = [];

            foreach ($product->purchasingItems as $item) {
                $totalQty += $item->qty;
                $totalPrice += $item->total_price;

                // Group qty by unit price
                $unitPrice = $item->qty > 0 ? ($item->total_price / $item->qty) : 0;
                $unitPrice = round($unitPrice); // Optional: round to nearest integer

                if (!isset($priceQtyMap[$unitPrice])) {
                    $priceQtyMap[$unitPrice] = 0;
                }
                $priceQtyMap[$unitPrice] += $item->qty;
            }

            // Get min and max price
            if (!empty($priceQtyMap)) {
                $minPrice = min(array_keys($priceQtyMap));
                $maxPrice = max(array_keys($priceQtyMap));
            } else {
                $minPriceWithQty = $maxPriceWithQty = '-';
            }

            $product->stock = $purchasedQty - $soldQty;
            $product->avg_price = $totalQty > 0 ? $totalPrice / $totalQty : 0;
            $product->min_price_with_qty = $minPrice;
            $product->max_price_with_qty = $maxPrice;

            return $product;
        });

        return view('report.stock', compact('products'));
    }
}