<?php

namespace App\Livewire;

use App\Models\AkreStandar;
use App\Models\Arsip;
use App\Models\ArsipDepartment;
use App\Models\Kategori;
use App\Models\Semester;
use App\Models\TahunAjaran;
use App\Models\TahunTerbit;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Database\QueryException;
use Exception;

class DaftarArsip extends Component
{
    use WithPagination;

    // Properties with URL query string persistence
    public $searchTerm = '';
    public $kategori_id = '';
    public $sub_kategori_id = '';
    public $akre_standar_id = '';
    public $department_id = '';
    public $semester_id = '';
    public $tahun_ajaran_id = '';
    public $tahun_terbit_id = '';
    public $perPage = 10;

    // Define which properties should be tracked in URL
    protected $queryString = [
        'searchTerm' => ['except' => '', 'as' => 'search'],
        'kategori_id' => ['except' => '', 'as' => 'kategori'],
        'sub_kategori_id' => ['except' => '', 'as' => 'sub_kategori'],
        'akre_standar_id' => ['except' => '', 'as' => 'akre_standar'],
        'department_id' => ['except' => '', 'as' => 'department'],
        'semester_id' => ['except' => '', 'as' => 'semester'],
        'tahun_ajaran_id' => ['except' => '', 'as' => 'tahun_ajaran'],
        'tahun_terbit_id' => ['except' => '', 'as' => 'tahun_terbit'],
        'page' => ['except' => 1]
    ];

    // Reset pagination when filters change
    public function updatedSearchTerm()
    {
        $this->resetPage();
    }

    public function updatedKategoriId()
    {
        $this->sub_kategori_id = ''; // Reset sub category when category changes
        $this->akre_standar_id = ''; // Reset akre standar when category changes
        $this->resetPage();
    }

    public function updatedSubKategoriId()
    {
        $this->resetPage();
    }

    public function updatedAkreStandardId()
    {
        $this->resetPage();
    }

    public function updatedDepartmentId()
    {
        $this->resetPage();
    }

    public function updatedSemesterId()
    {
        $this->resetPage();
    }

    public function updatedTahunAjaranId()
    {
        $this->resetPage();
    }

    public function updatedTahunTerbitId()
    {
        $this->resetPage();
    }

    // Method to clear all filters
    public function clearFilters()
    {
        $this->searchTerm = '';
        $this->kategori_id = '';
        $this->sub_kategori_id = '';
        $this->akre_standar_id = '';
        $this->department_id = '';
        $this->semester_id = '';
        $this->tahun_ajaran_id = '';
        $this->tahun_terbit_id = '';
        $this->resetPage();
    }

    // Load more for infinite scroll
    public function loadMore()
    {
        $this->perPage += 10;
    }

    public function render()
    {
        try {
            // Set execution time limit untuk mencegah timeout
            set_time_limit(30); // 30 detik maksimal
            
            $result = Arsip::with([
                'kategori',
                'subKategori',
                'tahunAjaran',
                'semester',
                'department',
                'sifatArsip',
                'periodeWisuda',
                'tahunTerbit',
                'namaStaff',
                'akreStandar'
            ])
                ->when($this->searchTerm, fn($q) => $q->where('nama', 'like', '%' . $this->searchTerm . '%'))
                ->when($this->kategori_id, fn($q) => $q->where('kategori_id', $this->kategori_id))
                ->when($this->sub_kategori_id, fn($q) => $q->where('sub_kategori_id', $this->sub_kategori_id))
                ->when($this->akre_standar_id, fn($q) => $q->where('akre_standar_id', $this->akre_standar_id))
                ->when($this->department_id, fn($q) => $q->where('department_id', $this->department_id))
                ->when($this->semester_id, fn($q) => $q->where('semester_id', $this->semester_id))
                ->when($this->tahun_ajaran_id, fn($q) => $q->where('tahun_ajaran_id', $this->tahun_ajaran_id))
                ->when($this->tahun_terbit_id, fn($q) => $q->where('tahun_terbit_id', $this->tahun_terbit_id))
                ->latest()
                ->paginate($this->perPage);

            // Get only categories that have archives
            $kategoris = Kategori::with(['subKategoris' => function ($query) {
                $query->whereHas('arsips');
            }])
                ->whereHas('arsips')
                ->get();

            // Get only departments that have archives
            $department = ArsipDepartment::with('fakultas')
                ->whereHas('arsips')
                ->get();

            // Get only semesters that have archives
            $semester = Semester::whereHas('arsips')->get();

            // Get only tahun ajaran that have archives
            $tahunAjaran = TahunAjaran::whereHas('arsips')->get();

            // Get only tahun terbit that have archives
            $tahunTerbit = TahunTerbit::whereHas('arsips')->get();

            // Get only akre standar that have archives
            $akreStandarList = AkreStandar::whereHas('arsips')
                ->orderBy('standar', 'asc')
                ->get();

            return view('livewire.daftar-arsip', [
                'result' => $result,
                'kategoris' => $kategoris,
                'department' => $department,
                'semester' => $semester,
                'tahunAjaran' => $tahunAjaran,
                'tahunTerbit' => $tahunTerbit,
                'akreStandarList' => $akreStandarList
            ]);
            
        } catch (QueryException $e) {
            // Handle database issues
            return view('livewire.daftar-arsip', [
                'result' => collect(),
                'kategoris' => collect(),
                'department' => collect(),
                'semester' => collect(),
                'tahunAjaran' => collect(),
                'tahunTerbit' => collect(),
                'akreStandarList' => collect(),
                'error' => 'Mohon maaf arsip sementara tidak bisa di tampilkan terjadi masalah pada database'
            ]);
        } catch (Exception $e) {
            // Handle execution time exceeded or other exceptions
            if (strpos($e->getMessage(), 'Maximum execution time') !== false) {
                return view('livewire.daftar-arsip', [
                    'result' => collect(),
                    'kategoris' => collect(),
                    'department' => collect(),
                    'semester' => collect(),
                    'tahunAjaran' => collect(),
                    'tahunTerbit' => collect(),
                    'akreStandarList' => collect(),
                    'error' => 'saat ini server sedang melambat'
                ]);
            }
            
            // Handle other exceptions
            return view('livewire.daftar-arsip', [
                'result' => collect(),
                'kategoris' => collect(),
                'department' => collect(),
                'semester' => collect(),
                'tahunAjaran' => collect(),
                'tahunTerbit' => collect(),
                'akreStandarList' => collect(),
                'error' => 'Terjadi kesalahan dalam menampilkan data'
            ]);
        }
    }
}
