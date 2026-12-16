<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Petugas - Perpustakaan</title>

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
            background: #14532d;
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
            color: #dcfce7;
            text-decoration: none;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #166534;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        .topbar, .content-card {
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
            .sidebar { min-height: auto; }
            .main-content { padding: 15px; }
        }
    </style>
</head>

<body>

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
                    Menu Petugas
                </small>
            </div>

            <a href="{{ route('petugas.dashboard') }}" class="active">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>
            <a href="#">
                <i class="bi bi-journal-check me-2"></i>
                Peminjaman
            </a>

            <a href="{{ route('petugas.peminjaman.index') }}"
                 class="btn btn-primary">
                 <i class="bi bi-book"></i>
                Kelola Peminjaman
            </a>

            <a href="#">
                <i class="bi bi-arrow-return-left me-2"></i>
                Pengembalian
            </a>

            <a href="{{ route('petugas.buku.index') }}">
                 <i class="bi bi-book me-2"></i>
                  Katalog Buku
            </a>
            <form action="{{ route('logout') }}" method="POST" class="px-3 mt-4">
                @csrf
                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>

        </div>

        <!-- KONTEN UTAMA -->
        <div class="col-md-10">

            <div class="main-content">

                <!-- TOPBAR -->
                <div class="topbar p-3 d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1">Dashboard Petugas</h4>
                        <small class="text-muted">
                            Sistem Informasi Perpustakaan
                        </small>
                    </div>

                    <div class="text-end">
                        <strong>{{ Auth::user()->name }}</strong>
                        <br>
                        <span class="badge bg-success">Petugas</span>
                    </div>
                </div>

                <!-- SELAMAT DATANG -->
                <div class="alert alert-success border-0 shadow-sm mb-4">
                    <h5>
                        Selamat Datang, {{ Auth::user()->name }}!
                    </h5>

                    <p class="mb-0">
                        Selamat bekerja. Silakan kelola proses peminjaman
                        dan pengembalian buku melalui menu yang tersedia.
                    </p>
                </div>

                <!-- STATISTIK -->
                <div class="row g-4 mb-4">

                    <div class="col-md-4">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-warning-subtle text-warning me-3">
                                    <i class="bi bi-clock-history"></i>
                                </div>

                                <div>
                                    <p class="text-muted mb-1">Menunggu Persetujuan</p>
                                    <h3 class="mb-0">
                                        {{ \App\Models\Loan::where('status', 'menunggu')->count() }}
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-primary-subtle text-primary me-3">
                                    <i class="bi bi-book"></i>
                                </div>

                                <div>
                                    <p class="text-muted mb-1">Sedang Dipinjam</p>
                                    <h3 class="mb-0">
                                        {{ \App\Models\Loan::where('status', 'dipinjam')->count() }}
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-success-subtle text-success me-3">
                                    <i class="bi bi-check-circle"></i>
                                </div>

                                <div>
                                    <p class="text-muted mb-1">Dikembalikan</p>
                                    <h3 class="mb-0">
                                        {{ \App\Models\Loan::where('status', 'dikembalikan')->count() }}
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- MENU PENGELOLAAN -->
                <div class="card content-card mb-4">

                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Menu Pengelolaan</h5>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <a href="#"
                                   class="btn btn-outline-warning w-100 p-4">
                                    <i class="bi bi-journal-check fs-2 d-block mb-2"></i>
                                    Proses Peminjaman
                                </a>
                            </div>

                            <div class="col-md-6">
                                <a href="#"
                                   class="btn btn-outline-success w-100 p-4">
                                    <i class="bi bi-arrow-return-left fs-2 d-block mb-2"></i>
                                    Proses Pengembalian
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- INFORMASI -->
                <div class="card content-card">

                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Informasi Akun</h5>
                    </div>

                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <td width="180">Nama Petugas</td>
                                <td>: {{ Auth::user()->name }}</td>
                            </tr>

                            <tr>
                                <td>Email</td>
                                <td>: {{ Auth::user()->email }}</td>
                            </tr>

                            <tr>
                                <td>Hak Akses</td>
                                <td>: Petugas Perpustakaan</td>
                            </tr>
                        </table>
                    </div>

                </div>

                <div class="text-center text-muted mt-4">
                    <small>
                        &copy; {{ date('Y') }} Sistem Informasi Perpustakaan
                    </small>
                </div>

            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
