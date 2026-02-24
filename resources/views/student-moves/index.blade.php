ketik<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kenaikan Kelas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div
                    class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded transition-opacity duration-500">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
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

                            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                                <!-- Source Class Card -->
                                <div
                                    class="w-full bg-blue-50 border border-blue-200 rounded-lg p-6 flex flex-col items-center text-center hover:shadow-md transition-shadow">
                                    <div class="bg-blue-100 p-3 rounded-full mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Dari Kelas (Asal)</h3>
                                    <select id="source_classroom_id" name="source_classroom_id"
                                        @change="updateDetails()"
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-center"
                                        required>
                                        <option value="">Pilih Kelas...</option>
                                        @foreach($classrooms as $classroom)
                                            <option value="{{ $classroom->id }}">{{ $classroom->name }}
                                                ({{ $classroom->students()->count() }} Siswa)</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Arrow Icon -->
                                <div class="flex-shrink-0">
                                    <div class="bg-gray-100 p-2 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="h-8 w-8 text-gray-400 transform rotate-90 md:rotate-0" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </div>
                                </div>

                                <!-- Target Class Card -->
                                <div
                                    class="w-full bg-green-50 border border-green-200 rounded-lg p-6 flex flex-col items-center text-center hover:shadow-md transition-shadow">
                                    <div class="bg-green-100 p-3 rounded-full mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Ke Kelas (Tujuan)</h3>
                                    <select id="target_classroom_id" name="target_classroom_id"
                                        @change="updateDetails()"
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-center"
                                        required>
                                        <option value="">Pilih Kelas...</option>
                                        @foreach($classrooms as $classroom)
                                            <option value="{{ $classroom->id }}">{{ $classroom->name }}
                                                ({{ $classroom->students()->count() }} Siswa)</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="mt-8 flex justify-center">
                                <x-primary-button type="button" @click="confirmMove()" class="px-8 py-3 text-lg">
                                    {{ __('Lanjutkan Kenaikan Kelas') }}
                                </x-primary-button>
                            </div>
                        </form>

                        <!-- Confirmation Modal -->
                        <x-modal name="confirm-move" :show="false" focusable>
                            <div class="p-6">
                                <h2 class="text-lg font-medium text-gray-900">
                                    Konfirmasi Kenaikan Kelas
                                </h2>

                                <div class="mt-4 text-sm text-gray-600">
                                    <p class="mb-4">Apakah Anda yakin ingin memproses kenaikan kelas dengan rincian
                                        berikut?</p>

                                    <div class="bg-gray-50 p-4 rounded-md border border-gray-200 mb-4">
                                        <div class="flex justify-between items-center mb-2">
                                            <span class="font-semibold text-gray-700">Kelas Asal:</span>
                                            <span class="text-gray-900" x-text="sourceClassName"></span>
                                        </div>
                                        <div class="flex justify-between items-center mb-2">
                                            <span class="font-semibold text-gray-700">Jumlah Siswa:</span>
                                            <span class="text-gray-900 font-bold" x-text="studentCount"></span>
                                        </div>
                                        <div class="border-t border-gray-200 my-2"></div>
                                        <div class="flex justify-between items-center">
                                            <span class="font-semibold text-gray-700">Kelas Tujuan:</span>
                                            <span class="text-green-600 font-bold text-lg"
                                                x-text="targetClassName"></span>
                                        </div>
                                    </div>

                                    <p class="text-red-600 font-medium">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        Peringatan: Tindakan ini tidak dapat dibatalkan. Pastikan data sudah benar.
                                    </p>
                                </div>

                                <div class="mt-6 flex justify-end">
                                    <x-secondary-button x-on:click="$dispatch('close-modal', 'confirm-move')">
                                        {{ __('Batal') }}
                                    </x-secondary-button>

                                    <x-primary-button class="ms-3"
                                        x-on:click="document.getElementById('moveForm').submit()">
                                        {{ __('Ya, Naikkan Siswa') }}
                                    </x-primary-button>
                                </div>
                            </div>
                        </x-modal>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>