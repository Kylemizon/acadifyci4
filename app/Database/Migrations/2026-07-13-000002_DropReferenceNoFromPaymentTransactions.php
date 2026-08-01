<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropReferenceNoFromPaymentTransactions extends Migration
{
    public function up()
    {
        if ($this->db->fieldExists('reference_no', 'payment_transactions_tbl')) {
            $this->forge->dropColumn('payment_transactions_tbl', 'reference_no');
        }
    }

    public function down()
    {
        if (! $this->db->fieldExists('reference_no', 'payment_transactions_tbl')) {
            $this->forge->addColumn('payment_transactions_tbl', [
                'reference_no' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'null' => true,
                    'after' => 'billing_id',
                ],
            ]);
        }
    }
}
