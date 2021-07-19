<?php
 
namespace App\Modulos\Usuario\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use educando\usuario\Repository\ParametroDetalleRepository;
use educando\usuario\Repository\UsuarioInterface;
use educando\usuario\Requests\CrearUsuarioRequest;
use educando\usuario\Requests\ActualizarUsuarioRequest; 
use educando\usuario\Estado;
use App\Modulos\Configuracion\Configuracion;
use educando\usuario\User;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class UsuarioController extends Controller
{



    protected $usuarioRepository;
    protected $parametrosRepository;

    public function __construct(ParametroDetalleRepository $configuracion, UsuarioInterface $usuarioRepository ){
        $this->parametrosRepository=$configuracion;
        $this->usuarioRepository=$usuarioRepository;
    }  

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return redirect('/gestionar-usuarios'); 
    } 

    public function inicio(){
        $data = [
            'areas'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_AREAS),
            'tipoDocumentos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_TIPO_DOCUMENTO),
            'ciudades'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_CIUDAD),
            'generos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GENERO),
            'etnias'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_ETNIA),
            'eps'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_EPS),
        ]; 
        //dd($mensajes)     ;
        return view('material.sections.usuario.gestionar-usuarios',$data);         
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CrearUsuarioRequest $request) 
    { 
        $areaAcudiente = Configuracion::ACUDIENTE;
        $areaDocente = Configuracion::AREA_ACADEMICOPEDAGOGICO;

        $idUsuario=$this->usuarioRepository->crear($request);
        if($idUsuario!=-1){
            if ($request['i_fk_area'] == $areaAcudiente) {
                $idTipoPersona = Configuracion::TIPO_ACUDIENTE;
                $tipoPersona = $this->usuarioRepository->vincularTipoAcudiente($idUsuario, $idTipoPersona);
            }
            if ($request['i_fk_area'] == $areaDocente) {
                $idTipoPersona = Configuracion::TIPO_DOCENTE;
                $tipoPersona = $this->usuarioRepository->vincularTipoAcudiente($idUsuario, $idTipoPersona);
            }
            $mensajes= [
                'message'=>'El usuario ha sido creado con éxito con el código '.$idUsuario,
                'title'=>'Usuario Creado!',
                'type'=>'success'
            ];
        }else{
            $mensajes= [
                'message'=>'No se ha podido completar la creación del usuario',
                'title'=>'Operación fallida!',
                'type'=>'error'
            ];             
        } 
        return redirect('/gestionar-usuarios')->with($mensajes);

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $usuario = $this->usuarioRepository->obtenerUsuarioPorId($id); 
        $data = [ 
            
            'areas'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_AREAS),
            'tipoDocumentos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_TIPO_DOCUMENTO),
            'ciudades'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_CIUDAD),
            'generos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GENERO),
            'etnias'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_ETNIA),
            'eps'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_EPS),            
            'usuario'=> $usuario
        ]; 
        //dd($mensajes)     ;
        return view('material.sections.usuario.gestionar-usuarios',$data);            
        //$returnHTML="";        
        //$returnHTML = view('material.sections.usuario.form.edit',$data)->render(); 
        //return response()->json(array('success' => true, 'html'=>$returnHTML,'usuario'=>$usuario)); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ActualizarUsuarioRequest $request, $id) 
    {
        $resultado=$this->usuarioRepository->actualizar($request,$id);
        if($resultado){
            $mensajes= [
                'message'=>'Los datos del usuario ha sido modificado con éxito',
                'title'=>'Usuario Modificado!',
                'type'=>'success'
            ];
        }else{
            $mensajes= [
                'message'=>'No se ha podido completar la edición del usuario',
                'title'=>'Operación fallida!',
                'type'=>'error'
            ];            
        } 
        return redirect('/gestionar-usuarios')->with($mensajes); 
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function consultarUsuariosArea(Request $request){        
        $area=$request['i_fk_id_area']; 
        $u= $this->usuarioRepository->obtenerUsuariosPorArea($area);
        //dd($u);
        //return response()->json($c);  
        //$returnHTML ="";  
        $returnHTML = view('material.sections.usuario.tabla-usuarios')->with('usuarios', $u)->render();
        return response()->json(array('success' => true, 'html'=>$returnHTML,'usuarios'=>$u)); 
    }     

    public function resetPassword(Request $request){ 
        $mensaje=[]; 
        if($this->usuarioRepository->resetPassword($request['id'])){
            $mensaje=[
                'title'=>'Bien hecho',
                'message'=>'Se ha Reseteado la contraseña, ahora el usuario podrá ingresar con el documento',
                'type'=>'success'
            ];
        }
        else{
            $mensaje=[
                'title'=>'Algo ha salido mal',
                'message'=>'No ha sido posible resetear la contraseña',
                'type'=>'error'
            ];            
        }
        return response()->json($mensaje); 
    }  
    
    public function index_gestion()
    {
        $data = [
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'grupos'=>null,
            'estudiantes'=>null,
        ];

	    return view('material.sections.usuario.usuario-gestion',$data);
    } 

    public function obtener_tabla_usuarios_gestion(Request $request){
        
		$estudiante = User::with('tipoDocumento')->where('id',$request->idEstudiante)->first();
        
         return Datatables::of($estudiante)

            ->addColumn('tipoDocumento', function ($row) {
                return isset($estudiante->tipoDocumento->vc_parametro_detalle) ?$estudiante->tipoDocumento->vc_parametro_detalle : 'Sin tipo de documento';
            })
            ->addColumn('documento', function ($row) {
                return isset($row->i_cedula) ? $row->i_cedula : 'Sin numero de Documento';
            })
            ->addColumn('nombre', function ($row) {
                return isset($row->FullApellidos) ? $row->$row->FullApellidos : 'Sin nombre registrado';   
            })
            ->addColumn('nacimiento', function ($row) {
                return isset($row->dt_fecha_nacimiento) ? $row->modulo->dt_fecha_nacimiento : 'Sin fecha de nacimiento restrada';   
            }) 
            ->addColumn('email', function ($row) {
                return isset($row->email) ? $row->email : 'Sin email registrado';   
            })
            ->addColumn('accion', function ($row) {
                $acciones = '
                    <button class="btn green reset-password fa fa-key" data-id="' . $row->id . '"  data-toggle="tooltip" title="Resetear Contraseña"></button> 
                ';
                return $acciones;
            })->rawColumns(['accion'])->make(true);
        
    }

}
