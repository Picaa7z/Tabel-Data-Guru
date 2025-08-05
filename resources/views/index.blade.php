<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Daftar Guru</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('guru.create') }}" class="btn btn-primary mb-3">Tambah Data</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIP</th>
                <th>Mata Pelajaran</th>
                <th>Alamat</th>
                <th>Aksi</th> <!-- Kolom aksi ditambahkan -->
            </tr>
        </thead>
        <tbody>
        @forelse($data as $index => $guru)
            <tr>
                <td>{{ $index + $data->firstItem() }}</td>
                <td>{{ $guru->nama }}</td>
                <td>{{ $guru->nip }}</td>
                <td>{{ $guru->mapel }}</td>
                <td>{{ $guru->alamat }}</td>
                <td>
                    <!-- Tombol Edit -->
                    <a href="{{ route('guru.edit', $guru->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <!-- Tombol Delete -->
                    <form action="{{ route('guru.destroy', $guru->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data guru.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <!-- Tampilkan pagination -->
    <div class="d-flex justify-content-center">
        {{ $data->links() }}
    </div>
</div>
</body>
</html>
