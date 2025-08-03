<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use PHPUnit\Framework\Constraint\Constraint;

class AdminProduct extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'=>[
                'type'=>'INT',
                'constraint'=>'10',
                'auto_increment' => true,
                'unsigned' => true,
            ],
            'image'=>[
                'type'=>'VARCHAR',
                'constraint'=>'100'
            ],
            'title'=>[
                'type'=>'VARCHAR',
                'constraint'=>'200'
            ],
            'body'=>[
                'type'=>'VARCHAR',
                'constraint'=>'200'
            ],
        ]);

                $this->forge->addPrimaryKey('id');
        
        $this->forge->createTable('admin_products');
    }

    public function down()
    {
            $this->forge->dropTable('admin_products');

    }
}
