<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50 dark:bg-slate-900 transition-colors duration-300"
      x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches) }" 
      x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))"
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - RA & KOBER AL-IKHWAN Dashboard</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script>
        document.addEventListener('alpine:init', () => {
            console.log('Alpine initialized in Dashboard');
        });
        window.onload = () => {
            console.log('Window loaded in Dashboard, Alpine:', window.Alpine ? 'found' : 'missing');
        };
    </script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
    <script>
        if (localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="h-full font-sans antialiased text-gray-900 dark:text-gray-100 transition-colors duration-300">
    <div x-data="{ sidebarOpen: false }" class="min-h-full bg-slate-50 dark:bg-slate-900 transition-colors duration-300">
        <!-- Off-canvas menu for mobile -->
        <div x-show="sidebarOpen" x-cloak class="relative z-50 lg:hidden" role="dialog" aria-modal="true">
            <div x-show="sidebarOpen" 
                 x-cloak                 x-transition:enter="transition-opacity ease-linear duration-300" 
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100" 
                 x-transition:leave="transition-opacity ease-linear duration-300" 
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0" 
                 class="fixed inset-0 bg-gray-900/80"></div>

            <div class="fixed inset-0 flex">
                <div x-show="sidebarOpen" 
                     x-transition:enter="transition ease-in-out duration-300 transform" 
                     x-transition:enter-start="-translate-x-full" 
                     x-transition:enter-end="translate-x-0" 
                     x-transition:leave="transition ease-in-out duration-300 transform" 
                     x-transition:leave-start="translate-x-0" 
                     x-transition:leave-end="-translate-x-full" 
                     class="relative mr-16 flex w-full max-w-xs flex-1">
                    
                    <div class="absolute left-full top-0 flex w-16 justify-center pt-5">
                        <button @click="sidebarOpen = false" type="button" class="-m-2.5 p-2.5">
                            <span class="sr-only">Close sidebar</span>
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <!-- Sidebar content -->
                    <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-slate-900 px-6 pb-4 ring-1 ring-white/10">
                        <div class="flex h-20 shrink-0 items-center gap-3">
                            <img class="h-10 w-auto" src="{{ asset('images/logo.png') }}" alt="Logo RA & KOBER AL-IKHWAN">
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-white uppercase tracking-wider">RA &amp; KOBER AL-IKHWAN</span>
                                <span class="text-[10px] text-slate-400 uppercase tracking-widest">Dashboard Panel</span>
                            </div>
                        </div>
                        <nav class="flex flex-1 flex-col">
                            <ul role="list" class="flex flex-1 flex-col gap-y-7">
                                @include('layouts.partials.dashboard-nav')
                                <li class="mt-auto -mx-2">
                                    <form method="POST" action="{{ route('logout') }}" onsubmit="showLogoutSplash(event, this)">
                                        @csrf
                                        <button type="submit" class="group flex w-full gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 text-slate-400 hover:bg-slate-800 hover:text-white">
                                            <svg class="h-6 w-6 shrink-0 text-slate-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
                                            Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!-- Static sidebar for desktop -->
        <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-72 lg:flex-col">
            <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-slate-900 px-6 pb-4 ring-1 ring-white/10">
                <div class="flex h-20 shrink-0 items-center gap-3 border-b border-white/5 mx-[-1.5rem] px-6">
                    <img class="h-10 w-auto" src="{{ asset('images/logo.png') }}" alt="Logo RA & KOBER AL-IKHWAN">
                    <div class="flex flex-col">
                        <span class="text-xs font-bold text-white uppercase tracking-wider">
                           @if(auth()->user()->hasRole(['super_admin', 'super-admin'])) SUPER ADMIN PANEL
                           @elseif(auth()->user()->hasRole('admin')) ADMIN PANEL
                           @elseif(auth()->user()->hasRole('guru')) GURU PANEL
                           @else MURID BARU PANEL @endif
                        </span>
                        <span class="text-[10px] text-slate-400 uppercase tracking-widest">RA &amp; KOBER AL-IKHWAN Dashboard</span>
                    </div>
                </div>
                <nav class="flex flex-1 flex-col mt-4">
                    <ul role="list" class="flex flex-1 flex-col gap-y-7">
                        @include('layouts.partials.dashboard-nav')
                        <li class="mt-auto -mx-2 border-t border-white/5 pt-4">
                            <form method="POST" action="{{ route('logout') }}" onsubmit="showLogoutSplash(event, this)">
                                @csrf
                                <button type="submit" class="group flex w-full gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 text-slate-400 hover:bg-slate-800 hover:text-white transition-colors">
                                    <svg class="h-6 w-6 shrink-0 text-slate-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <div class="lg:pl-72">
            <div class="sticky top-0 z-40 flex h-16 shrink-0 items-center gap-x-4 border-b border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8 transition-colors duration-300">
                <button @click="sidebarOpen = true" type="button" class="-m-2.5 p-2.5 text-gray-700 dark:text-slate-300 lg:hidden focus:outline-none">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                </button>

                <!-- Breadcrumbs/Search area placeholder -->
                <div class="flex flex-1 gap-x-2 sm:gap-x-4 self-stretch lg:gap-x-6 h-full items-center min-w-0">
                    <div class="flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400 min-w-0">
                        <span class="hover:text-slate-700 dark:hover:text-slate-200 cursor-pointer hidden sm:inline">Dashboard</span>
                        <svg class="h-3.5 w-3.5 text-slate-300 dark:text-slate-600 hidden sm:inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        <span class="text-slate-900 dark:text-white font-semibold truncate max-w-[140px] sm:max-w-xs">@yield('title')</span>
                    </div>
                    <!-- Logout Button (beside Dashboard breadcrumb) -->
                    <form method="POST" action="{{ route('logout') }}" class="ml-auto sm:ml-4">
                        @csrf
                        <button type="submit" class="flex items-center gap-1 px-2.5 py-1.5 sm:px-3 text-xs font-semibold text-red-500 hover:text-red-700 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors border border-red-200 dark:border-red-800/40">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>

                <div class="flex items-center gap-x-3 sm:gap-x-4 lg:gap-x-5">
                    @auth
                    @if(Auth::user()->hasRole(['super_admin', 'super-admin', 'admin']))
                    <!-- Notification Bell SPMB & Permintaan Reset -->
                    <div x-data="{
                        openNotif: false,
                        pendingCount: {{ \App\Models\PpdbApplication::where('status', 'pending')->count() }},
                        recentItems: [],
                        dismissedIds: JSON.parse(localStorage.getItem('spmb_dismissed_ids') || '[]'),
                        readIds: JSON.parse(localStorage.getItem('spmb_read_ids') || '[]'),

                        get activeItems() {
                            return this.recentItems.filter(item => !this.dismissedIds.includes(item.id));
                        },

                        get unreadCount() {
                            // Hitung pendaftar yang belum dibaca dan belum dihapus
                            const unreadActive = this.activeItems.filter(item => !this.readIds.includes(item.id)).length;
                            // Jika ada selisih pending count global dengan item yang sudah di-dismiss
                            return Math.max(0, unreadActive);
                        },

                        markAllRead() {
                            this.recentItems.forEach(item => {
                                if (!this.readIds.includes(item.id)) {
                                    this.readIds.push(item.id);
                                }
                            });
                            localStorage.setItem('spmb_read_ids', JSON.stringify(this.readIds));
                        },

                        clearAllNotif() {
                            this.recentItems.forEach(item => {
                                if (!this.dismissedIds.includes(item.id)) {
                                    this.dismissedIds.push(item.id);
                                }
                            });
                            localStorage.setItem('spmb_dismissed_ids', JSON.stringify(this.dismissedIds));
                        },

                        init() {
                            // Listen custom event dari tracker
                            window.addEventListener('spmb-update', (e) => {
                                if (e.detail) {
                                    this.pendingCount = e.detail.pending_count;
                                    if (e.detail.recent_pending) {
                                        this.recentItems = e.detail.recent_pending;
                                    }
                                }
                            });
                        }
                    }" class="relative">
                        <button @click="openNotif = !openNotif" 
                                class="relative p-2 text-slate-500 hover:text-green-700 hover:bg-green-50 dark:text-slate-400 dark:hover:text-green-400 dark:hover:bg-slate-800 rounded-xl transition-all focus:outline-none"
                                title="Notifikasi Pendaftaran SPMB">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <!-- Badge Count (Unread) -->
                            <span x-show="unreadCount > 0" 
                                  class="absolute top-1 right-1 flex h-4 min-w-[16px] px-1 items-center justify-center rounded-full bg-red-600 text-[10px] font-black text-white shadow-md animate-pulse">
                                <span x-text="unreadCount > 99 ? '99+' : unreadCount"></span>
                            </span>
                        </button>

                        <!-- Dropdown Menu Notifikasi -->
                        <div x-show="openNotif" 
                             @click.away="openNotif = false"
                             x-cloak
                             x-transition:enter="transition ease-out duration-150" 
                             x-transition:enter-start="transform opacity-0 scale-95" 
                             x-transition:enter-end="transform opacity-100 scale-100" 
                             x-transition:leave="transition ease-in duration-100" 
                             x-transition:leave-start="transform opacity-100 scale-100" 
                             x-transition:leave-end="transform opacity-0 scale-95" 
                             class="absolute right-0 z-50 mt-2 w-80 sm:w-96 origin-top-right rounded-2xl bg-white dark:bg-slate-800 p-3 shadow-2xl ring-1 ring-black/5 dark:ring-white/10 focus:outline-none">
                            
                            <!-- Header Dropdown -->
                            <div class="flex items-center justify-between pb-2 mb-2 border-b border-slate-100 dark:border-slate-700">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500" :class="unreadCount > 0 ? 'animate-ping' : ''"></span>
                                    <h4 class="text-xs font-black uppercase tracking-wider text-slate-800 dark:text-white">Pendaftaran SPMB</h4>
                                </div>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300" x-text="pendingCount + ' Perlu Verifikasi'"></span>
                            </div>

                            <!-- Tombol Aksi: Tandai Semua & Hapus Semua -->
                            <div class="flex items-center justify-between px-1 py-1.5 mb-2 bg-slate-50 dark:bg-slate-700/50 rounded-xl border border-slate-100 dark:border-slate-600/50 text-[11px]">
                                <button type="button" 
                                        @click="markAllRead()"
                                        class="inline-flex items-center gap-1 font-bold text-slate-600 hover:text-green-700 dark:text-slate-300 dark:hover:text-green-400 px-2 py-1 rounded-lg hover:bg-white dark:hover:bg-slate-800 transition-all">
                                    <svg class="w-3.5 h-3.5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>Tandai Semua Dibaca</span>
                                </button>

                                <button type="button" 
                                        @click="clearAllNotif()"
                                        class="inline-flex items-center gap-1 font-bold text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 px-2 py-1 rounded-lg hover:bg-white dark:hover:bg-slate-800 transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    <span>Hapus Semua</span>
                                </button>
                            </div>

                            <!-- Daftar Notifikasi -->
                            <div class="space-y-2 max-h-72 overflow-y-auto">
                                <template x-if="activeItems.length === 0">
                                    <div class="py-8 text-center text-xs text-slate-400">
                                        <svg class="w-9 h-9 mx-auto mb-2 text-slate-300 dark:text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        Tidak ada notifikasi pendaftaran yang belum dibaca/dihapus.
                                    </div>
                                </template>

                                <template x-for="item in activeItems" :key="item.id">
                                    <a :href="'{{ url('/super-admin/ppdb-applications') }}/' + item.id" 
                                       @click="if (!readIds.includes(item.id)) { readIds.push(item.id); localStorage.setItem('spmb_read_ids', JSON.stringify(readIds)); }"
                                       :class="readIds.includes(item.id) ? 'bg-white dark:bg-slate-800 opacity-75' : 'bg-green-50/70 dark:bg-green-950/20 border-green-200 dark:border-green-800'"
                                       class="block p-2.5 rounded-xl border border-slate-100 dark:border-slate-700 hover:bg-green-50 dark:hover:bg-green-900/30 transition-all group relative">
                                        
                                        <!-- Titik status belum dibaca -->
                                        <span x-show="!readIds.includes(item.id)" 
                                              class="absolute top-3 right-2.5 w-2 h-2 rounded-full bg-green-500 shadow-sm"></span>

                                        <div class="flex items-start justify-between gap-2 pr-3">
                                            <div class="min-w-0 flex-1">
                                                <p class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-green-700 truncate" x-text="item.full_name"></p>
                                                <p class="text-[10px] text-slate-400 font-mono mt-0.5" x-text="item.registration_number"></p>
                                            </div>
                                            <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-md bg-blue-100 text-blue-700 shrink-0" x-text="item.jalur_pendaftaran"></span>
                                        </div>
                                    </a>
                                </template>
                            </div>

                            <!-- Footer Menu -->
                            <div class="pt-2 mt-2 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between gap-2">
                                <a href="{{ route('super_admin.ppdb_applications.index') }}" 
                                   class="flex-1 text-center py-2 px-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition-all shadow-sm">
                                    Lihat Semua Pendaftar &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endauth

                    <!-- Theme Toggle -->
                    <button @click="darkMode = !darkMode" class="text-slate-400 hover:text-slate-600 dark:hover:text-amber-400 transition-colors focus:outline-none">
                        <svg x-show="!darkMode" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                        <svg x-show="darkMode" x-cloak class="h-6 w-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </button>

                    <div class="h-6 w-px bg-gray-200 dark:bg-slate-700" aria-hidden="true"></div>

                    <!-- User Dropdown -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" type="button" class="-m-1.5 flex items-center p-1.5" id="user-menu-button">
                            <span class="sr-only">Open user menu</span>
                            <div class="flex items-center gap-3">
                                <div class="flex flex-col text-right hidden sm:flex">
                                <span class="text-xs font-semibold text-slate-900 dark:text-white leading-none">{{ Auth::user()->name }}</span>
                                <span class="text-[10px] text-emerald-500 font-medium uppercase tracking-tight">Project Online</span>
                            </div>
                            <div class="h-9 w-9 rounded-lg bg-green-600 flex items-center justify-center text-white font-bold shadow-lg shadow-blue-500/20 overflow-hidden">
                                @if(Auth::user()->photo)
                                    <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="" class="h-full w-full object-cover">
                                @else
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                @endif
                            </div>
                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" /></svg>
                        </div>
                    </button>

                    <div x-show="open" 
                         @click.away="open = false"
                         x-transition:enter="transition ease-out duration-100" 
                         x-transition:enter-start="transform opacity-0 scale-95" 
                         x-transition:enter-end="transform opacity-100 scale-100" 
                         x-transition:leave="transition ease-in duration-75" 
                         x-transition:leave-start="transform opacity-100 scale-100" 
                         x-transition:leave-end="transform opacity-0 scale-95" 
                         class="absolute right-0 z-10 mt-2.5 w-48 origin-top-right rounded-xl bg-white dark:bg-slate-800 p-2 shadow-2xl ring-1 ring-black/5 dark:ring-white/10 focus:outline-none overflow-hidden transition-colors duration-300">
                        <div class="px-3 py-2 border-b border-slate-50 dark:border-slate-700/50 mb-1">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Masuk sebagai</p>
                            <p class="text-xs font-semibold text-slate-900 dark:text-white truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-3 py-2 text-xs font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-green-700 dark:hover:text-green-400 rounded-lg transition-colors">
                            <svg class="h-4 w-4 text-slate-400 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            Profil Saya
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 px-3 py-2 text-xs font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-colors">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <main class="py-8 bg-slate-50 dark:bg-slate-900 min-h-[calc(100vh-64px)] transition-colors duration-300">
            <div class="px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
                @yield('content')
            </div>
            
            <footer class="mt-8 border-t border-slate-200 dark:border-slate-800 py-6 px-4 text-center transition-colors duration-300">
                <p class="text-[11px] font-medium text-slate-400 dark:text-slate-500 uppercase tracking-widest">
                        &copy; {{ date('Y') }} RA & KOBER AL-IKHWAN &mdash; Raudhatul Athfal Al-Ikhwan. Hak Cipta Dilindungi.
                    </p>
                </footer>
            </main>
        </div>
    </div>

    {{-- Pop-up notifikasi pendaftaran SPMB BARU (Real-time Tracker) --}}
    @auth
    @if(auth()->user()->hasRole(['super_admin', 'super-admin', 'admin']))
    <div x-data="{
        showPopup: false,
        lastKnownId: {{ \App\Models\PpdbApplication::max('id') ?? 0 }},
        newPendaftarList: [],
        playAudioNotification() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(587.33, ctx.currentTime); // D5
                osc.frequency.exponentialRampToValueAtTime(880, ctx.currentTime + 0.15); // A5
                gain.gain.setValueAtTime(0.3, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.3);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + 0.3);
            } catch(e) {}
        },
        async checkNewPpdb() {
            try {
                const res = await fetch('{{ route('super_admin.ppdb_applications.check_new') }}?last_id=' + this.lastKnownId, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();
                
                // Dispatch event untuk update bell notifikasi
                window.dispatchEvent(new CustomEvent('spmb-update', { detail: data }));

                if (data.has_new && data.new_items && data.new_items.length > 0) {
                    this.newPendaftarList = data.new_items;
                    this.showPopup = true;
                    this.playAudioNotification();
                }

                if (data.latest_id > 0) {
                    this.lastKnownId = data.latest_id;
                }
            } catch (err) {}
        },
        init() {
            // Check setiap 6 detik
            this.checkNewPpdb();
            setInterval(() => this.checkNewPpdb(), 6000);
        }
    }">
        <!-- Popup Floating Card Pendaftaran SPMB Baru -->
        <div x-show="showPopup" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-6 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-6 scale-95"
             class="fixed bottom-6 left-6 z-50 w-84 sm:w-96 bg-white dark:bg-slate-800 rounded-3xl shadow-2xl border-2 border-green-500/80 overflow-hidden">
            
            {{-- Header Popup --}}
            <div class="flex items-center justify-between px-4 py-3.5 bg-gradient-to-r from-[#0D2461] to-green-700 text-white">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-3 w-3 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-green-400"></span>
                    </span>
                    <div>
                        <h4 class="text-xs font-black uppercase tracking-wider font-outfit">Pendaftaran SPMB Baru Masuk!</h4>
                        <p class="text-[10px] text-green-100" x-text="newPendaftarList.length + ' Formulir pendaftaran baru saja dikirim'"></p>
                    </div>
                </div>
                <button @click="showPopup = false" class="text-white/80 hover:text-white bg-white/10 hover:bg-white/20 p-1.5 rounded-full transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- List Pendaftar Baru --}}
            <div class="p-4 space-y-2.5 max-h-56 overflow-y-auto bg-slate-50/50 dark:bg-slate-800">
                <template x-for="app in newPendaftarList" :key="app.id">
                    <div class="p-3 bg-white dark:bg-slate-700/60 rounded-2xl border border-slate-200 dark:border-slate-600 shadow-sm flex items-center justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <span class="text-[10px] font-mono text-green-700 dark:text-green-400 font-bold block" x-text="app.registration_number"></span>
                            <h5 class="text-xs font-extrabold text-slate-900 dark:text-white truncate" x-text="app.full_name"></h5>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400" x-text="'Wali: ' + (app.parent_name || '-') + ' (' + (app.phone || '-') + ')'"></p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-[10px] font-black uppercase px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 block" x-text="app.jalur_pendaftaran"></span>
                            <a :href="'{{ url('/super-admin/ppdb-applications') }}/' + app.id" 
                               class="inline-block mt-1.5 px-2.5 py-1 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg text-[10px] uppercase tracking-wider transition-all shadow-sm">
                                Periksa
                            </a>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Footer / Action --}}
            <div class="p-3 bg-white dark:bg-slate-800 border-t border-slate-100 dark:border-slate-700 flex items-center gap-2">
                <a href="{{ route('super_admin.ppdb_applications.index') }}" 
                   class="flex-1 py-2.5 px-3 bg-[#0D2461] hover:bg-[#091b4a] text-white text-center rounded-xl text-xs font-bold uppercase tracking-wider transition-all shadow-md">
                    Buka Data Pendaftar
                </a>
                <button type="button" @click="showPopup = false" class="py-2.5 px-3 border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 hover:bg-slate-100 rounded-xl text-xs font-bold transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>
    @endif
    @endauth

    {{-- Pop-up notifikasi permintaan reset password (Super Admin & Admin) --}}
    @auth
    @if(auth()->user()->hasRole(['super_admin', 'super-admin', 'admin']))
    @php
        $pendingResetPopup = \App\Models\PasswordResetRequest::where('status','pending')
            ->with('user')
            ->latest()
            ->get();
    @endphp
    @if($pendingResetPopup->isNotEmpty())
    <div x-data="{ show: true }" x-show="show" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4"
         class="fixed bottom-6 right-6 z-50 w-80 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-700 overflow-hidden">

        {{-- Header --}}
        <div class="flex items-center justify-between px-4 py-3 bg-amber-50 dark:bg-amber-900/30 border-b border-amber-100 dark:border-amber-800/40">
            <div class="flex items-center gap-2.5">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
                </span>
                <span class="text-xs font-black text-amber-800 dark:text-amber-300 uppercase tracking-widest">
                    {{ $pendingResetPopup->count() }} Permintaan Reset Password
                </span>
            </div>
            <button @click="show = false" class="text-amber-600 hover:text-amber-800 dark:text-amber-400 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- List users --}}
        <div class="px-4 py-3 space-y-2.5 max-h-48 overflow-y-auto">
            @foreach($pendingResetPopup as $req)
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-green-600 flex items-center justify-center text-white font-bold text-xs flex-shrink-0 overflow-hidden">
                    @if($req->user->photo)
                        <img src="{{ asset('storage/' . $req->user->photo) }}" class="w-full h-full object-cover" alt="">
                    @else
                        {{ strtoupper(substr($req->user->name, 0, 1)) }}
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-slate-800 dark:text-white truncate">{{ $req->user->name }}</p>
                    <p class="text-[10px] text-slate-400 truncate">{{ $req->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- CTA --}}
        <div class="px-4 pb-4">
            @php
                $resetIndexRoute = auth()->user()->hasRole(['super_admin','super-admin'])
                    ? route('super_admin.password_reset_requests.index')
                    : route('admin.password_reset_requests.index');
            @endphp
            <a href="{{ $resetIndexRoute }}"
               class="flex items-center justify-center gap-2 w-full py-2.5 bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-xs font-bold rounded-xl hover:bg-slate-700 dark:hover:bg-slate-100 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                </svg>
                Kelola Permintaan
            </a>
        </div>
    </div>
    @endif
    @endif
    @endauth

    @if(session('show_login_splash'))
    @php
        $roleName = Auth::user()->roles->first()->name ?? 'Pengguna';
        $splashRole = session('login_role_label') ?? match($roleName) {
            'super_admin', 'super-admin' => 'Super Admin',
            'admin'     => 'Admin',
            'guru'      => 'Guru',
            'pendaftar' => 'Pendaftar / Murid Baru',
            default     => 'Pengguna',
        };
    @endphp
    <!-- Splash Screen Login Role -->
    <div id="login-splash" class="fixed inset-0 z-[99999] flex flex-col items-center justify-center bg-gradient-to-br from-[#0D2461] via-[#091b48] to-[#040e27] text-white transition-opacity duration-700 ease-out select-none">
        <div class="absolute w-96 h-96 bg-green-500/15 rounded-full blur-3xl pointer-events-none animate-pulse"></div>
        <div class="absolute w-80 h-80 bg-blue-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col items-center text-center px-6 max-w-md">
            <div class="relative mb-5">
                <div class="absolute -inset-3 rounded-full bg-gradient-to-tr from-green-500 to-emerald-300 opacity-60 blur-md animate-pulse"></div>
                <div class="relative w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-white p-2.5 shadow-2xl flex items-center justify-center">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo RA & KOBER AL-IKHWAN" class="w-full h-full object-contain">
                </div>
            </div>

            <span class="inline-block px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 text-[10px] sm:text-xs font-black uppercase tracking-widest mb-2.5">
                Otentikasi Berhasil
            </span>

            <h2 class="text-2xl sm:text-3xl font-extrabold font-outfit text-white tracking-tight leading-tight">
                Selamat Datang di Dashboard <span class="text-emerald-400">{{ $splashRole }}</span>
            </h2>

            <p class="text-xs sm:text-sm text-slate-300 mt-2 font-medium">
                Halo, <strong class="text-white">{{ Auth::user()->name }}</strong>! Selamat bertugas dan beraktivitas.
            </p>

            <div class="mt-6 flex flex-col items-center gap-2.5">
                <div class="w-48 sm:w-56 h-1.5 bg-white/10 rounded-full overflow-hidden p-0.5">
                    <div class="h-full bg-gradient-to-r from-emerald-400 via-green-400 to-teal-300 rounded-full animate-[progress_1.4s_ease-in-out_infinite]"></div>
                </div>
                <span class="text-[10px] tracking-widest text-emerald-200/80 uppercase font-mono">Menyiapkan Ruang Kerja Anda...</span>
            </div>
        </div>
    </div>

    <script>
        (function() {
            var loginSplash = document.getElementById('login-splash');
            if (loginSplash) {
                setTimeout(function() {
                    loginSplash.style.opacity = '0';
                    loginSplash.style.pointerEvents = 'none';
                    setTimeout(function() {
                        loginSplash.style.display = 'none';
                    }, 700);
                }, 1800);
            }
        })();
    </script>
    @endif

    <!-- Splash Screen Logout -->
    <div id="logout-splash" class="fixed inset-0 z-[99999] hidden flex flex-col items-center justify-center bg-gradient-to-br from-[#0D2461] via-[#091b48] to-[#040e27] text-white opacity-0 transition-opacity duration-500 select-none">
        <div class="absolute w-96 h-96 bg-red-500/10 rounded-full blur-3xl pointer-events-none animate-pulse"></div>
        <div class="absolute w-80 h-80 bg-green-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col items-center text-center px-6 max-w-sm">
            <div class="relative mb-5">
                <div class="absolute -inset-2.5 rounded-full bg-gradient-to-tr from-green-500 to-amber-400 opacity-60 blur-md animate-pulse"></div>
                <div class="relative w-20 h-20 rounded-full bg-white p-2.5 shadow-2xl flex items-center justify-center">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo RA & KOBER AL-IKHWAN" class="w-full h-full object-contain">
                </div>
            </div>

            <p class="text-xs font-semibold tracking-[0.25em] text-emerald-300 uppercase mb-1.5">Sampai Jumpa Kembali</p>
            <h2 class="text-xl sm:text-2xl font-black font-outfit text-white tracking-tight">
                Sedang Keluar dari Sistem...
            </h2>
            <p class="text-[11px] text-slate-300 mt-2 tracking-wide leading-relaxed">
                Terima kasih telah menggunakan portal <br><strong class="text-white">RA & KOBER AL-IKHWAN</strong>.
            </p>

            <div class="mt-6 flex flex-col items-center gap-2.5">
                <div class="w-44 h-1.5 bg-white/10 rounded-full overflow-hidden p-0.5">
                    <div class="h-full bg-gradient-to-r from-emerald-400 via-green-400 to-teal-300 rounded-full animate-[progress_1.2s_ease-in-out_infinite]"></div>
                </div>
                <span class="text-[10px] tracking-widest text-emerald-200/80 uppercase font-mono">Mengamankan Sesi Akun...</span>
            </div>
        </div>
    </div>

    <style>
        @keyframes progress {
            0% { width: 0%; transform: translateX(-20%); }
            50% { width: 80%; transform: translateX(10%); }
            100% { width: 100%; transform: translateX(0%); }
        }
    </style>

    <script>
        function showLogoutSplash(e, form) {
            e.preventDefault();
            var splash = document.getElementById('logout-splash');
            if (splash) {
                splash.classList.remove('hidden');
                splash.classList.add('flex');
                setTimeout(function() {
                    splash.classList.remove('opacity-0');
                    splash.classList.add('opacity-100');
                }, 20);
            }
            setTimeout(function() {
                form.submit();
            }, 1200);
        }
    </script>
</body>
</html>
