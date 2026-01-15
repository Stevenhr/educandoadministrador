<?php

namespace App\Modulos\Concepto\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modulos\Concepto\Interfaces\ConceptosInterface;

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
        return view('material.sections.conceptos.index', compact('conceptos'));
    }

    public function store(Request $request)
    {
        return $this->conceptos->crear($request->all());
    }
}
