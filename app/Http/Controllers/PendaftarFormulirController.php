<?php

namespace App\Http\Controllers;

use App\Models\PpdbApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PendaftarFormulirController extends Controller
{
    /**
     * Tampilkan halaman status dan formulir pendaftaran murid baru di panel dashboard
     */
    public function show()
    {
        $user = Auth::user();
        $application = PpdbApplication::where('user_id', $user->id)->latest()->first();

        // Jika belum ada aplikasi dengan user_id, cari berdasarkan email pendaftar
        if (!$application && $user->email) {
            $application = PpdbApplication::where('email', $user->email)->latest()->first();
            if ($application && !$application->user_id) {
                $application->user_id = $user->id;
                $application->save();
            }
        }

        return view('pendaftar.formulir', compact('user', 'application'));
    }

    /**
     * Update data formulir pendaftaran murid baru
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $application = PpdbApplication::where('user_id', $user->id)->latest()->first();

        if (!$application && $user->email) {
            $application = PpdbApplication::where('email', $user->email)->latest()->first();
        }

        if (!$application) {
            return redirect()->route('pendaftar.formulir.show')
                ->with('error', 'Data formulir pendaftaran belum ditemukan. Silakan isi pendaftaran terlebih dahulu.');
        }

        // Jangan perbolehkan edit jika sudah disetujui / diterima (approved)
        if ($application->status === 'approved') {
            return redirect()->route('pendaftar.formulir.show')
                ->with('error', 'Formulir yang sudah disetujui (DITERIMA) tidak dapat diubah kembali. Hubungi pihak sekolah jika perlu perubahan.');
        }

        $validated = $request->validate([
            'full_name'        => 'required|string|max:255',
            'parent_name'      => 'required|string|max:255',
            'phone'            => 'required|string|max:20',
            'nisn'             => 'nullable|string|max:30',
            'jalur_pendaftaran'=> 'required|string|in:reguler,yatim,kurang_mampu',
            'pernah_paud'      => 'required|in:0,1',
            'foto_kk'          => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:5120',
            'foto_akta'        => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:5120',
            'foto_rapot_paud'  => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:5120',
            'surat_kematian'   => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:5120',
            'foto_desil'       => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:5120',
            'bukti_transfer'   => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:5120',
        ], [
            'full_name.required'   => 'Nama calon murid wajib diisi.',
            'parent_name.required' => 'Nama orang tua / wali wajib diisi.',
            'phone.required'       => 'Nomor WhatsApp / HP wajib diisi.',
            'pernah_paud.required' => 'Pilih riwayat pendidikan PAUD.',
        ]);

        $jalur = $request->jalur_pendaftaran;
        $jenjang = $application->jenjang ?? $user->target_jenjang ?? 'ra';

        // Validasi kelengkapan berkas jika belum ada dan jalur mensyaratkan
        if ($jalur === 'yatim' && !$application->surat_kematian && !$request->hasFile('surat_kematian')) {
            return back()->withErrors(['surat_kematian' => 'Surat kematian orang tua wajib diunggah untuk jalur Anak Yatim / Piatu.'])->withInput();
        }

        if ($jalur === 'kurang_mampu' && !$application->foto_desil && !$request->hasFile('foto_desil')) {
            return back()->withErrors(['foto_desil' => 'Foto bukti Desil 1-4 / SKTM wajib diunggah untuk jalur Dhuafa.'])->withInput();
        }

        if ($request->pernah_paud == '1' && !$application->foto_rapot_paud && !$request->hasFile('foto_rapot_paud')) {
            return back()->withErrors(['foto_rapot_paud' => 'Foto rapot / ijazah PAUD wajib diunggah jika pernah PAUD.'])->withInput();
        }

        // Hitung nominal biaya (persentase diskon Dhuafa dapat diatur admin)
        $nominal = \App\Support\PpdbPricing::nominal($jalur, $jenjang);

        // Upload berkas baru jika pendaftar mengganti file
        if ($request->hasFile('foto_kk')) {
            if ($application->foto_kk && Storage::disk('public')->exists($application->foto_kk)) {
                Storage::disk('public')->delete($application->foto_kk);
            }
            $application->foto_kk = $request->file('foto_kk')->store('ppdb/kk', 'public');
        }

        if ($request->hasFile('foto_akta')) {
            if ($application->foto_akta && Storage::disk('public')->exists($application->foto_akta)) {
                Storage::disk('public')->delete($application->foto_akta);
            }
            $application->foto_akta = $request->file('foto_akta')->store('ppdb/akta', 'public');
        }

        if ($request->hasFile('foto_rapot_paud')) {
            if ($application->foto_rapot_paud && Storage::disk('public')->exists($application->foto_rapot_paud)) {
                Storage::disk('public')->delete($application->foto_rapot_paud);
            }
            $application->foto_rapot_paud = $request->file('foto_rapot_paud')->store('ppdb/rapot', 'public');
        }

        if ($request->hasFile('surat_kematian')) {
            if ($application->surat_kematian && Storage::disk('public')->exists($application->surat_kematian)) {
                Storage::disk('public')->delete($application->surat_kematian);
            }
            $application->surat_kematian = $request->file('surat_kematian')->store('ppdb/kematian', 'public');
        }

        if ($request->hasFile('foto_desil')) {
            if ($application->foto_desil && Storage::disk('public')->exists($application->foto_desil)) {
                Storage::disk('public')->delete($application->foto_desil);
            }
            $application->foto_desil = $request->file('foto_desil')->store('ppdb/desil', 'public');
        }

        // Jalur Anak Yatim / Piatu bebas biaya → tidak menyimpan bukti pembayaran
        if ($jalur === 'yatim') {
            if ($application->bukti_transfer && Storage::disk('public')->exists($application->bukti_transfer)) {
                Storage::disk('public')->delete($application->bukti_transfer);
            }
            $application->bukti_transfer = null;
        } elseif ($request->hasFile('bukti_transfer')) {
            if ($application->bukti_transfer && Storage::disk('public')->exists($application->bukti_transfer)) {
                Storage::disk('public')->delete($application->bukti_transfer);
            }
            $application->bukti_transfer = $request->file('bukti_transfer')->store('ppdb/transfer', 'public');
        }

        // Update data formulir
        $application->full_name         = $request->full_name;
        $application->parent_name       = $request->parent_name;
        $application->phone             = $request->phone;
        $application->nisn              = $request->nisn;
        $application->jalur_pendaftaran = $jalur;
        $application->nominal_biaya     = $nominal;
        $application->pernah_paud       = (bool)$request->pernah_paud;
        $application->user_id           = $user->id;

        // Jika sebelumnya ditolak dan pendaftar memperbarui berkas/data, kembalikan status ke pending agar diverifikasi ulang
        if ($application->status === 'rejected') {
            $application->status = 'pending';
            $application->catatan = null; // reset catatan penolakan
        }

        $application->save();

        return redirect()->route('pendaftar.formulir.show')
            ->with('success', 'Formulir pendaftaran berhasil diperbarui! Panitia akan memverifikasi data Anda kembali.');
    }
}
