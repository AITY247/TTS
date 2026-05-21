<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($skill) ? __('Edit Keahlian') : __('Tambah Keahlian Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ isset($skill) ? route('skills.update', $skill->id) : route('skills.store') }}" method="POST">
                        @csrf 
                        
                        @if(isset($skill))
                            @method('PUT')
                        @endif

                        <div style="margin-bottom: 15px;">
                            <label for="title" style="display: block; font-weight: bold; margin-bottom: 5px;">Nama Skill / Keahlian</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $skill->title ?? '') }}" 
                                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                            @error('title')
                                <span style="color: red; font-size: 13px;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label for="description" style="display: block; font-weight: bold; margin-bottom: 5px;">Deskripsi</label>
                            <textarea name="description" id="description" rows="4" 
                                      style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>{{ old('description', $skill->description ?? '') }}</textarea>
                            @error('description')
                                <span style="color: red; font-size: 13px;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div style="display: flex; gap: 10px;">
                            <button type="submit" style="background-color: #198754; color: white; padding: 8px 16px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
                                {{ isset($skill) ? 'Perbarui Data' : 'Simpan Data' }}
                            </button>
                            <a href="{{ route('skills.index') }}" style="background-color: #6c757d; color: white; padding: 8px 16px; border-radius: 5px; text-decoration: none; font-size: 14px;">
                                Kembali
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>