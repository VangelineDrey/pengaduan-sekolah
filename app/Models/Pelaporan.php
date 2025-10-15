<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelaporan extends Model
{
    use HasFactory;
    protected $fillable = ['siswa_id', 'kategori_id', 'lokasi', 'keterangan', 'foto', 'kode'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function kategori()
    {
        return $this->hasOne(Kategori::class, 'id', 'kategori_id');
    }

    public function aspirasi()
    {
        return $this->hasMany(Aspirasi::class);
    }
}
