
<div class="col-xs-12">    
    <div class="row"> 
        <div class="col-md-12">  
        <h3><b>Documentación:</b></h3><br>
        </div>
    </div>
</div>
<div class="col-xs-12">    
    <div class="row"> 
        
        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">1. Formulario de inscripción.</label>
                <div class="col-md-6">
                  
                    <form method="POST" enctype="multipart/form-data" class="upload_formulario" action="javascript:void(0)"  >
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="input-group input-large">
                                <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                    <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                    <span class="fileinput-filename"> </span>
                                </div>
                                        <span class="input-group-addon btn default btn-file">
                                            <span class="fileinput-new"> Seleccionar archivo </span>
                                            <span class="fileinput-exists"> Cambiar </span>
                                            <input type="file" name="documento"  accept=".pdf"> 
                                        </span>
                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>           
                                        <input type="hidden" name="id_matricula" value="{{$matricula['i_pk_id']}}">
                                        <input type="hidden" name="tipo" value="formulario_inscripcion">                         
                                        <button type="submit" class="btn green fileinput-exists" id="guardar_img"  value="Guardar">  Guardar </button>
                            </div>         
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">2. El contrato de matrícula: el cual debes, imprimir, firmar y adjuntar.</label>
                <div class="col-md-6">
                  
                    <form method="POST" enctype="multipart/form-data" class="upload_formulario" action="javascript:void(0)"  >
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="input-group input-large">
                                <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                    <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                    <span class="fileinput-filename"> </span>
                                </div>
                                        <span class="input-group-addon btn default btn-file">
                                            <span class="fileinput-new"> Seleccionar archivo </span>
                                            <span class="fileinput-exists"> Cambiar </span>
                                            <input type="file" name="documento"  accept=".pdf"> 
                                        </span>
                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>           
                                        <input type="hidden" name="id_matricula" value="{{$matricula['i_pk_id']}}">
                                        <input type="hidden" name="tipo" value="formulario_contrato">                         
                                        <button type="submit" class="btn green fileinput-exists" id="guardar_img"  value="Guardar">  Guardar </button>
                            </div>         
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">4. Pagare: el cual debes imprimir, firmar, autenticar en notaria y adjuntar..</label>
                <div class="col-md-6">
                  
                    <form method="POST" enctype="multipart/form-data" class="upload_formulario" action="javascript:void(0)"  >
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="input-group input-large">
                                <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                    <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                    <span class="fileinput-filename"> </span>
                                </div>
                                        <span class="input-group-addon btn default btn-file">
                                            <span class="fileinput-new"> Seleccionar archivo </span>
                                            <span class="fileinput-exists"> Cambiar </span>
                                            <input type="file" name="documento"  accept=".pdf"> 
                                        </span>
                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>           
                                        <input type="hidden" name="id_matricula" value="{{$matricula['i_pk_id']}}">
                                        <input type="hidden" name="tipo" value="formulario_pagare">                         
                                        <button type="submit" class="btn green fileinput-exists" id="guardar_img"  value="Guardar">  Guardar </button>
                            </div>         
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">5. Registro civil y/o tarjeta de identidad (mayores de 7 años).</label>
                <div class="col-md-6">
                  
                    <form method="POST" enctype="multipart/form-data" class="upload_formulario" action="javascript:void(0)"  >
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="input-group input-large">
                                <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                    <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                    <span class="fileinput-filename"> </span>
                                </div>
                                        <span class="input-group-addon btn default btn-file">
                                            <span class="fileinput-new"> Seleccionar archivo </span>
                                            <span class="fileinput-exists"> Cambiar </span>
                                            <input type="file" name="documento"  accept=".pdf"> 
                                        </span>
                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>           
                                        <input type="hidden" name="id_matricula" value="{{$matricula['i_pk_id']}}">
                                        <input type="hidden" name="tipo" value="formulario_registroc">                         
                                        <button type="submit" class="btn green fileinput-exists" id="guardar_img"  value="Guardar">  Guardar </button>
                            </div>         
                        </div>
                    </form>
                </div>
            </div>
        </div>


        
        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">6. Documento de afiliación vigente a una eps o sisben.</label>
                <div class="col-md-6">
                  
                    <form method="POST" enctype="multipart/form-data" class="upload_formulario" action="javascript:void(0)"  >
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="input-group input-large">
                                <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                    <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                    <span class="fileinput-filename"> </span>
                                </div>
                                        <span class="input-group-addon btn default btn-file">
                                            <span class="fileinput-new"> Seleccionar archivo </span>
                                            <span class="fileinput-exists"> Cambiar </span>
                                            <input type="file" name="documento"  accept=".pdf"> 
                                        </span>
                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>           
                                        <input type="hidden" name="id_matricula" value="{{$matricula['i_pk_id']}}">
                                        <input type="hidden" name="tipo" value="formulario_eps_sisben">                         
                                        <button type="submit" class="btn green fileinput-exists" id="guardar_img"  value="Guardar">  Guardar </button>
                            </div>         
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">7. Carnet de vacunas (estudiantes de preescolar)</label>
                <div class="col-md-6">
                  
                    <form method="POST" enctype="multipart/form-data" class="upload_formulario" action="javascript:void(0)"  >
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="input-group input-large">
                                <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                    <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                    <span class="fileinput-filename"> </span>
                                </div>
                                        <span class="input-group-addon btn default btn-file">
                                            <span class="fileinput-new"> Seleccionar archivo </span>
                                            <span class="fileinput-exists"> Cambiar </span>
                                            <input type="file" name="documento"  accept=".pdf"> 
                                        </span>
                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>           
                                        <input type="hidden" name="id_matricula" value="{{$matricula['i_pk_id']}}">
                                        <input type="hidden" name="tipo" value="formulario_vacunas">                         
                                        <button type="submit" class="btn green fileinput-exists" id="guardar_img"  value="Guardar">  Guardar </button>
                            </div>         
                        </div>
                    </form>
                </div>
            </div>
        </div>



        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">8.	Certificado médico.</label>
                <div class="col-md-6">
                  
                    <form method="POST" enctype="multipart/form-data" class="upload_formulario" action="javascript:void(0)"  >
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="input-group input-large">
                                <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                    <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                    <span class="fileinput-filename"> </span>
                                </div>
                                        <span class="input-group-addon btn default btn-file">
                                            <span class="fileinput-new"> Seleccionar archivo </span>
                                            <span class="fileinput-exists"> Cambiar </span>
                                            <input type="file" name="documento"  accept=".pdf"> 
                                        </span>
                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>           
                                        <input type="hidden" name="id_matricula" value="{{$matricula['i_pk_id']}}">
                                        <input type="hidden" name="tipo" value="formulario_certificadoM">                         
                                        <button type="submit" class="btn green fileinput-exists" id="guardar_img"  value="Guardar">  Guardar </button>
                            </div>         
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">9.	Cedula padres de familia o acudientes.</label>
                <div class="col-md-6">
                  
                    <form method="POST" enctype="multipart/form-data" class="upload_formulario" action="javascript:void(0)"  >
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="input-group input-large">
                                <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                    <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                    <span class="fileinput-filename"> </span>
                                </div>
                                        <span class="input-group-addon btn default btn-file">
                                            <span class="fileinput-new"> Seleccionar archivo </span>
                                            <span class="fileinput-exists"> Cambiar </span>
                                            <input type="file" name="documento"  accept=".pdf"> 
                                        </span>
                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>           
                                        <input type="hidden" name="id_matricula" value="{{$matricula['i_pk_id']}}">
                                        <input type="hidden" name="tipo" value="formulario_cedulaF">                         
                                        <button type="submit" class="btn green fileinput-exists" id="guardar_img"  value="Guardar">  Guardar </button>
                            </div>         
                        </div>
                    </form>
                </div>
            </div>
        </div>



        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">10.	Certificado laboral del padre de familia o acudiente que firme el contrato de matrícula..</label>
                <div class="col-md-6">
                  
                    <form method="POST" enctype="multipart/form-data" class="upload_formulario" action="javascript:void(0)"  >
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="input-group input-large">
                                <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                    <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                    <span class="fileinput-filename"> </span>
                                </div>
                                        <span class="input-group-addon btn default btn-file">
                                            <span class="fileinput-new"> Seleccionar archivo </span>
                                            <span class="fileinput-exists"> Cambiar </span>
                                            <input type="file" name="documento"  accept=".pdf"> 
                                        </span>
                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>           
                                        <input type="hidden" name="id_matricula" value="{{$matricula['i_pk_id']}}">
                                        <input type="hidden" name="tipo" value="formulario_certifi_laboral">                         
                                        <button type="submit" class="btn green fileinput-exists" id="guardar_img"  value="Guardar">  Guardar </button>
                            </div>         
                        </div>
                    </form>
                </div>
            </div>
        </div>



        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">11.	Recibo público del lugar de residencia..</label>
                <div class="col-md-6">
                  
                    <form method="POST" enctype="multipart/form-data" class="upload_formulario" action="javascript:void(0)"  >
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="input-group input-large">
                                <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                    <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                    <span class="fileinput-filename"> </span>
                                </div>
                                        <span class="input-group-addon btn default btn-file">
                                            <span class="fileinput-new"> Seleccionar archivo </span>
                                            <span class="fileinput-exists"> Cambiar </span>
                                            <input type="file" name="documento"  accept=".pdf"> 
                                        </span>
                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>           
                                        <input type="hidden" name="id_matricula" value="{{$matricula['i_pk_id']}}">
                                        <input type="hidden" name="tipo" value="formulario_recibo">                         
                                        <button type="submit" class="btn green fileinput-exists" id="guardar_img"  value="Guardar">  Guardar </button>
                            </div>         
                        </div>
                    </form>
                </div>
            </div>
        </div>


        
<div class="col-xs-12">    
    <div class="row"> 
        <div class="col-md-12">  
        <h5><b>Si es estudiante nuevo:</b></h5><br>
        </div>
    </div>
</div>

        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">1. Paz y salvo por todo concepto otorgado por el colegio de procedencia.</label>
                <div class="col-md-6">
                  
                    <form method="POST" enctype="multipart/form-data" class="upload_formulario" action="javascript:void(0)"  >
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="input-group input-large">
                                <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                    <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                    <span class="fileinput-filename"> </span>
                                </div>
                                        <span class="input-group-addon btn default btn-file">
                                            <span class="fileinput-new"> Seleccionar archivo </span>
                                            <span class="fileinput-exists"> Cambiar </span>
                                            <input type="file" name="documento"  accept=".pdf"> 
                                        </span>
                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>           
                                        <input type="hidden" name="id_matricula" value="{{$matricula['i_pk_id']}}">
                                        <input type="hidden" name="tipo" value="formulario_pazysalvo">                         
                                        <button type="submit" class="btn green fileinput-exists" id="guardar_img"  value="Guardar">  Guardar </button>
                            </div>         
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">2.	Boletín del año anterior del colegio de procedencia</label>
                <div class="col-md-6">
                  
                    <form method="POST" enctype="multipart/form-data" class="upload_formulario" action="javascript:void(0)"  >
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="input-group input-large">
                                <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                    <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                    <span class="fileinput-filename"> </span>
                                </div>
                                        <span class="input-group-addon btn default btn-file">
                                            <span class="fileinput-new"> Seleccionar archivo </span>
                                            <span class="fileinput-exists"> Cambiar </span>
                                            <input type="file" name="documento"  accept=".pdf"> 
                                        </span>
                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>           
                                        <input type="hidden" name="id_matricula" value="{{$matricula['i_pk_id']}}">
                                        <input type="hidden" name="tipo" value="formulario_boletin">                         
                                        <button type="submit" class="btn green fileinput-exists" id="guardar_img"  value="Guardar">  Guardar </button>
                            </div>         
                        </div>
                    </form>
                </div>
            </div>
        </div>



        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">3.	Certificado retiro simat</label>
                <div class="col-md-6">
                  
                    <form method="POST" enctype="multipart/form-data" class="upload_formulario" action="javascript:void(0)"  >
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="input-group input-large">
                                <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                    <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                    <span class="fileinput-filename"> </span>
                                </div>
                                        <span class="input-group-addon btn default btn-file">
                                            <span class="fileinput-new"> Seleccionar archivo </span>
                                            <span class="fileinput-exists"> Cambiar </span>
                                            <input type="file" name="documento"  accept=".pdf"> 
                                        </span>
                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>           
                                        <input type="hidden" name="id_matricula" value="{{$matricula['i_pk_id']}}">
                                        <input type="hidden" name="tipo" value="formulario_retiroSi">                         
                                        <button type="submit" class="btn green fileinput-exists" id="guardar_img"  value="Guardar">  Guardar </button>
                            </div>         
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">4.	Certificado de conducta o fotocopia del observador</label>
                <div class="col-md-8">
                  
                    <form method="POST" enctype="multipart/form-data" class="upload_formulario" action="javascript:void(0)"  >
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="input-group input-large">
                                <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                    <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                    <span class="fileinput-filename"> </span>
                                </div>
                                        <span class="input-group-addon btn default btn-file">
                                            <span class="fileinput-new"> Seleccionar archivo </span>
                                            <span class="fileinput-exists"> Cambiar </span>
                                            <input type="file" name="documento"  accept=".pdf"> 
                                        </span>
                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>           
                                        <input type="hidden" name="id_matricula" value="{{$matricula['i_pk_id']}}">
                                        <input type="hidden" name="tipo" value="formulario_observador">                         
                                        <button type="submit" class="btn green fileinput-exists" id="guardar_img"  value="Guardar">  Guardar </button>
                            </div>         
                        </div>
                            @php
                                $ruta  = Storage::path("/formularioObservador/".$matriculaDatosDocumentos['vc_form_certificado_conduc']);
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_certificado_conduc']))  
                                <a href="{{  $ruta }}">            
                                <i class="fa fa-file fileinput-exists"></i>
                                </a>
                            @endif
                    </form>
                </div>
            </div>
        </div>
       
        
    </div> 
</div>    
