<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    // List all users
    public function index()
    {
        $users = User::all();
        return view('Admin.User.index', compact('users'));
    }

    // Show create user form
    public function create()
    {
        return view('Admin.User.Create');
    }

    // Store new user 
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()]);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'user',
            'is_active' => true,
        ]);

        return response()->json(['status' => 200, 'msg' => 'User created successfully']);
    }
    // Show edit form
    public function edit($id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect('/Admin/Users')->with('error', 'User not found');
        }

        return view('Admin.User.Edit', compact('user'));
    }

    // Update user 
    public function update(Request $request)
    {
        $user = User::find($request->id);

        if (!$user) {
            return response()->json(['status' => 404, 'msg' => 'User not found']);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()]);
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role ?? 'user';

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return response()->json(['status' => 200, 'msg' => 'User updated successfully']);
    }


    // Delete user 
    public function delete(Request $request)
    {
        $userId = $request->id;
        $user = User::find($userId);

        if (!$user) {
            return response()->json(['status' => 404, 'msg' => 'User not found']);
        }

        $user->delete();
        return response()->json(['status' => 200, 'msg' => 'User deleted successfully']);
    }

    public function toggleStatus(Request $request)
    {
        $user = User::find($request->id);
        if (!$user) {
            return response()->json(['status' => 404, 'msg' => 'User not found']);
        }

        $user->is_active = $request->status;
        $user->save();

        $msg = $request->status ? 'User activated' : 'User deactivated';
        return response()->json(['status' => 200, 'msg' => $msg]);
    }
}
