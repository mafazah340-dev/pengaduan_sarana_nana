<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InputAspirasi extends Model
{
    use HasFactory;

    protected $table = 'input_aspirasi';
    protected $primaryKey = 'id_input_aspirasi';

    // 🔥 WAJIB
    public $incrementing = true;
    protected $keyType = 'int';

    // 🔥 JIKA TABEL TIDAK PUNYA created_at & updated_at
    public $timestamps = true;

    protected $fillable = [
        'nisn',
        'id_kategori',
        'id_user',
        'lokasi',
        'keterangan',
        'photo',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function aspirasi()
    {
        return $this->hasOne(Aspirasi::class, 'id_input_aspirasi', 'id_input_aspirasi');
    }
      public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nisn', 'nisn');
    }
   

}
