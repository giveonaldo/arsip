<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'ta_nama'
    ];

    public function arsips()
    {
        return $this->hasMany(Arsip::class);
    }
}
