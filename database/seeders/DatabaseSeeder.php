<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\AkreStandar;
use App\Models\ArsipDepartment;
use App\Models\Fakultas;
use App\Models\Kategori;
use App\Models\PeriodeWisuda;
use App\Models\Semester;
use App\Models\SifatArsip;
use App\Models\SubKategori;
use App\Models\TahunAjaran;
use App\Models\TahunTerbit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Fakultas Teknik',
            'email' => 'admin.ft@mail.umy.ac.id',
            'password' => bcrypt('password'),
        ]);

        // Section 1
        $semester = ['Gasal', 'Genap'];
        foreach ($semester as $item) {
            Semester::create(['smt_nama' => $item]);
        }

        $periodeWisuda = ['Periode I', 'Periode II', 'Periode III', 'Periode IV'];
        foreach ($periodeWisuda as $item) {
            PeriodeWisuda::create(['name' => $item]);
        }

        $sifatArsip = ['2 Tahun', '5 Tahun', '10 Tahun', 'Seumur Hidup', 'Musnah'];
        foreach ($sifatArsip as $item) {
            SifatArsip::create(['sifat' => $item]);
        }

        $fakultas = ['Fakultas Teknik', 'Univ ISO'];
        foreach ($fakultas as $item) {
            Fakultas::create(['nama' => $item]);
        }

        foreach (range(2009, 2027) as $year) {
            TahunTerbit::create(['tahun' => $year]);
        }

        // Tahun Ajaran
        $tahunAjaran = [];
        $tahunAwal = 2009;
        $tahunAkhir = 2026;
        for ($tahun = $tahunAwal; $tahun <= $tahunAkhir; $tahun++) {
            $tahunAjaran[] = $tahun . '/' . ($tahun + 1);
        }
        foreach ($tahunAjaran as $item) {
            TahunAjaran::create(['ta_nama' => $item]);
        }

        // Section 2
        $kategori = [
            [
                'name' => 'Akademik',
                'slug' => 'akademik'
            ],
            [
                'name' => 'Sk dan Peraturan',
                'slug' => 'sk-dan-peraturan'
            ],
            [
                'name' => 'Kepegawaian',
                'slug' => 'kepegawaian'
            ],
            [
                'name' => 'Kemahasiswaan',
                'slug' => 'kemahasiswaan'
            ],
            [
                'name' => 'Keuangan',
                'slug' => 'keuangan'
            ],
            [
                'name' => 'Sarana Pra Sarana',
                'slug' => 'sarana-pra-sarana'
            ],
            [
                'name' => 'Alumni',
                'slug' => 'alumni'
            ],
            [
                'name' => 'Borang Akresitasi',
                'slug' => 'borang-akreditasi'
            ],
            [
                'name' => 'Pendukung Akreditasi',
                'slug' => 'pendukung-akreditasi'
            ],
        ];

        foreach ($kategori as $item) {
            Kategori::create($item);
        }

        $akreditasi = [
            [
                'standar' => 1,
                'deskripsi' => 'VISI, MISI, TUJUAN DAN SASARAN, SERTA STRATEGI PENCAPAIAN'
            ],
            [
                'standar' => 2,
                'deskripsi' => 'TATA PAMONG, KEPEMIMPINAN, SISTEM PENGELOLAAN, DAN PENJAMINAN MUTU'
            ],
            [
                'standar' => 3,
                'deskripsi' => 'MAHASISWA DAN LULUSAN'
            ],
            [
                'standar' => 4,
                'deskripsi' => 'SUMBER DAYA MANUSIA'
            ],
            [
                'standar' => 5,
                'deskripsi' => 'KURIKULUM, PEMBELAJARAN, DAN SUASANA AKADEMIK'
            ],
            [
                'standar' => 6,
                'deskripsi' => 'PEMBIAYAAN, SARANA DAN PRASARANA, SERTA SISTEM INFORMASI'
            ],
            [
                'standar' => 7,
                'deskripsi' => 'PENELITIAN, PELAYANAN/PENGABDIAN KEPADA MASYARAKAT, DAN KERJASAMA'
            ],
        ];

        foreach ($akreditasi as $item) {
            AkreStandar::create($item);
        }

        // Program Studi
        $programStudi = [
            [
                'dep_name' => 'Fakultas Teknik',
                'dep_code' => 'FT',
                'fakultas_id' => 1
            ],
            [
                'dep_name' => 'Teknik Elektro',
                'dep_code' => 'TE',
                'fakultas_id' => 1
            ],
            [
                'dep_name' => 'Teknologi Informasi',
                'dep_code' => 'TI',
                'fakultas_id' => 1
            ],
            [
                'dep_name' => 'Teknik Mesin',
                'dep_code' => 'TM',
                'fakultas_id' => 1
            ],
            [
                'dep_name' => 'Teknik Sipil',
                'dep_code' => 'TS',
                'fakultas_id' => 1
            ],
            [
                'dep_name' => 'Program Profesi Insinyur',
                'dep_code' => 'PPI',
                'fakultas_id' => 1
            ],
        ];

        foreach ($programStudi as $item) {
            ArsipDepartment::create($item);
        }

        // Jenis Dokumen
        $jenisDoc = [
            [
                'kategori_id' => 1,
                'name' => 'Nilai Mata Kuliah',
                'slug' => 'nilai-mata-kuliah'
            ],
            [
                'kategori_id' => 1,
                'name' => 'Berita Acara Kerja Praktek',
                'slug' => 'berita-acara-kerja-praktek'
            ],
            [
                'kategori_id' => 1,
                'name' => 'Berita Acara Tugas Akhir',
                'slug' => 'berita-acara-tugas-akhir'
            ],
            [
                'kategori_id' => 1,
                'name' => 'Berita Acara Yudisium',
                'slug' => 'berita-acara-yudisium'
            ],
            [
                'kategori_id' => 1,
                'name' => 'Transkrip',
                'slug' => 'transkrip'
            ],
            [
                'kategori_id' => 1,
                'name' => 'Ijazah',
                'slug' => 'ijazah'
            ],
            [
                'kategori_id' => 2,
                'name' => 'SK dan Peraturan BPH, SK DIKTI,  SK DIKNAS',
                'slug' => 'SK-dan-Peraturan-BPH-SK-DIKTI-SK-DIKNAS'
            ],
            [
                'kategori_id' => 2,
                'name' => 'SK dan Peraturan Rektor',
                'slug' => 'sk-dan-peraturan-rektor'
            ],
            [
                'kategori_id' => 2,
                'name' => 'SK dan Peraturan Dekan',
                'slug' => 'sk-dan-peraturan-dekan'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Ijazah Staf Non Akademik',
                'slug' => 'ijazah-staf-non-akademik'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Sertifikat Staf Non Akademik',
                'slug' => 'sertifikat-staf-non-akademik'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Ijazah Staf Akademik',
                'slug' => 'ijazah-staf-akademik'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Penelitian Mandiri',
                'slug' => 'penelitian-mandiri'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Penelitian Hibah Internal',
                'slug' => 'penelitian-hibah-internal'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Penelitian Hibah Dikti',
                'slug' => 'penelitian-hibah-dikti'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Penelitian Kerjasama Internasional',
                'slug' => 'penelitian-kerjasama-internasional'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Penelitian Kerjasama Nasional',
                'slug' => 'penelitian-kerjasama-nasional'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Pengabdian Mandiri',
                'slug' => 'pengabdian-mandiri'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Pengabdian Hibah Internal',
                'slug' => 'pengabdian-hibah-internal'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Pengabdian Hibah Dikti',
                'slug' => 'pengabdian-hibah-dikti'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Pengabdian Kerjasama Internasional',
                'slug' => 'pengabdian-kerjasama-internasional'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Pengabdian Kerjasama Nasional',
                'slug' => 'pengabdian-kerjasama-nasional'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Kepanitiaan',
                'slug' => 'kepanitiaan'
            ],
            [
                'kategori_id' => 3,
                'name' => 'CV',
                'slug' => 'cv'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Mengajar',
                'slug' => 'mengajar'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Pembimbing DPA',
                'slug' => 'pembimbing-dpa'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Pembimbing KP',
                'slug' => 'pembimbing-kp'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Pembimbing TA',
                'slug' => 'pembimbing-ta'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Penguji KP',
                'slug' => 'penguji-kp'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Penguji TA',
                'slug' => 'penguji-ta'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Publikasi Jurnal Internasional',
                'slug' => 'publikasi-jurnal-internasional'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Publikasi Jurnal Akreditasi',
                'slug' => 'publikasi-jurnal-akreditasi'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Publikasi Jurnal non Akreditasi',
                'slug' => 'publikasi-jurnal-non-akreditasi'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Buku Diktat',
                'slug' => 'buku-diktat'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Buku ber ISBN',
                'slug' => 'buku-ber-isbn'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Conference Prosiding Internasional',
                'slug' => 'conference-prosiding-internasional'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Conference Prosiding Nasional',
                'slug' => 'conference-prosiding-nasional'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Conference Pembicara',
                'slug' => 'conference-pembicara'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Conference Poster',
                'slug' => 'conference-poster'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Media Majalah/Koran',
                'slug' => 'media-majalah/koran'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Media Radio',
                'slug' => 'media-radio'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Media TV',
                'slug' => 'media-tv'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Seminar Pengembangan Diri',
                'slug' => 'seminar-pengembangan-diri'
            ],
            [
                'kategori_id' => 3,
                'name' => 'Training Pengembangan Diri',
                'slug' => 'training-pengembangan-diri'
            ],
            [
                'kategori_id' => 4,
                'name' => 'Organisasi Kemahasiswaan',
                'slug' => 'organisasi-kemahasiswaan'
            ],
            [
                'kategori_id' => 4,
                'name' => 'Prestasi Internasional Mahasiswa',
                'slug' => 'prestasi-internasional-mahasiswa'
            ],
            [
                'kategori_id' => 4,
                'name' => 'Prestasi Nasional Mahasiswa',
                'slug' => 'prestasi-nasional-mahasiswa'
            ],
            [
                'kategori_id' => 5,
                'name' => 'Keuangan Rutin',
                'slug' => 'keuangan-rutin'
            ],
            [
                'kategori_id' => 5,
                'name' => 'Keuangan Transitoris',
                'slug' => 'keuangan-transitoris'
            ],
            [
                'kategori_id' => 5,
                'name' => 'Keuangan non Transitoris',
                'slug' => 'keuangan-non-transitoris'
            ],
            [
                'kategori_id' => 6,
                'name' => 'Sarana Prasarana Alat Kantor',
                'slug' => 'sarana-prasarana-alat-kantor'
            ],
            [
                'kategori_id' => 6,
                'name' => 'Sarana Prasarana Alat Laboratorium',
                'slug' => 'sarana-prasarana-alat-laboratorium'
            ],
            [
                'kategori_id' => 7,
                'name' => 'Tracer Studi Alumni',
                'slug' => 'tracer-studi-alumni'
            ],
            [
                'kategori_id' => 7,
                'name' => 'CDC Alumni',
                'slug' => 'cdc-alumni'
            ],
        ];

        foreach ($jenisDoc as $item) {
            SubKategori::create($item);
        }
    }
}
