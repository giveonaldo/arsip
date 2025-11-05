<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CustomSelect extends Component
{
    public $name;
    public $label;
    public $options;
    public $optionLabel;
    /**
     * Create a new component instance.
     */
    public function __construct($name, $label, $options, $optionLabel = 'nama')
    {
        $this->name = $name;
        $this->label = $label;
        $this->options = $options;
        $this->optionLabel = $optionLabel;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.custom-select');
    }
}
