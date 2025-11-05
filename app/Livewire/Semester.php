<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Semester as SemesterModel;

class Semester extends Component
{
    public $smt_nama;

    protected $rules = [
        'smt_nama' => ['required','string','max:20', 'unique:semesters,smt_nama']
    ];

    public function store()
    {
        $this->validate();

        SemesterModel::create([
            'smt_nama' => $this->smt_nama
        ]);

        $this->reset('smt_nama');
        session()->flash('success', 'Semester berhasil ditambahkan.');
    }

    public function delete($id)
    {
        $data = SemesterModel::with('arsips')->findOrFail($id);

        if ($data->arsips()->exists()) {
            session()->flash('warning', 'Semester tidak dapat dihapus karena masih memiliki arsip.');
            return;
        }

        $data->delete();
        session()->flash('success', 'Semester berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.semester', [
            'semester' => SemesterModel::orderBy('smt_nama', 'asc')->get(),
        ]);
    }
}
