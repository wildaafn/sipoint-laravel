<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Konseling') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 border-b border-gray-200 pb-4">
                        <div class="flex justify-between items-start">
                            <h3 class="text-lg font-medium text-gray-900">Data Siswa</h3>
                            <a href="{{ route('counselings.edit', $counseling) }}"
                                class="text-indigo-600 hover:text-indigo-900 text-sm">Edit Data</a>
                        </div>
                        <dl class="mt-4 grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Nama Lengkap</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $counseling->student->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">NIS / NISN</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $counseling->student->nis }} /
                                    {{ $counseling->student->nisn }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Kelas</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $counseling->student->classroom->name ?? '-' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-4">Detail
                            Konseling</h3>
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-6">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Tanggal</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $counseling->date->translatedFormat('l, d F Y') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Topik / Permasalahan</dt>
                                <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $counseling->topic }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Catatan / Hasil</dt>
                                <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line bg-gray-50 p-4 rounded-md">
                                    {{ $counseling->notes ?: 'Tidak ada catatan.' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="mt-1">
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                        {{ $counseling->status === 'Selesai' ? 'bg-green-100 text-green-800' :
    ($counseling->status === 'Dalam Proses' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                        {{ $counseling->status }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Konselor</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $counseling->counselor->name ?? 'Tidak diketahui' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <a href="{{ route('counselings.index') }}"
                            class="bg-gray-200 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>