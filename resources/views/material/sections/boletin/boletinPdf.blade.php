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
        font-size: 8pt;
        font-weight: bold;
        text-align: center;       
      }
      .texto-tabla-8{
        font-size: 8pt;
      }

      .texto-tabla-12{
        font-size: 14pt;
        font-weight: bold;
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
  @php 
  use App\Modulos\Configuracion\Configuracion;
  @endphp 
  <table style="width: 100%;">
    <thead style="border: 1px solid{{ env('BG-HEADER') }}; " >

        <tr class="bordered">
            <td width="80px" colspan="2" rowspan="4" class="col-1 text-center bordered" > 
    
                <img width="80px" height="80px"/>
              
            </td>
             <td colspan="8" class="col-11 bordered" > 
    
                <p class="m-0 p-0  pull-right texto-tabla-8  text-center"> <b>COLEGIO FINLANDES JUAN PABLO II</b><br>MADRID - CUNDINAMARCA</p>
    
             </td> 
          
        </tr>
        <tr class="bordered">
            <td colspan="6" rowspan="2" class="col-11 bordered"> 
        
                <p class="m-0 p-0  pull-right texto-tabla-12  text-center"> <b>BOLETÍN ACADÉMICO</b><br></p>

            </td>
            
            <td colspan="2" class="bordered"> 
        
                <b><p class="m-0 p-0  pull-right texto-tabla-8  text-center">{{$matricula->vc_codigo_matricula}}</p></b>

            </td>

        </tr>
        
        <tr class="bordered">
            <td colspan="2" class="bordered"> 
        
                <p class="m-0 p-0  pull-right texto-tabla-8  text-center"> Fecha </p>

            </td>
        </tr>
    </thead>
  </table>
  <br>
  <table style="width: 100%;">
    <tbody class="bordered" style=" font-size:14">
      <tr class="bordered">
        <td  Colspan="4" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;"> <b>Estudiante:</b>  {{$estudiante->FullApellidos}}</td>
        <td  Colspan="4" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;"> <b>Grado:</b> {{ $matricula->grados->vc_parametro_detalle }} </td>
        <td  Colspan="4" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;"> <b>Grupo: </b> {{ $grupo->vc_descripcion }} </td>
      </tr>

      <tr class="bordered">
        <td  Colspan="4" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;"> <b>Documento:</b> {{$estudiante->i_cedula}}</td>
        <td  Colspan="8" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;"> <b>Sede:</b>Primaria</td>
      </tr>
    </tbody>
  </table>
  <br>

  

  


  <table style="width: 100%;">
    <tbody class="bordered" style=" font-size:14">
      <tr class="bordered">
        <td Colspan="2" style="text-align: left; font-weight: bold;"> <b>AREAS / ASIGNATURAS</b></td>
        <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>P1</b></td>
        <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>P2</b></td>
        <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>P3</b></td>
        <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>INA</b></td>
        <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>IHS</b></td>
        <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>SER</b></td>
        <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>SAB</b></td>
        <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>SAHA</b></td>
        <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>NOTA</b></td>
        <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>Desempeño</b></td>
      </tr>
      
            @foreach($areasInfo  as $key =>  $area)
                      
                  <tr class="bordered">
                    <td Colspan="10" style="text-align: left; font-weight: bold;"> <b>{{ $key }}</b></td>
                    <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>4,5</b></td>
                    <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>Superior</b></td>
                  </tr>
                  @foreach($area  as $key =>  $asignatura)
                 
                    <tr class="bordered">
                      <td Colspan="2" style="text-align: left; font-weight: bold;"> <b>* {{$asignatura['nom_asignatura']}}</b></td>
                      <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>4,0</b></td>
                      <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>4,2</b></td>
                      <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>4,2</b></td>
                      <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>0</b></td>
                      <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>2</b></td>
                      <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>4,6</b></td>
                      <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>4,5</b></td>
                      <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>4,5</b></td>
                      <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>4,3</b></td>
                      <td Colspan="1" style="text-align: center; font-weight: bold;"> <b>70%</b></td>
                    </tr>

                    
                    @foreach($asignatura['asignatura']->logros->where('i_fk_id_grado',$matricula->grados->i_pk_id)  as $key =>  $logro)
                      <tr class="bordered">

                        <td Colspan="12" style="text-align: left;">
                          @if($logro->i_fk_id_modulo==2525)
                          MÓDULO UNO: - {{  $logro->tx_logro }} <br>
                          @endif
                        
                          @if($logro->i_fk_id_modulo==2526)
                          MÓDULO DOS: - {{  $logro->tx_logro }} <br>
                          @endif
                        
                        
                          @if($logro->i_fk_id_modulo==2527)
                          MÓDULO TRES: - {{  $logro->tx_logro }} <br>
                          @endif
                        
                        </td>
                      </tr>
                    @ENDforeach

                  @ENDforeach
            @ENDforeach
    </tbody>
  </table>
  <br>
  <br>
  <table style="width: 100%;">
    <tbody class="bordered" style=" font-size:14">
      <tr>
        <td Colspan="12" style="text-align: center; font-weight: bold;"> <b>PUESTO y PROMEDIO DEL ESTUDIANTE = 4 | 4,5</b></td>  
      </tr>
    </tbody>
  </table>
  <br>
  <br>

  <table style="width: 100%;">
    <tbody class="bordered" style=" font-size:14">
      <tr class="bordered">
        <td Colspan="12" style="text-align: left; font-weight: bold;"> <b>Observaciones</b></td>  
      </tr>
      <tr class="bordered">
        <td Colspan="12" style="text-align: left;">Observación numero 1</td>  
      </tr>
      <tr class="bordered">
        <td Colspan="12" style="text-align: left;">Observacion numero 2</td>  
      </tr>
    </tbody>
  </table>
  <br>
  <table style="width: 100%;">
    <tbody class="bordered" style=" font-size:14">
      <tr class="bordered">
        <td Colspan="12" style="text-align: left; font-weight: bold;"> <b>Escala de desempeño nacional</b></td>  
        <td Colspan="12" style="text-align: center;">Bajo: 1.0 a 3.4</td>  
        <td Colspan="12" style="text-align: center;">Basico: 3.5 a 3.9</td>
        <td Colspan="12" style="text-align: center;">Alto: 4.0 a 4.5</td>
        <td Colspan="12" style="text-align: center;">Superior: 4.6 a 5.0</td>  
      </tr>
    </tbody>
  </table>
  <br>
  <br>
  <table style="width: 100%;">
    <tbody class="bordered" style=" font-size:14">
      <tr class="bordered">
        <td Colspan="12" style="text-align: center; font-weight: bold;"> <b>Imagen Firma Director de Grado</b></td>  
        <td Colspan="12" style="text-align: center;"><b>Imagen Firma Coordinación Academica</b></td>   
        <td Colspan="12" style="text-align: center;"><b>Imagen Firma Rectoria</b></td>
      </tr>
      <tr class="bordered">
        <td Colspan="12" style="text-align: center; font-weight: bold;"> <b>Firma Director de Grado</b></td>  
        <td Colspan="12" style="text-align: center;"><b>Firma Coordinación Academica</b></td>   
        <td Colspan="12" style="text-align: center;"><b>Firma Rectoria</b></td>
      </tr>
    </tbody>
  </table>
</body>
</html>