<?php

namespace App\Modulos\Concepto\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modulos\Concepto\Interfaces\ConceptosInterface;
use Yajra\DataTables\DataTables;
use App\Modulos\Concepto\Concepto;
use App\Modulos\Concepto\ConceptoItem;
use App\Modulos\Concepto\ConceptoValor;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Parametro\Repository\ParametroRepository;
use App\Modulos\Estado\Estado;

class ConceptosController extends Controller
{
    protected $conceptos;
    protected $parametroRepository;

    public function __construct(ConceptosInterface $conceptos, ParametroDetalleRepository $configuracion, ParametroRepository $parametro)
    {
        $this->conceptos = $conceptos; 
        $this->parametrosRepository = $parametro;
        $this->parametrosDetallesRepository = $configuracion;
    }

    public function index()
    {
        $conceptos = $this->conceptos->listar();

        return view('material.sections.conceptos.index', [
            'conceptos' => $conceptos,
            'modo' => 'crear',
            'conceptoEditar' => null
        ]);
    }

    public function edit($id)
    {
        $concepto = $this->conceptos->obtenerPorId($id);

        return view('material.sections.conceptos.index', [
            'conceptos' => $this->conceptos->listar(),
            'modo' => 'editar',
            'conceptoEditar' => $concepto
        ]);
    }

    public function store(Request $request)
    {

        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string',
            'requiere_matricula' => 'required|boolean',
            'descripcion' => 'nullable|string'
        ]);

        $this->conceptos->crear($data);

        return redirect()
            ->route('conceptos.index')
            ->with('success', 'Concepto creado correctamente');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string',
            'requiere_matricula' => 'required|boolean',
            'descripcion' => 'nullable|string'
        ]);

        $this->conceptos->actualizar($id, $data);

        return redirect()
            ->route('conceptos.index')
            ->with('success', 'Concepto actualizado correctamente');
    }

    public function datatable(Request $request)
    {
        $query = $this->conceptos->listarQuery();

        return DataTables::of($query)
            ->addColumn('estado', function ($row) {
                return $row->activo
                    ? '<span class="label label-success">Activo</span>'
                    : '<span class="label label-danger">Inactivo</span>';
            })
            ->addColumn('acciones', function ($row) {
                return '
                    <a href="'.route('conceptos.configurar', $row->id).'" 
                    class="btn btn-xs btn-warning" title="Configurar">
                        <i class="fa fa-cogs"></i>
                    </a>
                    <a href="'.route('conceptos.edit', $row->id).'"
                    class="btn btn-xs btn-primary">
                    <i class="fa fa-edit"></i>
                    </a>
                    <button class="btn btn-xs btn-danger btn-eliminar" data-id="'.$row->id.'">
                    <i class="fa fa-trash"></i>
                    </button>
                ';
            })
            ->editColumn('requiere_matricula', function ($row) {
                return $row->requiere_matricula ? 'Sí' : 'No';
            })
            ->rawColumns(['estado', 'acciones'])
            ->make(true);
    }

    public function destroy($id)
    {
        try {
            $this->conceptos->eliminar($id);

            return response()->json([
                'message' => 'Concepto eliminado correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar el concepto'
            ], 500);
        }
    }

    public function configurar(Concepto $concepto)
    {
        
        $concepto = $concepto->load(['items', 'valores.item']);
        $parametros = $this->parametrosRepository->obtenerMultiples([
            'Tallas',
            'Meses',
            'Cursos'
        ]);
        
        return view('material.sections.conceptos.configurar', compact(
            'concepto',
            'parametros'
            ));
    }

    public function asignarItems(Request $request, $conceptoId)
    {
        $request->validate([
            'parametro_detalle_ids' => 'required|array'
        ]);

        $concepto = $this->conceptos->obtenerPorId($conceptoId);

        $concepto->items()->syncWithoutDetaching($request->parametro_detalle_ids);

        return response()->json(['ok' => true]);
    }

    public function getItemsParametro($tipo)
    {
        $items = $this->parametrosDetallesRepository->obtenerParametro($tipo);
        return response()->json($items);
    }

    public function guardarItems(Request $request, $conceptoId)
    {

        $request->validate([
            'parametro_detalle_ids' => 'required|array|min:1'
        ]);

        $concepto = Concepto::findOrFail($conceptoId);

        $concepto->items()->syncWithoutDetaching(
            $request->parametro_detalle_ids
        );

        return response()->json([
            'success' => true,
            'message' => 'Ítems asignados correctamente'
        ]);
    }

    public function listarItems($conceptoId)
    {
        $concepto = Concepto::with('items')->findOrFail($conceptoId);

        return response()->json($concepto->items);
    }

    public function eliminarItem($conceptoId, $itemId)
    {
        $concepto = Concepto::findOrFail($conceptoId);

        $concepto->items()->detach($itemId);

        return response()->json([
            'success' => true,
            'message' => 'Ítem eliminado correctamente'
        ]);
    }


}
