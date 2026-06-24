<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRejectedStatusToBookReservation extends Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE books_reservation_tbl MODIFY status ENUM('Pending','Approved','Released','Rejected') DEFAULT NULL");
    }

    public function down()
    {
        $this->db->query("ALTER TABLE books_reservation_tbl MODIFY status ENUM('Pending','Approved','Released') DEFAULT NULL");
    }
}
