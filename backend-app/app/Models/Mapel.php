<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    use HasFactory;

    // Definisikan nama tabel secara eksplisit
    protected $table = 'mapels';

    protected $fillable = [
        'nama',
        'guru_id',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function nilaiAkhir()
    {
        return $this->hasMany(NilaiAkhir::class);
    }
}