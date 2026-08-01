<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBillingItemsAndInstallments extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'item_id' => [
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
            'category' => [
                'type' => 'ENUM',
                'constraint' => ['Tuition', 'Miscellaneous', 'Book Reservation', 'Other'],
                'default' => 'Other',
            ],
            'description' => [
                'type' => 'VARCHAR',
                'constraint' => 191,
                'null' => false,
            ],
            'amount' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'default' => 0,
            ],
            'discount' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'default' => 0,
            ],
            'reservation_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('item_id', true);
        $this->forge->addKey('billing_id');
        $this->forge->addKey('reservation_id');
        $this->forge->createTable('billing_items_tbl', true);

        $this->forge->addField([
            'installment_id' => [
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
            'due_date' => [
                'type' => 'DATE',
                'null' => false,
            ],
            'amount' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'default' => 0,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['Upcoming', 'Paid', 'Overdue'],
                'default' => 'Upcoming',
            ],
            'paid_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('installment_id', true);
        $this->forge->addKey('billing_id');
        $this->forge->createTable('billing_installments_tbl', true);

        if (! $this->db->fieldExists('payment_method', 'payment_transactions_tbl')) {
            $this->forge->addColumn('payment_transactions_tbl', [
                'payment_method' => [
                    'type' => 'VARCHAR',
                    'constraint' => 30,
                    'default' => 'Cash',
                    'after' => 'amount',
                ],
            ]);
        }

        $this->db->query(
            "ALTER TABLE books_reservation_tbl MODIFY status "
            . "ENUM('Pending','Approved','Ready for Pickup','Released','Rejected') DEFAULT 'Pending'"
        );
    }

    public function down()
    {
        $this->db->query(
            "ALTER TABLE books_reservation_tbl MODIFY status "
            . "ENUM('Pending','Approved','Released','Rejected') DEFAULT NULL"
        );

        if ($this->db->fieldExists('payment_method', 'payment_transactions_tbl')) {
            $this->forge->dropColumn('payment_transactions_tbl', 'payment_method');
        }

        $this->forge->dropTable('billing_installments_tbl', true);
        $this->forge->dropTable('billing_items_tbl', true);
    }
}
