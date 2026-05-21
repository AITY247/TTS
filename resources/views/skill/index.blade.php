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
                    
                    <a href="{{ route('skills.create') }}" class="btn btn-primary mb-3" style="background-color: #0d6efd; color: white; padding: 8px 16px; border-radius: 5px; text-decoration: none;">
                        + Tambah Skill Baru
                    </a>

                    <table class="table table-bordered table-striped" style="width: 100%; margin-top: 15px; border-collapse: collapse;" border="1">
                        <thead style="background-color: #f8f9fa;">
                            <tr>
                                <th style="padding: 10px;">No</th>
                                <th style="padding: 10px;">Nama Skill</th>
                                <th style="padding: 10px;">Deskripsi</th>
                                <th style="padding: 10px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($skills as $index => $skill)
                                <tr>
                                    <td style="padding: 10px; text-align: center;">{{ $index + 1 }}</td>
                                    <td style="padding: 10px;">{{ $skill->title }}</td>
                                    <td style="padding: 10px;">{{ $skill->description }}</td>
                                    <td style="padding: 10px; text-align: center;">
                                        <button class="btn btn-warning btn-sm">Edit</button>
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="padding: 10px; text-align: center;">Belum ada data skill.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>