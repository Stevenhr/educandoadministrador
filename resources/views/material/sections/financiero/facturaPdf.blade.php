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
        font-size: 10pt;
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
    <thead style="border: 1px solid">

      <tr class="bordered">

        <td colspan="2" rowspan="1" class="col-1 text-center bordered"> 
          <img src="" alt=""/>
        </td>

        <td colspan="2"  rowspan="1"  class="col-1 bordered"> 
            <p class="m-0 p-0  pull-right titulo-tabla  text-center"> <b>COLEGIO FINLANDES JUAN PABLO II<br>RESOLUCION SEC. EDU. CUND.<br>007643 - 009599<br>NIT 1073155116-8<br>CARRERA 6 N 12A - 55 MADRID</b></p>
        </td>

        <td colspan="2" rowspan="1" class="col-1 text-center bordered"> 
          <img src="" alt=""/>
        </td>

        <td colspan="2"  rowspan="1"  class="col-1 bordered"> 
            <p class="m-0 p-0  pull-right titulo-tabla  text-center"> <b>COLEGIO FINLANDES JUAN PABLO II<br>RESOLUCION SEC. EDU. CUND.<br>007643 - 009599<br>NIT 1073155116-8<br>CARRERA 6 N 12A - 55 MADRID</b></p>
        </td>

        <td colspan="2" rowspan="1" class="col-1 text-center bordered"> 
          <img  src="" alt=""/>
        </td>

        <td colspan="2"  rowspan="1"  class="col-1 bordered"> 
            <p class="m-0 p-0  pull-right titulo-tabla  text-center"> <b>COLEGIO FINLANDES JUAN PABLO II<br>RESOLUCION SEC. EDU. CUND.<br>007643 - 009599<br>NIT 1073155116-8<br>CARRERA 6 N 12A - 55 MADRID</b></p>
        </td>
        
      </tr>

      <tbody class="bordered" style=" font-size:14">
        <tr class="bordered">

          <td colspan="2" rowspan="1" class="col-1 text-center bordered" height="50px">
  
          </td>
  
          <td colspan="2" rowspan="1" class="col-1 text-center bordered" height="50px">
              
          </td>

          <td colspan="2" rowspan="1" class="col-1 text-center bordered" height="50px">
  
          </td>
  
          <td colspan="2" rowspan="1" class="col-1 text-center bordered" height="50px">
              
          </td>

          <td colspan="2" rowspan="1" class="col-1 text-center bordered" height="50px">
  
          </td>
  
          <td colspan="2" rowspan="1" class="col-1 text-center bordered" height="50px">
              
          </td>

        </tr>

        <tr>
          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">CONVENIO-CUENTA</td>
          <td  Colspan="2" style="background:rgb(211, 133, 109);" class="col-1 text-center bordered titulo-tabla">622004984</td>

          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">CONVENIO-CUENTA</td>
          <td  Colspan="2" style="background:rgb(211, 133, 109);" class="col-1 text-center bordered titulo-tabla">622004984</td>

          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">CONVENIO-CUENTA</td>
          <td  Colspan="2" style="background:rgb(211, 133, 109);" class="col-1 text-center bordered titulo-tabla">622004984</td>
        </tr>

        <tr>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">IDENTIFICACIÓN</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12" style="background:rgb(211, 133, 109);">{{  $factura->matricula->matriculaDatosAdicionales->vc_num_documento_f2 }}</td>

          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">IDENTIFICACIÓN</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12" style="background:rgb(211, 133, 109);">{{  $factura->matricula->matriculaDatosAdicionales->vc_num_documento_f2 }}</td>

          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">IDENTIFICACIÓN</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12" style="background:rgb(211, 133, 109);">{{  $factura->matricula->matriculaDatosAdicionales->vc_num_documento_f2 }}</td>
        </tr>

        <tr>
          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">ACUDIENTE DEL ESTUDIANTE:</td>
          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">{{ $factura->matricula->matriculaDatosAdicionales->vc_primer_apellido_f2 }} {{ $factura->matricula->matriculaDatosAdicionales->vc_segundo_apellido_f2 }} {{ $factura->matricula->matriculaDatosAdicionales->name_f2 }} {{ $factura->matricula->matriculaDatosAdicionales->vc_segundo_nombre_f2 }}</td>

          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">ACUDIENTE DEL ESTUDIANTE:</td>
          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">{{ $factura->matricula->matriculaDatosAdicionales->vc_primer_apellido_f2 }} {{ $factura->matricula->matriculaDatosAdicionales->vc_segundo_apellido_f2 }} {{ $factura->matricula->matriculaDatosAdicionales->name_f2 }} {{ $factura->matricula->matriculaDatosAdicionales->vc_segundo_nombre_f2 }}</td>

          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">ACUDIENTE DEL ESTUDIANTE:</td>
          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">{{ $factura->matricula->matriculaDatosAdicionales->vc_primer_apellido_f2 }} {{ $factura->matricula->matriculaDatosAdicionales->vc_segundo_apellido_f2 }} {{ $factura->matricula->matriculaDatosAdicionales->name_f2 }} {{ $factura->matricula->matriculaDatosAdicionales->vc_segundo_nombre_f2 }}</td>
        </tr>

        <tr>
          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">GRADO</td>
          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">{{ $factura->matricula->grados->vc_parametro_detalle }}</td>

          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">GRADO</td>
          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">{{ $factura->matricula->grados->vc_parametro_detalle }}</td>

          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">GRADO</td>
          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">{{ $factura->matricula->grados->vc_parametro_detalle }}</td>
        </tr>

        <tr>
          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">FECHA DE ELABORACIÓN</td>
          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">{{ $factura->tt_fecha_registro }}</td>

          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">FECHA DE ELABORACIÓN</td>
          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">{{ $factura->tt_fecha_registro }}</td>

          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">FECHA DE ELABORACIÓN</td>
          <td  Colspan="2" class="col-1 text-center bordered titulo-tabla">{{ $factura->tt_fecha_registro }}</td>
        </tr>

        <tr>
          <td  Colspan="4" class="col-1 text-center bordered texto-tabla-12">CONTABILIDAD</td>

          <td  Colspan="4" class="col-1 text-center bordered texto-tabla-12">CONTABILIDAD</td>

          <td  Colspan="4" class="col-1 text-center bordered texto-tabla-12">CONTABILIDAD</td>
        </tr>

        <tr>
          <td Colspan="2" class="col-1 text-center bordered texto-tabla-12">CONCEPTO</td>
          <td Colspan="2" class="col-1 text-center bordered texto-tabla-12">VALOR</td>

          <td Colspan="2" class="col-1 text-center bordered texto-tabla-12">CONCEPTO</td>
          <td Colspan="2" class="col-1 text-center bordered texto-tabla-12">VALOR</td>

          <td Colspan="2" class="col-1 text-center bordered texto-tabla-12">CONCEPTO</td>
          <td Colspan="2" class="col-1 text-center bordered texto-tabla-12">VALOR</td>
        </tr>

        @if($factura)
          @foreach($factura->conceptofacturaPivot as $concepto)
            <tr>
                <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">{{ $concepto->vc_concepto }}</td>
                <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">{{ $concepto->pivot->i_valor_aplicado }}</td>

                <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">{{ $concepto->vc_concepto }}</td>
                <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">{{ $concepto->pivot->i_valor_aplicado }}</td>

                <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">{{ $concepto->vc_concepto }}</td>
                <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">{{ $concepto->pivot->i_valor_aplicado }}</td>
            </tr>
          @endforeach
        @endif

        <tr>
          <td  Colspan="1" class="col-1 text-center bordered texto-tabla-12">PAGUE HASTA</td>
          <td style="background:rgb(238, 255, 0);" Colspan="1" class="col-1 text-center bordered texto-tabla-12">LLENAR FECHA PAGO OJO</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">LLENAR valor total de pago OJO</td>

          <td  Colspan="1" class="col-1 text-center bordered texto-tabla-12">PAGUE HASTA</td>
          <td style="background:rgb(238, 255, 0);" Colspan="1" class="col-1 text-center bordered texto-tabla-12">LLENAR FECHA PAGO OJO</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">LLENAR valor total de pago OJO</td>

          <td  Colspan="1" class="col-1 text-center bordered texto-tabla-12">PAGUE HASTA</td>
          <td style="background:rgb(238, 255, 0);" Colspan="1" class="col-1 text-center bordered texto-tabla-12">LLENAR FECHA PAGO OJO</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">LLENAR valor total de pago OJO</td>
        </tr>

        <tr>
          <td style="background:rgb(211, 133, 109);" Colspan="4" class="col-1 text-center bordered texto-tabla-12">VERIFIQUE ESTOS DATOS</td>

          <td style="background:rgb(211, 133, 109);" Colspan="4" class="col-1 text-center bordered texto-tabla-12">VERIFIQUE ESTOS DATOS</td>

          <td style="background:rgb(211, 133, 109);" Colspan="4" class="col-1 text-center bordered texto-tabla-12">VERIFIQUE ESTOS DATOS</td>
        </tr>

        <tr>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">ACUDIENTE</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">LLENAR NOMBRE ACUDIENTE OJO</td>

          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">ACUDIENTE</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">LLENAR NOMBRE ACUDIENTE OJO</td>

          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">ACUDIENTE</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">LLENAR NOMBRE ACUDIENTE OJO</td>
        </tr>

        <tr>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">CC ACUDIENTE</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">LLENAR CC ACUDIENTE OJO</td>

          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">CC ACUDIENTE</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">LLENAR CC ACUDIENTE OJO</td>

          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">CC ACUDIENTE</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">LLENAR CC ACUDIENTE OJO</td>
        </tr>

        <tr>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">CORREO</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">LLENAR CORREO ACUDIENTE OJO</td>

          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">CORREO</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">LLENAR CORREO ACUDIENTE OJO</td>

          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">CORREO</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">LLENAR CORREO ACUDIENTE OJO</td>
        </tr>

        <tr>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">TELEFONO</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">LLENAR TELEFONO ACUDIENTE OJO</td>

          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">TELEFONO</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">LLENAR TELEFONO ACUDIENTE OJO</td>

          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">TELEFONO</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">LLENAR TELEFONO ACUDIENTE OJO</td>
        </tr>

        <tr>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">DIRECCIÓN</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">LLENAR DIRECCIÓN ACUDIENTE OJO</td>

          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">DIRECCIÓN</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">LLENAR DIRECCIÓN ACUDIENTE OJO</td>

          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">DIRECCIÓN</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-8">LLENAR DIRECCIÓN ACUDIENTE OJO</td>
        </tr>

        <tr>
          <td style="background:rgb(211, 133, 109);" Colspan="4" class="col-1 text-center bordered texto-tabla-12" height="50px"></td>

          <td style="background:rgb(211, 133, 109);" Colspan="4" class="col-1 text-center bordered texto-tabla-12" height="50px"></td>

          <td style="background:rgb(211, 133, 109);" Colspan="4" class="col-1 text-center bordered texto-tabla-12" height="50px"></td>
        </tr>

        <tr>
          <td Colspan="4" class="col-1 text-center bordered texto-tabla-12">PUNTOS DE PAGO</td>

          <td Colspan="4" class="col-1 text-center bordered texto-tabla-12">PUNTOS DE PAGO</td>

          <td Colspan="4" class="col-1 text-center bordered texto-tabla-12">PUNTOS DE PAGO</td>
        </tr>

        <tr>
          <td  Colspan="1" class="col-1 text-center bordered texto-tabla-8">Secretaria del Colegio</td>
          <td  Colspan="1" class="col-1 text-center bordered texto-tabla-8">BANCO AV VILLAS</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">PONER IMAGEN PSE OJO</td>

          <td  Colspan="1" class="col-1 text-center bordered texto-tabla-8">Secretaria del Colegio</td>
          <td  Colspan="1" class="col-1 text-center bordered texto-tabla-8">BANCO AV VILLAS</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">PONER IMAGEN PSE OJO</td>

          <td  Colspan="1" class="col-1 text-center bordered texto-tabla-8">Secretaria del Colegio</td>
          <td  Colspan="1" class="col-1 text-center bordered texto-tabla-8">BANCO AV VILLAS</td>
          <td  Colspan="2" class="col-1 text-center bordered texto-tabla-12">PONER IMAGEN PSE OJO</td>
        </tr>

        <tr>
          <td Colspan="4" class="col-1 text-center bordered texto-tabla-8" height="100px">SELLO DEL BANCO O COLEGIO</td>

          <td Colspan="4" class="col-1 text-center bordered texto-tabla-8" height="100px">SELLO DEL BANCO O COLEGIO</td>

          <td Colspan="4" class="col-1 text-center bordered texto-tabla-8" height="100px">SELLO DEL BANCO O COLEGIO</td>
        </tr>

        <tr>
          <td style="background:rgb(211, 133, 109);" Colspan="4" class="col-1 text-center bordered titulo-tabla">FAVOR ENVIAR COMPROBANTE DE PAGO AL WHATSAPP 3103895542</td>

          <td style="background:rgb(211, 133, 109);" Colspan="4" class="col-1 text-center bordered titulo-tabla">FAVOR ENVIAR COMPROBANTE DE PAGO AL WHATSAPP 3103895542</td>

          <td style="background:rgb(211, 133, 109);" Colspan="4" class="col-1 text-center bordered titulo-tabla">FAVOR ENVIAR COMPROBANTE DE PAGO AL WHATSAPP 3103895542</td>
        </tr>
  
      </tbody>
  
    </thead>
  </table>
</body>
</html>