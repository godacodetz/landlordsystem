<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes; 
use Carbon\Carbon;


class UserController extends Controller
{
    // Display all users under this landlord
    public function index()
    {
        $landlord = Auth::user();
        
        // Check if landlord is active
        if ($landlord->status !== 'active') {
            return redirect()->back()->with('error', 'Your account is not active. Please contact Admin.');
        }

        $users = User::whereIn('role', ['cashier', 'manager'])
                ->where('code_id', $landlord->code_id)
                ->orderBy('name')
                ->paginate(10);

           $roles = ['cashier', 'manager'];  

                return view('landlord.users.index', compact('users', 'roles'));
        }

    // Show create user form
    public function create()
    {
        $landlord = Auth::user();

        if ($landlord->status !== 'active') {
            return redirect()->back()->with('error', 'Your account is not active. Please contact Admin.');
        }

        $roles = ['cashier', 'manager'];
        return view('landlord.users.create', compact('roles'));
    }

    // Store new user
    public function store(Request $request)
    {
        $landlord = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:15',
            'role' => 'required|in:cashier,manager',
            'password' => 'required|string|min:6|confirmed'
        ]);

        if ($landlord->status !== 'active') {
            return redirect()->back()->with('error', 'Your account is not active. Please contact Admin.');
        }

        $codeExpiresAt = $landlord->code_expires_at;
        if (!$codeExpiresAt || Carbon::now()->gt($codeExpiresAt)) {
            return redirect()->back()->with('error', 'Your code has expired. Cannot add new user.');
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'code_id' => $landlord->code_id,
            'code_expires_at' => $codeExpiresAt,
            'password' => Hash::make($request->password),
            'email_verified_at' => now(),
            'status' => 'active'
        ]);

        return redirect()->route('landlord.users.index')->with('success', 'User created successfully.');
    }
    // Show edit form
public function edit($id)
{
    $landlord = Auth::user();
    $user = User::where('code_id', $landlord->code_id)->findOrFail($id);

    if ($landlord->status !== 'active') {
        return redirect()->back()->with('error', 'Your account is not active. Please contact Admin.');
    }

    $roles = ['cashier', 'manager'];
    return view('landlord.users.edit', compact('user', 'roles'));
}

// Update user
public function update(Request $request, $id)
{
    $landlord = Auth::user();
    $user = User::where('code_id', $landlord->code_id)->findOrFail($id);

    if ($landlord->status !== 'active') {
        return redirect()->back()->with('error', 'Your account is not active. Please contact Admin.');
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,'.$user->id,
        'phone' => 'nullable|string|max:15',
        'role' => 'required|in:cashier,manager',
        'password' => 'nullable|string|min:6|confirmed'
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone;
    $user->role = $request->role;

    if ($request->password) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('landlord.users.index')->with('success', 'User updated successfully.');
}

// Delete user
// Delete user (soft delete)
public function destroy($id)
{
    $landlord = Auth::user();
    $user = User::where('code_id', $landlord->code_id)->findOrFail($id);

    if ($landlord->status !== 'active') {
        return redirect()->back()->with('error', 'Your account is not active. Please contact Admin.');
    }

    $user->delete(); // <-- soft delete
    return redirect()->route('landlord.users.index')->with('success', 'User deleted successfully. (Soft delete)');
}

// Show deleted users (optional)
public function trashed()
{
    $landlord = Auth::user();

    if ($landlord->status !== 'active') {
        return redirect()->back()->with('error', 'Your account is not active. Please contact Admin.');
    }

    $users = User::onlyTrashed()
                ->where('code_id', $landlord->code_id)
                ->orderBy('name')
                ->paginate(10);

    return view('landlord.users.trashed', compact('users'));
}

// Restore soft deleted user
public function restore($id)
{
    $landlord = Auth::user();
    $user = User::onlyTrashed()->where('code_id', $landlord->code_id)->findOrFail($id);

    if ($landlord->status !== 'active') {
        return redirect()->back()->with('error', 'Your account is not active. Please contact Admin.');
    }

    $user->restore();

    return redirect()->route('landlord.users.index')->with('success', 'User restored successfully.');
}

// Permanently delete user
public function forceDelete($id)
{
    $landlord = Auth::user();
    $user = User::onlyTrashed()->where('code_id', $landlord->code_id)->findOrFail($id);

    if ($landlord->status !== 'active') {
        return redirect()->back()->with('error', 'Your account is not active. Please contact Admin.');
    }

    $user->forceDelete();

    return redirect()->route('landlord.users.trashed')->with('success', 'User permanently deleted.');
}



}
