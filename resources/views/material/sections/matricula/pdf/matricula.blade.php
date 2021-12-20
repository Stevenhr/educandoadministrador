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

        <img width="80px" height="80px" src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAoHBwgHBgoICAgLCgoLDhgQDg0NDh0VFhEYIx8lJCIfIiEmKzcvJik0KSEiMEExNDk7Pj4+JS5ESUM8SDc9Pjv/2wBDAQoLCw4NDhwQEBw7KCIoOzs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozv/wAARCAB8AFADASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwD2CiiigDM07xJo+rahc6fY3yT3VqSJo1BBTBweo9eKLzxJo9hrEGkXV8kV9chTFCQcvkkDtjqDXm3wx/5Kf4p/35v/AEdR42/5Lh4c/wBy3/8ARr1t7Nc1gPSL/wAS6Rpl6ljc3g+1yDctvFG0shHrtQE4/Co7rxZoNlpcWqXGpRJZzSeWkuCQX5yuAMg8Hg+led/DCSS7+JfiW5vSWvMSD5uoHm4I/DCimfFoaXD4antNO3CZNbEl2pzgSyQs2RnjoR0o9mublA9K03xPo+r3CwWN2ZpGXco8l1BHrkgCq0/jjw3bvMr6ohW3cJNJHG7xxsTgBnUFQc+prJtm8QRfDqeSSSzKropNr9mRxIG8r5ckkjOPTvXEeD0iPwO8SFgMmaTP1CR4/WkoJge0QzRXMKTwSJLFIoZHRsqwPQg96fXDfB6S4f4f23nFiqzSLFn+7u/x3V3NRJWdgCiijoCTwB1JqQOXg+H2jWmp3WpWc1/a3N27NM8F0ybtzbiOO2alk8C6PPrFjq1w13cXtiFEUstwWJwxYZ9eWP4U+58Z6Vb362wLyR9HnTlVPt6j6frW5b3EN3Cs1vKksbdGQ5FbzhVgk5Jq5jTr0qjahJNow7nwVpM2utrlu1zYag4xJNaS7PMHfcCCD09KbqPgTQtV0oabdQzNF9o+0u/nHfJKQQWZjyTg/wAvSuiorLmZsY2n+GbfTXhMOoak8cC7Uhlu2aPGMAFTxjFZ7/DrQTDdWsP2u2sryQSXFnBOVikIOenUdOgIrqaztV12w0eMm5lDS4+WFDlj/h+NVBTnK0dWROcaceaTsi1ZWVtptlFZ2cKwW8K7Y40HCip6zNH1+z1qP9y3lzAfNCx+YfT1FadKcJQlyyVmFOpCpHmg7oK5jxy14mnwtDMy2zMUlReMnqM+3WunrP161F7od5DjJ8suv1XkfyrTDTUK0ZPuYYym6mHnFb2PKHp1vfXdhJ5lpcSQN3KMRn6+tNaoXr7BJSVmfEU207o34PH2uQAK7QXH/XSLn/x3FWD8Q9ZMasLK0UOSFbYxyR1x83vWBpkXmXO4BwyFSsg+7GdwG5vYZz26V1F5aWMFjM1u9wJoI5HG9nKtt4YYPyjOccAdeK+RzfNsHl+JjRdHmb36H1GBoYnE0XP2rRj3XjDXL0FWvDEp/hhUJ+o5/WsvczsWZizHkknJNLeQLbXssCq6iNio39T701a+poql7NSpqyep89iJ1HJqo7tF2wWZ7yFLdmWZnCoVOCCTxXrUQYRjcxc/3j39/wCteceEIPO12JsZEKNJ+QwP1Ir0oDAAHQV4eaTvUUeyPdySnalKfd/kFAUNlSMgjBopQQvJ4AGTXknunjMy7JGX+6SKrvWzLbwySM237xJ61A1nB/d/U16UeJsCv5vu/wCCeRHhLMO8fv8A+AZcU3kzK5XeoOSh6MPQ+xqaLXrqW6nt5beXZAd4kcna/QKM5ycDBGe6g9qvDSfNhaZLd2jU4LDJxWXYzRXt9NafZZIxDjazscNn+VcWNx2W46cKs4v3d9N1956OGyXH4WMqfNG8tFr1+4QEtySSfeplrQk01bdgssLISMjJPIpVtIf7v6mvQlxNgdrS+7/gnBLhPMHqnH7/APgG74DTOo3L9xCB+bD/AArvK4rwascOozqowWhJ69cEGu1rzquMp4ybq09vM7sPgauBpqjVtfy8wqnq8/2fSLqUHBEZUH3PH9auVleJ226BMSQBuXJP1FcteTjSk12Z20EnVin3Rwh61G1KZIz/ABr+dMLKf4h+dfIpH2cZx7mzZxz2enBmnjEc3zKhOc8VQhWOykkuYI1MhBJ/2jWZem6khWO2l2jdkgtx0I/rWYlxfjVHsNkhj2ZD9FH4/wCeRXu5bXhThy1db3u+y6WPj83y3FV8SpwnpdW/4JtyarPqd05mBGwYXjgD0qRarWqyLFiYgtmrII9a8eqkptLU+roL2NJQnNNrqanh+byNatj2Zth/Hj+td8v3R69683sGxf2+CM+auPzFekDv/vH+dexlUn7OS8zwc15XUjJPoLVHW9O/tfRLuwGN0qfJn+8OR+oFXqK9ZpSVmeQ0mrM8M8p4ZWilQpIjFWUjkEdRVqKvRfEvhCDWmN3assF7j5s/dl+vofeuCudPu9NnMF5A8Ljsw4P0PevBrUJUnrseTUpSpvyJIqmjaNpzHvWMbN2cE5P0A+neoI/LHzzOiRojM5k+6AATk/lVVNS0lpUEV7BNKxCgHJ6/hWN5Wdk2dWGoTnBuMU76atb3+/7jROccjB9KjanICsYB69a09M8P3mpkSbfJt88yuOv0HelGEpu0Vc8CpSlOfJBXYvhiwa81mKUqTFbESOfcfdH4mvRFBCjPXvVPTdNt9NtlggTao5JPVj6mrte7hqPsYWe572Bwv1alyvd6sKKKK6TuCorm1gvITDcwpPGf4XGfyqWik1fcNzl7vwZAshm09hkc+RPyp/H09jWLb+F5L25eJrGG3EL4kdowoB9j6/SvQjjvTdo3Fjye2e1cssJTlJMIOVPSm7L5GPYeGbC0bzDH58meGlHyj6L/AI1sBQOep9TTqK6IQjBWirEQhGCtFWCiiirLCuX8dWFxfw6J5Nq9zHBrEE1wiJvxEA24kdxzXUUU07O4Hj//AAiHiG4gnWW0nQrpMxtMnJjcXQkijz/e2jp2BxWlf+GdY1vVmmuLe4tDqGlp5sydYJTdo4X6ogH4LXp1FX7RgeVXeleJ9QWW41fTZZZDaXduI413j7T5SIkoHbdtJDdB7V0Gv6TrMvhnRkWRm1CygBl3wfaI5ZBGFKuvJO47sN2/Gu1opc4HlusaT4lmlkvV0qYG+0mawkhjkMhixEpQc/8ATRXwcnO6qUXhzVxcW3maZcfZEvrWV2+zEqALcrJ+59mxk/xE5r1+in7RgeZRaFqS+NRqUenzrZnVIGVkh8txH5G3OeoQHgrivTaKKmUrgf/Z" alt="" width="200px"  HEIGHT="200px"/>
          
        
      </td>
      <td colspan="8"  rowspan="2"  class="col-9 bordered" > 

          <p class="m-0 p-0  pull-right texto-tabla-8  text-center"> <b>LICEO DIVINO SABER</b></p>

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
              <td  Colspan="12" style="background:#bae9ff; width: 20%; height: 20pt; text-align: center; font-weight: bold;"> <b>HOJA DE MATRICULA {{$data->i_pk_id}}</b> <br> AÑO ELECTIVO 2022</td>
            </tr>
            <tr  >
              <td  Colspan="5" style="width: 20%; height: 15pt; text-align: center"></td>
              <td  Colspan="2" style="width: 20%; height: 15pt; text-align: center"><img src="{{$data->matriculaDatos->vc_imagen_foto}}" alt="" width="150px"  HEIGHT="150px"/></td>
              <td  Colspan="5" style="width: 20%; height: 15pt; text-align: center"></td>
            </tr>
            <tr>
              <td  Colspan="5" style="width: 20%; height: 15pt; text-align: right; font-weight: bold;">INSTITUCIÓN</td>
              <td  Colspan="7" style="width: 20%; height: 15pt; text-align: center">LICEO DIVINO SABER INSTITUCION EDUCATIVA PRIVADA</td>
            </tr>
            <tr>
              <td  Colspan="5" style="width: 20%; height: 15pt; text-align: right; font-weight: bold;">DANE</td>
              <td  Colspan="7" style="width: 20%; height: 15pt; text-align: center">325430800112</td>
            </tr>
            <tr>
              <td  Colspan="5" style="width: 20%; height: 15pt; text-align: right; font-weight: bold;">JORNADA</td>
              <td  Colspan="7" style="width: 20%; height: 15pt; text-align: center">COMPLETA</td>
            </tr>
            <tr>
              <td  Colspan="5" style="width: 20%; height: 15pt; text-align: right; font-weight: bold;">GRADO A CURSAR AÑO 2022:</td>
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
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->i_poblacion_victima}}</td>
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
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->i_sisben}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Numero de SISBEN</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->vc_num_sisben}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Numero de carnet</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->vc_num_carnet_sisben}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Nivel de SISBEN</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->i_nivel_sisben}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Estrato</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{$data->matriculaDatos->i_estrato}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center"></td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center"></td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Alumno madre cabeza de familia?</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{Configuracion::respuestaSN($data->matriculaDatos->i_p1_alumno_madre)}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Beneficiarios hijos dependientes madre cabeza de familia?</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{Configuracion::respuestaSN($data->matriculaDatos->i_p2_beneficiario_madre)}}</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Beneficiarios veteranos fuerza publica?</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{Configuracion::respuestaSN($data->matriculaDatos->i_p2_beneficiario_vetera)}}</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Beneficiarios héroes nación</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{Configuracion::respuestaSN($data->matriculaDatos->i_p2_beneficiario_heroe)}}</td>
            </tr>

            <tr style="    background: cornsilk;  font-size:14">
              <td  Colspan="12" style="width: 20%; height: 20pt; text-align: left; font-weight: bold;">1.6 TERRITORIALIDAD DEL ESTUDIANTE</td>
            </tr>

            <tr>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: right">Resguardo?</td>
              <td  Colspan="3" style="width: 20%; height: 15pt; text-align: center">{{Configuracion::respuestaSN($data->matriculaDatos->i_resguardo)}}</td>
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