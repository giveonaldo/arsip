<?php

namespace App\Livewire;

use App\Models\AkreStandar;
use App\Models\AkreSubStandar;
use App\Models\Arsip;
use App\Models\ArsipDepartment;
use App\Models\Kategori;
use App\Models\NamaStaff;
use App\Models\PeriodeWisuda;
use App\Models\Semester;
use App\Models\SifatArsip;
use App\Models\TahunAjaran;
use App\Models\TahunTerbit;
use Livewire\Component;
use Livewire\WithFileUploads;

class FormUnggahArsip extends Component
{
    use WithFileUploads;

    public $slug, $kategori, $sifatArsip, $tahunAjaran, $semester, $department,
        $periodeWisuda, $tahunTerbit, $namaStaff, $akreStandar, $autoNoDokumen,
        $akreSubStandar, $no_dokumen;

    public function mount($slug)
    {
        $this->slug = $slug;
        $this->kategori = Kategori::with('arsips', 'subKategoris')->where('slug', $slug)->firstOrFail();
        $this->sifatArsip = SifatArsip::with('arsips')->get();
        $this->tahunAjaran = TahunAjaran::with('arsips')->latest()->get();
        $this->semester = Semester::with('arsips')->get();
        $this->department = ArsipDepartment::with('arsips')->get();
        $this->periodeWisuda = PeriodeWisuda::with('arsips')->get();
        $this->tahunTerbit = TahunTerbit::with('arsips')->get();
        $this->namaStaff = NamaStaff::with('arsips')->get();
        $this->akreStandar = AkreStandar::with('arsips', 'subStandar')->orderBy('standar', 'asc')->get();
        $this->akreSubStandar = AkreSubStandar::with('standar', 'arsips')->join('akre_standars', 'akre_sub_standars.akre_standar_id', '=', 'akre_standars.id')
            ->orderBy('akre_standars.standar', 'asc')
            ->select('akre_sub_standars.*')->get();

        $lastId = Arsip::max('id') ?? 0;
        $this->autoNoDokumen = 'DOC-' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
        $this->no_dokumen = $this->autoNoDokumen;
    }

    public function save()
    {
        $this->validate([
            'nama' => 'required|string',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:5120',
        ]);

        $path = $this->file->store('arsip', 'public');

        Arsip::create([
            'nama' => $this->nama,
            'deskripsi' => $this->deskripsi,
            'no_brankas' => $this->no_brankas,
            'no_rak' => $this->no_rak,
            'no_map' => $this->no_map,
            'no_dokumen' => $this->no_dokumen,
            'sub_kategori_id' => $this->sub_kategori_id,
            'akre_standar_id' => $this->akre_standar_id,
            'department_id' => $this->department_id,
            'sifat_arsip_id' => $this->sifat_arsip_id,
            'tahun_ajaran_id' => $this->tahun_ajaran_id,
            'semester_id' => $this->semester_id,
            'periode_wisuda_id' => $this->periode_wisuda_id,
            'tahun_terbit_id' => $this->tahun_terbit_id,
            'nama_staff_id' => $this->nama_staff_id,
            'dapat_diunduh' => $this->dapat_diunduh,
            'kategori_id' => $this->kategori->id,
            'file_path' => $path,
        ]);

        session()->flash('success', 'Arsip berhasil disimpan!');
        return redirect()->route('unggah-arsip.form', $this->slug);
    }
    
    public function render()
    {
        return view('livewire.form-unggah-arsip');
    }
}
