<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ubah Data Guru') }}: {{ $teacher->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('teachers.update', $teacher) }}" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="nip" :value="__('Kode Guru Mapel (Opsional)')" />
                                <x-text-input id="nip" name="nip" type="text" class="mt-1 block w-full"
                                    :value="old('nip', $teacher->nip)" autofocus />
                                <x-input-error class="mt-2" :messages="$errors->get('nip')" />
                            </div>

                            <div>
                                <x-input-label for="name" :value="__('Nama Lengkap')" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                    :value="old('name', $teacher->name)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>

                            <div>
                                <x-input-label for="username" :value="__('Username (Untuk Login)')" />
                                <x-text-input id="username" name="username" type="text" class="mt-1 block w-full"
                                    :value="old('username', $teacher->user?->username)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('username')" />
                            </div>

                            <div>
                                <x-input-label for="email" :value="__('Email (Opsional)')" />
                                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                                    :value="old('email', $teacher->email)" />
                                <x-input-error class="mt-2" :messages="$errors->get('email')" />
                            </div>

                            <div>
                                <x-input-label for="phone" :value="__('Nomor Telepon (Opsional)')" />
                                <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full"
                                    :value="old('phone', $teacher->phone)" />
                                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <x-input-label :value="__('Role / Peran (Bisa Pilih Lebih Dari Satu)')" class="mb-2" />
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 bg-gray-50/50 p-5 rounded-2xl border border-gray-150">
                                    @php
                                        $availableRoles = [
                                            'admin' => 'Admin',
                                            'guru' => 'Guru',
                                            'gds' => 'Guru Binos',
                                            'guru-bk' => 'Guru BK',
                                            'wali-kelas' => 'Wali Kelas'
                                        ];
                                        $currentRoles = $teacher->user ? $teacher->user->getRoleNames()->toArray() : ['guru'];
                                    @endphp
                                    @foreach($availableRoles as $roleName => $roleLabel)
                                        <label class="inline-flex items-center space-x-3 cursor-pointer p-2.5 rounded-xl hover:bg-white transition">
                                            <input type="checkbox" name="roles[]" value="{{ $roleName }}"
                                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 h-4 w-4"
                                                {{ is_array(old('roles', $currentRoles)) && in_array($roleName, old('roles', $currentRoles)) ? 'checked' : '' }}>
                                            <span class="text-xs font-black text-gray-700 uppercase tracking-wide">{{ $roleLabel }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <x-input-error class="mt-2" :messages="$errors->get('roles')" />
                            </div>
                        </div>

                        <hr class="my-6">

                        <div class="bg-blue-50 p-4 rounded-md mb-6">
                            <p class="text-sm text-blue-700 font-medium italic">Kosongkan password jika tidak ingin
                                mengubahnya.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="password" :value="__('Password Baru')" />
                                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" />
                                <x-input-error class="mt-2" :messages="$errors->get('password')" />
                            </div>

                            <div>
                                <x-input-label for="password_confirmation" :value="__('Konfirmasi Password Baru')" />
                                <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                                    class="mt-1 block w-full" />
                                <x-input-error class="mt-2" :messages="$errors->get('password_confirmation')" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>
                            <a href="{{ route('teachers.index') }}"
                                class="text-sm text-gray-600 hover:text-gray-900">{{ __('Batal') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>