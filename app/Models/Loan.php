<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'processed_by',
        'tanggal_pinjam',
        'tanggal_kembali',
        'returned_at',
        'status',
    ];

    // Relasi ke anggota yang meminjam buku
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke buku yang dipinjam
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Relasi ke petugas yang memproses peminjaman
    public function petugas()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
