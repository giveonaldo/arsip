<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormInput extends Component
{
    /**
     * The label for the input field.
     *
     * @var string
     */
    public $label;

    /**
     * The Livewire model to bind the input to.
     *
     * @var string
     */
    public $name;

    /**
     * The placeholder text for the input field.
     *
     * @var string
     */
    public $placeholder;
    /**
     * Create a new component instance.
     */
    public function __construct(string $label, string $name, string $placeholder = '')
    {
        $this->label = $label;
        $this->name = $name;
        $this->placeholder = $placeholder;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form-input');
    }
}
