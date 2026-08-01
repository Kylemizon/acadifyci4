<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTimeInAndRemarksToAttendance extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('time_in', 'attendance_tbl')) {
            $this->forge->addColumn('attendance_tbl', [
                'time_in' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'null' => true,
                    'after' => 'status',
                ],
            ]);
        }

        if (! $this->db->fieldExists('remarks', 'attendance_tbl')) {
            $this->forge->addColumn('attendance_tbl', [
                'remarks' => [
                    'type' => 'VARCHAR',
                    'constraint' => 191,
                    'null' => true,
                    'after' => 'time_in',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('remarks', 'attendance_tbl')) {
            $this->forge->dropColumn('attendance_tbl', 'remarks');
        }

        if ($this->db->fieldExists('time_in', 'attendance_tbl')) {
            $this->forge->dropColumn('attendance_tbl', 'time_in');
        }
    }
}
