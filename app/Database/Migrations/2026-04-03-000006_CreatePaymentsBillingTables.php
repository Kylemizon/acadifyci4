<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentsBillingTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'billing_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'student_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
            ],
            'school_year' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => false,
            ],
            'total_fees' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'default' => 0,
            ],
            'paid_amount' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'default' => 0,
            ],
            'remaining_balance' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'default' => 0,
            ],
            'payment_status' => [
                'type' => 'ENUM',
                'constraint' => ['Unpaid', 'Partial', 'Paid'],
                'default' => 'Unpaid',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('billing_id', true);
        $this->forge->addKey('student_id');
        $this->forge->createTable('student_billing_tbl', true);

        $this->forge->addField([
            'transaction_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'billing_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
            ],
            'reference_no' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => false,
            ],
            'amount' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'default' => 0,
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'recorded_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
            ],
            'payment_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('transaction_id', true);
        $this->forge->addKey('billing_id');
        $this->forge->createTable('payment_transactions_tbl', true);
    }

    public function down()
    {
        $this->forge->dropTable('payment_transactions_tbl', true);
        $this->forge->dropTable('student_billing_tbl', true);
    }
}
