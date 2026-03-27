<?php

namespace App\Services;

use App\Modulos\Usuario\User;
use App\Modulos\Asignatura\Asignatura;
use App\Modulos\Nota\ConsolidadoNotaEspecifico;
use App\Modulos\Parametrizable\ParametroDetalles;
use App\Modulos\Configuracion\Configuracion;
use Illuminate\Support\Facades\DB;
use App\Modulos\Nota\ConsolidadoNotas;

class NotasConsolidadorGeneralService
{
    public function actualizarNotasEstudiante(int $estudianteId, int $idgrupo) {
        
        $estudiantes =[];
        $estudianteId = $estudianteId;
        $idgrupo = $idgrupo;
        $vigencia_id = 2674; 
        $periodo_id = 2521; //Periodo cuatro 2524, tres 2523, dos 2522, uno 2521
        
        $periodo = ParametroDetalles::with('modulos')->find($periodo_id);
        $modulos = $periodo->modulos->pluck('i_pk_id')->toArray();
            // id = 2255
            $estudiante =User::where('id', $estudianteId)->first(['id']);
            
                $array_promedios = [];
                $sumaTotalAsignatura = 0;
                $numeroTotalAsignatura = 0;                      
                $promedioTotalAsignatura = 0; 
            
            $matriculaVigencia = $estudiante->matriculaEstudiante()->where('vc_year',$vigencia_id)->first();
            $grado_id = $matriculaVigencia->vc_grado;

            if($matriculaVigencia && isset($matriculaVigencia->grados)){ 
    

                foreach($matriculaVigencia->grados->asignaturas()->whereYear('tbl_grados_asignatura.created_at', date('Y'))->get()->where('i_vigencia',$vigencia_id)->where('i_estado','>=',1) as $asignatura){ 
                    //if($asignatura->vc_nombre !="Comportamiento"){

                                $sumaNota = 0;
                                $numeroNota = 0;                      
                                $promedioNota = 0;   

                                $SERsumaNota = 0;
                                $SERnumeroNota = 0;                      
                                $SERpromedioNota = 0;           

                                $SABsumaNota = 0;
                                $SABnumeroNota = 0;                      
                                $SABpromedioNota = 0;  

                                $SAHsumaNota = 0;
                                $SAHnumeroNota = 0;                      
                                $SAHpromedioNota = 0;
                                
                                $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)
                                                        ->where('i_fk_id_grupo',$idgrupo)->where('i_nivelacion',1);
                                
                                // if ($estudiante->id == 2255 || $estudiante->id == 2189 || $estudiante->id == 551 || $estudiante->id == 1017 || $estudiante->id == 649 || $estudiante->id == 658 || $estudiante->id == 697 || $estudiante->id == 896) {

                                //     $gruposusuario = DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario', $estudiante->id)->where('i_vigengia', $vigencia_id)->get();

                                //     foreach ($gruposusuario as $key => $grupo) {
                                //         if ($grupo->deleted_at != null) {
                                //             $grupoAnt = $grupo->i_fk_id_grupo;
                                //         }
                                //     }
                                    
                                //     if ($trabaConEvidencia->count() == 0) {
                                //         $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo', $grupoAnt)->where('i_nivelacion',1);
                                //     }
                                // }
                                                
                                $array_trabajo_evidencia = [];
                                if(count($trabaConEvidencia)>0){

                                    foreach($trabaConEvidencia  as $key =>  $trabajo){
                                        $js_estudiantes_nivelacion = json_decode($trabajo->js_estudiantes_nivelacion);

                                        if (in_array($estudiante->id, $js_estudiantes_nivelacion)) {
                                            array_push($array_trabajo_evidencia, $trabajo);
                                        }
                                    }
                                }

                               

                                $SERpromedioPonderado = Configuracion::SER_PONDERADO;
                                $SAHpromedioPonderado = Configuracion::SAH_PONDERADO;
                                $SABpromedioPonderado = Configuracion::SAB_PONDERADO;

                                
                                if(count($array_trabajo_evidencia)>0){

                                    
                                        foreach($array_trabajo_evidencia  as $key =>  $trabajo){
    
                                            $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();
                                            if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                $nota->i_calificacion = 1;

                                                $sumaNota += $nota->i_calificacion;
                                                $numeroNota++;
                                                
                                            }
                                            
                                        }

                                    
                                        $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 'P.N';                      
                                        $SERpromedioNota = $promedioNota;                      
                                        $SABpromedioNota = $promedioNota;                      
                                        $SAHpromedioNota = $promedioNota;

                                         // Calcular porcentaje ponderado de cada saber (escala sobre 5)
                                        if($SERpromedioNota != 'P.N' ){
                                            $porcentajeSSer = $SERpromedioNota * 0.30;
                                            $porcentajeSSab = $SABpromedioNota * 0.40;
                                            $porcentajeSah  = $SAHpromedioNota * 0.30;
                                        }

                                        // Total final
                                        $porcentajeTotal = $porcentajeSSer + $porcentajeSSab + $porcentajeSah;
                                }
                                else{


                                        $trabajos = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_nivelacion',0)->where('i_fk_id_grupo',$idgrupo);
                                            $cont=1;
                                            $porcentajeTotalPeriodo = 0;
                                            $sumatoriaMod = 0;
                                             
                                        foreach ($trabajos->groupBy('i_fk_id_modulo') as $moduloId => $trabajosModulo) {
                                            $sumaNota = 0;
                                            $numeroNota = 0;                      
                                            $promedioNota = 0;   

                                            $SERsumaNota = 0;
                                            $SERnumeroNota = 0;                      
                                            $SERpromedioNota = 0;           

                                            $SABsumaNota = 0;
                                            $SABnumeroNota = 0;                      
                                            $SABpromedioNota = 0;  

                                            $SAHsumaNota = 0;
                                            $SAHnumeroNota = 0;                      
                                            $SAHpromedioNota = 0;
                                            $calificacion = 'n.a';
                                            
                                            

                                            foreach ($trabajosModulo->sortBy('i_fk_id_tipo') as $key => $value) {
                                                    $nota = $value->notas->where('i_fk_id_usu_estudiante', $estudiante->id)->last();
                                                    $nivelacion = ($value->i_nivelacion) ? "Si" : "No" ;
                                                    
                                                    
                                                    if ($nota && is_object($nota) && $nota->i_estado_aplicacion != 1) {                                                      
                                                    
                                                        if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 ){
                                                            $calificacion = 'N.A';
                                                        }else{
                                                        
                                                            if($nivelacion=="Si")
                                                            $notaNivelacion = $nota->i_calificacion;

                                                            $sumaNota += $nota->i_calificacion;
                                                            $numeroNota++;
                                                            $arra[] = $nota->i_calificacion;
                                                            $calificacion = $nota->i_calificacion;
                                                        
                                                            if(strcasecmp($value->tipo->vc_codigo_interno,  "Sser") == 0 ){
                                                                $SERsumaNota += $nota->i_calificacion;
                                                                $SERnumeroNota++;
                                                            }else  if(strcasecmp($value->tipo->vc_codigo_interno,  "SSa") == 0 ){
                                                                $SABsumaNota += $nota->i_calificacion;
                                                                $SABnumeroNota++;
                                                            }else if(strcasecmp($value->tipo->vc_codigo_interno,  "SH") == 0 ){
                                                                $SAHsumaNota += $nota->i_calificacion;
                                                                $SAHnumeroNota++;      
                                                            }

                                                            if($value->tipo->vc_codigo_interno == "SSer" && !$nota){
                                                                $SERsumaNota += 2;
                                                                $SERnumeroNota++;
                                                                
                                                            }

                                                            if($value->tipo->vc_codigo_interno == "SSa" && !$nota ){
                                                                $SABsumaNota += 2;
                                                                $SABnumeroNota++;
                                                            
                                                            }
                                                            if($value->tipo->vc_codigo_interno == "SH" && !$nota){
                                                                $SAHsumaNota += 2;
                                                                $SAHnumeroNota++;
                                                            }
                                                        }
                                                    }
                                                
                                            }

                                            $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 0;     
                                            
                                            $SERpromedioNota = ($SERnumeroNota>0) ? round($SERsumaNota/$SERnumeroNota,1) : 0;                      
                                            $SABpromedioNota = ($SABnumeroNota>0) ? round($SABsumaNota/$SABnumeroNota,1) : 0;                      
                                            $SAHpromedioNota = ($SAHnumeroNota>0) ? round($SAHsumaNota/$SAHnumeroNota,1) : 0;

                                            // Guardamos copia para saber si fueron rellenados
                                            $SERoriginal = $SERpromedioNota;
                                            $SABoriginal = $SABpromedioNota;
                                            $SAHoriginal = $SAHpromedioNota;

                                            // Calcular promedio base con los que existen
                                            $promedios = array_filter([$SERpromedioNota, $SABpromedioNota, $SAHpromedioNota], function ($v) {
                                                return $v > 0;
                                            });
                                            $promedioBase = !empty($promedios) ? array_sum($promedios) / count($promedios) : 0;

                                            // Rellenar los vacíos con el promedio base
                                            $SERpromedioNota = ($SERpromedioNota > 0) ? $SERpromedioNota : $promedioBase;
                                            $SABpromedioNota = ($SABpromedioNota > 0) ? $SABpromedioNota : $promedioBase;
                                            $SAHpromedioNota = ($SAHpromedioNota > 0) ? $SAHpromedioNota : $promedioBase;

                                            // Calcular porcentaje ponderado de cada saber (escala sobre 5)
                                            $porcentajeSSer = $SERpromedioNota * 0.30;
                                            $porcentajeSSab = $SABpromedioNota * 0.40;
                                            $porcentajeSah  = $SAHpromedioNota * 0.30;

                                            // Total final
                                            $porcentajeTotal = $porcentajeSSer + $porcentajeSSab + $porcentajeSah;
                                            $sumatoriaMod++;
                                            $porcentajeTotalPeriodo += $porcentajeTotal;
                                        }

                                        $porcentajeTotal = ($sumatoriaMod>0) ? $porcentajeTotalPeriodo/$sumatoriaMod : 0;
                                        $porcentajeTotal = number_format($porcentajeTotal, 2);

 
                                    
                                }
                                
                                

                                if($SERpromedioNota == 'P.N' )// si la nota de nivelacion esta pendiente
                                    $promedioAsignatura = 3.3;
                                else{
                                    $promedioAsignatura = $porcentajeTotal;
                                }

                                
                                $ihs = $asignatura->docentes()->wherePivot('i_fk_id_grupo', $idgrupo)->first(); 
                                $ina = count($estudiante->asistencias->where('i_fk_id_asignatura',$asignatura->i_pk_id));

                                if(is_numeric($promedioAsignatura)){
                                    $sumaTotalAsignatura += $promedioAsignatura;
                                    $numeroTotalAsignatura++;
                                }
                                //if(!isset($ihs->pivot))
                            
                                if (!$ihs) {
                                    \Log::warning("No hay docente para asignatura {$asignatura->i_pk_id} en grupo {$idgrupo}");
                                }
                                
                                $array_promedios[] = [
                                    'id_asignatura' =>$asignatura->i_pk_id,
                                    'asignatura' =>$asignatura->vc_nombre,
                                    'promedio' =>$promedioAsignatura,
                                    'ser' =>($SERpromedioNota>0) ? $SERpromedioNota : "N/A",
                                    'saber' =>($SABpromedioNota>0) ? $SABpromedioNota : "N/A",
                                    'saberh' =>($SAHpromedioNota>0) ? $SAHpromedioNota : "N/A",
                                    'ihs' => $ihs && $ihs->pivot ? $ihs->pivot->i_ihs : 1,
                                    'ina' =>$ina,
                                ];

                               

                    //}

                }
                
                #if($numeroTotalAsignatura==0){
                 #   dd($estudiante->matriculaEstudiante->grados);
                #}
                $promedioTotalAsignatura = $sumaTotalAsignatura/$numeroTotalAsignatura;
            }


            //$sedimos=Sedimo::where('i_fk_id_estudiante' , $estudiante->id)->where('deleted_at', null)->get(['d_nota']);

            $consolidado = ConsolidadoNotas::where('i_fk_id_estudiante',$estudianteId)
                                        ->where('i_fk_id_grupo',$idgrupo)
                                        ->where('vc_year',$vigencia_id)
                                        ->where('i_fk_id_periodo',$periodo_id)
                                        ->first(['i_pk_id','i_fk_id_estudiante','i_fk_id_grado','i_fk_id_grupo','vc_year','i_fk_id_periodo','tx_notas','d_promedio','d_promedio_comportamiento','d_promedio_insignias']);
           
            //$num_insignia   =   Insignia::where('i_fk_id_estudiante', $estudiante->id)->where('deleted_at', null)->get(['i_pk_id']);


            if($consolidado !=null ){
              
                $consolidado->i_fk_id_estudiante  = $estudiante->id;
                $consolidado->i_fk_id_grado     = $grado_id;
                $consolidado->i_fk_id_grupo     = $idgrupo;
                $consolidado->vc_year           = $vigencia_id;
                $consolidado->i_fk_id_periodo   = $periodo_id;
                $consolidado->tx_notas          = json_encode($array_promedios);
                $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                $consolidado->d_promedio_comportamiento        = 6;
                $consolidado->d_promedio_insignias             = 0;
                $consolidado->save();
                ///dd($consolidado->i_pk_id);
            }else{

                $consolidado = new ConsolidadoNotas;
                $consolidado->i_fk_id_estudiante  = $estudiante->id;
                $consolidado->i_fk_id_grado     = $grado_id;
                $consolidado->i_fk_id_grupo     = $idgrupo;
                $consolidado->vc_year           = $vigencia_id;
                $consolidado->i_fk_id_periodo   = $periodo_id;
                $consolidado->tx_notas          = json_encode($array_promedios);
                $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                $consolidado->d_promedio_comportamiento        = 6;
                $consolidado->d_promedio_insignias             = 0;
                $consolidado->save();
            }


       
            
        
        return $estudianteId;
    }

}


/*

Para periodo 1 7 2 2025


public function actualizarNotasEstudiante(int $estudianteId, int $idgrupo) {
        
        $estudiantes =[];
        $estudianteId = $estudianteId;
        $idgrupo = $idgrupo; 
        $vigencia_id = 2673; 
        $periodo_id = 2523; //Periodo tres
        
        $periodo = ParametroDetalles::with('modulos')->find($periodo_id);
        $modulos = $periodo->modulos->pluck('i_pk_id')->toArray();
            // id = 2255
            $estudiante =User::where('id', $estudianteId)->first(['id']);
            
                $array_promedios = [];
                $sumaTotalAsignatura = 0;
                $numeroTotalAsignatura = 0;                      
                $promedioTotalAsignatura = 0; 
            
            $matriculaVigencia = $estudiante->matriculaEstudiante()->where('vc_year',$vigencia_id)->first();
            $grado_id = $matriculaVigencia->vc_grado;

            if($matriculaVigencia && isset($matriculaVigencia->grados)){ 

                foreach($matriculaVigencia->grados->asignaturas->where('i_vigencia',$vigencia_id)->where('i_estado','>=',1) as $asignatura){ 
                    //if($asignatura->vc_nombre !="Comportamiento"){

                                $sumaNota = 0;
                                $numeroNota = 0;                      
                                $promedioNota = 0;   

                                $SERsumaNota = 0;
                                $SERnumeroNota = 0;                      
                                $SERpromedioNota = 0;           

                                $SABsumaNota = 0;
                                $SABnumeroNota = 0;                      
                                $SABpromedioNota = 0;  

                                $SAHsumaNota = 0;
                                $SAHnumeroNota = 0;                      
                                $SAHpromedioNota = 0;
                                
                                $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)
                                                        ->where('i_fk_id_grupo',$idgrupo)->where('i_nivelacion',1);
                                
                                // if ($estudiante->id == 2255 || $estudiante->id == 2189 || $estudiante->id == 551 || $estudiante->id == 1017 || $estudiante->id == 649 || $estudiante->id == 658 || $estudiante->id == 697 || $estudiante->id == 896) {

                                //     $gruposusuario = DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario', $estudiante->id)->where('i_vigengia', $vigencia_id)->get();

                                //     foreach ($gruposusuario as $key => $grupo) {
                                //         if ($grupo->deleted_at != null) {
                                //             $grupoAnt = $grupo->i_fk_id_grupo;
                                //         }
                                //     }
                                    
                                //     if ($trabaConEvidencia->count() == 0) {
                                //         $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo', $grupoAnt)->where('i_nivelacion',1);
                                //     }
                                // }
                                                
                                $array_trabajo_evidencia = [];
                                if(count($trabaConEvidencia)>0){

                                    foreach($trabaConEvidencia  as $key =>  $trabajo){
                                        $js_estudiantes_nivelacion = json_decode($trabajo->js_estudiantes_nivelacion);

                                        if (in_array($estudiante->id, $js_estudiantes_nivelacion)) {
                                            array_push($array_trabajo_evidencia, $trabajo);
                                        }
                                    }
                                }

                               

                                $SERpromedioPonderado = Configuracion::SER_PONDERADO;
                                $SAHpromedioPonderado = Configuracion::SAH_PONDERADO;
                                $SABpromedioPonderado = Configuracion::SAB_PONDERADO;

                                
                                if(count($array_trabajo_evidencia)>0){

                                    
                                        foreach($array_trabajo_evidencia  as $key =>  $trabajo){
    
                                            $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();
                                            if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                $nota->i_calificacion = 1;

                                                $sumaNota += $nota->i_calificacion;
                                                $numeroNota++;
                                                
                                            }
                                            
                                        }

                                    
                                        $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 'P.N';                      
                                        $SERpromedioNota = $promedioNota;                      
                                        $SABpromedioNota = $promedioNota;                      
                                        $SAHpromedioNota = $promedioNota;

                                         // Calcular porcentaje ponderado de cada saber (escala sobre 5)
                                        $porcentajeSSer = $SERpromedioNota * 0.30;
                                        $porcentajeSSab = $SABpromedioNota * 0.40;
                                        $porcentajeSah  = $SAHpromedioNota * 0.30;

                                        // Total final
                                        $porcentajeTotal = $porcentajeSSer + $porcentajeSSab + $porcentajeSah;
                                }
                                else{


                                        $trabajos = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo',$idgrupo);
                                            $cont=1;
                                            $porcentajeTotalPeriodo = 0;
                                            $sumatoriaMod = 0;
                                             
                                        foreach ($trabajos->groupBy('i_fk_id_modulo') as $moduloId => $trabajosModulo) {
                                            $sumaNota = 0;
                                            $numeroNota = 0;                      
                                            $promedioNota = 0;   

                                            $SERsumaNota = 0;
                                            $SERnumeroNota = 0;                      
                                            $SERpromedioNota = 0;           

                                            $SABsumaNota = 0;
                                            $SABnumeroNota = 0;                      
                                            $SABpromedioNota = 0;  

                                            $SAHsumaNota = 0;
                                            $SAHnumeroNota = 0;                      
                                            $SAHpromedioNota = 0;
                                            $calificacion = 'n.a';
                                            
                                            

                                            foreach ($trabajosModulo->sortBy('i_fk_id_tipo') as $key => $value) {
                                                    $nota = $value->notas->where('i_fk_id_usu_estudiante', $estudiante->id)->last();
                                                    //$nivelacion = ($value->i_nivelacion) ? "Si" : "No" ;
                                                    
                                                    
                                                    if ($nota && is_object($nota) && $nota->i_estado_aplicacion != 1) {

                                                        if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                        $nota->i_calificacion = 1;

                                                        $sumaNota += $nota->i_calificacion;
                                                        $numeroNota++;

                                                    
                                                        if(strcasecmp($value->tipo->vc_codigo_interno,  "Sser") == 0 ){
                                                            $SERsumaNota += $nota->i_calificacion;
                                                            $SERnumeroNota++;
                                                        }else  if(strcasecmp($value->tipo->vc_codigo_interno,  "SSa") == 0 ){
                                                            $SABsumaNota += $nota->i_calificacion;
                                                            $SABnumeroNota++;
                                                        }else if(strcasecmp($value->tipo->vc_codigo_interno,  "SH") == 0 ){
                                                            $SAHsumaNota += $nota->i_calificacion;
                                                            $SAHnumeroNota++;      
                                                        }
                                                        
                                                    }
                                                
                                                    if($value->tipo->vc_codigo_interno == "SSer" && !$nota && $nota!=""){
                                                        $SERsumaNota += 2;
                                                        $SERnumeroNota++;
                                                        
                                                    }

                                                    if($value->tipo->vc_codigo_interno == "SSa" && !$nota && $nota!=""){
                                                        $SABsumaNota += 2;
                                                        $SABnumeroNota++;
                                                    
                                                    }
                                                    if($value->tipo->vc_codigo_interno == "SH" && !$nota && $nota!=""){
                                                        $SAHsumaNota += 2;
                                                        $SAHnumeroNota++;
                                                    }
                                                
                                            }

                                            $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 0;     
                                            
                                            $SERpromedioNota = ($SERnumeroNota>0) ? round($SERsumaNota/$SERnumeroNota,1) : 0;                      
                                            $SABpromedioNota = ($SABnumeroNota>0) ? round($SABsumaNota/$SABnumeroNota,1) : 0;                      
                                            $SAHpromedioNota = ($SAHnumeroNota>0) ? round($SAHsumaNota/$SAHnumeroNota,1) : 0;

                                            // Guardamos copia para saber si fueron rellenados
                                            $SERoriginal = $SERpromedioNota;
                                            $SABoriginal = $SABpromedioNota;
                                            $SAHoriginal = $SAHpromedioNota;

                                            // Calcular promedio base con los que existen
                                            $promedios = array_filter([$SERpromedioNota, $SABpromedioNota, $SAHpromedioNota], function ($v) {
                                                return $v > 0;
                                            });
                                            $promedioBase = !empty($promedios) ? array_sum($promedios) / count($promedios) : 0;

                                            // Rellenar los vacíos con el promedio base
                                            $SERpromedioNota = ($SERpromedioNota > 0) ? $SERpromedioNota : $promedioBase;
                                            $SABpromedioNota = ($SABpromedioNota > 0) ? $SABpromedioNota : $promedioBase;
                                            $SAHpromedioNota = ($SAHpromedioNota > 0) ? $SAHpromedioNota : $promedioBase;

                                            // Calcular porcentaje ponderado de cada saber (escala sobre 5)
                                            $porcentajeSSer = $SERpromedioNota * 0.30;
                                            $porcentajeSSab = $SABpromedioNota * 0.40;
                                            $porcentajeSah  = $SAHpromedioNota * 0.30;

                                            // Total final
                                            $porcentajeTotal = $porcentajeSSer + $porcentajeSSab + $porcentajeSah;
                                            $sumatoriaMod++;
                                            $porcentajeTotalPeriodo += $porcentajeTotal;
                                        }

                                        $porcentajeTotal = ($sumatoriaMod>0) ? $porcentajeTotalPeriodo/$sumatoriaMod : 0;
                                        $porcentajeTotal = number_format($porcentajeTotal, 2);

 
                                    
                                }
                                
                                

                                if($SERpromedioNota == 'P.N' )// si la nota de nivelacion esta pendiente
                                    $promedioAsignatura = 3.3;
                                else{
                                    $promedioAsignatura = $porcentajeTotal;
                                }

                                
                                $ihs = $asignatura->docentes()->wherePivot('i_fk_id_grupo', $idgrupo)->first(); 
                                $ina = count($estudiante->asistencias->where('i_fk_id_asignatura',$asignatura->i_pk_id));

                                if(is_numeric($promedioAsignatura)){
                                    $sumaTotalAsignatura += $promedioAsignatura;
                                    $numeroTotalAsignatura++;
                                }
                                //if(!isset($ihs->pivot))
                            
                              
                                
                                $array_promedios[] = [
                                    'id_asignatura' =>$asignatura->i_pk_id,
                                    'asignatura' =>$asignatura->vc_nombre,
                                    'promedio' =>$promedioAsignatura,
                                    'ser' =>($SERpromedioNota>0) ? $SERpromedioNota : "N/A",
                                    'saber' =>($SABpromedioNota>0) ? $SABpromedioNota : "N/A",
                                    'saberh' =>($SAHpromedioNota>0) ? $SAHpromedioNota : "N/A",
                                    'ihs' =>$ihs->pivot->i_ihs,
                                    'ina' =>$ina,
                                ];

                               

                    //}

                }
                
                #if($numeroTotalAsignatura==0){
                 #   dd($estudiante->matriculaEstudiante->grados);
                #}
                $promedioTotalAsignatura = $sumaTotalAsignatura/$numeroTotalAsignatura;
            }


            //$sedimos=Sedimo::where('i_fk_id_estudiante' , $estudiante->id)->where('deleted_at', null)->get(['d_nota']);

            $consolidado = ConsolidadoNotas::where('i_fk_id_estudiante',$estudianteId)
                                        ->where('i_fk_id_grupo',$idgrupo)
                                        ->where('vc_year',$vigencia_id)
                                        ->where('i_fk_id_periodo',$periodo_id)
                                        ->first(['i_pk_id','i_fk_id_estudiante','i_fk_id_grado','i_fk_id_grupo','vc_year','i_fk_id_periodo','tx_notas','d_promedio','d_promedio_comportamiento','d_promedio_insignias']);
           
            //$num_insignia   =   Insignia::where('i_fk_id_estudiante', $estudiante->id)->where('deleted_at', null)->get(['i_pk_id']);


            if($consolidado !=null ){
              
                $consolidado->i_fk_id_estudiante  = $estudiante->id;
                $consolidado->i_fk_id_grado     = $grado_id;
                $consolidado->i_fk_id_grupo     = $idgrupo;
                $consolidado->vc_year           = $vigencia_id;
                $consolidado->i_fk_id_periodo   = $periodo_id;
                $consolidado->tx_notas          = json_encode($array_promedios);
                $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                $consolidado->d_promedio_comportamiento        = 6;
                $consolidado->d_promedio_insignias             = 0;
                $consolidado->save();
                ///dd($consolidado->i_pk_id);
            }else{

                $consolidado = new ConsolidadoNotas;
                $consolidado->i_fk_id_estudiante  = $estudiante->id;
                $consolidado->i_fk_id_grado     = $grado_id;
                $consolidado->i_fk_id_grupo     = $idgrupo;
                $consolidado->vc_year           = $vigencia_id;
                $consolidado->i_fk_id_periodo   = $periodo_id;
                $consolidado->tx_notas          = json_encode($array_promedios);
                $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                $consolidado->d_promedio_comportamiento        = 6;
                $consolidado->d_promedio_insignias             = 0;
                $consolidado->save();
            }


       
            
        
        return $estudianteId;
    }

*/