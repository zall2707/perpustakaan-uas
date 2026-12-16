<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    // Menampilkan daftar anggota
    public function index()
    {
        $anggota = User::where('role', 'anggota')
            ->latest()
            ->paginate(10);

        return view('admin.anggota.index', compact('anggota'));
    }

    // Form tambah anggota
    public function create()
    {
        return view('admin.anggota.create');
    }

    // Menyimpan anggota
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $validated['role'] = 'anggota';

        User::create($validated);

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    // Form edit anggota
    public function edit($id)
    {
        $anggota = User::where('role', 'anggota')
            ->findOrFail($id);

        return view('admin.anggota.edit', compact('anggota'));
    }

    // Memperbarui anggota
    public function update(Request $request, $id)
    {
        $anggota = User::where('role', 'anggota')
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($anggota->id),
            ],
            'password' => 'nullable|string|min:8',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $anggota->update($validated);

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    // Menghapus anggota
    public function destroy($id)
    {
        $anggota = User::where('role', 'anggota')
            ->findOrFail($id);

        if ($anggota->loans()->exists()) {
            return redirect()->route('admin.anggota.index')
                ->with('error', 'Anggota tidak dapat dihapus karena memiliki riwayat peminjaman.');
        }

        $anggota->delete();

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }
}
