<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AkreStandar extends Model
{
    protected $fillable = ['standar', 'deskripsi'];

    public function arsips()
    {
        return $this->hasMany(Arsip::class);
    }

    public function subStandar()
    {
        return $this->hasMany(AkreSubStandar::class);
    }
}
