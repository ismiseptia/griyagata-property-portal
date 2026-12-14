<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFavoritTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'pembeli_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'properti_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);

        $this->forge->addKey('id', false, true);
        $this->forge->addForeignKey('pembeli_id', 'pembeli', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('properti_id', 'properti', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('favorit');
    }

    public function down()
    {
        $this->forge->dropTable('favorit');
    }
}
