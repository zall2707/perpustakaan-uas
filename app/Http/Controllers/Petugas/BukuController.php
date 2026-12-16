<?php
namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Book;

class BukuController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(10);

        return view('petugas.buku.index', compact('books'));
    }
}
