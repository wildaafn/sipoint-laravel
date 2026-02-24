<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Catat Pelanggaran Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('violation-records.store') }}" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="student_id" :value="__('Pilih Siswa')" />
                                <select id="student_id" name="student_id"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm select2"
                                    required>
                                    <option value="">-- Cari atau Pilih Siswa --</option>
                                    @foreach ($students as $student)
                                        <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                            {{ $student->name }} ({{ $student->classroom->name ?? '-' }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('student_id')" />
                            </div>

                            <div>
                                <x-input-label for="violation_category_id" :value="__('Jenis Pelanggaran')" />
                                <select id="violation_category_id" name="violation_category_id"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    required>
                                    <option value="">-- Pilih Jenis Pelanggaran --</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('violation_category_id') == $category->id ? 'selected' : '' }}>
                                            [{{ strtoupper($category->type) }}] {{ $category->name }}
                                            ({{ $category->points }} Poin)
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('violation_category_id')" />
                            </div>

                            <div>
                                <x-input-label for="incident_date" :value="__('Tanggal Kejadian')" />
                                <x-text-input id="incident_date" name="incident_date" type="date"
                                    class="mt-1 block w-full" :value="old('incident_date', date('Y-m-d'))" required />
                                <x-input-error class="mt-2" :messages="$errors->get('incident_date')" />
                            </div>

                            <div>
                                <x-input-label for="description" :value="__('Keterangan Tambahan')" />
                                <x-text-input id="description" name="description" type="text" class="mt-1 block w-full"
                                    :value="old('description')"
                                    placeholder="Contoh: Kejadian di kantin saat istirahat" />
                                <x-input-error class="mt-2" :messages="$errors->get('description')" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4 pt-4">
                            <x-primary-button class="bg-red-600 hover:bg-red-700 active:bg-red-900 focus:ring-red-500">
                                {{ __('Catat Pelanggaran') }}
                            </x-primary-button>
                            <a href="{{ route('violation-records.index') }}"
                                class="text-sm text-gray-600 hover:text-gray-900">{{ __('Batal') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>