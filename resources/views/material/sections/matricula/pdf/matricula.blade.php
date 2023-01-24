<!DOCTYPE html>
<html lang="es-co">

<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <title>Reporte de articulación.</title>
    <link type="text/css" rel="stylesheet" href="{{ asset('css/fotomultas.css') }}" />
    <meta name="author" content="Andrés Herrera García">
    <meta name="description" content="PDF de una fotomulta">
    <meta name="keywords" content="fotomulta, comparendo">
</head>
<style type="text/css">
    @media print {
        @page {
            size: folio;
            margin: 5px;
        }
    }

    * {
        font-family: Helvetica, Arial, sans-serif;
        font-size: 9pt;
    }

    caption {
        background-color: #F7F7F7;
        border-color: #959594;
        border-style: solid;
        border-width: 1px;
    }

    .bordered td {
        border-color: #959594;
        border-style: solid ;
        border-width: 1px;
    }
    p {
        margin: 1pt;
    }

    table {
        border-collapse: collapse;
        border-spacing: 0; }

      td,
      th {
        padding: 0; }  
      table {
        background-color: transparent; }

      caption {
        padding-top: 8px;
        padding-bottom: 8px;
        color: #777777;
        text-align: left; }

      th {
        text-align: left; }

    

    body{
        /*font-family: Arial ,sans-serif;*/
        font-family: DejaVu Sans;   
      }

    .bg-idartes{
        background: {{ env('BG-HEADER') }};
      } 
    .bg-tabla-head-a{
    background-color: {{env('BG-TABLA-HEAD-A')}};
    }
    .bg-tabla-content-a{
    background-color: {{env('BG-TABLA-CONTENT-A')}};
    } 

    .titulo-seccion, .subtitulo-paso, td > span.bold{
        font-size: 12pt;
        font-weight: bold;
      }
      .titulo-paso{
        font-size: 13pt;
        font-weight: bold;
      }
      .titulo-campo, td > label{
        font-size: 10pt;
        font-weight: bold;
      }  
      .texto-campo, td > p{
        font-size: 9pt;
        margin: 3px;
      } 
      .titulo-tabla{
        font-size: 9pt;
        font-weight: bold;        
      }
      .texto-tabla-8{
        font-size: 8pt;
      } 
      .texto-tabla-7{
        font-size: 7pt;
      }        
      .texto-cifras-tabla-6{
        font-size: 6pt;
      }  
      .texto-cifras-tabla-5{
        font-size: 5pt;
      }  
      .texto-blanco{
        color: {{env('TABLA-BORDER-BLANCO')}};
      } 
      .bold{
        font-weight: bold;           
      }
      .text-left {
        text-align: left; }

      .text-right {
        text-align: right; }

      .text-center {
        text-align: center; }

      .text-justify {
        text-align: justify; }

      .text-nowrap {
        white-space: nowrap; }

      .text-lowercase {
        text-transform: lowercase; }

      .text-uppercase, .initialism, .uppercase {
        text-transform: uppercase; }

      .text-capitalize, .capitalize {
        text-transform: capitalize; }    
    

    .table {
        width: 100%;
        max-width: 100%;
        margin-bottom: 20px; }
        .table > thead > tr > th,
        .table > thead > tr > td,
        .table > tbody > tr > th,
        .table > tbody > tr > td,
        .table > tfoot > tr > th,
        .table > tfoot > tr > td {
          padding: 2px;
          line-height: 1.42857;
          vertical-align: top;
          border-top: 1px solid {{env('TABLA-BORDER')}}; }
        .table > thead > tr > th {
          vertical-align: bottom;
          border-bottom: 2px solid {{env('TABLA-BORDER')}}; }
        .table > caption + thead > tr:first-child > th,
        .table > caption + thead > tr:first-child > td,
        .table > colgroup + thead > tr:first-child > th,
        .table > colgroup + thead > tr:first-child > td,
        .table > thead:first-child > tr:first-child > th,
        .table > thead:first-child > tr:first-child > td {
          border-top: 0; }
        .table > tbody + tbody {
          border-top: 1px solid {{env('TABLA-BORDER')}}; }
        .table .table {
          background-color: #fff; }

        .table-bordered > thead.head-principal > tr > th,
        .table-bordered > thead.head-principal > tr > td{
          border: 1px solid{{ env('BG-HEADER') }}; 
        }

        footer {
                position: fixed; 
                bottom: -25px; 
                left: 0px; 
                right: 0px;
                height: 50px; 
                text-align: center;
                line-height: 35px;
            }
</style>
<body>

<br>
@php 
use App\Modulos\Configuracion\Configuracion;
@endphp 


  <table style="width: 100%;" >
            
  <thead style="border: 1px solid{{ env('BG-HEADER') }}; " >

    <tr class="bordered">
      <td colspan="1" rowspan="4" class="col-1 text-center bordered" > 

        <img width="80px" height="80px" src="data:image/png;base64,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" alt="" width="200px"  HEIGHT="200px"/>
          
      </td>
      <td colspan="8"  rowspan="2"  class="col-9 bordered" > 

          <p class="m-0 p-0  pull-right texto-tabla-8  text-center"> <b>COLEGIO FINLANDES JUAN PABLO II</b></p>

      </td> 
      <td colspan="3" class="col-3 bordered" >

          <p class="m-0 p-0 pull-right">Código: F-GD-03</p>

      </td>
    </tr>

    <tr class="bordered" >  
      
      <td colspan="3" class="col-3 bordered" > 

          <p class="m-0 p-0  pull-right texto-tabla-8"> Fecha:  12/12/2020</p>

      </td>      
    </tr>  

    <tr class="bordered">  
      <td colspan="8" rowspan="2"  class="col-8 bordered" > 

          <p class="m-0 p-0  pull-right texto-tabla-8 text-center"> <b>HOJA DE MATRICULA</b></p>

      </td> 
      <td colspan="3" class="col-3 bordered" > 

          <p class="m-0 p-0  pull-right texto-tabla-8"> Versión: 2</p>

      </td>      
    </tr>  

    <tr class="bordered">  
      <td colspan="3" class="col-3 bordered" > 

          <p class="m-0 p-0  pull-right texto-tabla-8">  Folio: 1 </p>

      </td>      
    </tr>

    <tr style="background-color:#FFFFFF">
          <td Colspan="12" style="">            
              <br>
          </td>
      </tr>
  </thead>
  <tbody class="bordered" style=" font-size:14">
            <tr  >
              <td  Colspan="12" style="background:#bae9ff; width: 20%; height: 20pt; text-align: center; font-weight: bold;"> <b>HOJA DE MATRICULA {{$data->i_pk_id}}</b> <br> AÑO ELECTIVO 2023</td>
            </tr>
            <tr  >
              <td  Colspan="5" style="width: 20%; height: 15pt; text-align: center"></td>
              <td  Colspan="2" style="width: 20%; height: 15pt; text-align: center"><img src="{{$data->matriculaDatos->vc_imagen_foto}}" alt="" width="150px"  HEIGHT="150px"/></td>
              <td  Colspan="5" style="width: 20%; height: 15pt; text-align: center"></td>
            </tr>
            <tr>
              <td  Colspan="5" style="width: 20%; height: 15pt; text-align: right; font-weight: bold;">INSTITUCIÓN</td>
              <td  Colspan="7" style="width: 20%; height: 15pt; text-align: center">COLEGIO FINLANDES JUAN PABLO II INSTITUCION EDUCATIVA PRIVADA</td>
            </tr>
            <tr>
              <td  Colspan="5" style="width: 20%; height: 15pt; text-align: right; font-weight: bold;">DANE</td>
              <td  Colspan="7" style="width: 20%; height: 15pt; text-align: center">325430001368</td>
            </tr>
            <tr>
              <td  Colspan="5" style="width: 20%; height: 15pt; text-align: right; font-weight: bold;">JORNADA</td>
              <td  Colspan="7" style="width: 20%; height: 15pt; text-align: center">UNICA</td>
            </tr>
            <tr>
              <td  Colspan="5" style="width: 20%; height: 15pt; text-align: right; font-weight: bold;">GRADO A CURSAR AÑO 2023:</td>
              <td  Colspan="7" style="width: 20%; height: 15pt; text-align: center">{{$data->grados->vc_parametro_detalle}}</td>
            </tr>
            
  </tbody>


  <tbody class="bordered" style=" font-size:14">
            <tr  >
              <td  Colspan="12" style="background:#d9fbe5; width: 20%; height: 20pt; text-align: center; font-weight: bold;"> 1. DATOS DEL ESTUDIANTE</td>
            </tr>
            <tr style="    background: cornsilk;  font-size:14">
              <td  Colspan="12" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;">1.1 DATOS DEL ESTUDIANTE</td>
            </tr>
            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Tipo de documento</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->tipoDocumento->vc_parametro_detalle}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Numero de documento</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->vc_num_documento}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Primer Apellido</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->vc_primer_apellido}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Segundo Apellido</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->vc_segundo_apellido}}</td>
            </tr>


            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Primer Nombre</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->name}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Segundo Nombre</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->vc_segundo_nombre}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Departamento Expedición</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->departamento->vc_parametro_detalle}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Municipio Expedición</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->municipio->vc_parametro_detalle}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Genero</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->genero->vc_parametro_detalle}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Fecha de nacimiento</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->dt_fecha_nacimiento}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Departamento Nacimiento</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->departamento_naci->vc_parametro_detalle}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Municipio Nacimiento</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->municipio_naci->vc_parametro_detalle}}</td>
            </tr>

            <tr style="    background: cornsilk;  font-size:14">
              <td  Colspan="12" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;">1.2 DIRECCIÓN RECIDENCIA DEL ESTUDIANTE</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Dirección</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->vc_direccion}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Departamento Residencia</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->departamento_reci->vc_parametro_detalle}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Municipio Residencia</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->municipio_reci->vc_parametro_detalle}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Basrrio Residencia</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->vc_barrio}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Zona</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->vc_zona}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Telefono</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->vc_telefono}}</td>
            </tr>

            <tr style="    background: cornsilk;  font-size:14">
              <td  Colspan="12" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;">1.3 AFILIACIÓN SISTEMA DE SALUD</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">EPS</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->eps->vc_parametro_detalle}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">IPS</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->vc_ips}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">ARS</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->vc_ars}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Tipo de sangre</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->tipoSangre->vc_parametro_detalle}}</td>
            </tr>

            <tr style="    background: cornsilk;  font-size:14">
              <td  Colspan="12" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;">1.4 DESPLAZAMIENTO DEL ESTUDIANTE</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Población victima del conflicto </td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{ ($data->matriculaDatos->i_poblacion_victima==1) ?  'No' : 'Si' }}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Fecha de expulsión</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->dt_fecha_expulsion}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Departamento expulsión</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{(isset($data->matriculaDatos->departamento_expu))?$data->matriculaDatos->departamento_expu->vc_parametro_detalle:'N.A'}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Municipio expulsión</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{(isset($data->matriculaDatos->municipio_expu))?$data->matriculaDatos->municipio_expu->vc_parametro_detalle:'N.A'}}</td>
            </tr>

            <tr style="    background: cornsilk;  font-size:14">
              <td  Colspan="12" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;">1.5 SITUACIÓN SOCIOECONOMICA</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">SISBEN</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{ ($data->matriculaDatos->i_sisben==1) ?  'No' : 'Si' }}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Numero de SISBEN</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->vc_num_sisben}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Numero de carnet</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->vc_num_carnet_sisben}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Nivel de SISBEN</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->i_nivel_sisben + 1}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Estrato</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->i_estrato + 1}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center"></td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center"></td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Alumno madre cabeza de familia?</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{Configuracion::respuestaSN2($data->matriculaDatos->i_p1_alumno_madre)}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Beneficiarios hijos dependientes madre cabeza de familia?</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{Configuracion::respuestaSN2($data->matriculaDatos->i_p2_beneficiario_madre)}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Beneficiarios veteranos fuerza publica?</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{Configuracion::respuestaSN2($data->matriculaDatos->i_p2_beneficiario_vetera)}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Beneficiarios héroes nación</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{Configuracion::respuestaSN2($data->matriculaDatos->i_p2_beneficiario_heroe)}}</td>
            </tr>

            <tr style="    background: cornsilk;  font-size:14">
              <td  Colspan="12" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;">1.6 TERRITORIALIDAD DEL ESTUDIANTE</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Resguardo?</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{Configuracion::respuestaSN2($data->matriculaDatos->i_resguardo)}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Etnia</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{($data->matriculaDatos->i_etnia)?$data->matriculaDatos->etnia->vc_parametro_detalle:''}}</td>
            </tr>
  </tbody>


  <tbody class="bordered" style=" font-size:14">
            <tr  >
              <td  Colspan="12" style="background:#d9fbe5; width: 20%; height: 20pt; text-align: center; font-weight: bold;"> 2. HISTORIA ACADEMICA</td>
            </tr>
            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center; font-weight: bold;">GRADO</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center; font-weight: bold;">AÑO</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center; font-weight: bold;">INSTITUCIÓN</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center; font-weight: bold;">TIPO DE INSTITUCIÓN</td>
            </tr>

            @foreach($data->matriculaDatosAcademicos as $academico)      
              <tr>
                <td  Colspan="3" style="width: 20%; height: 15pt;">{{$academico->grados->vc_parametro_detalle}}</td>
                <td  Colspan="3" style="width: 20%; height: 15pt;">{{$academico->vc_year}}</td>
                <td  Colspan="3" style="width: 20%; height: 15pt;">{{$academico->vc_institucion}}</td>
                <td  Colspan="3" style="width: 20%; height: 15pt;">{{$academico->tipo_institucion->vc_parametro_detalle}}</td>
              </tr>
            @endforeach
           
            
  </tbody>

  <tbody class="bordered" style=" font-size:14">
            <tr  >
              <td  Colspan="12" style="background:#d9fbe5; width: 20%; height: 20pt; text-align: center; font-weight: bold;"> 3. INFORMACIÓN ADICIONAL</td>
            </tr>
            <tr style="    background: cornsilk;  font-size:14">
              <td  Colspan="12" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;">3.1 Discapacidad o Capacidades Excepcionales (Anexar soporte médico – especialista):</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt;">Limitaciones</td>
              <td  Colspan="3" style="width: 20%; height: 15pt;">
                @if($datosComple['limitaciones'])
                @foreach($datosComple['limitaciones'] as $limit)
                  {{$limit}},
                @endforeach
                @endif
              </td>
              <td  Colspan="3" style="width: 20%; height: 15pt;">Capacidades</td>
              <td  Colspan="3" style="width: 20%; height: 15pt;">
                @if($datosComple['capacidades'])
                @foreach($datosComple['capacidades'] as $limit)
                  {{$limit}},
                @endforeach
                @endif
              </td>
            </tr>

            <tr style="    background: cornsilk;  font-size:14">
              <td  Colspan="12" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;">3.2 Información de Salud:</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: pt;">Problematicas de salud presentadas por el estudiante </td>
              <td  Colspan="9" style="width: 20%; height: pt;">{{$data->matriculaDatosAdicionales->tx_problematicas}}</td>
            </tr>

            <tr style="    background: cornsilk;  font-size:14">
              <td  Colspan="12" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;">3.3 Información adcional de la matricula ::</td>
            </tr>
            <tr>
              <td  Colspan="3" style="width: 20%; height: pt;">Proviene del un colegio privado</td>
              <td  Colspan="3" style="width: 20%; height: pt;">Proviene de otro municipio</td>
              <td  Colspan="3" style="width: 20%; height: pt;">Institucion de bienestar</td>
              <td  Colspan="3" style="width: 20%; height: pt;">Situación academica </td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: pt;">{{Configuracion::respuestaSN($data->matriculaDatosAdicionales->vc_sector_privado)}}, - {{$data->matriculaDatosAdicionales->vc_sector_privado_cual}}</td>
              <td  Colspan="3" style="width: 20%; height: pt;">{{Configuracion::respuestaSN($data->matriculaDatosAdicionales->vc_otro_municipio)}}, - {{$data->matriculaDatosAdicionales->vc_otro_municipio_cual}}</td>
              <td  Colspan="3" style="width: 20%; height: pt;">{{Configuracion::respuestaSN($data->matriculaDatosAdicionales->vc_institu_bienestar)}}, - {{$data->matriculaDatosAdicionales->vc_institu_bienestar_cual}}</td>
              <td  Colspan="3" style="width: 20%; height: pt;">{{$data->matriculaDatosAdicionales->vc_situa_anterior}}</td>
            </tr>

            <tr style="    background: cornsilk;  font-size:14">
              <td  Colspan="12" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;">3.4 Familiar Uno:</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Tipo de documento</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->tipo_documento1->vc_parametro_detalle}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Numero de documento</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_num_documento_f1}}</td>
            </tr>
            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Departamento de Expedición</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->departamento1->vc_parametro_detalle}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Municipio de Expedición</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->municipio1->vc_parametro_detalle}}</td>
            </tr>
            
            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Primer Apellido</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_primer_apellido_f1}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Segundo Apellido</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_segundo_apellido_f1}}</td>
            </tr>


            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Primer Nombre</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->name_f1}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Segundo Nombre</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_segundo_nombre_f1}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Dirección Residencia</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_direccion_f1}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Numero Telefonico</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_telefono_f1}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Numero Celular</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_celular_f1}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Parentesco</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_parentesco_f1}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Pais (Si es extranjero)</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_pais_f1}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Fecha de vencimiento (Si es extranjero)</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->d_fecha_vencimiento_f1}}</td>
            </tr>


            <tr style="    background: cornsilk;  font-size:14">
              <td  Colspan="12" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;">3.5 Familiar Dos:</td>
            </tr>
            
            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Tipo de documento</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->tipo_documento2->vc_parametro_detalle}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Numero de documento</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_num_documento_f2}}</td>
            </tr>
            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Departamento de Expedición</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->departamento2->vc_parametro_detalle}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Municipio de Expedición</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->municipio2->vc_parametro_detalle}}</td>
            </tr>
            
            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Primer Apellido</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_primer_apellido_f2}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Segundo Apellido</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_segundo_apellido_f2}}</td>
            </tr>


            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Primer Nombre</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->name_f2}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Segundo Nombre</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_segundo_nombre_f2}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Dirección Residencia</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_direccion_f2}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Numero Telefonico</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_telefono_f2}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Numero Celular</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_celular_f2}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Parentesco</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_parentesco_f2}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Pais (Si es extranjero)</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->vc_pais_f2}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">Fecha de vencimiento (Si es extranjero)</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatosAdicionales->d_fecha_vencimiento_f2}}</td>
            </tr>

            <tr  >
              <td  Colspan="12" style="background:#bae9ff; width: 20%; height: 20pt; text-align: center; font-weight: bold;"><br>
              
                ACEPTAMOS CUMPLIR CON EL PROYECTO EDUCATIVO INSTITUCIONAL (PEI), EL MANUAL DE CONVIVENCIA Y DEMÁS DISPOSICIONES.

                Con la firma de esta matrícula acepto y me comprometo a cumplir con el Manual de Convivencia y demás normas y disposiciones del Colegio Finlandés Juan Pablo II.

                También he leído al respaldo de esta página los deberes de los estudiantes y los padres consagrados en el Manual de Convivencia. 

                Certificamos que la información entregada es verdadera y legal.

                En caso de información falsa se hará el debido proceso jurídico.
                <br>
              </td>
            </tr>


            <tr>
              <td  Colspan="6" style="width: 20%; height: 20pt; text-align: center"><br><br><br>__________________________</td>
              <td  Colspan="6"  style="width: 20%; height: 20pt; text-align: center"><br><br><br>___________________________</td>
            </tr>
            <tr>
              <td  Colspan="6" style="width: 20%; height: 20pt; text-align: center">Firma del Alumno</td>
              <td  Colspan="6"  style="width: 20%; height: 20pt; text-align: center">Firma del Padre o Acudiente</td>
            </tr>

            <tr>
              <td  Colspan="6" style="width: 20%; height: 20pt; text-align: center"><br><br><br>__________________________</td>
              <td  Colspan="6"  style="width: 20%; height: 20pt; text-align: center"><br><br><br>___________________________</td>
            </tr>
            <tr>
              <td  Colspan="6" style="width: 20%; height: 20pt; text-align: center">Firma del Rector(a)</td>
              <td  Colspan="6"  style="width: 20%; height: 20pt; text-align: center">Firma de la secretaria</td>
            </tr>
            
  </tbody>


 


  </table>

  <footer>
  <small>Este es un documento controlado, una vez se descargue, se considera COPIA NO CONTROLADA </small>
  </footer>
</body>
</html>