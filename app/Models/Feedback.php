<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedback';
    protected $primaryKey = 'id_feedback';
    public $timestamps = true;

    protected $fillable = [
        'id_user',
        'id_aspirasi',
        'nisn',
        'isi'
    ];
    public function aspirasi()
{
    return $this->belongsTo(Aspirasi::class, 'id_aspirasi');
}
public function user()
{
    return $this->belongsTo(User::class, 'id_user', 'id_user');
}



}
