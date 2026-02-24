<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Katalog Pelanggaran') }}
            </h2>
            <a href="{{ route('violation-categories.create') }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('Tambah Kategori') }}
            </a>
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
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <!-- Toolbar: Search, Filter & Import/Export -->
                <div
                    class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-6 gap-4 p-4 bg-gray-50 rounded-lg border border-gray-100">
                    <div class="flex flex-wrap items-center gap-2 w-full lg:w-auto">
                        <a href="{{ route('violation-categories.export') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none transition ease-in-out duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Export
                        </a>
                        <a href="{{ route('violation-categories.template') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none transition ease-in-out duration-150">
                            Template
                        </a>

                        <form action="{{ route('violation-categories.index') }}" method="GET"
                            class="flex flex-wrap items-center gap-2 flex-grow sm:flex-grow-0 ml-0 lg:ml-4">
                            <x-text-input name="search" placeholder="Cari nama..." value="{{ request('search') }}"
                                class="w-full sm:w-48" />
                            
                            <select name="type" class="rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm" onchange="this.form.submit()">
                                <option value="">Semua Tipe</option>
                                @foreach(['ringan' => 'Ringan', 'sedang' => 'Sedang', 'berat' => 'Berat'] as $value => $label)
                                    <option value="{{ $value }}" {{ request('type') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>

                            <x-primary-button type="submit">Cari</x-primary-button>
                            @if(request()->anyFilled(['search', 'type', 'sort']))
                                <a href="{{ route('violation-categories.index') }}" class="text-sm text-gray-600 hover:text-gray-900 ml-1">Reset</a>
                        @endif
                        </form>
                    </div>

                    <form action="{{ route('violation-categories.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2 w-full lg:w-auto mt-2 lg:mt-0 pt-4 lg:pt-0 border-t lg:border-t-0 border-gray-200">
                        @csrf
                        <input type="file" name="file" class="block w-full text-xs text-gray-500
                            file:mr-2 file:py-1 file:px-2
                            file:rounded-md file:border-0
                            file:text-xs file:font-semibold
                            file:bg-indigo-50 file:text-indigo-700
                            hover:file:bg-indigo-100
                        " required>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none transition ease-in-out duration-150">
                            Import
                        </button>
                    </form>
                </div>

                @php
                    $currentSort = request('sort', 'name');
                    $currentDir = request('direction', 'asc');
                    $nextDir = $currentDir === 'asc' ? 'desc' : 'asc';
                @endphp

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'name', 'direction' => $currentSort === 'name' ? $nextDir : 'asc']) }}" class="hover:text-gray-700">
                                        Nama Pelanggaran {!! $currentSort === 'name' ? ($currentDir === 'asc' ? '↑' : '↓') : '' !!}
                                    </a>
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'type', 'direction' => $currentSort === 'type' ? $nextDir : 'asc']) }}" class="hover:text-gray-700">
                                        Tipe {!! $currentSort === 'type' ? ($currentDir === 'asc' ? '↑' : '↓') : '' !!}
                                    </a>
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'points', 'direction' => $currentSort === 'points' ? $nextDir : 'asc']) }}" class="hover:text-gray-700">
                                        Poin {!! $currentSort === 'points' ? ($currentDir === 'asc' ? '↑' : '↓') : '' !!}
                                    </a>
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($categories as $category)
                                                        <tr>
                                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                                {{ $category->name }}</td>
                                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 uppercase">
                                                                @php
                                                                    $typeColors = [
                                                                        'ringan' => 'bg-green-100 text-green-800',
                                                                        'sedang' => 'bg-yellow-100 text-yellow-800',
                                                                        'berat' => 'bg-red-100 text-red-800',
                                                                    ];
                                                                @endphp
                                 <span
                                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $typeColors[$category->type] ?? 'bg-gray-100' }}">
                                                                    {{ $category->type }}
                                                                </span>
                                                            </td>
                                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                                <span
                                                                    class="font-bold {{ $category->points > 50 ? 'text-red-600' : 'text-gray-900' }}">
                                                                    {{ $category->points }} Poin
                                                                </span>
                                                            </td>
                                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                                <div class="flex items-center justify-end gap-2">
                                                                    <a href="{{ route('violation-categories.edit', $category) }}" class="inline-flex items-center px-2.5 py-1.5 bg-indigo-50 text-indigo-700 rounded-md hover:bg-indigo-100 transition duration-150" title="Edit">
                                                                        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                                        </svg>
                                                                        <span class="text-xs font-semibold">Edit</span>
                                                                    </a>
                                                                    <button type="button" onclick="openDeleteModal('{{ route('violation-categories.destroy', $category) }}', 'Apakah Anda yakin ingin menghapus kategori {{ $category->name }}? Tindakan ini tidak dapat dibatalkan.')" class="inline-flex items-center px-2.5 py-1.5 bg-red-50 text-red-700 rounded-md hover:bg-red-100 transition duration-150" title="Hapus">
                                                                        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                                        </svg>
                                                                        <span class="text-xs font-semibold">Hapus</span>
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500">
                                        Belum ada kategori pelanggaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $categories->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
    </div>

    <x-delete-modal />
</x-app-layout>