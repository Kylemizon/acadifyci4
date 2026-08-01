<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEnabledFlagsToAcademicBlock extends Migration
{
    public function up()
    {
        $this->forge->addColumn('academic_block_tbl', [
            'attendance_enabled' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'end_date'],
            'grading_enabled' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'attendance_enabled'],
        ]);

        // Existing blocks predate these flags -- backfill the same defaults
        // new school years get (Opening off, Instructional/EndOfTerm on) so
        // already-configured calendars don't silently lock out on upgrade.
        $this->db->query(
            "UPDATE academic_block_tbl SET attendance_enabled = 1, grading_enabled = 1 WHERE block_type IN ('Instructional', 'EndOfTerm')"
        );
    }

    public function down()
    {
        $this->forge->dropColumn('academic_block_tbl', ['attendance_enabled', 'grading_enabled']);
    }
}
