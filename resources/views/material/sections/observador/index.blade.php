@extends('material.layouts.dashboard')


@push('styles')
<!-- Datatables Styles -->
    <link href="{{ asset('assets/global/plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css') }}" rel="stylesheet" type="text/css" />
<!-- Modal Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal-bs3patch.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal.css') }}" rel="stylesheet" type="text/css" />

<!-- Toaster Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- SweetAlert Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.css') }}" rel="stylesheet"
          type="text/css"/>

<!-- Select picker -->
    <link href="{{ asset('assets/global/plugins/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">

    <link href="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css') }}" rel="stylesheet" type="text/css" />

@endpush

@section('page-title', 'Observador Estudiantil Digital')

@section('content')
    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Filtro Observaciones', 'color' => 'purple'])


            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                        {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}           
                            <div class="form-body">

                                    <div class="row">

                                        <div class="col-md-6">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_1">Grupo (*)</label>
                                                {!!Form::select('grupo',$grupos,null,[
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'grupo', 
                                                    'title'=>'Seleccione un grupo.',                               
                                                    'data-live-search'=>'true',
                                                    'required'=>'true',    
                                                ])!!}
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_1">Estudiante (*)</label>
                                                {!!Form::select('estudiante',[],null,[
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'estudiante', 
                                                    'title'=>'Seleccione un estudiante.',                               
                                                    'data-live-search'=>'true',
                                                    'required'=>'true',    
                                                ])!!}
                                            </div>
                                        </div>

                                    <div class="row">
                                        
                                        <div class="col-md-12 form-group form-md-line-input has-success">
                                            <div class="form-actions noborder">
                                                {{ Form::submit('Buscar Observaciones', [
                                                    'class' => 'btn btn-block green', 
                                                    'id' => 'busqueda_reporte']) }}
                                            </div>
                                        </div>
                                    </div>   

                                    </div>
                            </div>

                            {{ Form::close() }}
                        
                    </form>
                </div>
            </div>

                
        @endcomponent

        <div id="tabla">
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados busqueda', 'color' => 'green'])    

                <div class="row">             
                    <div class="col-xs-12 col-md-12 ">
                        <table id="tbl_gestor" class="stripe row-border order-column compact" style="width:100%">
                            <thead>
                            <tr>
                                <th class="text-center">Grupo</th>
                                <th class="text-center">Estudiante</th>
                                <th class="text-center">Fecha de Observación</th>
                                <th class="text-center">Tipo</th>
                                <th class="text-center">Acciones Pedagógicas</th>
                                <th class="text-center">Visualizar Anexo</th>
                                {{-- <th class="text-center">Seguimiento</th>
                                <th class="text-center">Resultado Obtenido</th>
                                <th class="text-center">Descargos del Estudiante</th>
                                <th class="text-center">Compromisos del Estudiante</th> --}}
                                <th class="text-center">Editar</th>
                                <th class="text-center">Eliminar</th>
                            </tr>
                            </thead>
                            <tbody >
                        
                            </tbody>
                            <tfoot>
                            <tr>
                                <th class="text-center">Grupo</th>
                                <th class="text-center">Estudiante</th>
                                <th class="text-center">Fecha de Observación</th>
                                <th class="text-center">Tipo</th>
                                <th class="text-center">Acciones Pedagógicas</th>
                                <th class="text-center">Visualizar Anexo</th>
                                {{-- <th class="text-center">Seguimiento</th>
                                <th class="text-center">Resultado Obtenido</th>
                                <th class="text-center">Descargos del Estudiante</th>
                                <th class="text-center">Compromisos del Estudiante</th> --}}
                                <th class="text-center">Editar</th>
                                <th class="text-center">Eliminar</th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                       
            @endcomponent  
        </div>



        <div id="asignacion">
   
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-forumbee', 'title' => 'Registro de Observaciones'])

                {{ Form::open(['class' => 'horizontal-form', 'id' => 'id_form_observacion', 'method' => 'POST'  ]) }}
                    <div class="row">
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-success"> 
                                    <label for="form_control_1">Fecha de la observación (*)</label>
                                    {!!Form::date('fecha', null,[
                                        'class'=>'form-control',
                                        'id'=>'fecha', 
                                        'required'=>'true', 
                                        'placeholder'=>'Seleccione la fecha'])!!}
                                        <span class="help-block"></span> 
                                </div>
                            </div>
                         
                            <div class="col-md-6">
                                <div class="form-group form-md-line-input has-success">
                                    <label for="observacion">Tipo de observación</label>

                                    {!! Form::select(
                                        'observacion',
                                        [
                                         // ──────────── BLOQUE 1 ────────────
                                            '1.1 🚨 Promover o fomentar el desorden'                                  => '1.1 🚨 Promover o fomentar el desorden',
                                            '1.2 👕 Uso inadecuado del uniforme'                                      => '1.2 👕 Uso inadecuado del uniforme',
                                            '1.3 ⏰ Presentarse tarde'                                                => '1.3 ⏰ Presentarse tarde',
                                            '1.4 💬 Mencionar palabras, expresar gestos y actitudes inadecuadas'      => '1.4 💬 Mencionar palabras, expresar gestos y actitudes inadecuadas',
                                            '1.5 📚 Incumplimiento académico'                                         => '1.5 📚 Incumplimiento académico',
                                            '1.6 🚷 Interrupciones y/o comportamientos inadecuados'                   => '1.6 🚷 Interrupciones y/o comportamientos inadecuados',
                                            '1.7 🙅 Acciones de grosería e irrespeto'                                 => '1.7 🙅 Acciones de grosería e irrespeto',
                                            '1.8 🔨 Utilización inadecuada de materiales de trabajo, dañando bienes'  => '1.8 🔨 Utilización inadecuada de materiales de trabajo, dañando bienes',
                                            '1.9 📵 Porte y/o uso de objetos distractores (celular, audífonos, otros)' => '1.9 📵 Porte y/o uso de objetos distractores (celular, audífonos, otros)',
                                            '1.10 🍽 Consumo de alimentos sin autorización'                          => '1.10 🍽 Consumo de alimentos sin autorización',
                                            '1.11 🧹 No contribuir con el orden y aseo'                               => '1.11 🧹 No contribuir con el orden y aseo',
                                            '1.12 ❤️ Manifestaciones amorosas'                                        => '1.12 ❤️ Manifestaciones amorosas',
                                            '1.13 🎩 Inadecuada presentación personal'                                => '1.13 🎩 Inadecuada presentación personal',
                                            '1.14 📍 Permanecer en lugares no permitidos'                             => '1.14 📍 Permanecer en lugares no permitidos',
                                            '1.15 🤝 Realizar cualquier tipo de negociación'                          => '1.15 🤝 Realizar cualquier tipo de negociación',
                                            '1.16 🎮 Jugar en sitios y momentos inapropiados'                         => '1.16 🎮 Jugar en sitios y momentos inapropiados',
                                            '1.17 🔧 Dar uso inadecuado a los elementos de trabajo'                   => '1.17 🔧 Dar uso inadecuado a los elementos de trabajo',
                                            '1.18 ⚔️ Generar conflictos con los compañeros'                           => '1.18 ⚔️ Generar conflictos con los compañeros',
                                            '1.19 ✏️ Rayar su cuerpo'                                                => '1.19 ✏️ Rayar su cuerpo',
                                            '1.20 🚻 Excluir o señalar por razones de género'                         => '1.20 🚻 Excluir o señalar por razones de género',
                                            '1.21 ⚖️ Manejo inadecuado de los conflictos'                             => '1.21 ⚖️ Manejo inadecuado de los conflictos',
                                            '1.22 🏛️ Atentar contra el buen nombre de la comunidad'                   => '1.22 🏛️ Atentar contra el buen nombre de la comunidad',
                                            '1.23 🔥 Generar enfrentamientos'                                         => '1.23 🔥 Generar enfrentamientos',
                                            '1.24 🇨🇴 Irrespetar los símbolos patrios y/o institucionales'            => '1.24 🇨🇴 Irrespetar los símbolos patrios y/o institucionales',
                                            '1.25 👥 Crear y/o pertenecer a grupos en redes sociales'                 => '1.25 👥 Crear y/o pertenecer a grupos en redes sociales',
                                            '1.26 📦 No portar materiales institucionales'                            => '1.26 📦 No portar materiales institucionales',
                                            '1.27 🏃 Evadir clases o actividades'                                      => '1.27 🏃 Evadir clases o actividades',
                                            '1.28 🛑 Acto en contra del mantenimiento'                                => '1.28 🛑 Acto en contra del mantenimiento',
                                            '1.29 🚲 Usar mecanismos de movilidad (bicicletas, patinetas, etc.)'      => '1.29 🚲 Usar mecanismos de movilidad (bicicletas, patinetas, etc.)',
                                            '1.30 🏃‍♂️ Correr en lugares no adecuados / porte de elementos ajenos'    => '1.30 🏃‍♂️ Correr en lugares no adecuados / porte de elementos ajenos',
                                            // ──────────── BLOQUE 2 ────────────
                                            '2.1 3️⃣ Acumular tres amonestaciones'                                    => '2.1 3️⃣ Acumular tres amonestaciones',
                                            '2.2 🚌 Promover desórdenes en el transporte escolar'                     => '2.2 🚌 Promover desórdenes en el transporte escolar',
                                            '2.3 👤 Irrespetar la individualidad de miembros de la Comunidad Educativa'=> '2.3 👤 Irrespetar la individualidad de miembros de la Comunidad Educativa',
                                            '2.4 🎉 Organizar, realizar y participar en paseos, eventos y salidas'     => '2.4 🎉 Organizar, realizar y participar en paseos, eventos y salidas',
                                            '2.5 😒 Manifestar indiferencia y grosería ante observaciones'            => '2.5 😒 Manifestar indiferencia y grosería ante observaciones',
                                            '2.6 👊 Agredir en cualquier forma'                                       => '2.6 👊 Agredir en cualquier forma',
                                            '2.7 👎 Generar actitudes negativas, de rechazo o exclusión'              => '2.7 👎 Generar actitudes negativas, de rechazo o exclusión',
                                            '2.8 🎵 Escuchar/publicar música vulgar o violenta'                       => '2.8 🎵 Escuchar/publicar música vulgar o violenta',
                                            '2.9 🎊 Celebrar inadecuadamente cualquier evento'                        => '2.9 🎊 Celebrar inadecuadamente cualquier evento',
                                            '2.10 🎲 Participar o realizar cualquier tipo de apuesta o juegos de azar'=> '2.10 🎲 Participar o realizar cualquier tipo de apuesta o juegos de azar',
                                            '2.11 🙉 Hacer caso omiso de forma reiterativa a los llamados de atención' => '2.11 🙉 Hacer caso omiso de forma reiterativa a los llamados de atención',
                                            '2.12 🚫 Ausentarse del Colegio sin la debida autorización'               => '2.12 🚫 Ausentarse del Colegio sin la debida autorización',
                                            '2.13 🚪 Cambiar de transporte o salir con personas no autorizadas'       => '2.13 🚪 Cambiar de transporte o salir con personas no autorizadas',
                                            '2.14 📸 Fotografiar o filmar con uniforme contenido inadecuado'          => '2.14 📸 Fotografiar o filmar con uniforme contenido inadecuado',
                                            '2.15 📜 Portar escritos, videos o carteles con material inadecuado'      => '2.15 📜 Portar escritos, videos o carteles con material inadecuado',
                                            '2.16 🔨 Participar en actos intencionales dañando la planta física'      => '2.16 🔨 Participar en actos intencionales dañando la planta física',
                                            '2.17 🙅 Asumir actitudes desobligantes y/o de desacato'                  => '2.17 🙅 Asumir actitudes desobligantes y/o de desacato',
                                            '2.18 🔄 Permanecer con el uniforme en jornada contraria'                 => '2.18 🔄 Permanecer con el uniforme en jornada contraria',
                                            '2.19 ✂️ Dañar o rayar prendas del uniforme o el cuerpo'                  => '2.19 ✂️ Dañar o rayar prendas del uniforme o el cuerpo',
                                            '2.20 🚌 Comportamiento indebido en salidas pedagógicas'                  => '2.20 🚌 Comportamiento indebido en salidas pedagógicas',
                                            '2.21 🏚️ Deteriorar avisos, afiches, carteles o mensajes'                => '2.21 🏚️ Deteriorar avisos, afiches, carteles o mensajes',
                                            '2.22 ⚠️ Participar en eventos que perjudiquen el buen nombre'            => '2.22 ⚠️ Participar en eventos que perjudiquen el buen nombre',
                                            '2.23 💨 Arrojar sustancias olorosas o extravagantes'                     => '2.23 💨 Arrojar sustancias olorosas o extravagantes',
                                            '2.24 🔞 Gestos o comportamientos eróticos dentro de la Institución'      => '2.24 🔞 Gestos o comportamientos eróticos dentro de la Institución',
                                            '2.25 📢 Crear falsas alarmas tendientes a provocar pánico'               => '2.25 📢 Crear falsas alarmas tendientes a provocar pánico',
                                            '2.26 🌐 Uso inapropiado de sistemas de comunicación'                     => '2.26 🌐 Uso inapropiado de sistemas de comunicación',
                                            '2.27 🕍 Irrespeto a símbolos religiosos, patrios o institucionales'       => '2.27 🕍 Irrespeto a símbolos religiosos, patrios o institucionales',
                                            '2.28 📜 Actos contra la moral, la verdad, la filosofía del Colegio'      => '2.28 📜 Actos contra la moral, la verdad, la filosofía del Colegio',
                                            '2.29 🚧 Impedir la ejecución del Manual de Convivencia'                 => '2.29 🚧 Impedir la ejecución del Manual de Convivencia',
                                            '2.30 🔄 Incumplimiento sistemático de las normas'                        => '2.30 🔄 Incumplimiento sistemático de las normas',
                                            '2.31 🤝 Complicidad para violar el Manual'                               => '2.31 🤝 Complicidad para violar el Manual',
                                            '2.32 🚫 Desacatar instrucciones, responder inapropiadamente'            => '2.32 🚫 Desacatar instrucciones, responder inapropiadamente',
                                            '2.33 💪 Imponer poder sobre otras personas'                              => '2.33 💪 Imponer poder sobre otras personas',
                                            '2.34 💊 Medicar o automedicarse sin autorización'                        => '2.34 💊 Medicar o automedicarse sin autorización',
                                            '2.35 ⚡ Portar o consumir vapeadores, bebidas energizantes, etc.'         => '2.35 ⚡ Portar o consumir vapeadores, bebidas energizantes, etc.',
                                            '2.36 🗯️ Escribir letreros o dibujos insultantes'                        => '2.36 🗯️ Escribir letreros o dibujos insultantes',
                                            '2.37 💼 Incurrir en actos fraudulentos / derechos de autor'              => '2.37 💼 Incurrir en actos fraudulentos / derechos de autor',
                                            '2.38 🚫 Incumplir compromisos académicos o de convivencia'               => '2.38 🚫 Incumplir compromisos académicos o de convivencia',
                                            '2.39 🤼 Contacto físico brusco o agresivo no consentido'                => '2.39 🤼 Contacto físico brusco o agresivo no consentido',
                                            '2.40 🏳️‍🌈 Acoso por homofobia o actitudes sexistas'                      => '2.40 🏳️‍🌈 Acoso por homofobia o actitudes sexistas',
                                            '2.41 🛡️ Cualquier forma de bullying'                                   => '2.41 🛡️ Cualquier forma de bullying',
                                            '2.42 ⚠️ Amenazas o maltrato repetitivo y sistemático'                   => '2.42 ⚠️ Amenazas o maltrato repetitivo y sistemático',
                                            '2.43 👄 Gestos o actos irrespetuosos con connotación sexual'             => '2.43 👄 Gestos o actos irrespetuosos con connotación sexual',
                                            '2.44 📿 Uso de accesorios no permitidos (piercings, etc.)'               => '2.44 📿 Uso de accesorios no permitidos (piercings, etc.)',
                                            '2.45 ✉️ Mensajes sexuales ofensivos en espacios públicos'               => '2.45 ✉️ Mensajes sexuales ofensivos en espacios públicos',
                                            '2.46 🔪 Agresiones reiterativas con contenido sexual'                    => '2.46 🔪 Agresiones reiterativas con contenido sexual',
                                            '2.47 🌐 Ciberacoso o publicar fotos que afecten a la comunidad'          => '2.47 🌐 Ciberacoso o publicar fotos que afecten a la comunidad',
                                            '2.48 🤝 Actos que atenten contra la dignidad o principios del Colegio'   => '2.48 🤝 Actos que atenten contra la dignidad o principios del Colegio',
                                            '2.49 🎯 Juegos que pongan en riesgo la integridad física'                => '2.49 🎯 Juegos que pongan en riesgo la integridad física',
                                            '2.50 🤐 Actitud pasiva o cómplice ante conductas indebidas'              => '2.50 🤐 Actitud pasiva o cómplice ante conductas indebidas',
                                            '2.51 🗣️ Burlas, chismes, calumnias o bromas ofensivas'                  => '2.51 🗣️ Burlas, chismes, calumnias o bromas ofensivas',
                                            '2.52 🏚️ Daño a bienes institucionales o privados'                      => '2.52 🏚️ Daño a bienes institucionales o privados',
                                            '2.53 🤬 Agredir verbal o físicamente a cualquier persona'               => '2.53 🤬 Agredir verbal o físicamente a cualquier persona',
                                            '2.54 🗣️ Maltrato o vocabulario desmedido hacia la comunidad'            => '2.54 🗣️ Maltrato o vocabulario desmedido hacia la comunidad',
                                            '2.55 🚫 Agresiones verbales con contenido discriminatorio'              => '2.55 🚫 Agresiones verbales con contenido discriminatorio',
                                            '2.56 🛑 Chantaje o intimidación de cualquier índole'                    => '2.56 🛑 Chantaje o intimidación de cualquier índole',
                                        ],
                                        null,
                                        [
                                            'class'       => 'form-control select2',
                                            'id'          => 'observacion',
                                            'required'    => true,
                                            'placeholder' => 'Seleccione la observación…',
                                        ]
                                    ) !!}
                                </div>
                            </div>
                    
                            <div class="col-md-6">
                                <div class="form-group form-md-line-input has-success"> 
                                    <label for="form_control_1">Acciones Pedagógicas</label>
                                    {!!Form::textarea('acciones',null,
                                    [
                                        'class'=>'form-control',
                                        'id'=>'acciones', 
                                        'required'=>'true', 
                                        'row'=>'2',
                                        'style'=> 'margin: 0px 46.5px 0px 0px; width: 522px; height: 126px;',         
                                    ])!!}
                                </div>
                            </div>

                            <div class="col-md-12 well">
                                "Tenga en cuenta que el archivo a cargar debe estar en fomato PDF, PNG O JPG."
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label col-md-3">Cargar archivo</label>
                                    <div class="col-md-3">
                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                            <div class="input-group input-large">
                                                <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                                    <i class="fa fa-file fileinput-exists"></i>
                                                    <span class="fileinput-filename"> </span>
                                                </div>
                                                <span class="input-group-addon btn default btn-file">
                                                    <span class="fileinput-new"> Seleccione el archivo </span>
                                                    <span class="fileinput-exists"> Cambiar </span>
                                                    <input type="file" name="archivo" id="archivo" accept=".pdf,.jpg,.jpeg,.png"> </span>
                                                <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> <Em>Eliminar</Em> </a>
                                            </div>
                                            <br>
                                            <br>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- <div class="col-md-6">
                                <div class="form-group form-md-line-input has-success"> 
                                    <label for="form_control_1">Seguimiento</label>
                                    {!!Form::textarea('seguimiento',null,
                                    [
                                        'class'=>'form-control',
                                        'id'=>'seguimiento', 
                                        'required'=>'true', 
                                        'row'=>'2',
                                        'style'=> 'margin: 0px 46.5px 0px 0px; width: 522px; height: 126px;',
                                    ])!!}
                                </div>
                            </div>
                    
                            <div class="col-md-6">
                                <div class="form-group form-md-line-input has-success"> 
                                    <label for="form_control_1">Resultado Obtenido</label>
                                    {!!Form::textarea('obtenido',null,
                                    [
                                        'class'=>'form-control',
                                        'id'=>'obtenido', 
                                        'required'=>'true', 
                                        'row'=>'2',
                                        'style'=> 'margin: 0px 46.5px 0px 0px; width: 522px; height: 126px;',
                                    ])!!}
                                </div>
                            </div>
                    
                            <div class="col-md-6">
                                <div class="form-group form-md-line-input has-success"> 
                                    <label for="form_control_1">Descargos del Estudiante</label>
                                    {!!Form::textarea('descargos',null,
                                    [
                                        'class'=>'form-control',
                                        'id'=>'descargos', 
                                        'row'=>'2',
                                        'style'=> 'margin: 0px 46.5px 0px 0px; width: 522px; height: 126px;',
                                        'disabled' => 'disabled',
                                    ])!!}
                                </div>
                            </div>
                    
                            <div class="col-md-6">
                                <div class="form-group form-md-line-input has-success"> 
                                    <label for="form_control_1">Compromisos del Estudiante</label>
                                    {!!Form::textarea('compromisos',null,
                                    [
                                        'class'=>'form-control',
                                        'id'=>'compromisos', 
                                        'row'=>'2',
                                        'style'=> 'margin: 0px 46.5px 0px 0px; width: 522px; height: 126px;',
                                        'disabled' => 'disabled',
                                    ])!!}
                                </div>
                            </div>                 --}}
                                    <div class="form-body">
                                        <input type="hidden" name="id_estudiante" id="id_estudiante" value="0">
                                        <input type="hidden" name="id_grupo" id="id_grupo" value="0">  
                                        <input type="hidden" name="i_pk_id" id="i_pk_id" value="0">  
                                    </div>                                
                                    <div class="row">
                                        <div class="col-md-12 form-group form-md-line-input has-success">
                                            <div class="form-actions noborder text-center">
                                                {{ Form::submit('Crear Observacion', ['class' => 'btn green', 'id' => 'btn_submit_2']) }}
                                            </div>
                                        </div>
                                    </div>
                    </div>
                {{ Form::close() }}
                                    
            @endcomponent
   
        </div>
        
    
@endsection


@push('functions')
<!-- Toastr Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/ui-toastr.js') }}" type="text/javascript"></script>
<!-- Datatables Scripts -->
    <script src="{{ asset('assets/global/scripts/datatable.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/datatables/datatables.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/table-datatable.js') }}" type="text/javascript"></script>
<!-- Modal Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modalmanager.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modal.js') }}" type="text/javascript"></script>
        <!-- SweetAlert Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.min.js') }}"
            type="text/javascript"></script>

<!-- Validation Scripts -->
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/jquery.validate.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/additional-methods.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/localization/messages_es.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/form-validation-md.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/general-request.js') }}" type="text/javascript"></script>
<!-- Select2 Script -->
    <script src="{{ asset('assets/global/plugins/select2/js/select2.full.min.js') }}" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/i18n/es.js"></script>

<!-- Select picker -->
    <script src="{{ asset('assets/global/plugins/bootstrap-select/js/bootstrap-select.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/actividad/actividad.js?v=2019-08-17') }}" type="text/javascript"></script> 

    <script src="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js') }}" type="text/javascript"></script>
@endpush


@push('functions')
<script>
    $(document).ready(function() {
        @if (session('message')) 
        swal({
            title: "{{ session('title') }}",
            text: "{{ session('message') }}",
            buttonsStyling: false,
            confirmButtonClass: "btn btn-success",
            type: "{{ session('type') }}",
        });
    @endif  
      $('#tabla').hide(500);
     $('#asignacion').hide(500);


    $(document).on("change", "#grupo", function(event) {

            var datos = {
            'val_grupo' : $("#grupo").val(),
            };
            $.post(
                '{{ route('api_estudiantes') }}',
                datos,
                function(data)
                {  
                    $options = '';
                    $.each(data.usuarios, function(index, dato) {
                        $options += '<option value="' + dato.id + '">' + dato.full_name + '</option>';
                    });

                    $("#estudiante").html($options);
                    $(".selectpicker").selectpicker('refresh');  

                }            
            );        

    });


    $('#buscar').on('submit', function (e) {
                e.preventDefault();
                  var idGrupo = $("#grupo").val();
                  var idEstud = $("#estudiante").val();
                    $('#tabla').show(1000);
                    $('#asignacion').show(1000);
                    actualizarTabla(idGrupo, idEstud);
    });

        function actualizarTabla(grupo, estuduante) {
          var idGrupo = grupo;
          var idEstud = estuduante;   

                $('#tbl_gestor').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: false,
                    "destroy": true,
                    language: {
                        "sProcessing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i> <span class="sr-only">Procesando...</span>',
                        "sLengthMenu": "Mostrar _MENU_ registros",
                        "sZeroRecords": "No se encontraron resultados",
                        "sEmptyTable": "Ningún dato disponible en esta tabla",
                        "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                        "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                        "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
                        "sInfoPostFix": "",
                        "sSearch": "Buscar:",
                        "sUrl": "",
                        "sInfoThousands": ",",
                        "sLoadingRecords": "Cargando...",
                        "oPaginate": {
                            "sFirst": "Primero",
                            "sLast": "Último",
                            "sNext": "Siguiente",
                            "sPrevious": "Anterior"
                        },
                        "oAria": {
                            "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                            "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                        }
                    },
                    "ajax": {
                        "url": '{{ route('obtener_tabla_observaciones') }}',
                        "type": 'POST',
                        "data": {'idGrupo': idGrupo,'idEstud': idEstud }
                    },
                    columns: [
                        {data: 'grupo', name: 'grupo'},
                        {data: 'estudiante', name: 'estudiante'},
                        {data: 'fecha', name: 'fecha'}, 
                        {data: 'observacion', name: 'observacion'}, 
                        {data: 'acciones', name: 'acciones'},
                        {data: 'evidencia', name: 'evidencia', orderable: false, searchable: false},
                        // {data: 'seguimiento', name: 'seguimiento'},
                        // {data: 'resultado', name: 'resultado'},
                        // {data: 'descargos', name: 'descargos'},
                        // {data: 'compromisos', name: 'compromisos'},
                        {data: 'editar', name: 'editar', orderable: false, searchable: false},
                        {data: 'eliminar', name: 'eliminar', orderable: false, searchable: false}
                    ],
                });
        }

            /*$('#grupo').change(function(e) {
                 var idGrupo=$("#grupo").val();
                 actualizarTabla(idGrupo);

            });*/

            $(document).on("change", "#grado", function(event) {

                var datos = {
                'val_vigencia' : $("#vigencia").val(),
                'val_grado' : $("#grado").val(),
                };
                $.post(
                    '{{ route('api_grupos') }}',
                    datos,
                    function(data)
                    {  
                        $options = '';
                        $.each(data, function(index, dato) {
                            $options += '<option value="' + dato.id + '">' + dato.text + '</option>';
                        });

                        $("#grupo").html($options);
                        $(".selectpicker").selectpicker('refresh');  

                    }            
                );        

            });

            
             $('#id_form_observacion').on('submit', function (e) {
                e.preventDefault();

                var estudiante =$("#estudiante").val();
                var grupo =$("#grupo").val();
                $("#id_grupo").val(grupo);
                $("#id_estudiante").val(estudiante);

                var formData = new FormData(document.getElementById('id_form_observacion'));
                $.ajax({
                    url: '{{ route('create_observacion') }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    dataType: "json",
                    success: function (data) {

                          actualizarTabla(grupo, estudiante);
                          swal({
                            title:  data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                            });
                    }
                });
                $("#fecha").val(' ');
                $("#observacion").val(' ');
                $("#acciones").val(' ');
                $("#seguimiento").val(' ');
                $("#obtenido").val(' ');
                $("#descargos").val(' ');
                $("#compromisos").val(' ');
            });

            $('#tbl_gestor').delegate('a[data-target="#eliminar_observacion"]', 'click', function (e) {
                e.preventDefault();
                let idObservador = $(this).data('gram');
                let grupo = $(this).data('grupo');
                let estudiante = $(this).data('estudiante');
                
                swal({
                    title: "¿Seguro de eliminar esta observación del estudiante?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#E11414",
                    confirmButtonCancel: "#2AE114",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Eliminar"
                }, function (isConfirm) {
                    if (isConfirm) {
                        $.get(
                            "{{ url('observador/eliminarObservacion') }}"+'/' + idObservador
                        ).done(function (data) {
                            console.log(data.message);
                            
                             //toastr.info(data.mensaje);
                            swal({
                            title:  data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                            });

                            actualizarTabla(grupo, estudiante);

                        });
                    }
                });

            });

            $('#tbl_gestor').delegate('a[data-target="#editar_observacion"]', 'click', function (e) {

               
                $('#i_pk_id').val($(this).data('gram'));

                $('#id_grupo').text({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('grupo')).trigger('change');

                $('#id_estudiante').text({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('estudiante')).trigger('change');

                $('#fecha').text({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('fecha')).trigger('change');

                $('#observacion').text({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('observacion')).trigger('change');

                $('#acciones').text({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('acciones')).trigger('change');

                $('#seguimiento').text({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('seguimiento')).trigger('change');

                $('#obtenido').text({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('resultado')).trigger('change');

                $('#compromisos').text({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('compromisos')).trigger('change');

                $('#descargos').text({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('descargos')).trigger('change');
            
            });

});
</script>
@endpush