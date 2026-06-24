<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateParentStudentMapTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'map_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'parent_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
            ],
            'student_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
            ],
            'is_primary' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('map_id', true);
        $this->forge->addKey(['parent_id']);
        $this->forge->addKey(['student_id']);
        $this->forge->addUniqueKey(['parent_id', 'student_id']);
        $this->forge->createTable('parent_student_map_tbl', true);
    }

    public function down()
    {
        $this->forge->dropTable('parent_student_map_tbl', true);
    }
}
