<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\ActivityLogService;

class AppSettingController extends Controller
{
    public function edit()
    {
        $setting = AppSetting::first();

        if (!$setting) {
            $setting = AppSetting::create([
                'app_name' => 'Stockify',
                'logo' => null,
                'updated_at' => now(),
            ]);
        }

        return view('settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'required|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $setting = AppSetting::first();

        if (!$setting) {
            $setting = AppSetting::create([
                'app_name' => 'Stockify',
                'logo' => null,
                'updated_at' => now(),
            ]);
        }

        $logoPath = $setting->logo;

        if ($request->hasFile('logo')) {
            if ($logoPath && Storage::disk('public')->exists($logoPath)) {
                Storage::disk('public')->delete($logoPath);
            }

            $logoPath = $request->file('logo')->store('app_settings', 'public');
        }

        $setting->update([
            'app_name' => $request->app_name,
            'logo' => $logoPath,
            'updated_at' => now(),
        ]);

        if (class_exists(ActivityLogService::class)) {
            ActivityLogService::log(
                'Update Pengaturan Aplikasi',
                'Mengubah nama aplikasi menjadi: ' . $request->app_name
            );
        }

        return redirect()->route('settings.edit')
            ->with('success', 'Pengaturan aplikasi berhasil diupdate.');
    }
}