<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Log Aktivitas Guru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Filters -->
                    <form action="{{ route('activity-logs.index') }}" method="GET"
                        class="mb-6 flex flex-col md:flex-row gap-4 items-end">
                        <div class="w-full md:w-1/3">
                            <x-input-label for="search" value="Cari" />
                            <x-text-input id="search" name="search" value="{{ request('search') }}"
                                class="block mt-1 w-full" placeholder="Nama Guru atau Deskripsi..." />
                        </div>
                        <div class="w-full md:w-1/4">
                            <x-input-label for="action" value="Tipe Aksi" />
                            <select id="action" name="action"
                                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Semua Aksi</option>
                                <option value="add_violation" {{ request('action') == 'add_violation' ? 'selected' : '' }}>Tambah Pelanggaran</option>
                                <option value="delete_violation" {{ request('action') == 'delete_violation' ? 'selected' : '' }}>Hapus Pelanggaran</option>
                            </select>
                        </div>
                        <div class="w-full md:w-auto">
                            <x-primary-button type="submit">Filter</x-primary-button>
                            @if(request()->anyFilled(['search', 'action', 'date_from', 'date_to']))
                                <a href="{{ route('activity-logs.index') }}"
                                    class="ml-2 text-sm text-gray-600 hover:text-gray-900">Reset</a>
                            @endif
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Waktu</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Guru / Pengguna</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Deskripsi</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Detail</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($logs as $log)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $log->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $log->user->name ?? 'System' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            @if($log->action == 'add_violation')
                                                <span
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                    Catat Pelanggaran
                                                </span>
                                            @elseif($log->action == 'delete_violation')
                                                <span
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    Hapus Pelanggaran
                                                </span>
                                            @else
                                                <span
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                    {{ $log->action }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $log->description }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            @if($log->properties)
                                                <div class="text-xs">
                                                    @foreach($log->properties as $key => $value)
                                                        @if(!is_array($value))
                                                            <div><strong>{{ ucfirst($key) }}:</strong> {{ $value }}</div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5"
                                            class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500">Belum ada
                                            aktivitas tercatat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $logs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>