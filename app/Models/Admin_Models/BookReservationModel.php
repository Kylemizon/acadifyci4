<?php

namespace App\Models\Admin_Models;

use CodeIgniter\Model;

class BookReservationModel extends Model
{
    protected $table = 'books_reservation_tbl';
    protected $primaryKey = 'reservation_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'student_id',
        'reservation_date',
        'status',
    ];
    protected $DBGroup = 'default';

    private ?bool $bookStatusColumnExists = null;

    public function getGradeLevels(): array
    {
        return $this->db->table('grade_level_tbl')
            ->select('grade_level_id, grade_name')
            ->orderBy('grade_level_id', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Searches students by name, student number, LRN, or guardian/parent
     * name -- used to find the student a walk-in parent is asking about.
     */
    public function searchStudents(string $query): array
    {
        $query = trim($query);
        if ($query === '') {
            return [];
        }

        $builder = $this->db->table('students_tbl s')
            ->select('s.student_id, s.student_no, s.first_name, s.last_name, g.grade_name, g.grade_level_id, sec.section_name', false)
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
            ->select("s.student_id, s.student_no, s.first_name, s.last_name, g.grade_name, g.grade_level_id, sec.section_name, TRIM(CONCAT(latest_guardian.fname, ' ', latest_guardian.lname)) AS parent_name, latest_guardian.contact_number AS parent_contact", false)
            ->join($this->latestEnrollmentSubquery(), 'latest_enrollment.student_id = s.student_id', 'left', false)
            ->join('section_tbl sec', 'sec.section_id = latest_enrollment.section_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = sec.grade_level_id', 'left')
            ->join($this->latestGuardianSubquery(), 'latest_guardian.student_id = s.student_id', 'left', false)
            ->where('s.student_id', $studentId)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function getBooksByGradeLevel(int $gradeLevelId): array
    {
        if ($gradeLevelId <= 0) {
            return [];
        }

        $builder = $this->db->table('books_tbl')
            ->select('book_id, book_title, category, price, stock')
            ->where('grade_level_id', $gradeLevelId)
            ->orderBy('book_title', 'ASC');

        if ($this->hasBookStatusColumn()) {
            $builder->where('status', 'Active')->select('status');
        } else {
            $builder->select("'Active' AS status", false);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * book_ids the student already has an active (not yet Released/
     * Rejected) reservation for -- used to skip duplicates when the admin
     * creates a walk-in reservation, same rule the online self-service
     * reservation flow already enforces.
     */
    public function getActiveReservedBookIds(int $studentId): array
    {
        if ($studentId <= 0) {
            return [];
        }

        $rows = $this->db->table('books_reservation_tbl br')
            ->select('i.book_id')
            ->join('book_reservation_items_tbl i', 'i.reservation_id = br.reservation_id', 'inner')
            ->where('br.student_id', $studentId)
            ->whereIn('br.status', ['Pending', 'Approved', 'Ready for Pickup'])
            ->get()
            ->getResultArray();

        return array_map(static fn (array $row): int => (int) $row['book_id'], $rows);
    }

    /**
     * Creates a single reservation covering every selected book for a
     * walk-in parent, tagged reservation_source = 'Walk-in' so it's
     * distinguishable from online self-service reservations in reports.
     * Books the student already has an active reservation for are skipped
     * rather than blocking the whole request.
     *
     * @param int[] $bookIds
     * @return array{ok: bool, error?: string, reserved_titles?: string[], skipped_titles?: string[]}
     */
    public function createWalkInReservation(int $studentId, array $bookIds, ?int $performedBy): array
    {
        $bookIds = array_values(array_unique(array_filter(array_map('intval', $bookIds), static fn (int $id): bool => $id > 0)));

        if ($studentId <= 0 || empty($bookIds)) {
            return ['ok' => false, 'error' => 'Select at least one book to reserve.'];
        }

        $student = $this->getStudentInfo($studentId);
        $studentGradeLevelId = (int) ($student['grade_level_id'] ?? 0);
        if ($studentGradeLevelId <= 0) {
            return ['ok' => false, 'error' => "This student's grade level isn't set, so their books can't be verified."];
        }

        $alreadyReserved = $this->getActiveReservedBookIds($studentId);

        // Only books belonging to the student's own grade level are ever
        // eligible -- anything else is silently excluded below, the same
        // constraint the online self-service reservation flow enforces.
        $booksBuilder = $this->db->table('books_tbl')
            ->select('book_id, book_title, stock')
            ->whereIn('book_id', $bookIds)
            ->where('grade_level_id', $studentGradeLevelId);
        if ($this->hasBookStatusColumn()) {
            $booksBuilder->select('status')->where('status', 'Active');
        }
        $books = $booksBuilder->get()->getResultArray();
        $booksById = [];
        foreach ($books as $book) {
            $booksById[(int) $book['book_id']] = $book;
        }

        $toReserve = [];
        $skipped = [];

        foreach ($bookIds as $bookId) {
            $book = $booksById[$bookId] ?? null;
            if ($book === null) {
                continue;
            }

            if (in_array($bookId, $alreadyReserved, true)) {
                $skipped[] = (string) $book['book_title'];
                continue;
            }

            if ((int) ($book['stock'] ?? 0) <= 0) {
                $skipped[] = (string) $book['book_title'] . ' (out of stock)';
                continue;
            }

            $toReserve[] = $book;
        }

        if (empty($toReserve)) {
            return ['ok' => false, 'error' => 'None of the selected books could be reserved. They may already be reserved or out of stock.'];
        }

        $this->db->transBegin();

        $reservationInserted = $this->db->table('books_reservation_tbl')->insert([
            'student_id' => $studentId,
            'reservation_date' => date('Y-m-d'),
            'status' => 'Pending',
            'reservation_source' => 'Walk-in',
        ]);

        if (! $reservationInserted) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Unable to create reservation.'];
        }

        $reservationId = (int) $this->db->insertID();
        $reservedTitles = [];

        foreach ($toReserve as $book) {
            $itemInserted = $this->db->table('book_reservation_items_tbl')->insert([
                'reservation_id' => $reservationId,
                'book_id' => (int) $book['book_id'],
                'quantity' => 1,
            ]);

            if (! $itemInserted) {
                $this->db->transRollback();
                return ['ok' => false, 'error' => 'Unable to save reserved books.'];
            }

            $reservedTitles[] = (string) $book['book_title'];
        }

        $historyInserted = $this->db->table('books_transaction_history_tbl')->insert([
            'reservation_id' => $reservationId,
            'action' => 'Reservation submitted (walk-in, recorded by admin).',
            'performed_by' => $performedBy,
        ]);

        if (! $historyInserted || ! $this->db->transStatus()) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Unable to complete reservation.'];
        }

        $this->db->transCommit();

        return ['ok' => true, 'reservation_id' => $reservationId, 'reserved_titles' => $reservedTitles, 'skipped_titles' => $skipped];
    }

    public function getBooksInventory(): array
    {
        $builder = $this->db->table('books_tbl b')
            ->select('b.book_id, b.book_title, b.category, b.grade_level_id, b.price, b.stock, g.grade_name')
            ->join('grade_level_tbl g', 'g.grade_level_id = b.grade_level_id', 'left')
            ->orderBy('b.book_title', 'ASC');

        if ($this->hasBookStatusColumn()) {
            $builder->select('b.status');
        } else {
            $builder->select("'Active' AS status", false);
        }

        return $builder->get()->getResultArray();
    }

    public function getReservationsByStatus(string $status): array
    {
        $builder = $this->db->table('books_reservation_tbl r')
            ->select('r.reservation_id, r.student_id, r.reservation_date, r.status, r.reservation_source')
            ->where('r.status', $status)
            ->orderBy('r.reservation_date', 'DESC')
            ->orderBy('r.reservation_id', 'DESC');

        if ($this->db->tableExists('guardians_tbl')) {
            $builder->select("TRIM(CONCAT(latest_guardian.fname, ' ', latest_guardian.lname)) AS parent_name, latest_guardian.contact_number AS parent_contact", false)
                ->join($this->latestGuardianSubquery(), 'latest_guardian.student_id = r.student_id', 'left', false);
        } else {
            $builder->select("'' AS parent_name, '' AS parent_contact", false);
        }

        if ($this->db->tableExists('students_tbl')) {
            $builder->select("CONCAT(s.first_name, ' ', s.last_name) AS student_name", false)
                ->join('students_tbl s', 's.student_id = r.student_id', 'left');
        } else {
            $builder->select("'' AS student_name", false);
        }

        return $builder->get()->getResultArray();
    }

    public function getTransactionHistory(): array
    {
        return $this->db->table('books_transaction_history_tbl h')
            ->select("h.transaction_id, h.reservation_id, h.action, h.performed_by, h.action_date, u.username AS performed_by_username, r.status AS reservation_status, CONCAT(s.first_name, ' ', s.last_name) AS student_name")
            ->join('books_reservation_tbl r', 'r.reservation_id = h.reservation_id', 'left')
            ->join('students_tbl s', 's.student_id = r.student_id', 'left')
            ->join('users_tbl u', 'u.user_id = h.performed_by', 'left')
            ->orderBy('h.action_date', 'DESC')
            ->orderBy('h.transaction_id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getReservationItemsMap(array $reservationIds): array
    {
        $ids = array_values(array_filter(array_map('intval', $reservationIds), static fn (int $id): bool => $id > 0));
        if (empty($ids)) {
            return [];
        }

        $builder = $this->db->table('book_reservation_items_tbl i')
            ->select('i.reservation_id, i.book_id, i.quantity, b.book_id AS inventory_book_id, b.book_title, b.price, b.stock')
            ->join('books_tbl b', 'b.book_id = i.book_id', 'left')
            ->whereIn('i.reservation_id', $ids)
            ->orderBy('i.item_id', 'ASC');

        if ($this->hasBookStatusColumn()) {
            $builder->select('b.status');
        } else {
            $builder->select("'Active' AS status", false);
        }

        $rows = $builder->get()->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $reservationId = (int) ($row['reservation_id'] ?? 0);
            if ($reservationId <= 0) {
                continue;
            }

            if (! isset($map[$reservationId])) {
                $map[$reservationId] = [];
            }

            $map[$reservationId][] = [
                'book_id' => (int) ($row['book_id'] ?? 0),
                'book_title' => (string) ($row['book_title'] ?? 'Unknown Book'),
                'quantity' => (int) ($row['quantity'] ?? 0),
                'price' => (float) ($row['price'] ?? 0),
                'stock' => (int) ($row['stock'] ?? 0),
                'status' => (string) ($row['status'] ?? 'Active'),
                'book_exists' => ! empty($row['inventory_book_id']),
            ];
        }

        return $map;
    }

    public function createBook(array $payload): bool
    {
        $data = [
            'book_title' => $payload['book_title'],
            'category' => $payload['category'],
            'grade_level_id' => $payload['grade_level_id'],
            'price' => $payload['price'],
            'stock' => $payload['stock'],
        ];

        if ($this->hasBookStatusColumn()) {
            $data['status'] = 'Active';
        }

        return $this->db->table('books_tbl')->insert($data);
    }

    public function updateBook(int $bookId, array $payload): bool
    {
        if ($bookId <= 0) {
            return false;
        }

        return $this->db->table('books_tbl')
            ->where('book_id', $bookId)
            ->update([
                'book_title' => $payload['book_title'],
                'category' => $payload['category'],
                'grade_level_id' => $payload['grade_level_id'],
                'price' => $payload['price'],
                'stock' => $payload['stock'],
            ]);
    }

    public function archiveBook(int $bookId): bool
    {
        if ($bookId <= 0 || ! $this->hasBookStatusColumn()) {
            return false;
        }

        return $this->db->table('books_tbl')
            ->where('book_id', $bookId)
            ->update(['status' => 'Archived']);
    }

    public function supportsBookArchive(): bool
    {
        return $this->hasBookStatusColumn();
    }

    public function getReservationById(int $reservationId): ?array
    {
        $row = $this->db->table('books_reservation_tbl')
            ->select('reservation_id, status')
            ->where('reservation_id', $reservationId)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function updateReservationStatus(int $reservationId, string $nextStatus, ?int $performedBy, string $action): bool
    {
        $this->db->transBegin();

        $updated = $this->db->table('books_reservation_tbl')
            ->where('reservation_id', $reservationId)
            ->update(['status' => $nextStatus]);

        if (! $updated) {
            $this->db->transRollback();
            return false;
        }

        $historyInserted = $this->db->table('books_transaction_history_tbl')->insert([
            'reservation_id' => $reservationId,
            'action' => $action,
            'performed_by' => $performedBy,
        ]);

        if (! $historyInserted || ! $this->db->transStatus()) {
            $this->db->transRollback();
            return false;
        }

        $this->db->transCommit();
        return true;
    }

    /**
     * Admin-triggered: moves a Pending reservation to Ready for Pickup and
     * decrements book stock. Used once admin has verified (via Payments &
     * Billing) that the reservation's fee has been paid at the cashier.
     *
     * @return array{ok: bool, error?: string}
     */
    public function markReadyForPickup(int $reservationId, ?int $performedBy): array
    {
        if ($reservationId <= 0) {
            return ['ok' => false, 'error' => 'Invalid reservation request.'];
        }

        $reservation = $this->getReservationById($reservationId);
        if ($reservation === null) {
            return ['ok' => false, 'error' => 'Reservation not found.'];
        }

        if ((string) ($reservation['status'] ?? '') !== 'Pending') {
            return ['ok' => false, 'error' => 'Reservation status is no longer valid for this action.'];
        }

        $items = $this->db->table('book_reservation_items_tbl')
            ->select('book_id, quantity')
            ->where('reservation_id', $reservationId)
            ->get()
            ->getResultArray();

        if (empty($items)) {
            return ['ok' => false, 'error' => 'Reservation has no book items to release.'];
        }

        $this->db->transBegin();

        foreach ($items as $item) {
            $bookId = (int) ($item['book_id'] ?? 0);
            $qty = (int) ($item['quantity'] ?? 0);
            if ($bookId <= 0 || $qty <= 0) {
                continue;
            }

            $this->db->table('books_tbl')
                ->set('stock', 'GREATEST(stock - ' . $qty . ', 0)', false)
                ->where('book_id', $bookId)
                ->update();
        }

        $statusUpdated = $this->db->table('books_reservation_tbl')
            ->where('reservation_id', $reservationId)
            ->where('status', 'Pending')
            ->update(['status' => 'Ready for Pickup']);

        if (! $statusUpdated || $this->db->affectedRows() < 1) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Reservation status changed while processing.'];
        }

        $historyInserted = $this->db->table('books_transaction_history_tbl')->insert([
            'reservation_id' => $reservationId,
            'action' => 'Payment verified. Ready for pickup.',
            'performed_by' => $performedBy,
        ]);

        if (! $historyInserted || ! $this->db->transStatus()) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Unable to write transaction history.'];
        }

        $this->db->transCommit();

        return ['ok' => true];
    }

    private function hasBookStatusColumn(): bool
    {
        if ($this->bookStatusColumnExists === null) {
            $this->bookStatusColumnExists = $this->db->fieldExists('status', 'books_tbl');
        }

        return $this->bookStatusColumnExists;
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
