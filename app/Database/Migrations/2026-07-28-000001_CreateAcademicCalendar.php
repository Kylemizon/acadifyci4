<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAcademicCalendar extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'school_year_id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'school_year' => ['type' => 'VARCHAR', 'constraint' => 20],
            'status' => ['type' => 'ENUM', 'constraint' => ['Active', 'Inactive'], 'default' => 'Inactive'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('school_year_id', true);
        $this->forge->addUniqueKey('school_year');
        $this->forge->createTable('academic_school_year_tbl');

        $this->forge->addField([
            'term_id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'school_year_id' => ['type' => 'INT', 'unsigned' => true],
            'term_number' => ['type' => 'TINYINT', 'unsigned' => true],
            'term_name' => ['type' => 'VARCHAR', 'constraint' => 50],
        ]);
        $this->forge->addKey('term_id', true);
        $this->forge->addKey('school_year_id');
        $this->forge->addForeignKey('school_year_id', 'academic_school_year_tbl', 'school_year_id', '', 'CASCADE');
        $this->forge->createTable('academic_term_tbl');

        $this->forge->addField([
            'block_id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'term_id' => ['type' => 'INT', 'unsigned' => true],
            'block_type' => ['type' => 'ENUM', 'constraint' => ['Opening', 'Instructional', 'EndOfTerm']],
            'start_date' => ['type' => 'DATE', 'null' => true],
            'end_date' => ['type' => 'DATE', 'null' => true],
        ]);
        $this->forge->addKey('block_id', true);
        $this->forge->addKey('term_id');
        $this->forge->addForeignKey('term_id', 'academic_term_tbl', 'term_id', '', 'CASCADE');
        $this->forge->createTable('academic_block_tbl');
    }

    public function down()
    {
        $this->forge->dropTable('academic_block_tbl');
        $this->forge->dropTable('academic_term_tbl');
        $this->forge->dropTable('academic_school_year_tbl');
    }
}
