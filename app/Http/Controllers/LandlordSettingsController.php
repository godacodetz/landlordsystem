<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandlordSettingsController extends Controller
{
    public function index()
    {
        // Show property-related settings
        return view('landlord.settings.index');
    }

    public function update(Request $request)
    {
        // Example property-level settings
        session(['default_rent' => $request->default_rent]);
        return back()->with('success','Landlord settings updated.');
    }
}
