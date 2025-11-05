<?php

namespace App\Livewire;

use App\Models\Fakultas;
use Livewire\Component;

class FakultasIndex extends Component
{
    public $nama;

    protected $rules = [
        'nama' => 'required|string|max:255',
    ];

    public function store()
    {
        $this->validate();

        Fakultas::create([
            'nama' => $this->nama,
        ]);

        $this->reset('nama');
        session()->flash('success', 'Fakultas berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $fakultas = Fakultas::with('arsipDepartements')->findOrFail($id);

        // Jika masih ada relasi program studi
        if ($fakultas->arsipDepartements()->exists()) {
            session()->flash('warning', 'Fakultas tidak dapat dihapus karena masih memiliki Program Studi.');
            return;
        }

        $fakultas->delete();
        session()->flash('success', 'Fakultas berhasil dihapus.');
    }
    
    public function render()
    {
        return view('livewire.fakultas-index', [
            'fakultas' => Fakultas::get(),
        ]);
    }
}
