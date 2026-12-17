<?php

namespace App\Controllers;

use App\Models\MInstalaciones;
use App\Models\MReservas;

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

    public function vacantes($id_instalacion)
    {
        if (session()->get('admin') == null) {
            return redirect()->to(site_url()."/login");
        }
   
        $datos['reservas']=$this->reservasModel->findAll();

        return view('admin/v_admin_instalaciones', $datos);
    }
}
