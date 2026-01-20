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
use App\Modulos\Estado\Estado;

class ConceptosController extends Controller
{
    protected $conceptos;
    protected $parametroRepository;

    public function __construct(ConceptosInterface $conceptos, ParametroDetalleRepository $configuracion)
    {
        $this->conceptos = $conceptos; 
        $this->parametrosRepository = $configuracion;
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
        $items = $this->parametrosRepository->obtenerParametro(Estado::ITEMS);
        
        return view('material.sections.conceptos.configurar', compact(
            'concepto',
            'items'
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


    public function storeItem(Request $request, Concepto $concepto) {}
    public function updateItem(Request $request, ConceptoItem $item) {}
    public function destroyItem(ConceptoItem $item) {}

    public function storeValor(Request $request, Concepto $concepto) {}
    public function updateValor(Request $request, ConceptoValor $valor) {}
    public function destroyValor(ConceptoValor $valor) {}

}
