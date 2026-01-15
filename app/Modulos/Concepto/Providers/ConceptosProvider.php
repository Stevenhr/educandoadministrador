<?php

namespace App\Modulos\Concepto\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Concepto\Interfaces\ConceptosInterface;
use App\Modulos\Concepto\Repository\ConceptosRepository;

class ConceptosProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(
            ConceptosInterface::class,
            ConceptosRepository::class
        );
    }
}

