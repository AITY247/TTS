<<<<<<< HEAD
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Keahlian (Skills)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if(session('success'))
                        <div style="background-color: #d1e7dd; color: #0f5132; padding: 12px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #badbcc;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <a href="{{ route('skills.create') }}" class="btn btn-primary mb-3" style="background-color: #0d6efd; color: white; padding: 8px 16px; border-radius: 5px; text-decoration: none; display: inline-block;">
                        + Tambah Skill Baru
                    </a>

                    <table class="table table-bordered table-striped" style="width: 100%; margin-top: 15px; border-collapse: collapse;" border="1">
                        <thead style="background-color: #f8f9fa;">
                            <tr>
                                <th style="padding: 10px; width: 50px;">No</th>
                                <th style="padding: 10px; width: 250px;">Nama Skill</th>
                                <th style="padding: 10px;">Deskripsi</th>
                                <th style="padding: 10px; width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($skills as $index => $skill)
                                <tr>
                                    <td style="padding: 10px; text-align: center;">{{ $index + 1 }}</td>
                                    <td style="padding: 10px; font-weight: bold;">{{ $skill->title }}</td>
                                    <td style="padding: 10px;">{{ $skill->description }}</td>
                                    <td style="padding: 10px; text-align: center;">
                                        <div style="display: flex; gap: 5px; justify-content: center; align-items: center;">
                                            
                                            <a href="{{ route('skills.edit', $skill->id) }}" style="background-color: #ffc107; color: black; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: 500;">
                                                Edit
                                            </a>

                                            <form action="{{ route('skills.destroy', $skill->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus skill ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="background-color: #dc3545; color: white; padding: 6px 12px; border-radius: 4px; border: none; font-size: 13px; cursor: pointer; font-weight: 500;">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="padding: 10px; text-align: center; color: #6c757d;">Belum ada data skill.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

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
    <title>Kelola Skill</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">Kelola Keahlian (Skills)</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('skills.create') }}" class="btn btn-primary mb-3">+ Tambah Skill</a>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-striped text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Nama Skill</th>
                            <th>Deskripsi</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($skills as $index => $skill)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-bold">{{ $skill->title }}</td>
                                <td class="text-start">{{ $skill->description }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('skills.edit', $skill->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('skills.destroy', $skill->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-muted">Belum ada data skill.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
>>>>>>> branch-sementara
