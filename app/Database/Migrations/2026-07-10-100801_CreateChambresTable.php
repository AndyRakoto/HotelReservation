<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateChambresTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'numero'      => ['type' => 'VARCHAR', 'constraint' => 10],
            'nom'         => ['type' => 'VARCHAR', 'constraint' => 100],
            'type'        => ['type' => 'VARCHAR', 'constraint' => 50],
            'prix'        => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'statut'      => ['type' => 'ENUM', 'constraint' => ['Disponible', 'Occupée', 'Nettoyage'], 'default' => 'Disponible'],
            'etage'       => ['type' => 'INT', 'constraint' => 3],
            'image'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('chambres');
    }

    public function down()
    {
        $this->forge->dropTable('chambres');
    }
}