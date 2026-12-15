<?php

namespace App\Models;

use CodeIgniter\Model;

class MInstalaciones extends Model
{
    protected $table            = 'instalaciones';
    protected $primaryKey       = 'id_instalacion';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['id_tipo','nombre','descripcion','precio_hora','estado'];   

    
}
