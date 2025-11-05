<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\SifatArsip as SifatArsipModel;

class SifatArsip extends Component
{
    public $sifat;

    protected $rules = [
        'sifat' => ['required', 'string', 'max:20', 'unique:sifat_arsips,sifat']
    ];

    protected $messages = [
        'sifat.required' => 'Sifat wajib diisi!',
        'sifat.unique'   => 'Sifat sudah ada!',
        'sifat.max'      => 'Sifat terlalu panjang!',
    ];

    public function store()
    {
        $this->validate();

        SifatArsipModel::create([
            'sifat' => $this->sifat
        ]);

        $this->reset('sifat');
        session()->flash('success', 'Sifat arsip berhasil ditambahkan.');
    }

    public function delete($id)
    {
        $data = SifatArsipModel::with('arsips')->findOrFail($id);

        // Cek apakah sifat arsip masih memiliki arsip
        if ($data->arsips()->exists()) {
            session()->flash('warning', 'Sifat arsip tidak dapat dihapus karena masih memiliki arsip.');
            return;
        }

        $data->delete();

        session()->flash('success', 'Sifat arsip berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.sifat-arsip', [
            'sifatArsip' => SifatArsipModel::latest()->get()
        ]);
    }
}
