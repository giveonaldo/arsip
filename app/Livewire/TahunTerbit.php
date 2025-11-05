<?php

namespace App\Livewire;

use App\Models\TahunTerbit as ModelsTahunTerbit;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class TahunTerbit extends Component
{
    use WithPagination;

    public $tahun = '';

    public function storeTahunTerbit() 
    {
        $validated = $this->validate([
            'tahun' => [
                'required',
                'numeric',
                'digits:4',
                Rule::unique('tahun_terbits', 'tahun'), // Memastikan tahun belum ada di database
            ],
        ]);

        ModelsTahunTerbit::create($validated);
        session()->flash('success', 'Tahun terbit berhasil ditambahkan.');
        $this->reset('tahun');
        $this->resetPage();
    }

    public function deleteTahunTerbit($id)
    {
        // 1. Cari data berdasarkan ID yang dikirim
        $tahun = ModelsTahunTerbit::find($id);

        // 2. Jika data ditemukan, hapus data tersebut
        if ($tahun) {
            $tahun->delete();
            // 3. Buat notifikasi session untuk memberitahu user
            session()->flash('success', 'Tahun terbit berhasil dihapus.');
        } else {
            // Opsional: Beri pesan jika data tidak ditemukan
            session()->flash('error', 'Data tidak ditemukan.');
        }
    }
    
    public function render()
    {
        $tahunTerbit = ModelsTahunTerbit::latest('tahun')->paginate(5);
        return view('livewire.tahun-terbit', compact('tahunTerbit'));
    }
}
