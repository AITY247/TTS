<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit portofolio</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .portofolio-header { height: 200px; border-radius: 15px 15px 0 0; overflow: hidden; background-color: #343a40; }
        .carousel-item img { height: 200px; width: 100%; object-fit: cover; filter: brightness(0.7); }
        .portofolio-img-container { margin-top: -75px; text-align: center; position: relative; z-index: 2; }
        .portofolio-img { width: 150px; height: 150px; border-radius: 50%; border: 5px solid white; object-fit: cover; background: #eee; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .card { border: none; border-radius: 15px; }
        .btn-update { background-color: #1a1a1a; color: white; width: 100%; border-radius: 10px; padding: 12px; }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card shadow">
                    
                    <div class="portofolio-header position-relative">
                        @if($portofolio && !empty($portofolio->background_images))
                            <div id="bgCarousel" class="carousel slide carousel-fade h-100" data-bs-ride="carousel">
                                <div class="carousel-inner h-100">
                                    @foreach($portofolio->background_images as $index => $bg)
                                        <div class="carousel-item h-100 {{ $index == 0 ? 'active' : '' }}">
                                            <img src="{{ asset('storage/'.$bg) }}" class="d-block w-100 h-100" alt="Background">
                                        </div>
                                    @endforeach
                                </div>
                                @if(count($portofolio->background_images) > 1)
                                    <button class="carousel-control-prev" type="button" data-bs-target="#bgCarousel" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon"></span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#bgCarousel" data-bs-slide="next">
                                        <span class="carousel-control-next-icon"></span>
                                    </button>
                                @endif
                            </div>
                        @else
                            <div class="h-100 d-flex align-items-center justify-content-center text-white opacity-50">
                                Belum ada background
                            </div>
                        @endif
                    </div>
                    
                    <form action="{{ $portofolio ? route('portofolios.update', $portofolio->id) : route('portofolios.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if($portofolio) @method('PUT') @endif

                        <div class="portofolio-img-container">
                            <img src="{{ $portofolio && $portofolio->image ? asset('storage/'.$portofolio->image) : 'https://via.placeholder.com/150' }}" class="portofolio-img">
                            <div class="mt-2">
                                <label for="image" style="cursor: pointer;" class="text-primary fw-bold">Ganti Foto Profil</label>
                                <input type="file" name="image" id="image" class="d-none" accept="image/*">
                            </div>
                        </div>

                        <div class="card-body px-4">
                            <div class="mb-4 p-3 border rounded bg-light">
                                <label class="form-label text-dark small fw-bold">Upload Background Carousel (Bisa pilih > 1 gambar sekaligus)</label>
                                <input type="file" name="background_images[]" class="form-control form-control-sm" multiple accept="image/*">
                                <small class="text-muted">Jika mengupload baru, gambar carousel lama akan tertimpa otomatis.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Full Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $portofolio->name ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Job Title / Headline</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $portofolio->title ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Username</label>
                                <input type="text" name="username" class="form-control" value="{{ old('username', $portofolio->username ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Email Id</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $portofolio->email ?? '') }}">
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-muted small fw-bold">Phone Number</label>
                                <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $portofolio->phone_number ?? '') }}">
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mb-3">Simpan Profil & Carousel</button>
                            <a href="{{ url('/dashboard') }}" class="btn btn-outline-secondary w-100">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>