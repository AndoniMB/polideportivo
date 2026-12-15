<?php

namespace App\Controllers;

use App\Models\MInstalaciones;
use App\Models\MReservas;
use App\Models\MUsuarios;
use App\Models\MVacantes;
use DateTime;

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

                $hora=$partes[0];
                $duracion=$partes[1];

                $horaIni=new DateTime($hora);

                $horaFin=new DateTime($hora);
                $horaFin->modify("+".$duracion." hour");
            

                $datos['horaIni']=$horaIni->format('H:i');
                $datos['horaFin']=$horaFin->format('H:i');
                $datos['duracion']=$partes[1];
                
                return view('reservas/v_confirmar_reserva.php', $datos);
            } else {
                return redirect()->back()->with('mensaje', 'Debes seleccionar una hora');
            }
            

        }
    }
}
