<?php

namespace App\Livewire;

use App\Models\TahunAjaran as ModelsTahunAjaran;
use Livewire\Component;
use Livewire\WithPagination;

class TahunAjaran extends Component
{
    use WithPagination;
    public $preserveScroll = true;

    public $ta_nama; // input tahun ajaran

    protected $rules = [
        'ta_nama' => ['required', 'string', 'max:20', 'unique:tahun_ajarans,ta_nama']
    ];

    protected $messages = [
        'ta_nama.required' => 'Tahun ajaran wajib diisi!',
        'ta_nama.unique'   => 'Tahun ajaran sudah ada!',
        'ta_nama.max'      => 'Tahun ajaran terlalu panjang!',
    ];

    public function storeTahunAjaran()
    {
        $this->validate();

        ModelsTahunAjaran::create([
            'ta_nama' => $this->ta_nama
        ]);

        // reset input setelah berhasil
        $this->reset('ta_nama');

        session()->flash('success', 'Tahun ajaran berhasil ditambahkan');
    }

    public function deleteTahunAjaran($id)
    {
        $tahunAjaran = ModelsTahunAjaran::with('arsips')->findOrFail($id);

        if ($tahunAjaran->arsips()->exists()) 
        {
            session()->flash('warning', 'tahun ajaran tidak dapat dihapus karena memiliki arsip.');
            return;
        }

        $tahunAjaran->delete();

        session()->flash('success', 'Tahun ajaran berhasil dihapus.');
    }

    public function render()
    {
        $tahunAjaran = ModelsTahunAjaran::paginate(5);
        return view('livewire.tahun-ajaran', compact('tahunAjaran'));
    }
}
