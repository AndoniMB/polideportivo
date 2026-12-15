<?php

namespace App\Models;

use CodeIgniter\Model;

class MVacantes extends Model
{
    protected $table            = 'vacantes';
    protected $primaryKey       = 'id_vacante';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['fecha','hora_ini','duracion','reservado','id_instalacion'];   

    
}
