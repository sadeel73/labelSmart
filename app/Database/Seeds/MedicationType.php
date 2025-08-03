<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MedicationType extends Seeder
{
    public function run()
    {
        $data=array(
            'type_Ar' => 'بودره',
            'type_Eng' => 'Powder',
            'type_Ar' => 'محلول',
            'type_Eng' => 'solution'
        );
        
       
        $this->db->table('MesicationType')->insert($data);
       //we use the seed to give default values to the att of the table
    }
}
