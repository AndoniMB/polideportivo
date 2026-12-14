<?php

namespace App\Controllers;

use App\Models\MInstalaciones;
use App\Models\MReservas;
use App\Models\MUsuarios;
use App\Models\MVacantes;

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
    
        

        $datos['instalacion']=$this->instalacionesModel->find($id_instalacion);
        $datos['vacantes']=$this->vacantesModel->where("id_instalacion",$id_instalacion)->findAll();
        

        return view('reservas/v_seleccionar_horario.php', $datos);
    }
}
