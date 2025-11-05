<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class KategoriList extends Component
{
    public $items;
    public $basePath;

    public function __construct($items, $basePath = '/unggah-arsip')
    {
        $this->items = $items;
        $this->basePath = $basePath;
    }

    public function render()
    {
        return view('components.kategori-list');
    }
}
