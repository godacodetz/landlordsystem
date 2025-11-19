<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminSettingsController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.settings.index', compact('users'));
    }

    public function update(Request $request)
    {
        // Example global settings
        // Could be stored in DB or config file
        session(['app_name' => $request->app_name]);
        return back()->with('success','Settings updated successfully.');
    }
}
