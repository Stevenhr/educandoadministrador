<div class="col-md-3">
    <h4><b>ESTUDIANTE:</b> </h4>
    <h4 id="ttl_nombre"> </h4>
</div>
<div class="col-md-3">
    <h4><b>N° IDENTIFICACIÓN:</b> </h4>
    <h4 id="ttl_identificacion"> </h4>
</div>
<div class="col-md-3">
    <h4><b>GRADO:</b> </h4>
    <h4 id="ttl_grado"> </h4>
</div>
<div class="col-md-3">
    <h4><b>CODIGO MATRICULA:</b> </h4>
    <h4 id="ttl_codigo"> </h4>
</div>


<div class="col-xs-12">
    <hr>
</div>  
<div class="col-xs-6">
    <hr class="border-red-haze">
    <h5 class="bg-red-haze bg-font-red-haze"><b>CONCEPTOS DE PAGO</b></h5>
</div>  
<div class="col-xs-6">
    <hr class="border-green-steel"> 
    <h5 class="bg-green-steel bg-font-green-steel"><b>HISTORIAL DE PAGOS</b></h5>
</div>  

<div class="col-xs-6">
    <table id="tbl_conceptos_estudiante" class="table table-striped table-bordered" style="width:100%">
        <thead>
        <tr>
            <th class="text-center">id</th>
            <th >Concepto</th>
            <th class="text-center">Valor</th>
            <th class="text-center">Valor <BR>con descuento</th>
            <th class="text-center">Valor <BR>aplicado</th>
            <th class="text-center">Dias Descuento<br> calendario</th>
            <th class="text-center">Factura</th>
            <th class="text-center">Estado</th>
        
        </tr>
        </thead>
        <tbody >

        </tbody>
        <tfoot>
        <tr>
        <th class="text-center">id</th>
            <th >Concepto</th>
            <th class="text-center">Valor</th>
            <th class="text-center">Valor <BR>con descuento</th>
            <th class="text-center">Valor <BR>aplicado</th>
            <th class="text-center">Dias Descuento<br> calendario</th>
            <th class="text-center">Factura</th>
            <th class="text-center">Estado</th>
        </tr>
        </tfoot>
    </table>
</div>

<div class="col-xs-6">
    <table id="tbl_facturas_estudiante" class="table table-striped table-bordered" style="width:100%">
        <thead>
        <tr>
            <th class="text-center">id</th>
            <th class="text-center">N° Factura</th>
            <th class="text-center">Fecha</th>
            <th class="text-center">valor</th>
            <th class="text-center">Tipo Pago</th>
            <th class="text-center">Estado</th>
        
        </tr>
        </thead>
        <tbody class="text-center">

        </tbody>
        <tfoot>
        <tr>
            <th class="text-center">id</th>
            <th class="text-center">N° Factura</th>
            <th class="text-center">Fecha</th>
            <th class="text-center">valor</th>
            <th class="text-center">Tipo Pago</th>
            <th class="text-center">Estado</th>
        </tr>
        </tfoot>
    </table>
</div>


  <input type="text" class="form-control" name="id_matricula" id="id_matricula" >
