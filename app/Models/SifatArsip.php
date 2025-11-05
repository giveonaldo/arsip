<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SifatArsip extends Model
{
    use HasFactory;

    protected $fillable = ['sifat'];

    public function arsips()
    {
        return $this->hasMany(Arsip::class);
    }
}
