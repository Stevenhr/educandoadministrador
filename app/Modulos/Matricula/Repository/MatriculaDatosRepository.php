<?php

namespace App\Modulos\Matricula\Repository;

use App\Modulos\Matricula\MatriculaDatos;
use App\Modulos\Matricula\MatriculaDatosAcademicos;
use App\Modulos\Matricula\MatriculaDatosAdicionales;
use App\Modulos\Matricula\MatriculaDatosDocumentos;
use App\Modulos\Matricula\Repository\MatriculaDatosInterface;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MatriculaDatosRepository implements MatriculaDatosInterface
{
	public function __construct(){}

	public function crear($data)
	{
		
		$modulo = new MatriculaDatos;
		return $this->procesar($modulo, $data);
	}

    public function dataTable($relaciones=[])
    {

            foreach (MatriculaDatos::cursor() as $modulo) {
                $actions = '<a href="javascript:;" data-id="'.$modulo->i_pk_id.'" data-nombre="'.$modulo->vc_modulo.'" data-estado="'.$modulo->i_estado.'"  data-direccion="'.$modulo->vc_redireccion.'" data-imagen="'.$modulo->vc_imagen.'"  data-to="false" class="btn btn-simple btn-warning btn-icon edit"><i class="icon-pencil"></i></a>';
                $table[] = [
                    'i_pk_id'           => $modulo->i_pk_id,
                    'vc_nombre'         => $modulo->vc_modulo,
                    'vc_redireccion'    => $modulo->vc_redireccion,
                    'vc_imagen'         => $modulo->vc_imagen,
                    'vc_estado'         => Configuracion::estado($modulo->i_estado),
                    'link'              => $actions
                ];
                $actions = null;
            }

        return Datatables::of($table)->addIndexColumn()->rawColumns(['link'])->make(true);
	}

	public function actualizar($request, $id)
	{
        $modulo = MatriculaDatos::find($id);
        
		return $this->procesar($modulo, $request);
	}

	public function obtener($id, $relaciones = [])
	{
        $modulo = MatriculaDatos::find($id);

		if (count($relaciones))
            $modulo->load($relaciones);

		return $modulo;
    }
    
    public function obtenerPorMatricula($id, $relaciones = [])
	{
        $modulo = MatriculaDatos::where('i_fk_id_matricula',$id)->first();

		if (count($relaciones))
            $modulo->load($relaciones);

		return $modulo;
    }
    
    public function obtenerEstudiantePorDocumento($id, $vigencia, $relaciones = [])
	{
        $modulo = MatriculaDatos::where('vc_num_documento',$id)->whereHas('matricula', function($q) use ($vigencia)
        {
            $q->where('vc_year', $vigencia);
        
        })->first();

		if (count($relaciones))
            $modulo->load($relaciones);

		return $modulo;
    }
    
    public function obtenerEstudiantePorNombre($name, $vigencia, $relaciones = [])
	{
        
        $modulo = MatriculaDatos::where(DB::raw("CONCAT(name,' ',vc_segundo_nombre,' ',vc_primer_apellido,' ',vc_segundo_apellido)"), 'LIKE', '%' . $name . '%')        
        ->whereHas('matricula', function($q) use ($vigencia)
        {
            //$q->where('vc_year', $vigencia);
        
        })->get();		
        
        if (count($relaciones))
        $modulo->load($relaciones);
        
		return $modulo;
	}

	public function eliminar($id)
	{
        $modulo = MatriculaDatos::find($id);

		return $modulo->delete();
	}

	public function obtenerTodo( $relaciones = [])
	{
        $modulo = MatriculaDatos::all();

		if (count($relaciones))
            $modulo->load($relaciones);

		return $modulo;
	}

	private function procesar($modulo, $request)
	{
		//dd("hols3");
    
		$modulo->i_fk_id_user = Auth::id();
        $modulo->i_fk_id_matricula = $request['id_matricula'];
        $modulo->i_fk_tipo_documento = $request['i_fk_tipo_documento'];
        $modulo->vc_num_documento = $request['vc_num_documento'];
        $modulo->i_fk_departamento = $request['i_fk_departamento'];
        $modulo->i_fk_municipio = $request['i_fk_municipio'];
        $modulo->name = $request['name'];
        $modulo->vc_segundo_nombre = $request['vc_segundo_nombre'];
        $modulo->vc_primer_apellido = $request['vc_primer_apellido'];
        $modulo->vc_segundo_apellido = $request['vc_segundo_apellido'];
        $modulo->i_fk_genero = $request['i_fk_genero'];
        $modulo->dt_fecha_nacimiento = $request['dt_fecha_nacimiento'];
        $modulo->i_fk_departamento_naci = $request['i_fk_departamento_naci'];
        $modulo->i_fk_municipio_naci = $request['i_fk_municipio_naci'];
        $modulo->vc_direccion = $request['vc_direccion'];
        $modulo->i_fk_departamento_resi =  $request['i_fk_departamento_resi'];
        $modulo->i_fk_municipio_resi = $request['i_fk_municipio_resi'];
        $modulo->vc_barrio = $request['vc_barrio'];
        $modulo->vc_zona = $request['vc_zona'];
        $modulo->vc_telefono = $request['vc_telefono'];
        $modulo->vc_apartamento = $request['vc_apartamento'];
        $modulo->vc_torre = $request['vc_torre'];
        $modulo->i_fk_id_eps = $request['i_fk_id_eps'];
        $modulo->vc_ips = $request['vc_ips'];
        $modulo->vc_ars = $request['vc_ars'];
        $modulo->i_fk_id_tipo_sangre = $request['i_fk_id_tipo_sangre'];
        $modulo->i_poblacion_victima = $request['i_poblacion_victima'];
        $modulo->dt_fecha_expulsion = $request['dt_fecha_expulsion'];
        $modulo->i_fk_departamento_expul = $request['i_fk_departamento_expul'];
        $modulo->i_fk_municipio_expul = $request['i_fk_municipio_expul'];
        $modulo->i_sisben = $request['i_sisben'];
        $modulo->vc_num_sisben = $request['vc_num_sisben'];
        $modulo->vc_num_carnet_sisben = $request['vc_num_carnet_sisben'];
        $modulo->i_nivel_sisben = $request['i_nivel_sisben'];
        $modulo->i_estrato = $request['i_estrato'];
        $modulo->i_p1_alumno_madre = $request['i_p1_alumno_madre'];
        $modulo->i_p2_beneficiario_madre = $request['i_p2_beneficiario_madre'];
        $modulo->i_p2_beneficiario_vetera = $request['i_p2_beneficiario_vetera'];
        $modulo->i_p2_beneficiario_heroe = $request['i_p2_beneficiario_heroe'];
        $modulo->i_resguardo = $request['i_resguardo'];
        $modulo->i_etnia = $request['i_etnia'];
        
        if($request['idimagen']!="") 
        $modulo->vc_imagen_foto = ($request['idimagen']) ? $request['idimagen'] : null;
		
        $modulo->save();
		            
        return $modulo;
	}


	public function crearRegistroImg($data)
	{
		$path = $data->file('photo');
		$type = pathinfo($path, PATHINFO_EXTENSION);
		$datImg = file_get_contents($path);
		$base64 = 'data:image/' . $type . ';base64,' . base64_encode($datImg);
		
		$matricula = $this->obtenerPorMatricula($data['id_matricula']);
		if($matricula){

            $matricula['vc_imagen_foto'] = $base64;
            $matricula['i_fk_id_user'] = Auth::id();
			$matricula->save();

		}else
		{
			$matricula = new MatriculaDatos;
            $matricula['i_fk_id_matricula'] = $data['id_matricula'];
            $matricula['vc_imagen_foto'] = $base64;
            $matricula['i_fk_id_user'] = Auth::id();
			$matricula->save();
        }
        
        return $matricula;
	
	}


	public function generateRandomString($length = 10, $id) { 
	    return $id."_".substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length); 
    } 


    public function crear_academico($data)
	{
		$modulo = new MatriculaDatosAcademicos;
		return $this->procesar_academico($modulo, $data);
    }
    
    public function actualizar_academico($request, $id)
	{
        $modulo = MatriculaDatosAcademicos::find($id);

		return $this->procesar_academico($modulo, $request);
    }
    
    
	private function procesar_academico($modulo, $request)
	{
		if($request['id_matricula_pasada']>0){
            $datosPasados = MatriculaDatosAcademicos::where('i_fk_id_matricula',$request['id_matricula_pasada'])->get();

            foreach ($datosPasados as $key => $datosPasa) {
                # code...
                $modulop = new MatriculaDatosAcademicos;
                $modulop->i_fk_id_user = Auth::id();
                $modulop->i_fk_id_matricula = $request['id_matricula'];
                $modulop->i_fk_grado = $datosPasa->i_fk_grado;
                $modulop->i_fk_tipo_institucion = $datosPasa->i_fk_tipo_institucion;
                $modulop->vc_year =  $datosPasa->vc_year;
                $modulop->vc_institucion =  $datosPasa->vc_institucion;
                $modulop->save();
            }

        }

		$modulo->i_fk_id_user = Auth::id();
        $modulo->i_fk_id_matricula = $request['id_matricula'];
        $modulo->i_fk_grado = $request['i_fk_grado'];
        $modulo->i_fk_tipo_institucion = $request['i_fk_tipo_institucion'];
        $modulo->vc_year = $request['vc_year'];
        $modulo->vc_institucion = $request['vc_institucion'];
		$modulo->save();
        
        $datos = MatriculaDatosAcademicos::with('grados','tipo_institucion')->where('i_fk_id_matricula',$request['id_matricula'])
                ->orderBy('vc_year')
                ->get();
    
        return response()->json(['respuesta'=>$modulo, 'datos'=>$datos]);
    }
    
    public function obtenerPorMatriculaAcademica($id, $relaciones = [])
	{
        $modulo = MatriculaDatosAcademicos::where('i_fk_id_matricula',$id)->orderBy('vc_year')->get();

		if (count($relaciones))
            $modulo->load($relaciones);

		return $modulo;
    }
    

    public function eliminar_academico($id)
	{
        $modulo = MatriculaDatosAcademicos::find($id);
		return response()->json(['elimando'=>$modulo->delete()]);
    }
    


    public function crear_adicionales($data)
	{
		$modulo = new MatriculaDatosAdicionales;
		return $this->procesar_adicionales($modulo, $data);
    }
    
    public function actualizar_adicionales($request, $id)
	{
        $modulo = MatriculaDatosAdicionales::find($id);

		return $this->procesar_adicionales($modulo, $request);
    }

    private function procesar_adicionales($modulo, $request)
	{
		
		$modulo->i_fk_id_user = Auth::id();
        $modulo->i_fk_id_matricula = $request['id_matricula'];
        $modulo->i_limitaciones = (isset($request['i_limitaciones']))?json_encode($request['i_limitaciones'] ):'';
        $modulo->i_capacidades = (isset($request['i_capacidades']))?json_encode($request['i_capacidades']):'';
        $modulo->tx_problematicas = $request['tx_problematicas'];
        $modulo->vc_sector_privado = $request['vc_sector_privado'];
        $modulo->vc_sector_privado_cual = $request['vc_sector_privado_cual'];
        $modulo->vc_otro_municipio = $request['vc_otro_municipio'];
        $modulo->vc_otro_municipio_cual = $request['vc_otro_municipio_cual'];
        $modulo->vc_institu_bienestar = $request['vc_institu_bienestar'];
        $modulo->vc_institu_bienestar_cual = $request['vc_institu_bienestar_cual'];
        $modulo->vc_situa_anterior = $request['vc_situa_anterior'];
        $modulo->i_fk_tipo_documento_f2 = $request['i_fk_tipo_documento_f2'];
        $modulo->vc_num_documento_f2 = $request['vc_num_documento_f2'];
        $modulo->i_fk_departamento_f2 = $request['i_fk_departamento_f2'];
        $modulo->i_fk_municipio_f2 = $request['i_fk_municipio_f2'];
        $modulo->name_f2 = $request['name_f2'];
        $modulo->vc_segundo_nombre_f2 = $request['vc_segundo_nombre_f2'];
        $modulo->vc_primer_apellido_f2 = $request['vc_primer_apellido_f2'];
        $modulo->vc_segundo_apellido_f2 = $request['vc_segundo_apellido_f2'];
        $modulo->vc_direccion_f2 = $request['vc_direccion_f2'];
        $modulo->vc_telefono_f2 = $request['vc_telefono_f2'];
        $modulo->vc_celular_f2 = $request['vc_celular_f2'];
        $modulo->vc_parentesco_f2 = $request['vc_parentesco_f2'];
        $modulo->vc_pais_f2 = $request['vc_pais_f2'];
        $modulo->d_fecha_vencimiento_f2 = $request['d_fecha_vencimiento_f2'];
        $modulo->vc_acudiente_f2 = (isset($request['vc_acudiente_f2']))?$request['vc_acudiente_f2']:null;
        $modulo->i_fk_tipo_documento_f1 = $request['i_fk_tipo_documento_f1'];
        $modulo->vc_num_documento_f1 = $request['vc_num_documento_f1'];
        $modulo->i_fk_departamento_f1 = $request['i_fk_departamento_f1'];
        $modulo->i_fk_municipio_f1 = $request['i_fk_municipio_f1'];
        $modulo->name_f1 = $request['name_f1'];
        $modulo->vc_segundo_nombre_f1 = $request['vc_segundo_nombre_f1'];
        $modulo->vc_primer_apellido_f1 = $request['vc_primer_apellido_f1'];
        $modulo->vc_segundo_apellido_f1 = $request['vc_segundo_apellido_f1'];
        $modulo->vc_direccion_f1 = $request['vc_direccion_f1'];
        $modulo->vc_telefono_f1 = $request['vc_telefono_f1'];
        $modulo->vc_celular_f1 = $request['vc_celular_f1'];
        $modulo->vc_parentesco_f1 = $request['vc_parentesco_f1'];
        $modulo->vc_pais_f1 = $request['vc_pais_f1'];
        $modulo->d_fecha_vencimiento_f1 = $request['d_fecha_vencimiento_f1'];
        $modulo->vc_acudiente_f1 = (isset($request['vc_acudiente_f1']))?$request['vc_acudiente_f1']:null;
		$modulo->save();
    
        return $modulo;
    }


    public function obtenerPorMatriculaAdicional($id, $relaciones = [])
	{
        $modulo = MatriculaDatosAdicionales::where('i_fk_id_matricula',$id)->first();

		if (count($relaciones))
            $modulo->load($relaciones);

		return $modulo;
    }

    public function obtenerPorMatriculaDocumentos($id, $relaciones = [])
	{
        $modulo = MatriculaDatosDocumentos::where('i_fk_id_matricula',$id)->first();

		if (count($relaciones))
            $modulo->load($relaciones);

		return $modulo;
    }


    public function subir_upload_documentos($request)
	{
        $respuesta=false;
        $mensaje='';

        $matricula = $this->obtenerPorMatriculaDocumentos($request['id_matricula']);
		if(!$matricula){
            $matricula = new MatriculaDatosDocumentos;
            $matricula->i_fk_id_matricula = $request['id_matricula'];
            $matricula->i_fk_id_user = Auth::id();

        }

        if(isset($request['documento']) && $request['tipo'] === 'formulario_inscripcion'){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20,$request['id_matricula'] ).".".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('formularioInscripcion')->exists($matricula->vc_form_inscripcion);
                //dd($oldfileexists);
                //Delete old avatar
                if($oldfileexists){
                    \Storage::disk('formularioInscripcion')->delete( $matricula->vc_form_inscripcion );
                } 

	        $matricula->vc_form_inscripcion=$nombre;
            \Storage::disk('formularioInscripcion')->put($nombre,  \File::get($file));
            $mensaje = "Bien hecho!!, Documento inscripción cargado con exito. ";
            $respuesta=true;
            $id_div="div_formulario_inscripcion";
            $ruta= route('ver_archivo', [ 'archivo' => $nombre, 'disk' => 'formularioInscripcion' ]);
        }
        

        if(isset($request['documento']) && $request['tipo'] === 'formulario_contrato'){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20,$request['id_matricula'] ).".".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('formularioContrato')->exists($matricula->vc_form_contrato);
                //dd($oldfileexists);
                //Delete old avatar
                if($oldfileexists){
                    \Storage::disk('formularioContrato')->delete( $matricula->vc_form_contrato );
                } 

	        $matricula->vc_form_contrato=$nombre;
            \Storage::disk('formularioContrato')->put($nombre,  \File::get($file));
            $mensaje = "Bien hecho!!, Documento contrato matricula cargado con exito. ";
            $respuesta=true;
            $id_div="div_formulario_contrato";
            $ruta= route('ver_archivo', [ 'archivo' => $nombre, 'disk' => 'formularioContrato' ]);

        }
        

        if(isset($request['documento']) && $request['tipo'] === 'formulario_pagare'){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20,$request['id_matricula'] ).".".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('formularioPagare')->exists($matricula->vc_form_pagare);
                //dd($oldfileexists);
                //Delete old avatar
                if($oldfileexists){
                    \Storage::disk('formularioPagare')->delete( $matricula->vc_form_pagare );
                } 

	        $matricula->vc_form_pagare=$nombre;
            \Storage::disk('formularioPagare')->put($nombre,  \File::get($file));
            $mensaje = "Bien hecho!!, Documento pagare cargado con exito. ";
            $respuesta=true;
            $id_div="div_formulario_pagare";
            $ruta= route('ver_archivo', [ 'archivo' => $nombre, 'disk' => 'formularioPagare' ]);
        }
        

        if(isset($request['documento']) && $request['tipo'] === 'formulario_registroc'){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20,$request['id_matricula'] ).".".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('formularioRegistroc')->exists($matricula->vc_form_registro_tarjeta);
                //dd($oldfileexists);
                //Delete old avatar
                if($oldfileexists){
                    \Storage::disk('formularioRegistroc')->delete( $matricula->vc_form_registro_tarjeta );
                } 

	        $matricula->vc_form_registro_tarjeta=$nombre;
            \Storage::disk('formularioRegistroc')->put($nombre,  \File::get($file));
            $mensaje = "Bien hecho!!, Documento registro civil/ tarjeta cargado con exito. ";
            $respuesta=true;
            $id_div="div_formulario_registroc";
            $ruta= route('ver_archivo', [ 'archivo' => $nombre, 'disk' => 'formularioRegistroc' ]);
        }
        

        if(isset($request['documento']) && $request['tipo'] === 'formulario_eps_sisben'){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20,$request['id_matricula'] ).".".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('formularioAfiliacion')->exists($matricula->vc_form_afiliacion);
                //dd($oldfileexists);
                //Delete old avatar
                if($oldfileexists){
                    \Storage::disk('formularioAfiliacion')->delete( $matricula->vc_form_afiliacion );
                } 

	        $matricula->vc_form_afiliacion=$nombre;
            \Storage::disk('formularioAfiliacion')->put($nombre,  \File::get($file));
            $mensaje = "Bien hecho!!, Documento eps/sisben cargado con exito. ";
            $respuesta=true;
            $id_div="div_formulario_eps_sisben";
            $ruta= route('ver_archivo', [ 'archivo' => $nombre, 'disk' => 'formularioAfiliacion' ]);
        }
        
        
        if(isset($request['documento']) && $request['tipo'] === 'formulario_vacunas'){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20,$request['id_matricula'] ).".".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('formularioVacunas')->exists($matricula->vc_form_vacunas);
                //dd($oldfileexists);
                //Delete old avatar
                if($oldfileexists){
                    \Storage::disk('formularioVacunas')->delete( $matricula->vc_form_vacunas );
                } 

	        $matricula->vc_form_vacunas=$nombre;
            \Storage::disk('formularioVacunas')->put($nombre,  \File::get($file));
            $mensaje = "Bien hecho!!, Documento carnet de vacunas cargado con exito. ";
            $respuesta=true;
            $id_div="div_formulario_vacunas";
            $ruta= route('ver_archivo', [ 'archivo' => $nombre, 'disk' => 'formularioVacunas' ]);
        }
        

         
        if(isset($request['documento']) && $request['tipo'] === 'formulario_certificadoM'){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20,$request['id_matricula'] ).".".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('formularioCertificadosM')->exists($matricula->vc_form_examen);
                //dd($oldfileexists);
                //Delete old avatar
                if($oldfileexists){
                    \Storage::disk('formularioCertificadosM')->delete( $matricula->vc_form_examen );
                } 

	        $matricula->vc_form_examen=$nombre;
            \Storage::disk('formularioCertificadosM')->put($nombre,  \File::get($file));
            $mensaje = "Bien hecho!!, Documento certificado medico cargado con exito. ";
            $respuesta=true;
            $id_div="div_formulario_certificadoM";
            $ruta= route('ver_archivo', [ 'archivo' => $nombre, 'disk' => 'formularioCertificadosM' ]);
        }
        

          
        if(isset($request['documento']) && $request['tipo'] === 'formulario_cedulaF'){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20,$request['id_matricula'] ).".".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('formularioCedulaF')->exists($matricula->vc_form_cedulas_acudientes);
                //dd($oldfileexists);
                //Delete old avatar
                if($oldfileexists){
                    \Storage::disk('formularioCedulaF')->delete( $matricula->vc_form_cedulas_acudientes );
                } 

	        $matricula->vc_form_cedulas_acudientes=$nombre;
            \Storage::disk('formularioCedulaF')->put($nombre,  \File::get($file));
            $mensaje = "Bien hecho!!, Documento cedulas acudientes cargado con exito. ";
            $respuesta=true;
            $id_div="div_formulario_cedulaF";
            $ruta= route('ver_archivo', [ 'archivo' => $nombre, 'disk' => 'formularioCedulaF' ]);
        }
        

        if(isset($request['documento']) && $request['tipo'] === 'formulario_certifi_laboral'){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20,$request['id_matricula'] ).".".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('formularioCertificadoL')->exists($matricula->vc_form_certificado_laboral);
                //dd($oldfileexists);
                //Delete old avatar
                if($oldfileexists){
                    \Storage::disk('formularioCertificadoL')->delete( $matricula->vc_form_certificado_laboral );
                } 

	        $matricula->vc_form_certificado_laboral=$nombre;
            \Storage::disk('formularioCertificadoL')->put($nombre,  \File::get($file));
            $mensaje = "Bien hecho!!, Documento certificado laboral cargado con exito. ";
            $respuesta=true;
            $id_div="div_formulario_certifi_laboral";
            $ruta= route('ver_archivo', [ 'archivo' => $nombre, 'disk' => 'formularioCertificadoL' ]);
        }
        
        
        if(isset($request['documento']) && $request['tipo'] === 'formulario_recibo'){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20,$request['id_matricula'] ).".".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('formularioRecibo')->exists($matricula->vc_form_recibo);
                //dd($oldfileexists);
                //Delete old avatar
                if($oldfileexists){
                    \Storage::disk('formularioRecibo')->delete( $matricula->vc_form_recibo );
                } 

	        $matricula->vc_form_recibo=$nombre;
            \Storage::disk('formularioRecibo')->put($nombre,  \File::get($file));
            $mensaje = "Bien hecho!!, Documento recibo cargado con exito. ";
            $respuesta=true;
            $id_div="div_formulario_recibo";
            $ruta= route('ver_archivo', [ 'archivo' => $nombre, 'disk' => 'formularioRecibo' ]);
        }
        

        if(isset($request['documento']) && $request['tipo'] === 'formulario_pazysalvo'){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20,$request['id_matricula'] ).".".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('formularioPazySalvo')->exists($matricula->vc_form_pazysalvo);
                //dd($oldfileexists);
                //Delete old avatar
                if($oldfileexists){
                    \Storage::disk('formularioPazySalvo')->delete( $matricula->vc_form_pazysalvo );
                } 

	        $matricula->vc_form_pazysalvo=$nombre;
            \Storage::disk('formularioPazySalvo')->put($nombre,  \File::get($file));
            $mensaje = "Bien hecho!!, Documento paz y salvo cargado con exito. ";
            $respuesta=true;
            $id_div="div_formulario_pazysalvo";
            $ruta= route('ver_archivo', [ 'archivo' => $nombre, 'disk' => 'formularioPazySalvo' ]);
        }
        

        
        if(isset($request['documento']) && $request['tipo'] === 'formulario_boletin'){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20,$request['id_matricula'] ).".".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('formularioBoletin')->exists($matricula->vc_form_boletin);
                //dd($oldfileexists);
                //Delete old avatar
                if($oldfileexists){
                    \Storage::disk('formularioBoletin')->delete( $matricula->vc_form_boletin );
                } 

	        $matricula->vc_form_boletin=$nombre;
            \Storage::disk('formularioBoletin')->put($nombre,  \File::get($file));
            $mensaje = "Bien hecho!!, Documento boletin cargado con exito. ";
            $respuesta=true;
            $id_div="div_formulario_boletin";
            $ruta= route('ver_archivo', [ 'archivo' => $nombre, 'disk' => 'formularioBoletin' ]);
        }
        


        if(isset($request['documento']) && $request['tipo'] === 'formulario_retiroSi'){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20,$request['id_matricula'] ).".".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('formularioRetiro')->exists($matricula->vc_form_retire_simat);
                //dd($oldfileexists);
                //Delete old avatar
                if($oldfileexists){
                    \Storage::disk('formularioRetiro')->delete( $matricula->vc_form_retire_simat );
                } 

	        $matricula->vc_form_retire_simat=$nombre;
            \Storage::disk('formularioRetiro')->put($nombre,  \File::get($file));
            $mensaje = "Bien hecho!!, Documento retiro SIMAT cargado con exito. ";
            $respuesta=true;
            $id_div="div_formulario_retiroSi";
            $ruta= route('ver_archivo', [ 'archivo' => $nombre, 'disk' => 'formularioRetiro' ]);
        }
        

        if(isset($request['documento']) && $request['tipo'] === 'formulario_observador'){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20,$request['id_matricula'] ).".".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('formularioObservador')->exists($matricula->vc_form_certificado_conduc);
                //dd($oldfileexists);
                //Delete old avatar
                if($oldfileexists){
                    \Storage::disk('formularioObservador')->delete( $matricula->vc_form_certificado_conduc );
                } 

	        $matricula->vc_form_certificado_conduc=$nombre;
            \Storage::disk('formularioObservador')->put($nombre,  \File::get($file));
            $mensaje = "Bien hecho!!, Documento certificado observador cargado con exito. ";
            $respuesta=true;
            $id_div="div_formulario_observador";
            $ruta= route('ver_archivo', [ 'archivo' => $nombre, 'disk' => 'formularioObservador' ]);
	    }

        if(isset($request['documento']) && $request['tipo'] === 'formulario_carnet_covid'){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20,$request['id_matricula'] ).".".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('formularioCarnetCovid')->exists($matricula->vc_form_carnet_covid);
                //dd($oldfileexists);
                //Delete old avatar
                if($oldfileexists){
                    \Storage::disk('formularioCarnetCovid')->delete( $matricula->vc_form_carnet_covid );
                } 

	        $matricula->vc_form_carnet_covid=$nombre;
            \Storage::disk('formularioCarnetCovid')->put($nombre,  \File::get($file));
            $mensaje = "Bien hecho!!, Documento certificado observador cargado con exito. ";
            $respuesta=true;
            $id_div="div_formulario_carnet_covid";
            $ruta= route('ver_archivo', [ 'archivo' => $nombre, 'disk' => 'formularioCarnetCovid' ]);
	    }
        

        $matricula->save();
        return response()->json(['respuesta'=>$respuesta, 'mensaje'=>$mensaje, 'div'=>$id_div , 'ruta'=>$ruta ]);
	
    }




    


}
