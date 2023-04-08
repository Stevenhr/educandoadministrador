<?php

namespace App\EducandoApi\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Modulos\ParametroDetalles\Repository\ParametroDetallesRepository;
use Illuminate\Support\Facades\Auth;
use App;
use App\Modulos\Trabajo\Interfaces\TrabajoInterface;


/**
 * @group  BogData
 *
 * APIs para el manejo de servios BogData
 */

class TrabajoApiController extends Controller
{


    protected $trabajoRepository;
    function __construct(TrabajoInterface $trabajoRepository){
        $this->trabajoRepository=$trabajoRepository;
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

    function obtener_trabajos_vigencia(Request $request, $vigencia)
    {
        return $this->trabajoRepository->obtener_trabajos_vigencia($vigencia);
    }


}
