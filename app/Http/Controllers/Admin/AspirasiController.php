<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;   
use App\Models\Aspirasi;
use App\Models\Feedback;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    // =========================
    // DAFTAR ASPIRASI MENUNGGU
    // =========================
    public function daftar(Request $request)
    {
        $query = Aspirasi::with([
                'inputAspirasi.kategori',
                'inputAspirasi.siswa'
            ])
            ->where('status', 'menunggu');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('inputAspirasi', function ($q) use ($search) {
                $q->where('nisn', 'like', "%$search%")
                  ->orWhere('lokasi', 'like', "%$search%")
                  ->orWhere('keterangan', 'like', "%$search%")
                  ->orWhereHas('siswa', fn ($s) =>
                      $s->where('nama', 'like', "%$search%")
                  )
                  ->orWhereHas('kategori', fn ($k) =>
                      $k->where('nama_kategori', 'like', "%$search%")
                  );
            });
        }

        $aspirasi = $query->latest('created_at')->paginate(5);
        $kategori = Kategori::all();

        return view('admin.aspirasi.daftar', compact('aspirasi', 'kategori'));
    }

    // =========================
    // SIMPAN FEEDBACK (DARI MODAL)
    // =========================
public function storeFeedback(Request $request, $id)
{
    $request->validate([
        'isi' => 'required',
        'status' => 'required|in:diproses,selesai',
    ]);

    $aspirasi = Aspirasi::findOrFail($id);

    Feedback::create([
        'id_aspirasi' => $aspirasi->id_aspirasi,
        'id_user'     => Auth::id(), // 🔥 INI PENTING
        'isi'         => $request->isi,
    ]);

    $aspirasi->update([
        'status' => $request->status,
    ]);

    return redirect()->route(
        $request->status === 'diproses'
            ? 'admin.aspirasi.feedback.index'
            : 'admin.aspirasi.riwayat'
    )->with('success', 'Feedback berhasil disimpan');
}

    // =========================
    // UMPAN BALIK (DIPROSES)
    // =========================
  public function umpanBalik()
{
    $aspirasi = Aspirasi::with([
            'inputAspirasi.kategori',
            'inputAspirasi.siswa',
            'feedback.balasan'
        ])
        ->where('status', 'diproses')
        ->latest('tgl_aspirasi')
        ->paginate(5);

    return view('admin.aspirasi.feedback', compact('aspirasi'));
}

    // =========================
    // RIWAYAT SELESAI
    // =========================
public function riwayat(Request $request)
{
    // Query untuk aspirasi dengan status 'selesai'
  $query = Aspirasi::with([
    'inputAspirasi.kategori',
    'inputAspirasi.siswa',
    'feedback.user'
])
->where('status', 'selesai')
->orderByDesc('updated_at'); // pastikan DESC


    
    // Filter berdasarkan search
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->whereHas('inputAspirasi', function($q2) use ($search) {
                $q2->where('nisn', 'LIKE', "%{$search}%")
                   ->orWhereHas('siswa', function($q3) use ($search) {
                       $q3->where('nama', 'LIKE', "%{$search}%");
                   })
                   ->orWhereHas('kategori', function($q4) use ($search) {
                       $q4->where('nama_kategori', 'LIKE', "%{$search}%");
                   })
                   ->orWhere('keterangan', 'LIKE', "%{$search}%")
                   ->orWhere('lokasi', 'LIKE', "%{$search}%");
            });
        });
    }
    
$aspirasi = $query->paginate(5)->withQueryString();

    
    return view('admin.aspirasi.riwayat', compact('aspirasi'));
}
// Approve aspirasi: ubah status dari menunggu menjadi diproses
 public function setuju($id)
{
    $aspirasi = Aspirasi::findOrFail($id);
    $aspirasi->update(['setuju' => true]);

    return redirect()->back()->with('success', 'Aspirasi sudah disetujui admin.');
}


    // =========================
    // REJECT ASPIRASI
    // =========================
  public function tolak($id)
{
    $aspirasi = Aspirasi::findOrFail($id);
    $aspirasi->update(['setuju' => false]);

    return redirect()->back()->with('success', 'Aspirasi diarsipkan oleh admin.');
}
}
