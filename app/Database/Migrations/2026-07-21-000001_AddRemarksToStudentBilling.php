<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRemarksToStudentBilling extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('remarks', 'student_billing_tbl')) {
            $this->forge->addColumn('student_billing_tbl', [
                'remarks' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'payment_status',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('remarks', 'student_billing_tbl')) {
            $this->forge->dropColumn('student_billing_tbl', 'remarks');
        }
    }
}
