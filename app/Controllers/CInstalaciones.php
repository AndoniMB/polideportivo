<?php

namespace App\Controllers;

use App\Models\MInstalaciones;
use App\Models\MTipos;

class CInstalaciones extends BaseController
{
    protected $instalacionesModel;
    protected $tiposModel;

    public function __construct() {
        $this->instalacionesModel=new MInstalaciones();
        $this->tiposModel=new MTipos();
    }

    public function index()
    {
        if (session()->get('usuario') === null) {
            return redirect()->to(site_url()."/login");
        }

        $datos['tipos']=$this->tiposModel->findAll();
        $datos['instalaciones']=$this->instalacionesModel->findAll();

        return view('principal/v_lst_instalaciones.php');
    }
}
