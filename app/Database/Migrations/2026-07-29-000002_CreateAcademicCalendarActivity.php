<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAcademicCalendarActivity extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'activity_id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'school_year_id' => ['type' => 'INT', 'unsigned' => true],
            'activity_date' => ['type' => 'DATE'],
            'title' => ['type' => 'VARCHAR', 'constraint' => 150],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('activity_id', true);
        $this->forge->addKey('school_year_id');
        $this->forge->addKey('activity_date');
        $this->forge->addForeignKey('school_year_id', 'academic_school_year_tbl', 'school_year_id', '', 'CASCADE');
        $this->forge->createTable('academic_calendar_activity_tbl');
    }

    public function down()
    {
        $this->forge->dropTable('academic_calendar_activity_tbl');
    }
}
