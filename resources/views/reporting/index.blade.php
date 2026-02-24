<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-black text-2xl text-gray-800 leading-tight flex items-center gap-2">
                <div class="p-2 bg-indigo-100 rounded-lg">
                    <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                {{ __('Laporan Pelanggaran') }}
            </h2>
            <div class="flex items-center gap-2">
                <button onclick="window.print()"
                    class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 hover:bg-gray-50 transition flex items-center gap-2 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                        </path>
                    </svg>
                    CETAK LAPORAN
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Print Header (Hidden on Screen) -->
            <div class="hidden print:block mb-8 border-b-2 border-black pb-4 text-center">
                <h1 class="text-2xl font-black uppercase text-black">SMK Islam 1 Blitar</h1>
                <p class="text-xs text-black">Jl. Musi No. 6, Kauman, Kec. Kepanjenkidul, Kota Blitar, Jawa Timur, 66117
                </p>
                <p class="text-[10px] text-black italic">Email: smkislam@gmail.com | Website:
                    https://smkislam1blitar.sch.id/</p>
                <div class="mt-4 text-lg font-black uppercase tracking-widest border-t border-black pt-2">
                    Laporan Pelanggaran Seluruh Kelas
                </div>
                <p class="text-[10px] font-bold uppercase mt-1">Periode:
                    {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} -
                    {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
            </div>

            <!-- Filters & Options Section -->
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8">
                <form action="{{ route('reporting.index') }}" method="GET"
                    class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
                    <div class="space-y-2">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ $startDate }}"
                            class="w-full rounded-2xl border-gray-100 bg-gray-50 px-4 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-50/50 focus:border-indigo-400 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ $endDate }}"
                            class="w-full rounded-2xl border-gray-100 bg-gray-50 px-4 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-50/50 focus:border-indigo-400 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Filter Kelas</label>
                        <select name="classroom_id"
                            class="w-full rounded-2xl border-gray-100 bg-gray-50 px-4 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-50/50 focus:border-indigo-400 transition-all">
                            <option value="">Semua Kelas</option>
                            @foreach ($class_summary as $class)
                                <option value="{{ $class->id }}" {{ $classroomId == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit"
                            class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-black py-3.5 rounded-2xl transition transform active:scale-95 shadow-lg shadow-indigo-100 uppercase text-xs tracking-widest">
                            Terapkan Filter
                        </button>
                        <a href="{{ route('reporting.index') }}"
                            class="p-3.5 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-2xl transition flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                </path>
                            </svg>
                        </a>
                    </div>
                </form>
            </div>

            <!-- Dashboard Stats Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Main Chart (Trends) -->
                <div class="lg:col-span-2 bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-xl font-black text-gray-800">Analisis Tren Bulanan</h3>
                            <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mt-1">Akumulasi Seluruh
                                Sekolah</p>
                        </div>
                        <div class="flex gap-1">
                            <div class="w-2 h-2 rounded-full bg-indigo-500"></div>
                            <div class="w-2 h-2 rounded-full bg-indigo-200"></div>
                        </div>
                    </div>
                    <div class="h-80 w-full">
                        <canvas id="globalTrendChart"></canvas>
                    </div>
                </div>

                <!-- Top Violators Sidemenu -->
                <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white overflow-hidden">
                    <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
                        <h3 class="text-lg font-black text-gray-800 tracking-tight">Top Poin</h3>
                        <span
                            class="px-3 py-1 bg-rose-100 text-rose-600 rounded-full text-[10px] font-black uppercase">Peringatan</span>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @forelse($top_violators as $student)
                            <div class="p-6 hover:bg-indigo-50/30 transition flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-2xl bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center font-black text-gray-500 text-sm">
                                    {{ substr($student->name, 0, 1) }}
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-sm font-black text-gray-900 leading-tight">{{ $student->name }}</h4>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter mt-1">
                                        {{ $student->classroom->name }}
                                    </p>
                                </div>
                                <div class="text-right text-rose-600 font-black">
                                    {{ $student->total_points }}
                                    <span class="block text-[8px] text-gray-300 uppercase leading-none">Poin</span>
                                </div>
                            </div>
                        @empty
                            <div class="p-12 text-center text-gray-400 italic text-sm">Belum ada data poin tinggi dalam
                                periode ini.</div>
                        @endforelse
                    </div>
                    <div class="p-6 bg-gray-50/50 border-t border-gray-50">
                        <a href="#"
                            class="block text-center text-xs font-black text-indigo-600 hover:text-indigo-800 tracking-widest uppercase">Lihat
                            Seluruh Peringkat</a>
                    </div>
                </div>
            </div>

            <!-- Class Summaries Table/Cards -->
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white overflow-hidden">
                <div class="px-8 py-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-black text-gray-800">Distribusi Pelanggaran per Kelas</h3>
                        <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mt-1">Data Periode:
                            {{ \Carbon\Carbon::parse($startDate)->format('d M') }} -
                            {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-0 border-t border-gray-50">
                    @foreach ($class_summary as $class)
                        <a href="{{ route('reporting.show', $class->id) }}"
                            class="p-8 border-r border-b border-gray-50 hover:bg-indigo-50/50 transition relative group overflow-hidden">
                            <div
                                class="absolute -right-4 -bottom-4 opacity-0 group-hover:opacity-10 scale-150 transition-all transform group-hover:rotate-12">
                                <svg class="w-32 h-32 text-indigo-900" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14h-2v-4h-2v4H8V7h2v4h2V7h2v10z">
                                    </path>
                                </svg>
                            </div>
                            <div class="relative z-10">
                                <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">
                                    {{ __('Kelas') }}
                                </h4>
                                <div class="text-2xl font-black text-gray-900 group-hover:text-indigo-600 transition">
                                    {{ $class->name }}
                                </div>
                                <div class="mt-4 flex items-baseline gap-1">
                                    <span
                                        class="text-2xl font-black {{ $class->violation_count > 10 ? 'text-rose-600' : 'text-gray-900' }}">
                                        {{ $class->violation_count }}
                                    </span>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase">Kasus</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Signature Section (Hidden on Screen) -->
            <div class="hidden print:grid grid-cols-2 gap-8 mt-12 text-center text-[10px]">
                <div class="flex flex-col justify-between h-32">
                    <div>
                        <p class="font-bold">Mengetahui,</p>
                        <p>Kepala Sekolah</p>
                    </div>
                    <div>
                        <p class="font-black underline uppercase">Drs. H. Gigih Widiyanto, M.Pd</p>
                        <p>NIY. -</p>
                    </div>
                </div>
                <div class="flex flex-col justify-between h-32">
                    <div>
                        <p class="font-bold">Diperiksa Oleh,</p>
                        <p>Guru BK/Kesiswaan</p>
                    </div>
                    <div>
                        <p class="font-black underline uppercase">................................................</p>
                        <p>NIY. -</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const trendDataRaw = @json($monthly_stats);

            const trendData = new Array(12).fill(0);
            trendDataRaw.forEach(item => {
                trendData[item.month - 1] = item.count;
            });

            const ctx = document.getElementById('globalTrendChart');
            if (ctx) {
                const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 300);
                gradient.addColorStop(0, 'rgba(99, 102, 241, 0.4)');
                gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'Total Kasus',
                            data: trendData,
                            backgroundColor: gradient,
                            borderColor: '#6366f1',
                            borderWidth: 4,
                            pointBackgroundColor: '#fff',
                            pointBorderColor: '#6366f1',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                grid: { color: 'rgba(0,0,0,0.03)' },
                                ticks: { font: { size: 10, weight: 'bold' }, color: '#94a3b8' }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { size: 10, weight: 'bold' }, color: '#94a3b8' }
                            }
                        }
                    }
                });
            }
        });
    </script>

    <style>
        @media print {
            .py-12 { padding: 0 !important; }
            nav, header, button, form, .sidebar-top-poin, a[href="#"], a[href*="reporting/"] svg { display: none !important; }
            .bg-white, .bg-gray-50, .bg-gray-50\/50, .shadow-xl { 
                background-color: #fff !important; 
                box-shadow: none !important; 
                border: 1px solid #f1f5f9 !important;
            }
            .max-w-7xl { max-width: 100% !important; margin: 0 !important; padding: 0 !important; }
            .grid-cols-2 { display: grid !important; grid-template-columns: repeat(4, 1fr) !important; gap: 0 !important; }
            .md\:grid-cols-3, .lg\:grid-cols-5 { display: block !important; width: 100% !important; }
            .rounded-3xl, .rounded-2xl { border-radius: 0 !important; }
            .p-8, .p-6 { padding: 0.75rem 0.5rem !important; }
            canvas { max-height: 200px !important; width: 100% !important; margin-bottom: 2rem !important; }
            h2, h3, .text-gray-900 { color: #000 !important; }
            .text-indigo-600 { color: #4f46e5 !important; }
            .text-2xl { font-size: 1.25rem !important; }
            .text-4xl { font-size: 1.5rem !important; }
        }
    </style>
</x-app-layout>