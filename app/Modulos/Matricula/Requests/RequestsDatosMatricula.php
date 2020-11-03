<?php

namespace App\Modulos\Matricula\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RequestsDatosMatricula extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'i_fk_tipo_documento' => 'required',
            'vc_num_documento' => 'required',
        ];
    }
}