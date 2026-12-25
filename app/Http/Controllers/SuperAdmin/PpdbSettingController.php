<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PpdbSettingController extends Controller
{
    public function index()
    {
        $settings = Setting::where('group', 'ppdb')->get()->pluck('value', 'key');
        return view('super-admin.ppdb-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'ppdb_hero_image' => 'nullable|image|max:5120',
            // Informasi Masuk RA
            'ppdb_jadwal_image' => 'nullable|image|max:5120',
            'ppdb_alur_image' => 'nullable|image|max:5120',
            'ppdb_kuota_image' => 'nullable|image|max:5120',
            'ppdb_reguler_image' => 'nullable|image|max:5120',
            'ppdb_yatim_image' => 'nullable|image|max:5120',
            'ppdb_kurang_mampu_image' => 'nullable|image|max:5120',
            'ppdb_prestasi_image' => 'nullable|image|max:5120',

            // Informasi Masuk KOBER
            'ppdb_kober_reguler_image' => 'nullable|image|max:5120',
            'ppdb_kober_yatim_image' => 'nullable|image|max:5120',
            'ppdb_kober_kurang_mampu_image' => 'nullable|image|max:5120',
        ]);

        foreach ($data as $key => $value) {
            if ($request->hasFile($key)) {
                $oldPath = Setting::getByKey($key);
                if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }

                $path = $request->file($key)->store('ppdb', 'public');
                Setting::set($key, $path, 'image', 'ppdb');
            }
        }

        return redirect()->back()->with('success', 'Foto halaman PPDB berhasil diperbarui.');
    }

    public function feeIndex()
    {
        $settings = Setting::where('group', 'ppdb')->get()->pluck('value', 'key');
        return view('super-admin.ppdb-fee-settings.index', compact('settings'));
    }

    public function feeUpdate(Request $request)
    {
        $data = $request->validate([
            'ppdb_dhuafa_discount' => 'required|integer|min:0|max:100',
        ], [
            'ppdb_dhuafa_discount.required' => 'Persentase diskon jalur Dhuafa wajib diisi.',
            'ppdb_dhuafa_discount.integer'  => 'Persentase diskon jalur Dhuafa harus berupa angka bulat.',
            'ppdb_dhuafa_discount.min'      => 'Persentase diskon tidak boleh kurang dari 0%.',
            'ppdb_dhuafa_discount.max'      => 'Persentase diskon tidak boleh lebih dari 100%.',
        ]);

        Setting::set('ppdb_dhuafa_discount', $data['ppdb_dhuafa_discount'], 'text', 'ppdb');

        return redirect()->back()->with('success', 'Persentase diskon jalur Dhuafa berhasil diperbarui.');
    }
}
