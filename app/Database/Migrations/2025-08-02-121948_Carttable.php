<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Carttable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'customer_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'product_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
        ]);

        $this->forge->addKey('id', true); // Primary Key

        // Add foreign keys BEFORE createTable
      $this->forge->addForeignKey('customer_id', 'customers', 'id', 'CASCADE', 'CASCADE');
$this->forge->addForeignKey('product_id', 'admin_products', 'id', 'CASCADE', 'CASCADE');


        $this->forge->createTable('carttable');
    }

    public function down()
    {
        
    }
}
