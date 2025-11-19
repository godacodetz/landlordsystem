<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function paymentGateways()
    {
        return view('admin.settings.payment');
    }

    public function updatePaymentGateways(Request $request)
    {
        // hapa unaweza save settings kwenye .env au settings table
        return back()->with('success', 'Payment gateways updated successfully.');
    }

    public function smsEmail()
    {
        return view('admin.settings.sms');
    }

    public function updateSmsEmail(Request $request)
    {
        return back()->with('success', 'SMS & Email settings updated.');
    }

    public function fileStorage()
    {
        return view('admin.settings.storage');
    }

    public function updateFileStorage(Request $request)
    {
        return back()->with('success', 'File storage settings updated.');
    }
}
