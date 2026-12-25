@extends('layouts.landing')

@section('title', 'Fasilitas Sekolah')

@section('content')
<div class="bg-white min-h-screen pb-16 sm:pb-24">
    <!-- Header Section -->
    <section class="pt-24 sm:pt-32 pb-10 sm:pb-16 text-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-center gap-2 mb-3 sm:mb-4" data-aos="fade-down">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-green-700 font-outfit">FASILITAS SEKOLAH</span>
            </div>
            <h1 class="text-3xl sm:text-5xl md:text-6xl font-extrabold text-[#0D2461] mb-3 sm:mb-6 font-outfit tracking-tight" data-aos="fade-up">Fasilitas Kami</h1>
            <p class="text-gray-500 max-w-2xl mx-auto text-sm sm:text-base md:text-lg leading-relaxed px-2" data-aos="fade-up" data-aos-delay="100">
                Fasilitas-fasilitas yang tersedia di <strong>RA &amp; KOBER AL-IKHWAN</strong> yang ramah anak, aman, dan nyaman untuk menunjang tumbuh kembang serta kegiatan belajar mengajar peserta didik.
            </p>
        </div>
    </section>

    <!-- Facilities Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($facilities->isEmpty())
            <div class="bg-gray-50 rounded-2xl sm:rounded-[2rem] p-8 sm:p-16 text-center border border-dashed border-gray-200" data-aos="zoom-in">
                <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h3 class="text-lg sm:text-2xl font-bold text-gray-700">Belum Ada Fasilitas Yang Ditampilkan</h3>
                <p class="text-xs sm:text-sm text-gray-400 mt-1 sm:mt-2">Data fasilitas sedang diperbarui oleh sistem.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-10">
                @foreach($facilities as $index => $facility)
                    <div class="group bg-white rounded-2xl sm:rounded-[2rem] p-3 sm:p-4 border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="relative aspect-[4/3] rounded-xl sm:rounded-[1.5rem] overflow-hidden mb-4 sm:mb-6">
                            @if($facility->image)
                                <img src="{{ asset('storage/' . $facility->image) }}" alt="{{ $facility->name }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-[#1e4a38] flex items-center justify-center">
                                    <span class="text-white/40 font-bold text-base sm:text-lg uppercase tracking-widest text-center px-4">{{ $facility->name }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="px-2 pb-2">
                            <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-[#0D2461] mb-2 font-outfit group-hover:text-green-700 transition-colors">{{ $facility->name }}</h3>
                            @if($facility->description)
                                <p class="text-xs sm:text-sm text-slate-500 line-clamp-2 leading-relaxed">{{ $facility->description }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Load More Placeholder -->
            <div class="mt-12 sm:mt-16 flex justify-center" data-aos="fade-up">
                <button class="px-8 sm:px-10 py-3 sm:py-3.5 border-2 border-slate-900 text-slate-900 font-bold rounded-xl text-xs sm:text-sm hover:bg-slate-900 hover:text-white transition-all duration-300">
                    Muat Lebih Banyak
                </button>
            </div>
        @endif
    </div>
</div>
@endsection
