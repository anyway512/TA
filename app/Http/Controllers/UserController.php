<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $limit = $request->get('limit', 10);

        $users = User::where('name', 'like', '%' . $search . '%')
            ->paginate($limit);
        return view('system.user.listuser', compact('users'));
    }

    public function store(Request $request)
    {
        try {
            // Validate the incoming request
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:user,name',
                'email' => 'required|string|min:0',
                'password' => 'required|string|max:100',
                'role' => 'required|in:admin,kasir',
            ]);

            $users = User::create($validated);

            // Return success response
            return response()->json([
                'success' => true,
                'message' => 'User created successfully!',
                'users' => $users,
            ], 201); // HTTP 201 Created

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Catch validation errors and return them
            return response()->json([
                'success' => false,
                'message' => 'User already exist',
                'errors' => $e->errors(),
            ], 422); // HTTP 422 Unprocessable Entity

        } catch (\Exception $e) {
            // Catch any other exceptions and return a generic error
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred.',
                'error' => $e->getMessage(),
            ], 500); // HTTP 500 Internal Server Error
        }
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('system.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'data_status' => 'required|in:0,1',
        ]);

        $user = User::findOrFail($id);
        $user->update($request->all());

        return redirect()->route('user.index')->with('message', 'User Updated Successfully')->with('type', 'success');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('message', 'User deleted successfully!')->with('type', 'success');
    }
}