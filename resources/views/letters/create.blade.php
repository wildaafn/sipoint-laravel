<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Surat Peringatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Section 1: Automatic Suggestions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4 text-red-600">⚠ Rekomendasi Tindak Lanjut (Berdasarkan Poin)</h3>
                    @if($suggested_students->isEmpty())
                        <p class="text-gray-500 italic">Tidak ada siswa yang perlu ditindaklanjuti saat ini.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-red-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-red-700 uppercase">Siswa</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-red-700 uppercase">Kelas</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-red-700 uppercase">Total Poin</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-red-700 uppercase">Saran Surat</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-red-700 uppercase">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($suggested_students as $student)
                                        <tr>
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $student->name }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-500">{{ $student->classroom->name ?? 'Tanpa Kelas' }}</td>
                                            <td class="px-4 py-3 text-sm font-bold text-red-600">{{ $student->total_points }}</td>
                                            <td class="px-4 py-3 text-sm">
                                                <span class="px-2 py-1 rounded text-xs font-bold bg-red-100 text-red-800">
                                                    {{ $student->suggested_sp }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-right">
                                                <button type="button" 
                                                    onclick="fillForm('{{ $student->id }}', '{{ $student->suggested_sp }}')"
                                                    class="inline-flex items-center px-3 py-1 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                    Buat Surat
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Section 2: Form Manual -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Form Surat Peringatan</h3>
                    <form method="POST" action="{{ route('letters.store') }}" class="space-y-4">
                        @csrf
                        
                        <!-- Student & Type Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="student_id" :value="__('Nama Siswa')" />
                                <select id="student_id" name="student_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach ($all_students as $s)
                                        <option value="{{ $s->id }}">{{ $s->name }} - {{ $s->classroom->name ?? 'Tanpa Kelas' }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('student_id')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="type" :value="__('Jenis Surat')" />
                                <select id="type" name="type" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="SP1">SP1 (Peringatan Pertama)</option>
                                    <option value="SP2">SP2 (Peringatan Kedua)</option>
                                    <option value="SP3">SP3 (Peringatan Ketiga)</option>
                                    <option value="Panggilan">Panggilan Orang Tua</option>
                                </select>
                                <x-input-error :messages="$errors->get('type')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Date & Rom Number Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="date" :value="__('Tanggal Surat')" />
                                <x-text-input id="date" class="block mt-1 w-full" type="date" name="date" :value="old('date', date('Y-m-d'))" required />
                                <x-input-error :messages="$errors->get('date')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="rom_number" :value="__('Nomor Surat')" />
                                <x-text-input id="rom_number" class="block mt-1 w-full" type="text" name="rom_number" :value="old('rom_number', '001/SP/BK/'.date('Y'))" required placeholder="Contoh: 001/SP/BK/2024" />
                                <x-input-error :messages="$errors->get('rom_number')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="notes" :value="__('Catatan Tambahan (Opsional)')" />
                            <textarea id="notes" name="notes" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"></textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4">
                                {{ __('Simpan Surat') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillForm(studentId, type) {
            document.getElementById('student_id').value = studentId;
            document.getElementById('type').value = type;
            // Scroll to form
            document.getElementById('student_id').scrollIntoView({ behavior: 'smooth' });
        }
    </script>
</x-app-layout>