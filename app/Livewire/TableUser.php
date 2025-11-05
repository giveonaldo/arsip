<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class TableUser extends Component
{
    use WithPagination;
    public $preserveScroll = true;

    public function deleteAdminUser($id)
    {
        $adminUser = User::findOrFail($id);
        session()->flash('success', 'Admin '.$adminUser->name.' telah dihapus.');
        $adminUser->delete();
    }
    public function render()
    {
        $adminUser = User::latest()->take(5)->get();
        return view('livewire.table-user', compact('adminUser'));
    }
}
