<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; // tunatumia table ya users kwa landlords
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class AdminConfigController extends Controller
{
        public function index()
    {
        $landlords = User::where('role', 'landlord')->get();
        return view('admin.config.index', compact('landlords'));
    }

    public function create()
    {
        return view('admin.config.partials.create_landlord');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'busness_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|min:6',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->busness_name = $request->busness_name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->location = $request->location;
        $user->status = $request->status ?? 'active';
        $user->role = 'landlord';
        $user->password = bcrypt($request->password);

        if($request->hasFile('busness_logo')){
            $path = $request->file('busness_logo')->store('logos', 'public');
            $user->busness_logo = $path;
        }

        $months = $request->input('subscription_months', 6);
        $user->subscription_ends_at = now()->addMonths($months);

        $user->save();

        return response()->json(['success' => 'Landlord created successfully!']);
    }

    public function edit($id)
    {
        $landlord = User::findOrFail($id);
        return view('admin.config.partials.edit_landlord', compact('landlord'));
    }

    public function update(Request $request, $id)
    {
        $landlord = User::findOrFail($id);
        $landlord->update($request->only('name', 'busness_name', 'email', 'phone', 'location', 'status'));
        return response()->json(['success' => 'Landlord updated successfully!']);
    }

    public function block($id)
    {
        $landlord = User::findOrFail($id);
        $landlord->status = $landlord->status === 'active' ? 'inactive' : 'active';
        $landlord->save();
        return response()->json(['success' => 'Landlord status changed.']);
    }

    public function restore($id)
    {
        $landlord = User::findOrFail($id);
        $landlord->status = 'active';
        $landlord->save();
        return response()->json(['success' => 'Landlord restored successfully.']);
    }
}
