<div class="col-md-3">
    <h4><b>ACUDIENTE:</b> </h4>
    <h4 id="ttl_nombre"> </h4>
</div>
<div class="col-md-3">
    <h4><b>N° IDENTIFICACIÓN:</b> </h4>
    <h4 id="ttl_identificacion"> </h4>
</div>
<div class="col-md-3">
</div>
<div class="col-md-3">
</div>
<div class="col-xs-12"></div>  
<div class="col-md-3">
    <h4><b>ESTUDIANTE:</b> </h4>
    <h4 id="ttl_nombre_estudiante"> </h4>
</div>
<div class="col-md-3">
    <h4><b>N° IDENTIFICACIÓN:</b> </h4>
    <h4 id="ttl_identificacion_estudiante"> </h4>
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
            <th class="text-center">Valor <BR>sin descuento</th>
            <th class="text-center">Valor <BR>con descuento</th>
            <th class="text-center">Días Descuento<br> calendario</th>
            <th class="text-center">Factura</th>        
        </tr>
        </thead>
        <tbody >

        </tbody>
        <tfoot>
        <tr>
        <th class="text-center">id</th>
            <th >Concepto</th>
            <th class="text-center">Valor <BR>sin descuento</th>
            <th class="text-center">Valor <BR>con descuento</th>
            <th class="text-center">Días Descuento<br> calendario</th>
            <th class="text-center">Factura</th>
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
            <th class="text-center">Concepto</th>
            <th class="text-center">Fecha</th>
            <th class="text-center">valor</th>
            <th class="text-center">Tipo <BR> Pago</th>
            <th class="text-center">Modo <BR> Pago</th>
            <th class="text-center">Observaciones</th>
            <th class="text-center">Estado</th>
            <th class="text-center">Recibo</th>
            <th class="text-center">Eliminar</th>
            <th class="text-center">Usuario</th>
            
        
        </tr>
        </thead>
        <tbody class="text-center">

        </tbody>
        <tfoot>
        <tr>
            <th class="text-center">id</th>
            <th class="text-center">N° Factura</th>
            <th class="text-center">Concepto</th>
            <th class="text-center">Fecha</th>
            <th class="text-center">valor</th>
            <th class="text-center">Tipo <BR>Pago</th>
            <th class="text-center">Modo <BR> Pago</th>
            <th class="text-center">Observaciones</th>
            <th class="text-center">Estado</th>
            <th class="text-center">Recibo</th>
            <th class="text-center">Eliminar</th>
            <th class="text-center">Usuario</th>
        </tr>
        </tfoot>
    </table>
    <button type="button" data-dismiss="modal" class="btn btn-outline bg-green-steel bg-font-green-steel ver_facturacion">Crear Factura</button>  
</div>


<div class="col-xs-12">
    <br>
    <hr class="border-red-pink">
</div>

<div class="col-xs-6">


    <table id="tbl_conceptos_estudiante_otros" class="table table-striped table-bordered" style="width:100%">
        <thead>
        <tr>
            <th class="text-center">id</th>
            <th >Concepto</th>
            <th class="text-center">Valor</th>
            <th class="text-center">Valor <BR>con descuento</th>
            <th class="text-center">Valor <BR>aplicado</th>
            <th class="text-center">Días Descuento<br> calendario</th>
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
            <th class="text-center">Días Descuento<br> calendario</th>
            <th class="text-center">Factura</th>
            <th class="text-center">Estado</th>
            
        </tr>
        </tfoot>
    </table>
</div>

<div class="col-xs-12">
    <br>
    <hr class="border-red-pink">
</div> 




{{-- Modal visualizador busqueda--}}

@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-facturacion',
        'title' => 'CREAR FACTURA',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
        {{ Form::open(['role' => 'form','id' => 'form-crear-facturacion', 'class'=> 'm-portlet', 'method' => 'POST' , 'url' => route('parametro.store')]) }}                         
            @include('material.sections.financiero.form.facturacion')
        {{ Form::close() }}  
    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 

  
