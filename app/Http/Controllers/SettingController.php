<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Setting;
use App\Support\CountryProfile;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'shop_name' => Setting::get('shop_name', config('branding.name')),
            'shop_tagline' => Setting::get('shop_tagline', config('branding.tagline')),
            'shop_address' => Setting::get('shop_address', CountryProfile::street()),
            'shop_city' => Setting::get('shop_city', CountryProfile::city()),
            'shop_state' => Setting::get('shop_state', CountryProfile::state()),
            'shop_pincode' => Setting::get('shop_pincode', CountryProfile::postalCode()),
            'shop_phone' => Setting::get('shop_phone', CountryProfile::phone()),
            'shop_email' => Setting::get('shop_email', CountryProfile::brandEmail()),
            'shop_gstin' => Setting::get('shop_gstin', CountryProfile::taxId()),
            'invoice_prefix' => Setting::get('invoice_prefix', 'INV-'),
            'invoice_footer' => Setting::get('invoice_footer', 'Thank you for shopping with us! Terms: 1 year warranty against manufacturing defects.'),
            'currency_symbol' => Setting::get('currency_symbol', CountryProfile::currencySymbol()),
            'currency_code' => Setting::get('currency_code', CountryProfile::currencyCode()),
            'default_gst_rate' => Setting::get('default_gst_rate', (string) CountryProfile::taxRate()),
            'default_delivery_charge' => Setting::get('default_delivery_charge', (string) CountryProfile::scaledAmount(500)),
            'receipt_format' => Setting::get('receipt_format', 'a4'),
        ];

        $auditLogs = AuditLog::with('user')->latest('id')->take(30)->get();

        return view('settings.index', compact('settings', 'auditLogs'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'shop_name' => 'required|string|max:255',
            'shop_tagline' => 'nullable|string|max:255',
            'shop_address' => 'required|string',
            'shop_city' => 'required|string|max:100',
            'shop_state' => 'required|string|max:100',
            'shop_pincode' => 'required|string|max:20',
            'shop_phone' => 'required|string|max:30',
            'shop_email' => 'required|email|max:255',
            'shop_gstin' => 'nullable|string|max:30',
            'invoice_prefix' => 'required|string|max:20',
            'invoice_footer' => 'nullable|string',
            'default_gst_rate' => 'required|numeric|min:0',
            'default_delivery_charge' => 'required|numeric|min:0',
            'receipt_format' => 'required|in:a4,thermal',
        ]);

        foreach ($validated as $key => $val) {
            Setting::set($key, $val, 'general');
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'settings_updated',
            'model_type' => 'Setting',
            'details' => ['shop_name' => $validated['shop_name']],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Business settings updated successfully.');
    }
}
