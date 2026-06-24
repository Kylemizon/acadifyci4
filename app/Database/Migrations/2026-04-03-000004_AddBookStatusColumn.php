<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBookStatusColumn extends Migration
{
    public function up()
    {
        if (! $this->hasStatusColumn()) {
            $this->db->query("ALTER TABLE books_tbl ADD status ENUM('Active','Archived') DEFAULT 'Active' AFTER stock");
        }
    }

    public function down()
    {
        if ($this->hasStatusColumn()) {
            $this->db->query('ALTER TABLE books_tbl DROP COLUMN status');
        }
    }

    private function hasStatusColumn(): bool
    {
        return count($this->db->query("SHOW COLUMNS FROM books_tbl LIKE 'status'")->getResultArray()) > 0;
    }
}
