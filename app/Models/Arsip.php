<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arsip extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'file',
        'deskripsi',
        'no_brankas',
        'no_rak',
        'no_map',
        'no_dokumen',
        'tahun_ajaran_id',
        'semester_id',
        'department_id',
        'kategori_id',
        'sub_kategori_id',
        'sifat_arsip_id',
        'periode_wisuda_id',
        'tahun_terbit_id',
        'nama_staff_id',
        'dapat_diunduh',
        'akre_standar_id',
        'akre_sub_standar_id'
    ];

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function department()
    {
        return $this->belongsTo(ArsipDepartment::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function subKategori()
    {
        return $this->belongsTo(SubKategori::class);
    }

    public function sifatArsip()
    {
        return $this->belongsTo(SifatArsip::class);
    }

    public function periodeWisuda()
    {
        return $this->belongsTo(PeriodeWisuda::class);
    }

    public function tahunTerbit()
    {
        return $this->belongsTo(TahunTerbit::class);
    }

    public function namaStaff()
    {
        return $this->belongsTo(NamaStaff::class);
    }

    public function akreStandar()
    {
        return $this->belongsTo(AkreStandar::class);
    }

    public function subStandar()
    {
        return $this->belongsTo(AkreSubStandar::class, 'akre_sub_standar_id');
    }

    protected $casts = [
        'dapat_diunduh' => 'boolean',
    ];
}
