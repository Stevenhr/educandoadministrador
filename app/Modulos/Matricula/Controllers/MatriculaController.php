<?php

namespace App\Modulos\Matricula\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Modulos\Matricula\Repository\MatriculaInterface;
use App\Modulos\Modulo\Requests\UpdateModuloRequest;
use App\Modulos\Modulo\Requests\SaveModuloRequest;
use educando\usuario\Repository\ParametroDetalleRepository;
use educando\usuario\Repository\UsuarioInterface;
use educando\usuario\Requests\ActualizarUsuarioRequest; 
use educando\usuario\Estado;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Usuario\User;
use App\Modulos\Configuracion\Configuracion;

class MatriculaController  extends Controller {

	protected $matriculaRepository;
    protected $usuarioRepository;
    protected $parametrosRepository;

    public function __construct(MatriculaInterface $matriculaRepository, ParametroDetalleRepository $configuracion, UsuarioInterface $usuarioRepository ){
        $this->matriculaRepository=$matriculaRepository;
        $this->parametrosRepository=$configuracion;
        $this->usuarioRepository=$usuarioRepository;
    }  


	public function inicio($cod_metricula)
    {
        $id =Auth::id();
        $data = [
            'matriculas'=>$this->matriculaRepository->obtenerMisMatriculas($id),
            'matricula'=>($cod_metricula>1)?$this->matriculaRepository->obtener($cod_metricula):null,
            'areas'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_AREAS),
            'tipoDocumentos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_TIPO_DOCUMENTO),
            'ciudades'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_CIUDAD),
            'generos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GENERO),
            'etnias'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_ETNIA),
            'eps'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_EPS),
            
        ];

        return view('material.sections.matricula.index',$data);
    }

    public function vincularMatricula()
    {   
        $usuarios = User::where('i_fk_area',Configuracion::ACUDIENTE)->get();
        
        $data =[
            'usuarios'=>$usuarios->pluck('full_name','id')->toArray(),
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADO),
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
        ];

        return view('material.sections.matricula.vincularMatricula',$data);
    }

    public function data()
    {
        return $this->matriculaRepository->dataTableVin();
    }

    public function actualizar(UpdateModuloRequest $request)
    {
       
    }

    public function crear(SaveModuloRequest $request)
    {
       
    }


    public function registroImg(Request $request)
    {
        $file = $request->file('photo');
        $extension = $file->getClientOriginalExtension();
        $nombre = $this->generateRandomString(20).".".$extension;
	        //$plan->vc_imagen=$nombre;
        \Storage::disk('perfilMatricula')->put($nombre,  \File::get($file));
            
        return response()->json(['success'=>true]); 
    }

    public function generateRandomString($length = 10) { 
	    return substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length); 
    } 
    
    public function crearVincularMatricula(Request $request)
    {
        if($request['i_pk_id']==0){
            if ($this->matriculaRepository->crearVinculacion($request->all()))
            {
                return response()->json([
                    'title'     => '¡Bien hecho!',
                    'message'   => 'Datos creados correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'title'     => 'Lo sentimos',
                    'message'   => 'No se pudo completar tu solicitud.',
                ], 422);
            }
        }else{
            //dd($request->all());
            if ($this->matriculaRepository->actualizarVinculacion($request->all(),$request['i_pk_id']))
            {
                return response()->json([
                    'title'     => '¡Bien hecho!',
                    'message'   => 'Datos actualizados correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'title'     => 'Lo sentimos',
                    'message'   => 'No se pudo completar tu solicitud.',
                ], 422);
            }
        }
    }

    public function obtenerVinculacion()
    {
        return $this->matriculaRepository->obtenerVinculacion(['usuario']); 
    }


}
