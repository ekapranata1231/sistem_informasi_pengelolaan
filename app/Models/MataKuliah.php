<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Krs;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class MataKuliah extends Model
{
    use HasFactory;
    protected $fillable = [
        'kode_mk',
        'nama_mk',
        'sks',
        'dosen_pengampu',
    ];

    public function krs()
    {
        return $this->hasMany(Krs::class);
    }
}
