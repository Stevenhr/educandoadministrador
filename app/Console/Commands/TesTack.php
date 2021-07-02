<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class TesTack extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:task';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Actualizar notas consolidado';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
        echo "0000¡Usuario creado correctamente!" ; 
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        //
        //$texto =date("Y-m-d H:i:s")." hola mundo Steven";
        echo "1111¡Usuario creado correctamente!" ; 
        //Storage::append("archivo.txt", $texto);
    }
}
