<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'jenis' => 'string',
    ];

    // Relasi ke guru (optional)
    public function guru()
    {
        return $this->belongsTo(Guru::class)->withDefault();
    }

    // Relasi ke mata pelajaran (optional)
    public function mapel()
    {
        return $this->belongsTo(Mapel::class)->withDefault();
    }

    // Relasi ke kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    // Jadwal punya banyak rekap
    public function agendas()
    {
        return $this->hasMany(Agenda::class);
    }
}
