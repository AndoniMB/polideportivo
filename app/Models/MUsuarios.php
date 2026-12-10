<?php

namespace App\Models;

use CodeIgniter\Model;

class MUsuarios extends Model
{
    protected $table            = 'usuarios';
    protected $primaryKey       = 'id_usuario';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['nombre','email','password','rol'];   

    
}
