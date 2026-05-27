<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Autoevaluacion extends Component
{
    public $quizData;

    // Constructor recibe los datos del cuestionario
    public function __construct($quizData)
    {
        $this->quizData = $quizData;
    }

    // Renderiza la vista Blade del componente
    public function render()
    {
        return view('components.autoevaluacion');
    }
}
