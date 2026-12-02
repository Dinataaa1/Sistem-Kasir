<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\StoreSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = StoreSetting::current();

        return view('settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_toko'    => 'required|string|max:120',
            'alamat_toko'  => 'nullable|string|max:255',
            'no_hp'        => 'nullable|string|max:30',
            'footer_struk' => 'nullable|string|max:255',
        ]);

        $setting = StoreSetting::current();
        $old = $setting->only(['nama_toko', 'alamat_toko', 'no_hp', 'footer_struk']);
        $setting->update($validated);

        ActivityLog::record(
            'UBAH_PENGATURAN',
            'Pengaturan',
            'Memperbarui profil & pengaturan struk toko',
            $old,
            $validated
        );

        return redirect()->route('settings.edit')
            ->with('success', 'Pengaturan toko berhasil disimpan.');
    }
}
