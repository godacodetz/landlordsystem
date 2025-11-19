<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display settings list
     */
    public function index()
    {
        $user = Auth::user();

        // Admin = all system-wide + user-specific settings
        if ($user->hasRole('admin')) {
            $settings = Setting::orderBy('user_id')->get();
        } else {
            // Landlord / Tenant = own settings
            $settings = Setting::where('user_id', $user->id)->get();
        }

        return view('settings.index', compact('settings', 'user'));
    }

    /**
     * Show form to create / edit a setting
     */
    public function edit($id)
    {
        $setting = Setting::findOrFail($id);
        $user = Auth::user();

        // Role-based authorization
        if ($setting->user_id && $setting->user_id != $user->id && !$user->hasRole('admin')) {
            abort(403, "You cannot edit this setting");
        }

        return view('settings.edit', compact('setting'));
    }

    /**
     * Update a setting
     */
    public function update(Request $request, $id)
    {
        $setting = Setting::findOrFail($id);
        $user = Auth::user();

        if ($setting->user_id && $setting->user_id != $user->id && !$user->hasRole('admin')) {
            abort(403, "You cannot update this setting");
        }

        $request->validate([
            'value' => 'required'
        ]);

        $setting->update([
            'value' => $request->value
        ]);

        return redirect()->route('settings.index')->with('success', 'Setting updated successfully.');
    }
}
