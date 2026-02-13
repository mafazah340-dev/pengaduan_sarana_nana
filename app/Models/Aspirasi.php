<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Aspirasi extends Model
{
    use HasFactory;

    protected $table = 'aspirasi';
    protected $primaryKey = 'id_aspirasi';
    public $timestamps = true;

    protected $fillable = [
        'id_kategori',
        'id_user',
        'id_input_aspirasi',
        'status',
         'setuju',
        'tgl_aspirasi'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function inputAspirasi()
    {
        return $this->belongsTo(InputAspirasi::class, 'id_input_aspirasi');
    }
// app/Models/Aspirasi.php

public function feedback()
{
    return $this->hasMany(Feedback::class, 'id_aspirasi');
}


    
}
