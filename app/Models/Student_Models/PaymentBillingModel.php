<?php

namespace App\Models\Student_Models;

use CodeIgniter\Model;

/**
 * Shared by both the Parent and Student portals (payment/billing logic is
 * keyed by student_id only, same pattern as Student_Models\BookReservationModel).
 */
class PaymentBillingModel extends Model
{
    protected $DBGroup = 'default';

    private const CATEGORIES = ['Tuition', 'Miscellaneous', 'Book Reservation', 'Other'];

    /**
     * Prefers the Academic Calendar's Active school year (the real source
     * of truth); falls back to the latest enrollment record's school_year,
     * then to a date-based guess, for schools that haven't configured the
     * calendar yet.
     */
    public function resolveCurrentSchoolYear(): string
    {
        $active = (new \App\Models\AcademicCalendarModel())->getActiveSchoolYear();
        $activeSchoolYear = trim((string) ($active['school_year'] ?? ''));
        if ($activeSchoolYear !== '') {
            return $activeSchoolYear;
        }

        $row = $this->db->table('enrollment_tbl')
            ->select('school_year')
            ->orderBy('enrollment_date', 'DESC')
            ->orderBy('enrollment_id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $schoolYear = trim((string) ($row['school_year'] ?? ''));
        if ($schoolYear !== '') {
            return $schoolYear;
        }

        $currentYear = (int) date('Y');

        return $currentYear . '-' . ($currentYear + 1);
    }

    public function getBilling(int $studentId): ?array
    {
        if ($studentId <= 0) {
            return null;
        }

        $schoolYear = $this->resolveCurrentSchoolYear();

        $billing = $this->db->table('student_billing_tbl')
            ->where('student_id', $studentId)
            ->where('school_year', $schoolYear)
            ->get()
            ->getRowArray();

        if ($billing) {
            return $billing;
        }

        return $this->db->table('student_billing_tbl')
            ->where('student_id', $studentId)
            ->orderBy('billing_id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray() ?: null;
    }

    /**
     * Same as getBilling() but creates an empty billing envelope for the
     * current school year when the student has none yet, so payments and
     * reservation fees always have a billing_id to attach to.
     */
    public function getOrCreateBilling(int $studentId): ?array
    {
        if ($studentId <= 0) {
            return null;
        }

        $billing = $this->getBilling($studentId);
        if ($billing) {
            return $billing;
        }

        $this->db->table('student_billing_tbl')->insert([
            'student_id' => $studentId,
            'school_year' => $this->resolveCurrentSchoolYear(),
            'total_fees' => 0,
            'paid_amount' => 0,
            'remaining_balance' => 0,
            'payment_status' => 'Unpaid',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $billingId = (int) $this->db->insertID();

        return $this->db->table('student_billing_tbl')->where('billing_id', $billingId)->get()->getRowArray() ?: null;
    }

    public function getBillingSummary(?array $billing): array
    {
        $totalFees = (float) ($billing['total_fees'] ?? 0);
        $paidAmount = (float) ($billing['paid_amount'] ?? 0);
        $remaining = (float) ($billing['remaining_balance'] ?? max($totalFees - $paidAmount, 0));
        $status = (string) ($billing['payment_status'] ?? 'Unpaid');
        $percentPaid = $totalFees > 0 ? min(100, round(($paidAmount / $totalFees) * 100)) : 0;

        return [
            'billing_id' => (int) ($billing['billing_id'] ?? 0),
            'school_year' => (string) ($billing['school_year'] ?? $this->resolveCurrentSchoolYear()),
            'total_fees' => $totalFees,
            'paid_amount' => $paidAmount,
            'remaining_balance' => $remaining,
            'payment_status' => $status,
            'percent_paid' => (int) $percentPaid,
        ];
    }

    /**
     * billing_items_tbl is the itemized breakdown; total_fees on
     * student_billing_tbl is kept in sync as items are added. A billing
     * row created the old (manual, lump-sum) way by admin has no items yet
     * -- this backfills a single "General School Fees" item the first time
     * it's touched so every billing record has a consistent breakdown.
     */
    private function ensureBillingItemized(array $billing): void
    {
        $billingId = (int) ($billing['billing_id'] ?? 0);
        $totalFees = (float) ($billing['total_fees'] ?? 0);

        if ($billingId <= 0 || $totalFees <= 0) {
            return;
        }

        $existing = $this->db->table('billing_items_tbl')->where('billing_id', $billingId)->countAllResults();
        if ($existing > 0) {
            return;
        }

        $this->db->table('billing_items_tbl')->insert([
            'billing_id' => $billingId,
            'category' => 'Other',
            'description' => 'General School Fees',
            'amount' => $totalFees,
            'discount' => 0,
            'reservation_id' => null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function getAssessmentItems(?int $billingId): array
    {
        if (! $billingId) {
            return [];
        }

        return $this->db->table('billing_items_tbl')
            ->select('item_id, category, description, amount, discount, (amount - discount) AS net_amount, reservation_id', false)
            ->where('billing_id', $billingId)
            ->orderBy('created_at', 'ASC')
            ->orderBy('item_id', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getCategoryBreakdown(?int $billingId, float $totalPaid): array
    {
        $rows = [];
        if ($billingId) {
            $rows = $this->db->table('billing_items_tbl')
                ->select('category, SUM(amount) AS gross, SUM(discount) AS discount, SUM(amount - discount) AS net', false)
                ->where('billing_id', $billingId)
                ->groupBy('category')
                ->get()
                ->getResultArray();
        }

        $byCategory = [];
        foreach ($rows as $row) {
            $byCategory[(string) $row['category']] = $row;
        }

        $grandNet = array_sum(array_map(static fn ($row) => (float) $row['net'], $byCategory));

        $result = [];
        foreach (self::CATEGORIES as $category) {
            $net = (float) ($byCategory[$category]['net'] ?? 0);
            $paid = $grandNet > 0 ? round($totalPaid * ($net / $grandNet), 2) : 0.0;
            $paid = min($paid, $net);

            $result[] = [
                'category' => $category,
                'total_amount' => $net,
                'amount_paid' => $paid,
                'remaining_balance' => max($net - $paid, 0),
                'status' => $this->deriveStatus($net, $paid),
            ];
        }

        return $result;
    }

    public function getInstallments(?int $billingId): array
    {
        if (! $billingId) {
            return [];
        }

        $this->db->table('billing_installments_tbl')
            ->where('billing_id', $billingId)
            ->where('status', 'Upcoming')
            ->where('due_date <', date('Y-m-d'))
            ->update(['status' => 'Overdue']);

        return $this->db->table('billing_installments_tbl')
            ->where('billing_id', $billingId)
            ->orderBy('due_date', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getPaymentHistory(int $studentId): array
    {
        if ($studentId <= 0) {
            return [];
        }

        $rows = $this->db->table('payment_transactions_tbl t')
            ->select('t.transaction_id, t.amount, t.payment_method, t.payment_date, t.billing_id, t.notes, b.school_year')
            ->join('student_billing_tbl b', 'b.billing_id = t.billing_id', 'left')
            ->where('b.student_id', $studentId)
            ->orderBy('t.payment_date', 'DESC')
            ->orderBy('t.transaction_id', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($rows as &$row) {
            $row['payment_type'] = explode(' - ', (string) ($row['notes'] ?? ''), 2)[0] ?: 'Billing Payment';
        }
        unset($row);

        return $rows;
    }

    public function getReceiptById(int $studentId, int $transactionId): ?array
    {
        if ($studentId <= 0 || $transactionId <= 0) {
            return null;
        }

        $row = $this->db->table('payment_transactions_tbl t')
            ->select('t.transaction_id, t.amount, t.payment_method, t.payment_date, t.notes, b.billing_id, b.school_year, b.student_id')
            ->join('student_billing_tbl b', 'b.billing_id = t.billing_id', 'left')
            ->where('t.transaction_id', $transactionId)
            ->where('b.student_id', $studentId)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function getReservationFeeRows(int $studentId): array
    {
        if ($studentId <= 0) {
            return [];
        }

        return $this->db->table('books_reservation_tbl br')
            ->select('br.reservation_id, br.reservation_date, br.status, COALESCE(SUM(i.quantity * b.price), 0) AS total_amount', false)
            ->join('book_reservation_items_tbl i', 'i.reservation_id = br.reservation_id', 'left')
            ->join('books_tbl b', 'b.book_id = i.book_id', 'left')
            ->where('br.student_id', $studentId)
            ->groupBy('br.reservation_id')
            ->orderBy('br.reservation_date', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getReservationPaymentContext(int $studentId, int $reservationId): ?array
    {
        if ($studentId <= 0 || $reservationId <= 0) {
            return null;
        }

        $row = $this->db->table('books_reservation_tbl br')
            ->select('br.reservation_id, br.reservation_date, br.status, COALESCE(SUM(i.quantity * b.price), 0) AS total_amount', false)
            ->join('book_reservation_items_tbl i', 'i.reservation_id = br.reservation_id', 'left')
            ->join('books_tbl b', 'b.book_id = i.book_id', 'left')
            ->where('br.student_id', $studentId)
            ->where('br.reservation_id', $reservationId)
            ->groupBy('br.reservation_id')
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    /**
     * Called when a reservation needs a payable fee line (e.g. the parent/
     * student clicks "Pay Now" from Book Reservation). Keeps a
     * billing_items_tbl row (category = Book Reservation) matched to the
     * reservation's current item total, then re-derives total_fees on
     * student_billing_tbl from the full item list so every number on the
     * page stays consistent.
     */
    public function syncReservationBillingItem(int $studentId, int $reservationId): ?int
    {
        $reservation = $this->getReservationPaymentContext($studentId, $reservationId);
        if ($reservation === null) {
            return null;
        }

        $billing = $this->getOrCreateBilling($studentId);
        if ($billing === null) {
            return null;
        }

        $this->ensureBillingItemized($billing);

        $billingId = (int) $billing['billing_id'];
        $amount = (float) $reservation['total_amount'];

        $existingItem = $this->db->table('billing_items_tbl')
            ->where('billing_id', $billingId)
            ->where('reservation_id', $reservationId)
            ->get()
            ->getRowArray();

        if ($existingItem) {
            $this->db->table('billing_items_tbl')
                ->where('item_id', (int) $existingItem['item_id'])
                ->update(['amount' => $amount]);
        } else {
            $this->db->table('billing_items_tbl')->insert([
                'billing_id' => $billingId,
                'category' => 'Book Reservation',
                'description' => 'Book Reservation #' . $reservationId,
                'amount' => $amount,
                'discount' => 0,
                'reservation_id' => $reservationId,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        $this->recalculateBillingTotals($billingId);

        return $billingId;
    }

    private function recalculateBillingTotals(int $billingId): void
    {
        $sum = $this->db->table('billing_items_tbl')
            ->select('SUM(amount - discount) AS net_total', false)
            ->where('billing_id', $billingId)
            ->get()
            ->getRowArray();

        $totalFees = (float) ($sum['net_total'] ?? 0);

        $billing = $this->db->table('student_billing_tbl')->where('billing_id', $billingId)->get()->getRowArray();
        $paidAmount = (float) ($billing['paid_amount'] ?? 0);
        $remaining = max($totalFees - $paidAmount, 0);

        $this->db->table('student_billing_tbl')
            ->where('billing_id', $billingId)
            ->update([
                'total_fees' => $totalFees,
                'remaining_balance' => $remaining,
                'payment_status' => $this->deriveStatus($totalFees, $paidAmount),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
    }

    private function deriveStatus(float $total, float $paid): string
    {
        if ($total > 0 && $paid >= $total) {
            return 'Paid';
        }

        if ($paid > 0) {
            return 'Partial';
        }

        return 'Unpaid';
    }

}
