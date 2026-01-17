<?php

namespace App\Modulos\Concepto\Repository;

use App\Modulos\Concepto\Interfaces\ConceptosInterface;
use App\Modulos\Concepto\Concepto;
use App\Modulos\Concepto\ConceptoValor;


class ConceptosRepository implements ConceptosInterface
{
	protected $concepto;

    public function __construct(Concepto $concepto)
    {
        $this->concepto = $concepto;
    }

    public function listar(array $filtros = [])
    {
        $query = $this->concepto->where('activo', true);

        if (!empty($filtros['tipo'])) {
            $query->where('tipo', $filtros['tipo']);
        }

        return $query->with('items')->get();
    }

    public function listarQuery(array $filtros = [])
    {
        $query = $this->concepto->where('activo', true);

        if (!empty($filtros['tipo'])) {
            $query->where('tipo', $filtros['tipo']);
        }

        return $query;
    }

    public function obtenerPorId(int $id)
    {
        return $this->concepto->with(['items', 'valores'])->findOrFail($id);
    }

    public function crear(array $data)
    {
        $data['codigo'] = $this->generarCodigo();
        return $this->concepto->create($data);
    }

    public function actualizar(int $id, array $data)
    {
        $concepto = $this->obtenerPorId($id);
        $concepto->update($data);

        return $concepto;
    }

    public function eliminar(int $id)
    {
        return $this->concepto->where('id', $id)->update(['activo' => false]);
    }

    /**
     * Obtiene el precio correcto del concepto
     */
    public function obtenerPrecio(array $params)
    {
        return ConceptoValor::where('concepto_id', $params['concepto_id'])
            ->where('anio', $params['anio'])
            ->when(isset($params['grado_id']), function ($q) use ($params) {
                $q->where('grado_id', $params['grado_id']);
            })
            ->when(isset($params['concepto_item_id']), function ($q) use ($params) {
                $q->where('concepto_item_id', $params['concepto_item_id']);
            })
            ->orderByDesc('id')
            ->first();
    }

    private function generarCodigo()
    {
        $ultimo = $this->concepto
            ->orderBy('id', 'desc')
            ->first();

        $siguiente = $ultimo ? $ultimo->id + 1 : 1;

        return 'CON-' . str_pad($siguiente, 4, '0', STR_PAD_LEFT);
    }

}
