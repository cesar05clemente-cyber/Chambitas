<?php

namespace App\Modules\ServicesAndProposals\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProposalController extends Controller
{
    /**
     * Almacena una propuesta enviada por un chambeador a una solicitud.
     */
    public function store(Request $request)
    {
        // TODO: Guardar propuesta
    }

    /**
     * Acepta una propuesta (Acción del Cliente).
     */
    public function accept($id)
    {
        // TODO: Lógica para aceptar propuesta y crear contrato
    }

    /**
     * Rechaza una propuesta.
     */
    public function reject($id)
    {
        // TODO: Lógica para rechazar propuesta
    }
}
