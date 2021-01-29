<?php

namespace App\Modulos\Docente\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Modulos\Matricula\Repository\MatriculaInterface;
use App\Modulos\Matricula\Repository\MatriculaDatosInterface;
use App\Modulos\Modulo\Requests\UpdateModuloRequest;
use App\Modulos\Modulo\Requests\SaveModuloRequest;
use educando\usuario\Repository\ParametroDetalleRepository;
use educando\usuario\Repository\UsuarioInterface;
use App\Modulos\Usuario\User;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Parametrizable\ParametroDetalles;
use App\Modulos\Estado\Estado;

class DocenteController  extends Controller {

	protected $matriculaRepository;
    protected $matriculaDatosRepository;
    protected $usuarioRepository;
    protected $parametrosRepository;

    public function __construct(MatriculaInterface $matriculaRepository,MatriculaDatosInterface $matriculaDatosRepository, ParametroDetalleRepository $configuracion, UsuarioInterface $usuarioRepository ){
        $this->matriculaRepository=$matriculaRepository;
        $this->matriculaDatosRepository=$matriculaDatosRepository;
        $this->parametrosRepository=$configuracion;
        $this->usuarioRepository=$usuarioRepository;
    }  


	public function index()
    {

          $id =Auth::id();
          $grados = ParametroDetalles::with(['grupo.docentes' => function($query) use ($id) {
            $query->with('asignaturas')->where('i_fk_id_docente', $id);
          },'grupo.asignaturas'])->whereHas('grupo')->where('i_fk_id_parametro',Estado::CODIGO_GRADOS)->get();

        
        //$docente = User::with('grupos.grado')->find($id);
        $data = [];
    
        
       
        $data = [
            'grados'=>$grados,
        ];

        return view('material.sections.docente.index',$data);
    }

}
