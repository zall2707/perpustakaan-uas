<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajukan Peminjaman Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 650px;">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Form Pengajuan Peminjaman</h4>
        </div>

        <div class="card-body">

            <a href="{{ route('anggota.dashboard') }}"
               class="btn btn-secondary btn-sm mb-3">
                Kembali ke Dashboard
            </a>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('anggota.peminjaman.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Buku</label>

                    <select name="book_id" class="form-select" required>
                        <option value="">-- Pilih Buku --</option>

                        @foreach ($books as $book)
                            <option value="{{ $book->id }}"
                                {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                {{ $book->judul }}
                                - Stok: {{ $book->stok }}
                            </option>
                        @endforeach
                    </select>

                    @if ($books->isEmpty())
                        <small class="text-danger">
                            Belum ada buku yang tersedia untuk dipinjam.
                        </small>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date"
                           name="tanggal_pinjam"
                           class="form-control"
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('tanggal_pinjam') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Kembali</label>
                    <input type="date"
                           name="tanggal_kembali"
                           class="form-control"
                           value="{{ old('tanggal_kembali') }}"
                           required>
                </div>

                <button type="submit"
                        class="btn btn-primary w-100"
                        {{ $books->isEmpty() ? 'disabled' : '' }}>
                    Ajukan Peminjaman
                </button>
            </form>

        </div>
    </div>
</div>

</body>
</html>
