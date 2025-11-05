<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArsipDepartment extends Model
{
    use HasFactory;

    protected $fillable = ['dep_name', 'fakultas_id', 'dep_code'];

    public function arsips()
    {
        return $this->hasMany(Arsip::class,'department_id');
    }

    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class);
    }
}
