<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelEvento extends Model
{
    protected $table      = 'eventos';
    protected $primaryKey = 'id';
    protected $allowedFields = ['titulo', 'descripcion', 'fecha'];

    /**
     * Devuelve un array [dia => url] para alimentar la librería de calendario
     */
    public function getEventosMes(int $anio, int $mes): array
    {
        $eventos = $this->where('YEAR(fecha)', $anio)
                        ->where('MONTH(fecha)', $mes)
                        ->findAll();

        $datosCalendario = [];

        foreach ($eventos as $evento) {
            // Extraemos el día sin ceros iniciales (ej. '05' pasa a 5)
            $dia = (int) date('j', strtotime($evento['fecha']));
            // Asignamos la URL de la segunda vista (detalle del día)
            $datosCalendario[$dia] = site_url("calendario/detalle/{$anio}/{$mes}/{$dia}");
        }

        return $datosCalendario;
    }

    /**
     * Obtiene todos los eventos de un día específico para la segunda vista
     */
    public function getEventosPorFecha(string $fecha): array
    {
        return $this->where('fecha', $fecha)->findAll();
    }
}
