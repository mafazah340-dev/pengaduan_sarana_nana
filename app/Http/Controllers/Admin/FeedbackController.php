<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Feedback;
use App\Models\Aspirasi;
use App\Models\InputAspirasi;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
   public function index(Request $request)
{
    $query = Aspirasi::with([
            'inputAspirasi.siswa',
            'inputAspirasi.kategori',
            'feedback.user'
        ])
        ->where('status', 'diproses');

    if ($request->filled('search')) {
        $search = $request->search;
        $query->whereHas('feedback', function ($q) use ($search) {
            $q->where('isi', 'like', "%$search%");
        })
        ->orWhereHas('inputAspirasi.siswa', fn ($q) =>
            $q->where('nama', 'like', "%$search%")
        )
         ->orWhereHas('inputAspirasi.siswa', fn ($q) =>
            $q->where('nisn', 'like', "%$search%")
        )
        ->orWhereHas('inputAspirasi.kategori', fn ($q) =>
            $q->where('nama_kategori', 'like', "%$search%")
        )
          ->orWhereHas('inputAspirasi', fn ($q) =>
            $q->where('lokasi', 'like', "%$search%")
        );
    }

    $aspirasi = $query->latest('tgl_aspirasi')->paginate(5);

    return view('admin.aspirasi.feedback', compact('aspirasi'));

    
    }
    
 
public function balas(Request $request, $id_aspirasi)
{
    $request->validate([
        'isi' => 'required|string',
        'status' => 'required|in:diproses,selesai'
    ]);

    // Simpan feedback baru
    Feedback::create([
        'id_aspirasi' => $id_aspirasi,
        'id_user'     => Auth::id(),
        'isi'         => $request->isi,
    ]);

    // Update status aspirasi
    Aspirasi::where('id_aspirasi', $id_aspirasi)
        ->update(['status' => $request->status]);

    // 🔹 Redirect otomatis
    if ($request->status === 'selesai') {
        return redirect()
            ->route('admin.aspirasi.riwayat')
            ->with('success', 'Feedback berhasil dikirim dan aspirasi selesai.');
    } else {
        return back()->with('success', 'Feedback berhasil dikirim.');
    }
}

public function update(Request $request, $id)
{
    $feedback = Feedback::findOrFail($id);

    $request->validate([
        'isi' => 'required|max:1000',
        'status_aspirasi' => 'required'
    ]);

    $userId = auth()->user()->id; // ambil id user yang login

    // Simpan balasan baru dengan format [id_user]\nIsiPesan
    $balasanBaru = "[{$userId}]\n" . $request->isi;

    // Jika sudah ada balasan sebelumnya, tambahkan di bawah
    if ($feedback->isi) {
        $isiFinal = $feedback->isi . "\n\n" . $balasanBaru;
    } else {
        $isiFinal = $balasanBaru;
    }

    $feedback->update([
        'isi' => $isiFinal
    ]);

    // Update status aspirasi
    $feedback->aspirasi->update([
        'status' => $request->status_aspirasi
    ]);

    return redirect()
        ->route(
            $request->status_aspirasi === 'selesai'
                ? 'admin.aspirasi.riwayat'
                : 'admin.aspirasi.feedback.index'
        )
        ->with('success', 'Umpan balik berhasil ditambahkan');
}

}