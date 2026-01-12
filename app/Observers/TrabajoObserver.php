<?php

namespace App\Observers;

use App\Modulos\Trabajo\Trabajo;
use Illuminate\Support\Facades\Cache;

class TrabajoObserver
{
    public function created(Trabajo $trabajo)
    {
        $this->limpiarCache($trabajo);
    }

    public function updated(Trabajo $trabajo)
    {
        $this->limpiarCache($trabajo);
    }

    public function deleted(Trabajo $trabajo)
    {
        $this->limpiarCache($trabajo);
    }

    protected function limpiarCache(Trabajo $trabajo)
    {
        Cache::tags([
        "grupo_{$trabajo->i_fk_id_grupo}",
        "periodo_{$trabajo->modulo->i_fk_id_padre}", // si lo tienes
    ])->flush();
    }
}
