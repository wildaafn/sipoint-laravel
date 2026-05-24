<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kenaikan Kelas & Kelulusan Massal') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-2xl shadow-sm transition-opacity duration-500 font-bold text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- Left Column: Individual Promotion -->
                <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8">
                    <h3 class="text-lg font-black text-gray-800 mb-2 uppercase tracking-wide">Kenaikan Kelas Per Kelas</h3>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-6">Pindahkan seluruh siswa dari kelas asal ke kelas tujuan secara spesifik</p>

                    <div x-data="{ 
                        showModal: false,
                        sourceClassId: '',
                        targetClassId: '',
                        sourceClassName: '',
                        targetClassName: '',
                        studentCount: 0,
                        
                        updateDetails() {
                            const sourceSelect = document.getElementById('source_classroom_id');
                            const targetSelect = document.getElementById('target_classroom_id');
                            
                            this.sourceClassId = sourceSelect.value;
                            this.targetClassId = targetSelect.value;
                            
                            if (sourceSelect.selectedIndex > 0) {
                                const text = sourceSelect.options[sourceSelect.selectedIndex].text;
                                this.sourceClassName = text.split(' (')[0];
                                const countMatch = text.match(/\((\d+) Siswa\)/);
                                this.studentCount = countMatch ? countMatch[1] : 0;
                            } else {
                                this.sourceClassName = '-';
                                this.studentCount = 0;
                            }
                            
                            if (targetSelect.selectedIndex > 0) {
                                this.targetClassName = targetSelect.options[targetSelect.selectedIndex].text.split(' (')[0];
                            } else {
                                this.targetClassName = '-';
                            }
                        },
                        
                        confirmMove() {
                            if (!this.sourceClassId || !this.targetClassId) {
                                alert('Mohon pilih kelas asal dan kelas tujuan terlebih dahulu.');
                                return;
                            }
                            if (this.sourceClassId === this.targetClassId) {
                                alert('Kelas asal dan tujuan tidak boleh sama.');
                                return;
                            }
                            this.$dispatch('open-modal', 'confirm-move');
                        }
                    }">
                        <form id="moveForm" action="{{ route('student-moves.store') }}" method="POST">
                            @csrf

                            <div class="space-y-6">
                                <!-- Source Class Card -->
                                <div class="bg-blue-50/50 border border-blue-100 rounded-2xl p-6 flex flex-col items-center text-center">
                                    <div class="bg-blue-100/80 p-3 rounded-full mb-3 text-blue-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                    </div>
                                    <h4 class="text-sm font-black text-gray-700 uppercase tracking-tight mb-2">Dari Kelas (Asal)</h4>
                                    <select id="source_classroom_id" name="source_classroom_id"
                                        @change="updateDetails()"
                                        class="block w-full border-gray-100 bg-gray-50 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm text-center font-bold text-sm"
                                        required>
                                        <option value="">Pilih Kelas...</option>
                                        @foreach($classrooms as $classroom)
                                            <option value="{{ $classroom->id }}">{{ $classroom->name }}
                                                ({{ $classroom->students()->count() }} Siswa)</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Arrow Down -->
                                <div class="flex justify-center">
                                    <div class="bg-gray-100 p-2 rounded-full text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 13l-7 7-7-7m14-6l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>

                                <!-- Target Class Card -->
                                <div class="bg-green-50/50 border border-green-100 rounded-2xl p-6 flex flex-col items-center text-center">
                                    <div class="bg-green-100/80 p-3 rounded-full mb-3 text-green-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                        </svg>
                                    </div>
                                    <h4 class="text-sm font-black text-gray-700 uppercase tracking-tight mb-2">Ke Kelas (Tujuan)</h4>
                                    <select id="target_classroom_id" name="target_classroom_id"
                                        @change="updateDetails()"
                                        class="block w-full border-gray-100 bg-gray-50 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm text-center font-bold text-sm"
                                        required>
                                        <option value="">Pilih Kelas...</option>
                                        <option value="graduated" class="text-red-600 font-black">🎓 KELUARKAN / LULUSKAN (HAPUS PERMANEN)</option>
                                        @foreach($classrooms as $classroom)
                                            <option value="{{ $classroom->id }}">{{ $classroom->name }}
                                                ({{ $classroom->students()->count() }} Siswa)</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="mt-8 flex justify-center">
                                <x-primary-button type="button" @click="confirmMove()" class="w-full justify-center py-3.5 text-xs font-black uppercase tracking-widest rounded-xl">
                                    {{ __('PROSES KENAIKAN KELAS') }}
                                </x-primary-button>
                            </div>
                        </form>

                        <!-- Confirmation Modal -->
                        <x-modal name="confirm-move" :show="false" focusable>
                            <div class="p-6">
                                <h2 class="text-lg font-black text-gray-800 mb-2 uppercase">
                                    Konfirmasi Kenaikan Kelas
                                </h2>
                                <div class="mt-4 text-sm text-gray-600">
                                    <p class="mb-4">Apakah Anda yakin ingin memproses kenaikan kelas dengan rincian berikut?</p>

                                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 mb-4 space-y-2 font-medium">
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-500 uppercase text-xs tracking-wider">Kelas Asal:</span>
                                            <span class="text-gray-900 font-bold" x-text="sourceClassName"></span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-500 uppercase text-xs tracking-wider">Jumlah Siswa:</span>
                                            <span class="text-gray-900 font-bold" x-text="studentCount"></span>
                                        </div>
                                        <div class="border-t border-gray-200 my-2"></div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-500 uppercase text-xs tracking-wider">Kelas Tujuan:</span>
                                            <span class="text-indigo-600 font-black text-base" x-text="targetClassName"></span>
                                        </div>
                                    </div>

                                    <p class="text-red-600 font-bold text-xs uppercase tracking-wider flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        Tindakan ini tidak dapat dibatalkan!
                                    </p>
                                </div>

                                <div class="mt-6 flex justify-end gap-3">
                                    <x-secondary-button x-on:click="$dispatch('close-modal', 'confirm-move')">
                                        {{ __('Batal') }}
                                    </x-secondary-button>
                                    <x-primary-button x-on:click="document.getElementById('moveForm').submit()">
                                        {{ __('Ya, Proses Sekarang') }}
                                    </x-primary-button>
                                </div>
                            </div>
                        </x-modal>
                    </div>
                </div>

                <!-- Right Column: Mass & Major Promotion Tools -->
                <div class="space-y-8">
                    
                    <!-- Card 1: Graduate All Grade 12 Instantly -->
                    <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8">
                        <h3 class="text-lg font-black text-gray-800 mb-2 uppercase tracking-wide">Kelulusan Kelas 12 Massal</h3>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-6">Luluskan seluruh siswa aktif dari seluruh kelas XII sekaligus</p>
                        
                        <div class="bg-amber-50/50 border border-amber-100 rounded-2xl p-6 mb-6">
                            <p class="text-sm text-amber-800 leading-relaxed font-medium">
                                Aksi ini akan secara instan menghapus seluruh siswa kelas XII beserta seluruh riwayat poin, pelanggaran, surat peringatan, dan bimbingan konseling mereka secara permanen dari sistem untuk menjaga database tetap bersih dan ringan.
                            </p>
                        </div>

                        <form action="{{ route('student-moves.graduate-12') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin meluluskan SELURUH siswa kelas XII secara massal?');">
                            @csrf
                            <button type="submit" class="w-full py-4 bg-amber-600 text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-amber-700 transition shadow-lg shadow-amber-100 flex items-center justify-center gap-2">
                                🎓 LULUSKAN SEMUA KELAS XII (MASSAL)
                            </button>
                        </form>
                    </div>

                    <!-- Card 2: Mass / Major-based Promotion Wizard -->
                    <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-white p-8">
                        <h3 class="text-lg font-black text-gray-800 mb-2 uppercase tracking-wide">Kenaikan Kelas Massal Per Jurusan</h3>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-6">Menaikkan kelas 10 ke 11, dan 11 ke 12 berdasarkan jurusan untuk hemat waktu</p>

                        <form action="{{ route('student-moves.mass-promote') }}" method="POST" onsubmit="return confirm('PERINGATAN KENAIKAN KELAS MASSAL:\nIni akan memproses kelulusan Kelas XII, menaikkan Kelas XI ke XII, dan Kelas X ke XI untuk jurusan yang dipilih.\n\nApakah Anda yakin?');">
                            @csrf
                            
                            <div class="space-y-6 mb-6">
                                <div class="bg-indigo-50/50 border border-indigo-100 rounded-2xl p-6">
                                    <label class="block text-xs font-black text-indigo-800 uppercase tracking-wider mb-2">Pilih Jurusan (Major)</label>
                                    <select name="major" class="block w-full border-indigo-100 bg-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm font-bold text-sm" required>
                                        <option value="all">Semua Jurusan (All Majors)</option>
                                        <option value="TKJ">TKJ (Teknik Komputer & Jaringan)</option>
                                        <option value="TSM">TSM (Teknik Sepeda Motor)</option>
                                        <option value="TKRO">TKRO (Teknik Kendaraan Ringan Otomotif)</option>
                                        <option value="TPM">TPM (Teknik Pemesinan)</option>
                                        <option value="TITL">TITL (Teknik Instalasi Tenaga Listrik)</option>
                                        <option value="DPIB">DPIB (Desain Pemodelan & Informasi Bangunan)</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit" class="w-full py-4 bg-indigo-600 text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-100 flex items-center justify-center gap-2">
                                📈 JALANKAN KENAIKAN KELAS MASSAL
                            </button>
                        </form>
                    </div>

                </div>
            </div>

            <!-- Bottom Row: Yearly Reset (Super Admin Only) -->
            @role('super-admin')
            <div class="bg-red-50 border border-red-200 rounded-3xl p-8 hover:shadow-lg transition duration-300">
                <div class="flex items-center gap-4 mb-4">
                    <div class="bg-red-100 p-3 rounded-full text-red-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-red-800 uppercase tracking-wider">Reset Poin & Riwayat Tahunan</h3>
                        <p class="text-[9px] font-black text-red-600 uppercase tracking-widest mt-0.5">Aksi Super Admin Sahaja</p>
                    </div>
                </div>
                <p class="text-sm text-red-700 leading-relaxed mb-6 font-medium">
                    Setiap akhir tahun ajaran, Anda dapat menghapus seluruh riwayat laporan pelanggaran, data konseling, serta surat peringatan secara permanen, sekaligus mengembalikan (reset) poin seluruh siswa aktif kembali menjadi <strong>0 (nol)</strong>.
                </p>
                <form action="{{ route('student-moves.reset') }}" method="POST" onsubmit="return confirm('PERINGATAN SANGAT KRITIS:\nTindakan ini akan MENGHAPUS SELURUH riwayat pelanggaran, konseling, dan surat peringatan secara permanen, serta mereset poin semua siswa menjadi 0.\n\nApakah Anda yakin ingin melanjutkan?');">
                    @csrf
                    <x-danger-button type="submit" class="w-full justify-center py-3.5 text-xs font-black uppercase tracking-widest rounded-xl shadow-lg shadow-red-100">
                        RESET TOTAL POIN & HAPUS SEMUA LAPORAN
                    </x-danger-button>
                </form>
            </div>
            @endrole

        </div>
    </div>
</x-app-layout>