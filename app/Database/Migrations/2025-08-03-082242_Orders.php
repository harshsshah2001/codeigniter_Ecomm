<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Orders extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'=>[
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true
            ],
            'customer_id'=>[
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ],
            'product_id'=>[
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ],
        ]);

        // ✅ Set primary key
        $this->forge->addKey('id', true);

        // ✅ Add foreign keys
        $this->forge->addForeignKey('customer_id','customers','id','CASCADE','CASCADE');
        $this->forge->addForeignKey('product_id','admin_products','id','CASCADE','CASCADE');

        $this->forge->createTable('orders');
    }

    public function down()
    {
        // Rollback (optional)
        $this->forge->dropTable('orders');
    }
}
