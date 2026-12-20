<?php

namespace App\Models;

use CodeIgniter\Model;

class MVacantes extends Model
{
    protected $table            = 'vacantes';
    protected $primaryKey       = 'id_vacante';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['fecha','hora_ini','duracion','reservado','id_instalacion'];   


    /**
    * Devuelve un array [dia => url] para alimentar la librería de calendario
    */
    public function getEventosMes(int $anio, int $mes, int $idInstalacion): array
    {
        $eventos = $this->where('id_instalacion', $idInstalacion)
                        ->where('YEAR(fecha)', $anio)
                        ->where('MONTH(fecha)', $mes)
                        ->findAll();

        $datosCalendario = [];

        foreach ($eventos as $evento) {
            $dia = (int) date('j', strtotime($evento->fecha));
            $datosCalendario[$dia] = site_url("admin-vacantes/detalle/{$idInstalacion}/{$anio}/{$mes}/{$dia}");
        }

        return $datosCalendario;
    }

    /**
     * Obtiene todos los eventos de un día específico para la segunda vista
     */
    public function getEventosPorFecha(string $fecha, int $idInstalacion): array
    {
        return $this->where('fecha', $fecha)
                    ->where('id_instalacion', $idInstalacion)
                    ->orderBy('hora_ini', 'ASC')
                    ->findAll();
    }
}
