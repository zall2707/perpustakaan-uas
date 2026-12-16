<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Admin - Sistem Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #172554;
            color: white;
        }

        .sidebar .brand {
            padding: 25px 20px;
            font-size: 20px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar a {
            display: block;
            padding: 13px 20px;
            color: #cbd5e1;
            text-decoration: none;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #1e40af;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        .topbar {
            background-color: white;
            padding: 18px 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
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

        .content-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        @media (max-width: 768px) {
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

<div class="container-fluid">
    <div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar px-0">

    <div class="brand">
        <i class="bi bi-book-half"></i>
        Perpustakaan
    </div>

    <div class="p-3">
        <small class="text-uppercase text-secondary">
            Menu Utama
        </small>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="active">
        <i class="bi bi-speedometer2 me-2"></i>
        Dashboard
    </a>

    <a href="{{ route('admin.books.index') }}">
        <i class="bi bi-book me-2"></i>
        Data Buku
    </a>

    <a href="{{ route('admin.anggota.index') }}">
        <i class="bi bi-people me-2"></i>
        Data Anggota
    </a>

    <a href="{{ route('admin.laporan.index') }}">
    <i class="bi bi-file-earmark-text me-2"></i>
    Laporan Peminjaman
    </a>

    <div class="p-3 mt-3">
        <small class="text-uppercase text-secondary">
            Akun
        </small>
    </div>

    <a href="#">
        <i class="bi bi-person-circle me-2"></i>
        Profil Admin
    </a>

    <form action="{{ route('logout') }}" method="POST" class="px-3 mt-3">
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
                <div class="topbar d-flex justify-content-between align-items-center mb-4">

                    <div>
                        <h4 class="mb-1">Dashboard Admin</h4>
                        <small class="text-muted">
                            Sistem Informasi Perpustakaan
                        </small>
                    </div>

                    <div class="text-end">
                        <strong>{{ Auth::user()->name }}</strong>
                        <br>
                        <span class="badge bg-primary">Administrator</span>
                    </div>

                </div>

                <!-- WELCOME -->
                <div class="alert alert-primary border-0 shadow-sm mb-4">
                    <h5>
                        Selamat Datang, {{ Auth::user()->name }}!
                    </h5>

                    <p class="mb-0">
                        Selamat bekerja di halaman Administrator Sistem
                        Informasi Perpustakaan. Silakan kelola data
                        perpustakaan melalui menu yang tersedia.
                    </p>
                </div>

                <!-- STATISTICS -->
                <div class="row g-4 mb-4">

                    <div class="col-md-4">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center">

                                <div class="stat-icon bg-primary-subtle text-primary me-3">
                                    <i class="bi bi-book"></i>
                                </div>

                                <div>
                                    <p class="text-muted mb-1">Total Buku</p>
                                    <h3 class="mb-0">
                                        {{ \App\Models\Book::count() }}
                                    </h3>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center">

                                <div class="stat-icon bg-success-subtle text-success me-3">
                                    <i class="bi bi-people"></i>
                                </div>

                                <div>
                                    <p class="text-muted mb-1">Total Anggota</p>
                                    <h3 class="mb-0">
                                        {{ \App\Models\User::where('role', 'anggota')->count() }}
                                    </h3>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center">

                                <div class="stat-icon bg-warning-subtle text-warning me-3">
                                    <i class="bi bi-journal-check"></i>
                                </div>

                                <div>
                                    <p class="text-muted mb-1">Total Peminjaman</p>
                                    <h3 class="mb-0">
                                        {{ \App\Models\Loan::count() }}
                                    </h3>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

                <!-- QUICK MENU -->
                <div class="card content-card mb-4">

                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Menu Pengelolaan</h5>
                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            <div class="col-md-4">
                                <a href="{{ route('admin.books.index') }}"
                                   class="btn btn-outline-primary w-100 p-4">

                                    <i class="bi bi-book fs-2 d-block mb-2"></i>
                                    Kelola Data Buku

                                </a>
                            </div>

                            <div class="col-md-4">
                                <a href="#"
                                   class="btn btn-outline-success w-100 p-4">

                                    <i class="bi bi-people fs-2 d-block mb-2"></i>
                                    Kelola Data Anggota

                                </a>
                            </div>

                            <div class="col-md-4">
                                <a href="#"
                                   class="btn btn-outline-warning w-100 p-4">

                                    <i class="bi bi-journal-check fs-2 d-block mb-2"></i>
                                    Kelola Peminjaman

                                </a>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- INFORMATION -->
                <div class="card content-card">

                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Informasi Sistem</h5>
                    </div>

                    <div class="card-body">

                        <table class="table table-borderless mb-0">

                            <tr>
                                <td width="200">Nama Sistem</td>
                                <td>: Sistem Informasi Perpustakaan</td>
                            </tr>

                            <tr>
                                <td>Hak Akses</td>
                                <td>: Administrator</td>
                            </tr>

                            <tr>
                                <td>Nama Pengguna</td>
                                <td>: {{ Auth::user()->name }}</td>
                            </tr>

                            <tr>
                                <td>Email</td>
                                <td>: {{ Auth::user()->email }}</td>
                            </tr>

                            <tr>
                                <td>Tanggal</td>
                                <td>: {{ now()->translatedFormat('d F Y') }}</td>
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
