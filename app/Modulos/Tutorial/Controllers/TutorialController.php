<?php

namespace App\Modulos\Tutorial\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use idartes\usuario\Repository\UsuarioInterface;
use App\Modulos\Estado\Estado;
use Validator;

class TutorialController extends Controller
{

    public function __construct()
    {
      
    }

    public function index()
    {   
        return view('material.sections.tutorial.index');
    }

    public function indexEstudiantil()
    {   
        return view('material.sections.tutorial.index_estudiantil');
    }

    public function indexAdmin()
    {   
        return view('material.sections.tutorial.index_admin');
    }

    public function indexAcudiente()
    {   
        return view('material.sections.tutorial.index_acudiente');
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
       
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {

    }

    public function update(Request $request, $id)
    {
        
    }

    public function destroy($id)
    {
        //
    }

    public function data()
    {
    }

   
   
}
