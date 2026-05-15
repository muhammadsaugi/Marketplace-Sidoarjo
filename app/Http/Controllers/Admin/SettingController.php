<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StoreSetting;

class SettingController extends Controller
{
    public function index()
    {
        // Profil toko, kontak, info pengiriman, konfigurasi Midtrans
        $setting = StoreSetting::first();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        // Buang _token dan _method agar tidak menyebabkan MassAssignmentException
        $data = $request->except(['_token', '_method']);

        $setting = StoreSetting::first();
        if ($setting) {
            $setting->update($data);
        } else {
            StoreSetting::create($data);
        }
        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
