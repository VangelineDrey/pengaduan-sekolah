<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;
    protected $fillable = ['pelaporan_id', 'status', 'feedback'];

    public function pelaporan()
    {
        return $this->belongsTo(Pelaporan::class);
    }
}
