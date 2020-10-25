<?php

namespace App\Modulos\Estado;


class Estado
{
    const ACTIVO = 1; 
    const INACTIVO = 0;

    const PARAM_TIPO_INDICADOR = 13;
    const PARAM_TIPO_ANUALIZACION = 14;

    const TIPO_ELEMENTO_TEXTO = 64;
    const TIPO_ELEMENTO_META = 65;
    const TIPO_ELEMENTO_INDICADOR = 73;
    const TIPO_ELEMENTO_SIN_PESO = 7566;
    const CODIGO_UNIDAD = 15;
    const CODIGO_SUBUNIDAD = 6;
    const PLAN_DESARROLLO = 66;
    const PLAN_ESTRATEGICO = 67;
    const CONT_INICIATIVAS = 92;
    const MODULO_PLANEACION = 11;
    const AREA_PLANEACION = 108;
    const CODIGO_TIPO_PROYECTO = 17;
    const CODIGO_LOCALIDADES = 18;
    const CODIGO_CLASIFICACION_DEMOGRAFICA = 19;
    const CODIGO_ACTOR = 21;
    const CODIGO_POSICION = 22;
    const CODIGO_CENTRO_POBLADO = 23;
    const CODIGO_A_TRAVES_DE = 24;
    const CODIGO_ETAPA = 26;
    const CODIGO_TIPO_META_PROYECTO = 27;
    const TIPO_CARGO = 269;
    const CODIGO_CLASIFICACION_ETARIA = 222;
    const CODIGO_CLASIFICACION_ETNICOS = 223;
    const CODIGO_CLASIFICACION_GENERO = 224;
    const CODIGO_CLASIFICACION_PVULNERABLE = 225;
    const CODIGO_CLASIFICACION_SECTORES_SOCIALES = 259;    
    const CODIGO_SUB_CLASIFICACION_DESPLAZADOS = 238;    
    const CODIGO_SUB_CLASIFICACION_DISCAPACITADOS = 239;    
    const CODIGO_SUB_CLASIFICACION_VICTIMAS = 240;
    const CODIGO_PROYECTO_APROBO_INICIO_FORMULACION = 2;
    const CODIGO_PROYECTO_FINALIZO_FORMULACION = 3;    
    const CODIGO_PROYECTO_REVISO_FORMULACION  = 4;
    const CODIGO_PROYECTO_APROBO_FORMULACION = 5;
    const CODIGO_SOLICITUD_FORMULACION_FINALIZADA = 7;
    const CODIGO_DIMENSIONES = 28;
    const CODIGO_TIPOLOGIA_ACTIVIDAD = 29;
    const CODIGO_ENFOQUE_POBLACIONAL_DIFERENCIAL = 30;
    const CODIGO_UPZ_UPR = 31;
    const CODIGO_IMPACTO_TERRITORIAL = 32;
    const CODIGO_ORIGEN_INICIATIVA = 33;
    const CODIGO_MODALIDAD_USO_EQUIPAMENTO = 34;
    const CODIGO_CATEGORIA_ACTIVIDAD_ESTIMULOS = 35;
    const CODIGO_TIPO_ESTIMULO_ACTIVIDAD_ESTIMULOS = 36;
    const CODIGO_SUBCAMPO_ARTES_ACTIVIDAD_ESTIMULOS = 37;
    const CODIGO_MODALIDAD_PARTICIPACION_ACTIVIDAD_ESTIMULOS = 38;
    const CODIGO_NOVEDAD_ESTIMULO_ACTIVIDAD_ESTIMULOS = 39;
    const CODIGO_TIPO_FUENTE = 42;
    const CODIGO_TIPO_RIESGO = 43;
    const CODIGO_TIPO_BIEN = 47;
    
    const CODIGO_META_CUANTITATIVA_ACTIVIDAD = 1752;
    const CODIGO_META_CUANTITATIVA_ASISTENCIA = 273;
    const CODIGO_META_CUANTITATIVA_ESTIMULO = 274;
    const CODIGO_META_CUANTITATIVA_JURADO = 1706;
    const CODIGO_META_CUANTITATIVA_PROCESOS = 7567;
    const CODIGO_META_CUANTITATIVA_BENEFICIARIOS = 7568;
    
    const CODIGO_META_CUALITATIVA = 275;
    const CODIGO_SECTOR = 44;
    const CODIGO_PROGRAMA = 45;
    const CODIGO_INSUMOS_MGA = 48;  
    const CODIGO_PROCESOS_PROYECTOS = 49;  
    const CODIGO_LOCALIZACION_NOMBRE = 50;  
    const CODIGO_SECTOR_BIS = 51;      
    const CODIGO_SUBPROGRAMA_PRESUPUESTAL = 52;
    const CODIGO_TIPO_TENDENCIA_DATOS = 53;
    const CODIGO_PLANTILLAS_RANGOS = 54;    
    const CODIGO_TIPO_INDICADOR_BIS=7569;

    const CODIGO_ETAPA_INVERSION = 271;
    const CODIGO_TIPO_PROCESO = 55;
    const CODIGO_TIPO_SIMBOLO = 56;
    const CODIGO_SIMBOLO_INICIO_FIN = 7784;
    const CODIGO_SIMBOLO_ACTIVIDAD = 7785;
    const CODIGO_SIMBOLO_DECISION = 7786;
    const CODIGO_SIMBOLO_DOCUMENTO= 7787;
    const CODIGO_SIMBOLO_MULTIDOCUMENTO= 7788;
    const CODIGO_SIMBOLO_CONECTOR = 7789;
    const CODIGO_SIMBOLO_CONECTOR_PAGINA = 7790;
    const CODIGO_SIMBOLO_INTERCONEXION = 7791;
    const CODIGO_SIMBOLO_BD = 7792;
    const CODIGO_SIMBOLO_PUNTO_CONTROL = 7793;
    const CODIGO_SIMBOLO_LINEA = 7794;

    const CODIGO_ESTADO_ELABORADO = 0;
    const CODIGO_ESTADO_REVISADO = 1;
    const CODIGO_ESTADO_APROBADO = 2;
    const CODIGO_ESTADO_AVALADO = 3;

    const CODIGO_POLITICA_TRANSVERSAL = 63;
    const CODIGO_UNIDADES_MEDIDA_INDICADOR = 64;
    
    const CODIGO_ANUALIZACION_SUMA = 77;
    const CODIGO_ANUALIZACION_CONSTANTE = 78;
    const CODIGO_ANUALIZACION_CRECIENTE = 79;
    const CODIGO_ANUALIZACION_DECRECIENTE = 80;

    const CODIGO_BARRIOS = 82;
    const CODIGO_GRUPOS_ETNICOS = 83;
    const CODIGO_GRUPOS_ETARIOS = 84;
    const CODIGO_CONDICION_POBLACIONAL = 85;

    const CODIGO_FINALIZO_ANTEPROYECTO = 1;
    const CODIGO_REVISO_ANTEPROYECTO = 2;
    const CODIGO_APROBO_ANTEPROYECTO = 3;

    const CODIGO_TABLA_INDICADORES = 1;
    const CODIGO_TABLA_POBLACION = 2;
    const CODIGO_TABLA_LOCALIZACION = 3;
    const CODIGO_TABLA_ACTIVIDADES = 4;
    const CODIGO_TABLA_ANUALIZACION_OBJETIVO = 5;

    const CODIGO_TABLA_INDICADORES_SEGUI = 1;
    const CODIGO_TABLA_ACTIVIDADES_SEGUI = 2;

    const CODIGO_MODALIDAD_ACTIVIDAD = 86;

    const CODIGO_SEGUIMIENTO_ENVIADO_A_OAP = 1;
    const CODIGO_SEGUIMIENTO_VALIDADO_POR_OAP = 2;

    const TIPO_ASISTENCIAS = [
        self::CODIGO_META_CUANTITATIVA_ACTIVIDAD,
        self::CODIGO_META_CUANTITATIVA_ASISTENCIA,
        self::CODIGO_META_CUANTITATIVA_BENEFICIARIOS
    ];  


    public static function getArrayForSelect()
    {
        return [
          self::PENDIENTE   =>  self::toString(self::PENDIENTE),
          self::APROBADO    =>  self::toString(self::APROBADO),
          self::DEVUELTO    =>  self::toString(self::DEVUELTO),
          self::CANCELADO   =>  self::toString(self::CANCELADO),
        ];
    }

     static function toString($codigo)
    {
        $estado = '';
        switch ($codigo) {
            case 0:
                $estado = 'Pendiente de revisión.';
            break;
            case 1:
                $estado = 'Aprobado';
            break;
            case 2:
                $estado = 'Devuelto';
            break;
            case 3:
                $estado = 'Cancelado';
            break;
            default:
                $estado = 'otra';
            break;
        }

        return $estado;
    }


    static function getMeses(){
        $meses = [
            '1'=>'01. ENERO',
            '2'=>'02. FEBRERO',
            '3'=>'03. MARZO',
            '4'=>'04. ABRIL',
            '5'=>'05. MAYO',
            '6'=>'06. JUNIO',
            '7'=>'07. JULIO',
            '8'=>'08. AGOSTO',
            '9'=>'09. SEPTIEMBRE',
            '10'=>'10. OCTUBRE',
            '11'=>'11. NOVIEMBRE',
            '12'=>'12. DICIEMBRE'
        ];
        return $meses;        
    }

    static function getTipoReporteSeguimiento(){
        $seguimientos = [
            '1'=>'SEGPLAN',
            '2'=>'SPI',
        ];
        return $seguimientos;        
    }    

    


    
}


