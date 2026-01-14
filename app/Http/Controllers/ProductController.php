<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $limit = $request->get('limit', 10);

        $products = Product::with(['category', 'brand'])
            ->where('name', 'like', '%' . $search . '%')
            ->paginate($limit);

        return view('masterdata.product.listproduct', compact('products'));
    }

    public function store(Request $request)
    {
        try{
            $messages = [
                // 'name.required' => 'Please enter a product name.',
                // 'name.max' => 'The product name must not exceed 255 characters.',
                // 'category_id.required' => 'Please choose a category.',
                // 'brand_id.required' => 'Please choose a brand.',
                // 'description.max' => 'The description must not exceed 1000 characters.'
                
                'name.required' => 'Harap masukkan nama product.',
                'name.max' => 'Nama product tidak boleh lebih dari 255 karakter.',
                'category_id.required' => 'Harap pilih kategori.',
                'brand_id.required' => 'Harap pilih brand.',
                'description.max' => 'Description brand tidak boleh lebih dari 1000 karakter.'
            ];

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'category_id' => 'required',
                'brand_id' => 'required',
                'description' => 'nullable|string|max:1000',
            ], $messages);

            $product = Product::create(
                collect($request->all())
                    ->merge([
                        'name' => $validated['name'],
                        'category_id' => $validated['category_id'],
                        'brand_id' => $validated['brand_id'],
                        'description' => $validated['description'] ?? null,
                        'data_status' => '1',
                    ])
                    ->all()
            );
    
            return redirect()->back()
                // ->with('message', 'Product Created')
                ->with('message', 'Product berhasil dibuat')
                ->with('type', 'success');

        } catch (\Illuminate\Validation\ValidationException $e) {
            $errors = $e->errors();

            $firstErrorMessage = collect($errors)->flatten()->first();

            return redirect()->back()
                ->with('message', $firstErrorMessage)
                ->with('type', 'error');
        } catch (\Exception $e) {
            return redirect()->back()
            // ->with('message', 'Something went wrong: ' . $e->getMessage())
            ->with('message', 'Ada yang salah. Hubungi support sistem')
            ->with('type', 'error');
        }
    }

    public function add()
    {
        $categories = Category::all();
        $brands = Brand::all();

        return response()->json([
            'categories' => $categories,
            'brands' => $brands
        ]);
    }

    public function edit($id)
    {
        $product = Product::with(['category', 'brand'])->findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();

        return response()->json([
            'product' => $product,
            'categories' => $categories,
            'brands' => $brands
        ]);
    }

    public function update(Request $request, $id)
    {
        try{
            $messages = [
                // 'name.required' => 'Please enter a product name.',
                // 'name.max' => 'The product name must not exceed 255 characters.',
                // 'category_id.required' => 'Please choose a category.',
                // 'brand_id.required' => 'Please choose a brand.',
                // 'description.max' => 'The description must not exceed 1000 characters.'
                
                'name.required' => 'Harap masukkan nama product.',
                'name.max' => 'Nama product tidak boleh lebih dari 255 karakter.',
                'category_id.required' => 'Harap pilih kategori.',
                'brand_id.required' => 'Harap pilih brand.',
                'description.max' => 'Description brand tidak boleh lebih dari 1000 karakter.'
            ];

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'category_id' => 'required',
                'brand_id' => 'required',
                'description' => 'nullable|string|max:1000',
            ], $messages);

            $product = Product::findOrFail($id);
            $product->update($request->all());
    
            return redirect()->back()
                // ->with('message', 'Product Updated')
                ->with('message', 'Product berhasil diedit')
                ->with('type', 'success');

        } catch (\Illuminate\Validation\ValidationException $e) {
            $errors = $e->errors();

            $firstErrorMessage = collect($errors)->flatten()->first();

            return redirect()->back()
                ->with('message', $firstErrorMessage)
                ->with('type', 'error');
        } catch (\Exception $e) {
            return redirect()->back()
            // ->with('message', 'Something went wrong: ' . $e->getMessage())
            ->with('message', 'Ada yang salah. Hubungi support sistem')
            ->with('type', 'error');
        }
    }
    
    public function deactivate($id)
    {
        $product = Product::findOrFail($id);
        $name = $product->name;

        $product->update([
            'data_status' => '0',
        ]);

        return redirect()->back()
            // ->with('message', 'Product deactivated!')
            ->with('message', 'Product ' . $name . ' dinonaktifkan')
            ->with('type', 'success')
            ->with('hash', '#active');
    }

    public function activate($id)
    {
        $product = Product::findOrFail($id);
        $name = $product->name;

        $product->update([
            'data_status' => '1',
        ]);

        return redirect()->back()
            // ->with('message', 'Product activated!')
            ->with('message', 'Product ' . $name . ' berhasil diaktifkan')
            ->with('type', 'success')
            ->with('hash', '#inactive');
    }

    public function destroy($id)
    {
        try{
            $product = Product::findOrFail($id);
            $name = $product->name;
    
            $product->delete();
    
            return redirect()->back()
                // ->with('message', 'Product deleted!')
                ->with('message', 'Product ' . $name . ' berhasil dihapus')
                ->with('type', 'success')
                ->with('hash', '#inactive');
        }catch (\Exception $e) {
            return redirect()->back()
            // ->with('message', 'Something went wrong: ' . $e->getMessage())
            ->with('message', 'Ada yang salah. Hubungi support sistem')
            ->with('type', 'error')
            ->with('hash', '#inactive');
        }
    }
}