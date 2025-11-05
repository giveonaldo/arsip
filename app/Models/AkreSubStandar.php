<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AkreSubStandar extends Model
{
    protected $fillable = [
        'akre_standar_id',
        'sub_standar',
    ];

    public function standar()
    {
        return $this->belongsTo(AkreStandar::class, 'akre_standar_id');
    }

    public function arsips()
    {
        return $this->hasMany(Arsip::class, 'akre_sub_standar_id');
    }
}
