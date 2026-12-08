<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/** Plantilla general: <x-layout titulo="...">...</x-layout> */
class Layout extends Component
{
    public function __construct(public ?string $titulo = null) {}

    public function render(): View
    {
        return view('layouts.app');
    }
}
