<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Anggota\PeminjamanController as AnggotaPeminjamanController;
use App\Http\Controllers\Petugas\PeminjamanController as PetugasPeminjamanController;
use App\Models\Book;
use App\Http\Controllers\Admin\LaporanController;

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')->name('logout');

// Dashboard Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::resource('/books', BookController::class)
            ->except(['show'])
            ->names('admin.books');

        Route::get('/laporan', [LaporanController::class, 'index'])
    ->name('admin.laporan.index');

        Route::resource('/anggota', AnggotaController::class)
    ->except(['show'])
    ->parameters(['anggota' => 'anggotum'])
    ->names('admin.anggota');
    });

// Dashboard Petugas
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->group(function () {

    Route::get('/dashboard', function () {
        return view('petugas.dashboard');
    })->name('petugas.dashboard');

    Route::get('/buku', function () {
    $books = Book::latest()->paginate(10);

    return view('petugas.buku.index', compact('books'));
    })->name('petugas.buku.index');

    Route::get('/peminjaman', [PetugasPeminjamanController::class, 'index'])
        ->name('petugas.peminjaman.index');

    Route::post('/peminjaman/{id}/setujui', [PetugasPeminjamanController::class, 'setujui'])
        ->name('petugas.peminjaman.setujui');

    Route::post('/peminjaman/{id}/tolak', [PetugasPeminjamanController::class, 'tolak'])
        ->name('petugas.peminjaman.tolak');

    Route::post('/peminjaman/{id}/kembalikan', [PetugasPeminjamanController::class, 'kembalikan'])
        ->name('petugas.peminjaman.kembalikan');
});

// Dashboard Anggota
Route::middleware(['auth', 'role:anggota'])->prefix('anggota')->group(function () {

    Route::get('/dashboard', function () {
        return view('anggota.dashboard');
    })->name('anggota.dashboard');

    Route::get('/peminjaman', [AnggotaPeminjamanController::class, 'index'])
        ->name('anggota.peminjaman.index');

    Route::get('/peminjaman/create', [AnggotaPeminjamanController::class, 'create'])
        ->name('anggota.peminjaman.create');

    Route::post('/peminjaman', [AnggotaPeminjamanController::class, 'store'])
        ->name('anggota.peminjaman.store');
});
// Halaman utama
Route::get('/', function () {
    return redirect('/login');
});
