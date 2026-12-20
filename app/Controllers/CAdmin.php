<?php

namespace App\Controllers;

use App\Models\MInstalaciones;
use App\Models\MReservas;
use App\Models\MVacantes;
use App\Libraries\CI_4_Calendar as LibreriaCI_4_Calendar;


class CAdmin extends BaseController
{
    protected $instalacionesModel;
    protected $reservasModel;

    public function __construct() {
        $this->instalacionesModel=new MInstalaciones();
        $this->reservasModel=new MReservas();
    }


    public function index()
    {
        if (session()->get('admin') == null) {
            return redirect()->to(site_url()."/login");
        }
   
        $datos['instalaciones']=$this->instalacionesModel->findAll();


        return view('admin/v_admin_instalaciones', $datos);
    }

    public function ver($id_instalacion)
    {
        if (session()->get('admin') == null) {
            return redirect()->to(site_url()."/login");
        }
   
        $datos['reservas']=$this->reservasModel->where("id_instalacion",$id_instalacion)->findAll();

        return view('admin/v_admin_reservas', $datos);
    }

    public function vacantes($id_instalacion, $anio = null, $mes = null)
    {
        if (session()->get('admin') == null) {
            return redirect()->to(site_url()."/login");
        }

        $anio = $anio !== null ? (int) $anio : (int) date('Y');
        $mes  = $mes !== null ? (int) $mes : (int) date('m');

        $data = $this->prepararDatosVacantes((int) $id_instalacion, $anio, $mes);
        $data['fecha'] = null;
        $data['fecha_bd'] = null;
        $data['eventos'] = [];

        return view('admin/v_admin_vacantes', $data);
    }

    /**
     * Vista 2: Muestra el detalle de los eventos de un día concreto
     */
    public function detalle($id_instalacion, $anio, $mes, $dia)
    {
        if (session()->get('admin') == null) {
            return redirect()->to(site_url()."/login");
        }

        $fecha = sprintf('%04d-%02d-%02d', (int) $anio, (int) $mes, (int) $dia);
        $eventoModel = new MVacantes();

        $data = $this->prepararDatosVacantes((int) $id_instalacion, (int) $anio, (int) $mes);
        $data['fecha'] = date('d/m/Y', strtotime($fecha));
        $data['fecha_bd'] = $fecha;
        $data['eventos'] = $eventoModel->getEventosPorFecha($fecha, (int) $id_instalacion);

        return view('admin/v_admin_vacantes', $data);
    }

    public function agregarVacante($id_instalacion, $anio, $mes, $dia)
    {
        if (session()->get('admin') == null) {
            return redirect()->to(site_url()."/login");
        }

        $fecha = sprintf('%04d-%02d-%02d', (int) $anio, (int) $mes, (int) $dia);
        $horaIni = trim((string) $this->request->getPost('hora_ini'));
        $horaFin = trim((string) $this->request->getPost('hora_fin'));

        if (!preg_match('/^\d{2}:\d{2}$/', $horaIni) || !preg_match('/^\d{2}:\d{2}$/', $horaFin)) {
            return redirect()->back()->with('error', 'Introduce horas válidas.');
        }

        $inicio = strtotime($horaIni);
        $fin = strtotime($horaFin);
        if ($inicio === false || $fin === false || $fin <= $inicio) {
            return redirect()->back()->with('error', 'La hora final debe ser posterior a la hora inicial.');
        }

        $duracion = ($fin - $inicio) / 3600;

        $modelo = new MVacantes();
        $modelo->insert([
            'fecha'          => $fecha,
            'hora_ini'       => $horaIni,
            'duracion'       => $duracion,
            'reservado'      => 0,
            'id_instalacion' => (int) $id_instalacion
        ]);

        return redirect()->to(site_url("admin-vacantes/detalle/{$id_instalacion}/{$anio}/{$mes}/{$dia}"))
                         ->with('success', 'Vacante añadida correctamente.');
    }

    private function prepararDatosVacantes(int $id_instalacion, int $anio, int $mes): array
    {
        while ($mes < 1) {
            $mes += 12;
            $anio--;
        }
        while ($mes > 12) {
            $mes -= 12;
            $anio++;
        }

        $prefs = [
            'startDay'     => 'monday',
            'monthType'    => 'long',
            'dayType'      => 'abr',
            'showNextPrev' => true,
            'nextPrevUrl'  => site_url("admin-vacantes/{$id_instalacion}")
        ];

        $calendar = new LibreriaCI_4_Calendar($prefs);
        $modelo = new MVacantes();
        $datosDias = $modelo->getEventosMes($anio, $mes, $id_instalacion);

        $totalDias = (int) date('t', strtotime(sprintf('%04d-%02d-01', $anio, $mes)));
        for ($dia = 1; $dia <= $totalDias; $dia++) {
            if (!isset($datosDias[$dia])) {
                $datosDias[$dia] = site_url("admin-vacantes/detalle/{$id_instalacion}/{$anio}/{$mes}/{$dia}");
            }
        }

        $instalacion = $this->instalacionesModel->find($id_instalacion);
        if ($instalacion === null) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Instalación no encontrada');
        }

        return [
            'instalacion' => (int) $id_instalacion,
            'titulo'      => "Vacantes de {$instalacion->nombre} - {$mes}/{$anio}",
            'calendario'  => $calendar->generate($anio, $mes, $datosDias),
            'anio'        => $anio,
            'mes'         => $mes
        ];
    }
}
