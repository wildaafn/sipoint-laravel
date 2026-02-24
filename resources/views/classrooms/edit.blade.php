<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ubah Kelas') }}: {{ $classroom->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('classrooms.update', $classroom) }}" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <div>
                            <x-input-label for="name" :value="__('Nama Kelas')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                :value="old('name', $classroom->name)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="major" :value="__('Jurusan')" />
                            <x-text-input id="major" name="major" type="text" class="mt-1 block w-full"
                                :value="old('major', $classroom->major)" />
                            <x-input-error class="mt-2" :messages="$errors->get('major')" />
                        </div>

                        <div>
                            <x-input-label for="level" :value="__('Level / Tingkat')" />
                            <select id="level" name="level"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">-- Pilih Level --</option>
                                <option value="X" {{ old('level', $classroom->level) == 'X' ? 'selected' : '' }}>X
                                    (Sepuluh)</option>
                                <option value="XI" {{ old('level', $classroom->level) == 'XI' ? 'selected' : '' }}>XI
                                    (Sebelas)</option>
                                <option value="XII" {{ old('level', $classroom->level) == 'XII' ? 'selected' : '' }}>XII
                                    (Dua Belas)</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('level')" />
                        </div>

                        <div>
                            <x-input-label for="teacher_id" :value="__('Wali Kelas')" />
                            <select id="teacher_id" name="teacher_id"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">-- Pilih Wali Kelas --</option>
                                @foreach ($teachers as $teacher)
                                    <option value="{{ $teacher->id }}" {{ old('teacher_id', $classroom->teacher_id) == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('teacher_id')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>
                            <a href="{{ route('classrooms.index') }}"
                                class="text-sm text-gray-600 hover:text-gray-900">{{ __('Batal') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>