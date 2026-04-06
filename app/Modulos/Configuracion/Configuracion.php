<?php

namespace App\Modulos\Configuracion;
use App\Modulos\Usuario\User;
use App\Modulos\Parametrizable\ParametroDetalles;
use Illuminate\Support\Facades\DB;

class Configuracion
{

    //Parametros
    const TIPO_DOCUMENTO = 1; 
    const CIUDAD = 2;
    const ETNIA = 3;
    const EPS = 4;
    const GENERO = 5;
    const AREA = 6;
    const JORNADA = 20;
    const SEDE = 19;
    const PERIODO = 21;
    const PERIODO_1 = 2521;
    const PERIODO_2 = 2522;
    const PERIODO_3 = 2523;
    const PERIODO_4 = 2524;
    const MODULO_1 = 2525;
    const MODULO_2 = 2526;
    const MODULO_3 = 2527;

    const MODULO_4 = 2528;
    const MODULO_5 = 2529;
    const MODULO_6 = 2530;
  
    const MODULO_7 = 2531;
    const MODULO_8 = 2532;
    const MODULO_9 = 2533;

    const MODULO_10 = 2534;
    const MODULO_11 = 2535;
    const MODULO_12 = 2536;

    const CONCEPTOS = 22;
    const DIMENSIONES = 23;
    const AREAS_ACADEMICAS = 25;
    const APROBADOMATRICULA = 5;
    const TIPO_PAGO = 21;
    const TIPO_ESTUDIANTE = 3;
    const TIPO_ACUDIENTE = 5;
    const TIPO_DOCENTE = 6;
    CONST TIPO_PREGUNTA=33;
    const ID_ENTREVISTA = 1;
    const VIGENCIA_ACTUAL_NUM = 2023;
    const VIGENCIA_ACTUAL = 2660;
    const VIGENCIA_ACTUAL_NEW = 2674;
    const VIGENCIA_POSTERIOR = 2674;
    //areas
    const ACUDIENTE = 2472;
    const DIRECTOR = 2480;
    const ESTUDIANTE = 1293;
    const AREA_ESTUDIANTE = 1293;
    const AREA_ACADEMICOPEDAGOGICO = 1292;
    // Modulos
    const MODULO_ADMINISTRADOR  = 1;
    // Tipo
    const DIRECTOR_USER = 6;
    const COORDINADOR_USER = 1660;
    const COORDINADOR_USER_PRIM = 1660;
    const COORDINADOR_USER_BACHI = 4451;
    const RECTOR_USER = 7;

    //IDS
    const ID_DESCANSO = 29;
    const ID_NA = 33;

    const PERIODO_ACTIVO = 2;
    const MODULOS_INHABILITADO_SUBIR_NOTAS  = [];


    // Ponderados Pesos

    const SER_PONDERADO = 30;
    const SAH_PONDERADO = 30;
    const SAB_PONDERADO = 40;

    // Modos Factura

    const CON_DESCUENTO = 2663;
    const SIN_DESCUENTO = 2664;
    const OTRO = 2665;

    const REPORTE = 'General';

    const VIGENCIAS = [
        //'2023' => 2023,
        //'2024' => 2024,
        '2025' => 2025,
        '2026' => 2026,
    ];

    const MESES = [
        'Febrero' => 'Febrero',
        'Marzo' => 'Marzo',
        'Abril' => 'Abril',
        'Mayo' => 'Mayo',
        'Junio' => 'Junio',
        'Julio' => 'Julio',
        'Agosto' => 'Agosto',
        'Septiembre' => 'Septiembre',
        'Octubre' => 'Octubre',
        'Noviembre' => 'Noviembre',
        'Todos' => 'Todos'
    ];

    const FILTER = [
        '1' => 'Por fecha de registro',
        '2' => 'Por fecha de pago',
        '3' => 'Por Mes',
    ];

    static function tipoUsuario($tipo)
    {
        $estado = '';
        switch ($tipo) {
            case 1:
                $estado = 'SUPERVISOR';
            break;
            case 2:
                $estado = 'JEFE AREA';
            break;
            case 3:
                $estado = 'APOYO';
            break;
            default:
                $estado = 0;
            break;
        }

        return $estado;
    }


    static function tipoEstado($tipo)
    {
        $estado = '';
        switch ($tipo) {
            case 0:
                $estado = 'NO';
            break;
            case 1:
                $estado = 'SI';
            break;

            default:
                $estado = 0;
            break;
        }

        return $estado;
    }


    static function estado($tipo)
    {
        $estado = '';
        switch ($tipo) {
            case 0:
                $estado = 'Inactivo';
            break;
            case 1:
                $estado = 'Activo';
            break;

            default:
                $estado = 0;
            break;
        }

        return $estado;
    }


    static function respuestaSN($tipo)
    {
        $estado = '';
        switch ($tipo) {
            case 0:
                $estado = 'No';
            break;
            case 1:
                $estado = 'Si';
            break;

            default:
                $estado = "";
            break;
        }

        return $estado;
    }

    static function respuestaSN2($tipo)
    {
        $estado = '';
        switch ($tipo) {
            case 0:
                $estado = 'Si';
            break;
            case 1:
                $estado = 'No';
            break;

            default:
                $estado = "";
            break;
        }

        return $estado;
    }

    static function obtenerAnios(){
        $anios=array();
        for ($i=date("Y")-10; $i <= date("Y") ; $i++) { 
            $anios[$i]=$i;
        }
        return $anios;        
    }

    static function obtenerUsuarios(){
        return User::where('vc_estado','=',1)->get()->pluck('full_name', 'id')->toArray();
    }

    static function obtenerParametro($parametro){
        return ParametroDetalles::where('i_fk_id_parametro',$parametro)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray();
    }

    static function obtenerParametros($array){
        return ParametroDetalles::whereIn('i_pk_id',$array)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray();
    }

    static function obtenerTablasConTriggers(){
        $tablas = DB::select('SELECT  DISTINCT T.event_object_table FROM INFORMATION_SCHEMA.TRIGGERS T');
        $arrayTablas = [];

        foreach ($tablas as $key => $value) {
            $arrayTablas[$value->event_object_table]=$value->event_object_table;
        }
        return $arrayTablas;
    }


    static function array_estados_filtros(){
        $estados_aprobacion   = [
                                    '2'=>'Revisión',
                                    '5'=>'Aprobado',
                                    '4'=>'Cancelado',
                                ];
        return $estados_aprobacion;
    }

    static function get_vigencia($vigencia){
        $id_anualizacion=0;
        switch ($vigencia) {
            case 2020:
                $id_anualizacion=2469;
                break;
            case 2021:
                $id_anualizacion=2470;
                break;
            case 2022:
                $id_anualizacion=2471;
                break;
            case 2023:
                $id_anualizacion=2660;
                break;
            case 2024:
                $id_anualizacion=2661;
                break;
            case 2025:
                $id_anualizacion=2673;
                break;
            case 2026:
                $id_anualizacion=2674;
                break;
            default:
                $id_anualizacion=0;
                break;
        }
        return $id_anualizacion;
    }

    static function get_anio_vigencia($id_vigencia){
        $vigencia=0;
        switch ($id_vigencia) {
            case 2470:
                $vigencia=2021;
                break;
            case 2471:
                $vigencia=2022;
                break;
            case 2660:
                $vigencia=2023;
                break;
            case 2661:
                $vigencia=2024;
                break;
            case 2673:
                $vigencia=2025;
                break;
            case 2674:
                $vigencia=2026;
                break;
            default:
                $vigencia="0";
                break;
        }
        return $vigencia;
    }


    static function getPeriodo($num)
    {
        $periodo = '';
        switch ($num) {
            case 1:
                $periodo = self::PERIODO_1;
            break;
            case 2:
                $periodo = self::PERIODO_2;
            break;
            case 3:
                $periodo = self::PERIODO_3;
            break;
            case 4:
                $periodo = self::PERIODO_4;
            break;
            default:
                $periodo = 0;
            break;
        }

        return $periodo;
    }


    static function getPeriodoId($idPeriodo)
    {
        $periodo = '';
        switch ($idPeriodo) {
            case self::PERIODO_1:
                $periodo = 1;
            break;
            case self::PERIODO_2:
                $periodo = 2;
            break;
            case self::PERIODO_3:
                $periodo = 3;
            break;
            case self::PERIODO_4:
                $periodo = 4;
            break;
            default:
                $periodo = 0;
            break;
        }

        return $periodo;
    }

    static function fechasCorte($fechaRec){
        $fecha=[];
        switch ($fechaRec) {
            case 'Formulario':
                $fecha=[
                    'inicial' => null,
                    'final' => null
                ];
                break;
            case 'Matricula':
                $fecha=[
                    'inicial' => '2022-01-01',
                    'final' => '2023-01-31'
                ];
                break;
            case 'Pensión Febrero':
                $fecha=[
                    'inicial' => null,
                    'final' => '2023-02-07'
                ];
                break;
            case 'Pensión Marzo':
                $fecha=[
                    'inicial' => null,
                    'final' => '2023-03-07'
                ];
                break;
            case 'Pensión Abril':
                $fecha=[
                    'inicial' => null,
                    'final' => '2023-04-07'
                ];
                break;
            case 'Pensión Mayo':
                $fecha=[
                    'inicial' => null,
                    'final' => '2023-05-07'
                ];
                break;
            case 'Pensión Junio':
                $fecha=[
                    'inicial' => null,
                    'final' => '2023-06-07'
                ];
                break;
            case 'Pensión Julio':
                $fecha=[
                    'inicial' => null,
                    'final' => '2023-07-07'
                ];
                break;
            case 'Pensión Agosto':
                $fecha=[
                    'inicial' => null,
                    'final' => '2023-08-07'
                ];
                break;
            case 'Pensión Septiembre':
                $fecha=[
                    'inicial' => null,
                    'final' => '2023-09-07'
                ];
                break;
            case 'Pensión Octubre':
                $fecha=[
                    'inicial' => null,
                    'final' => '2023-10-07'
                ];
                break;
            case 'Pensión Noviembre':
                $fecha=[
                    'inicial' => null,
                    'final' => '2023-11-07'
                ];
                break;
            default:
                $fecha="0";
                break;
        }
        return $fecha;
    }
    
    
} 