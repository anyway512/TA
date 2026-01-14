<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $limit = $request->get('limit', 10);

        $services = Service::where('name', 'like', '%' . $search . '%')
            ->paginate($limit);
        return view('masterdata.service.listservice', compact('services'));
    }

    public function store(Request $request)
    {
        try {
            $messages = [
                // 'name.required' => 'Please enter a service name.',
                // 'name.max' => 'The service name must not exceed 255 characters.',
                // 'description.max' => 'The description must not exceed 1000 characters.'
                
                'name.required' => 'Harap masukkan nama service.',
                'name.max' => 'Nama service tidak boleh lebih dari 255 karakter.',
                'description.max' => 'Description brand tidak boleh lebih dari 1000 karakter.'
            ];

            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:service,name',
                'price' => 'required|numeric|min:0',
                'code' => 'required|string|max:100',
                'description' => 'required|string',
            ], $messages);

            $service = Service::create(
                collect($request->all())
                    ->merge([
                        'name' => $validated['name'],
                        'price' => $validated['price'],
                        'code' => $validated['code'],
                        'description' => $validated['description'] ?? null,
                        'data_status' => '1',
                    ])
                    ->all()
            );

            return redirect()->back()
                // ->with('message', 'Service Created')
                ->with('message', 'Service berhasil dibuat')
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
        $service = Service::findOrFail($id);

        return response()->json([
            'service' => $service
        ]);
    }

    public function update(Request $request, $id)
    {
        try {
            $messages = [
                // 'name.required' => 'Please enter a product name.',
                // 'name.max' => 'The product name must not exceed 255 characters.',
                // 'description.max' => 'The description must not exceed 1000 characters.'
                
                'name.required' => 'Harap masukkan nama service.',
                'name.max' => 'Nama service tidak boleh lebih dari 255 karakter.',
                'description.max' => 'Description brand tidak boleh lebih dari 1000 karakter.'
            ];

            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:service,name',
                'price' => 'required|numeric|min:0',
                'code' => 'required|string|max:100',
                'description' => 'required|string',
            ], $messages);

            $service = Service::findOrFail($id);
            $service->update($request->all());

            return redirect()->back()
                // ->with('message', 'Service Updated')
                ->with('message', 'Service berhasil diedit')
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
        $service = Service::findOrFail($id);
        $name = $service->name;

        $service->update([
            'data_status' => '0',
        ]);

        return redirect()->back()
            // ->with('message', 'Service deactivated')
            ->with('message', 'Service ' . $name . ' dinonaktifkan')
            ->with('type', 'success')
            ->with('hash', '#active');
    }

    public function activate($id)
    {
        $service = Service::findOrFail($id);
        $name = $service->name;

        $service->update([
            'data_status' => '1',
        ]);

        return redirect()->back()
            // ->with('message', 'Service activated')
            ->with('message', 'Service ' . $name . ' berhasil diaktifkan')
            ->with('type', 'success')
            ->with('hash', '#inactive');
    }

    public function destroy($id)
    {
        try{
            $service = Service::findOrFail($id);
            $name = $service->name;
    
            $service->delete();
    
            return redirect()->back()
                // ->with('message', 'Service deleted')
                ->with('message', 'Service ' . $name . ' berhasil dihapus')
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