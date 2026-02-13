<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DataPenggunaController extends Controller
{
    // =========================
    // TAMPIL DATA + SEARCH
    // =========================
    public function index(Request $request)
    {
        $query = Siswa::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nisn', 'like', "%$search%")
                  ->orWhere('nama', 'like', "%$search%")
                  ->orWhere('kelas', 'like', "%$search%")
                  ->orWhere('jurusan', 'like', "%$search%");
            });
        }

        $siswas = $query->latest()->paginate(5);
        return view('admin.DataPengguna', compact('siswas'));
    }

    // =========================
    // TAMBAH DATA
    // =========================
   public function store(Request $request)
{
    $data = $request->validate(
        [
            'nisn'    => 'required|max:10|unique:siswa,nisn',
            'nama'    => 'required|unique:siswa,nama',
            'kelas'   => 'required',
            'jurusan' => 'required',
        ],
        [
            'nisn.required' => 'NISN tidak boleh kosong',
            'nisn.unique'   => 'NISN sudah terdaftar',
            'nama.required' => 'Nama siswa tidak boleh kosong',
            'nama.unique'   => 'Nama siswa sudah terdaftar',
            'kelas.required' => 'Kelas harus diisi',
            'jurusan.required' => 'Jurusan harus diisi',
        ]
    );

    Siswa::create($data);

    User::create([
        'username' => $data['nama'],
        'nisn'     => $data['nisn'],
        'name'     => explode(' ', $data['nama'])[0],
        'password' => Hash::make($data['nisn']),
        'role'     => 'siswa',
    ]);

    return back()->with('success', 'Data siswa dan akun login berhasil ditambahkan');
}

    // =========================
    // UPDATE DATA
    // =========================
  public function update(Request $request, $nisn)
{
    $siswa = Siswa::where('nisn', $nisn)->firstOrFail();

    $data = $request->validate(
        [
            'nisn' => [
                'required',
                'max:10',
                Rule::unique('siswa', 'nisn')->ignore($siswa->nisn, 'nisn'),
            ],
            'nama' => [
                'required',
                Rule::unique('siswa', 'nama')->ignore($siswa->nisn, 'nisn'),
            ],
            'kelas'   => 'required',
            'jurusan' => 'required',
        ],
        [
            'nisn.required' => 'NISN tidak boleh kosong',
            'nisn.unique'   => 'NISN sudah digunakan siswa lain',
            'nama.required' => 'Nama siswa tidak boleh kosong',
            'nama.unique'   => 'Nama siswa sudah terdaftar',
            'kelas.required' => 'Kelas harus diisi',
            'jurusan.required' => 'Jurusan harus diisi',
        ]
    );

    // update siswa
    $siswa->update($data);

    // update user login
    User::where('nisn', $nisn)->update([
        'username' => $data['nama'],
        'nisn'     => $data['nisn'],
        'name'     => explode(' ', $data['nama'])[0],
    ]);

    return back()->with('success', 'Data siswa berhasil diperbarui');
}


    // =========================
    // HAPUS DATA
    // =========================
    public function destroy($nisn)
    {
        Siswa::where('nisn', $nisn)->delete();
        User::where('nisn', $nisn)->delete();

        return back()->with('success', 'Data siswa dan akun login berhasil dihapus');
    }

    // =========================
    // IMPORT DATA
    // =========================
    public function import(Request $request)
{
    $request->validate(
        ['file' => 'required|mimes:xlsx,csv'],
        ['file.required' => 'File tidak boleh kosong']
    );

    $file = $request->file('file');

    $spreadsheet = IOFactory::load($file->getRealPath());
    $rows = $spreadsheet->getActiveSheet()->toArray();

    $header = array_map('trim', $rows[0]);

    $berhasil = 0;
$duplikat = 0;

foreach (array_slice($rows, 1) as $row) {
    if (empty($row[0])) continue;

    $data = array_combine($header, array_map('trim', $row));

    // cek duplikat NISN atau NAMA
    if (
        Siswa::where('nisn', $data['nisn'])->exists() ||
        Siswa::where('nama', $data['nama'])->exists()
    ) {
        $duplikat++;
        continue;
    }

    $this->simpan($data);
    $berhasil++;
}


  if ($duplikat > 0) {
    return back()->with('warning',
        "$duplikat data gagal karena NISN atau Nama sudah terdaftar."
    );
}

return back()->with('success', "Import berhasil. $berhasil data siswa ditambahkan.");


}

    // =========================
    // SIMPAN IMPORT
    // =========================
    private function simpan($data)
{
    Siswa::create([
        'nisn'    => $data['nisn'],
        'nama'    => $data['nama'],
        'kelas'   => $data['kelas'],
        'jurusan' => $data['jurusan'],
    ]);

    User::create([
        'username' => $data['nama'],
        'nisn'     => $data['nisn'],
        'name'     => explode(' ', $data['nama'])[0],
        'password' => Hash::make($data['nisn']),
        'role'     => 'siswa',
    ]);
}

}
