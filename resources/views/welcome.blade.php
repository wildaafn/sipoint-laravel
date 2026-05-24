<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Sipoin SMK Islam 1 Blitar') }} - Sistem Kedisiplinan Siswa</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|outfit:600,700" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
</head>

<body class="antialiased bg-gray-50 text-gray-800 font-sans selection:bg-indigo-500 selection:text-white">
    <div class="min-h-screen flex flex-col relative overflow-hidden">

        <!-- Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
            <div
                class="absolute top-[-10%] right-[-5%] w-[500px] h-[500px] rounded-full bg-indigo-200/40 blur-3xl rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob">
            </div>
            <div
                class="absolute top-[-10%] left-[-10%] w-[600px] h-[600px] rounded-full bg-blue-200/40 blur-3xl rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000">
            </div>
            <div
                class="absolute -bottom-32 left-20 w-[600px] h-[600px] rounded-full bg-purple-200/40 blur-3xl rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000">
            </div>
        </div>

        <!-- Navbar -->
        <nav
            class="w-full py-6 px-6 sm:px-12 flex justify-between items-center z-10 sticky top-0 bg-white/10 backdrop-blur-md">
            <div class="flex items-center gap-3">
                <a href="/" class="group flex items-center gap-3">
                    <div class="p-2 rounded-xl bg-white shadow-sm group-hover:shadow-md transition duration-300">
                        <img src="{{ asset('images/logo.png') }}" alt="Sipoin SMK Islam 1 Blitar Logo" class="w-8 h-8" />
                    </div>
                    <span class="text-2xl font-black font-heading text-gray-900 tracking-tighter">Sipoin SMK Islam 1 Blitar</span>
                </a>
            </div>

            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="px-6 py-2.5 rounded-xl bg-white/80 border border-gray-100 font-bold text-gray-700 hover:text-indigo-600 transition tracking-wide text-sm shadow-sm backdrop-blur-sm">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-6 py-2.5 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transform hover:-translate-y-0.5 text-sm uppercase tracking-wider">
                            Masuk System
                        </a>
                    @endauth
                @endif
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="flex-grow flex items-center justify-center px-6 lg:px-12 py-12 relative z-10">
            <div class="max-w-7xl w-full mx-auto grid lg:grid-cols-2 gap-16 items-center">

                <div class="text-center lg:text-left space-y-10">
                    <div
                        class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-black uppercase tracking-widest">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                        </span>
                        Sistem Kedisiplinan Siswa Modern
                    </div>

                    <h1
                        class="text-6xl sm:text-7xl lg:text-8xl font-black font-heading text-gray-900 leading-[0.95] tracking-tighter">
                        Catat Poin, <br>
                        <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-600 animate-gradient-x">Bina
                            Karakter.</span>
                    </h1>

                    <p class="text-xl sm:text-2xl text-gray-600 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-medium">
                        Platform digital terintegrasi untuk mencatat pelanggaran, memantau poin kedisiplinan, dan
                        mencetak generasi berkarakter unggul secara real-time.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-5 justify-center lg:justify-start">
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="px-10 py-5 rounded-2xl bg-gray-900 text-white font-black uppercase tracking-widest text-sm hover:bg-gray-800 transition shadow-2xl hover:shadow-indigo-500/20 flex items-center justify-center gap-3 transform hover:-translate-y-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path
                                        d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                </svg>
                                Akses Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="px-10 py-5 rounded-2xl bg-indigo-600 text-white font-black uppercase tracking-widest text-sm hover:bg-indigo-700 transition shadow-2xl shadow-indigo-500/40 hover:shadow-indigo-500/60 flex items-center justify-center gap-3 transform hover:-translate-y-1">
                                Mulai Sekarang
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </a>
                        @endauth
                    </div>

                    <div class="pt-10 flex items-center justify-center lg:justify-start gap-10">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-600">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <span class="font-bold text-gray-500 uppercase tracking-tighter text-sm">Akurat</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-600">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <span class="font-bold text-gray-500 uppercase tracking-tighter text-sm">Cepat</span>
                        </div>
                    </div>
                </div>

                <div class="hidden lg:block relative group perspective">
                    <div
                        class="absolute -inset-2 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-[2.5rem] blur-xl opacity-20 group-hover:opacity-40 transition duration-1000">
                    </div>
                    <div
                        class="relative bg-white/40 backdrop-blur-2xl rounded-[2.5rem] shadow-[0_32px_64px_-16px_rgba(0,0,0,0.1)] border border-white/50 overflow-hidden transform rotate-y-6 rotate-x-6 hover:rotate-0 transition-all duration-700 ease-out p-6">

                        <!-- UI Mockup Container -->
                        <div
                            class="bg-gray-50/50 rounded-3xl p-6 border border-gray-100/50 min-h-[460px] flex flex-col gap-6">
                            <div class="flex justify-between items-center bg-white p-4 rounded-2xl shadow-sm">
                                <div class="flex gap-4">
                                    <div class="h-3 w-3 rounded-full bg-red-400"></div>
                                    <div class="h-3 w-3 rounded-full bg-yellow-400"></div>
                                    <div class="h-3 w-3 rounded-full bg-green-400"></div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="h-2 w-16 bg-gray-100 rounded-full"></div>
                                    <div class="h-8 w-8 rounded-xl bg-indigo-100 flex items-center justify-center">
                                        <div class="w-4 h-4 rounded-full bg-indigo-500 animate-pulse"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Activity Feed Mockup -->
                            <div class="space-y-4">
                                <div
                                    class="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-2 px-2 text-center">
                                    Aktivitas Terkini</div>

                                <div
                                    class="bg-white rounded-[1.5rem] p-4 border border-gray-100 shadow-sm flex items-center gap-4 transform translate-x-2">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-black text-sm">
                                        A</div>
                                    <div class="flex-grow">
                                        <div class="h-3 w-2/3 bg-gray-100 rounded mb-2"></div>
                                        <div class="h-2 w-1/3 bg-gray-50 rounded"></div>
                                    </div>
                                    <div
                                        class="px-3 py-1 rounded-full bg-green-100 text-green-600 text-[10px] font-black">
                                        +10</div>
                                </div>

                                <div
                                    class="bg-indigo-600 rounded-[1.5rem] p-4 text-white shadow-xl shadow-indigo-200 flex items-center gap-4 scale-105 relative z-10">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-white font-black text-sm">
                                        B</div>
                                    <div class="flex-grow">
                                        <div class="h-3 w-1/2 bg-white/30 rounded mb-2"></div>
                                        <div class="h-2 w-1/4 bg-white/20 rounded"></div>
                                    </div>
                                    <div class="px-3 py-1 rounded-full bg-white/20 text-white text-[10px] font-black">
                                        -15</div>
                                </div>

                                <div
                                    class="bg-white rounded-[1.5rem] p-4 border border-gray-100 shadow-sm flex items-center gap-4 transform -translate-x-2">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center text-purple-600 font-black text-sm">
                                        C</div>
                                    <div class="flex-grow">
                                        <div class="h-3 w-3/4 bg-gray-100 rounded mb-2"></div>
                                        <div class="h-2 w-1/2 bg-gray-50 rounded"></div>
                                    </div>
                                    <div
                                        class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-600 text-[10px] font-black">
                                        +5</div>
                                </div>
                            </div>

                            <!-- Bottom Card (Secondary UI) -->
                            <div
                                class="bg-white/60 rounded-3xl p-6 border border-white/50 shadow-sm flex-grow opacity-60">
                                <div class="space-y-3">
                                    <div class="h-2 w-full bg-gray-100 rounded"></div>
                                    <div class="h-2 w-5/6 bg-gray-100 rounded"></div>
                                    <div class="h-2 w-4/6 bg-gray-100 rounded"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>

        <footer class="py-12 text-center text-gray-500 text-sm relative z-10 font-medium">
            &copy; {{ date('Y') }} <span class="font-black text-gray-900 tracking-tighter">Sipoin SMK Islam 1 Blitar</span>.
            Developed by <span class="font-bold text-indigo-600">WildaAfn</span>
            <span class="mx-2 text-gray-300">|</span>
            <span class="font-bold text-gray-700">Binosbiter SMK ISLAM 1 BLITAR</span>
        </footer>
    </div>

    <style>
        .font-heading {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</body>

</html>