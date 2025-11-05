<?php

namespace App\Livewire;

use App\Models\AkreSubStandar;
use Livewire\Component;
use Livewire\WithPagination;

class SubAkreditasi extends Component
{
    use WithPagination;

    public $preserveScroll = true;

    public function deleteSubAkre($id)
    {
        $akreSubStandar = AkreSubStandar::findOrFail($id);

        if ($akreSubStandar->arsips()->exists()) {
            session()->flash('error', 'Sub Akre Standar tidak dapat dihapus karena masih memiliki arsip.');
            return;
        }

        $akreSubStandar->delete();
        session()->flash('success', 'Sub Akreditasi berhasil dihapus.');
    }

    public function render()
    {
        $akreSubStandar = AkreSubStandar::with('standar', 'arsips')->join('akre_standars', 'akre_sub_standars.akre_standar_id', '=', 'akre_standars.id')
            ->orderBy('akre_standars.standar', 'asc')
            ->select('akre_sub_standars.*') // pastikan select tabel utama
            ->paginate(10);
        return view('livewire.sub-akreditasi', compact('akreSubStandar'));
    }
}
