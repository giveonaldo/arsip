<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NamaStaff extends Model
{
    use HasFactory;

    protected $fillable = ['name'];
    protected $table = 'nama_staffs';

    public function arsips()
    {
        return $this->hasMany(Arsip::class);
    }
}
