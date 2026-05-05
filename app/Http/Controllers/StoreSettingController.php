<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateStoreSettingRequest;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StoreSettingController extends Controller
{
    public function edit(): View
    {
        return view('settings.edit', [
            'setting' => StoreSetting::current(),
            'timezones' => [
                'Asia/Jakarta',
                'Asia/Makassar',
                'Asia/Jayapura',
                'UTC',
            ],
        ]);
    }

    public function update(UpdateStoreSettingRequest $request): RedirectResponse
    {
        $setting = StoreSetting::current();
        $payload = $request->safe()->except('store_logo');

        if (! $setting->exists) {
            $setting = new StoreSetting();
        }

        if ($request->hasFile('store_logo')) {
            if ($setting->store_logo) {
                Storage::disk('public')->delete($setting->store_logo);
            }

            $payload['store_logo'] = $request->file('store_logo')->store('settings', 'public');
        }

        $setting->fill($payload);
        $setting->save();

        return back()->with('success', 'Pengaturan toko berhasil diperbarui.');
    }
}
