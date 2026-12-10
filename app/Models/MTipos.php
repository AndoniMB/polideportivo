<?php

namespace App\Models;

use CodeIgniter\Model;

class MTipos extends Model
{
    protected $table            = 'tipos_instalacion';
    protected $primaryKey       = 'id_tipo';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['nombre','descripcion'];   

    
}
