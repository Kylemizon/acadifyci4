<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ChangeAnnouncementAudienceToMultiValue extends Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE announcement_tbl MODIFY audience VARCHAR(191) DEFAULT 'All'");
    }

    public function down()
    {
        $this->db->query("ALTER TABLE announcement_tbl MODIFY audience ENUM('All','Administrators','Teachers','Parents','Students') DEFAULT 'All'");
    }
}
