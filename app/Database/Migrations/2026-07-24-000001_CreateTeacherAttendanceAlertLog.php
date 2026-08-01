<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTeacherAttendanceAlertLog extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'log_id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'teacher_id' => ['type' => 'INT', 'unsigned' => true],
            'student_id' => ['type' => 'INT', 'unsigned' => true],
            'schedule_id' => ['type' => 'INT', 'unsigned' => true],
            'alert_type' => ['type' => 'VARCHAR', 'constraint' => 40],
            'action' => ['type' => 'VARCHAR', 'constraint' => 40],
            'message' => ['type' => 'VARCHAR', 'constraint' => 191],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('log_id', true);
        $this->forge->addKey('teacher_id');
        $this->forge->addKey('student_id');
        $this->forge->createTable('teacher_attendance_alert_log_tbl');
    }

    public function down()
    {
        $this->forge->dropTable('teacher_attendance_alert_log_tbl');
    }
}
