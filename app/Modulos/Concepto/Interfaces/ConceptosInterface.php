<?php

namespace  App\Modulos\Concepto\Interfaces;

interface ConceptosInterface
{
    public function listar(array $filtros = []);

    public function obtenerPorId(int $id);

    public function crear(array $data);

    public function actualizar(int $id, array $data);

    public function eliminar(int $id);

    public function obtenerPrecio(array $params);
}