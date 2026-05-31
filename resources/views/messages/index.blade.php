<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kotak Masuk Pesan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">Kotak Masuk Pesan</h2>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th width="15%">Waktu</th>
                                <th width="20%">Pengirim</th>
                                <th width="15%">Kontak</th>
                                <th>Pesan</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($messages as $msg)
                                <tr>
                                    <td>{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="fw-bold">{{ $msg->name }}</td>
                                    <td>{{ $msg->phone }}</td>
                                        <td class="text-start">{{ $msg->message }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                
                                                <a href="https://wa.me/{{ $msg->phone }}" target="_blank" class="btn btn-success btn-sm">
                                                    Balas
                                                </a>

                                                <form action="{{ route('messages.destroy', $msg) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>

                                            </div>
                                        </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-muted py-4">Belum ada pesan masuk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $messages->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

        <a href="{{ url('/dashboard') }}" class="btn btn-secondary mb-3 mt-4">Kembali</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>