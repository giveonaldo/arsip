<?php

namespace App\Livewire;

use App\Models\SubKategori;
use Livewire\Component;
use Livewire\WithPagination;

class TableJenisDoc extends Component
{
    use WithPagination;
    public $preserveScroll = true;

    public function destroyJenisDoc($id)
    {
        $jenisDoc = SubKategori::findOrFail($id);

        // Cek apakah masih punya arsip
        if ($jenisDoc->arsips()->exists()) {
            session()->flash('error', 'Jenis dokumen tidak dapat dihapus karena masih memiliki arsip.');
            return;
        }

        $jenisDoc->delete();
        session()->flash('success', 'Jenis dokumen berhasil dihapus.');
    }
    
    public function render()
    {
        $subKategori = SubKategori::with('kategori')
            ->latest()
            ->paginate(10);
        return view('livewire.table-jenis-doc', compact('subKategori'));
    }
}
