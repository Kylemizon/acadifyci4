<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAnnouncementFields extends Migration
{
    public function up()
    {
        $fieldsToAdd = [];

        if (! $this->columnExists('announcement_tbl', 'audience')) {
            $fieldsToAdd[] = "ADD audience ENUM('All','Administrators','Teachers','Parents','Students') DEFAULT 'All' AFTER message";
        }

        if (! $this->columnExists('announcement_tbl', 'status')) {
            $fieldsToAdd[] = "ADD status ENUM('Draft','Published') DEFAULT 'Published' AFTER audience";
        }

        if (! $this->columnExists('announcement_tbl', 'attachment_path')) {
            $fieldsToAdd[] = "ADD attachment_path VARCHAR(255) DEFAULT NULL AFTER status";
        }

        if (! $this->columnExists('announcement_tbl', 'attachment_name')) {
            $fieldsToAdd[] = "ADD attachment_name VARCHAR(255) DEFAULT NULL AFTER attachment_path";
        }

        if (! empty($fieldsToAdd)) {
            $this->db->query('ALTER TABLE announcement_tbl ' . implode(', ', $fieldsToAdd));
        }
    }

    public function down()
    {
        if ($this->columnExists('announcement_tbl', 'attachment_name')) {
            $this->db->query('ALTER TABLE announcement_tbl DROP COLUMN attachment_name');
        }

        if ($this->columnExists('announcement_tbl', 'attachment_path')) {
            $this->db->query('ALTER TABLE announcement_tbl DROP COLUMN attachment_path');
        }

        if ($this->columnExists('announcement_tbl', 'status')) {
            $this->db->query('ALTER TABLE announcement_tbl DROP COLUMN status');
        }

        if ($this->columnExists('announcement_tbl', 'audience')) {
            $this->db->query('ALTER TABLE announcement_tbl DROP COLUMN audience');
        }
    }

    private function columnExists(string $table, string $column): bool
    {
        return count($this->db->query("SHOW COLUMNS FROM {$table} LIKE '{$column}'")->getResultArray()) > 0;
    }
}
