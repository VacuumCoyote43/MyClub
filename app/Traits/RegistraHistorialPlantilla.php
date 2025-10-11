<?php

namespace App\Traits;

use App\Models\PlantillaHistorial;
use Illuminate\Support\Facades\Auth;

trait RegistraHistorialPlantilla
{
    /**
     * Registrar acción en el historial de plantilla
     */
    protected function registrarHistorial($plantilla, $accion, $descripcion = null, $datosAnteriores = null, $datosNuevos = null, $partidoId = null)
    {
        PlantillaHistorial::create([
            'plantilla_id' => $plantilla->id,
            'partido_id' => $partidoId,
            'user_id' => Auth::id(),
            'accion' => $accion,
            'descripcion' => $descripcion,
            'datos_anteriores' => $datosAnteriores,
            'datos_nuevos' => $datosNuevos,
            'fecha_accion' => now(),
        ]);
    }

    /**
     * Registrar creación de plantilla
     */
    protected function registrarCreacion($plantilla)
    {
        $this->registrarHistorial(
            $plantilla,
            'creada',
            "Plantilla '{$plantilla->nombre}' creada para formato {$plantilla->formato}",
            null,
            [
                'nombre' => $plantilla->nombre,
                'formato' => $plantilla->formato,
                'alineacion' => $plantilla->alineacion,
                'suplentes' => $plantilla->suplentes,
            ]
        );
    }

    /**
     * Registrar edición de plantilla
     */
    protected function registrarEdicion($plantilla, $datosAnteriores)
    {
        $this->registrarHistorial(
            $plantilla,
            'editada',
            "Plantilla '{$plantilla->nombre}' editada",
            $datosAnteriores,
            [
                'nombre' => $plantilla->nombre,
                'formato' => $plantilla->formato,
                'alineacion' => $plantilla->alineacion,
                'suplentes' => $plantilla->suplentes,
                'fecha_partido' => $plantilla->fecha_partido,
                'rival' => $plantilla->rival,
                'competencia' => $plantilla->competencia,
            ]
        );
    }

    /**
     * Registrar activación de plantilla
     */
    protected function registrarActivacion($plantilla)
    {
        $this->registrarHistorial(
            $plantilla,
            'activada',
            "Plantilla '{$plantilla->nombre}' activada",
            ['activa' => false],
            ['activa' => true]
        );
    }

    /**
     * Registrar uso de plantilla en partido
     */
    protected function registrarUso($plantilla, $partido)
    {
        $this->registrarHistorial(
            $plantilla,
            'utilizada',
            "Plantilla '{$plantilla->nombre}' utilizada en partido contra {$partido->rival}",
            null,
            [
                'partido_id' => $partido->id,
                'partido_titulo' => $partido->titulo,
                'rival' => $partido->rival,
                'fecha_partido' => $partido->fecha_hora,
            ],
            $partido->id
        );
    }

    /**
     * Registrar eliminación de plantilla
     */
    protected function registrarEliminacion($plantilla)
    {
        $this->registrarHistorial(
            $plantilla,
            'eliminada',
            "Plantilla '{$plantilla->nombre}' eliminada",
            [
                'nombre' => $plantilla->nombre,
                'formato' => $plantilla->formato,
                'alineacion' => $plantilla->alineacion,
                'suplentes' => $plantilla->suplentes,
            ],
            null
        );
    }
}
