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
    private ?bool $reservationParentIdColumnExists = null;

    public function getGradeLevels(): array
    {
        return $this->db->table('grade_level_tbl')
            ->select('grade_level_id, grade_name')
            ->orderBy('grade_level_id', 'ASC')
            ->get()
            ->getResultArray();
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
        $hasParentIdColumn = $this->hasReservationParentIdColumn();

        $builder = $this->db->table('books_reservation_tbl r')
            ->select('r.reservation_id, r.student_id, r.reservation_date, r.status')
            ->where('r.status', $status)
            ->orderBy('r.reservation_date', 'DESC')
            ->orderBy('r.reservation_id', 'DESC');

        if ($hasParentIdColumn) {
            $builder->select('r.parent_id');
        } else {
            $builder->select('NULL AS parent_id', false);
        }

        if ($hasParentIdColumn && $this->db->tableExists('parents_tbl')) {
            $builder->select('p.full_name AS parent_name')
                ->join('parents_tbl p', 'p.parent_id = r.parent_id', 'left');
        } else {
            $builder->select("'' AS parent_name", false);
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
            ->select('i.reservation_id, i.book_id, i.quantity, b.book_id AS inventory_book_id, b.book_title, b.stock')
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

    public function validateReservationItemsForApproval(int $reservationId): array
    {
        if ($reservationId <= 0) {
            return ['ok' => false, 'error' => 'Invalid reservation request.'];
        }

        $items = $this->db->table('book_reservation_items_tbl')
            ->select('book_id, quantity')
            ->where('reservation_id', $reservationId)
            ->get()
            ->getResultArray();

        if (empty($items)) {
            return ['ok' => false, 'error' => 'Cannot approve reservation without reserved items.'];
        }

        foreach ($items as $item) {
            $bookId = (int) ($item['book_id'] ?? 0);
            $qty = (int) ($item['quantity'] ?? 0);

            if ($bookId <= 0 || $qty <= 0) {
                return ['ok' => false, 'error' => 'Reservation contains invalid book quantities.'];
            }

            $bookBuilder = $this->db->table('books_tbl')->select('book_title');
            if ($this->hasBookStatusColumn()) {
                $bookBuilder->select('status');
            }

            $book = $bookBuilder->where('book_id', $bookId)->get()->getRowArray();
            if (! $book) {
                return ['ok' => false, 'error' => 'Cannot approve reservation with missing books in inventory.'];
            }

            if ($this->hasBookStatusColumn() && (string) ($book['status'] ?? 'Active') === 'Archived') {
                return ['ok' => false, 'error' => 'Cannot approve reservation containing archived book: ' . (string) ($book['book_title'] ?? 'Unknown Book') . '.'];
            }
        }

        return ['ok' => true, 'error' => ''];
    }

    public function releaseReservationWithStockValidation(int $reservationId, ?int $performedBy): array
    {
        if ($reservationId <= 0) {
            return ['ok' => false, 'error' => 'Invalid reservation request.'];
        }

        $reservation = $this->getReservationById($reservationId);
        if ($reservation === null) {
            return ['ok' => false, 'error' => 'Reservation not found.'];
        }

        if ((string) ($reservation['status'] ?? '') !== 'Approved') {
            return ['ok' => false, 'error' => 'Only approved reservations can be released.'];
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
                $this->db->transRollback();
                return ['ok' => false, 'error' => 'Reservation contains invalid book quantities.'];
            }

            $bookBuilder = $this->db->table('books_tbl')->select('book_title, stock');
            if ($this->hasBookStatusColumn()) {
                $bookBuilder->select('status');
            }

            $book = $bookBuilder->where('book_id', $bookId)->get()->getRowArray();
            if (! $book) {
                $this->db->transRollback();
                return ['ok' => false, 'error' => 'A reserved book no longer exists in inventory.'];
            }

            $bookTitle = (string) ($book['book_title'] ?? 'Unknown Book');
            if ($this->hasBookStatusColumn() && (string) ($book['status'] ?? 'Active') === 'Archived') {
                $this->db->transRollback();
                return ['ok' => false, 'error' => 'Cannot release archived book: ' . $bookTitle . '.'];
            }

            $stock = (int) ($book['stock'] ?? 0);
            if ($stock < $qty) {
                $this->db->transRollback();
                return ['ok' => false, 'error' => 'Insufficient stock for ' . $bookTitle . '. Required: ' . $qty . ', Available: ' . $stock . '.'];
            }

            $updated = $this->db->table('books_tbl')
                ->set('stock', 'stock - ' . $qty, false)
                ->where('book_id', $bookId)
                ->where('stock >=', $qty)
                ->update();

            if (! $updated || $this->db->affectedRows() < 1) {
                $this->db->transRollback();
                return ['ok' => false, 'error' => 'Stock changed while releasing reservation. Please retry.'];
            }
        }

        $statusUpdated = $this->db->table('books_reservation_tbl')
            ->where('reservation_id', $reservationId)
            ->where('status', 'Approved')
            ->update(['status' => 'Released']);

        if (! $statusUpdated || $this->db->affectedRows() < 1) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Reservation status changed while processing release.'];
        }

        $historyInserted = $this->db->table('books_transaction_history_tbl')->insert([
            'reservation_id' => $reservationId,
            'action' => 'Books released to student.',
            'performed_by' => $performedBy,
        ]);

        if (! $historyInserted || ! $this->db->transStatus()) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Unable to write transaction history.'];
        }

        $this->db->transCommit();
        return ['ok' => true, 'error' => ''];
    }

    private function hasBookStatusColumn(): bool
    {
        if ($this->bookStatusColumnExists === null) {
            $this->bookStatusColumnExists = $this->db->fieldExists('status', 'books_tbl');
        }

        return $this->bookStatusColumnExists;
    }

    private function hasReservationParentIdColumn(): bool
    {
        if ($this->reservationParentIdColumnExists === null) {
            $this->reservationParentIdColumnExists = $this->db->fieldExists('parent_id', 'books_reservation_tbl');
        }

        return $this->reservationParentIdColumnExists;
    }
}
