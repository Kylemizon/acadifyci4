<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAcademicStatusToStudents extends Migration
{
    public function up()
    {
        $this->forge->addColumn('students_tbl', [
            'academic_status' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'null' => true,
                'after' => 'status',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('students_tbl', ['academic_status']);
    }
}
