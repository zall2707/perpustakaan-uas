<?php
namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // Menampilkan riwayat peminjaman anggota
    public function index()
    {
        $peminjaman = Loan::with('book')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('anggota.peminjaman.index', compact('peminjaman'));
    }

    // Menampilkan form pengajuan peminjaman
    public function create()
    {
        $books = Book::where('stok', '>', 0)
            ->orderBy('judul')
            ->get();

        return view('anggota.peminjaman.create', compact('books'));
    }

    // Menyimpan pengajuan peminjaman
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
        ], [
            'book_id.required' => 'Silakan pilih buku.',
            'book_id.exists' => 'Buku tidak ditemukan.',
            'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam tidak boleh sebelum hari ini.',
            'tanggal_kembali.after' => 'Tanggal kembali harus setelah tanggal pinjam.',
        ]);

        DB::transaction(function () use ($validated) {
            $book = Book::whereKey($validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->stok < 1) {
                throw new \Exception('Stok buku sudah habis.');
            }

            $sudahMengajukan = Loan::where('user_id', Auth::id())
                ->where('book_id', $book->id)
                ->whereIn('status', ['menunggu', 'dipinjam'])
                ->exists();

            if ($sudahMengajukan) {
                throw new \Exception('Anda masih memiliki pengajuan atau peminjaman aktif untuk buku ini.');
            }

            Loan::create([
                'user_id' => Auth::id(),
                'book_id' => $book->id,
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali' => $validated['tanggal_kembali'],
                'status' => 'menunggu',
            ]);
        });

        return redirect()->route('anggota.peminjaman.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan petugas.');
    }
}
