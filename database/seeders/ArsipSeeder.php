<?php

namespace Database\Seeders;

use App\Models\Arsip;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArsipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tahunAjaranIds   = \App\Models\TahunAjaran::pluck('id')->toArray();
        $semesterIds      = \App\Models\Semester::pluck('id')->toArray();
        $departmentIds    = \App\Models\ArsipDepartment::pluck('id')->toArray();
        $kategoriIds      = \App\Models\Kategori::pluck('id')->toArray();
        $subKategoriIds   = \App\Models\SubKategori::pluck('id')->toArray();
        $sifatArsipIds    = \App\Models\SifatArsip::pluck('id')->toArray();

        foreach (range(1, 100) as $i) {
            Arsip::create([
                'nama'            => fake()->sentence(),
                'file'            => 'arsip-files/contoh-file-' . $i . '.pdf',
                'deskripsi'       => 'Deskripsi arsip ke-' . $i,
                'no_brankas'      => 'B' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'no_rak'          => 'R' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'no_map'          => 'M' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'no_dokumen'      => 'DOC' . str_pad($i, 3, '0', STR_PAD_LEFT),

                'tahun_ajaran_id' => fake()->randomElement($tahunAjaranIds),
                'semester_id'     => fake()->randomElement($semesterIds),
                'department_id'   => fake()->randomElement($departmentIds),
                'kategori_id'     => fake()->randomElement($kategoriIds),
                'sub_kategori_id' => fake()->randomElement($subKategoriIds),
                'sifat_arsip_id'  => fake()->randomElement($sifatArsipIds),
            ]);
        }
    }
}
