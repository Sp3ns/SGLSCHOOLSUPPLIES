<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

/**
 * SettingsController - Manage store configuration.
 */
class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'store_name'    => Setting::getValue('store_name', 'SGL School Supplies'),
            'store_address' => Setting::getValue('store_address', ''),
            'store_phone'   => Setting::getValue('store_phone', ''),
            'tax_rate'      => Setting::getValue('tax_rate', '0'),
            'receipt_footer' => Setting::getValue('receipt_footer', 'Thank you for your purchase!'),
            'low_stock_threshold' => Setting::getValue('low_stock_threshold', '10'),
        ];

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_name'          => 'required|string|max:255',
            'store_address'       => 'nullable|string|max:500',
            'store_phone'         => 'nullable|string|max:50',
            'tax_rate'            => 'required|numeric|min:0|max:100',
            'receipt_footer'      => 'nullable|string|max:500',
            'low_stock_threshold' => 'required|integer|min:0',
        ]);

        foreach ($validated as $key => $value) {
            Setting::setValue($key, $value);
        }

        return redirect()->route('settings.index')
            ->with('success', 'Settings saved successfully!');
    }
}
