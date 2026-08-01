<?php

namespace App\Models\Student_Models;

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

    public function getActiveReservationCountForStudent(int $studentId): int
    {
        if ($studentId <= 0) {
            return 0;
        }

        return $this->db->table('books_reservation_tbl')
            ->where('student_id', $studentId)
            ->whereIn('status', ['Pending', 'Approved'])
            ->countAllResults();
    }

    public function getMyReservations(int $studentId, int $limit = 10): array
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
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getGradeLevelSummaries(): array
    {
        $builder = $this->db->table('grade_level_tbl g')
            ->select('g.grade_level_id, g.grade_name, COUNT(b.book_id) AS active_books, COALESCE(SUM(b.stock), 0) AS total_stock')
            ->join('books_tbl b', 'b.grade_level_id = g.grade_level_id' . ($this->hasBookStatusColumn() ? " AND b.status = 'Active'" : ''), 'left')
            ->groupBy('g.grade_level_id, g.grade_name');

        $rows = $builder->get()->getResultArray();

        usort($rows, static function (array $a, array $b): int {
            return self::gradeSortKey((string) ($a['grade_name'] ?? '')) <=> self::gradeSortKey((string) ($b['grade_name'] ?? ''));
        });

        return $rows;
    }

    public function getGradeLevelById(int $gradeLevelId): ?array
    {
        if ($gradeLevelId <= 0) {
            return null;
        }

        $row = $this->db->table('grade_level_tbl')
            ->select('grade_level_id, grade_name')
            ->where('grade_level_id', $gradeLevelId)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function getBooksByGrade(int $gradeLevelId): array
    {
        if ($gradeLevelId <= 0) {
            return [];
        }

        $builder = $this->db->table('books_tbl')
            ->select('book_id, book_title, category, price, stock')
            ->where('grade_level_id', $gradeLevelId)
            ->orderBy('book_title', 'ASC');

        if ($this->hasBookStatusColumn()) {
            $builder->select('status');
        } else {
            $builder->select("'Active' AS status", false);
        }

        return $builder->get()->getResultArray();
    }

    public function getBookById(int $bookId): ?array
    {
        if ($bookId <= 0) {
            return null;
        }

        $builder = $this->db->table('books_tbl')
            ->select('book_id, book_title, grade_level_id, price, stock')
            ->where('book_id', $bookId);

        if ($this->hasBookStatusColumn()) {
            $builder->select('status');
        } else {
            $builder->select("'Active' AS status", false);
        }

        $row = $builder->get()->getRowArray();

        return $row ?: null;
    }

    /**
     * A student may not hold more than one active (Pending/Approved/Ready
     * for Pickup) reservation for the same book at once -- they can still
     * reserve a different book while one is already in progress.
     *
     * @return array{ok: bool, error?: string, reservation_id?: int}
     */
    public function reserveBook(int $studentId, int $bookId, ?int $performedBy = null): array
    {
        if ($studentId <= 0 || $bookId <= 0) {
            return ['ok' => false, 'error' => 'Invalid reservation request.'];
        }

        $book = $this->getBookById($bookId);
        if ($book === null || (string) ($book['status'] ?? 'Active') !== 'Active' || (int) ($book['stock'] ?? 0) <= 0) {
            return ['ok' => false, 'error' => 'This book is no longer available for reservation.'];
        }

        $existing = $this->db->table('books_reservation_tbl br')
            ->select('br.reservation_id')
            ->join('book_reservation_items_tbl i', 'i.reservation_id = br.reservation_id', 'inner')
            ->where('br.student_id', $studentId)
            ->where('i.book_id', $bookId)
            ->whereIn('br.status', ['Pending', 'Approved', 'Ready for Pickup'])
            ->get()
            ->getRowArray();

        if ($existing !== null) {
            return ['ok' => false, 'error' => 'You already have an active reservation for this book. You can reserve a different book instead.'];
        }

        $this->db->transBegin();

        $reservationInserted = $this->db->table('books_reservation_tbl')->insert([
            'student_id' => $studentId,
            'reservation_date' => date('Y-m-d'),
            'status' => 'Pending',
        ]);

        if (! $reservationInserted) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Unable to submit reservation.'];
        }

        $reservationId = (int) $this->db->insertID();

        $itemInserted = $this->db->table('book_reservation_items_tbl')->insert([
            'reservation_id' => $reservationId,
            'book_id' => $bookId,
            'quantity' => 1,
        ]);

        if (! $itemInserted) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Unable to submit reservation.'];
        }

        $historyInserted = $this->db->table('books_transaction_history_tbl')->insert([
            'reservation_id' => $reservationId,
            'action' => 'Reservation submitted.',
            'performed_by' => $performedBy,
        ]);

        if (! $historyInserted || ! $this->db->transStatus()) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Unable to submit reservation.'];
        }

        $this->db->transCommit();
        return ['ok' => true, 'reservation_id' => $reservationId];
    }

    private static function gradeSortKey(string $gradeName): int
    {
        if (stripos($gradeName, 'kinder') !== false) {
            return -1;
        }

        if (preg_match('/(\d+)/', $gradeName, $matches) === 1) {
            return (int) $matches[1];
        }

        return 999;
    }

    private function hasBookStatusColumn(): bool
    {
        if ($this->bookStatusColumnExists === null) {
            $this->bookStatusColumnExists = $this->db->fieldExists('status', 'books_tbl');
        }

        return $this->bookStatusColumnExists;
    }
}
