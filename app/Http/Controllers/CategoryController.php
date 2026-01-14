<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $limit = $request->get('limit', 10);

        $categories = Category::where('name', 'like', '%' . $search . '%')
            ->paginate($limit);
        return view('masterdata.category.listcategory', compact('categories'));
    }

    public function store(Request $request)
    {
        try {
            $dynName = $request->input('name');
            $messages = [
                // 'name.required' => 'Please enter a category name.',
                // 'name.unique' => $dynName . ' already exists.',
                // 'name.max' => 'The category name must not exceed 255 characters.',
                // 'description.max' => 'The description must not exceed 1000 characters.'
                
                'name.required' => 'Harap masukkan nama category.',
                'name.unique' => $dynName . ' sudah ada.',
                'name.max' => 'Nama category tidak boleh lebih dari 255 karakter.',
                'description.max' => 'Description category tidak boleh lebih dari 1000 karakter.'
            ];

            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:category,name',
                'description' => 'nullable|string|max:1000',
            ], $messages);

            $category = Category::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'data_status' => '1',
            ]);

            return redirect()->back()
                // ->with('message', 'Category created!')
                ->with('message', 'Category berhasil dibuat')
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
        $category = Category::findOrFail($id);

        return response()->json([
            'category' => $category
        ]);
    }

    public function update(Request $request, $id)
    {
        try{
            $dynName = $request->input('name');
            $messages = [
                // 'name.required' => 'Please enter a category name.',
                // 'name.unique' => $dynName . ' already exists.',
                // 'name.max' => 'The category name must not exceed 255 characters.',
                // 'description.max' => 'The description must not exceed 1000 characters.'
                
                'name.required' => 'Harap masukkan nama category.',
                'name.unique' => $dynName . ' sudah ada.',
                'name.max' => 'Nama category tidak boleh lebih dari 255 karakter.',
                'description.max' => 'Description category tidak boleh lebih dari 1000 karakter.'
            ];

            $validated = $request->validate([
                'name' => "required|string|max:255|unique:category,name,{$id}",
                'description' => 'nullable|string|max:1000',
            ], $messages);
    
            $category = Category::findOrFail($id);

            $category->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
            ]);

            return redirect()->back()
                // ->with('message', 'Category updated!')
                ->with('message', 'Category berhasil diedit')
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
        $category = Category::findOrFail($id);
        $name = $category->name;

        $category->update([
            'data_status' => '0',
        ]);

        return redirect()->back()
            // ->with('message', 'Category ' . $name . ' deactivated!')
            ->with('message', 'Category ' . $name . ' dinonaktifkan')
            ->with('type', 'success')
            ->with('hash', '#active');
    }

    public function activate($id)
    {
        $category = Category::findOrFail($id);
        $name = $category->name;

        $category->update([
            'data_status' => '1',
        ]);

        return redirect()->back()
            // ->with('message', 'Category ' . $name . ' activated!')
            ->with('message', 'Category ' . $name . ' berhasil diaktifkan')
            ->with('type', 'success')
            ->with('hash', '#inactive');
    }

    public function destroy($id)
    {
        try{
        $category = Category::findOrFail($id);
        $name = $category->name;

        if ($category->products()->exists()) {
            return redirect()->back()
                // ->with('message', 'Cannot delete the category ' . $category->name . ' because it is associated with one or more products.')
                    ->with('message', 'Tidak bisa menghapus category ' . $brand->name . '. Karena digunakan oleh produk.')
                ->with('type', 'error')
                ->with('hash', '#inactive');
        }
        $category->delete();

        return redirect()->back()
            // ->with('message', 'Category ' . $name . ' deleted!')
                ->with('message', 'Category ' . $name . ' berhasil dihapus')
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