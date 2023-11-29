
<div class="col-xs-12">    
    <div class="row"> 
        <div class="col-md-12">  
        <h3><b>Documentación:</b></h3><br>
        </div>
    </div>
</div>
<div class="col-xs-12">    
    <div class="row"> 
        <!--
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
                     
                            
                            @php 
                                $var_style="display:none";
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_inscripcion']) )  
                                @php 
                                    $var_style="";
                                @endphp
                            @endif

                            <a role="button" id="div_formulario_inscripcion" style="{{$var_style}}" href="{{ route('ver_archivo', [ 'archivo' => isset($matriculaDatosDocumentos['vc_form_inscripcion'])?$matriculaDatosDocumentos['vc_form_inscripcion']:'', 'disk' => 'formularioInscripcion' ]) }}" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>
                            
                 
                    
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

                            @php 
                                $var_style="display:none";
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_contrato']) )  
                                @php 
                                    $var_style="";
                                @endphp
                            @endif

                          
                            <a role="button" id="div_formulario_contrato" style="{{$var_style}}" href="{{ route('ver_archivo', [ 'archivo' => (isset($matriculaDatosDocumentos['vc_form_contrato']) ) ? $matriculaDatosDocumentos['vc_form_contrato']:'', 'disk' => 'formularioContrato' ]) }}" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>
                      
                    </form>
                </div>
            </div>
        </div>


        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">3. Pagare: el cual debes imprimir, firmar, autenticar en notaria y adjuntar..</label>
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

                            @php 
                                $var_style="display:none";
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_pagare']) )  
                                @php 
                                    $var_style="";
                                @endphp
                            @endif

                          
                            <a role="button" id="div_formulario_pagare" style="{{$var_style}}" href="{{ route('ver_archivo', [ 'archivo' => (isset($matriculaDatosDocumentos['vc_form_pagare']) )? $matriculaDatosDocumentos['vc_form_pagare']:'', 'disk' => 'formularioPagare' ]) }}" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>

                    </form>
                </div>
            </div>
        </div>-->

        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">1. Registro civil y/o tarjeta de identidad (mayores de 7 años).</label>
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

                            @php 
                                $var_style="display:none";
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_registro_tarjeta']) )  
                                @php 
                                    $var_style="";
                                @endphp
                            @endif

                          
                            <a role="button" id="div_formulario_registroc" style="{{$var_style}}" href="{{ route('ver_archivo', [ 'archivo' => (isset($matriculaDatosDocumentos['vc_form_registro_tarjeta']) )?$matriculaDatosDocumentos['vc_form_registro_tarjeta']:'', 'disk' => 'formularioRegistroc' ]) }}" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>

                    </form>
                </div>
            </div>
        </div>


        
        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">2. Documento de afiliación vigente a una eps o sisben.</label>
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

                            @php 
                                $var_style="display:none";
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_afiliacion']) )  
                                @php 
                                    $var_style="";
                                @endphp
                            @endif

                          
                            <a role="button" id="div_formulario_eps_sisben" style="{{$var_style}}" href="{{ route('ver_archivo', [ 'archivo' => (isset($matriculaDatosDocumentos['vc_form_afiliacion']) )? $matriculaDatosDocumentos['vc_form_afiliacion']:'', 'disk' => 'formularioAfiliacion' ]) }}" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>

                    </form>
                </div>
            </div>
        </div>


        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">3. Carnet de vacunas (Preescolar, 1, 2 y 3) </label>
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

                            @php 
                                $var_style="display:none";
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_vacunas']) )  
                                @php 
                                    $var_style="";
                                @endphp
                            @endif

                          
                            <a role="button" id="div_formulario_vacunas" style="{{$var_style}}" href="{{ route('ver_archivo', [ 'archivo' => (isset($matriculaDatosDocumentos['vc_form_vacunas']) )? $matriculaDatosDocumentos['vc_form_vacunas']:'', 'disk' => 'formularioVacunas' ]) }}" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>

                    </form>
                </div>
            </div>
        </div>



        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">4. Certificado médico <strong>(Documentos médicos de relevancia)</strong>.</label>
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
                            @php 
                                $var_style="display:none";
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_examen']) )  
                                @php 
                                    $var_style="";
                                @endphp
                            @endif

                          
                            <a role="button" id="div_formulario_certificadoM" style="{{$var_style}}" href="{{ route('ver_archivo', [ 'archivo' => (isset($matriculaDatosDocumentos['vc_form_examen']) ) ? $matriculaDatosDocumentos['vc_form_examen']:'', 'disk' => 'formularioCertificadosM' ]) }}" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>
                 
                    </form>
                </div>
            </div>
        </div>


        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">5.	Cedula acudiente financiero.</label>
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
                            @php 
                                $var_style="display:none";
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_cedulas_acudientes']) )  
                                @php 
                                    $var_style="";
                                @endphp
                            @endif

                          
                            <a role="button" id="div_formulario_cedulaF" style="{{$var_style}}" href="{{ route('ver_archivo', [ 'archivo' => (isset($matriculaDatosDocumentos['vc_form_cedulas_acudientes']) )? $matriculaDatosDocumentos['vc_form_cedulas_acudientes']:'', 'disk' => 'formularioCedulaF' ]) }}" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>
                       
                    </form>
                </div>
            </div>
        </div>



        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">6.	Certificado laboral del acudiente financiero quien firma el contrato de matrícula y/o declaracion de renta.</label>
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
                            @php 
                                $var_style="display:none";
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_certificado_laboral']) )  
                                @php 
                                    $var_style="";
                                @endphp
                            @endif

                          
                            <a role="button" id="div_formulario_certifi_laboral" style="{{$var_style}}" href="{{ route('ver_archivo', [ 'archivo' => (isset($matriculaDatosDocumentos['vc_form_certificado_laboral']) )? $matriculaDatosDocumentos['vc_form_certificado_laboral']:'', 'disk' => 'formularioCertificadoL' ]) }}" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>

                    </form>
                </div>
            </div>
        </div>



        {{-- <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">7.	Recibo público del lugar de residencia.</label>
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

                            @php 
                                $var_style="display:none";
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_recibo']) )  
                                @php 
                                    $var_style="";
                                @endphp
                            @endif

                          
                            <a role="button" id="div_formulario_recibo" style="{{$var_style}}" href="{{ route('ver_archivo', [ 'archivo' => (isset($matriculaDatosDocumentos['vc_form_recibo']) )? $matriculaDatosDocumentos['vc_form_recibo']:'', 'disk' => 'formularioRecibo' ]) }}" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>

                    </form>
                </div>
            </div>
        </div>


        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">8. Carnet de vacunacion contra el Covid-19.</label>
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
                                        <input type="hidden" name="tipo" value="formulario_carnet_covid">                         
                                        <button type="submit" class="btn green fileinput-exists" id="guardar_img"  value="Guardar">  Guardar </button>
                            </div>         
                        </div>

                            @php 
                                $var_style="display:none";
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_carnet_covid']) )  
                                @php 
                                    $var_style="";
                                @endphp
                            @endif

                          
                            <a role="button" id="div_formulario_carnet_covid" style="{{$var_style}}" href="{{ route('ver_archivo', [ 'archivo' => (isset($matriculaDatosDocumentos['vc_form_carnet_covid']) )? $matriculaDatosDocumentos['vc_form_carnet_covid']:'', 'disk' => 'formularioCarnetCovid' ]) }}" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>

                    </form>
                </div>
            </div>
        </div> --}}


        
<div class="col-xs-12">    
    <div class="row"> 
        <div class="col-md-12">  
        <h5><b>Si es estudiante nuevo:</b></h5><br>
        </div>
    </div>
</div>

        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">7. Paz y salvo por todo concepto otorgado por el colegio de procedencia.</label>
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
                            @php 
                                $var_style="display:none";
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_pazysalvo']) )  
                                @php 
                                    $var_style="";
                                @endphp
                            @endif

                          
                            <a role="button" id="div_formulario_pazysalvo" style="{{$var_style}}" href="{{ route('ver_archivo', [ 'archivo' => (isset($matriculaDatosDocumentos['vc_form_pazysalvo']) )?$matriculaDatosDocumentos['vc_form_pazysalvo']:'', 'disk' => 'formularioPazySalvo' ]) }}" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>

                    </form>
                </div>
            </div>
        </div>


        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">8.	Boletín de aprobación del último año escolar.</label>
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
                            @php 
                                $var_style="display:none";
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_boletin']) )  
                                @php 
                                    $var_style="";
                                @endphp
                            @endif

                          
                            <a role="button" id="div_formulario_boletin" style="{{$var_style}}" href="{{ route('ver_archivo', [ 'archivo' => (isset($matriculaDatosDocumentos['vc_form_boletin']) )?$matriculaDatosDocumentos['vc_form_boletin']:'', 'disk' => 'formularioBoletin' ]) }}" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>

                    </form>
                </div>
            </div>
        </div>



        {{-- <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">11.	Certificado retiro simat</label>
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
                            @php 
                                $var_style="display:none";
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_retire_simat']) )  
                                @php 
                                    $var_style="";
                                @endphp
                            @endif

                          
                            <a role="button" id="div_formulario_retiroSi" style="{{$var_style}}" href="{{ route('ver_archivo', [ 'archivo' => (isset($matriculaDatosDocumentos['vc_form_retire_simat']) )?$matriculaDatosDocumentos['vc_form_retire_simat']:'', 'disk' => 'formularioRetiro' ]) }}" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>

                    </form>
                </div>
            </div>
        </div>


        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3">12.	Certificado de conducta o fotocopia del observador</label>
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
                                $var_style="display:none";
                            @endphp
                            @if(isset($matriculaDatosDocumentos['vc_form_certificado_conduc']) )  
                                @php 
                                    $var_style="";
                                @endphp
                            @endif

                          
                            <a role="button" id="div_formulario_observador" style="{{$var_style}}" href="{{ route('ver_archivo', [ 'archivo' => (isset($matriculaDatosDocumentos['vc_form_certificado_conduc']) )?$matriculaDatosDocumentos['vc_form_certificado_conduc']:'', 'disk' => 'formularioObservador' ]) }}" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>

                    </form>
                </div>
            </div>
        </div> --}}
        
        <div class="col-md-12">
            <h1 style="color: blue;"><b>Nota:</b> El Contrato de Matrícula y el Pagaré serán activados una vez que el área de admisiones haya aprobado toda la documentación adjunta en el sistema.</h1>
        </div>
        
       
        
    </div> 
</div>    
