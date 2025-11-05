<?php

namespace App\Livewire;

use App\Models\Kategori;
use Livewire\Component;

class KategoriList extends Component
{
    public $basePath = '/unggah-arsip';
    public function render()
    {
        return view('livewire.kategori-list', [
            'items' => Kategori::with('arsips')->get()
        ]);
    }
}
