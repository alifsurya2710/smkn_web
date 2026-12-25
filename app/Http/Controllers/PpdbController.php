<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\PpdbApplication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PpdbController extends Controller
{
    public function index()
    {
        $settings = Setting::where('group', 'ppdb')->get()->pluck('value', 'key');
        
        $userApplication = null;
        if (Auth::check()) {
            $userApplication = PpdbApplication::where('user_id', Auth::id())->latest()->first();
        }

        // Total kuota awal
        $totalQuotaRa = 70;
        $totalQuotaKober = 20;

        // Hitung kuota terisi secara terpisah dan eksklusif:
        // Pendaftar RA hanya mengurangi kuota RA, pendaftar KOBER hanya mengurangi kuota KOBER
        $usedRaUsers = \App\Models\User::role('pendaftar')->where('target_jenjang', 'ra')->pluck('id');
        $usedRa = PpdbApplication::where('jenjang', 'ra')
            ->whereNotIn('status', ['rejected'])
            ->orWhere(function ($q) use ($usedRaUsers) {
                $q->whereIn('user_id', $usedRaUsers);
            })
            ->distinct('id')
            ->count('id');

        // Antisipasi bila user pendaftar belum submit form tetapi sudah mendaftar akun dengan target_jenjang = 'ra'
        $registeredRaCount = \App\Models\User::role('pendaftar')->where('target_jenjang', 'ra')->count();
        $usedRa = max($usedRa, $registeredRaCount);

        $usedKoberUsers = \App\Models\User::role('pendaftar')->where('target_jenjang', 'kober')->pluck('id');
        $usedKober = PpdbApplication::where('jenjang', 'kober')
            ->whereNotIn('status', ['rejected'])
            ->orWhere(function ($q) use ($usedKoberUsers) {
                $q->whereIn('user_id', $usedKoberUsers);
            })
            ->distinct('id')
            ->count('id');

        // Antisipasi bila user pendaftar belum submit form tetapi sudah mendaftar akun dengan target_jenjang = 'kober'
        $registeredKoberCount = \App\Models\User::role('pendaftar')->where('target_jenjang', 'kober')->count();
        $usedKober = max($usedKober, $registeredKoberCount);

        $quota = [
            'ra' => [
                'total'     => $totalQuotaRa,
                'used'      => $usedRa,
                'remaining' => max(0, $totalQuotaRa - $usedRa),
            ],
            'kober' => [
                'total'     => $totalQuotaKober,
                'used'      => $usedKober,
                'remaining' => max(0, $totalQuotaKober - $usedKober),
            ],
        ];

        return view('school.ppdb', compact('settings', 'userApplication', 'quota'));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mengisi formulir pendaftaran.');
        }

        $validated = $request->validate([
            'jenjang'          => 'required|string|in:ra,kober',
            'full_name'        => 'required|string|max:255',
            'parent_name'      => 'required|string|max:255',
            'phone'            => 'required|string|max:20',
            'nisn'             => 'nullable|string|max:30',
            'jalur_pendaftaran'=> 'nullable|string|in:reguler,yatim,prestasi,kurang_mampu',
            'nominal_biaya'    => 'nullable|numeric',
            'pernah_paud'      => 'required|in:0,1',
            'foto_kk'          => 'required|image|mimes:jpeg,png,jpg,pdf|max:5120',
            'foto_akta'        => 'required|image|mimes:jpeg,png,jpg,pdf|max:5120',
            'foto_rapot_paud'  => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:5120',
            'surat_kematian'   => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:5120',
            'foto_desil'       => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:5120',
            'bukti_transfer'   => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:5120',
        ], [
            'jenjang.required'         => 'Pilihan jenjang (RA / KOBER) wajib dipilih.',
            'full_name.required'       => 'Nama murid wajib diisi.',
            'parent_name.required'     => 'Nama orang tua / wali wajib diisi.',
            'phone.required'           => 'Nomor HP / WhatsApp aktif wajib diisi.',
            'pernah_paud.required'     => 'Pilih status apakah pernah PAUD atau tidak.',
            'foto_kk.required'         => 'Foto Kartu Keluarga (KK) wajib diunggah.',
            'foto_akta.required'       => 'Foto Akta Kelahiran wajib diunggah.',
            'bukti_transfer.required'  => 'Bukti transaksi pembayaran wajib diunggah.',
        ]);

        $jalur = $request->input('jalur_pendaftaran', 'reguler');

        // Jalur Anak Yatim / Piatu bebas biaya → tidak perlu bukti transfer
        if ($jalur !== 'yatim' && !$request->hasFile('bukti_transfer')) {
            return back()->withErrors(['bukti_transfer' => 'Bukti transaksi pembayaran wajib diunggah.'])->withInput();
        }

        // Validasi wajib berkas khusus berdasarkan jalur
        if ($jalur === 'yatim' && !$request->hasFile('surat_kematian')) {
            return back()->withErrors(['surat_kematian' => 'Khusus pendaftar jalur Anak Yatim / Piatu, Surat Kematian orang tua wajib diunggah.'])->withInput();
        }

        if ($jalur === 'kurang_mampu' && !$request->hasFile('foto_desil')) {
            return back()->withErrors(['foto_desil' => 'Khusus pendaftar jalur Dhuafa / Kurang Mampu, bukti foto Desil 1-4 (KIP/PKH/KKS/DTKS/SKTM) wajib diunggah.'])->withInput();
        }

        if ($request->pernah_paud == '1' && !$request->hasFile('foto_rapot_paud')) {
            return back()->withErrors(['foto_rapot_paud' => 'Bagi calon murid yang pernah PAUD, foto rapot / surat keterangan PAUD wajib diunggah.'])->withInput();
        }

        // Prioritaskan target_jenjang akun yang terdaftar
        $userJenjang = Auth::user()->target_jenjang;
        $jenjang = $userJenjang ?: $request->input('jenjang', 'ra');
        $nominal = \App\Support\PpdbPricing::nominal($jalur, $jenjang);

        // Simpan Berkas
        $kkPath = $request->file('foto_kk')->store('ppdb/kk', 'public');
        $aktaPath = $request->file('foto_akta')->store('ppdb/akta', 'public');
        $rapotPath = $request->hasFile('foto_rapot_paud') ? $request->file('foto_rapot_paud')->store('ppdb/rapot', 'public') : null;
        $suratKematianPath = $request->hasFile('surat_kematian') ? $request->file('surat_kematian')->store('ppdb/kematian', 'public') : null;
        $desilPath = $request->hasFile('foto_desil') ? $request->file('foto_desil')->store('ppdb/desil', 'public') : null;
        $buktiPath = $request->hasFile('bukti_transfer') ? $request->file('bukti_transfer')->store('ppdb/transfer', 'public') : null;

        $prefix = ($jenjang === 'kober') ? 'SPMB-KB-' : 'SPMB-RA-';
        $regNumber = $prefix . date('Ymd') . '-' . strtoupper(Str::random(4));

        PpdbApplication::create([
            'registration_number' => $regNumber,
            'user_id'             => Auth::id(),
            'jenjang'             => $jenjang,
            'full_name'           => $request->full_name,
            'parent_name'         => $request->parent_name,
            'email'               => Auth::user()->email,
            'phone'               => $request->phone,
            'nisn'                => $request->nisn,
            'jalur_pendaftaran'   => $jalur,
            'nominal_biaya'       => $nominal,
            'pernah_paud'         => (bool)$request->pernah_paud,
            'foto_kk'             => $kkPath,
            'foto_akta'           => $aktaPath,
            'foto_rapot_paud'     => $rapotPath,
            'surat_kematian'      => $suratKematianPath,
            'foto_desil'          => $desilPath,
            'bukti_transfer'      => $buktiPath,
            'status'              => 'pending',
        ]);

        return redirect()->route('ppdb.index')->with('success_spmb', "Pendaftaran SPMB berhasil dikirim! Nomor pendaftaran Anda adalah {$regNumber}. Petugas kami akan memverifikasi berkas Anda.");
    }
}
