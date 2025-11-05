<?php

namespace App\Livewire;

use App\Models\AkreStandar as ModelsAkreStandar;
use App\Models\AkreSubStandar;
use Livewire\Component;
use Livewire\WithPagination;

class AkreStandar extends Component
{
    use WithPagination;

    public $preserveScroll = true;

    public function delete($id)
    {
        $standar = ModelsAkreStandar::findOrFail($id);

        // hapus sub-standar terkait
        $standar->subStandar()->delete();

        // hapus standar
        $standar->delete();

        session()->flash('success', 'Data berhasil dihapus.');
    }

    public function render()
    {
        $akreStandar = ModelsAkreStandar::with('arsips')->orderBy('standar', 'asc')->paginate(10);
        return view('livewire.akre-standar', compact('akreStandar'));
    }
}
