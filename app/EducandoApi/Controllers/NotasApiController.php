<?php

namespace App\EducandoApi\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Modulos\ParametroDetalles\Repository\ParametroDetallesRepository;
use Illuminate\Support\Facades\Auth;
use App;
use App\Modulos\Nota\Interfaces\NotaInterface;


/**
 * @group  BogData
 *
 * APIs para el manejo de servios BogData
 */

class NotasApiController extends Controller
{


    protected $notaRepository;
    function __construct(NotaInterface $notaRepository){
        $this->notaRepository=$notaRepository;
    }

    function index()
    {
       
    }

    function create()
    {
    }

    function store(Request $request)
    {
    }

    function show($id)
    {
    }

    function edit($id)
    {
    }

    function update(Request $request, $id)
    {
    }

    function destroy($id)
    {
    }

    function getReporteNotasConsolidadoVigencia(Request $request, $vigencia)
    {
        return $this->notaRepository->getReporteNotasConsolidadoVigencia($vigencia);
    }


}
