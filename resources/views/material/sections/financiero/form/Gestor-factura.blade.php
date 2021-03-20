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

<div class="col-xs-12">
    <br>
    <hr class="border-red-pink">
    <h4><b>REGISTRO DE FACTURACIÓN</b></h4><br>
</div> 



{!! Form::open(['role' => 'form', 'id' => 'registro-factura', 'novalidate' => 'novalidate', 'method' => 'POST', 'url' => '']) !!} 

    <div class="col-xs-12">
        <input type="hidden" class="form-control" name="id_matricula" id="id_matricula" >
    </div> 

    <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                <br>
                {!!Form::date('dt_fecha', null, ['class'=>'form-control', 'title'=>'Fecha de factura'])!!}         
                <label for="dt_fecha">1. Fecha de factura</label>
                <span class="help-block"></span> 
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group form-md-line-input @if ($errors->has('i_conceptos')) has-error @else has-info @endif">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon">
                    {!!Form::select('i_conceptos', 
                    $grados, 
                    [ 'required'],
                    [
                        'id' => 'i_conceptos',
                        'class'=>'form-control selectpicker',
                        'data-live-search'=>'true',
                        'title'=>'Seleccione los conceptos.',
                        'required'=>'required',
                        'multiple'=>'multiple',
                        'multiple data-actions-box'=>'true',
                    ])!!}   

                    <label for="i_conceptos">2. Conceptos a pagar</label>
                        <span class="help-block"></span>
                        <i class="fa fa-cog" aria-hidden="true"></i>
                </div>        
            </div>
        </div>              
    </div>

    <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                <label for="i_fk_years">Valor</label>
                <span class="help-block"></span> 
                <h4><b>$<label id="valor">2.700.000</label></h4></b>
            </div>
        </div>
    </div>

   
    <div class="col-md-12"></div>

    <div class="col-md-3">
        <div class="form-group form-md-line-input @if ($errors->has('i_conceptos')) has-error @else has-info @endif">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon">
                    {!!Form::select('i_conceptos', 
                    $grados, 
                    [ 'required'],
                    [
                        'id' => 'i_conceptos',
                        'class'=>'form-control selectpicker',
                        'data-live-search'=>'true',
                        'title'=>'Seleccione los conceptos.',
                        'required'=>'required',
                        'multiple'=>'multiple',
                        'multiple data-actions-box'=>'true',
                    ])!!}   

                    <label for="i_conceptos">3. Tipo de pago</label>
                        <span class="help-block"></span>
                        <i class="fa fa-cog" aria-hidden="true"></i>
                </div>        
            </div>
        </div>              
    </div>

    <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                <label for="i_fk_years">4. Estado</label>
                <span class="help-block"></span>  

                <div class="input-group">
                    <div class="icheck-inline">
                        <label>
                            <input type="radio" name="i_vigencia" checked class="icheck" data-radio="iradio_square-blue" value="APROBADO"> APROBADO </label>
                        <label>
                            <input type="radio" name="i_vigencia"  class="icheck" data-radio="iradio_square-blue" value="PENDIENTE"> PENDIENTE </label>
                    </div>
                </div>

                  
            </div>

        </div>
    </div>
    <div class="col-md-12">
    </div>
    <div class="col-md-12">
        <div class="form-group form-md-line-input @if ($errors->has('i_fk_years')) has-error @else has-info @endif">
            <br>
            {!!Form::textarea('tx_observaciones', null, ['class'=>'form-control','rows' => 2, 'title'=>'Registre Nombre del estudiante'])!!}         
            <label for="i_fk_years">4. Observaciones</label>
            <span class="help-block"></span>     
        </div> 
    </div>


    <div class="col-md-12">
        <div class="form-actions text-center" style="background-color: #74a8ea;">                                            
            {{ Form::submit('Buscar Estudiante', ['class' => 'btn grey', 'id' => 'btn_create']) }}
        </div>
    </div>
 

    {!! Form::close() !!} 
  
