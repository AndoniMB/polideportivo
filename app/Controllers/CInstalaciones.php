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
        if (session()->get('usuario') == null) {
            return redirect()->to(site_url()."/login");
        }
    
      

        if($this->request->getPost("submitFiltro")){

           
            $deporte=$this->request->getPost('deporte');
            $precioMax=$this->request->getPost('precio');

            if($deporte!=''){
                $datos['instalaciones']=$this->instalacionesModel->select()
                                                                    ->where("id_tipo",$deporte)
                                                                    ->where("precio_hora <=",$precioMax)
                                                                    ->where("estado =",1)
                                                                    ->findAll();
            } else {
                $datos['instalaciones']=$this->instalacionesModel->select()
                                                                    ->where("precio_hora <=",$precioMax)
                                                                    ->where("estado =",1)
                                                                    ->findAll();
            }
        } else {
            $datos['instalaciones']=$this->instalacionesModel->findAll();
        }

        $datos['deporteSeleccionado']=$this->request->getPost('deporte') ?? '';
        $datos['precioSeleccionado']=$this->request->getPost('precio') ?? '15';
        $datos['tipos']=$this->tiposModel->findAll();
        
        $opciones=[''=>"Todos"];         
        foreach($datos['tipos'] as $tipo){
            $opciones[$tipo->id_tipo] = $tipo->nombre;
        }
   
        $datos['opciones']=$opciones;

        return view('principal/v_lst_instalaciones.php', $datos);
    }
}
