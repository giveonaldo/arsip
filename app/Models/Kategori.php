<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug'
    ];

    public function arsips()
    {
        return $this->hasMany(Arsip::class);
    }

    public function subKategoris()
    {
        return $this->hasMany(SubKategori::class);
    }
}
