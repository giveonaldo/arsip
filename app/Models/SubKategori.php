<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubKategori extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_id', 'name', 'slug'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function arsips()
    {
        return $this->hasMany(Arsip::class);
    }
}
