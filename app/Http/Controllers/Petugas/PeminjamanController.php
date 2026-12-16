<?php
namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    // Menampilkan seluruh pengajuan peminjaman
    public function index()
    {
        $peminjaman = Loan::with(['user', 'book'])
            ->latest()
            ->paginate(10);

        return view('petugas.peminjaman.index', compact('peminjaman'));
    }

    // Menyetujui peminjaman
    public function setujui($id)
    {
        DB::transaction(function () use ($id) {
            $loan = Loan::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini sudah diproses.',
                ]);
            }

            $book = $loan->book()
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->stok < 1) {
                throw ValidationException::withMessages([
                    'stok' => 'Stok buku sudah habis.',
                ]);
            }

            $book->decrement('stok');

            $loan->update([
                'status' => 'dipinjam',
                'processed_by' => Auth::id(),
            ]);
        });

        return back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    // Menolak pengajuan peminjaman
    public function tolak($id)
    {
        $loan = Loan::findOrFail($id);

        if ($loan->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $loan->update([
            'status' => 'ditolak',
            'processed_by' => Auth::id(),
        ]);

        return back()->with('success', 'Pengajuan peminjaman berhasil ditolak.');
    }

    // Memproses pengembalian buku
    public function kembalikan($id)
    {
        DB::transaction(function () use ($id) {
            $loan = Loan::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status !== 'dipinjam') {
                throw ValidationException::withMessages([
                    'status' => 'Buku ini tidak sedang dipinjam.',
                ]);
            }

            $book = $loan->book()
                ->lockForUpdate()
                ->firstOrFail();

            $book->increment('stok');

            $loan->update([
                'status' => 'dikembalikan',
                'returned_at' => now(),
                'processed_by' => Auth::id(),
            ]);
        });

        return back()->with('success', 'Pengembalian buku berhasil diproses.');
    }
}
