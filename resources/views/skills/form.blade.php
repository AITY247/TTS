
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

