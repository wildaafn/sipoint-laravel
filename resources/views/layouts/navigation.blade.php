<nav x-data="{ open: false }"
    class="bg-white/90 backdrop-blur-xl border-b border-gray-100/80 sticky top-0 z-40 transition-all duration-300 shadow-sm">

    {{-- Layer 1: Top Bar — Logo + User --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            {{-- Logo --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 p-1.5 rounded-2xl hover:bg-indigo-50/60 transition-all duration-300 group">
                    <x-application-logo
                        class="block h-9 w-auto fill-current text-indigo-600 group-hover:scale-105 transition-transform" />
                    <span class="text-lg font-black text-gray-800 tracking-tight hidden sm:inline">Sipoint</span>
                </a>
            </div>

            {{-- User Dropdown (Desktop) --}}
            <div class="hidden sm:flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center gap-3 px-4 py-2.5 rounded-2xl text-sm font-medium text-gray-600 bg-gray-50/80 hover:bg-indigo-50 hover:text-indigo-700 border border-gray-100 hover:border-indigo-100 transition-all duration-300 focus:outline-none group">
                            <div
                                class="w-8 h-8 rounded-xl bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center text-white shadow-md shadow-indigo-200 uppercase font-black text-xs group-hover:shadow-indigo-300 transition-shadow">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="text-left hidden md:block">
                                <div class="font-bold text-gray-700 text-sm leading-tight">{{ Auth::user()->name }}
                                </div>
                                <div class="text-[10px] text-gray-400 font-semibold capitalize">
                                    {{ Auth::user()->roles->first()?->name ?? 'User' }}
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-indigo-500 transition-colors" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="p-2 border-b border-gray-100 mb-1">
                            <p class="text-[10px] font-black uppercase text-gray-400 px-3 py-1">
                                {{ __('Pengaturan Akun') }}
                            </p>
                            <x-dropdown-link :href="route('profile.edit')" class="rounded-lg">
                                {{ __('Profile') }}
                            </x-dropdown-link>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="p-2">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                class="rounded-lg text-red-600 hover:bg-red-50">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- Hamburger (Mobile) --}}
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2.5 rounded-xl text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 focus:outline-none transition-all duration-300">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Layer 2: Navigation Strip (Desktop) --}}
    <div class="hidden sm:block border-t border-gray-50 bg-gray-50/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-1 h-12 overflow-x-auto scrollbar-hide">

                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wide whitespace-nowrap transition-all duration-200
                    {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-gray-500 hover:text-indigo-600 hover:bg-white/80' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                        </path>
                    </svg>
                    Dashboard
                </a>

                @role('super-admin')
                {{-- Kelas --}}
                <a href="{{ route('classrooms.index') }}"
                    class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wide whitespace-nowrap transition-all duration-200
                    {{ request()->routeIs('classrooms.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-gray-500 hover:text-indigo-600 hover:bg-white/80' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                    Kelas
                </a>

                {{-- Siswa --}}
                <a href="{{ route('students.index') }}"
                    class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wide whitespace-nowrap transition-all duration-200
                    {{ request()->routeIs('students.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-gray-500 hover:text-indigo-600 hover:bg-white/80' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                    Siswa
                </a>

                {{-- Guru --}}
                <a href="{{ route('teachers.index') }}"
                    class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wide whitespace-nowrap transition-all duration-200
                    {{ request()->routeIs('teachers.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-gray-500 hover:text-indigo-600 hover:bg-white/80' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                    Guru
                </a>

                {{-- Katalog --}}
                <a href="{{ route('violation-categories.index') }}"
                    class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wide whitespace-nowrap transition-all duration-200
                    {{ request()->routeIs('violation-categories.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-gray-500 hover:text-indigo-600 hover:bg-white/80' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                    Katalog
                </a>
                @endrole

                {{-- Divider --}}
                @role('super-admin|guru-bk|guru-piket')
                <div class="w-px h-5 bg-gray-200 mx-1"></div>

                {{-- Input (CTA) --}}
                <a href="{{ route('violation-records.scan') }}"
                    class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider whitespace-nowrap transition-all duration-300 group
                    {{ request()->routeIs('violation-records.scan') || request()->routeIs('violation-records.create') ? 'bg-indigo-700 text-white shadow-lg shadow-indigo-200' : 'bg-indigo-600 text-white shadow-md shadow-indigo-100 hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200' }}">
                    <svg class="w-3.5 h-3.5 group-hover:rotate-12 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                        </path>
                    </svg>
                    Input
                </a>
                @endrole

                @role('super-admin|guru-bk|wali-kelas')
                <div class="w-px h-5 bg-gray-200 mx-1"></div>

                {{-- Laporan --}}
                <a href="{{ route('reporting.index') }}"
                    class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wide whitespace-nowrap transition-all duration-200
                    {{ request()->routeIs('reporting.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-gray-500 hover:text-indigo-600 hover:bg-white/80' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Laporan
                </a>
                @endrole

                @role('super-admin|guru-bk')
                {{-- Peringatan --}}
                <a href="{{ route('letters.index') }}"
                    class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wide whitespace-nowrap transition-all duration-200
                    {{ request()->routeIs('letters.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-gray-500 hover:text-indigo-600 hover:bg-white/80' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                    Peringatan
                </a>
                @endrole

                @role('super-admin')
                <div class="w-px h-5 bg-gray-200 mx-1"></div>

                {{-- Log --}}
                <a href="{{ route('activity-logs.index') }}"
                    class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wide whitespace-nowrap transition-all duration-200
                    {{ request()->routeIs('activity-logs.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-gray-500 hover:text-indigo-600 hover:bg-white/80' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Log
                </a>

                {{-- Naik Kelas --}}
                <a href="{{ route('student-moves.index') }}"
                    class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wide whitespace-nowrap transition-all duration-200
                    {{ request()->routeIs('student-moves.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-gray-500 hover:text-indigo-600 hover:bg-white/80' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    Naik Kelas
                </a>
                @endrole
            </div>
        </div>
    </div>

    {{-- Responsive Navigation Menu (Mobile) --}}
    <div :class="{ 'block': open, 'hidden': !open }"
        class="hidden sm:hidden bg-white/95 backdrop-blur-xl border-t border-gray-100 rounded-b-3xl shadow-2xl overflow-hidden transition-all duration-300">
        <div class="pt-2 pb-6 space-y-1 mx-4">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                class="rounded-xl flex items-center gap-3 py-3 border-none">
                <div
                    class="p-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'bg-gray-100 text-gray-400' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                        </path>
                    </svg>
                </div>
                <span class="font-bold text-gray-700 tracking-tight">{{ __('Dashboard') }}</span>
            </x-responsive-nav-link>

            @role('super-admin')
            <x-responsive-nav-link :href="route('classrooms.index')" :active="request()->routeIs('classrooms.*')"
                class="rounded-xl flex items-center gap-3 py-3 border-none">
                <div
                    class="p-2 rounded-lg {{ request()->routeIs('classrooms.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'bg-gray-100 text-gray-400' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                </div>
                <span class="font-bold text-gray-700 tracking-tight">{{ __('Data Kelas') }}</span>
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('students.index')" :active="request()->routeIs('students.*')"
                class="rounded-xl flex items-center gap-3 py-3 border-none">
                <div
                    class="p-2 rounded-lg {{ request()->routeIs('students.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'bg-gray-100 text-gray-400' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                </div>
                <span class="font-bold text-gray-700 tracking-tight">{{ __('Data Siswa') }}</span>
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('teachers.index')" :active="request()->routeIs('teachers.*')"
                class="rounded-xl flex items-center gap-3 py-3 border-none">
                <div
                    class="p-2 rounded-lg {{ request()->routeIs('teachers.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'bg-gray-100 text-gray-400' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                </div>
                <span class="font-bold text-gray-700 tracking-tight">{{ __('Data Guru') }}</span>
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('violation-categories.index')"
                :active="request()->routeIs('violation-categories.*')"
                class="rounded-xl flex items-center gap-3 py-3 border-none">
                <div
                    class="p-2 rounded-lg {{ request()->routeIs('violation-categories.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'bg-gray-100 text-gray-400' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                </div>
                <span class="font-bold text-gray-700 tracking-tight">{{ __('Katalog Pelanggaran') }}</span>
            </x-responsive-nav-link>
            @endrole

            @role('super-admin|guru-bk|guru-piket')
            <div class="py-2">
                <x-responsive-nav-link :href="route('violation-records.scan')"
                    :active="request()->routeIs('violation-records.scan') || request()->routeIs('violation-records.create')"
                    class="rounded-2xl flex items-center gap-3 py-4 bg-indigo-600 text-white shadow-xl shadow-indigo-100 border-none">
                    <div class="p-2 rounded-lg bg-white/20 text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                    </div>
                    <span class="font-black uppercase tracking-widest text-sm">{{ __('Input Pelanggaran') }}</span>
                </x-responsive-nav-link>
            </div>
            @endrole

            @role('super-admin|guru-bk|wali-kelas')
            <x-responsive-nav-link :href="route('reporting.index')" :active="request()->routeIs('reporting.*')"
                class="rounded-xl flex items-center gap-3 py-3 border-none">
                <div
                    class="p-2 rounded-lg {{ request()->routeIs('reporting.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'bg-gray-100 text-gray-400' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                <span class="font-bold text-gray-700 tracking-tight">{{ __('Laporan') }}</span>
            </x-responsive-nav-link>
            @endrole

            @role('super-admin|guru-bk')
            <x-responsive-nav-link :href="route('letters.index')" :active="request()->routeIs('letters.*')"
                class="rounded-xl flex items-center gap-3 py-3 border-none">
                <div
                    class="p-2 rounded-lg {{ request()->routeIs('letters.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'bg-gray-100 text-gray-400' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                </div>
                <span class="font-bold text-gray-700 tracking-tight">{{ __('Surat Peringatan') }}</span>
            </x-responsive-nav-link>
            @endrole

            @role('super-admin')
            <x-responsive-nav-link :href="route('activity-logs.index')" :active="request()->routeIs('activity-logs.*')"
                class="rounded-xl flex items-center gap-3 py-3 border-none">
                <div
                    class="p-2 rounded-lg {{ request()->routeIs('activity-logs.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'bg-gray-100 text-gray-400' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <span class="font-bold text-gray-700 tracking-tight">{{ __('Log Aktivitas') }}</span>
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('student-moves.index')" :active="request()->routeIs('student-moves.*')"
                class="rounded-xl flex items-center gap-3 py-3 border-none">
                <div
                    class="p-2 rounded-lg {{ request()->routeIs('student-moves.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'bg-gray-100 text-gray-400' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <span class="font-bold text-gray-700 tracking-tight">{{ __('Naik Kelas') }}</span>
            </x-responsive-nav-link>
            @endrole
        </div>

        {{-- Responsive Settings Options --}}
        <div class="pt-4 pb-6 border-t border-gray-100 bg-gray-50/50">
            <div class="px-8 flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center text-white shadow-lg shadow-indigo-100 uppercase font-black text-lg">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <div class="font-black text-base text-gray-800 tracking-tight">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-4 px-4 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')"
                    class="rounded-xl flex items-center gap-3 py-3 border-none">
                    <div class="p-2 rounded-lg bg-gray-100 text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-gray-700 tracking-tight">{{ __('Profile') }}</span>
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                        class="rounded-xl flex items-center gap-3 py-3 border-none text-red-600 hover:bg-red-50">
                        <div class="p-2 rounded-lg bg-red-100 text-red-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                        </div>
                        <span class="font-bold tracking-tight">{{ __('Log Out') }}</span>
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>