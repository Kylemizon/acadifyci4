<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTeacherSubmissionTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'submission_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'teacher_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
            ],
            'schedule_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
            ],
            'quarter' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'null' => false,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['Draft', 'Submitted', 'Locked'],
                'default' => 'Draft',
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('submission_id', true);
        $this->forge->addKey(['teacher_id', 'schedule_id', 'quarter']);
        $this->forge->createTable('teacher_grade_submission_tbl', true);

        $this->forge->addField([
            'submission_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'teacher_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
            ],
            'schedule_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
            ],
            'attendance_date' => [
                'type' => 'DATE',
                'null' => false,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['Draft', 'Submitted'],
                'default' => 'Draft',
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('submission_id', true);
        $this->forge->addKey(['teacher_id', 'schedule_id', 'attendance_date']);
        $this->forge->createTable('teacher_attendance_submission_tbl', true);
    }

    public function down()
    {
        $this->forge->dropTable('teacher_attendance_submission_tbl', true);
        $this->forge->dropTable('teacher_grade_submission_tbl', true);
    }
}
