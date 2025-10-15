<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;
    protected $fillable = ['nisn', 'nama', 'alamat'];

    public function pelaporan()
    {
        return $this->hasMany(Pelaporan::class);
    }
}
