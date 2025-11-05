<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunTerbit extends Model
{
    use HasFactory;

    protected $fillable = ['tahun'];

    public function arsips()
    {
        return $this->hasMany(Arsip::class);
    }
}
