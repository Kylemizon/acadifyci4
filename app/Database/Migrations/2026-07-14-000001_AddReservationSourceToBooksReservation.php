<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddReservationSourceToBooksReservation extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('reservation_source', 'books_reservation_tbl')) {
            $this->forge->addColumn('books_reservation_tbl', [
                'reservation_source' => [
                    'type' => 'ENUM',
                    'constraint' => ['Online', 'Walk-in'],
                    'default' => 'Online',
                    'after' => 'status',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('reservation_source', 'books_reservation_tbl')) {
            $this->forge->dropColumn('books_reservation_tbl', 'reservation_source');
        }
    }
}
