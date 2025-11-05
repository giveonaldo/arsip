<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeriodeWisuda extends Model
{
    use HasFactory;
    protected $fillable = ['name'];

    public function arsips()
    {
        return $this->hasMany(Arsip::class);
    }
}
