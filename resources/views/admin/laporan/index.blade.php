<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body class="bg-light">

<div class="container-fluid py-4">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Laporan Peminjaman dan Pengembalian</h4>
        </div>

        <div class="card-body">

            <div class="no-print mb-3">
                <a href="{{ route('admin.dashboard') }}"
                   class="btn btn-secondary btn-sm">
                    Kembali ke Dashboard
                </a>

                <button onclick="window.print()"
                        class="btn btn-success btn-sm">
                    Cetak Laporan
                </button>
            </div>

            <form method="GET"
                  action="{{ route('admin.laporan.index') }}"
                  class="row g-3 mb-4 no-print">

                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu" @selected(request('status') == 'menunggu')>
                            Menunggu
                        </option>
                        <option value="dipinjam" @selected(request('status') == 'dipinjam')>
                            Dipinjam
                        </option>
                        <option value="dikembalikan" @selected(request('status') == 'dikembalikan')>
                            Dikembalikan
                        </option>
                        <option value="ditolak" @selected(request('status') == 'ditolak')>
                            Ditolak
                        </option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date"
                           name="tanggal_mulai"
                           value="{{ request('tanggal_mulai') }}"
                           class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date"
                           name="tanggal_selesai"
                           value="{{ request('tanggal_selesai') }}"
                           class="form-control">
                </div>

                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        Filter
                    </button>

                    <a href="{{ route('admin.laporan.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <div class="mb-3">
                <h5>Sistem Informasi Perpustakaan</h5>
                <p class="text-muted mb-0">
                    Laporan data peminjaman dan pengembalian buku
                </p>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Tanggal Dikembalikan</th>
                            <th>Petugas</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($laporan as $item)
                            <tr>
                                <td>{{ $laporan->firstItem() + $loop->index }}</td>
                                <td>{{ $item->user->name ?? '-' }}</td>
                                <td>{{ $item->book->judul ?? '-' }}</td>
                                <td>{{ $item->tanggal_pinjam }}</td>
                                <td>{{ $item->tanggal_kembali }}</td>
                                <td>
                                    {{ $item->returned_at
                                        ? \Carbon\Carbon::parse($item->returned_at)->format('d-m-Y H:i')
                                        : '-' }}
                                </td>
                                <td>{{ $item->petugas->name ?? '-' }}</td>
                                <td>
                                    @if ($item->status == 'menunggu')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif ($item->status == 'dipinjam')
                                        <span class="badge bg-primary">Dipinjam</span>
                                    @elseif ($item->status == 'dikembalikan')
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    Tidak ada data laporan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="no-print">
                {{ $laporan->links() }}
            </div>

            <p class="text-muted small mt-3">
                Dicetak pada: {{ now()->format('d-m-Y H:i') }}
            </p>

        </div>
    </div>

</div>

</body>
</html>
