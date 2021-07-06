<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Modulos\Boletin\Controllers\BoletinController;

use App\Modulos\Boletin\Interfaces\BoletinInterface;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\GruposAcademicos\Repository\GruposAcademicosInterface;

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
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        
    }
}
