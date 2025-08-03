<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PermissionSmart extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'=>[
                'type'=>'INT',
                'unsigned'=>true,
                'auto_increment'=>true,
            ],
            'username'=>[
                'type'=>'VARCHAR',
                'constraint'=>'255',
            ],
            'password'=>[
                'type'=>'VARCHAR',
                'constraint'=>'255',
            ],
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
        ]);
        $this->forge->addkey('id',true);
        $this->forge->createTable('users');
    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
}
