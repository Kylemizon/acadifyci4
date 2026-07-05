<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MakeGuardiansUsersIdNullable extends Migration
{
    public function up(): void
    {
        // Allow NULL so Father/Mother rows can be stored without a login account
        $this->db->query('ALTER TABLE guardians_tbl MODIFY COLUMN users_id INT(11) NULL DEFAULT NULL');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE guardians_tbl MODIFY COLUMN users_id INT(11) NOT NULL');
    }
}
