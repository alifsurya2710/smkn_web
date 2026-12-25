@extends('layouts.dashboard')

@section('title', 'Formulir SPMB Saya')

@section('content')
@php
    $jenjang = $application->jenjang ?? $user->target_jenjang ?? 'ra';
    $isKober = $jenjang === 'kober';
    $dhuafaPercent  = \App\Support\PpdbPricing::dhuafaDiscountPercent();
    $regulerNominal = \App\Support\PpdbPricing::reguler($jenjang);
    $dhuafaNominal  = \App\Support\PpdbPricing::dhuafa($jenjang);
    $canEdit = $application && in_array($application->status, ['pending', 'rejected']);
    $hasApp  = !is_null($application);
@endphp

<div class="space-y-6" x-data="{ editMode: {{ ($hasApp && $canEdit && old('_method')) || ($errors->any()) ? 'true' : 'false' }}, pernahPaud: '{{ old('pernah_paud', $application->pernah_paud ?? '0') ? '1' : '0' }}', jalur: '{{ old('jalur_pendaftaran', $application->jalur_pendaftaran ?? 'reguler') }}' }">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white font-outfit uppercase tracking-tight">Formulir SPMB Saya</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                Status pendaftaran Anda sebagai
                <span class="font-bold {{ $isKober ? 'text-amber-700' : 'text-green-700' }}">
                    {{ $isKober ? 'KOBER AL-IKHWAN (Kelompok Bermain)' : 'RA AL-IKHWAN (Raudhatul Athfal)' }}
                </span>
            </p>
        </div>
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-green-700 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Dashboard
        </a>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="p-4 bg-green-50 border border-green-200 rounded-2xl text-green-800 text-xs font-bold flex items-center gap-3">
        <svg class="w-5 h-5 text-green-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif
    @if(session('error'))
    <div class="p-4 bg-red-50 border border-red-200 rounded-2xl text-red-700 text-xs font-bold flex items-center gap-3">
        <svg class="w-5 h-5 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif
    @if($errors->any())
    <div class="p-4 bg-red-50 border border-red-200 rounded-2xl text-red-700 text-xs font-semibold space-y-1">
        @foreach($errors->all() as $err)
            <p class="flex items-start gap-2"><svg class="w-3.5 h-3.5 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $err }}</p>
        @endforeach
    </div>
    @endif

    {{-- Status Card --}}
    @if($hasApp)
    <div class="p-5 rounded-2xl border-2 shadow-sm
        @if($application->status === 'approved') bg-emerald-50 border-emerald-200
        @elseif($application->status === 'rejected') bg-red-50 border-red-200
        @else bg-amber-50 border-amber-200 @endif">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                @if($application->status === 'approved')
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div>
                        <span class="text-xs font-black uppercase tracking-widest text-emerald-700 block">Status Pendaftaran</span>
                        <span class="text-base font-black text-emerald-800">DITERIMA — Selamat! Ananda resmi diterima.</span>
                    </div>
                @elseif($application->status === 'rejected')
                    <div class="w-10 h-10 rounded-xl bg-red-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                    <div>
                        <span class="text-xs font-black uppercase tracking-widest text-red-700 block">Status Pendaftaran</span>
                        <span class="text-base font-black text-red-800">DITOLAK — Perbarui formulir untuk mendaftar ulang.</span>
                    </div>
                @else
                    <div class="w-10 h-10 rounded-xl bg-amber-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    </div>
                    <div>
                        <span class="text-xs font-black uppercase tracking-widest text-amber-700 block">Status Pendaftaran</span>
                        <span class="text-base font-black text-amber-800">MENUNGGU VERIFIKASI — Berkas sedang diperiksa panitia.</span>
                    </div>
                @endif
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <span class="text-xs font-mono font-bold px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-700">{{ $application->registration_number }}</span>
                @if($canEdit)
                    <button @click="editMode = !editMode"
                            :class="editMode ? 'bg-slate-200 text-slate-700' : 'bg-blue-600 text-white hover:bg-blue-700'"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl font-bold text-xs transition-colors shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        <span x-text="editMode ? 'Batalkan Edit' : 'Edit Formulir'"></span>
                    </button>
                @endif
            </div>
        </div>
        @if($application->status === 'rejected' && $application->catatan)
        <div class="mt-3 pt-3 border-t border-red-200">
            <p class="text-xs font-bold text-red-700 uppercase tracking-widest mb-1">Alasan Penolakan dari Panitia:</p>
            <p class="text-sm text-red-800 font-medium leading-relaxed">{{ $application->catatan }}</p>
        </div>
        @endif
    </div>

    {{-- READ-ONLY VIEW --}}
    <div x-show="!editMode">
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 dark:border-slate-700 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-500">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Data Formulir Pendaftaran</h2>
                    <p class="text-xs text-slate-400">Informasi calon murid yang telah dikirimkan</p>
                </div>
            </div>
            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="p-3.5 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Nama Calon Murid</span>
                    <span class="text-sm font-extrabold text-slate-900 dark:text-white mt-0.5 block">{{ $application->full_name }}</span>
                </div>
                <div class="p-3.5 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Nama Orang Tua / Wali</span>
                    <span class="text-sm font-bold text-slate-900 dark:text-white mt-0.5 block">{{ $application->parent_name ?? '-' }}</span>
                </div>
                <div class="p-3.5 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Nomor WhatsApp / HP</span>
                    <span class="text-sm font-bold text-slate-900 dark:text-white mt-0.5 block">{{ $application->phone }}</span>
                </div>
                <div class="p-3.5 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">NISN</span>
                    <span class="text-sm font-bold text-slate-900 dark:text-white mt-0.5 block">{{ $application->nisn ?: 'Tidak ada / Belum memiliki' }}</span>
                </div>
                <div class="p-3.5 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Jenjang Pendidikan</span>
                    <span class="inline-flex items-center mt-1 px-2.5 py-1 rounded-full text-xs font-black uppercase {{ $isKober ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800' }}">
                        {{ $isKober ? 'KOBER AL-IKHWAN (Kelompok Bermain)' : 'RA AL-IKHWAN (Raudhatul Athfal)' }}
                    </span>
                </div>
                <div class="p-3.5 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Jalur Pendaftaran</span>
                    @php
                        $jalurLabel = match($application->jalur_pendaftaran) {
                            'yatim'        => 'Anak Yatim / Piatu (Gratis)',
                            'kurang_mampu' => 'Dhuafa / Kurang Mampu (Diskon ' . $dhuafaPercent . '%)',
                            default        => 'Reguler / Normal',
                        };
                        $jalurClass = match($application->jalur_pendaftaran) {
                            'yatim'        => 'bg-emerald-100 text-emerald-800',
                            'kurang_mampu' => 'bg-amber-100 text-amber-800',
                            default        => 'bg-blue-100 text-blue-800',
                        };
                    @endphp
                    <span class="inline-flex items-center mt-1 px-2.5 py-1 rounded-full text-xs font-black {{ $jalurClass }}">{{ $jalurLabel }}</span>
                </div>
                <div class="p-3.5 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Biaya Pendaftaran</span>
                    <span class="text-sm font-extrabold {{ $application->nominal_biaya == 0 ? 'text-emerald-700' : 'text-slate-900 dark:text-white' }} mt-0.5 block">
                        {{ $application->nominal_biaya == 0 ? 'GRATIS (Rp 0)' : 'Rp ' . number_format($application->nominal_biaya, 0, ',', '.') }}
                    </span>
                </div>
                <div class="p-3.5 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Riwayat PAUD</span>
                    <span class="text-sm font-bold text-slate-900 dark:text-white mt-0.5 block">{{ $application->pernah_paud ? 'Ya, Pernah PAUD' : 'Belum / Tidak Pernah PAUD' }}</span>
                </div>
                <div class="p-3.5 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Tanggal Daftar</span>
                    <span class="text-sm font-bold text-slate-900 dark:text-white mt-0.5 block">{{ $application->created_at->format('d F Y, H:i') }} WIB</span>
                </div>
            </div>

            {{-- Berkas Dokumen --}}
            <div class="border-t border-slate-100 dark:border-slate-700 p-5">
                <h3 class="text-xs font-bold text-slate-800 dark:text-white uppercase tracking-widest mb-3">Berkas Dokumen yang Diunggah</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @php
                        $berkas = [
                            'Foto KK'         => $application->foto_kk,
                            'Akta Kelahiran'  => $application->foto_akta,
                            'Rapor PAUD'      => $application->foto_rapot_paud,
                            'Surat Kematian'  => $application->surat_kematian,
                            'Bukti Desil'     => $application->foto_desil,
                            'Bukti Transfer'  => $application->bukti_transfer,
                        ];
                    @endphp
                    @foreach($berkas as $label => $path)
                    @if($path)
                    <a href="{{ Storage::url($path) }}" target="_blank"
                       class="flex items-center gap-2 p-2.5 bg-slate-50 dark:bg-slate-700/50 rounded-xl border border-slate-200 dark:border-slate-600 hover:border-blue-400 transition-colors group">
                        <div class="w-7 h-7 rounded-lg bg-blue-100 dark:bg-blue-900/40 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">{{ $label }}</span>
                    </a>
                    @else
                    <div class="flex items-center gap-2 p-2.5 bg-slate-50 dark:bg-slate-700/50 rounded-xl border border-dashed border-slate-200 dark:border-slate-600 opacity-50">
                        <div class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-700 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <span class="text-[11px] font-bold text-slate-400">{{ $label }} <span class="font-normal">(Tidak ada)</span></span>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>

            @if($application->status === 'approved')
            <div class="border-t border-emerald-100 p-5 bg-emerald-50 dark:bg-emerald-900/10 rounded-b-2xl">
                <p class="text-xs text-emerald-700 font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    Pendaftaran telah <strong>DITERIMA</strong>. Formulir tidak dapat diubah. Hubungi pihak sekolah jika ada koreksi data.
                </p>
            </div>
            @endif
        </div>
    </div>

    {{-- EDIT FORM --}}
    <div x-show="editMode" x-cloak>
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-blue-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-blue-100 dark:border-slate-700 flex items-center gap-3 bg-blue-50 dark:bg-slate-700/50">
                <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-blue-900 dark:text-white">Edit Formulir Pendaftaran</h2>
                    <p class="text-xs text-blue-600 dark:text-slate-400">Perbarui data yang salah. Status akan kembali ke Menunggu Verifikasi setelah disimpan.</p>
                </div>
            </div>

            <form action="{{ route('pendaftar.formulir.update') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-5">
                @csrf
                @method('PUT')

                {{-- Jenjang (Read-only) --}}
                <div class="p-3.5 bg-slate-50 dark:bg-slate-700/50 border border-slate-200 dark:border-slate-600 rounded-xl flex items-center justify-between gap-3">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Jenjang Pendidikan (Tidak dapat diubah)</span>
                        <span class="text-sm font-extrabold text-slate-800 dark:text-white mt-0.5 block">
                            {{ $isKober ? 'KOBER AL-IKHWAN (Kelompok Bermain - Usia 2-4 thn)' : 'RA AL-IKHWAN (Raudhatul Athfal - Usia 4-6 thn)' }}
                        </span>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase {{ $isKober ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-green-100 text-green-800 border border-green-200' }}">
                        <span class="w-2 h-2 rounded-full {{ $isKober ? 'bg-amber-500' : 'bg-green-500' }}"></span>
                        {{ $isKober ? 'KOBER' : 'RA' }}
                    </span>
                </div>

                {{-- 1. Data Calon Murid & Wali --}}
                <div>
                    <h3 class="text-xs font-bold text-slate-800 dark:text-white uppercase tracking-widest mb-3 flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full bg-slate-800 text-white flex items-center justify-center text-[10px] font-black">1</span>
                        Data Calon Murid & Wali
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Lengkap Murid <span class="text-red-500">*</span></label>
                            <input type="text" name="full_name" required value="{{ old('full_name', $application->full_name) }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 text-sm bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Orang Tua / Wali <span class="text-red-500">*</span></label>
                            <input type="text" name="parent_name" required value="{{ old('parent_name', $application->parent_name) }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 text-sm bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nomor WhatsApp / HP <span class="text-red-500">*</span></label>
                            <input type="text" name="phone" required value="{{ old('phone', $application->phone) }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 text-sm bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">NISN <span class="text-slate-400 font-normal">(Jika ada)</span></label>
                            <input type="text" name="nisn" value="{{ old('nisn', $application->nisn) }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 text-sm bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                {{-- 2. Jalur Pendaftaran --}}
                <div>
                    <h3 class="text-xs font-bold text-slate-800 dark:text-white uppercase tracking-widest mb-3 flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full bg-slate-800 text-white flex items-center justify-center text-[10px] font-black">2</span>
                        Jalur & Kategori Pendaftaran
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @php
                            $jalurOpts = [
                                'reguler'      => ['Reguler / Normal', \App\Support\PpdbPricing::format($regulerNominal), 'bg-blue-50 border-blue-200 text-blue-800', 'border-blue-600 bg-blue-50/80'],
                                'yatim'        => ['Anak Yatim / Piatu', 'GRATIS (Rp 0)', 'bg-emerald-50 border-emerald-200 text-emerald-800', 'border-emerald-600 bg-emerald-50/80'],
                                'kurang_mampu' => ['Dhuafa / Kurang Mampu', \App\Support\PpdbPricing::format($dhuafaNominal) . ' (Diskon ' . $dhuafaPercent . '%)', 'bg-amber-50 border-amber-200 text-amber-800', 'border-amber-600 bg-amber-50/80'],
                            ];
                        @endphp
                        @foreach($jalurOpts as $key => [$name, $biaya, $badgeClass, $activeClass])
                        <label class="cursor-pointer border-2 rounded-xl p-3 text-center transition-all flex flex-col items-center justify-center gap-1"
                               :class="jalur === '{{ $key }}' ? '{{ $activeClass }} shadow-sm' : 'border-slate-200 bg-white dark:bg-slate-700 hover:border-slate-300'">
                            <input type="radio" name="jalur_pendaftaran" value="{{ $key }}" class="sr-only" x-model="jalur">
                            <span class="text-xs font-black text-slate-800 dark:text-white">{{ $name }}</span>
                            <span class="text-[11px] font-bold {{ $key === 'yatim' ? 'text-emerald-700' : ($key === 'kurang_mampu' ? 'text-amber-700' : 'text-blue-700') }}">{{ $biaya }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- 3. Riwayat PAUD --}}
                <div>
                    <h3 class="text-xs font-bold text-slate-800 dark:text-white uppercase tracking-widest mb-3 flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full bg-slate-800 text-white flex items-center justify-center text-[10px] font-black">3</span>
                        Riwayat Pendidikan PAUD / KB
                    </h3>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="pernah_paud" value="1" @change="pernahPaud = '1'"
                                   class="text-blue-600 focus:ring-blue-500" {{ old('pernah_paud', $application->pernah_paud ? '1' : '0') === '1' ? 'checked' : '' }}>
                            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">Ya, Pernah</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="pernah_paud" value="0" @change="pernahPaud = '0'"
                                   class="text-blue-600 focus:ring-blue-500" {{ old('pernah_paud', $application->pernah_paud ? '1' : '0') !== '1' ? 'checked' : '' }}>
                            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">Tidak / Belum Pernah</span>
                        </label>
                    </div>
                </div>

                {{-- 4. Upload Berkas --}}
                <div>
                    <h3 class="text-xs font-bold text-slate-800 dark:text-white uppercase tracking-widest mb-3 flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full bg-slate-800 text-white flex items-center justify-center text-[10px] font-black">4</span>
                        Upload / Perbarui Berkas
                    </h3>
                    <p class="text-xs text-slate-500 mb-3">Biarkan kosong jika tidak ingin mengganti berkas. Format: JPG, PNG, PDF. Maks. 5MB.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @php
                            $berkasFields = [
                                ['name' => 'foto_kk',         'label' => 'Foto / Scan Kartu Keluarga (KK)',    'existing' => $application->foto_kk,         'required' => !$application->foto_kk],
                                ['name' => 'foto_akta',       'label' => 'Foto / Scan Akta Kelahiran',         'existing' => $application->foto_akta,       'required' => !$application->foto_akta],
                                ['name' => 'foto_rapot_paud', 'label' => 'Rapor / Ijazah PAUD (Jika pernah)', 'existing' => $application->foto_rapot_paud, 'required' => false],
                            ];
                        @endphp
                        @foreach($berkasFields as $field)
                        <div class="{{ $field['name'] === 'foto_rapot_paud' ? 'sm:col-span-2' : '' }}">
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                {{ $field['label'] }}
                                @if($field['required']) <span class="text-red-500">*</span> @else <span class="text-slate-400 font-normal">(Opsional)</span> @endif
                            </label>
                            @if($field['existing'])
                                <div class="mb-1.5 flex items-center gap-2 p-2 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200">
                                    <svg class="w-3.5 h-3.5 text-green-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    <span class="text-[11px] text-green-700 font-semibold">Sudah diunggah — </span>
                                    <a href="{{ Storage::url($field['existing']) }}" target="_blank" class="text-[11px] text-blue-600 font-bold hover:underline">Lihat berkas</a>
                                    <span class="text-[11px] text-slate-400">(Upload baru untuk mengganti)</span>
                                </div>
                            @endif
                            <input type="file" name="{{ $field['name'] }}" accept="image/*,.pdf"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer border border-slate-200 dark:border-slate-600 rounded-xl p-2 bg-white dark:bg-slate-700">
                        </div>
                        @endforeach

                        {{-- Bukti Transfer Pembayaran (Tidak perlu untuk jalur Anak Yatim / Piatu yang gratis) --}}
                        <div x-show="jalur !== 'yatim'" x-transition>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                Bukti Transfer Pembayaran
                                @if($application->bukti_transfer) <span class="text-slate-400 font-normal">(Opsional)</span> @else <span class="text-red-500">*</span> @endif
                            </label>
                            @if($application->bukti_transfer)
                                <div class="mb-1.5 flex items-center gap-2 p-2 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200">
                                    <svg class="w-3.5 h-3.5 text-green-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    <span class="text-[11px] text-green-700 font-semibold">Sudah diunggah — </span>
                                    <a href="{{ Storage::url($application->bukti_transfer) }}" target="_blank" class="text-[11px] text-blue-600 font-bold hover:underline">Lihat berkas</a>
                                    <span class="text-[11px] text-slate-400">(Upload baru untuk mengganti)</span>
                                </div>
                            @endif
                            <input type="file" name="bukti_transfer" accept="image/*,.pdf"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer border border-slate-200 dark:border-slate-600 rounded-xl p-2 bg-white dark:bg-slate-700">
                            <div class="mt-2 p-2.5 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-xl text-[11px] text-amber-900 dark:text-amber-200 leading-relaxed">
                                <span class="font-bold">Catatan:</span> Pembayaran dapat <strong>dicicil 2x</strong>. Untuk pembayaran selanjutnya silakan hubungi <strong>kontak nomor di bawah</strong>:
                                <a href="https://wa.me/6285864069090?text={{ urlencode('Assalamu\'alaikum, saya ingin konfirmasi pembayaran cicilan SPMB RA & KOBER AL-IKHWAN.') }}" target="_blank" rel="noopener noreferrer" class="font-bold underline text-emerald-700 dark:text-emerald-400 whitespace-nowrap">+62 858-6406-9090 (WhatsApp)</a>
                                dan bisa dilaksanakan di <strong>Yayasan</strong>.
                            </div>
                        </div>

                        {{-- Info khusus jalur Anak Yatim / Piatu (bebas biaya) --}}
                        <div x-show="jalur === 'yatim'" x-transition class="sm:col-span-2 p-3 bg-emerald-50 dark:bg-emerald-900/20 rounded-xl border border-emerald-200">
                            <p class="text-[11px] font-semibold text-emerald-800 dark:text-emerald-300 flex items-center gap-1.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Jalur Anak Yatim / Piatu bebas biaya pendaftaran, sehingga tidak perlu mengunggah bukti pembayaran.
                            </p>
                        </div>

                        {{-- Surat Kematian (Khusus Yatim) --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Surat Kematian Orang Tua <span class="text-slate-400 font-normal">(Khusus Jalur Yatim)</span></label>
                            @if($application->surat_kematian)
                            <div class="mb-1.5 flex items-center gap-2 p-2 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200">
                                <svg class="w-3.5 h-3.5 text-green-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                <span class="text-[11px] text-green-700 font-semibold">Sudah diunggah — </span>
                                <a href="{{ Storage::url($application->surat_kematian) }}" target="_blank" class="text-[11px] text-blue-600 font-bold hover:underline">Lihat berkas</a>
                            </div>
                            @endif
                            <input type="file" name="surat_kematian" accept="image/*,.pdf"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer border border-slate-200 dark:border-slate-600 rounded-xl p-2 bg-white dark:bg-slate-700">
                        </div>

                        {{-- Foto Desil / SKTM (Khusus Dhuafa) --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Foto Bukti Desil 1-4 / SKTM <span class="text-slate-400 font-normal">(Khusus Jalur Dhuafa)</span></label>
                            @if($application->foto_desil)
                            <div class="mb-1.5 flex items-center gap-2 p-2 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200">
                                <svg class="w-3.5 h-3.5 text-green-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                <span class="text-[11px] text-green-700 font-semibold">Sudah diunggah — </span>
                                <a href="{{ Storage::url($application->foto_desil) }}" target="_blank" class="text-[11px] text-blue-600 font-bold hover:underline">Lihat berkas</a>
                            </div>
                            @endif
                            <input type="file" name="foto_desil" accept="image/*,.pdf"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer border border-slate-200 dark:border-slate-600 rounded-xl p-2 bg-white dark:bg-slate-700">
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row gap-3 pt-2 border-t border-slate-100 dark:border-slate-700">
                    <button type="submit"
                            class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white rounded-xl font-bold text-sm uppercase tracking-wider transition-all shadow-md">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Perubahan
                    </button>
                    <button type="button" @click="editMode = false"
                            class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-6 py-3 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 hover:bg-slate-50 text-slate-700 dark:text-white rounded-xl font-bold text-sm transition-all">
                        Batalkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @else
    {{-- Belum ada formulir --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm p-10 text-center">
        <div class="w-16 h-16 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">Formulir Pendaftaran Belum Diisi</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mb-5">Anda belum mengisi formulir pendaftaran SPMB. Silakan klik tombol di bawah ini untuk mulai mendaftar.</p>
        <a href="{{ route('ppdb.index') }}"
           class="inline-flex items-center gap-2 px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-bold text-sm uppercase tracking-wider transition-all shadow-md">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Isi Formulir SPMB Sekarang
        </a>
    </div>
    @endif

</div>
@endsection
