<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Lease;
use App\Models\Property;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if($user->role === 'admin'){
            $landlordCount = User::where('role','landlord')->count();
            $revenue = Lease::sum('rent'); // adjust field name if needed
            return view('profile.index', compact('user','landlordCount','revenue'));
        }

        if($user->role === 'landlord'){
            $propertiesCount = Property::where('landlord_id',$user->id)->count();
            $tenantsCount = Lease::whereIn('property_id', Property::where('landlord_id',$user->id)->pluck('id'))->count();
            $revenue = Lease::whereIn('property_id', Property::where('landlord_id',$user->id)->pluck('id'))->sum('rent');
            return view('profile.index', compact('user','propertiesCount','tenantsCount','revenue'));
        }

        if($user->role === 'tenant'){
            $lease = Lease::where('tenant_id', $user->id)->first();
            $property = $lease ? $lease->property : null;
            $landlord = $property ? $property->landlord : null;
            $daysLeft = $lease ? now()->diffInDays($lease->end_date, false) : null;
            return view('profile.index', compact('user','lease','property','landlord','daysLeft'));
        }
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password'=>'required|string|min:6|confirmed',
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success','Password updated successfully.');
    }
}
