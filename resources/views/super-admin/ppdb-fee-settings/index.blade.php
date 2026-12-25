@extends('layouts.dashboard')

@section('title', 'Biaya & Diskon SPMB')

@section('content')
@php
    $dhuafaPercent = (int) ($settings['ppdb_dhuafa_discount'] ?? \App\Support\PpdbPricing::DEFAULT_DHUAFA_DISCOUNT);
    $regulerRa     = \App\Support\PpdbPricing::reguler('ra');
    $regulerKober  = \App\Support\PpdbPricing::reguler('kober');
@endphp

<div class="sm:flex sm:items-center">
    <div class="sm:flex-auto">
        <h1 class="text-2xl font-semibold leading-6 text-slate-900 dark:text-white">Biaya & Diskon SPMB</h1>
        <p class="mt-2 text-sm text-slate-700 dark:text-slate-400">Atur besaran potongan biaya pendaftaran untuk jalur Dhuafa / Kurang Mampu. Nilai ini otomatis dipakai pada halaman SPMB publik, formulir pendaftar, dan perhitungan nominal pendaftaran.</p>
    </div>
</div>

@if(session('success'))
    <div class="mt-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-md">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    </div>
@endif

<div class="mt-8" x-data="{ percent: {{ $dhuafaPercent }}, rupiah(v) { return 'Rp ' + Math.round(v).toLocaleString('id-ID'); } }">
    <form action="{{ route('super_admin.ppdb_fee_settings.update') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-slate-900/10 pb-12 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-slate-900 font-outfit uppercase text-green-700">Diskon Jalur Dhuafa</h2>
                <p class="mt-1 text-sm leading-6 text-slate-600 dark:text-slate-400">Persentase potongan biaya pendaftaran untuk pendaftar jalur Dhuafa / Kurang Mampu (KIP / SKTM / Desil 1-4). Berlaku untuk jenjang RA dan KOBER.</p>
            </div>

            <div class="md:col-span-2">
                <div class="max-w-xl">
                    <label for="ppdb_dhuafa_discount" class="block text-sm font-medium leading-6 text-slate-900 dark:text-white">Persentase Diskon (%)</label>
                    <div class="mt-2 flex items-center gap-x-3">
                        <input type="number" name="ppdb_dhuafa_discount" id="ppdb_dhuafa_discount"
                               x-model.number="percent" min="0" max="100" step="1" required
                               class="block w-32 rounded-md border-slate-300 text-sm shadow-sm focus:border-green-500 focus:ring-green-500 dark:bg-slate-700 dark:border-slate-600 dark:text-white">
                        <span class="text-sm font-semibold text-slate-500 dark:text-slate-400">%</span>
                    </div>
                    @error('ppdb_dhuafa_discount') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Isi angka 0 - 100. Contoh: 30 berarti biaya berkurang 30% dari harga normal.</p>
                </div>

                <div class="mt-8 rounded-xl border border-amber-200 bg-amber-50 p-5">
                    <h3 class="text-xs font-bold uppercase tracking-widest text-amber-800">Pratinjau Biaya Jalur Dhuafa</h3>
                    <div class="mt-3 space-y-2 text-sm">
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-slate-700 dark:text-slate-200">RA &mdash; dari <strong>{{ \App\Support\PpdbPricing::format($regulerRa) }}</strong></span>
                            <span class="font-black text-amber-700" x-text="rupiah({{ $regulerRa }} * (100 - percent) / 100)"></span>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-slate-700 dark:text-slate-200">KOBER &mdash; dari <strong>{{ \App\Support\PpdbPricing::format($regulerKober) }}</strong></span>
                            <span class="font-black text-amber-700" x-text="rupiah({{ $regulerKober }} * (100 - percent) / 100)"></span>
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-amber-700">Pratinjau mengikuti angka pada kolom di atas sebelum disimpan.</p>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6 pb-20">
            <button type="submit" class="rounded-md bg-green-600 px-8 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-green-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition-all font-outfit uppercase tracking-widest">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
