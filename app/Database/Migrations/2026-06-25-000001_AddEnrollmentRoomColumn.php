<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEnrollmentRoomColumn extends Migration
{
    public function up()
    {
        if (! $this->hasColumn('enrollment_tbl', 'room_id')) {
            $this->forge->addColumn('enrollment_tbl', [
                'room_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => true,
                    'after' => 'section_id',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->hasColumn('enrollment_tbl', 'room_id')) {
            $this->forge->dropColumn('enrollment_tbl', 'room_id');
        }
    }

    private function hasColumn(string $table, string $column): bool
    {
        $row = $this->db->query('SHOW COLUMNS FROM `' . $table . '` LIKE ' . $this->db->escape($column))->getRowArray();

        return ! empty($row);
    }
}
