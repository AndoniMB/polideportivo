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


    public function getEventosMes(int $anio, int $mes, int $idInstalacion): array
    {
        // Busca vacantes del mes y las convierte en enlaces para el calendario.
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

    public function getEventosPorFecha(string $fecha, int $idInstalacion): array
    {
        // Devuelve las vacantes de un día, ordenadas por hora de inicio.
        return $this->where('fecha', $fecha)
                    ->where('id_instalacion', $idInstalacion)
                    ->orderBy('hora_ini', 'ASC')
                    ->findAll();
    }

    public function hayVacanteSolapada(string $fecha, string $horaInicio, float $duracion, int $idInstalacion): bool
    {
        // Convierte el intervalo nuevo a segundos para poder compararlo con los existentes.
        $inicioPropuesto = $this->horaEnSegundos($horaInicio);
        $finPropuesto = $inicioPropuesto + (int) round($duracion * 3600);

        // Solo compara con vacantes de la misma fecha y de la misma instalación.
        $vacantes = $this->where('fecha', $fecha)
                         ->where('id_instalacion', $idInstalacion)
                         ->findAll();

        foreach ($vacantes as $vacante) {
            $inicioExistente = $this->horaEnSegundos($vacante->hora_ini);
            $finExistente = $inicioExistente + $vacante->duracion * 3600;

            // Hay cruce si el inicio propuesto ocurre antes del fin existente y su fin después del inicio existente.
            if ($inicioPropuesto < $finExistente && $finPropuesto > $inicioExistente) {
                return true;
            }
        }

        return false;
    }

    private function horaEnSegundos(string $hora): int
    {
        // Convierte HH:MM (o HH:MM:SS) en segundos desde el comienzo del día.
        [$horas, $minutos, $segundos] = array_pad(array_map('intval', explode(':', $hora)), 3, 0);

        return ($horas * 3600) + ($minutos * 60) + $segundos;
    }
}
