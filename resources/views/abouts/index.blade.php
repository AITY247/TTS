<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola About</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <h2 class="mb-4">Kelola Halaman "About"</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-4">
                <form action="{{ $about ? route('abouts.update', $about->id) : route('abouts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if($about) @method('PUT') @endif

                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <label class="form-label fw-bold">Foto Profil About</label>
                            <div class="mb-3">
                                <img src="{{ $about && $about->image ? asset('storage/'.$about->image) : 'https://via.placeholder.com/300x400?text=Preview+Foto' }}" 
                                     alt="About Image" class="img-thumbnail rounded shadow-sm" style="max-height: 350px; width: 100%; object-fit: cover;">
                            </div>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted mt-1 d-block">Format: JPG/PNG, Max: 2MB.</small>
                        </div>

                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="description" class="form-label fw-bold">Isi Teks About</label>
                                <textarea name="description" id="description" rows="12" class="form-control" required placeholder="Hello! My name is Ardis...">{{ old('description', $about->description ?? '') }}</textarea>
                                <small class="text-muted mt-1 d-block">Tuliskan biografi singkat dan ketertarikanmu di sini.</small>
                            </div>
                            
                            <hr class="mt-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ url('/dashboard') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary px-4">{{ $about ? 'Update Data' : 'Simpan Data' }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>