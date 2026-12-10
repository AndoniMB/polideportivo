<?php

namespace App\Controllers;

use App\Libraries\CI_4_Calendar as LibreriaCI_4_Calendar;
use App\Models\ModelEvento;

class CCalendar extends BaseController
{
    /**
     * Vista 1: Muestra el calendario mensual con enlaces
     */
    public function index($anio = null, $mes = null)
    {
        // Si no se pasan parámetros, usamos el año y mes actuales
        $anio = $anio ?? date('Y');
        $mes  = $mes  ?? date('m');      

        $prefs = [
            'startDay'     => 'monday',
            'monthType'    => 'long',
            'dayType'      => 'abr', // En esta librería es 'abr' en vez de 'short'
            'showNextPrev' => true,
            'nextPrevUrl'  => site_url('calendario/index') // Ajustado a /calendar
        ];

             
        $calendar=new LibreriaCI_4_Calendar($prefs);
    
   
        // Obtenemos los días con enlaces desde el modelo
        $eventoModel = new ModelEvento();
        $datosDias   = $eventoModel->getEventosMes((int)$anio, (int)$mes);

        $data = [
            'titulo'     => "Calendario {$mes}/{$anio}",
            'calendario' => $calendar->generate($anio, $mes, $datosDias)
        ];

        return view('calendario/vista_mes', $data);
    }

    /**
     * Vista 2: Muestra el detalle de los eventos de un día concreto
     */
    public function detalle($anio, $mes, $dia)
    {
        // Formateamos a YYYY-MM-DD para consultar la base de datos
        $fecha = sprintf('%04d-%02d-%02d', $anio, $mes, $dia);

        $eventoModel = new ModelEvento();
        $data = [
            'fecha'   => date('d/m/Y', strtotime($fecha)),
            'eventos' => $eventoModel->getEventosPorFecha($fecha)
        ];

        return $this->index() .view('calendario/vista_detalle', $data);
    }
}
