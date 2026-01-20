<?php

namespace App\Modulos\Estado;


class Estado
{
    const ACTIVO = 1; 
    const INACTIVO = 0;

    const CODIGO_TIPO_DOCUMENTO = 1;
    const CODIGO_CIUDAD = 2;
    const CODIGO_ETNIA = 3;
    const CODIGO_EPS = 4;
    const CODIGO_GENERO = 5;
    const CODIGO_AREAS = 6;    
    const CODIGO_DEPARTAMENTO = 7;
    const CODIGO_TIPO_SANGRE = 9;
    const CODIGO_TIPO_INSTITUCION = 10;
    const CODIGO_LIMITACIONES = 11;
    const CODIGO_CAPACIDADES = 12;
    const CODIGO_GRADOS = 13;
    const CODIGO_YEAR = 14;
    const TIPO_CONCEPTO = 16;
    const CODIGO_SITUACION_ACADEMICA = 15;
    const CODIGO_TIPOS_DE_CONCEPTO_GASTO=16;
    const TIPO_TARIFA=2486;
    const TIPO_OTRO=2485;
    const TIPO_TRABAJO=29;
    const MODULOS=30;
    const CODIGO_HORAS = 28;
    const TIPO_PERMISO = 27;
    const TIPO_PAGO = 31;
    const CODIGO_ANOTACIONES = 32;
    const CODIGO_MODULO = 30;
    const MODO_PAGO = 35;
    const CODIGO_TALLAS = 37;
    const ITEMS = 36;


    //Rolles
    const ROL_ADMIN = 1;
    const ROL_ACUDIENTE = 5;
    const ROL_OPFINAN = 14;

    const USUARIOS_FACTRURA_APROBDAS = [
        7,
        1380,
        3
    ];  

    const TIPO_ASISTENCIAS = [
        self::CODIGO_META_CUANTITATIVA_ACTIVIDAD,
        self::CODIGO_META_CUANTITATIVA_ASISTENCIA,
        self::CODIGO_META_CUANTITATIVA_BENEFICIARIOS
    ];  


    const PENDIENTE = 1; 
    const REVISION = 2;
    const DEVUELTO = 3;
    const CANCELADO = 4;
    const APROBADO = 5;

    public static function getArrayForSelect()
    {
        return [
          self::PENDIENTE   =>  self::toString(self::PENDIENTE),
          self::REVISION    =>  self::toString(self::REVISION),
          self::DEVUELTO    =>  self::toString(self::DEVUELTO),
          self::CANCELADO   =>  self::toString(self::CANCELADO),
          self::APROBADO    =>  self::toString(self::APROBADO),
        ];
    }

     static function toString($codigo)
    {
        $estado = '';
        switch ($codigo) {
            case 1:
                $estado = 'Pendiente de revisión.';
            break;
            case 2:
                $estado = 'En revisión';
            break;
            case 3:
                $estado = 'Devuelto';
            break;
            case 4:
                $estado = 'Cancelado';
            break;
            case 5:
                $estado = 'Aprobado';
            break;
            default:
                $estado = 'otra';
            break;
        }

        return $estado;
    }


    static function toStringRegistro($codigo)
    {
        $estado = '';
        switch ($codigo) {
            case 0:
                $estado = '<span class="label label-sm label-default "> <i class="fa fa-cog"></i> Sin Datos</span>';
            break;
            case 1:
                $estado = '<span class="label label-sm label-success "> <i class="fa fa-cog"></i> Con Datos</span>';
            break;
            default:
                $estado = 'otra';
            break;
        }

        return $estado;
    }


    static function toStringEstadoFactura($codigo)
    {
        $estado = '';
        switch ($codigo) {
            case 0:
                $estado = '<span class="label label-sm label-danger "> <i class="fa fa-minus"></i> Pendiente </span>';
            break;
            case 1:
                $estado = '<span class="label label-sm label-success "> <i class="fa fa-check"></i> Aprobado </span>';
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


    
    static function estadoEntrevista($idestado)
    {
        $estado = '';
        switch ($idestado) {
           
            
            case 3:
                $estado = '<span class="label label-warning"> Pendiente de Revisión </span>';
            break;

            case 1:
                $estado = '<span class="label label-success"> Aprobada </span>';
            break;

            case 0:
                $estado = '<span class="label label-danger"> No Aprobada </span>';
            break;

            default:
                $estado = "";
            break;
        }

        return $estado;
    }

    


    
}


