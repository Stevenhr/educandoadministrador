<?php

namespace App\EducandoApi\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Modulos\ParametroDetalles\Repository\ParametroDetallesRepository;
use Illuminate\Support\Facades\Auth;
use App;
use App\Modulos\Nota\Interfaces\NotaInterface;
use App\Modulos\Nota\ConsolidadoNotaEspecifico;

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


    public function getConsolidadoNotaEspecifico (Request $request)
    {
        $request->validate([
            'vigencia' => 'required|string'
        ]);

        $grupo = $request->grupo;
        $vigencia = $request->vigencia;
        $periodo = $request->periodo;
        
        $limit = $request->input('limit', 1000); // default 1000 registros
        $offset = $request->input('offset', 0);

        $query = ConsolidadoNotaEspecifico::with(['estudiante', 'asignatura', 'periodo'])
            ->where('vc_year', $vigencia);

        if ($grupo) {
            $query->where('i_fk_id_grupo', $grupo);
        }

        if ($periodo) {
            $query->where('i_fk_id_periodo', $periodo);
        }

        // Paginación
        $consolidado = $query->offset($offset)->limit($limit)->get()->map(function ($row) {
            return [
                'estudiante_id'   => $row->i_fk_id_estudiante,
                'nombre_completo' => optional($row->estudiante)->FullApellidos,
                'identificacion_estudiante' => optional($row->estudiante)->i_cedula,
                'asignatura'      => optional($row->asignatura)->vc_nombre,
                'modulo'          => $row->vc_modulo,
                'ser'             => (float) $row->d_ser,
                'saber'           => (float) $row->d_saber,
                'saberh'          => (float) $row->d_saberh,
                'promedio'        => (float) $row->d_promedio_total,
                'periodo'         => optional($row->periodo)->vc_parametro_detalle,
                'updated_at'      => $row->updated_at ? $row->updated_at->toDateTimeString() : null, // aqui la fecha de actualizacion
            ];
        });

        return response()->json($consolidado);
    }


}
