<div class="form-body">

                <div class="row">

                     
                    <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            
                             <div class="input-icon">
                                <label for="form_control_1">Fecha inicio (*)</label>
                            {!!Form::date('fecha_inicio', null,[
                                'class'=>'form-control',
                                'id'=>'vc_concepto', 
                                 'required'=>'true', 
                                'placeholder'=>'Seleccione la fecha de inicio'])!!}
                                <span class="help-block"></span> 

                        </div>
    

                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            
                             <div class="input-icon">
                                <label for="form_control_1">Fecha fin (*)</label>
                            {!!Form::date('fecha_fin', null,[
                                'class'=>'form-control',
                                'id'=>'vc_concepto', 
                                 'required'=>'true', 
                                'placeholder'=>'Seleccione la fecha final'])!!}
                                <span class="help-block"></span> 

                        </div>
    

                        </div>
                    </div>

                     <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Tipo Pago (*)</label>
                           

                            {!!Form::select('tipos_pago[]',$tipoPago,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'tipos_pago', 
                                'title'=>'Seleccione el tipo de Pago.',                               
                                'data-live-search'=>'true',
                                'required'=>'true',
                                 'multiple'=>'multiple',
                                'multiple data-actions-box'=>'true',                                
                                ])!!}
                        </div>
     

                </div>
                
               
                <div class="row">
                    
                    <div class="col-md-12 form-group form-md-line-input has-success">
                        <div class="form-actions noborder">
                            {{ Form::submit('Buscar', [
                                'class' => 'btn btn-block green', 
                                'id' => 'busqueda_reporte']) }}
                        </div>
                    </div>
                </div>   

    </div>


