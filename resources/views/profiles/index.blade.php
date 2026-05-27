<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .profile-header { background-color: #ff8a75; height: 150px; border-radius: 15px 15px 0 0; }
        .profile-img-container { margin-top: -75px; text-align: center; }
        .profile-img { width: 150px; height: 150px; border-radius: 50%; border: 5px solid white; object-fit: cover; background: #eee; }
        .card { border: none; border-radius: 15px; }
        .btn-update { background-color: #1a1a1a; color: white; width: 100%; border-radius: 10px; padding: 12px; }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="card shadow">
                    <div class="profile-header"></div>
                    
                    <form action="{{ $profile ? route('profiles.update', $profile->id) : route('profiles.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if($profile) @method('PUT') @endif

                        <div class="profile-img-container">
                            <img src="{{ $profile && $profile->image ? asset('storage/'.$profile->image) : 'https://via.placeholder.com/150' }}" class="profile-img">
                            <div class="mt-2">
                                <label for="image" style="cursor: pointer;" class="text-primary fw-bold">Change Picture</label>
                                <input type="file" name="image" id="image" class="d-none">
                            </div>
                        </div>

                        <div class="card-body px-4">
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Full Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $profile->name ?? '') }}" placeholder="Ardis Pradana Wicaksono">
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Job Title / Headline</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $profile->title ?? '') }}" placeholder="Informatics Engineering Student">
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Username</label>
                                <input type="text" name="username" class="form-control" value="{{ old('username', $profile->username ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Email Id</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $profile->email ?? '') }}">
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-muted small fw-bold">Phone Number</label>
                                <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $profile->phone_number ?? '') }}">
                            </div>

                            <button type="submit" class="btn btn-update mb-3">Update</button>
                            <a href="{{ url('/') }}" class="btn btn-light w-100">Back to Dashboard</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>