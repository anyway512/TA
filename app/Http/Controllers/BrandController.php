<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $limit = $request->get('limit', 10);

        $brands = Brand::where('name', 'like', '%' . $search . '%')
            ->paginate($limit);
        return view('masterdata.brand.listbrand', compact('brands'));
    }

    public function store(Request $request)
    {
        try {
            $dynName = $request->input('name');
            $messages = [
                // 'name.required' => 'Please enter a brand name.',
                // 'name.unique' => $dynName . ' already exists.',
                // 'name.max' => 'The brand name must not exceed 255 characters.',
                // 'description.max' => 'The description must not exceed 1000 characters.'
                
                'name.required' => 'Harap masukkan nama brand.',
                'name.unique' => $dynName . ' sudah ada.',
                'name.max' => 'Nama brand tidak boleh lebih dari 255 karakter.',
                'description.max' => 'Description brand tidak boleh lebih dari 1000 karakter.'
            ];

            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:brands,name',
                'description' => 'nullable|string|max:1000',
            ], $messages);

            $brand = Brand::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'data_status' => '1',
            ]);

            return redirect()->back()
                // ->with('message', 'Brand berhasil')
                ->with('message', 'Brand berhasil dibuat')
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

    public function edit($id)
    {
        $brands = Brand::findOrFail($id);

        return response()->json([
            'brands' => $brands
        ]);
    }

    public function update(Request $request, $id)
    {
        try {
            $dynName = $request->input('name');
            $messages = [
                // 'name.required' => 'Please enter a brand name.',
                // 'name.unique' => $dynName . ' already exists.',
                // 'name.max' => 'The brand name must not exceed 255 characters.',
                // 'description.max' => 'The description must not exceed 1000 characters.',
                
                'name.required' => 'Harap masukkan nama brand.',
                'name.unique' => $dynName . ' sudah ada.',
                'name.max' => 'Nama brand tidak boleh lebih dari 255 karakter.',
                'description.max' => 'Description brand tidak boleh lebih dari 1000 karakter.'
            ];

            $validated = $request->validate([
                'name' => "required|string|max:255|unique:brands,name,{$id}",
                'description' => 'nullable|string|max:1000',
            ], $messages);

            $brand = Brand::findOrFail($id);

            $brand->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
            ]);

            return redirect()->route('brands.index')
                // ->with('message', 'Brand updated')
                ->with('message', 'Brand berhasil diedit')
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
        $brand = Brand::findOrFail($id);
        $name = $brand->name;

        $brand->update([
            'data_status' => '0',
        ]);

        return redirect()->back()
            // ->with('message', 'Brand ' . $name . ' deactivated')
            ->with('message', 'Brand ' . $name . ' dinonaktifkan')
            ->with('type', 'success')
            ->with('hash', '#active');
    }

    public function activate($id)
    {
        $brand = Brand::findOrFail($id);
        $name = $brand->name;

        $brand->update([
            'data_status' => '1',
        ]);
        
        return redirect()->back()
            // ->with('message', 'Brand ' . $name . ' activated')
            ->with('message', 'Brand ' . $name . ' berhasil diaktifkan')
            ->with('type', 'success')
            ->with('hash', '#inactive');
        
    }

    public function destroy($id)
    {
        try{
            $brand = Brand::findOrFail($id);
            $name = $brand->name;
    
            if ($brand->products()->exists()) {
                return redirect()->back()
                    // ->with('message', 'Cannot delete the brand ' . $brand->name . ' because it is associated with one or more products.')
                    ->with('message', 'Tidak bisa menghapus brand ' . $brand->name . '. Karena digunakan oleh produk.')
                    ->with('type', 'error')
                    ->with('hash', '#inactive');
            }
    
            $brand->delete();
    
            return redirect()->back()
                // ->with('message', 'Brand ' . $name . ' deleted')
                ->with('message', 'Brand ' . $name . ' berhasil dihapus')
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