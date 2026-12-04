<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessInfo;
use App\Support\MapEmbedUrl;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BusinessInfoController extends Controller
{
    public function edit()
    {
        // Get or create the business info (only one record)
        $businessInfo = BusinessInfo::first() ?? new BusinessInfo;

        return Inertia::render('Admin/Settings/BusinessInfoEdit', [
            'businessInfo' => $businessInfo,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'nullable|string|max:255',
            'owner_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'whatsapp_number' => 'nullable|string|max:20',
            'instagram' => 'nullable|url|max:500',
            'tiktok' => 'nullable|url|max:500',
            'facebook' => 'nullable|url|max:500',
            'owner_bank_name' => 'nullable|string|max:255',
            'owner_bank_account' => 'nullable|string|max:255',
            'location_link' => 'nullable|url',
            'map_embed_code' => [
                'nullable',
                'string',
                'max:10000',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (
                        is_string($value)
                        && trim($value) !== ''
                        && MapEmbedUrl::resolve($value) === null
                    ) {
                        $fail('Gunakan URL embed HTTPS dari Google Maps atau OpenStreetMap.');
                    }
                },
            ],
            'service' => 'nullable|string|max:500',
        ]);

        if (array_key_exists('map_embed_code', $validated)) {
            $validated['map_embed_code'] = MapEmbedUrl::resolve($validated['map_embed_code']);
        }

        // Get or create the business info (only one record)
        $businessInfo = BusinessInfo::firstOrCreate([]);
        $businessInfo->update($validated);

        return redirect()->route('admin.business-info.edit')->with('success', 'Informasi bisnis berhasil diperbarui');
    }
}
