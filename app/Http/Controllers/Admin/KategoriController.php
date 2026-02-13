<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = Kategori::query();

        // AUTO SEARCH
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_kategori', 'like', '%' . $search . '%');
        }

        // 🔥 PAGINATION - MINIMAL 5 DATA
        $perPage = $request->get('per_page', 5);
        $kategori = $query->orderBy('created_at','desc')->paginate($perPage);

        return view('admin.kategori', compact('kategori'));
    }

   public function store(Request $request)
{
    $request->validate([
        'nama_kategori' => 'required|unique:kategori,nama_kategori'
    ], [
        'nama_kategori.unique' => 'Nama kategori sudah ada!'
    ]);

    Kategori::create([
        'nama_kategori' => $request->nama_kategori
    ]);

    return redirect()->route('admin.kategori.index')
        ->with('success', 'Kategori berhasil ditambahkan');
}

    public function update(Request $request, $id_kategori)
{
    $request->validate([
        'nama_kategori' => 'required|unique:kategori,nama_kategori,' . $id_kategori . ',id_kategori'
    ], [
        'nama_kategori.unique' => 'Nama kategori sudah ada!'
    ]);

    Kategori::findOrFail($id_kategori)->update([
        'nama_kategori' => $request->nama_kategori
    ]);

    return redirect()->route('admin.kategori.index')
        ->with('success', 'Kategori berhasil diupdate');
}


    public function destroy($id_kategori)
    {
        Kategori::findOrFail($id_kategori)->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}
