<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-indigo-100 rounded-2xl shadow-sm">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-black text-2xl text-gray-800 leading-tight">
                        {{ __('Manajemen Kelas') }}
                    </h2>
                    <p class="text-xs font-bold text-gray-400 mt-1 uppercase tracking-widest">Sistem Pendataan Ruang
                        Belajar</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center md:justify-end gap-3 w-full md:w-auto">
                {{-- Tools Group --}}
                <div class="flex items-center bg-gray-50 p-1.5 rounded-2xl border border-gray-100 shadow-sm">
                    <a href="{{ route('classrooms.export') }}"
                        class="flex items-center gap-2 px-4 py-2.5 bg-white text-emerald-600 rounded-xl font-bold text-xs uppercase tracking-wider hover:bg-emerald-50 hover:shadow-md transition-all duration-300 border border-transparent hover:border-emerald-100">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Export
                    </a>
                    <a href="{{ route('classrooms.template') }}"
                        class="flex items-center gap-2 px-4 py-2.5 bg-white text-indigo-600 rounded-xl font-bold text-xs uppercase tracking-wider hover:bg-indigo-50 hover:shadow-md transition-all duration-300 border border-transparent hover:border-indigo-100 ml-1">
                        Excel Template
                    </a>
                </div>

                <button type="button" onclick="openImportModal()"
                    class="flex items-center gap-2 px-5 py-3 bg-amber-500 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-amber-600 hover:shadow-lg hover:shadow-amber-100 transition-all duration-300 transform active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                    </svg>
                    Import
                </button>

                <a href="{{ route('classrooms.create') }}"
                    class="flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-100 transition-all duration-300 transform active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Tambah Kelas
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Flash Messages --}}
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                    class="mb-6 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center gap-4 animate-fade-in-down">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500 flex items-center justify-center text-white shadow-lg shadow-emerald-100">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-black text-emerald-800 uppercase tracking-widest leading-none">Berhasil!</p>
                        <p class="text-xs font-bold text-emerald-600 mt-1">{{ session('success') }}</p>
                    </div>
                    <button @click="show = false" class="text-emerald-400 hover:text-emerald-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div x-data="{ show: true }" x-show="show"
                    class="mb-6 p-4 bg-rose-50 border border-rose-100 rounded-2xl flex items-center gap-4 animate-fade-in-down">
                    <div class="w-10 h-10 rounded-xl bg-rose-500 flex items-center justify-center text-white shadow-lg shadow-rose-100">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-black text-rose-800 uppercase tracking-widest leading-none">Terjadi Kesalahan</p>
                        <p class="text-xs font-bold text-rose-600 mt-1">{{ session('error') }}</p>
                    </div>
                    <button @click="show = false" class="text-rose-400 hover:text-rose-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 bg-rose-50 border border-rose-100 rounded-2xl flex flex-col gap-2">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-rose-500 flex items-center justify-center text-white shadow-lg shadow-rose-100">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <p class="text-sm font-black text-rose-800 uppercase tracking-widest leading-none">Validasi Gagal</p>
                    </div>
                    <ul class="list-disc list-inside text-xs font-bold text-rose-600 pl-14">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {{-- Search & Filter Card --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 mb-8 overflow-hidden relative">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-indigo-50 rounded-full opacity-50 blur-2xl">
                </div>
                <div class="relative z-10">
                    <form action="{{ route('classrooms.index') }}" method="GET"
                        class="flex flex-col lg:flex-row items-end gap-6">
                        <div class="flex-1 w-full">
                            <label
                                class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2.5 ml-1">Pencarian
                                Data</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Cari nama kelas..."
                                    class="block w-full pl-11 pr-4 py-3.5 bg-gray-50 border-transparent border-2 focus:border-indigo-500 focus:bg-white focus:ring-0 rounded-2xl text-sm font-semibold text-gray-700 placeholder:text-gray-400 transition-all duration-300">
                            </div>
                        </div>

                        <div class="w-full lg:w-48">
                            <label
                                class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2.5 ml-1">Tingkat</label>
                            <select name="level"
                                class="block w-full bg-gray-50 border-transparent border-2 focus:border-indigo-500 focus:bg-white focus:ring-0 rounded-2xl text-sm font-bold text-gray-700 transition-all duration-300">
                                <option value="">Semua</option>
                                @foreach($levels as $level)
                                    <option value="{{ $level }}" {{ request('level') == $level ? 'selected' : '' }}>
                                        {{ $level }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="w-full lg:w-64">
                            <label
                                class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2.5 ml-1">Jurusan</label>
                            <select name="major"
                                class="block w-full bg-gray-50 border-transparent border-2 focus:border-indigo-500 focus:bg-white focus:ring-0 rounded-2xl text-sm font-bold text-gray-700 transition-all duration-300">
                                <option value="">Semua Jurusan</option>
                                @foreach($majors as $major)
                                    <option value="{{ $major }}" {{ request('major') == $major ? 'selected' : '' }}>
                                        {{ $major }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-center gap-3 w-full lg:w-auto">
                            <button type="submit"
                                class="flex-1 lg:flex-none px-8 py-3.5 bg-gray-800 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-gray-200 hover:bg-black hover:shadow-gray-300 transition-all duration-300 active:scale-95">
                                Terapkan
                            </button>
                            @if(request()->anyFilled(['search', 'level', 'major']))
                                <a href="{{ route('classrooms.index') }}"
                                    class="p-3.5 bg-white text-red-500 border-2 border-red-50 rounded-2xl hover:bg-red-50 transition-all duration-300 group"
                                    title="Reset Filter">
                                    <svg class="h-5 w-5 transform group-hover:rotate-90 transition-transform duration-500"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Table Card --}}
            <div class="bg-white rounded-[2rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto overflow-visible">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50/50 border-b border-gray-100">
                                <th class="px-8 py-5 text-xs font-black uppercase tracking-widest text-gray-400">
                                    <a href="{{ route('classrooms.index', array_merge(request()->query(), ['sort' => 'name', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc'])) }}"
                                        class="flex items-center gap-2 group transition-colors hover:text-indigo-600">
                                        Nama Kelas
                                        @if(request('sort') == 'name')
                                            <svg class="w-3 h-3 {{ request('direction') == 'asc' ? '' : 'rotate-180' }} transition-transform"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        @else
                                            <svg class="w-3 h-3 opacity-0 group-hover:opacity-100 transition-opacity"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        @endif
                                    </a>
                                </th>
                                <th class="px-6 py-5 text-xs font-black uppercase tracking-widest text-gray-400">Jurusan
                                </th>
                                <th
                                    class="px-6 py-5 text-xs font-black uppercase tracking-widest text-gray-400 text-center">
                                    Jumlah Siswa</th>
                                <th class="px-6 py-5 text-xs font-black uppercase tracking-widest text-gray-400">Wali
                                    Kelas</th>
                                <th
                                    class="px-8 py-5 text-xs font-black uppercase tracking-widest text-gray-400 text-right">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($classrooms as $classroom)
                                <tr class="group hover:bg-indigo-50/20 transition-all duration-300">
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center font-black text-indigo-600 border border-gray-100 group-hover:scale-110 group-hover:bg-white group-hover:shadow-md transition-all duration-300">
                                                {{ substr($classroom->name, 0, 1) }}
                                            </div>
                                            <span
                                                class="text-sm font-black text-gray-800 tracking-tight">{{ $classroom->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-6">
                                        @if($classroom->major)
                                            <span
                                                class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-700 rounded-lg text-[10px] font-black uppercase tracking-wider border border-blue-100">
                                                {{ $classroom->major }}
                                            </span>
                                        @else
                                            <span class="text-xs font-bold text-gray-300 italic">N/A</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-6 text-center">
                                        <span
                                            class="inline-flex items-center px-4 py-1.5 bg-indigo-50 text-indigo-700 border border-indigo-100 rounded-2xl text-[10px] font-black group-hover:bg-indigo-600 group-hover:text-white group-hover:border-indigo-600 transition-all duration-300">
                                            {{ $classroom->students()->count() }} Siswa
                                        </span>
                                    </td>
                                    <td class="px-6 py-6">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-7 h-7 rounded-lg bg-indigo-100 flex items-center justify-center text-[10px] font-black text-indigo-600">
                                                {{ strtoupper(substr($classroom->teacher?->name ?? '?', 0, 1)) }}
                                            </div>
                                            <span
                                                class="text-sm font-bold text-gray-600 underline decoration-gray-200 decoration-2 underline-offset-4">{{ $classroom->teacher?->name ?? 'Belum Ditentukan' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('classrooms.edit', $classroom) }}"
                                                class="p-2.5 bg-white text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white border border-gray-100 hover:border-indigo-600 hover:shadow-lg hover:shadow-indigo-100 transition-all duration-300 transform active:scale-90"
                                                title="Edit Data">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <button type="button"
                                                onclick="openDeleteModal('{{ route('classrooms.destroy', $classroom) }}', 'Apakah Anda yakin ingin menghapus kelas {{ $classroom->name }}?')"
                                                class="p-2.5 bg-white text-rose-500 rounded-xl hover:bg-rose-500 hover:text-white border border-gray-100 hover:border-rose-500 hover:shadow-lg hover:shadow-rose-100 transition-all duration-300 transform active:scale-90"
                                                title="Hapus Data">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-16 text-center">
                                        <div class="flex flex-col items-center gap-4">
                                            <div
                                                class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center border-4 border-white shadow-inner">
                                                <svg class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <p class="text-sm font-black text-gray-400 uppercase tracking-widest">Data Tidak
                                                Ditemukan</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{-- Pagination Styling --}}
                <div class="bg-gray-50/50 p-6 border-t border-gray-100">
                    {{ $classrooms->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modern Import Modal -->
    <div id="importModal" class="fixed inset-0 z-[60] hidden overflow-y-auto" aria-labelledby="modal-title"
        role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" aria-hidden="true"
                onclick="closeImportModal()"></div>

            <div
                class="inline-block align-middle bg-white rounded-[2.5rem] text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-lg sm:w-full border border-white">
                <form action="{{ route('classrooms.import') }}" method="POST" enctype="multipart/form-data" class="m-0" x-data="{ importing: false }" @submit="importing = true">
                    @csrf
                    <div class="bg-indigo-600 px-8 py-10 text-white relative">
                        <div class="absolute top-0 right-0 -mt-8 -mr-8 w-32 h-32 bg-white/10 rounded-full blur-3xl">
                        </div>
                        <div class="relative z-10 flex items-center gap-6">
                            <div class="p-4 bg-white/20 rounded-2xl backdrop-blur-md">
                                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-black tracking-tight" id="modal-title">Import Data Kelas</h3>
                                <p
                                    class="text-indigo-100 text-sm font-medium mt-1 uppercase tracking-widest leading-none">
                                    Format Excel (.xlsx, .xls)</p>
                            </div>
                        </div>
                    </div>

                    <div class="px-8 pt-8 pb-10">
                        <div class="space-y-6">
                            <div class="bg-blue-50 border border-blue-100 p-4 rounded-2xl flex gap-3">
                                <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-xs text-blue-700 font-bold leading-relaxed">
                                    Pastikan format file Anda sesuai dengan template Sipoin SMK Islam 1 Blitar untuk menghindari kesalahan
                                    data.
                                </p>
                            </div>

                            <div class="relative">
                                <label
                                    class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-200 rounded-[2rem] bg-gray-50 hover:bg-gray-100 hover:border-indigo-300 transition-all cursor-pointer group">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-10 h-10 text-gray-300 group-hover:text-indigo-500 mb-3 transition-colors"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                        </svg>
                                        <p class="mb-2 text-sm text-gray-500 group-hover:text-gray-700"><span
                                                class="font-black">Klik untuk upload</span> atau drag and drop</p>
                                        <p class="text-xs text-gray-400 uppercase tracking-widest font-black">XLSX, XLS,
                                            atau CSV</p>
                                    </div>
                                    <input type="file" id="import_file" name="file" class="hidden" required
                                        onchange="document.getElementById('file_name_display').innerText = this.files[0] ? this.files[0].name : 'Belum ada file'" />
                                    <div id="file_name_display"
                                        class="absolute bottom-4 text-[10px] font-black text-indigo-600 bg-white/80 backdrop-blur-sm px-4 py-1.5 rounded-full shadow-sm border border-indigo-100 truncate max-w-[80%]">
                                        Pilih file...
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="px-8 pb-8 flex flex-col sm:flex-row-reverse gap-3">
                        <button type="submit" :disabled="importing"
                            class="w-full sm:w-auto px-10 py-4 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-indigo-700 hover:shadow-xl hover:shadow-indigo-100 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                            <template x-if="importing">
                                <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </template>
                            <span x-text="importing ? 'Sedang Import...' : 'Mulai Import'"></span>
                        </button>
                        <button type="button" onclick="closeImportModal()"
                            class="w-full sm:w-auto px-10 py-4 bg-gray-100 text-gray-500 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-gray-200 transition-all">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openImportModal() {
            document.getElementById('importModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        function closeImportModal() {
            document.getElementById('importModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    </script>

    <x-delete-modal />
</x-app-layout>