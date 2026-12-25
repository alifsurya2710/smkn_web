<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\PpdbApplication;
use App\Mail\PpdbStatusUpdatedMail;
use App\Exports\PpdbApplicationsExport;
use App\Imports\PpdbApplicationsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class PpdbApplicationManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = PpdbApplication::with('user')->latest();

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('jalur') && $request->jalur !== 'all') {
            $query->where('jalur_pendaftaran', $request->jalur);
        }

        if ($request->filled('jenjang') && $request->jenjang !== 'all') {
            $query->where('jenjang', $request->jenjang);
        }

        if ($request->filled('search')) {
            $search = addcslashes($request->search, '%_\\');
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('parent_name', 'like', "%{$search}%")
                  ->orWhere('registration_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $applications = $query->paginate(12)->withQueryString();

        $stats = [
            'total'    => PpdbApplication::count(),
            'pending'  => PpdbApplication::where('status', 'pending')->count(),
            'approved' => PpdbApplication::where('status', 'approved')->count(),
            'rejected' => PpdbApplication::where('status', 'rejected')->count(),
            'ra'       => PpdbApplication::where('jenjang', 'ra')->count(),
            'kober'    => PpdbApplication::where('jenjang', 'kober')->count(),
        ];

        return view('super-admin.ppdb.index', compact('applications', 'stats'));
    }

    public function show($id)
    {
        $application = PpdbApplication::with('user')->findOrFail($id);
        return view('super-admin.ppdb.show', compact('application'));
    }

    public function updateStatus(Request $request, $id)
    {
        $application = PpdbApplication::findOrFail($id);

        $request->validate([
            'status'  => 'required|in:approved,rejected,pending',
            'catatan' => 'nullable|string|max:1000',
        ]);

        if ($request->status === 'rejected' && empty(trim($request->catatan))) {
            return back()->withErrors(['catatan' => 'Wajib memberikan penjelasan / alasan kenapa pendaftaran ditolak (reject).'])->withInput();
        }

        $application->status = $request->status;
        $application->catatan = $request->catatan;
        $application->save();

        // Kirim notifikasi email ke Gmail pendaftar
        $recipientEmail = $application->email ?? $application->user->email ?? null;

        if ($recipientEmail && in_array($application->status, ['approved', 'rejected'])) {
            try {
                Mail::to($recipientEmail)->send(new PpdbStatusUpdatedMail($application));
            } catch (\Exception $e) {
                Log::error("Gagal mengirim email status SPMB ke {$recipientEmail}: " . $e->getMessage());
                return redirect()->route('super_admin.ppdb_applications.show', $application->id)
                    ->with('success', "Status pendaftaran berhasil diubah menjadi {$statusLabel}. (Email notifikasi dilewati karena SMTP belum dikonfigurasi).");
            }
        }

        $statusLabel = $application->status === 'approved' ? 'DITERIMA (APPROVED)' : 'DITOLAK (REJECTED)';

        return redirect()->route('super_admin.ppdb_applications.show', $application->id)
            ->with('success', "Status pendaftaran berhasil diubah menjadi {$statusLabel} dan notifikasi email telah dikirim ke {$recipientEmail}!");
    }

    /**
     * Polling endpoint untuk notifikasi dan popup real-time pendaftaran SPMB baru
     */
    public function checkNew(Request $request)
    {
        $lastId = (int) $request->query('last_id', 0);

        // Ambil pendaftaran terbaru jika id > lastId
        $newApplications = [];
        if ($lastId > 0) {
            $newApplications = PpdbApplication::where('id', '>', $lastId)
                ->where('status', 'pending')
                ->latest()
                ->take(5)
                ->get();
        }

        $latestApplication = PpdbApplication::latest('id')->first();
        $latestId = $latestApplication ? $latestApplication->id : 0;

        $pendingCount = PpdbApplication::where('status', 'pending')->count();
        $recentPending = PpdbApplication::where('status', 'pending')
            ->latest()
            ->take(6)
            ->get(['id', 'full_name', 'registration_number', 'jalur_pendaftaran', 'nominal_biaya', 'created_at']);

        return response()->json([
            'latest_id'       => $latestId,
            'pending_count'   => $pendingCount,
            'has_new'         => count($newApplications) > 0,
            'new_items'       => $newApplications,
            'recent_pending'  => $recentPending,
        ]);
    }

    /**
     * Download / Export data pendaftaran SPMB ke format Excel
     */
    public function export(Request $request)
    {
        $status  = $request->status;
        $search  = $request->search;
        $jalur   = $request->jalur;
        $jenjang = $request->jenjang;
        $timestamp = date('Y-m-d_His');
        $prefix = $jenjang && $jenjang !== 'all' ? strtoupper($jenjang) . '_' : '';
        $fileName = "Data_Pendaftar_SPMB_{$prefix}RA_KOBER_AL-IKHWAN_{$timestamp}.xlsx";

        return Excel::download(new PpdbApplicationsExport($status, $search, $jalur, $jenjang), $fileName);
    }

    /**
     * Import data pendaftaran SPMB dari file Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ], [
            'excel_file.required' => 'File Excel wajib dipilih.',
            'excel_file.mimes'    => 'Format file harus berupa .xlsx, .xls, atau .csv.',
            'excel_file.max'      => 'Ukuran file maksimal 10MB.',
        ]);

        try {
            Excel::import(new PpdbApplicationsImport, $request->file('excel_file'));
            return back()->with('success', 'Data pendaftaran SPMB dari Excel berhasil diimpor ke sistem!');
        } catch (\Exception $e) {
            Log::error('Gagal import Excel SPMB: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengimpor file Excel: ' . $e->getMessage());
        }
    }

    /**
     * Hapus data pendaftaran SPMB beserta berkas terkait
     */
    public function destroy($id)
    {
        $application = PpdbApplication::findOrFail($id);
        $studentName = $application->full_name;
        $regNumber   = $application->registration_number;

        // Hapus file-file berkas fisik dari storage jika ada
        $files = [
            $application->foto_kk,
            $application->foto_akta,
            $application->foto_rapot_paud,
            $application->surat_kematian,
            $application->foto_desil,
            $application->bukti_transfer,
        ];

        foreach ($files as $filePath) {
            if ($filePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($filePath)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($filePath);
            }
        }

        $application->delete();

        return redirect()->route('super_admin.ppdb_applications.index')
            ->with('success', "Data pendaftaran {$studentName} ({$regNumber}) berhasil dihapus dari sistem!");
    }
}
