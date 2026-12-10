<?php

namespace App\Http\Controllers;

use App\Services\ColombiaService;
use App\Services\TrmService;

class IntegracionesWebController extends Controller
{
    public function __invoke(ColombiaService $colombia, TrmService $trm)
    {
        return view('integraciones.index', ['departamentos' => $colombia->departamentos(), 'trm' => $trm->actual()]);
    }
}
