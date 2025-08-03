<?php

namespace App\Models;

use CodeIgniter\Model;

class MedicationModel extends Model
{
    //we need the model so we can intract with the database
     protected $table = 'Medication';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'type', 'vial_content', 'unit', 'solvent', 
        'Reconsitution_volume', 'Conc_after_reconsitution', 
        'Concentration_Label', 'Diluent', 'Expiry_date'
    ];
}
