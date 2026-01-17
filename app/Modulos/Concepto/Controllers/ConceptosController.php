<?php

namespace App\Modulos\Concepto\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modulos\Concepto\Interfaces\ConceptosInterface;
use Yajra\DataTables\DataTables;

class ConceptosController extends Controller
{
    protected $conceptos;

    public function __construct(ConceptosInterface $conceptos)
    {
        $this->conceptos = $conceptos;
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

}
