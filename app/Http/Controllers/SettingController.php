<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'shop_name' => Setting::get('shop_name', 'WeBotApp Furniture Showroom'),
            'shop_tagline' => Setting::get('shop_tagline', 'Crafting Elegance for Indian Homes'),
            'shop_address' => Setting::get('shop_address', 'Plot 42-45, Ring Road Furniture Hub, Kirti Nagar'),
            'shop_city' => Setting::get('shop_city', 'New Delhi'),
            'shop_state' => Setting::get('shop_state', 'Delhi'),
            'shop_pincode' => Setting::get('shop_pincode', '110015'),
            'shop_phone' => Setting::get('shop_phone', '+91 98112 23344'),
            'shop_email' => Setting::get('shop_email', 'info@royalcomforts.in'),
            'shop_gstin' => Setting::get('shop_gstin', '07AAAAA1234A1Z8'),
            'invoice_prefix' => Setting::get('invoice_prefix', 'RCF-'),
            'invoice_footer' => Setting::get('invoice_footer', 'Thank you for shopping with us! Terms: 1 year warranty against manufacturing defects.'),
            'currency_symbol' => Setting::get('currency_symbol', '₹'),
            'currency_code' => Setting::get('currency_code', 'INR'),
            'default_gst_rate' => Setting::get('default_gst_rate', '18'),
            'default_delivery_charge' => Setting::get('default_delivery_charge', '500'),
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
