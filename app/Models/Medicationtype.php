<?php

namespace App\Models;

use CodeIgniter\Model;

class Medicationtype extends Model
{
      protected $table            = 'MesicationType';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['type_Ar','type_Eng'];
}
