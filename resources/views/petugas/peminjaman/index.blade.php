
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Peminjaman Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Data Peminjaman Buku</h4>
        </div>

        <div class="card-body">

            <a href="{{ route('petugas.dashboard') }}"
               class="btn btn-secondary btn-sm mb-3">
                Kembali ke Dashboard
            </a>

            {{-- Notifikasi berhasil --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Notifikasi gagal --}}
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Pesan validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($peminjaman as $item)

                            <tr>
                                <td>
                                    {{ $peminjaman->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $item->user->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->book->judul ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->tanggal_pinjam }}
                                </td>

                                <td>
                                    {{ $item->tanggal_kembali }}
                                </td>

                                {{-- Status peminjaman --}}
                                <td>
                                    @if ($item->status == 'menunggu')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu
                                        </span>

                                    @elseif ($item->status == 'dipinjam')
                                        <span class="badge bg-primary">
                                            Dipinjam
                                        </span>

                                    @elseif ($item->status == 'dikembalikan')
                                        <span class="badge bg-success">
                                            Dikembalikan
                                        </span>

                                    @elseif ($item->status == 'ditolak')
                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>

                                    @else
                                        <span class="badge bg-secondary">
                                            Tidak diketahui
                                        </span>
                                    @endif
                                </td>

                                {{-- Tombol aksi --}}
                                <td>

                                    @if ($item->status == 'menunggu')

                                        {{-- Setujui peminjaman --}}
                                        <form
                                            action="{{ route('petugas.peminjaman.setujui', $item->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Setujui peminjaman buku ini?')">

                                            @csrf

                                            <button type="submit" class="btn btn-success btn-sm">
                                                Setujui
                                            </button>
                                        </form>

                                        {{-- Tolak peminjaman --}}
                                        <form
                                            action="{{ route('petugas.peminjaman.tolak', $item->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Tolak pengajuan peminjaman ini?')">

                                            @csrf

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Tolak
                                            </button>
                                        </form>

                                    @elseif ($item->status == 'dipinjam')

                                        {{-- Proses pengembalian --}}
                                        <form
                                            action="{{ route('petugas.peminjaman.kembalikan', $item->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Apakah buku ini benar-benar sudah dikembalikan?')">

                                            @csrf

                                            <button type="submit" class="btn btn-primary btn-sm">
                                                Proses Pengembalian
                                            </button>
                                        </form>

                                    @else

                                        <span class="text-muted">
                                            Tidak ada aksi
                                        </span>

                                    @endif

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    Belum ada data peminjaman.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $peminjaman->links() }}
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
