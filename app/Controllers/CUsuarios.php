<?php

namespace App\Controllers;

use App\Models\MUsuarios;
use stdClass;

class CUsuarios extends BaseController
{
    protected $userModel;

    public function __construct() {
        $this->userModel=new MUsuarios();
    }

    public function login()

    {
        $this->logout();
        
        if ($this->request->getPost('submitLogin')){

            $email = trim($this->request->getPost('email'));
            $pass = $this->request->getPost('pass');

            $login = $this->userModel
                ->select('id_usuario,nombre,email,password,rol')
                ->where('email', $email)
                ->first();

            if ($login !== null && password_verify($pass, $login->password)) {

                if($login->rol==1){
                    $this->session->set('admin', $login->id_usuario);
                    return redirect()->to(site_url()."/admin");
                }

                $this->session->set('usuario', $login->id_usuario);

                

                return redirect()->to(site_url());
            }



            return redirect()->back()
                ->with('error','Error login')
                ->withInput();
        }

        return view('login/v_login.php');
    }

    public function registro()
    {
        $this->logout();
        
        if ($this->request->getPost('submitRegistro')){
            $nuevoUser=new stdClass();
            $nuevoUser->nombre=$this->request->getPost('nombre');
            $nuevoUser->email=$this->request->getPost('email');
            $nuevoUser->estado=0;

            if($this->request->getPost('pass')==$this->request->getPost('pass2')){
                $nuevoUser->password=password_hash($this->request->getPost('pass'), PASSWORD_DEFAULT);
                $this->userModel->insert($nuevoUser);
                return redirect()->to(site_url()."/login");
            } else {
                return redirect()->back()
                        ->with("error","Las contraseñas no coinciden")
                        ->withInput();
            }

        }

        return view('login/v_registro.php');
    }

    public function logout(){
        $this->session->remove('usuario');
        $this->session->remove('admin');
        $this->session->remove('datos_reserva');
        $this->session->remove('cambios');

        return redirect()->to(site_url());
    }
}
