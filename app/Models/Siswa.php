<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    // 1. Tentukan nama tabel jika nama tabel Anda bukan "siswas"
    protected $table = 'siswa';

    // 2. Karena primary key bukan 'id' tapi 'nisn'
    protected $primaryKey = 'nisn';

    // 3. Jika NISN bukan auto-increment (karena kita input manual)
    public $incrementing = false;

    // 4. Tentukan tipe data primary key jika nisn dianggap string/teks
    protected $keyType = 'string';

    // 5. Kolom yang boleh diisi secara massal (Mass Assignment)
    protected $fillable = [
        'nisn',
        'nama',
        'kelas',
        'jurusan',
    ];

    /**
     * Relasi ke User (Satu siswa memiliki satu akun user)
     */
    public function user()
    {
        return $this->hasOne(User::class, 'nisn', 'nisn');
    }
}