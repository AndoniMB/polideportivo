<?php

namespace App\Controllers;

use App\Models\MInstalaciones;
use App\Models\MReservas;
use App\Models\MUsuarios;
use App\Models\MVacantes;
use DateTime;
use stdClass;

class CReservas extends BaseController
{
    protected $instalacionesModel;
    protected $userModel;
    protected $reservasModel;
    protected $vacantesModel;

    public function __construct() {
        $this->instalacionesModel=new MInstalaciones();
        $this->userModel=new MUsuarios();
        $this->reservasModel=new MReservas();
        $this->vacantesModel=new MVacantes();
    }


    public function seleccionar_horario($id_instalacion)
    {
        if (session()->get('usuario') == null) {
            return redirect()->to(site_url()."/login");
        }
    
        if($this->request->getPost("submitFecha")){
            
            $fecha=$this->request->getPost("fecha");
            
            $datos['vacantes']=$this->vacantesModel->where("fecha",$fecha)
                                                    ->where("id_instalacion",$id_instalacion)
                                                    ->findAll();
            $datos['fecha']=$fecha;
        }

        $datos['instalacion']=$this->instalacionesModel->find($id_instalacion);
        

        return view('reservas/v_seleccionar_horario.php', $datos);
    }

    public function confirmar_reserva()
    {
        if (session()->get('usuario') == null) {
            return redirect()->to(site_url()."/login");
        }
    
        if($this->request->getPost("submitContinuarReserva")){
            $id_instalacion=$this->request->getPost("id_instalacion");
            $datos['instalacion']=$this->instalacionesModel->find($id_instalacion);
            $datos['fecha']=$this->request->getPost('fecha');
            
            if($this->request->getPost('hora')){
                $partes=explode(',', $this->request->getPost("hora"));

                $id_vacante=$partes[0];
                $hora=$partes[1];
                $duracion=$partes[2];

                $horaIni=new DateTime($hora);

                $horaFin=new DateTime($hora);
                $horaFin->modify("+".$duracion." hour");
            
                $datos['id_vacante']=$partes[0];
                $datos['horaIni']=$horaIni->format('H:i');
                $datos['horaFin']=$horaFin->format('H:i');
                $datos['duracion']=$partes[2];
                
                $this->session->set('datos_reserva', $datos);

                return view('reservas/v_confirmar_reserva.php', $datos);
            } else {
                return redirect()->back()->with('mensaje', 'Debes seleccionar una hora');
            }

        }

        if($this->request->is('get')){

            $id_usuario = $this->session->get('usuario');
        
            $datos_reserva = $this->session->get('datos_reserva');

            $id_instalacion = $datos_reserva['instalacion']->id_instalacion;
            $fecha = $datos_reserva['fecha'];
            $horaIni = $datos_reserva['horaIni'];
            $horaFin = $datos_reserva['horaFin'];

            $nuevaReserva=['id_usuario'=>$id_usuario,
                                    'id_instalacion'=>$id_instalacion,
                                    'fecha'=>$fecha,
                                    'hora_ini'=>$horaIni,
                                    'hora_fin'=>$horaFin,
                                    'estado'=>1];
                                    
            $idNewReserva=$this->reservasModel->insert($nuevaReserva);
            
            if ($idNewReserva > 0) {
                $id_vacante = $datos_reserva['id_vacante'];

                $vacanteActualizada = $this->vacantesModel->update($id_vacante,['reservado' => 1]);

                if ($vacanteActualizada) {
                    return redirect()->to(site_url())
                        ->with('mensaje', 'Reserva realizada con éxito');
                }
            }
        }
    }
}
