<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Markas Operasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: #e9ecef">
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <a href="{{ route('buku.create') }}" class="btn btn-md btn-success mb-3">TAMBAH BUKU</a>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">JUDUL BUKU</th>
                                    <th scope="col">DESKRIPSI</th>
                                    <th scope="col" style="width: 20%">AKSI TAKTIS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($buku as $b)
                                <tr>
                                    <td>{{ $b->judul }}</td>
                                    <td>{{ $b->deskripsi }}</td>
                                    <td class="text-center">
                                        <form onsubmit="return confirm('Konfirmasi Penghapusan Data, Sir?');" action="{{ route('buku.destroy', $b->id) }}" method="POST">
                                            <a href="{{ route('buku.edit', $b->id) }}" class="btn btn-sm btn-primary">EDIT</a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">HAPUS</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <div class="alert alert-danger text-center">
                                    Pangkalan Data Kosong. Belum ada buku yang terdaftar.
                                </div>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
