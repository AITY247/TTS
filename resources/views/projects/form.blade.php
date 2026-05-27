<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($project) ? 'Edit Project' : 'Tambah Project' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">{{ isset($project) ? 'Edit Project' : 'Tambah Project Baru' }}</h2>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ isset($project) ? route('projects.update', $project->id) : route('projects.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($project))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="title" class="form-label fw-bold">Nama Project</label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                               value="{{ old('title', $project->title ?? '') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Deskripsi Project</label>
                        <textarea name="description" id="description" rows="5" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $project->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label fw-bold">Gambar/Screenshot Project</label>
                        
                        @if(isset($project) && $project->image)
                            <div class="mb-2">
                                <p class="text-muted small mb-1">Gambar saat ini:</p>
                                <img src="{{ asset('storage/' . $project->image) }}" alt="Preview" class="img-thumbnail" style="max-width: 200px; max-height: 150px; object-fit: cover;">
                            </div>
                        @endif

                        <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" {{ isset($project) ? '' : 'required' }}>
                        <div class="form-text">Format: jpeg, png, jpg, gif. Maksimal ukuran file 2MB.</div>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success">{{ isset($project) ? 'Perbarui Project' : 'Simpan Project' }}</button>
                    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>