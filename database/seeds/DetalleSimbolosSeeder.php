<?php

use Illuminate\Database\Seeder;

class DetalleSimbolosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('tbl_parametros_detalles')->insert([

            [
                'i_pk_id'=>7784,
                'vc_parametro_detalle' => 'Inicio o Final',
                'i_fk_id_parametro' => 56,
                'vc_codigo_interno'=>'inicio.svg',
                'i_estado' => 1,
            ],
            [
                'i_pk_id'=>7785,
                'vc_parametro_detalle' => 'Actividad',
                'i_fk_id_parametro' => 56,
                'vc_codigo_interno'=>'actividad.svg',
                'i_estado' => 1,
            ],
            [
                'i_pk_id'=>7786,
                'vc_parametro_detalle' => 'Decisión',
                'i_fk_id_parametro' => 56,
                'vc_codigo_interno'=>'decision.svg',
                'i_estado' => 1,
            ],
            [
                'i_pk_id'=>7787,
                'vc_parametro_detalle' => 'Documento',
                'i_fk_id_parametro' => 56,
                'vc_codigo_interno'=>'documento.svg',
                'i_estado' => 1,
            ],
            [
                'i_pk_id'=>7788,
                'vc_parametro_detalle' => 'Multidocumento',
                'i_fk_id_parametro' => 56,
                'vc_codigo_interno'=>'multidocumento.svg',
                'i_estado' => 1,
            ],
            [
                'i_pk_id'=>7789,
                'vc_parametro_detalle' => 'Conector',
                'i_fk_id_parametro' => 56,
                'vc_codigo_interno'=>'conector.svg',
                'i_estado' => 1,
            ],
            [
                'i_pk_id'=>7790,
                'vc_parametro_detalle' => 'Conector de página',
                'i_fk_id_parametro' => 56,
                'vc_codigo_interno'=>'conector-de-pagina.svg',
                'i_estado' => 1,
            ],
            [
                'i_pk_id'=>7791,
                'vc_parametro_detalle' => 'Interconexión',
                'i_fk_id_parametro' => 56,
                'vc_codigo_interno'=>'interconexion.svg',
                'i_estado' => 1,
            ],
            [
                'i_pk_id'=>7792,
                'vc_parametro_detalle' => 'Base de datos',
                'i_fk_id_parametro' => 56,
                'vc_codigo_interno'=>'base-de-datos.svg',
                'i_estado' => 1,
            ],
            [
                'i_pk_id'=>7793,
                'vc_parametro_detalle' => 'Punto de Control',
                'i_fk_id_parametro' => 56,
                'vc_codigo_interno'=>'punto-de-control.svg',
                'i_estado' => 1,
            ],
            [
                'i_pk_id'=>7794,
                'vc_parametro_detalle' => 'Líneas de flujo',
                'i_fk_id_parametro' => 56,
                'vc_codigo_interno'=>'lineas-de-flujo.svg',
                'i_estado' => 1,
            ],     
        ]);
    }
}
