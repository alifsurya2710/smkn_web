@extends('layouts.landing')

@section('content')
<!-- HERO SECTION -->
<div class="relative h-[450px] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 z-0 overflow-hidden">
        <img src="{{ $profile->staff_hero_image ? asset('storage/' . $profile->staff_hero_image) : 'https://images.unsplash.com/photo-1523050335392-1fb0f3403362?q=80&w=2000' }}" class="w-full h-full object-cover brightness-[0.4] animate-soft-zoom" alt="School Building">
        <div class="absolute inset-0 bg-[#0D2461]/30 backdrop-blur-[2px] mix-blend-multiply"></div>
    </div>
    <div class="relative z-10 text-center px-4 max-w-4xl space-y-4">
        <h1 class="text-6xl font-extrabold text-white tracking-tight uppercase">{{ $profile->staff_hero_title ?? 'Guru & Tata Usaha' }}</h1>
        <div class="h-1 w-32 bg-yellow-400 mx-auto rounded-full"></div>
        <p class="text-xl text-slate-200 font-medium max-w-2xl mx-auto uppercase tracking-[0.2em] opacity-80">
            {{ $profile->staff_hero_description ?? 'Dedikasi Untuk Mencetak Generasi Unggul' }}
        </p>
    </div>
</div>

<div x-data="{
    detailModalOpen: false,
    selectedTeacher: null,
    openDetail(teacher) {
        this.selectedTeacher = teacher;
        this.detailModalOpen = true;
        document.body.style.overflow = 'hidden';
    },
    closeDetail() {
        this.detailModalOpen = false;
        document.body.style.overflow = 'auto';
    }
}" class="bg-slate-50 py-24 space-y-32">
    <!-- KEPALA SEKOLAH / KEPALA YAYASAN -->
    <section class="max-w-7xl mx-auto px-6">
        <div class="text-center space-y-4 mb-16">
            <span class="text-[10px] font-bold text-green-700 uppercase tracking-[0.3em]">Pimpinan Lembaga</span>
            <h2 class="text-4xl font-extrabold text-slate-900 tracking-tight">{{ $profile->principal_title ?? 'Kepala Yayasan' }}</h2>
        </div>
        
        <div class="flex justify-center">
            <div class="group relative bg-white p-4 rounded-[40px] shadow-2xl shadow-slate-200/50 border border-slate-100 max-w-sm transition-transform hover:scale-[1.02] duration-500">
                <div class="relative aspect-[4/5] overflow-hidden rounded-[32px] mb-8">
                    @if($profile && $profile->principal_photo)
                        <img src="{{ asset('storage/' . $profile->principal_photo) }}" alt="Pimpinan" class="w-full h-full object-cover">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($profile->principal_name ?? 'Arip Budiman Muslim') }}&color=1e3a8a&background=e2e8f0&size=512" alt="Pimpinan" class="w-full h-full object-cover">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/40 to-transparent"></div>
                </div>
                <div class="text-center pb-6">
                    <h3 class="text-2xl font-bold text-slate-900 mb-1">{{ $profile->principal_name ?? 'Arip Budiman Muslim, S.Pd.I.' }}</h3>
                    <p class="text-sm font-semibold text-slate-500 uppercase tracking-widest">{{ $profile->principal_title ?? 'Kepala Yayasan' }}</p>
                </div>
                <!-- Mini Logo Decoration -->
                <div class="absolute bottom-10 right-10 h-10 w-10 bg-green-600 rounded-full border-4 border-white shadow-lg flex items-center justify-center">
                    <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" /></svg>
                </div>
            </div>
        </div>
    </section>

    <!-- MANAJEMEN SEKOLAH -->
    <section class="max-w-7xl mx-auto px-6">
        <div class="text-center space-y-4 mb-16">
            <span class="text-[10px] font-bold text-green-700 uppercase tracking-[0.3em]">Unit Kerja</span>
            <h2 class="text-4xl font-extrabold text-slate-900 tracking-tight">Manajemen Sekolah</h2>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($management as $item)
            @php
                $itemData = [
                    'name' => $item->name . ($item->title ? ', ' . $item->title : ''),
                    'position' => $item->position ?? 'Staff Manajemen',
                    'subject' => $item->subject ?? 'Manajemen',
                    'nip' => $item->nip ?? '',
                    'rank' => $item->rank ?? '',
                    'quote' => $item->quote ?? '',
                    'bio' => $item->bio ?? '',
                    'photo' => $item->photo ? asset('storage/' . $item->photo) : null,
                ];
            @endphp
            <div @click="openDetail({{ json_encode($itemData) }})"
                 class="group cursor-pointer bg-white p-3 rounded-[32px] shadow-lg shadow-slate-100 border border-slate-50 transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 hover:border-emerald-200">
                <div class="aspect-[4/4] overflow-hidden rounded-[26px] mb-6 shadow-inner bg-slate-100 relative group-hover:scale-[1.02] transition-transform duration-500">
                    @if($item->photo)
                        <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($item->name) }}&color=1e3a8a&background=e2e8f0&size=512" alt="{{ $item->name }}" class="w-full h-full object-cover">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-center pb-3">
                        <span class="text-[10px] font-bold text-white bg-emerald-600/90 px-3 py-1 rounded-full uppercase tracking-wider">Lihat Profil</span>
                    </div>
                </div>
                <div class="text-center pb-4 px-2">
                    <h4 class="text-lg font-bold text-slate-900 mb-1 leading-tight group-hover:text-emerald-700 transition-colors">{{ $item->name }}{{ $item->title ? ', ' . $item->title : '' }}</h4>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $item->position ?? 'Staff Manajemen' }}</p>
                </div>
            </div>
            @empty
                <div class="col-span-full py-12 text-center text-slate-400 italic">Data manajemen belum tersedia.</div>
            @endforelse
        </div>
    </section>

    <!-- TEACHERS SECTION -->
    <section class="max-w-7xl mx-auto px-6 space-y-24">
        <div class="space-y-12">
            <div class="flex items-center justify-between">
                <h3 class="text-2xl font-extrabold text-slate-900">Tenaga Pengajar</h3>
                <div class="h-10 w-10 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" /></svg>
                </div>
            </div>

            @forelse($teachers as $subject => $group)
                <div class="space-y-8">
                    <div class="flex items-center gap-4">
                        <div class="h-px flex-1 bg-slate-200"></div>
                        @php
                            $groupName = $subject ?? 'Umum';
                            if (!Str::contains(strtoupper($groupName), ['TOOLMAN', 'PRODUKTIF', 'GURU', 'KEPALA'])) {
                                $groupName = 'Guru ' . $groupName;
                            }
                        @endphp
                        <h4 class="text-sm font-black text-green-700 uppercase tracking-[0.3em]">{{ $groupName }}</h4>
                        <div class="h-px flex-1 bg-slate-200"></div>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                        @foreach($group as $teacher)
                        @php
                            $teacherData = [
                                'name' => $teacher->name . ($teacher->title ? ', ' . $teacher->title : ''),
                                'position' => $teacher->position ?? 'Tenaga Pengajar',
                                'subject' => $teacher->subject ?? 'Umum',
                                'nip' => $teacher->nip ?? '',
                                'rank' => $teacher->rank ?? '',
                                'quote' => $teacher->quote ?? '',
                                'bio' => $teacher->bio ?? '',
                                'photo' => $teacher->photo ? asset('storage/' . $teacher->photo) : null,
                            ];
                        @endphp
                        <div @click="openDetail({{ json_encode($teacherData) }})"
                             class="group cursor-pointer bg-white p-3 rounded-[32px] shadow-lg shadow-slate-100 border border-slate-50 transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 hover:border-emerald-200 flex flex-col h-full relative">
                            
                            <!-- Badge Klik Detail -->
                            <div class="absolute top-5 right-5 z-20 opacity-0 group-hover:opacity-100 transition-opacity bg-emerald-600/90 text-white p-2 rounded-full shadow-md backdrop-blur-xs">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </div>

                            <!-- Photo Container -->
                            <div class="aspect-[4/5] overflow-hidden rounded-[26px] mb-5 shadow-inner bg-slate-100 relative transition-transform duration-500 group-hover:scale-[1.02]">
                                @if($teacher->photo)
                                    <img src="{{ asset('storage/' . $teacher->photo) }}" alt="{{ $teacher->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-50 to-slate-100 text-slate-300">
                                        <svg class="w-20 h-20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-center pb-4">
                                    <span class="text-[11px] font-bold text-white bg-emerald-600/90 px-3 py-1 rounded-full shadow-sm tracking-wider uppercase">Lihat Biodata</span>
                                </div>
                            </div>
                            
                            <!-- Info Container -->
                            <div class="text-center pb-4 px-2 space-y-2 flex-grow flex flex-col justify-center">
                                <h5 class="text-base font-bold text-slate-900 leading-tight group-hover:text-emerald-700 transition-colors">{{ $teacher->name }}{{ $teacher->title ? ', ' . $teacher->title : '' }}</h5>
                                
                                <div class="space-y-1">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                        @if($teacher->nip) NIP. {{ $teacher->nip }} @endif
                                        @if($teacher->nip && $teacher->rank) • @endif
                                        @if($teacher->rank) GOL. {{ $teacher->rank }} @endif
                                    </p>
                                    <p class="text-[9px] font-black text-green-700 uppercase tracking-[0.2em] pt-1">
                                        {{ $teacher->position ?? 'Tenaga Pengajar' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-slate-400 italic">Data guru belum tersedia.</div>
            @endforelse
        </div>
    </section>

    <!-- MODAL DETAIL BIODATA GURU (SESUAI GAMBAR 1) -->
    <div x-show="detailModalOpen"
         x-cloak
         class="fixed inset-0 z-[9999] overflow-y-auto"
         style="display: none;">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-950/85 backdrop-blur-sm transition-opacity"
             @click="closeDetail()"></div>

        <!-- Dialog Wrapper: Presisi di tengah layar (vertikal & horizontal) untuk Mobile & Desktop -->
        <div class="fixed inset-0 flex items-center justify-center p-3.5 sm:p-6 z-10 pointer-events-none">
            <div class="relative w-full max-w-lg sm:max-w-2xl bg-[#0f172a] text-slate-100 rounded-[28px] sm:rounded-[36px] shadow-2xl border border-slate-800 flex flex-col max-h-[88vh] sm:max-h-[85vh] overflow-hidden pointer-events-auto my-auto"
                 @click.away="closeDetail()"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-90 translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-90 translate-y-2">
                
                <!-- Close Button -->
                <button @click="closeDetail()"
                        class="absolute top-4 right-4 sm:top-5 sm:right-5 z-20 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-slate-800/90 hover:bg-slate-700 text-slate-400 hover:text-white flex items-center justify-center transition-all shadow-md">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <div class="p-5 sm:p-8 space-y-5 sm:space-y-6 overflow-y-auto overscroll-contain">
                    <!-- Header Card: Foto, Nama, Jabatan, & Quote Singkat -->
                    <div class="flex flex-col items-center text-center gap-3.5 sm:gap-4 pb-5 border-b border-slate-800/80">
                        <div class="w-24 h-28 sm:w-28 sm:h-32 rounded-2xl overflow-hidden shrink-0 bg-slate-800 border-2 border-emerald-500/30 shadow-lg">
                            <template x-if="selectedTeacher && selectedTeacher.photo">
                                <img :src="selectedTeacher.photo" :alt="selectedTeacher.name" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!selectedTeacher || !selectedTeacher.photo">
                                <div class="w-full h-full flex items-center justify-center bg-slate-800 text-slate-500">
                                    <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                </div>
                            </template>
                        </div>

                        <div class="space-y-2 w-full max-w-md">
                            <h3 class="text-xl sm:text-2xl font-black text-white font-outfit" x-text="selectedTeacher ? selectedTeacher.name : ''"></h3>
                            <div class="flex flex-wrap items-center justify-center gap-2">
                                <span class="text-[11px] sm:text-xs font-bold text-emerald-400 bg-emerald-950/60 border border-emerald-800/50 px-2.5 py-0.5 rounded-full uppercase tracking-wider"
                                      x-text="selectedTeacher ? selectedTeacher.position : 'Tenaga Pengajar'"></span>
                                <template x-if="selectedTeacher && selectedTeacher.subject && selectedTeacher.subject !== 'Umum'">
                                    <span class="text-[11px] sm:text-xs text-slate-400 font-medium" x-text="'Mata Pelajaran: ' + selectedTeacher.subject"></span>
                                </template>
                            </div>
                            <template x-if="selectedTeacher && (selectedTeacher.nip || selectedTeacher.rank)">
                                <p class="text-[11px] text-slate-400 tracking-wider">
                                    <span x-show="selectedTeacher.nip" x-text="'NIP. ' + selectedTeacher.nip"></span>
                                    <span x-show="selectedTeacher.nip && selectedTeacher.rank"> • </span>
                                    <span x-show="selectedTeacher.rank" x-text="'GOL. ' + selectedTeacher.rank"></span>
                                </p>
                            </template>
                            <!-- Quote / Deskripsi Ringkas -->
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed pt-1"
                               x-text="selectedTeacher && selectedTeacher.quote ? selectedTeacher.quote : (selectedTeacher ? selectedTeacher.name + ' merupakan sosok pendidik yang penuh kasih sayang, sabar, dan berdedikasi dalam mendampingi tumbuh kembang anak didik di RA & KOBER AL-IKHWAN.' : '')">
                            </p>
                        </div>
                    </div>

                    <!-- Bagian Biografi Lengkap -->
                    <div class="space-y-2.5 text-left">
                        <h4 class="text-xs sm:text-sm font-extrabold text-white tracking-wider uppercase flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Biografi:
                        </h4>
                        <div class="text-xs sm:text-sm text-slate-300 leading-relaxed space-y-3 font-normal text-justify sm:text-left">
                            <template x-if="selectedTeacher && selectedTeacher.bio">
                                <div class="whitespace-pre-line" x-text="selectedTeacher.bio"></div>
                            </template>
                            <template x-if="!selectedTeacher || !selectedTeacher.bio">
                                <div class="space-y-2.5 text-slate-300">
                                    <p>
                                        <span x-text="selectedTeacher ? selectedTeacher.name : ''"></span> adalah seorang pendidik yang memiliki semangat tinggi dalam dunia pendidikan anak usia dini. Beliau percaya bahwa setiap anak memiliki potensi dan keunikan masing-masing yang perlu dikembangkan melalui pembelajaran yang menyenangkan.
                                    </p>
                                    <p>
                                        Dengan penuh kesabaran dan kasih sayang, beliau berusaha menciptakan suasana belajar yang nyaman, kreatif, dan interaktif. Beliau juga senantiasa membimbing anak-anak untuk menjadi pribadi yang mandiri, percaya diri, berakhlak baik, serta memiliki rasa ingin tahu yang tinggi.
                                    </p>
                                    <p>
                                        Baginya, mendidik anak bukan sekadar mengajar, tetapi juga menjadi bagian dari perjalanan mereka dalam mengenal dunia.
                                    </p>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Footer Action Modal -->
                    <div class="pt-3 border-t border-slate-800/80 flex justify-center sm:justify-end">
                        <button type="button" @click="closeDetail()"
                                class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs uppercase tracking-wider transition-colors text-center">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
