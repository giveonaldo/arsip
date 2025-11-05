<?php

namespace App\Livewire;

use App\Models\ArsipDepartment;
use Livewire\Component;

class ProgramStudiTable extends Component
{
    public $programStudi;

    public function mount()
    {
        $this->loadProgramStudi();
    }

    public function loadProgramStudi()
    {
        $this->programStudi = ArsipDepartment::with('fakultas')->get();
    }

    public function destroy($id)
    {
        $programStudi = ArsipDepartment::findOrFail($id);

        // Cek apakah masih ada arsip terkait
        if ($programStudi->arsips()->exists()) {
            session()->flash('warning', 'Program Studi tidak dapat dihapus karena masih memiliki arsip.');
            return;
        }

        $programStudi->delete();
        session()->flash('success', 'Program Studi berhasil dihapus.');

        // refresh data
        $this->loadProgramStudi();
    }
    
    public function render()
    {
        return view('livewire.program-studi-table');
    }
}
