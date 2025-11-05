<?php

namespace App\Livewire;

use App\Models\NamaStaff;
use Livewire\Component;
use Livewire\WithPagination;

class TableDocStaff extends Component
{
     use WithPagination;
    public $preserveScroll = true;

    public function deleteStaff($id)
    {
        $staff = NamaStaff::with('arsips')->findOrFail($id);

        if ($staff->arsips()->exists()) 
        {
            session()->flash('warning', 'Staff '.$staff->name.' tidak dapat dihapus karena memiliki arsip.');
            return;
        }

        session()->flash('success', 'Staff '.$staff->name.' berhasil dihapus.');
        $staff->delete();
    }

    public function render()
    {
        $namaStaff = NamaStaff::latest()->paginate(10);
        return view('livewire.table-doc-staff', compact('namaStaff'));
    }
}
