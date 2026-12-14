<?php

namespace App\Models;

use CodeIgniter\Model;

class MReservas extends Model
{
    protected $table            = 'reservas';
    protected $primaryKey       = 'id_reserva';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['fecha','hora_ini','hora_fin','estado'];   

    
}
