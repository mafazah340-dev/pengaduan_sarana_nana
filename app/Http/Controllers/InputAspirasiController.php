<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\InputAspirasi;
use App\Models\Kategori;
use App\Models\Aspirasi;
use App\Models\Siswa;

class InputAspirasiController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil data siswa berdasarkan username
        $siswa = Siswa::where('nama', $user->username)->first();

        if (!$siswa) {
            return redirect()->back()->withErrors('Data siswa tidak ditemukan. Hubungi admin.');
        }

        return view('InputAspirasi', [
            'kategori' => Kategori::all(),
           'aspirasi' => InputAspirasi::with('kategori')
                ->where('nisn', $siswa->nisn)
                ->orderByDesc('created_at')
                ->get(),

            'nisn' => $siswa->nisn,
        ]);
    }

   public function store(Request $request)
{
    // Cek login
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'message' => 'Anda harus login terlebih dahulu',
            'requires_login' => true
        ], 401);
    }

    $user = Auth::user();

    // Validasi input
    $validated = $request->validate([
        'id_kategori' => 'required|exists:kategori,id_kategori',
        'lokasi'      => 'required|string|max:255',
        'keterangan'  => 'required|string',
        'photo'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // Ambil data siswa berdasarkan username login
    $siswa = Siswa::where('nama', $user->username)->first();

    if (!$siswa) {
        return response()->json([
            'success' => false,
            'message' => 'Data siswa tidak ditemukan'
        ], 422);
    }

    // Upload foto (jika ada)
    $photoName = null;
    if ($request->hasFile('photo')) {
        $photoName = time() . '_' . uniqid() . '.' . $request->file('photo')->extension();
        $request->file('photo')->storeAs('aspirasi', $photoName, 'public');
    }

    // Simpan ke tabel input_aspirasi
    $inputAspirasi = InputAspirasi::create([
        'nisn'        => $siswa->nisn,
        'id_user'     => $user->id_user,
        'id_kategori' => $validated['id_kategori'],
        'lokasi'      => $validated['lokasi'],
        'keterangan'  => $validated['keterangan'],
        'photo'       => $photoName,
    ]);

    // Simpan ke tabel aspirasi
    $aspirasi = Aspirasi::create([
        'id_input_aspirasi' => $inputAspirasi->id_input_aspirasi,
        'id_user'           => $user->id_user,
        'id_kategori'       => $validated['id_kategori'],
        'status'            => 'menunggu',
        'tgl_aspirasi'      => now(),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Aspirasi berhasil dikirim',
        'data' => [
            'input_aspirasi' => $inputAspirasi,
            'aspirasi'       => $aspirasi
        ]
    ]);
}

}
