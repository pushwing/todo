<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusToTodos extends Migration
{
    public function up()
    {
        $this->forge->addColumn('todos', [
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['todo', 'in_progress', 'done'],
                'default'    => 'todo',
                'after'      => 'is_completed',
            ],
        ]);

        $this->db->query("UPDATE todos SET status = 'done' WHERE is_completed = 1");
    }

    public function down()
    {
        $this->forge->dropColumn('todos', 'status');
    }
}
