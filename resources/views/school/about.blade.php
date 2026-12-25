@extends('layouts.landing')

@section('title', 'Tentang Kami')

@section('content')
<div class="bg-white min-h-screen">
    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 md:pt-40 md:pb-28 flex flex-col justify-center overflow-hidden bg-[#0D2461]">
        <!-- Background Overlay Image -->
        <div class="absolute inset-0 z-0">
             @if($profile && $profile->about_hero_image)
                 <img src="{{ asset('storage/' . $profile->about_hero_image) }}" alt="Tentang RA & KOBER AL-IKHWAN" class="w-full h-full object-cover opacity-25">
             @else
                 <img src="{{ asset('images/school-building.jpg') }}" onerror="this.src='https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format&fit=crop'" alt="RA & KOBER AL-IKHWAN Building" class="w-full h-full object-cover opacity-25">
             @endif
             <div class="absolute inset-0 bg-gradient-to-b from-[#0D2461]/90 via-[#0D2461]/80 to-[#0D2461]"></div>
        </div>

        <!-- Ambient Glow Decoration -->
        <div class="absolute inset-0 z-0 pointer-events-none opacity-20">
            <div class="absolute top-0 right-1/4 w-96 h-96 bg-green-500 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-blue-500 rounded-full blur-[120px]"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center w-full">
            <span class="inline-block py-1.5 px-4 rounded-full bg-green-500/10 border border-green-400/30 text-green-400 font-bold uppercase tracking-[0.25em] text-[10px] md:text-xs mb-6">
                Profil & Informasi Lembaga
            </span>
            <h1 class="text-3xl sm:text-5xl md:text-6xl font-black text-white font-outfit uppercase tracking-tight leading-tight md:leading-tight mb-6 max-w-4xl mx-auto">
                {!! $profile->about_hero_title ?? 'Membangun Generasi Islami yang Berkarakter' !!}
            </h1>
            <p class="text-sm sm:text-base md:text-lg text-blue-100/90 max-w-2xl mx-auto leading-relaxed mb-10 font-inter">
                {{ $profile->about_hero_description ?? 'Membimbing dan mendidik putra-putri usia dini dengan nilai-nilai islami, kemandirian, dan kasih sayang untuk masa depan yang gemilang.' }}
            </p>

            <!-- Stats Bar (Normal in flow, no translate overlap) -->
            @php
                $statsSiswaAbout = (int) preg_replace('/\D/', '', (string) \App\Models\Setting::getByKey('stats_siswa_count', '90')) ?: 90;
                $statsPengajarAbout = (int) preg_replace('/\D/', '', (string) \App\Models\Setting::getByKey('stats_pengajar_count', '15')) ?: 15;
            @endphp
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl sm:rounded-3xl p-5 sm:p-8 max-w-4xl mx-auto grid grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8 shadow-2xl border border-white/15">
                <div class="flex flex-col items-center border-r border-white/15 last:border-0"
                    x-data="{ count: 0, target: {{ $statsSiswaAbout }} }"
                    x-init="let start = 0; let duration = 1500; let step = target / (duration / 16); let interval = setInterval(() => { start += step; if(start >= target) { count = target; clearInterval(interval); } else { count = Math.floor(start); } }, 16)">
                    <h3 class="text-2xl sm:text-4xl font-black text-white font-outfit mb-1" x-text="count + '+'">{{ $statsSiswaAbout }}+</h3>
                    <p class="text-[10px] sm:text-xs text-green-300 font-bold uppercase tracking-widest text-center">
                        Peserta Didik
                    </p>
                </div>

                <div class="flex flex-col items-center md:border-r border-white/15 last:border-0"
                    x-data="{ count: 0, target: {{ $statsPengajarAbout }} }"
                    x-init="let start = 0; let duration = 1500; let step = target / (duration / 16); let interval = setInterval(() => { start += step; if(start >= target) { count = target; clearInterval(interval); } else { count = Math.floor(start); } }, 16)">
                    <h3 class="text-2xl sm:text-4xl font-black text-white font-outfit mb-1" x-text="count + ''">{{ $statsPengajarAbout }}</h3>
                    <p class="text-[10px] sm:text-xs text-green-300 font-bold uppercase tracking-widest text-center">
                        Pendidik & Staf
                    </p>
                </div>

                <div class="col-span-2 md:col-span-1 flex flex-col items-center pt-2 md:pt-0 border-t md:border-t-0 border-white/15"
                    x-data="{ count: 0, target: 100 }"
                    x-init="let start = 0; let duration = 1500; let step = target / (duration / 16); let interval = setInterval(() => { start += step; if(start >= target) { count = target; clearInterval(interval); } else { count = Math.floor(start); } }, 16)">
                    <h3 class="text-2xl sm:text-4xl font-black text-white font-outfit mb-1" x-text="count + '%'">100%</h3>
                    <p class="text-[10px] sm:text-xs text-green-300 font-bold uppercase tracking-widest text-center">
                        Pendidikan Islami
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi & Misi Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-5xl font-extrabold text-[#0D2461] mb-4 font-outfit relative inline-block">
                Visi & Misi Kami
                <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-24 h-1.5 bg-gray-200 rounded-full"></div>
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mt-20">
                <!-- Visi Card -->
                <div class="bg-[#F8F9FB] rounded-[2rem] p-12 text-left shadow-sm border border-gray-100 hover:shadow-lg transition-all duration-300">
                    <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mb-8">
                        <svg class="w-8 h-8 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-extrabold text-[#0D2461] mb-6 font-outfit">Visi RA & KOBER AL-IKHWAN</h3>
                    <p class="text-gray-600 leading-relaxed text-lg font-inter italic">
                        "{{ $profile->vision ?? 'Menjadi lembaga pendidikan anak usia dini (Raudhatul Athfal) yang unggul, berakhlak mulia, cerdas, kreatif, mandiri, serta berlandaskan nilai-nilai Qurani.' }}"
                    </p>
                </div>

                <!-- Misi Card -->
                <div class="bg-[#F8F9FB] rounded-[2rem] p-12 text-left shadow-sm border border-gray-100 hover:shadow-lg transition-all duration-300">
                    <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mb-8">
                        <svg class="w-8 h-8 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"></path></svg>
                    </div>
                    <h3 class="text-2xl font-extrabold text-[#0D2461] mb-6 font-outfit">Misi RA & KOBER AL-IKHWAN</h3>
                    <ul class="space-y-4 text-gray-600 font-inter">
                        @if($profile && $profile->mission)
                            @foreach($profile->mission as $m)
                                <li class="flex items-start gap-3">
                                    <span class="text-green-600 mt-1"><svg class="w-5 h-5 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></span>
                                    <span>{{ $m }}</span>
                                </li>
                            @endforeach
                        @else
                            <li class="flex items-start gap-4">
                                <span class="text-green-600 mt-1"><svg class="w-5 h-5 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></span>
                                <span>Menanamkan akidah, akhlakul karimah, dan pembiasaan ibadah praktis sejak usia dini.</span>
                            </li>
                            <li class="flex items-start gap-4">
                                <span class="text-green-600 mt-1"><svg class="w-5 h-5 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></span>
                                <span>Mengembangkan potensi kecerdasan, motorik, bahasa, dan kreativitas anak melalui bermain sambil belajar.</span>
                            </li>
                            <li class="flex items-start gap-4">
                                <span class="text-green-600 mt-1"><svg class="w-5 h-5 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></span>
                                <span>Menciptakan lingkungan belajar yang aman, ramah anak, dan penuh kasih sayang.</span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Sambutan Section -->
    <section class="py-24 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center gap-16 md:gap-24">
                <div class="w-full md:w-[40%] relative">
                    <div class="relative z-10 rounded-[2.5rem] overflow-hidden shadow-2xl aspect-[4/5]">
                        @if($profile && $profile->principal_photo)
                            <img src="{{ asset('storage/' . $profile->principal_photo) }}" alt="Kepala Yayasan" class="w-full h-full object-cover">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($profile->principal_name ?? 'Arip Budiman Muslim') }}&color=1e3a8a&background=e2e8f0&size=512" alt="Kepala Yayasan" class="w-full h-full object-cover grayscale">
                        @endif
                    </div>
                    <!-- Decorative back frame -->
                    <div class="absolute -top-4 -left-4 w-full h-full border-2 border-gray-200 rounded-[2.5rem] z-0"></div>
                </div>
                
                <div class="w-full md:w-[60%]">
                    <div class="text-gray-400 font-bold tracking-[0.2em] uppercase text-xs mb-4">Sambutan Hangat</div>
                    <h2 class="text-3xl md:text-5xl font-extrabold text-[#0D2461] mb-8 font-outfit">Pesan dari {{ $profile->principal_title ?? 'Kepala Yayasan' }}</h2>
                    <div class="text-gray-600 mb-10 font-inter leading-relaxed text-lg italic">
                        @if($profile && $profile->principal_message)
                            {!! nl2br(e($profile->principal_message)) !!}
                        @else
                            <p class="mb-6">"Selamat datang di RA & KOBER AL-IKHWAN. Kami berkomitmen untuk memberikan layanan pendidikan terbaik yang menanamkan nilai-nilai karakter, akhlak mulia, serta membimbing tumbuh kembang anak secara optimal."</p>
                            <p>"Kami berkomitmen untuk terus berinovasi dalam metode pembelajaran sesuai dengan dinamika dan kompetensi yang dibutuhkan oleh bidang guru, pemangku kepentingan dan lembaga negara bangsa."</p>
                        @endif
                    </div>
                    <div>
                        <h4 class="text-xl font-extrabold text-gray-900 font-outfit uppercase">{{ $profile->principal_name ?? 'Arip Budiman Muslim, S.Pd.I.' }}</h4>
                        <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-1">{{ $profile->principal_title ?? 'Kepala Yayasan' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tata Tertib Sekolah Section -->
    <section class="py-24 bg-[#FBFCFE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block py-1.5 px-4 rounded-full bg-blue-100 text-blue-800 font-bold text-xs uppercase tracking-widest border border-blue-200 mb-3">Ketertiban &amp; Kedisiplinan</span>
                <h2 class="text-3xl md:text-5xl font-extrabold text-[#0D2461] mb-4 font-outfit uppercase">TATA TERTIB SEKOLAH</h2>
                <p class="text-gray-500 font-medium font-inter max-w-2xl mx-auto">Pedoman tata tertib dan kedisiplinan yang wajib dipatuhi oleh seluruh siswa RA & KOBER AL-IKHWAN demi terciptanya lingkungan belajar yang islami, nyaman, dan berkarakter.</p>
            </div>

            @php
                $tataTertibList = [
                    'Siswa harus sudah hadir di sekolah 15 menit sebelum bel berbunyi.',
                    'Berbaris dengan tertib di depan kelas yang diatur oleh guru atau ketua kelas.',
                    'Sebelum pelajaran dimulai siswa berdo’a dilanjutkan dengan hafalan surat-surat pendek Al-Qur’an.',
                    'Siswa harus mengikuti Upacara Bendera di sekolah setiap hari.',
                    'Siswa harus memakai pakaian seragam sekolah yang sudah ditentukan.',
                    'Siswa harus mengikuti kegiatan praktek shalat dan senam kesehatan jasmani yang ditentukan oleh sekolah.',
                    'Siswa tidak diperkenankan berkuku panjang dan berambut gondrong. Dan bagi siswa perempuan dilarang memakai perhiasan yang berharga ke sekolah.',
                    'Siswa selalu hormat kepada guru dan tamu yang hadir di sekolah.',
                    'Bila tidak masuk sekolah, orangtua/wali siswa harus memberitahukan secara lisan atau tulisan.',
                    'Peliharalah buku dan alat kelengkapan milik sekolah dan siswa dengan baik.',
                    'Harus membantu menjaga kebersihan sekolah dan membuang sampah harus pada tempatnya.',
                    'Bersihkan/siram kembali WC setelah selesai buang air kecil/besar.',
                    'Dilarang mencoret-coret bangku, meja, pintu, jendela, lemari dan tembok sekolah.',
                    'Jaga dan peliharalah tanaman yang ada di sekolah.',
                    'Tidak dibenarkan membawa uang jajan berlebihan, sebaiknya ditabungkan.',
                    'Harus menjaga nama baik sekolah di mana pun berada.',
                    'Dilarang membawa mainan atau benda tajam sejenis yang dapat mengganggu proses belajar mengajar berlangsung.',
                    'Siswa harus patuh kepada tata tertib yang ditetapkan sekolah.',
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-6xl mx-auto">
                @foreach($tataTertibList as $index => $item)
                <div class="p-4 sm:p-5 bg-white rounded-2xl border border-slate-200/80 hover:border-blue-500 hover:shadow-lg transition-all duration-300 flex items-start gap-4 group">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-[#0D2461] to-blue-700 text-white font-extrabold text-sm sm:text-base flex items-center justify-center shrink-0 shadow-md shadow-blue-900/20 group-hover:scale-105 transition-transform">
                        {{ $index + 1 }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs sm:text-sm font-semibold text-slate-800 leading-relaxed font-inter group-hover:text-blue-950 transition-colors">
                            {{ $item }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Fasilitas Section -->
    @if(isset($facilities) && $facilities->count() > 0)
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl md:text-5xl font-extrabold text-[#0D2461] mb-4 font-outfit uppercase">Fasilitas Unggulan</h2>
                    <p class="text-gray-400 font-medium">Fasilitas terbaik untuk mendukung kegiatan belajar dan bermain anak RA & KOBER AL-IKHWAN.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($facilities as $facility)
                <div class="group relative rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500">
                    @if($facility->image)
                    <img src="{{ asset('storage/' . $facility->image) }}" alt="{{ $facility->name }}" class="w-full h-[450px] object-cover group-hover:scale-105 transition-transform duration-700">
                    @else
                    <div class="w-full h-[450px] bg-[#0D2461]/10 flex items-center justify-center">
                        <svg class="w-20 h-20 text-[#0D2461]/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0D2461]/90 via-transparent to-transparent"></div>
                    <div class="absolute bottom-8 left-8 right-8">
                        <h3 class="text-2xl font-extrabold text-white mb-2 font-outfit uppercase tracking-tight">{{ $facility->name }}</h3>
                        <p class="text-gray-300 text-sm font-inter line-clamp-2">{{ $facility->description }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</div>
@endsection
