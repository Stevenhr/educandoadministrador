<?php

use Illuminate\Database\Seeder;

class UsuarioTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('tbl_users')->insert([
            'name' => 'Steven',
            'email' => 'estevenhr@educando.com',
            'password' => bcrypt('123456'),
            'i_fk_tipo_documento' => 1,
            'i_cedula' => 107315777,
            'vc_segundo_nombre' => '',
            'vc_primer_apellido' => 'Hernandez',
            'vc_segundo_apellido' => 'Rios',
            'dt_fecha_nacimiento' => '1992-01-11',
            'i_fk_ciudad' => 2,
            'i_fk_genero' => 5,
            'i_fk_etnia' => 3,
            'i_fk_eps' => 4,
            'vc_telefono'=> "3795750 ext 4305",
            'vc_celular'=> "3138278888",
            'vc_direccion'=> "CR 8 15 46",
            'vc_estado' => 1,
        ]);
    }
}
