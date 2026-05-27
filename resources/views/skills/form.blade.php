<<<<<<< HEAD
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
=======
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($skill) ? 'Edit Skill' : 'Tambah Skill' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">{{ isset($skill) ? 'Edit Keahlian' : 'Tambah Keahlian Baru' }}</h2>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ isset($skill) ? route('skills.update', $skill->id) : route('skills.store') }}" method="POST">
                    @csrf
                    @if(isset($skill))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="title" class="form-label fw-bold">Nama Skill</label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                               value="{{ old('title', $skill->title ?? '') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold">Deskripsi</label>
                        <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $skill->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success">{{ isset($skill) ? 'Perbarui' : 'Simpan' }}</button>
                    <a href="{{ route('skills.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
>>>>>>> branch-sementara
