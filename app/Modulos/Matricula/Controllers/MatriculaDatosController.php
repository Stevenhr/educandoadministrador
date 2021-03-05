<?php

namespace App\Modulos\Matricula\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Modulos\Matricula\Repository\MatriculaDatosInterface;
use App\Modulos\Modulo\Requests\UpdateModuloRequest;
use App\Modulos\Modulo\Requests\SaveModuloRequest;
use educando\usuario\Repository\UsuarioInterface;
use App\Modulos\Parametro\Repository\ParametroInterface;
use educando\usuario\Requests\ActualizarUsuarioRequest; 
use educando\usuario\Estado;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Usuario\User;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Matricula\Requests\RequestsDatosMatricula;
use Validator;

class MatriculaDatosController  extends Controller {

	protected $matriculaDatosRepository;
    protected $usuarioRepository;
    protected $parametroRepository;

    public function __construct(MatriculaDatosInterface $matriculaDatosRepository,  UsuarioInterface $usuarioRepository, ParametroInterface $parametroRepository){
        $this->matriculaDatosRepository=$matriculaDatosRepository;
        $this->usuarioRepository=$usuarioRepository;
        $this->parametroRepository=$parametroRepository;
    }  


	public function inicio($cod_metricula)
    {
      
    }

 
    public function data()
    {
        return $this->matriculaDatosRepository->dataTableVin();
    }

    public function actualizar(UpdateModuloRequest $request)
    {
       
    }

    public function store(Request $request)
    {
        $messages = [
		    'i_fk_tipo_documento.required'    => 'El campo :attribute se encuentra vacio.',
		    'i_fk_departamento.required'    => 'El campo :attribute se encuentra vacio.',
		    'i_fk_municipio.required' => 'El campo :attribute se encuentra vacio.',
		    'vc_num_documento.required'      => 'El campo :attribute se encuentra vacio.',
		    'name.required'      => 'El campo :attribute se encuentra vacio.',
		    'vc_primer_apellido.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_genero.email'      => 'El campo :attribute se encuentra vacio.',
		    'dt_fecha_nacimiento.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_departamento_naci.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_municipio_naci.required'      => 'El campo :attribute se encuentra vacio.',
		    'vc_direccion.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_departamento_resi.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_municipio_resi.required'      => 'El campo :attribute se encuentra vacio.',
		    'vc_barrio.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_id_eps.required'      => 'El campo :attribute se encuentra vacio.',
		    'vc_ips.required'      => 'El campo :attribute se encuentra vacio.',
            'i_fk_id_tipo_sangre.required'      => 'El campo :attribute se encuentra vacio.',
            'i_poblacion_victima.required'      => 'El campo :attribute se encuentra vacio.',
            'i_sisben.required'      => 'El campo :attribute se encuentra vacio.',
            'i_estrato.required'      => 'El campo :attribute se encuentra vacio.',
            'i_p1_alumno_madre.required'      => 'El campo :attribute se encuentra vacio.',
            'i_p2_beneficiario_madre.required'      => 'El campo :attribute se encuentra vacio.',
            'i_p2_beneficiario_vetera.required'      => 'El campo :attribute se encuentra vacio.',
            'i_p2_beneficiario_heroe.required'      => 'El campo :attribute se encuentra vacio.',
        ];

		$validator = Validator::make($request->all(),
		    [
				'i_fk_tipo_documento' => 'required',
                'vc_num_documento' => 'required',
                'i_fk_departamento' => 'required',
                'i_fk_municipio' => 'required',
                'name' => 'required',
                'vc_primer_apellido' => 'required',
                'i_fk_genero' => 'required',
                'dt_fecha_nacimiento' => 'required',
                'i_fk_departamento_naci' => 'required',
                'i_fk_municipio_naci' => 'required',
                'vc_direccion' => 'required',
                'i_fk_departamento_resi' => 'required',
                'i_fk_municipio_resi' => 'required',
                'vc_barrio' => 'required',
                'i_fk_id_eps' => 'required',
                'vc_ips' => 'required',
                'i_fk_id_tipo_sangre' => 'required',
                'i_poblacion_victima' => 'required',
                'i_sisben' => 'required',
                'i_estrato' => 'required',
                'i_p1_alumno_madre' => 'required',
                'i_p2_beneficiario_madre' => 'required',
                'i_p2_beneficiario_vetera' => 'required',
                'i_p2_beneficiario_heroe' => 'required',

        	],$messages);
        

        if ($validator->fails())
            return response()->json(array('status' => 'error', 'errors' => $validator->errors()));

        if($request->input('id') == '0'){
            //dd("hols");
            return $this->matriculaDatosRepository->crear($request->all());
        }
        else{
           
            return $this->matriculaDatosRepository->actualizar($request->all(), $request['id']);
        }
        

    }


    public function registroImg(Request $request)
    {
        $respuesta = $this->matriculaDatosRepository->crearRegistroImg($request);
        
        return response()->json(['success'=>$respuesta]); 
    }

    public function api_municipios(Request $request, $id)
    {
        return $this->parametroRepository->api_municipios($id); 
    }


    public function registro_academico(Request $request)
    {


        
        $messages = [
		    'i_fk_grado.required'    => 'El campo :attribute se encuentra vacio.',
		    'vc_year.required'    => 'El campo :attribute se encuentra vacio.',
		    'vc_institucion.required' => 'El campo :attribute se encuentra vacio.',
		    'i_fk_tipo_institucion.required'      => 'El campo :attribute se encuentra vacio.',
        ];

		$validator = Validator::make($request->all(),
		    [
				'i_fk_grado' => 'required',
                'vc_year' => 'required',
                'vc_institucion' => 'required',
                'i_fk_tipo_institucion' => 'required',
             

        	],$messages);
        
        
        if ($validator->fails())
            return response()->json(array('status' => 'error', 'errors' => $validator->errors()));


            return $this->matriculaDatosRepository->crear_academico($request->all());
       

    }


    public function eliminar_academico(Request $request, $id)
    {
        return $this->matriculaDatosRepository->eliminar_academico($id); 
    }


    public function registro_informacion_adicional(Request $request)
    {


        $messages = [
		    'i_fk_grado.required'    => 'El campo :attribute se encuentra vacio.',
            "vc_sector_privado.required" => 'El campo :attribute se encuentra vacio.',
            "vc_otro_municipio.required" => 'El campo :attribute se encuentra vacio.',
            "vc_institu_bienestar.required"  => 'El campo :attribute se encuentra vacio.',
            "vc_situa_anterior.required" => 'El campo :attribute se encuentra vacio.',
            "i_fk_tipo_documento_f1.required"  => 'El campo :attribute se encuentra vacio.',
            "vc_num_documento_f1.required" => 'El campo :attribute se encuentra vacio.',
            "i_fk_departamento_f1.required"  => 'El campo :attribute se encuentra vacio.',
            "i_fk_municipio_f1.required"  => 'El campo :attribute se encuentra vacio.',
            "name_f1.required"  => 'El campo :attribute se encuentra vacio.',
            "vc_primer_apellido_f1.required"  => 'El campo :attribute se encuentra vacio.',
            "vc_direccion_f1.required"  => 'El campo :attribute se encuentra vacio.',
            "vc_telefono_f1.required" => 'El campo :attribute se encuentra vacio.',
            "vc_celular_f1.required" => 'El campo :attribute se encuentra vacio.',
            "vc_parentesco_f1.required"  => 'El campo :attribute se encuentra vacio.',
            "i_fk_tipo_documento_f2.required" => 'El campo :attribute se encuentra vacio.',
            "vc_num_documento_f2.required"  => 'El campo :attribute se encuentra vacio.',
            "i_fk_departamento_f2.required"  => 'El campo :attribute se encuentra vacio.',
            "i_fk_municipio_f2.required"  => 'El campo :attribute se encuentra vacio.',
            "name_f2.required"  => 'El campo :attribute se encuentra vacio.',
            "vc_primer_apellido_f2.required"  => 'El campo :attribute se encuentra vacio.',
            "vc_direccion_f2.required"  => 'El campo :attribute se encuentra vacio.',
            "vc_telefono_f2.required"  => 'El campo :attribute se encuentra vacio.',
            "vc_celular_f2.required"  => 'El campo :attribute se encuentra vacio.',
            "vc_parentesco_f2.required"  => 'El campo :attribute se encuentra vacio.',
        ];

		$validator = Validator::make($request->all(),
		    [

                "vc_sector_privado" => 'required',
                "vc_otro_municipio" => 'required',
                "vc_institu_bienestar"  => 'required',
                "vc_situa_anterior" =>  'required',
                "i_fk_tipo_documento_f1"  => 'required',
                "vc_num_documento_f1" => 'required',
                "i_fk_departamento_f1"  => 'required',
                "i_fk_municipio_f1"  => 'required',
                "name_f1"  => 'required',
                "vc_primer_apellido_f1"  => 'required',
                "vc_direccion_f1"  => 'required',
                "vc_telefono_f1" => 'required',
                "vc_celular_f1" => 'required',
                "vc_parentesco_f1"  => 'required',
                "i_fk_tipo_documento_f2" => 'required',
                "vc_num_documento_f2"  => 'required',
                "i_fk_departamento_f2"  => 'required',
                "i_fk_municipio_f2"  => 'required',
                "name_f2"  => 'required',
                "vc_primer_apellido_f2"  => 'required',
                "vc_direccion_f2"  => 'required',
                "vc_telefono_f2"  => 'required',
                "vc_celular_f2"  => 'required',
                "vc_parentesco_f2"  => 'required',

        	],$messages);
        
        
        if ($validator->fails())
            return response()->json(array('status' => 'error', 'errors' => $validator->errors()));

        if($request->input('id') == '0'){
            return $this->matriculaDatosRepository->crear_adicionales($request->all());
        }
        else{
            return $this->matriculaDatosRepository->actualizar_adicionales($request->all(), $request['id']);
        }

    }

    public function upload_documentos(Request $request)
    {
        $respuesta = $this->matriculaDatosRepository->subir_upload_documentos($request);
        
        return $respuesta; 
    }

    public function ver_archivo($archivo,$disk){

        $exists = \Storage::disk($disk)->exists($archivo);
        

        //verificamos si el archivo existe y lo retornamos
        if ($exists)
        {
            $urk=\Storage::disk($disk)->url($archivo);
            dd($urk);
            return \Storage::disk($disk)->url($archivo);
            
        }
        abort(404);

    }


    public function ver_url_archivo($archivo,$disk){

        $exists = \Storage::disk($disk)->exists($archivo);
        

        //verificamos si el archivo existe y lo retornamos
        if ($exists)
        {
            return \Storage::disk($disk)->url($archivo);
        }
        abort(404);

    }

}
