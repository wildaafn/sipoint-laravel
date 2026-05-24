<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-indigo-600 rounded-2xl shadow-lg shadow-indigo-100">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-black text-2xl text-gray-800 leading-tight">
                        @php
                            $hour = (int) now()->format('H');
                            $greeting = 'Selamat Pagi';
                            if ($hour >= 11 && $hour < 15)
                                $greeting = 'Selamat Siang';
                            elseif ($hour >= 15 && $hour < 19)
                                $greeting = 'Selamat Sore';
                            elseif ($hour >= 19 || $hour < 5)
                                $greeting = 'Selamat Malam';
                        @endphp
                        {{ $greeting }}, <span class="text-indigo-600">{{ Auth::user()->name }}</span>
                    </h2>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Ringkasan Statistik Sistem
                        Sipoin SMK Islam 1 Blitar</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden md:flex flex-col text-right">
                    <span
                        class="text-xs font-black text-gray-800 uppercase">{{ now()->translatedFormat('l, d F Y') }}</span>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">Status Sistem:
                        Normal</span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">

            <!-- Quick Actions Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @role('super-admin|gds|guru-bk')
                <a href="{{ route('violation-records.scan') }}"
                    class="group bg-white rounded-3xl p-6 shadow-xl shadow-gray-200/50 border border-white hover:border-rose-100 hover:shadow-rose-100/50 transition-all duration-300 relative overflow-hidden">
                    <div
                        class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-150 transition-transform duration-700">
                        <svg class="w-24 h-24 text-rose-900" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                    </div>
                    <div class="relative z-10 text-center md:text-left">
                        <div
                            class="w-12 h-12 bg-rose-100 rounded-2xl flex items-center justify-center text-rose-600 mb-4 group-hover:bg-rose-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                </path>
                            </svg>
                        </div>
                        <h4 class="text-sm font-black text-gray-800 uppercase tracking-tight">Input Pelanggaran</h4>
                        <p class="text-[10px] font-bold text-gray-400 uppercase mt-1">Scan NIS / Manual</p>
                    </div>
                </a>
                @endrole

                @role('super-admin')
                <a href="{{ route('students.index') }}"
                    class="group bg-white rounded-3xl p-6 shadow-xl shadow-gray-200/50 border border-white hover:border-blue-100 hover:shadow-blue-100/50 transition-all duration-300 relative overflow-hidden">
                    <div
                        class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-150 transition-transform duration-700">
                        <svg class="w-24 h-24 text-blue-900" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                            </path>
                        </svg>
                    </div>
                    <div class="relative z-10 text-center md:text-left">
                        <div
                            class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600 mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                                </path>
                            </svg>
                        </div>
                        <h4 class="text-sm font-black text-gray-800 uppercase tracking-tight">Data Siswa</h4>
                        <p class="text-[10px] font-bold text-gray-400 uppercase mt-1">Kelola Database</p>
                    </div>
                </a>
                @endrole

                <a href="{{ route('reporting.index') }}"
                    class="group bg-white rounded-3xl p-6 shadow-xl shadow-gray-200/50 border border-white hover:border-indigo-100 hover:shadow-indigo-100/50 transition-all duration-300 relative overflow-hidden">
                    <div
                        class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-150 transition-transform duration-700">
                        <svg class="w-24 h-24 text-indigo-900" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                    </div>
                    <div class="relative z-10 text-center md:text-left">
                        <div
                            class="w-12 h-12 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 mb-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                        <h4 class="text-sm font-black text-gray-800 uppercase tracking-tight">Laporan</h4>
                        <p class="text-[10px] font-bold text-gray-400 uppercase mt-1">Analytics & Print</p>
                    </div>
                </a>

                @role('super-admin')
                <a href="{{ route('student-moves.index') }}"
                    class="group bg-white rounded-3xl p-6 shadow-xl shadow-gray-200/50 border border-white hover:border-emerald-100 hover:shadow-emerald-100/50 transition-all duration-300 relative overflow-hidden">
                    <div
                        class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-150 transition-transform duration-700">
                        <svg class="w-24 h-24 text-emerald-900" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    <div class="relative z-10 text-center md:text-left">
                        <div
                            class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600 mb-4 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                        <h4 class="text-sm font-black text-gray-800 uppercase tracking-tight">Naik Kelas</h4>
                        <p class="text-[10px] font-bold text-gray-400 uppercase mt-1">Mutasi Periode</p>
                    </div>
                </a>
                @endrole
            </div>

            <!-- Dashboard Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div
                    class="bg-white/60 backdrop-blur-xl rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8 relative overflow-hidden group">
                    <div
                        class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700">
                    </div>
                    <div class="relative z-10">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Siswa
                        </div>
                        <div class="text-4xl font-black text-gray-800 leading-none">
                            {{ number_format($stats['total_students']) }}</div>
                        <div class="mt-4 flex items-center gap-1.5">
                            <span
                                class="px-2 py-0.5 bg-indigo-100 text-indigo-600 text-[8px] font-black uppercase rounded-full">Database
                                Aktif</span>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white/60 backdrop-blur-xl rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8 relative overflow-hidden group">
                    <div
                        class="absolute -right-4 -top-4 w-24 h-24 bg-rose-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700">
                    </div>
                    <div class="relative z-10">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Kasus Hari Ini
                        </div>
                        <div class="text-4xl font-black text-gray-800 leading-none">
                            {{ number_format($stats['total_violations_today']) }}</div>
                        <div class="mt-4 flex items-center gap-1.5">
                            <span
                                class="px-2 py-0.5 bg-rose-100 text-rose-600 text-[8px] font-black uppercase rounded-full">Update
                                Terkini</span>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white/60 backdrop-blur-xl rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8 relative overflow-hidden group">
                    <div
                        class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700">
                    </div>
                    <div class="relative z-10">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Jumlah Guru
                        </div>
                        <div class="text-4xl font-black text-gray-800 leading-none">
                            {{ number_format($stats['total_teachers']) }}</div>
                        <div class="mt-4 flex items-center gap-1.5">
                            <span
                                class="px-2 py-0.5 bg-emerald-100 text-emerald-600 text-[8px] font-black uppercase rounded-full">Staf
                                Pengajar</span>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white/60 backdrop-blur-xl rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8 relative overflow-hidden group">
                    <div
                        class="absolute -right-4 -top-4 w-24 h-24 bg-amber-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700">
                    </div>
                    <div class="relative z-10">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Poin Bulan Ini
                        </div>
                        <div class="text-4xl font-black text-gray-800 leading-none">
                            {{ number_format($stats['total_points_this_month']) }}</div>
                        <div class="mt-4 flex items-center gap-1.5">
                            <span
                                class="px-2 py-0.5 bg-amber-100 text-amber-600 text-[8px] font-black uppercase rounded-full">Akumulasi
                                Poin</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Middle Section: Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Trend Chart -->
                <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-lg font-black text-gray-800">Tren Pelanggaran Global</h3>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Tahun Akademik
                                {{ date('Y') }}</p>
                        </div>
                    </div>
                    <div class="h-80 w-full">
                        <canvas id="globalTrendChart"></canvas>
                    </div>
                </div>

                <!-- Distribution Chart -->
                <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-lg font-black text-gray-800">Distribusi Kategori</h3>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Top 5 Jenis
                                Pelanggaran</p>
                        </div>
                    </div>
                    <div class="h-80 w-full">
                        <canvas id="categoryDistributionChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Bottom Section: Tables -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 pb-12">
                <!-- Top Violators -->
                <div
                    class="lg:col-span-1 bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white overflow-hidden flex flex-col">
                    <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
                        <h3 class="text-lg font-black text-gray-800 tracking-tight">Top Poin</h3>
                        <span
                            class="px-3 py-1 bg-rose-100 text-rose-600 rounded-full text-[10px] font-black uppercase">Fokus
                            Utama</span>
                    </div>
                    <div class="flex-1 divide-y divide-gray-50">
                        @forelse($top_violators as $student)
                            <div class="p-6 hover:bg-indigo-50/30 transition flex items-center gap-4">
                                <div
                                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center font-black text-gray-500 text-xs shadow-sm">
                                    {{ substr($student->name, 0, 1) }}
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-sm font-black text-gray-800 leading-tight">{{ $student->name }}</h4>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tight mt-1">
                                        {{ $student->classroom->name ?? '-' }}</p>
                                </div>
                                <div class="text-right text-rose-600 font-black text-sm">
                                    {{ $student->total_points }}
                                </div>
                            </div>
                        @empty
                            <div class="p-12 text-center text-gray-400 italic text-sm">Belum ada data.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Activity List -->
                <div
                    class="lg:col-span-2 bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white overflow-hidden flex flex-col">
                    <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
                        <h3 class="text-lg font-black text-gray-800 tracking-tight">Timeline Pelanggaran</h3>
                        <a href="{{ route('violation-records.index') }}"
                            class="text-[10px] font-black text-indigo-600 uppercase tracking-widest hover:text-indigo-800 transition">Lihat
                            Semua →</a>
                    </div>
                    <div class="flex-1 divide-y divide-gray-50">
                        @forelse($recent_records as $record)
                            <div class="p-6 hover:bg-gray-50 transition flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-2xl @if(($record->category->type ?? '') == 'berat') bg-rose-100 text-rose-600 @elseif(($record->category->type ?? '') == 'sedang') bg-amber-100 text-amber-600 @else bg-emerald-100 text-emerald-600 @endif flex flex-col items-center justify-center shadow-sm">
                                    <span class="text-xs font-black leading-none">{{ $record->points }}</span>
                                    <span class="text-[7px] font-black uppercase tracking-tighter mt-0.5">Poin</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-black text-gray-800 leading-tight truncate">
                                        {{ $record->student->name ?? 'Siswa Terhapus / Tidak Ditemukan' }}</h4>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tight mt-1">
                                        {{ $record->category->name ?? 'Kategori Terhapus' }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-[10px] font-black text-gray-400 uppercase leading-none">
                                        {{ $record->created_at->diffForHumans() }}</div>
                                    <div class="mt-1">
                                        <span
                                            class="px-2 py-0.5 @if(($record->category->type ?? '') == 'berat') bg-rose-50 text-rose-600 @elseif(($record->category->type ?? '') == 'sedang') bg-amber-50 text-amber-600 @else bg-emerald-50 text-emerald-600 @endif text-[8px] font-black uppercase rounded-lg">
                                            {{ $record->category->type ?? 'Ringan' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-12 text-center text-gray-400 italic text-sm">Belum ada aktivitas tercatat.</div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Global Trend Chart
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const trendDataRaw = @json($monthly_stats);
            const trendData = new Array(12).fill(0);
            trendDataRaw.forEach(item => { trendData[item.month - 1] = item.count; });

            const trendCtx = document.getElementById('globalTrendChart');
            if (trendCtx) {
                const gradient = trendCtx.getContext('2d').createLinearGradient(0, 0, 0, 300);
                gradient.addColorStop(0, 'rgba(99, 102, 241, 0.4)');
                gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

                new Chart(trendCtx, {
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
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { grid: { color: 'rgba(0,0,0,0.03)' }, ticks: { font: { size: 10, weight: 'bold' }, color: '#94a3b8' } },
                            x: { grid: { display: false }, ticks: { font: { size: 10, weight: 'bold' }, color: '#94a3b8' } }
                        }
                    }
                });
            }

            // Distribution Chart
            const categoryLabels = @json($category_stats->pluck('name'));
            const categoryCounts = @json($category_stats->pluck('violation_records_count'));

            const distCtx = document.getElementById('categoryDistributionChart');
            if (distCtx) {
                new Chart(distCtx, {
                    type: 'doughnut',
                    data: {
                        labels: categoryLabels,
                        datasets: [{
                            data: categoryCounts,
                            backgroundColor: ['#6366f1', '#f43f5e', '#fbbf24', '#10b981', '#8b5cf6'],
                            borderWidth: 0,
                            hoverOffset: 20
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    padding: 20,
                                    font: { size: 10, weight: 'bold' },
                                    color: '#64748b'
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>