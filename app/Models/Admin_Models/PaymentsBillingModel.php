<?php

namespace App\Models\Admin_Models;

use CodeIgniter\Model;

class PaymentsBillingModel extends Model
{
    protected $DBGroup = 'default';

    public function getStudentsForBilling(): array
    {
        return $this->db->table('students_tbl s')
            ->select('s.student_id, s.student_no, s.first_name, s.last_name, s.status, g.grade_name, sec.section_name')
            ->join('grade_level_tbl g', 'g.grade_level_id = s.grade_level_id', 'left')
            ->join('section_tbl sec', 'sec.section_id = s.section_id', 'left')
            ->where('s.status !=', 'Graduated')
            ->orderBy('s.last_name', 'ASC')
            ->orderBy('s.first_name', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getBillingSummaryCounts(): array
    {
        if (! $this->db->tableExists('student_billing_tbl')) {
            return [
                'studentBilling' => 0,
                'recordedPayments' => 0,
                'transactions' => 0,
                'paymentHistory' => 0,
                'outstandingBalances' => 0,
            ];
        }

        $hasPaymentTransactions = $this->db->tableExists('payment_transactions_tbl');

        $studentBilling = (int) $this->db->table('student_billing_tbl')->countAllResults();
        $recordedPayments = $hasPaymentTransactions ? (int) $this->db->table('payment_transactions_tbl')->countAllResults() : 0;
        $transactions = $recordedPayments;
        $paymentHistory = $hasPaymentTransactions ? (int) $this->db->table('payment_transactions_tbl')->countAllResults() : 0;
        $outstandingBalances = (int) $this->db->table('student_billing_tbl')->where('remaining_balance >', 0)->countAllResults();

        return [
            'studentBilling' => $studentBilling,
            'recordedPayments' => $recordedPayments,
            'transactions' => $transactions,
            'paymentHistory' => $paymentHistory,
            'outstandingBalances' => $outstandingBalances,
        ];
    }

    public function getBillingRows(): array
    {
        if (! $this->db->tableExists('student_billing_tbl')) {
            return [];
        }

        return $this->db->table('student_billing_tbl b')
            ->select('b.billing_id, b.student_id, b.school_year, b.total_fees, b.paid_amount, b.remaining_balance, b.payment_status, s.student_no, s.first_name, s.last_name, g.grade_name, sec.section_name')
            ->join('students_tbl s', 's.student_id = b.student_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = s.grade_level_id', 'left')
            ->join('section_tbl sec', 'sec.section_id = s.section_id', 'left')
            ->orderBy('b.billing_id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getRecentTransactions(): array
    {
        if (! $this->db->tableExists('payment_transactions_tbl') || ! $this->db->tableExists('student_billing_tbl')) {
            return [];
        }

        return $this->db->table('payment_transactions_tbl t')
            ->select('t.transaction_id, t.billing_id, t.reference_no, t.amount, t.payment_date, s.first_name, s.last_name')
            ->join('student_billing_tbl b', 'b.billing_id = t.billing_id', 'left')
            ->join('students_tbl s', 's.student_id = b.student_id', 'left')
            ->orderBy('t.payment_date', 'DESC')
            ->orderBy('t.transaction_id', 'DESC')
            ->limit(20)
            ->get()
            ->getResultArray();
    }

    public function getOutstandingBalances(): array
    {
        if (! $this->db->tableExists('student_billing_tbl')) {
            return [];
        }

        return $this->db->table('student_billing_tbl b')
            ->select('b.billing_id, b.remaining_balance, b.payment_status, b.school_year, s.student_no, s.first_name, s.last_name, g.grade_name, sec.section_name')
            ->join('students_tbl s', 's.student_id = b.student_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = s.grade_level_id', 'left')
            ->join('section_tbl sec', 'sec.section_id = s.section_id', 'left')
            ->where('b.remaining_balance >', 0)
            ->orderBy('b.remaining_balance', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function createBilling(array $payload): bool
    {
        if (! $this->db->tableExists('student_billing_tbl')) {
            return false;
        }

        return $this->db->table('student_billing_tbl')->insert([
            'student_id' => $payload['student_id'],
            'school_year' => $payload['school_year'],
            'total_fees' => $payload['total_fees'],
            'paid_amount' => $payload['paid_amount'],
            'remaining_balance' => $payload['remaining_balance'],
            'payment_status' => $payload['payment_status'],
        ]);
    }

    public function recordPayment(array $payload): bool
    {
        if (! $this->db->tableExists('student_billing_tbl') || ! $this->db->tableExists('payment_transactions_tbl')) {
            return false;
        }

        $this->db->transBegin();

        $billing = $this->db->table('student_billing_tbl')
            ->where('billing_id', $payload['billing_id'])
            ->get()
            ->getRowArray();

        if (! $billing) {
            $this->db->transRollback();
            return false;
        }

        $newPaid = (float) ($billing['paid_amount'] ?? 0) + (float) $payload['amount'];
        $newRemaining = max((float) ($billing['total_fees'] ?? 0) - $newPaid, 0);
        $newStatus = $newRemaining <= 0 ? 'Paid' : (($newPaid > 0) ? 'Partial' : 'Unpaid');

        $billingUpdated = $this->db->table('student_billing_tbl')
            ->where('billing_id', $payload['billing_id'])
            ->update([
                'paid_amount' => $newPaid,
                'remaining_balance' => $newRemaining,
                'payment_status' => $newStatus,
            ]);

        if (! $billingUpdated) {
            $this->db->transRollback();
            return false;
        }

        $transactionInserted = $this->db->table('payment_transactions_tbl')->insert([
            'billing_id' => $payload['billing_id'],
            'reference_no' => $payload['reference_no'],
            'amount' => $payload['amount'],
            'notes' => $payload['notes'],
            'recorded_by' => $payload['recorded_by'],
        ]);

        if (! $transactionInserted || ! $this->db->transStatus()) {
            $this->db->transRollback();
            return false;
        }

        $this->db->transCommit();
        return true;
    }
}
