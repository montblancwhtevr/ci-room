<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddColorToRooms extends Migration
{
    public function up()
    {
        $this->forge->addColumn('rooms', [
            'color' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'default' => '#0d6efd', // Default Bootstrap primary blue
                'after' => 'tags'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('rooms', 'color');
    }
}
