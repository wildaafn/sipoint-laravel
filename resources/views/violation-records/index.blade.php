<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Riwayat Pelanggaran Siswa') }}
            </h2>
            @hasanyrole('super-admin|gds|guru-bk')
            <a href="{{ route('violation-records.scan') }}"
                class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('Catat Pelanggaran Baru') }}
            </a>
            @endhasanyrole
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div
                    class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded transition-opacity duration-500">
                    {{ session('success') }}
                </div>
            @endif
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <!-- Toolbar: Search & Filter -->
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4 p-4 bg-gray-50 rounded-lg border border-gray-100">
                        <form action="{{ route('violation-records.index') }}" method="GET" class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                            <x-text-input name="search" placeholder="Cari nama siswa atau NIS..." value="{{ request('search') }}" class="w-full md:w-48" />
                            
                            <select name="category_id" class="rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm" onchange="this.form.submit()">
                                <option value="">Semua Kategori</option>
                                @foreach($violationCategories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>

                            <select name="classroom_id" class="rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm" onchange="this.form.submit()">
                                <option value="">Semua Kelas</option>
                                @foreach($classrooms as $classroom)
                                    <option value="{{ $classroom->id }}" {{ request('classroom_id') == $classroom->id ? 'selected' : '' }}>{{ $classroom->name }}</option>
                                @endforeach
                            </select>

                            <x-primary-button type="submit">Cari</x-primary-button>
                            @if(request()->anyFilled(['search', 'category_id', 'classroom_id', 'sort']))
                                <a href="{{ route('violation-records.index') }}" class="text-sm text-gray-600 hover:text-gray-900 ml-1">Reset</a>
                            @endif
                        </form>
                    </div>

                    @php
                        $currentSort = request('sort', 'incident_date');
                        $currentDir = request('direction', 'desc');
                        $nextDir = $currentDir === 'asc' ? 'desc' : 'asc';
                    @endphp

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'incident_date', 'direction' => $currentSort === 'incident_date' ? $nextDir : 'desc']) }}" class="hover:text-gray-700">
                                            Tanggal {!! $currentSort === 'incident_date' ? ($currentDir === 'asc' ? '↑' : '↓') : '' !!}
                                        </a>
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Siswa</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Kelas</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Pelanggaran</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'points', 'direction' => $currentSort === 'points' ? $nextDir : 'desc']) }}" class="hover:text-gray-700">
                                            Poin {!! $currentSort === 'points' ? ($currentDir === 'asc' ? '↑' : '↓') : '' !!}
                                        </a>
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Pelapor</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($records as $record)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ \Carbon\Carbon::parse($record->incident_date)->format('d/m/Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $record->student->name ?? 'Siswa Terhapus / Tidak Ditemukan' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $record->student?->classroom->name ?? '-' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            <div class="font-semibold">{{ $record->category->name ?? 'Kategori Terhapus' }}</div>
                                            @if($record->description)
                                                <div class="text-xs italic">{{ $record->description }}</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <span class="font-bold text-red-600">+{{ $record->points }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $record->reporter->name ?? 'Sistem' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            @hasanyrole('super-admin|gds|guru-bk')
                                            <button type="button" onclick="openDeleteModal('{{ route('violation-records.destroy', $record) }}', 'Apakah Anda yakin ingin menghapus catatan pelanggaran ini? Poin siswa akan dikurangi kembali.')" class="inline-flex items-center px-2.5 py-1.5 bg-red-50 text-red-700 rounded-md hover:bg-red-100 transition duration-150" title="Hapus">
                                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                                <span class="text-xs font-semibold">Hapus</span>
                                            </button>
                                            @else
                                            <span class="text-gray-400 text-xs italic">Hanya Baca</span>
                                            @endhasanyrole
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7"
                                            class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500">Belum ada
                                            catatan pelanggaran.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $records->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-delete-modal />
</x-app-layout>