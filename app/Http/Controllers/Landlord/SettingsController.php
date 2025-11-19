<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LandlordSetting;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:landlord']);
    }
  public function index()
{
    $settings = LandlordSetting::where('landlord_id', auth()->id())->first();
    return view('landlord.settings.index', compact('settings'));
}
    // Payment settings page
    public function payment()
    {
        $settings = LandlordSetting::where('landlord_id', auth()->id())->first();
        return view('landlord.settings.payment', compact('settings'));
    }

    // Save/update payment settings
    public function updatePaymentGateways(Request $request)
    {
        $request->validate([
            'default_gateway' => 'required|string|in:mpesa,paypal,stripe',
            'mpesa_key'       => 'nullable|string|max:255',
            'paypal_key'      => 'nullable|string|max:255',
            'stripe_key'      => 'nullable|string|max:255',
        ]);

        LandlordSetting::updateOrCreate(
            ['landlord_id' => auth()->id()],
            [
                'payment_gateway' => $request->default_gateway,
                'payment_config' => [
                    'mpesa_key'   => $request->mpesa_key,
                    'paypal_key'  => $request->paypal_key,
                    'stripe_key'  => $request->stripe_key,
                ],
            ]
        );

        return back()->with('success', 'Payment gateways updated successfully.');
    }

    // SMS/Email settings
    public function updateSmsEmail(Request $request)
    {   
        $request->validate([
            'sms_provider'   => 'nullable|string|max:255',
            'email_provider' => 'nullable|string|max:255',
          ]);

        LandlordSetting::updateOrCreate(
            ['landlord_id' => auth()->id()],
            [
                'sms_provider'   => $request->sms_provider,
                'sms_config'     => $request->sms_config ?? [],
                'email_provider' => $request->email_provider,
                'email_config'   => $request->email_config ?? [],
            ]
        );

        return back()->with('success', 'SMS & Email settings saved.');
    }

    // File storage settings
    public function updateStorage(Request $request)
    {
        LandlordSetting::updateOrCreate(
            ['landlord_id' => auth()->id()],
            [
                'storage_disk'   => $request->storage_disk,
                'storage_config' => $request->storage_config,
            ]
        );

        return back()->with('success', 'Storage settings saved.');
    }
}
