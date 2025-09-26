<?php
namespace App\View\Components;

use Illuminate\View\Component;

class InputField extends Component
{
    public $name;
    public $type;
    public $placeholder;

    public function __construct($name, $type = 'text', $placeholder = '', $value = '')
    {
        $this->name        = $name;
        $this->type        = $type;
        $this->placeholder = $placeholder;
    }

    public function render()
    {
        return view('components.input-field');
    }
}
