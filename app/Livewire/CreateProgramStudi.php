<?php

namespace App\Livewire;

use App\Models\Fakultas;
use Livewire\Component;

class CreateProgramStudi extends Component
{
    public $fakultas;

    public function mount()
    {
        $this->fakultas = Fakultas::get();
    }

    public function render()
    {
        return view('livewire.create-program-studi');
    }
}
