<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Anggota - Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #312e81;
            color: white;
        }

        .brand {
            padding: 25px 20px;
            font-size: 20px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .sidebar a {
            display: block;
            padding: 14px 20px;
            color: #e0e7ff;
            text-decoration: none;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #4338ca;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        .topbar,
        .content-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,.05);
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,.05);
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 25px;
        }

        @media(max-width:768px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

@php
    $user = Auth::user();

    $totalPeminjaman = \App\Models\Loan::where('user_id', $user->id)->count();

    $sedangDipinjam = \App\Models\Loan::where('user_id', $user->id)
        ->where('status', 'dipinjam')->count();

    $menunggu = \App\Models\Loan::where('user_id', $user->id)
        ->where('status', 'menunggu')->count();

    $riwayat = \App\Models\Loan::with('book')
        ->where('user_id', $user->id)
        ->latest()
        ->take(5)
        ->get();

    $books = \App\Models\Book::latest()->take(6)->get();
@endphp

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar px-0">

            <div class="brand">
                <i class="bi bi-book-half"></i>
                Perpustakaan
            </div>

            <div class="p-3">
                <small class="text-uppercase text-white-50">
                    Menu Anggota
                </small>
            </div>

            <a href="#profil">
                <i class="bi bi-person-circle me-2"></i>
                Profil Saya
            </a>

            <a href="{{ route('anggota.dashboard') }}" class="active">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>

            <a href="#katalog">
                <i class="bi bi-book me-2"></i>
                Katalog Buku
            </a>

            <a href="{{ route('anggota.peminjaman.create') }}"
               class="btn btn-primary">
              Ajukan Peminjaman Buku
            </a>

            <a href="{{ route('anggota.peminjaman.index') }}"
              class="btn btn-success">
               Riwayat Peminjaman
            </a>

            <form action="{{ route('logout') }}" method="POST" class="px-3 mt-4">
                @csrf

                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>

        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10">

            <div class="main-content">

                <!-- TOPBAR -->
                <div class="topbar p-3 d-flex justify-content-between align-items-center mb-4">

                    <div>
                        <h4 class="mb-1">Dashboard Anggota</h4>
                        <small class="text-muted">
                            Sistem Informasi Perpustakaan
                        </small>
                    </div>

                    <div class="text-end">
                        <strong>{{ $user->name }}</strong>
                        <br>
                        <span class="badge bg-primary">Anggota</span>
                    </div>

                </div>

                <!-- WELCOME -->
                <div class="alert alert-primary border-0 shadow-sm mb-4">
                    <h5>
                        Selamat Datang, {{ $user->name }}!
                    </h5>

                    <p class="mb-0">
                        Selamat datang di perpustakaan. Silakan melihat
                        koleksi buku dan memantau status peminjaman
                        melalui dashboard ini.
                    </p>
                </div>

                <!-- STATISTIK -->
                <div class="row g-4 mb-4">

                    <div class="col-md-4">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center">

                                <div class="stat-icon bg-primary-subtle text-primary me-3">
                                    <i class="bi bi-journal-bookmark"></i>
                                </div>

                                <div>
                                    <p class="text-muted mb-1">Total Peminjaman</p>
                                    <h3 class="mb-0">{{ $totalPeminjaman }}</h3>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center">

                                <div class="stat-icon bg-success-subtle text-success me-3">
                                    <i class="bi bi-book"></i>
                                </div>

                                <div>
                                    <p class="text-muted mb-1">Sedang Dipinjam</p>
                                    <h3 class="mb-0">{{ $sedangDipinjam }}</h3>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center">

                                <div class="stat-icon bg-warning-subtle text-warning me-3">
                                    <i class="bi bi-clock-history"></i>
                                </div>

                                <div>
                                    <p class="text-muted mb-1">Menunggu Persetujuan</p>
                                    <h3 class="mb-0">{{ $menunggu }}</h3>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

                <!-- KATALOG BUKU -->
                <div class="card content-card mb-4" id="katalog">

                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-book me-2"></i>
                            Katalog Buku Terbaru
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">

                                <thead class="table-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Buku</th>
                                        <th>Judul Buku</th>
                                        <th>Penulis</th>
                                        <th>Penerbit</th>
                                        <th>Stok</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($books as $book)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $book->kode_buku }}</td>
                                            <td>{{ $book->judul }}</td>
                                            <td>{{ $book->penulis }}</td>
                                            <td>{{ $book->penerbit }}</td>
                                            <td>
                                                @if($book->stok > 0)
                                                    <span class="badge bg-success">
                                                        Tersedia ({{ $book->stok }})
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        Habis
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                Belum ada koleksi buku.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>

                <!-- RIWAYAT PEMINJAMAN -->
                <div class="card content-card mb-4" id="riwayat">

                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-clock-history me-2"></i>
                            Riwayat Peminjaman Saya
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">

                                <thead class="table-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Buku</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($riwayat as $loan)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $loan->book->judul ?? 'Buku tidak tersedia' }}</td>
                                            <td>{{ $loan->tanggal_pinjam }}</td>
                                            <td>{{ $loan->tanggal_kembali }}</td>
                                            <td>
                                                @if($loan->status === 'menunggu')
                                                    <span class="badge bg-warning text-dark">
                                                        Menunggu
                                                    </span>
                                                @elseif($loan->status === 'dipinjam')
                                                    <span class="badge bg-primary">
                                                        Dipinjam
                                                    </span>
                                                @elseif($loan->status === 'dikembalikan')
                                                    <span class="badge bg-success">
                                                        Dikembalikan
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        Ditolak
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">
                                                Belum ada riwayat peminjaman.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>

                <!-- PROFIL -->
                <div class="card content-card" id="profil">

                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-person-circle me-2"></i>
                            Informasi Profil
                        </h5>
                    </div>

                    <div class="card-body">

                        <table class="table table-borderless mb-0">
                            <tr>
                                <td width="180">Nama Anggota</td>
                                <td>: {{ $user->name }}</td>
                            </tr>

                            <tr>
                                <td>Email</td>
                                <td>: {{ $user->email }}</td>
                            </tr>

                            <tr>
                                <td>Hak Akses</td>
                                <td>: Anggota Perpustakaan</td>
                            </tr>
                        </table>

                    </div>
                </div>

                <!-- FOOTER -->
                <div class="text-center text-muted mt-4">
                    <small>
                        &copy; {{ date('Y') }} Sistem Informasi Perpustakaan.
                        All Rights Reserved.
                    </small>
                </div>

            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
