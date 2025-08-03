<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MedicationTable extends Migration
{
    public function up()
    {
         $this->forge->addField([
            'id'=>[
                'type'=>'INT',
                'unsigned'=>true,
                'auto_increment'=>true,
            ],
            'name'=>[
                'type'=>'VARCHAR',
                'constraint'=>'255',
            ],
            'type'=>[
              'type'=>'INT',
            ],
            'vial_content'=>[
                'type'=>'VARCHAR',
                'constraint'=>'255',
            ],
             'unit'=>[
                'type'=>'INT',
            ],
            'solvent'=>[
                'type'=>'INT',
            ],
            'Reconsitution_volume'=>[
                'type'=>'INT',
            ],
            'Conc_after_reconsitution'=>[
                'type'=>'INT',
            ],
            'Concentration_Label'=>[
                'type'=>'VARCHAR',
                'constraint'=>'255',
            ],
            'Diluent'=>[
                'type'=>'INt',
            ],
            'Expiry_date'=>[
                'type'=>'INT',
            ],
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
        ]);
        $this->forge->addkey('id',true);
        $this->forge->createTable('Medication');
    }

    public function down()
    {
        //
    }
}
