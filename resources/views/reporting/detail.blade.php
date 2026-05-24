<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('reporting.index') }}"
                    class="p-2 bg-white border border-gray-100 rounded-xl text-gray-400 hover:text-indigo-600 hover:border-indigo-100 transition shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <h2 class="font-black text-2xl text-gray-800 leading-tight">
                    {{ __('Laporan Detail:') }} <span class="text-indigo-600">{{ $classroom->name }}</span>
                </h2>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="window.print()"
                    class="px-4 py-2 bg-indigo-600 rounded-xl text-sm font-black text-white hover:bg-indigo-700 transition flex items-center gap-2 shadow-lg shadow-indigo-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                        </path>
                    </svg>
                    CETAK DETAIL
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Print Header (Hidden on Screen) -->
            <div class="hidden print:block mb-8 border-b-2 border-black pb-4 text-center">
                <h1 class="text-2xl font-black uppercase text-black">SMK Islam 1 Blitar</h1>
                <p class="text-xs text-black">Jl. Musi No. 6, Kauman, Kec. Kepanjenkidul, Kota Blitar, Jawa Timur, 66117</p>
                <p class="text-[10px] text-black italic">Email: smkislam@gmail.com | Website: https://smkislam1blitar.sch.id/</p>
                <div class="mt-4 text-lg font-black uppercase tracking-widest border-t border-black pt-2">
                    Laporan Pelanggaran Siswa: {{ $classroom->name }}
                </div>
                <p class="text-[10px] font-bold uppercase mt-1">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
            </div>

            <!-- Filter Bar -->
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-6">
                <form action="{{ route('reporting.show', $classroom->id) }}" method="GET"
                    class="flex flex-col md:flex-row items-end gap-4">
                    <div class="flex-1 grid grid-cols-2 gap-4 w-full">
                        <div class="space-y-1">
                            <label
                                class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Mulai</label>
                            <input type="date" name="start_date" value="{{ $startDate }}"
                                class="w-full rounded-2xl border-gray-100 bg-gray-50 px-4 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-50/50 transition-all">
                        </div>
                        <div class="space-y-1">
                            <label
                                class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Selesai</label>
                            <input type="date" name="end_date" value="{{ $endDate }}"
                                class="w-full rounded-2xl border-gray-100 bg-gray-50 px-4 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-50/50 transition-all">
                        </div>
                    </div>
                    <button type="submit"
                        class="w-full md:w-auto px-8 py-3.5 bg-gray-900 text-white text-xs font-black uppercase tracking-widest rounded-2xl hover:bg-black transition shadow-lg">
                        Filter Data
                    </button>
                </form>
            </div>

            <!-- Summary Statistic Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div
                    class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8 relative overflow-hidden group">
                    <div
                        class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700">
                    </div>
                    <div class="relative z-10">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Kasus
                        </div>
                        <div class="text-4xl font-black text-gray-900 leading-none">{{ $total_stats->total_violations }}
                        </div>
                        <div class="mt-4 text-[10px] font-bold text-indigo-500 uppercase flex items-center gap-1">
                            <div class="w-1.5 h-1.5 rounded-full bg-indigo-500"></div> Tercatat dalam periode
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8 relative overflow-hidden group">
                    <div
                        class="absolute -right-4 -top-4 w-24 h-24 bg-rose-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700">
                    </div>
                    <div class="relative z-10">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Akumulasi Poin
                        </div>
                        <div class="text-4xl font-black text-gray-900 leading-none">
                            {{ $total_stats->total_points ?? 0 }}</div>
                        <div class="mt-4 text-[10px] font-bold text-rose-500 uppercase flex items-center gap-1">
                            <div class="w-1.5 h-1.5 rounded-full bg-rose-500"></div> Beban poin kelas
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8 relative overflow-hidden group">
                    <div
                        class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700">
                    </div>
                    <div class="relative z-10">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Siswa
                        </div>
                        <div class="text-4xl font-black text-gray-900 leading-none">{{ $classroom->students->count() }}
                        </div>
                        <div class="mt-4 text-[10px] font-bold text-emerald-500 uppercase flex items-center gap-1">
                            <div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div> Terdaftar di
                            {{ $classroom->name }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Category Chart -->
                <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-lg font-black text-gray-800">Komposisi Pelanggaran</h3>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Berdasarkan
                                Kategori</p>
                        </div>
                    </div>
                    <div class="h-72 w-full">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>

                <!-- Trend Chart -->
                <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-lg font-black text-gray-800">Tren Bulanan Kelas</h3>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Data Tahun
                                {{ date('Y') }}</p>
                        </div>
                    </div>
                    <div class="h-72 w-full">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Detailed Lists -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                <!-- Top Violators in Class -->
                <div
                    class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white overflow-hidden flex flex-col">
                    <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
                        <h3 class="text-lg font-black text-gray-800 tracking-tight">Top 5 Poin Terbanyak</h3>
                        <span
                            class="px-3 py-1 bg-amber-100 text-amber-600 rounded-full text-[10px] font-black uppercase">Fokus
                            Utama</span>
                    </div>
                    <div class="flex-1 divide-y divide-gray-50 overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th
                                        class="px-8 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                        Siswa</th>
                                    <th
                                        class="px-8 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">
                                        Poin</th>
                                    <th
                                        class="px-8 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($top_students as $student)
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="px-8 py-5">
                                            <div class="text-sm font-black text-gray-900">{{ $student->name }}</div>
                                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-tight">
                                                {{ $student->nis }}</div>
                                        </td>
                                        <td class="px-8 py-5 text-right font-black text-rose-600 text-sm">
                                            {{ $student->total_points }}
                                        </td>
                                        <td class="px-8 py-5 text-right">
                                            <a href="{{ route('counselings.create', ['student_id' => $student->id]) }}"
                                                class="inline-flex items-center px-4 py-2 bg-indigo-50 text-indigo-600 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 hover:text-white transition">
                                                Konseling
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-8 py-12 text-center text-gray-400 italic text-sm">Belum
                                            ada data dalam periode ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Violations List -->
                <div
                    class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white overflow-hidden flex flex-col">
                    <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
                        <h3 class="text-lg font-black text-gray-800 tracking-tight">10 Record Terakhir</h3>
                        <span
                            class="px-3 py-1 bg-gray-100 text-gray-500 rounded-full text-[10px] font-black uppercase">Timeline</span>
                    </div>
                    <div class="flex-1 divide-y divide-gray-50">
                        @forelse($recent_violations as $record)
                            <div class="p-6 hover:bg-gray-50 transition flex items-center gap-4">
                                <div
                                    class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center font-black text-orange-600 text-xs shadow-sm">
                                    {{ $record->points }}
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-sm font-black text-gray-900 leading-tight">{{ $record->student->name ?? 'Siswa Terhapus / Tidak Ditemukan' }}
                                    </h4>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tight mt-1">
                                        {{ $record->category->name ?? 'Kategori Terhapus' }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-[10px] font-black text-gray-300 uppercase leading-none">
                                        {{ \Carbon\Carbon::parse($record->incident_date)->format('d M') }}</div>
                                    <div class="text-[10px] text-gray-400 font-bold uppercase mt-1">
                                        {{ \Carbon\Carbon::parse($record->incident_date)->format('Y') }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="p-12 text-center text-gray-400 italic text-sm">Belum ada pelanggaran tercatat.</div>
                        @endforelse
                    </div>
                </div>

            </div>

            <!-- Signature Section (Hidden on Screen) -->
            <div class="hidden print:grid grid-cols-3 gap-8 mt-12 text-center text-[10px]">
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
                <div class="flex flex-col justify-between h-32">
                    <div>
                        <p class="font-bold text-white">.</p> <!-- Spacer -->
                        <p>Wali Kelas {{ $classroom->name }}</p>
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
            // Category Chart
            const categoryLabels = @json($category_stats->pluck('name'));
            const categoryData = @json($category_stats->pluck('count'));

            new Chart(document.getElementById('categoryChart'), {
                type: 'doughnut',
                data: {
                    labels: categoryLabels,
                    datasets: [{
                        data: categoryData,
                        backgroundColor: [
                            '#6366f1', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#3b82f6', '#f43f5e'
                        ],
                        borderWidth: 0,
                        hoverOffset: 20
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, font: { size: 10, weight: 'bold' }, padding: 20 } }
                    }
                }
            });

            // Monthly Trend Chart
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const trendDataRaw = @json($monthly_trend);
            const trendData = new Array(12).fill(0);
            trendDataRaw.forEach(item => { trendData[item.month - 1] = item.count; });

            const trendCtx = document.getElementById('trendChart');
            const trendGradient = trendCtx.getContext('2d').createLinearGradient(0, 0, 0, 300);
            trendGradient.addColorStop(0, 'rgba(99, 102, 241, 0.4)');
            trendGradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Jumlah Pelanggaran',
                        data: trendData,
                        borderColor: '#6366f1',
                        backgroundColor: trendGradient,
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
                        y: {
                            grid: { color: 'rgba(0,0,0,0.03)' },
                            ticks: { font: { size: 10, weight: 'bold' }, color: '#94a3b8', precision: 0 }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 10, weight: 'bold' }, color: '#94a3b8' }
                        }
                    }
                }
            });
        });
    </script>

    <style>
        @media print {
            .py-12 { padding: 0 !important; }
            nav, header, button, form, a[href*="counselings"] { display: none !important; }
            .bg-white, .bg-gray-50, .bg-gray-50\/50, .shadow-xl { 
                background-color: #fff !important; 
                box-shadow: none !important; 
                border: 1px solid #f1f5f9 !important;
            }
            .max-w-7xl { max-width: 100% !important; margin: 0 !important; padding: 0 !important; }
            .grid-cols-1, .md\:grid-cols-3, .lg\:grid-cols-2 { display: block !important; width: 100% !important; }
            .rounded-3xl, .rounded-2xl { border-radius: 0 !important; }
            .p-8, .p-6 { padding: 1.5rem 0 !important; }
            canvas { max-height: 250px !important; width: 100% !important; margin-bottom: 2rem !important; }
            .divide-y > * { border-bottom: 1px solid #f1f5f9 !important; }
            .mb-8 { margin-bottom: 1rem !important; }
            h2, h3, .text-gray-900 { color: #000 !important; }
            .text-indigo-600 { color: #4f46e5 !important; }
            .group .absolute { display: none !important; }
        }
    </style>
</x-app-layout>