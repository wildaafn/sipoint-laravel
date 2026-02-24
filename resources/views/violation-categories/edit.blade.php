<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ubah Kategori Pelanggaran') }}: {{ $violationCategory->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('violation-categories.update', $violationCategory) }}"
                        class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <div>
                            <x-input-label for="name" :value="__('Nama Pelanggaran / Deskripsi Singkat')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                :value="old('name', $violationCategory->name)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="type" :value="__('Tipe Pelanggaran')" />
                                <select id="type" name="type"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    required>
                                    <option value="ringan" {{ old('type', $violationCategory->type) == 'ringan' ? 'selected' : '' }}>Ringan</option>
                                    <option value="sedang" {{ old('type', $violationCategory->type) == 'sedang' ? 'selected' : '' }}>Sedang</option>
                                    <option value="berat" {{ old('type', $violationCategory->type) == 'berat' ? 'selected' : '' }}>Berat</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('type')" />
                            </div>

                            <div>
                                <x-input-label for="points" :value="__('Poin Bobot')" />
                                <x-text-input id="points" name="points" type="number" class="mt-1 block w-full"
                                    :value="old('points', $violationCategory->points)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('points')" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4 pt-4">
                            <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>
                            <a href="{{ route('violation-categories.index') }}"
                                class="text-sm text-gray-600 hover:text-gray-900">{{ __('Batal') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>