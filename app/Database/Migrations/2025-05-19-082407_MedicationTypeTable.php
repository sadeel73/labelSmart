<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MedicationTypeTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'=>[
                'type'=>'INT',
                'unsigned'=>true,
                'auto_increment'=>true,
            ],
            'type_Ar'=>[
                'type'=>'VARCHAR',
                'constraint'=>'255',
            ],
            'type_Eng'=>[
                'type'=>'VARCHAR',
                'constraint'=>'255',
            ],
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
        ]);
        $this->forge->addkey('id',true);
        $this->forge->createTable('MesicationType');
    }

    public function down()
    {
        $this->forge->dropTable('MesicationType');
    }
}

