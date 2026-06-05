<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pasokan - Markas Operasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: #e9ecef">
    <div class="container mt-5">
        <div class="card border-0 shadow-sm rounded">
            <div class="card-body">
                <form action="{{ route('buku.store') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="font-weight-bold">JUDUL BUKU</label>
                        <input type="text" class="form-control" name="judul" placeholder="Masukkan Judul Buku" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-bold">DESKRIPSI</label>
                        <textarea class="form-control" name="deskripsi" rows="5" placeholder="Masukkan Deskripsi" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-md btn-primary">SIMPAN DATA</button>
                    <a href="{{ route('buku.index') }}" class="btn btn-md btn-secondary">KEMBALI</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
