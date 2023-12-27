<?php

namespace App\Modulos\Area\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ParametroRequest;
use App\Modulos\Parametro\Repository\ParametroInterface;
use educando\usuario\Repository\UsuarioInterface;
use educando\usuario;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Usuario\User;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Matricula\Repository\MatriculaInterface;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use Yajra\DataTables\DataTables;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Parametrizable\ParametroDetalles;
use Illuminate\Support\Facades\DB;
use App\Modulos\GruposAcademicos\Repository\GruposAcademicosInterface;
use PDF;
use Illuminate\Support\Carbon;
use App\Modulos\Area\Repository\AreaInterface;
use App\Modulos\Area\Area;
use App\Modulos\Estado\Estado;
use Illuminate\Support\Facades\Crypt;
use App\Modulos\Trabajo\Interfaces\TrabajoInterface;
use App\Modulos\Nota\Interfaces\NotaInterface;
use Illuminate\Support\Facades\Auth;
use  App\Modulos\Trabajo\Trabajo;
use  App\Modulos\Docente\Desarrollo;

class AreaController extends Controller
{
    protected $parametroRepository;
    protected $gruposAcademicosRepository;
    protected $areaRepository;
    protected $usuarioRepository;
    protected $trabajoRepository;
    protected $notaRepository;

    public function __construct(TrabajoInterface $trabajoRepository,NotaInterface $notaRepository, ParametroDetalleRepository $configuracion, UsuarioInterface $usuarioRepository, GruposAcademicosInterface $gruposAcademicosRepository, AreaInterface $areaRepository){
        $this->parametrosRepository=$configuracion;
        $this->areaRepository = $areaRepository;
        $this->gruposAcademicosRepository = $gruposAcademicosRepository;
        $this->usuarioRepository = $usuarioRepository;
        $this->trabajoRepository = $trabajoRepository;
        $this->notaRepository = $notaRepository;
    }

    public function index()
    {
        $id_usuario=auth()->user()->id;
        $areas = Area::get();

        $data = [
            'areas'=>$areas,
            'vigencia' => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'usuario'=>$id_usuario,
          
        ]; 
       
        $now=Carbon::now();
        return view("material.sections.area.index",$data);
    }

    public function crearArea(Request $request)
    {
        if ($this->areaRepository->crear($request->all())) {
            $mensajes = [
                'message'=>'Datos creados correctamente.',
                'title'=>'Éxito',
                'type'=>'success'
            ];

            return redirect('/areas')->with($mensajes);
        } else {
            $mensajes = [
                'message'=>'No se pudo completar tu solicitud.',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];


            return redirect('/areas')->with($mensajes)->withInput();
        }
    }

    public function create(){}

    public function edit($id){

        $area = $this->areaRepository->obtener($id);
        $areas = Area::get();
        $id_usuario=auth()->user()->id;

        $data = [
            'areas'=>$areas,
            'area'=>$area,
            'vigencia' => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'usuario'=>$id_usuario,
        ];

        return view("material.sections.area.index",$data);
    }

    public function update(Request $request, $id){

        if ($this->areaRepository->actualizar($request->all() , $id)) {
            $mensajes = [
                'message'=>'Datos actualizados correctamente.',
                'title'=>'¡Bien hecho!',
                'type'=>'success'
            ];
            return redirect('/areas')->with($mensajes);
        } else {
            $mensajes = [
                'message'=>'No se pudo completar tu solicitud.',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];
            return redirect('/areas')->with($mensajes)->withInput();
        }

    }

    public function destroy($id){
        
        if ($this->areaRepository->eliminar($id)) {
            $mensajes = [
                'message'=>'Exito en la operacion',
                'title'=>'Datos eliminados correctamente',
                'type'=>'success'
            ];

            return $mensajes;
            
        }else{
            $mensajes = [
                'message'=>'Ocurrio un problema al eliminar los datos ',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];
            return $mensajes;    
        }

    }

    public function show(Request $request){}


    public function obtener_tabla_areas(Request $request)
    {
        return $this->areaRepository->obtenerTablaAreas($request);
    }

    
 

     

              public function paginateCollection($collection, $perPage, $pageName = 'page', $fragment = null)
            {
                $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage($pageName);
                $currentPageItems = $collection->slice(($currentPage - 1) * $perPage, $perPage);
                parse_str(request()->getQueryString(), $query);
                unset($query[$pageName]);
                $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
                    $currentPageItems,
                    $collection->count(),
                    $perPage,
                    $currentPage,
                    [
                        'pageName' => $pageName,
                        'path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath(),
                        'query' => $query,
                        'fragment' => $fragment
                    ]
                );

                return $paginator;
            }
       public function obtenerAñoActual()
            {
                // Usa Carbon para obtener el año actual
                $añoActual = Carbon::now()->year;

                
            
                // Puedes devolver directamente el año o hacer algo más con él si es necesario
                return view ('material.sections.area.index')->with(compact('añoActual'));
            
            }
            
        
        }