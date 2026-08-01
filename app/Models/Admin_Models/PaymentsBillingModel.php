<?php

namespace App\Models\Admin_Models;

use CodeIgniter\Model;

class PaymentsBillingModel extends Model
{
    protected $DBGroup = 'default';

    private const CATEGORIES = ['Tuition', 'Miscellaneous', 'Book Reservation', 'Other'];

    public function getStudentsForBilling(): array
    {
        return $this->db->table('students_tbl s')
            ->select('s.student_id, s.student_no, s.first_name, s.last_name, s.status, g.grade_name, sec.section_name')
            ->join($this->latestEnrollmentSubquery(), 'latest_enrollment.student_id = s.student_id', 'left', false)
            ->join('section_tbl sec', 'sec.section_id = latest_enrollment.section_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = sec.grade_level_id', 'left')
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
                'pendingPayments' => 0,
                'paidTransactions' => 0,
                'overduePayments' => 0,
                'paymentHistory' => 0,
            ];
        }

        $this->flagOverdueInstallments();

        $pendingPayments = (int) $this->db->table('student_billing_tbl')
            ->whereIn('payment_status', ['Unpaid', 'Partial'])
            ->countAllResults();

        $paidTransactions = $this->db->tableExists('payment_transactions_tbl')
            ? (int) $this->db->table('payment_transactions_tbl')->countAllResults()
            : 0;

        $overduePayments = 0;
        if ($this->db->tableExists('billing_installments_tbl')) {
            $overdueRow = $this->db->table('student_billing_tbl b')
                ->select('COUNT(DISTINCT b.billing_id) AS cnt', false)
                ->join('billing_installments_tbl i', 'i.billing_id = b.billing_id', 'inner')
                ->where('i.status', 'Overdue')
                ->get()
                ->getRowArray();
            $overduePayments = (int) ($overdueRow['cnt'] ?? 0);
        }

        return [
            'pendingPayments' => $pendingPayments,
            'paidTransactions' => $paidTransactions,
            'overduePayments' => $overduePayments,
            'paymentHistory' => $paidTransactions,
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
            ->join($this->latestEnrollmentSubquery(), 'latest_enrollment.student_id = s.student_id', 'left', false)
            ->join('section_tbl sec', 'sec.section_id = latest_enrollment.section_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = sec.grade_level_id', 'left')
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
            ->select('t.transaction_id, t.billing_id, t.amount, t.payment_method, t.payment_date, s.first_name, s.last_name')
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
            ->join($this->latestEnrollmentSubquery(), 'latest_enrollment.student_id = s.student_id', 'left', false)
            ->join('section_tbl sec', 'sec.section_id = latest_enrollment.section_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = sec.grade_level_id', 'left')
            ->where('b.remaining_balance >', 0)
            ->orderBy('b.remaining_balance', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Searches students by name, student number, LRN, guardian/parent name,
     * or (if the query is numeric) a book reservation number.
     */
    public function searchStudents(string $query): array
    {
        $query = trim($query);
        if ($query === '') {
            return [];
        }

        $builder = $this->db->table('students_tbl s')
            ->select('s.student_id, s.student_no, s.first_name, s.last_name, g.grade_name, sec.section_name, p.lrn', false)
            ->join($this->latestEnrollmentSubquery(), 'latest_enrollment.student_id = s.student_id', 'left', false)
            ->join('section_tbl sec', 'sec.section_id = latest_enrollment.section_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = sec.grade_level_id', 'left')
            ->join('students_profile_tbl p', 'p.student_id = s.student_id', 'left')
            ->join($this->latestGuardianSubquery(), 'latest_guardian.student_id = s.student_id', 'left', false)
            ->where('s.status !=', 'Graduated');

        $likeValue = $this->db->escape('%' . $this->db->escapeLikeString($query) . '%');

        $conditions = [
            "s.student_no LIKE {$likeValue}",
            "p.lrn LIKE {$likeValue}",
            "CONCAT(s.first_name, ' ', s.last_name) LIKE {$likeValue}",
            "CONCAT(latest_guardian.fname, ' ', latest_guardian.lname) LIKE {$likeValue}",
        ];

        if (ctype_digit($query)) {
            $conditions[] = 's.student_id IN (SELECT student_id FROM books_reservation_tbl WHERE reservation_id = ' . (int) $query . ')';
        }

        $builder->where('(' . implode(' OR ', $conditions) . ')', null, false);

        return $builder->groupBy('s.student_id')
            ->orderBy('s.last_name', 'ASC')
            ->limit(20)
            ->get()
            ->getResultArray();
    }

    public function getStudentInfo(int $studentId): ?array
    {
        if ($studentId <= 0) {
            return null;
        }

        $row = $this->db->table('students_tbl s')
            ->select("s.student_id, s.student_no, s.first_name, s.last_name, g.grade_name, sec.section_name, TRIM(CONCAT(latest_guardian.fname, ' ', latest_guardian.lname)) AS parent_name, latest_guardian.contact_number AS parent_contact", false)
            ->join($this->latestEnrollmentSubquery(), 'latest_enrollment.student_id = s.student_id', 'left', false)
            ->join('section_tbl sec', 'sec.section_id = latest_enrollment.section_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = sec.grade_level_id', 'left')
            ->join($this->latestGuardianSubquery(), 'latest_guardian.student_id = s.student_id', 'left', false)
            ->where('s.student_id', $studentId)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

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

        return [
            'billing_id' => (int) ($billing['billing_id'] ?? 0),
            'school_year' => (string) ($billing['school_year'] ?? $this->resolveCurrentSchoolYear()),
            'total_fees' => $totalFees,
            'paid_amount' => $paidAmount,
            'remaining_balance' => $remaining,
            'payment_status' => $status,
        ];
    }

    public function getAssessmentItems(?int $billingId): array
    {
        if (! $billingId) {
            return [];
        }

        return $this->db->table('billing_items_tbl')
            ->select('item_id, category, description, amount, discount, (amount - discount) AS net_amount, reservation_id', false)
            ->where('billing_id', $billingId)
            ->orderBy('category', 'ASC')
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getCategoryBreakdown(?int $billingId, float $totalPaid): array
    {
        $rows = [];
        if ($billingId) {
            $rows = $this->db->table('billing_items_tbl')
                ->select('category, SUM(amount - discount) AS net', false)
                ->where('billing_id', $billingId)
                ->groupBy('category')
                ->get()
                ->getResultArray();
        }

        $byCategory = [];
        foreach ($rows as $row) {
            $byCategory[(string) $row['category']] = (float) $row['net'];
        }

        $grandNet = array_sum($byCategory);

        $result = [];
        foreach (self::CATEGORIES as $category) {
            $net = $byCategory[$category] ?? 0.0;
            $paid = $grandNet > 0 ? round($totalPaid * ($net / $grandNet), 2) : 0.0;
            $paid = min($paid, $net);

            $result[$category] = [
                'category' => $category,
                'total_amount' => $net,
                'amount_paid' => $paid,
                'remaining_balance' => max($net - $paid, 0),
            ];
        }

        return $result;
    }

    /**
     * Creates (or updates) the itemized Miscellaneous billing line for a
     * student, replacing the old single lump-sum "Total Fees" entry. Book
     * Reservation lines are managed separately (synced automatically when
     * a reservation is made) and are left untouched here.
     */
    public function saveItemizedBilling(int $studentId, string $schoolYear, string $feeCategory, float $feeAmount, string $remarks = ''): array
    {
        if ($studentId <= 0 || $schoolYear === '' || ! in_array($feeCategory, ['Miscellaneous', 'Other'], true)) {
            return ['ok' => false, 'error' => 'Invalid billing request.'];
        }

        $billing = $this->db->table('student_billing_tbl')
            ->where('student_id', $studentId)
            ->where('school_year', $schoolYear)
            ->get()
            ->getRowArray();

        $this->db->transBegin();

        if ($billing === null) {
            $this->db->table('student_billing_tbl')->insert([
                'student_id' => $studentId,
                'school_year' => $schoolYear,
                'total_fees' => 0,
                'paid_amount' => 0,
                'remaining_balance' => 0,
                'payment_status' => 'Unpaid',
                'remarks' => $remarks !== '' ? $remarks : null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $billingId = (int) $this->db->insertID();
        } else {
            $billingId = (int) $billing['billing_id'];
            $this->db->table('student_billing_tbl')
                ->where('billing_id', $billingId)
                ->update(['remarks' => $remarks !== '' ? $remarks : null]);
        }

        $this->upsertCategoryItem($billingId, $feeCategory, $feeCategory . ' Fee', $feeAmount);
        $this->recalculateBillingTotals($billingId);

        if (! $this->db->transStatus()) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Unable to save billing.'];
        }

        $this->db->transCommit();

        return ['ok' => true, 'billing_id' => $billingId];
    }

    private function upsertCategoryItem(int $billingId, string $category, string $description, float $amount): void
    {
        $existing = $this->db->table('billing_items_tbl')
            ->where('billing_id', $billingId)
            ->where('category', $category)
            ->where('reservation_id', null)
            ->get()
            ->getRowArray();

        if ($existing) {
            $this->db->table('billing_items_tbl')
                ->where('item_id', (int) $existing['item_id'])
                ->update(['amount' => $amount]);

            return;
        }

        if ($amount <= 0) {
            return;
        }

        $this->db->table('billing_items_tbl')->insert([
            'billing_id' => $billingId,
            'category' => $category,
            'description' => $description,
            'amount' => $amount,
            'discount' => 0,
            'reservation_id' => null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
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

    /**
     * Records a cashier-entered payment against a billing record.
     * $itemIds are the specific billing_items_tbl rows the admin selected
     * to apply this payment toward (drives Book Reservation release below).
     *
     * @return array{ok: bool, error?: string, transaction_id?: int, overpaid_by?: float}
     */
    public function recordCategorizedPayment(
        int $billingId,
        float $amount,
        string $method,
        string $paymentDate,
        string $notes,
        ?int $recordedBy,
        array $itemIds,
        bool $isFullPayment = false,
        ?string $dueDate = null
    ): array {
        if ($billingId <= 0) {
            return ['ok' => false, 'error' => 'Invalid payment request.'];
        }

        $billing = $this->db->table('student_billing_tbl')->where('billing_id', $billingId)->get()->getRowArray();
        if ($billing === null) {
            return ['ok' => false, 'error' => 'Billing record not found.'];
        }

        // A billing tracks its own paid/remaining state independently per
        // student -- once fully settled, block further payments against it
        // rather than silently accepting an overpayment.
        if ((string) ($billing['payment_status'] ?? '') === 'Paid') {
            return ['ok' => false, 'error' => 'This billing has already been paid.'];
        }

        if ($isFullPayment) {
            $amount = max((float) $billing['total_fees'] - (float) $billing['paid_amount'], 0);
        }

        if ($amount <= 0) {
            return ['ok' => false, 'error' => 'Payment amount must be greater than PHP 0.'];
        }

        $totalFees = (float) $billing['total_fees'];
        $priorPaid = (float) $billing['paid_amount'];

        $selectedItems = [];
        $remainingForSelected = 0.0;

        if (! empty($itemIds)) {
            $selectedItems = $this->db->table('billing_items_tbl')
                ->whereIn('item_id', array_map('intval', $itemIds))
                ->where('billing_id', $billingId)
                ->get()
                ->getResultArray();

            $selectedTotal = array_sum(array_map(static fn ($item) => (float) $item['amount'] - (float) $item['discount'], $selectedItems));

            // Prior payments are prorated across all billing items (the same
            // method used for the category breakdown display), so a second
            // or later payment correctly accounts for what an earlier
            // payment already covered toward these specific charges instead
            // of comparing against their full original face value again.
            $priorPaidForSelected = $totalFees > 0 ? ($priorPaid * ($selectedTotal / $totalFees)) : 0;
            $remainingForSelected = max($selectedTotal - $priorPaidForSelected, 0);

            // Partial payments are scoped to whichever category/items the
            // admin selected (e.g. just the reserved books) -- block paying
            // more than what's actually owed on those specific items rather
            // than letting the extra silently spill onto the rest of the bill.
            if (! $isFullPayment && $amount > $remainingForSelected + 0.01) {
                return [
                    'ok' => false,
                    'error' => 'Payment amount cannot exceed the amount due for the selected items (PHP ' . number_format($remainingForSelected, 2) . ').',
                ];
            }
        }

        $this->db->transBegin();

        $inserted = $this->db->table('payment_transactions_tbl')->insert([
            'billing_id' => $billingId,
            'amount' => $amount,
            'payment_method' => $method,
            'notes' => $notes,
            'recorded_by' => $recordedBy,
            'payment_date' => $paymentDate,
        ]);

        if (! $inserted) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Unable to record payment.'];
        }

        $transactionId = (int) $this->db->insertID();

        $newPaid = (float) $billing['paid_amount'] + $amount;
        $newRemaining = max($totalFees - $newPaid, 0);
        $overpaidBy = max($newPaid - $totalFees, 0);

        $this->db->table('student_billing_tbl')
            ->where('billing_id', $billingId)
            ->update([
                'paid_amount' => $newPaid,
                'remaining_balance' => $newRemaining,
                'payment_status' => $this->deriveStatus($totalFees, $newPaid),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        if (! $isFullPayment && $dueDate !== null && $dueDate !== '' && $newRemaining > 0) {
            $this->db->table('billing_installments_tbl')->insert([
                'billing_id' => $billingId,
                'due_date' => $dueDate,
                'amount' => $newRemaining,
                'status' => 'Upcoming',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        if ($newRemaining <= 0) {
            $this->db->table('billing_installments_tbl')
                ->where('billing_id', $billingId)
                ->whereIn('status', ['Upcoming', 'Overdue'])
                ->update(['status' => 'Paid', 'paid_at' => date('Y-m-d H:i:s')]);
        }

        $releasedReservationIds = [];

        if ($isFullPayment) {
            // Fully Paid clears the whole billing, so every reservation
            // charge on it is settled regardless of what was checked.
            $reservationItems = $this->db->table('billing_items_tbl')
                ->select('reservation_id')
                ->where('billing_id', $billingId)
                ->where('reservation_id IS NOT NULL', null, false)
                ->get()
                ->getResultArray();

            foreach ($reservationItems as $item) {
                $reservationId = (int) ($item['reservation_id'] ?? 0);
                if ($reservationId > 0) {
                    $releasedReservationIds[] = $reservationId;
                }
            }
        } elseif (! empty($itemIds)) {
            if ($amount >= $remainingForSelected) {
                foreach ($selectedItems as $item) {
                    $reservationId = (int) ($item['reservation_id'] ?? 0);
                    if ($reservationId > 0) {
                        $releasedReservationIds[] = $reservationId;
                    }
                }
            }
        }

        if (! $this->db->transStatus()) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Unable to complete payment.'];
        }

        $this->db->transCommit();

        return [
            'ok' => true,
            'transaction_id' => $transactionId,
            'overpaid_by' => $overpaidBy,
            'released_reservation_ids' => $releasedReservationIds,
        ];
    }

    public function getReservationFeeRows(int $studentId): array
    {
        if ($studentId <= 0) {
            return [];
        }

        return $this->db->table('books_reservation_tbl br')
            ->select("br.reservation_id, br.reservation_date, br.status, GROUP_CONCAT(bk.book_title SEPARATOR ', ') AS book_titles, COALESCE(SUM(i.quantity * bk.price), 0) AS total_amount", false)
            ->join('book_reservation_items_tbl i', 'i.reservation_id = br.reservation_id', 'left')
            ->join('books_tbl bk', 'bk.book_id = i.book_id', 'left')
            ->where('br.student_id', $studentId)
            ->where('br.status', 'Pending')
            ->groupBy('br.reservation_id')
            ->orderBy('br.reservation_date', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Assesses a reservation's fee into the student's bill. For online
     * reservations this happens the moment the parent/student submits the
     * request (Student/Parent_Models\PaymentBillingModel::syncReservationBillingItem).
     * Walk-in reservations are created here on the admin side instead, so
     * this is the walk-in equivalent -- called right after
     * BookReservationModel::createWalkInReservation() so the fee shows up
     * on the student's bill immediately instead of staying at 0.
     */
    public function syncReservationBillingItem(int $studentId, int $reservationId): ?int
    {
        if ($studentId <= 0 || $reservationId <= 0) {
            return null;
        }

        $reservation = $this->db->table('books_reservation_tbl br')
            ->select('br.reservation_id, COALESCE(SUM(i.quantity * bk.price), 0) AS total_amount', false)
            ->join('book_reservation_items_tbl i', 'i.reservation_id = br.reservation_id', 'left')
            ->join('books_tbl bk', 'bk.book_id = i.book_id', 'left')
            ->where('br.student_id', $studentId)
            ->where('br.reservation_id', $reservationId)
            ->groupBy('br.reservation_id')
            ->get()
            ->getRowArray();

        if ($reservation === null) {
            return null;
        }

        $billing = $this->getOrCreateBilling($studentId);
        if ($billing === null) {
            return null;
        }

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

    private function flagOverdueInstallments(): void
    {
        if (! $this->db->tableExists('billing_installments_tbl')) {
            return;
        }

        $this->db->table('billing_installments_tbl')
            ->where('status', 'Upcoming')
            ->where('due_date <', date('Y-m-d'))
            ->update(['status' => 'Overdue']);
    }

    private function latestEnrollmentSubquery(): string
    {
        return "(SELECT e1.student_id, e1.section_id
            FROM enrollment_tbl e1
            INNER JOIN (
                SELECT student_id, MAX(enrollment_id) AS latest_enrollment_id
                FROM enrollment_tbl
                GROUP BY student_id
            ) latest_e ON latest_e.latest_enrollment_id = e1.enrollment_id
        ) latest_enrollment";
    }

    private function latestGuardianSubquery(): string
    {
        return "(SELECT g1.student_id, g1.fname, g1.lname, g1.contact_number
            FROM guardians_tbl g1
            INNER JOIN (
                SELECT student_id, MAX(guardian_id) AS latest_guardian_id
                FROM guardians_tbl
                GROUP BY student_id
            ) latest_g ON latest_g.latest_guardian_id = g1.guardian_id
        ) latest_guardian";
    }
}
