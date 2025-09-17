<?php

namespace App\Modulos\Reporte\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modulos\Estado\Estado;
use Illuminate\Support\Facades\Auth;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Sabana\Interfaces\SabanaInterface;
use App\Modulos\GruposAcademicos\Repository\GruposAcademicosInterface;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use App\Modulos\Nota\Interfaces\NotaInterface;
use App\Modulos\Trabajo\Interfaces\TrabajoInterface;
use Maatwebsite\Excel\Facades\Excel;
use App\Modulos\Usuario\User;
use educando\usuario\ParametroDetalles;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Modulos\Asignatura\Asignatura;
use App\Modulos\Parametro\Repository\ParametroRepository;
use App\Modulos\Nota\ConsolidadoNotas;
use educando\usuario\Repository\UsuarioInterface;
use App\Modulos\Logro\Logro;
use Yajra\DataTables\DataTables;

class ReporteController extends Controller
{

	protected $parametrosRepository;
    protected $gruposAcademicosRepository;
    protected $notaRepository;
    protected $trabajoRepository;
    protected $parametroRepository;
    protected $usuarioRepository;

    public function __construct(ParametroRepository $configuracion, ParametroDetalleRepository $configuracionRepor, SabanaInterface $sabanaRepository, GruposAcademicosInterface $gruposAcademicosRepository, NotaInterface $notaRepository, TrabajoInterface $trabajoRepository, UsuarioInterface $usuarioRepository){
        $this->parametrosRepository=$configuracionRepor;
        $this->sabanaRepository=$sabanaRepository;
        $this->gruposAcademicosRepository = $gruposAcademicosRepository;
        $this->notaRepository = $notaRepository;
        $this->trabajoRepository = $trabajoRepository;
        $this->parametroRepository=$configuracion;
        $this->usuarioRepository=$usuarioRepository;
    }   

    


    public function index()
	{
        $data = [
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
        ];
	    return view('material.sections.reportes.notas.index',$data);
	}

	public function data()
    {
        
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
    public function store(Request $request)
    {
    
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


   public function inicio_reporte_planillaCalificaciones(){
       $data = [
            'years'    =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'grados'   =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'periodos' =>  $this->parametrosRepository->obtenerParametro(Configuracion::PERIODO),
            'modulos'  =>  $this->parametrosRepository->obtenerParametro(Estado::MODULOS),
            
        ]; 

        

        return view('material.sections.reportes.notas.reporte_planilla_calificaciones', $data);
    }

    public function inicio_reporte_docenteVigencia(){
       $data = [
            'years'    =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'docentes' =>null
        ]; 
        return view('material.sections.reportes.reporte-docente-vigencia', $data);
    }

    public function retornar_docentes_vigencia(Request $request){
        $asignaturas =collect([]);
        $grupos_with_docente =GrupoAcademico::where('vc_year' , $request['vigencia'])->with('docentes')->get();
        
        $arrayGruposVigencia = $grupos_with_docente->pluck('i_fk_grado')->toArray();

        foreach ($grupos_with_docente as $key => $grupo) {
           $asignaturasTemP =DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_grupo' , $grupo->i_pk_id)->where('deleted_at' , null)->get();
           foreach ($asignaturasTemP as $key => $asignaturaTemp) {
              $asignaturas->push($asignaturaTemp);
           }
        }
        
        $docentes = collect([]);
        foreach ($asignaturas as $key => $asignatura) {
            $docente = User::where('id' , $asignatura->i_fk_id_docente)->with('asignaturas')->first();
            $docentes->push($docente);
        }

        $listadocentes = $docentes->unique();

        foreach ($listadocentes as $key => $docente) {
            $asignaturasDocente =DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente' , $docente->id)->where('deleted_at' , null)->get();
            foreach ($asignaturasDocente as $key => $asignatura) {
                $grupo= GrupoAcademico::where('i_pk_id' ,$asignatura->i_fk_id_grupo)->with('grado')->first();
                $asignaturaDatos =Asignatura::where('i_pk_id' , $asignatura->i_fk_id_asignatura)->first();
                $asignatura->grupo =$grupo;
                $asignatura->Datos =$asignaturaDatos;

            }

            $docente->asignaturas = $asignaturasDocente;
            
        }
    
        if($listadocentes->count()){
            Session::flash('message', 'Resultados cargados');
            Session::flash('title', 'Docentes cargados con exito ');
            Session::flash('type', 'success');

        }else{
             Session::flash('message', 'Sin resultados');
            Session::flash('title', 'No existen docentes para la vigencia indicada');
            Session::flash('type', 'info');
        }


        $data = [
            'years'    =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'docentes' => $listadocentes->sortBy('vc_primer_apellido'),
            'grupoVigencia' => $arrayGruposVigencia,
        ]; 
        return view('material.sections.reportes.reporte-docente-vigencia', $data);


    }



   public function exportar_planilla_calificaciones(Request $request)
    {
        

        $datos=$this->obtener_datos_reporte($request);

        if($datos != null){
            Excel::create('Planilla Grupo '.$datos[0]["grupo"], function($file) use ($datos, $request) {
          
               foreach ($datos as $key => $data) {

                    if(strlen($data["asignatura"]) > 30){
                        // Entonces corta la cadena y ponle el sufijo
                        $data["asignatura"]  = substr($data["asignatura"], 0, 20);
                    }

                  $file->sheet($data["asignatura"], function ($sheet) use ($data,$request) {

                    $this->diseño_plantilla_calificaciones($sheet , $data);
                    $this->llenar_planilla($sheet, $data, $request['vigencia'] );


                   });
                  
               }
               

          })->export('xlsx');

          }else{

             Session::flash('message', 'Sin resultados');
             Session::flash('title', 'No se encontraron asignaturas asociadas al grupo indicado');
             Session::flash('type', 'info');
               $data = [
                  'years'    =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
                  'grados'   =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
                  'periodos' =>  $this->parametrosRepository->obtenerParametro(Configuracion::PERIODO),
                  'modulos'  =>  $this->parametrosRepository->obtenerParametro(Estado::MODULOS),
            
               ]; 

            return view('material.sections.reportes.notas.reporte_planilla_calificaciones', $data);
          }
        

    }


    public function obtener_datos_reporte($request){
        
        $grupo = $this->gruposAcademicosRepository->obtenerGrupoAsignatura($request['grupo']);
        $datos_reporte = [];
        
       if($grupo->asignaturas->where('i_vigencia',$request['vigencia'])->count()){
        
        foreach ($grupo->asignaturas->where('i_vigencia',$request['vigencia'])->where('i_pk_id',$request['asignatura'])  as $key => $asignatura) {
            $datos_reporte[] = [
                'grupo'=>$grupo->vc_grupo,
                'idgrupo'=>$grupo->i_pk_id,
                'asignatura'=>$asignatura->vc_nombre,
                'idasignatura'=>$asignatura->i_pk_id,
                'docente'=>User::find($asignatura->pivot->i_fk_id_docente , ['id', 'name', 'vc_segundo_nombre' , 'vc_primer_apellido', 'vc_segundo_apellido']),
                'iddocente'=>$asignatura->pivot->i_fk_id_docente,
                'modulos'=>ParametroDetalles::where('i_fk_id_padre',$request['periodo'])->get(['i_pk_id',
                    'vc_parametro_detalle'])->sortBy('i_pk_id'),

                'trabajos'=>$this->obtener_trabajos($grupo->i_pk_id , $asignatura->i_pk_id, $request['modulos']),
                'periodo'=>ParametroDetalles::where('i_pk_id',$request['periodo'])->first(['i_pk_id',
                    'vc_parametro_detalle']),
                'grado'=>ParametroDetalles::where('i_pk_id',$request['grado'])->first(['i_pk_id',
                    'vc_parametro_detalle'])
            ];
        }

       }else{
        $datos_reporte = null;
       }
        
        
        return $datos_reporte;

    }

     public function obtener_trabajos($grupo , $asignatura, $modulosRecibidos){
                
            $trabajos =  $this->trabajoRepository->obtenerPorGrupoAsignatura($grupo,$asignatura,['notas']);
            $modulos= collect([]);
            foreach ($modulosRecibidos as $key => $modulo) {
               $moduloTemp=ParametroDetalles::find($modulo , ['i_pk_id' , 'vc_parametro_detalle']);
               $moduloTemp->trabajos =$trabajos->where('i_fk_id_modulo',$modulo);
               $modulos->push($moduloTemp);
            }
            return $modulos->sortBy('i_pk_id') ;
     }

     public function obtenerModulosPeriodo(Request $request, $id)
    {

      $modulos =ParametroDetalles::where('i_fk_id_padre',$id)->get(['i_pk_id' ,
       'vc_parametro_detalle']);
        return response()->json([
            'modulos' => $modulos
        ]);
    }



     public function llenar_planilla($sheet, $data, $vigencia){
             $sheet->cell('I4', function($cell) use ($data){
              $cell->setValue($data["periodo"]->vc_parametro_detalle);                
             });

            $sheet->cell('AG3', function($cell) use ($data){
              $cell->setValue($data["asignatura"]);                
             });

            $sheet->cell('AH4', function($cell) use ($data){
              $cell->setValue($data["grado"]->vc_parametro_detalle);                
             });
            $sheet->cell('AL4', function($cell) use ($data){
              $cell->setValue($data["grupo"]);                
             });
            $sheet->cell('Q4', function($cell) use ($data){
              $nombreDocente=trim($data["docente"]->name).' '.trim($data["docente"]->vc_segundo_nombre).' '.
              trim($data["docente"]->vc_primer_apellido).' '.trim($data["docente"]->vc_segundo_apellido) ;
              $cell->setValue($nombreDocente);                
             });


            $estudiantesGrupo =GrupoAcademico::where('vc_year',$vigencia)->with(
                [
                    'usuarios' => function($query) {
                        $query->select('id', 'name', 'vc_segundo_nombre' , 'vc_primer_apellido', 'vc_segundo_apellido');
                    }
                ]
                )->find($data['idgrupo']);

            $row =8;
             

            foreach ($estudiantesGrupo->usuarios->sortBy('vc_primer_apellido') as $key => $estudiante) {
                $sheet->cell('C'.$row, function($cell) use ($estudiante){
                   $nombreEstudiante=
                  trim($estudiante->vc_primer_apellido).' '.trim($estudiante->vc_segundo_apellido).
                  ' '.trim($estudiante->name).' '.trim($estudiante->vc_segundo_nombre) ;
                
                  $cell->setValue($nombreEstudiante);                 
                 
                 });

                    $promedioModulo1= 0.0;
                    $contadorPromedio1=0;
                    $promedioModulo2 =0.0;
                    $contadorPromedio2=0;
                    $promedioModulo3 = 0.0;
                    $contadorPromedio3=0;
                    $promedioTotal =0.0;
                    $contador =0;

                foreach ($data['modulos'] as $key => $moduloPeriodo) {
                if($contador == 0){
                        $trabajosModulo1 =[];
                        foreach ($data['trabajos'] as $key => $modulo) {
                          if($modulo->i_pk_id == $moduloPeriodo->i_pk_id){
                            foreach ($modulo->trabajos as $key => $trabajo) {

                            array_push($trabajosModulo1, $trabajo);
                            
                            }
                          }
                        }
                        
                        foreach ($trabajosModulo1 as $key => $trabajo) {

                            
                            switch ($key) {
                                case 0:
                                  $promedioModulo1 =$promedioModulo1 + $this->llenar_notas_trabajos($sheet,'D',$trabajo,$row, $estudiante);
                                  $contadorPromedio1=$contadorPromedio1+1;
                                    break;

                                case 1:
                                    $promedioModulo1 =$promedioModulo1 + $this->llenar_notas_trabajos($sheet,'E',$trabajo,$row,  $estudiante);
                                    $contadorPromedio1=$contadorPromedio1+1;
                                    break;
                                case 2:
                                    $promedioModulo1 =$promedioModulo1 +$this->llenar_notas_trabajos($sheet,'F',$trabajo,$row,  $estudiante);
                                    $contadorPromedio1=$contadorPromedio1+1;
                                    break;
                                case 3:
                                    $promedioModulo1 =$promedioModulo1 + $this->llenar_notas_trabajos($sheet,'G',$trabajo,$row,  $estudiante);
                                    $contadorPromedio1=$contadorPromedio1+1;
                                    break;
                                case 4:
                                    $promedioModulo1 =$promedioModulo1 + $this->llenar_notas_trabajos($sheet,'H',$trabajo,$row, $estudiante);
                                    $contadorPromedio1=$contadorPromedio1+1;
                                    break;
                                case 5:
                                    $promedioModulo1 =$promedioModulo1 +$this->llenar_notas_trabajos($sheet,'I',$trabajo,$row,  $estudiante);
                                    $contadorPromedio1=$contadorPromedio1+1;
                                    break;
                                case 6:
                                    $promedioModulo1 =$promedioModulo1 +$this->llenar_notas_trabajos($sheet,'J',$trabajo,$row, $estudiante);
                                    $contadorPromedio1=$contadorPromedio1+1;
                                    break;
                                case 7:
                                   $promedioModulo1 =$promedioModulo1 + $this->llenar_notas_trabajos($sheet,'K',$trabajo,$row, $estudiante);
                                   $contadorPromedio1=$contadorPromedio1+1;
                                    break;
                                case 8:
                                    $promedioModulo1 =$promedioModulo1 +$this->llenar_notas_trabajos($sheet,'L',$trabajo,$row, $estudiante);
                                    $contadorPromedio1=$contadorPromedio1+1;
                                    break;
                                case 9:
                                   $promedioModulo1 =$promedioModulo1 + $this->llenar_notas_trabajos($sheet,'M',$trabajo,$row,  $estudiante);
                                   $contadorPromedio1=$contadorPromedio1+1;
                                    break;
                                
                                default:
                                    # code...
                                    break;
                            }

                            
                        }

                    }
                    if ($contador  ==1) {
                       $trabajosModulo2 =[];
                         foreach ($data['trabajos'] as $key => $modulo) {
                          if($modulo->i_pk_id == $moduloPeriodo->i_pk_id){
                            foreach ($modulo->trabajos as $key => $trabajo) {

                            array_push($trabajosModulo2, $trabajo);
                            
                            }
                          }
                        }

                        foreach ($trabajosModulo2 as $key => $trabajo) {

                            
                            switch ($key) {
                                case 0:
                                   $promedioModulo2 =$promedioModulo2 +$this->llenar_notas_trabajos($sheet,'O',$trabajo,$row, $estudiante);
                                   $contadorPromedio2=$contadorPromedio2+1;
                                    break;

                                case 1:
                                    $promedioModulo2 =$promedioModulo2 +$this->llenar_notas_trabajos($sheet,'P',$trabajo,$row, $estudiante);
                                    $contadorPromedio2=$contadorPromedio2+1;
                                    break;
                                case 2:
                                    $promedioModulo2 =$promedioModulo2 +$this->llenar_notas_trabajos($sheet,'Q',$trabajo,$row,  $estudiante);
                                    $contadorPromedio2=$contadorPromedio2+1;
                                    break;
                                case 3:
                                    $promedioModulo2 =$promedioModulo2 + $this->llenar_notas_trabajos($sheet,'R',$trabajo,$row,  $estudiante);
                                    $contadorPromedio2=$contadorPromedio2+1;
                                    break;
                                case 4:
                                    $promedioModulo2 =$promedioModulo2 +$this->llenar_notas_trabajos($sheet,'S',$trabajo,$row, $estudiante);
                                    $contadorPromedio2=$contadorPromedio2+1;
                                    break;
                                case 5:
                                    $promedioModulo2 =$promedioModulo2 +$this->llenar_notas_trabajos($sheet,'T',$trabajo,$row, $estudiante);
                                    $contadorPromedio2=$contadorPromedio2+1;
                                    break;
                                case 6:
                                    $promedioModulo2 =$promedioModulo2 +$this->llenar_notas_trabajos($sheet,'U',$trabajo,$row,  $estudiante);
                                    $contadorPromedio2=$contadorPromedio2+1;
                                    break;
                                case 7:
                                   $promedioModulo2 =$promedioModulo2 +$this->llenar_notas_trabajos($sheet,'V',$trabajo,$row, $estudiante);
                                   $contadorPromedio2=$contadorPromedio2+1;
                                    break;
                                case 8:
                                    $promedioModulo2 =$promedioModulo2 +$this->llenar_notas_trabajos($sheet,'W',$trabajo,$row,  $estudiante);
                                    $contadorPromedio2=$contadorPromedio2+1;
                                    break;
                                case 9:
                                    $promedioModulo2 =$promedioModulo2 +$this->llenar_notas_trabajos($sheet,'X',$trabajo,$row,$estudiante);
                                    $contadorPromedio2=$contadorPromedio2+1;
                                    break;
                                
                                default:
                                    # code...
                                    break;
                            }

                            
                        }
                    }

                    if ($contador  == 2) {
                        $trabajosModulo3 =[];
                        foreach ($data['trabajos'] as $key => $modulo) {
                          if($modulo->i_pk_id == $moduloPeriodo->i_pk_id){
                             foreach ($modulo->trabajos as $key => $trabajo) {

                                array_push($trabajosModulo3, $trabajo);
                            
                             }
                          }
                        }
                       

                        foreach ($trabajosModulo3 as $key => $trabajo) {

                            
                            switch ($key) {
                                case 0:
                                   $promedioModulo3 =$promedioModulo3 +$this->llenar_notas_trabajos($sheet,'Z',$trabajo,$row,  $estudiante);
                                   $contadorPromedio3=$contadorPromedio3+1;
                                    break;

                                case 1:
                                    $promedioModulo3 =$promedioModulo3 +$this->llenar_notas_trabajos($sheet,'AA',$trabajo,$row,  $estudiante);
                                    $contadorPromedio3=$contadorPromedio3+1;
                                    break;
                                case 2:
                                    $promedioModulo3 =$promedioModulo3 +$this->llenar_notas_trabajos($sheet,'AB',$trabajo,$row,  $estudiante);
                                    $contadorPromedio3=$contadorPromedio3+1;
                                    break;
                                case 3:
                                     $promedioModulo3 =$promedioModulo3 +$this->llenar_notas_trabajos($sheet,'AC',$trabajo,$row, $estudiante);
                                     $contadorPromedio3=$contadorPromedio3+1;
                                    break;
                                case 4:
                                    $promedioModulo3 =$promedioModulo3 +$this->llenar_notas_trabajos($sheet,'AD',$trabajo,$row, $estudiante);
                                    $contadorPromedio3=$contadorPromedio3+1;
                                    break;
                                case 5:
                                    $promedioModulo3 =$promedioModulo3 +$this->llenar_notas_trabajos($sheet,'AE',$trabajo,$row, $estudiante);
                                    $contadorPromedio3=$contadorPromedio3+1;
                                    break;
                                case 6:
                                    $promedioModulo3 =$promedioModulo3 +$this->llenar_notas_trabajos($sheet,'AF',$trabajo,$row, $estudiante);
                                    $contadorPromedio3=$contadorPromedio3+1;
                                    break;
                                case 7:
                                   $promedioModulo3 =$promedioModulo3 +$this->llenar_notas_trabajos($sheet,'AG',$trabajo,$row,$estudiante);
                                   $contadorPromedio3=$contadorPromedio3+1;
                                    break;
                                case 8:
                                    $promedioModulo3 =$promedioModulo3 +$this->llenar_notas_trabajos($sheet,'AH',$trabajo,$row, $estudiante);
                                    $contadorPromedio3=$contadorPromedio3+1;
                                    break;
                                case 9:
                                    $promedioModulo3 =$promedioModulo3 +$this->llenar_notas_trabajos($sheet,'AI',$trabajo,$row, $estudiante);
                                    $contadorPromedio3=$contadorPromedio3+1;
                                    break;
                                
                                default:
                                    # code...
                                    break;
                            }

                            
                        }
                    }

                    $contador =$contador+1;


                }
               
            
            $sheet->cell('N'.$row, function($cell) use ($promedioModulo1 ,$contadorPromedio1 ){
                  $promedioTemp =0;
                  if($promedioModulo1!=0 && $contadorPromedio1!=0 ){
                     $cell->setValue($promedioModulo1/$contadorPromedio1);
                  }else{
                     $cell->setValue(0); 
                  }
                                 
                 
                 });

            $sheet->cell('Y'.$row, function($cell) use ($promedioModulo2 ,$contadorPromedio2 ){
                    if($promedioModulo2!=0 && $contadorPromedio2!=0 ){
                        $cell->setValue($promedioModulo2/$contadorPromedio2);
                        $promedioModulo2 =$promedioModulo2/$contadorPromedio2;
                    }else{
                      $cell->setValue(0);   
                    }
                                   
                 
                 });
            $sheet->cell('AJ'.$row, function($cell) use ($promedioModulo3 ,$contadorPromedio3 ){
                    if($promedioModulo3!=0 && $contadorPromedio3!=0 ){
                        $cell->setValue($promedioModulo3/$contadorPromedio3); 
                        $promedioModulo3 =$promedioModulo3/$contadorPromedio3;
                    }else{
                      $cell->setValue(0);   
                    }
                                  
                 
                 });
            $sheet->cell('AK'.$row, function($cell) use ($promedioModulo1 , $contadorPromedio1 ,$promedioModulo2 , $contadorPromedio2,$promedioModulo3 ,$contadorPromedio3 ){
             
                 $suma =$this->validacionPromedios($promedioModulo1 ,$contadorPromedio1)+
                 $this->validacionPromedios($promedioModulo2 ,$contadorPromedio2)+
                 $this->validacionPromedios($promedioModulo3 ,$contadorPromedio3);

                 $operacion = $suma / 3;
                  $cell->setValue($operacion);                 
                 
                 });
            $row++;

            }

     }

     public function validacionPromedios($promedio , $contador ){
                $promedioTemp=0;
                if($promedio!=0 && $contador!=0 ){
                        $promedioTemp =$promedio/$contador;
                    }
            
           return $promedioTemp;
     }

     public function llenar_notas_trabajos($sheet , $celda , $trabajo , $row  ,$estudiante){

                    $notaParaPromedio = 0.0;
                    $sheet->cell($celda.'7', function($cell) use ($trabajo){
                        $cell->setValue($trabajo->i_pk_id);                
                     });
                     
                    $sheet->cell($celda.'6', function($cell) use ($trabajo){
                        $tipo = ParametroDetalles::where('i_pk_id',$trabajo->i_fk_id_tipo)->first(['i_pk_id', 'vc_parametro_detalle' , 'vc_codigo_interno']);
                        $cell->setValue( ($tipo != null) ? $tipo->vc_parametro_detalle :''  );  
                     });

                     $nota = $this->notaRepository->get_nota($trabajo->i_pk_id,$estudiante->id);

                            if($nota){
                               if($nota->i_calificacion != null && $nota->i_calificacion != 0 && $nota->i_calificacion != ''){
                                    $sheet->cell($celda.$row, function($cell) use ($nota){
                                     $cell->setValue($nota->i_calificacion);              
                                    });
                                    $notaParaPromedio = $nota->i_calificacion;
                                 }else{
                                    $sheet->cell($celda.$row, function($cell) use ($nota){
                                    $cell->setFontColor('#DE1714');
                                     $cell->setValue('null');              
                                  });

                                    $notaParaPromedio = 2.0;
                                 }

                            }else{
                             
                                $sheet->cell($celda.$row, function($cell) use ($nota){
                                    $cell->setFontColor('#DE1714');
                                     $cell->setValue('null');              
                                  });
                                $notaParaPromedio = 2.0;
                            }


                            return $notaParaPromedio;
            
     }
     public function diseño_plantilla_calificaciones($sheet , $data){
                    $sheet->setWidth(array(
                        'A'     =>  3 ,
                        'B'     =>  5 ,
                        'C'     => 40 ,
                        'D'     =>  5 ,
                        'E'     =>  5 ,
                        'F'     =>  5 ,
                        'G'     =>  5 ,
                        'H'     =>  5 ,
                        'I'     =>  5 ,
                        'J'     =>  5 ,
                        'K'     =>  5 ,
                        'L'     =>  5 ,
                        'M'     =>  5 ,
                        'N'     =>  5 ,
                        'O'     =>  5 ,
                        'P'     =>  5 ,
                        'Q'     =>  5 ,
                        'R'     =>  5 ,
                        'S'     =>  5 ,
                        'T'     =>  5 ,
                        'U'     =>  5 ,
                        'V'     =>  5 ,
                        'W'     =>  5 ,
                        'X'     =>  5 ,
                        'Y'     =>  5 ,
                        'Z'     =>  5 ,
                        'AA'     =>  5 ,
                        'AB'     =>  5 ,
                        'AC'     =>  5 ,
                        'AD'     =>  5 ,
                        'AE'     =>  5 ,
                        'AF'     =>  5 ,
                        'AG'     =>  5 ,
                        'AH'     =>  5 ,
                        'AI'     =>  5 ,
                        'AJ'     =>  5 ,
                        'AK'     =>  5 ,
                        'AL'     =>  8 ,
                    ));

                    $sheet->setHeight(array(
                            1     =>  10,
                            3     =>  40
                    ));
                   //Set all borders (top, right, bottom, left)
                        
                       $sheet->mergeCells('B2:C3');
                       $sheet->mergeCells('B4:C4');
                       $sheet->mergeCells('D2:AF3');
                       $sheet->mergeCells('AG2:AL2');
                       $sheet->mergeCells('AG3:AL3');
                       $sheet->mergeCells('Q4:AF4');
                       $sheet->mergeCells('C5:C7');
                       $sheet->mergeCells('D4:H4');
                       $sheet->mergeCells('I4:K4');
                       $sheet->mergeCells('L4:P4');
                       $sheet->mergeCells('AH4:AJ4');
                       $sheet->mergeCells('L4:P4');
                       $sheet->mergeCells('B5:B7');
                      $sheet->mergeCells('D5:M5');
                       $sheet->mergeCells('O5:X5');
                       $sheet->mergeCells('Z5:AI5');


                 for ($i=2; $i <43 ; $i++) { 
                        $sheet->cell('B'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 5){
                                $cell->setValue('N°');
                             }
                              if($i == 4){
                                $cell->setValue('Colegio Finlandes Juan Pablo II');
                             }

                             if($i>7){
                                $cell->setValue($i-7);
                             }
                             
                         });
                        $sheet->cell('C'.$i, function($cell) use ($i){
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 5){
                                $cell->setValue('Lista de Estudiantes');
                             }
                             
                         });

                         $sheet->cell('D'.$i, function($cell) use ($i , $data) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 5){
                              
                                $nombreModulo='Modulo 1';

                                $contador = 0; 
                               foreach ($data['modulos'] as $key => $modulo) {
                                   if($contador === 0){
                                    $nombreModulo =$modulo->vc_parametro_detalle;
                                   }
                                  $contador=$contador+1;
                                  
                                }

                                
                                $cell->setValue($nombreModulo);
                                $cell->setBackground('#FFC977');
                             }
                             if($i == 6){
                                $cell->setBackground('#FFC977');
                             }
                             if($i == 7){
                               $cell->setBackground('#FFE3B8'); 
                             }
                             if($i == 2){
                               $cell->setValue('PLANILLA DE CALIFICACIONES POR PERIODO'); 
                             }
                             if($i == 4){
                                $cell->setValue('PERIODO');
                             }

                             
                     
                             
                         });
                        $sheet->cell('E'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#FFE3B8'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#FFC977');
                             }
                             
                         });

                         $sheet->cell('F'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#FFE3B8'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#FFC977');
                             }
                             
                         });
                        $sheet->cell('G'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#FFE3B8'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#FFC977');
                             }
                             
                         });


                        $sheet->cell('H'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#FFE3B8'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#FFC977');
                             }
                             
                         });
                        $sheet->cell('I'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#FFE3B8'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#FFC977');
                             }
                             
                         });

                         $sheet->cell('J'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#FFE3B8'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#FFC977');
                             }
                             
                         });
                        $sheet->cell('K'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#FFE3B8'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#FFC977');
                             }
                             
                         });

                         $sheet->cell('L'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#FFE3B8'); 
                             }
                             if($i == 4){
                               $cell->setValue('DOCENTE');
                             }
                             if($i == 6){
                                $cell->setBackground('#FFC977');
                             }
                             
                             
                         });
                        $sheet->cell('M'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');

                             if($i == 7){
                               $cell->setBackground('#FFE3B8'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#FFC977');
                             }
                             
                         });

                        $sheet->cell('N'.$i, function($cell) use ($i) {
                            
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i > 6){
                               $cell->setBackground('#FFE3B8'); 
                             }
                             if($i == 5){
                               $cell->setValue('P');
                               $cell->setBackground('#FFC977'); 
                             }
                             if($i == 6){
                               $cell->setBackground('#FFC977'); 
                             }
                             
                             
                             
                         });
                        $sheet->cell('O'.$i, function($cell) use ($i , $data) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 5){

                                 $nombreModulo='Modulo 2';
                               $contador = 0; 
                               foreach ($data['modulos'] as $key => $modulo) {
                                   if($contador === 1){
                                    $nombreModulo =$modulo->vc_parametro_detalle;
                                   }
                                  $contador=$contador+1;
                                  
                                }

                                
                                $cell->setValue($nombreModulo);
                                $cell->setBackground('#7EC7EC');
                             }
                             if($i == 6){
                                $cell->setBackground('#7EC7EC');
                             }
                             if($i == 7){
                               $cell->setBackground('#C2EAFF'); 
                             }
                             
                         });

                         $sheet->cell('P'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#C2EAFF'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EC7EC');
                             }
                             
                         });
                        $sheet->cell('Q'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#C2EAFF'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EC7EC');
                             }
                             
                         });

                         $sheet->cell('R'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#C2EAFF'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EC7EC');
                             }
                             
                         });
                        $sheet->cell('S'.$i, function($cell)use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#C2EAFF'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EC7EC');
                             }
                             
                         });
                        $sheet->cell('T'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#C2EAFF'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EC7EC');
                             }
                             
                         });
                        $sheet->cell('U'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#C2EAFF'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EC7EC');
                             }
                             
                         });

                         $sheet->cell('V'.$i, function($cell) use ($i){
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#C2EAFF'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EC7EC');
                             }
                            
                             
                         });
                        $sheet->cell('W'.$i, function($cell) use ($i){
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#C2EAFF'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EC7EC');
                             }
                             
                         });

                         $sheet->cell('X'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 7){
                               $cell->setBackground('#C2EAFF'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EC7EC');
                             }
                             
                         });
                        $sheet->cell('Y'.$i, function($cell ) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 5){
                                $cell->setValue('P');
                                $cell->setBackground('#7EC7EC');
                             }
                             if($i == 6){
                                $cell->setBackground('#7EC7EC');
                             }
                              if($i >6){
                               $cell->setBackground('#C2EAFF'); 
                             }


                             
                         });
                        $sheet->cell('Z'.$i, function($cell) use ($i, $data) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 5){

                                 $nombreModulo='Modulo 3';
                               $contador = 0; 
                               foreach ($data['modulos'] as $key => $modulo) {
                                   if($contador === 2){
                                    $nombreModulo =$modulo->vc_parametro_detalle;
                                   }
                                  $contador=$contador+1;
                                  
                                }

                                
                                $cell->setValue($nombreModulo);
                                $cell->setBackground('#7EEC9A');
                             }
                             if($i == 6){
                                $cell->setBackground('#7EEC9A');
                             }
                             if($i  == 7){
                               $cell->setBackground('#BBFFCC'); 
                             }
                             
                         });
                        $sheet->cell('AA'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                              if($i  == 7){
                               $cell->setBackground('#BBFFCC'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EEC9A');
                             }
                             
                         });

                         $sheet->cell('AB'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                              if($i  == 7){
                               $cell->setBackground('#BBFFCC'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EEC9A');
                             }
                             
                         });
                        $sheet->cell('AC'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                              if($i  == 7){
                               $cell->setBackground('#BBFFCC'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EEC9A');
                             }
                             
                         });

                         $sheet->cell('AD'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                              if($i  == 7){
                               $cell->setBackground('#BBFFCC'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EEC9A');
                             }
                             
                         });
                        $sheet->cell('AE'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                              if($i  == 7){
                               $cell->setBackground('#BBFFCC'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EEC9A');
                             }
                             
                         });



                         $sheet->cell('AF'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                              if($i  == 7){
                               $cell->setBackground('#BBFFCC'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EEC9A');
                             }
                             
                         });
                        $sheet->cell('AG'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                              if($i  == 7){
                               $cell->setBackground('#BBFFCC'); 
                             }
                             if($i  == 2){
                               $cell->setValue('ASIGNATURA');
                             }
                             if($i  == 4){
                               $cell->setValue('GR'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EEC9A');
                             }
                             
                             
                         });

                         $sheet->cell('AH'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                              if($i  == 7){
                               $cell->setBackground('#BBFFCC'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EEC9A');
                             }
                             
                         });
                        $sheet->cell('AI'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                              if($i  == 7){
                               $cell->setBackground('#BBFFCC'); 
                             }
                             if($i == 6){
                                $cell->setBackground('#7EEC9A');
                             }
                         });

                        $sheet->cell('AJ'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 5){
                                $cell->setValue('P');
                                $cell->setBackground('#7EEC9A');
                             }
                             if($i == 6){
                                $cell->setBackground('#7EEC9A');
                             }
                           
                             if($i >6){
                               $cell->setBackground('#BBFFCC'); 
                             }
                             
                         });

                         $sheet->cell('AK'.$i, function($cell) use ($i){
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             
                              if($i == 5){
                                $cell->setValue('PTP');
                              }
                            
                              if($i == 4){
                                $cell->setValue('GRU');
                              }
                              if($i >= 5){
                                $cell->setBackground('#FFB749');
                              }
                             
                             
                             
                         });
                        $sheet->cell('AL'.$i, function($cell) use ($i) {
                             $cell->setBorder('thin', 'thin', 'thin', 'thin');
                             $cell->setValignment('center');
                             $cell->setAlignment('center');
                             if($i == 5){
                                $cell->setValue('Estado'); 
                             }

                            
                             
                         });
                    }
     }



     public function inicio_rendimiento(){
        $user = Auth::user();
        $dataUser = User::with('grupo_estudiante.asignaturas.trabajos.notas')->find($user->id);
		$asignaturas = null;
		
		if(count($dataUser->grupo_estudiante)>0){
			$asignaturas = $dataUser->grupo_estudiante->first()->asignaturas;
			$idgrupo = $dataUser->grupo_estudiante->first()->i_pk_id;
		}


		$periodos = $this->parametroRepository->obtenerPorParametro(Configuracion::PERIODO)->where('vc_codigo_interno',Configuracion::PERIODO_ACTIVO);
		
		$dataInfo = [];
		if($asignaturas){
			foreach ($asignaturas as $key => $asignatura) {
				# code...

				foreach ($periodos as $key => $periodo) {
					# code...
					$modperiodos = ParametroDetalles::where('i_fk_id_padre',$periodo->i_pk_id)->get()->pluck('i_pk_id')->toArray();
					$trabajos = $asignatura->trabajos->where('i_fk_id_grupo',$idgrupo)->whereIn('i_fk_id_modulo',$modperiodos);
					
					$sumnota=0;
					$cont=0;
					foreach ($trabajos as $key => $trabajo) {
						# code...
						if(count($trabajo->notas->where('i_fk_id_usu_estudiante',$user->id))>0){
							if(empty($trabajo->notas->where('i_fk_id_usu_estudiante',$user->id)->first()->i_calificacion))
							$cont--;
							else
							$sumnota += $trabajo->notas->where('i_fk_id_usu_estudiante',$user->id)->first()->i_calificacion;
						}
						$cont++;
					}
	
					$dataInfo [] = [
						'asignatura' => $asignatura->vc_nombre,
						'promedio' => ($cont>0)?$sumnota/$cont:0,
						'periodo' => $periodo->vc_parametro_detalle,
					];

				}

			}
		}

		$dataColec =collect($dataInfo)->groupBy('periodo');

		$data = [
			'asignaturas' => $asignaturas,
			'periodosAgrupa' => $dataColec,
		];
 
         return view('material.sections.reportes.rendimiento', $data);
     }


    public function inicioNotasPeriodo(){

        $data = [
            'years'    =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'grados'   =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
        ]; 

        return view('material.sections.reportes.notas.notasPeriodo', $data);

    }

    public function getNotasPeriodo(Request $request){
        
        $consolidadosNotas = ConsolidadoNotas::where('i_fk_id_grupo',$request->grupo)
                                ->where('vc_year',$request->vigencia)
                                ->where('d_promedio','>',1)
                                ->orderBy('i_pk_id', 'DESC')
                                ->first();

        $titulos = [];
        $titulos [] = [
            "title"=> 'Estudiante', 
            "targets"=> 0,
            "visible"=> false
        ];

        $titulos [] = [
            "title"=> 'Periodo', 
            "targets"=> 1
        ];
        
      if($consolidadosNotas){

          $cont=2;
          $arrayConsolidado = json_decode($consolidadosNotas->tx_notas);
          foreach ($arrayConsolidado as $key => $consolidado) {
            
                $titulos [] = [
                    "title"=> ''.$consolidado->asignatura, 
                    "targets"=> $cont
                ];

                $cont++;
                 
          }
          
      }
      
      $columnas = [];
      foreach ($titulos as $key => $titulo) {
          $columnas  [] = [
              "data" => "".$titulo['title'],
          ];    
      }
       
      $estdiantes = [];

      $notasPeriodos = ConsolidadoNotas::where('i_fk_id_grupo',$request->grupo)
                                            ->where('vc_year',$request->vigencia)
                                            ->get(); 
                                       
      $datas = $notasPeriodos->sortBy('id');
      
    foreach ($datas  as $key => $notasPeriodo) {
        
        $estudiante = $this->usuarioRepository->obtenerUsuarioPorId($notasPeriodo->i_fk_id_estudiante);
        $periodo = ParametroDetalles::find($notasPeriodo->i_fk_id_periodo);
        
        foreach ($titulos as $key => $titulo) {
            
            if($key>1){
                
                $arrayNotas = json_decode($notasPeriodo->tx_notas);
              
                if(count($arrayNotas) > 0){

                    foreach ($arrayNotas as $key => $nota) {
    
                        
                        if($nota != null){
                            if($titulo['title'] == $nota->asignatura){
                                $estdian[''.$titulo['title']] = ($nota->promedio >= 3.5)
                                ?'<a title="">'.$nota->promedio.'</a>'
                                :'<a class="bg-red-intense bg-font-red-intense" title="">'.$nota->promedio.'</a>';
                            }
    
                        }else{
                            $estdian[''.$titulo['title']]= '<a href="" class="bg-red-intense bg-font-red-intense" title="">n.p</a>'; 
                        }
    
                    }

                }else{
                    $estdian[''.$titulo['title']]='<a href="" class="bg-red-intense bg-font-red-intense" title="">n.r</a>'; 
                }
                
            }
            else{
                if($key==0)
                    $estdian [''.$titulo['title']] = ''.$estudiante->FullApellidos;
                
                if($key==1)
                    $estdian ['Periodo'] = $periodo->vc_parametro_detalle;
            }
                
        }
        $estdiantes [] = $estdian;
    }
               
        $data = [
            'titulos'=> $titulos,
            'datos'=> $estdiantes,
            'columnas'=> $columnas,
            'numTitulos'=> count($titulos),
        ];

        return response()->json($data) ;

    }

    public function indicadoresReporte(){

        $data = [
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'grupos'=>null,
            'modulos'=> $this->parametrosRepository->obtenerParametroAll(Estado::MODULOS)
        ];

	    return view('material.sections.reportes.indicadores.index_indicadores',$data);
    }

    public function obtener_tabla_indicadores(Request $request){
        
		$indicadores = Logro::with('grado','asignatura','modulo','vigencia','user_accion')
                                ->where('i_fk_id_grado',$request->idGrado)
                                ->where('i_fk_id_modulo',$request->idModulo)
                                ->where('i_fk_id_vigencia',$request->idVigencia)
                                ->get();
			
            
         return Datatables::of($indicadores->sortBy('i_pk_id'))

            ->addColumn('vigencia', function ($row) {
                return isset($row->vigencia->vc_parametro_detalle) ? $row->vigencia->vc_parametro_detalle : 'Sin vigencia';
            })
            ->addColumn('grado', function ($row) {
                return isset($row->grado->vc_parametro_detalle) ? $row->grado->vc_parametro_detalle : 'Sin grado';
            })
            ->addColumn('asignatura', function ($row) {
                return isset($row->asignatura->vc_nombre) ? $row->asignatura->vc_nombre : 'Sin grado';   
            })
            ->addColumn('modulo', function ($row) {
                return isset($row->modulo->vc_parametro_detalle) ? $row->modulo->vc_parametro_detalle : 'Sin modulo';   
            }) 
            ->addColumn('usuario', function ($row) {
                return isset($row->user_accion->FullApellidos) ? $row->user_accion->FullApellidos : 'Sin usuario';   
            })
            ->addColumn('indicador', function ($row) {
                return isset($row->tx_logro) ? $row->tx_logro : 'Sin indicador';   
            })->rawColumns([])->make(true);
        
    }


}
