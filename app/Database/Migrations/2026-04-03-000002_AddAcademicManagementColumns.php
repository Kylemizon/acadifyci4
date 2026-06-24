<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAcademicManagementColumns extends Migration
{
    public function up()
    {
        if (! $this->hasColumn('section_tbl', 'adviser')) {
            $this->forge->addColumn('section_tbl', [
                'adviser' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => true,
                    'after' => 'section_name',
                ],
            ]);
        }

        if (! $this->hasColumn('section_tbl', 'capacity')) {
            $this->forge->addColumn('section_tbl', [
                'capacity' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => true,
                    'default' => 40,
                    'after' => 'adviser',
                ],
            ]);
        }

        if (! $this->hasColumn('subjects_tbl', 'subject_code')) {
            $this->forge->addColumn('subjects_tbl', [
                'subject_code' => [
                    'type' => 'VARCHAR',
                    'constraint' => 30,
                    'null' => true,
                    'after' => 'subject_name',
                ],
            ]);
        }

        if (! $this->hasColumn('subjects_tbl', 'subject_type')) {
            $this->forge->addColumn('subjects_tbl', [
                'subject_type' => [
                    'type' => 'ENUM',
                    'constraint' => ['Core', 'Elective'],
                    'null' => true,
                    'default' => 'Core',
                    'after' => 'subject_code',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->hasColumn('subjects_tbl', 'subject_type')) {
            $this->forge->dropColumn('subjects_tbl', 'subject_type');
        }

        if ($this->hasColumn('subjects_tbl', 'subject_code')) {
            $this->forge->dropColumn('subjects_tbl', 'subject_code');
        }

        if ($this->hasColumn('section_tbl', 'capacity')) {
            $this->forge->dropColumn('section_tbl', 'capacity');
        }

        if ($this->hasColumn('section_tbl', 'adviser')) {
            $this->forge->dropColumn('section_tbl', 'adviser');
        }
    }

    private function hasColumn(string $table, string $column): bool
    {
        $row = $this->db->query('SHOW COLUMNS FROM `' . $table . '` LIKE ' . $this->db->escape($column))->getRowArray();
        return ! empty($row);
    }
}
