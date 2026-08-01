<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\AcademicCalendarModel;
use App\Models\Admin_Models\BookReservationModel;
use App\Models\Admin_Models\PaymentsBillingModel;

class BookReservation extends BaseController
{
    private BookReservationModel $model;

    public function __construct()
    {
        $this->model = new BookReservationModel();
    }

    public function index()
    {
        $allowedTabs = ['inventory', 'requests', 'walkin', 'history'];
        $requestedTab = (string) ($this->request->getGet('tab') ?? 'inventory');
        $activeTab = in_array($requestedTab, $allowedTabs, true) ? $requestedTab : 'inventory';

        $pendingReservations = $this->model->getReservationsByStatus('Pending');
        $booksInventory = $this->model->getBooksInventory();

        $totalStock = 0;
        $lowStockCount = 0;
        $activeBookCount = 0;
        foreach ($booksInventory as $book) {
            if ((string) ($book['status'] ?? 'Active') === 'Archived') {
                continue;
            }
            $activeBookCount++;
            $stock = (int) ($book['stock'] ?? 0);
            $totalStock += $stock;
            if ($stock <= 5) {
                $lowStockCount++;
            }
        }

        $searchQuery = trim((string) ($this->request->getGet('q') ?? ''));
        $selectedStudentId = (int) ($this->request->getGet('student_id') ?? 0);

        $searchResults = $searchQuery !== '' ? $this->model->searchStudents($searchQuery) : [];
        $selectedStudent = $selectedStudentId > 0 ? $this->model->getStudentInfo($selectedStudentId) : null;
        $studentGradeLevelId = (int) ($selectedStudent['grade_level_id'] ?? 0);

        $data = [
            'activeTab' => $activeTab,
            'booksInventory' => $booksInventory,
            'pendingReservations' => $pendingReservations,
            'transactionHistory' => $this->model->getTransactionHistory(),
            'gradeLevels' => $this->model->getGradeLevels(),
            'pendingItemsMap' => $this->model->getReservationItemsMap(array_column($pendingReservations, 'reservation_id')),
            'supportsBookArchive' => $this->model->supportsBookArchive(),
            'summary' => [
                'activeBooks' => $activeBookCount,
                'totalStock' => $totalStock,
                'lowStock' => $lowStockCount,
                'pendingRequests' => count($pendingReservations),
            ],
            'searchQuery' => $searchQuery,
            'searchResults' => $searchResults,
            'selectedStudent' => $selectedStudent,
            'gradeBooks' => $studentGradeLevelId > 0 ? $this->model->getBooksByGradeLevel($studentGradeLevelId) : [],
            'alreadyReservedBookIds' => $selectedStudentId > 0 ? $this->model->getActiveReservedBookIds($selectedStudentId) : [],
            'hasActiveSchoolYear' => (new AcademicCalendarModel())->hasActiveSchoolYear(),
        ];

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/Book Reservation/index', $data)
            . view('Admin/Templates/footer');
    }

    public function walkInReserve()
    {
        $studentId = (int) ($this->request->getPost('student_id') ?? 0);
        $redirectUrl = base_url('admin/book-reservation?tab=walkin') . ($studentId > 0 ? '&student_id=' . $studentId : '');

        if (! (new AcademicCalendarModel())->hasActiveSchoolYear()) {
            return redirect()->to($redirectUrl)->with('error', 'No active school year — activate one before creating reservations.');
        }

        $bookIds = (array) ($this->request->getPost('book_ids') ?? []);

        $performedBy = session()->get('isLoggedIn') ? (int) (session()->get('user_id') ?? 0) : null;
        if ($performedBy !== null && $performedBy <= 0) {
            $performedBy = null;
        }

        $result = $this->model->createWalkInReservation($studentId, $bookIds, $performedBy);

        if (! ($result['ok'] ?? false)) {
            return redirect()->to($redirectUrl)->with('error', (string) ($result['error'] ?? 'Unable to create reservation.'));
        }

        $reservationId = (int) ($result['reservation_id'] ?? 0);
        if ($reservationId > 0) {
            (new PaymentsBillingModel())->syncReservationBillingItem($studentId, $reservationId);
        }

        $reservedTitles = (array) ($result['reserved_titles'] ?? []);
        $skippedTitles = (array) ($result['skipped_titles'] ?? []);

        $message = 'Reserved: ' . implode(', ', $reservedTitles) . '.';
        if (! empty($skippedTitles)) {
            $message .= ' Skipped (already reserved or out of stock): ' . implode(', ', $skippedTitles) . '.';
        }

        return redirect()->to($redirectUrl)->with('success', $message);
    }

    public function storeBook()
    {
        $payload = $this->buildBookPayload();
        if ($payload === null) {
            return $this->redirectWithError('inventory', 'Please provide valid book details.');
        }

        if (! $this->model->createBook($payload)) {
            return $this->redirectWithError('inventory', 'Unable to add book.');
        }

        return $this->redirectWithSuccess('inventory', 'Book added successfully.');
    }

    public function updateBook(int $bookId)
    {
        $payload = $this->buildBookPayload();
        if ($bookId <= 0 || $payload === null) {
            return $this->redirectWithError('inventory', 'Invalid book update request.');
        }

        if (! $this->model->updateBook($bookId, $payload)) {
            return $this->redirectWithError('inventory', 'Unable to update book.');
        }

        return $this->redirectWithSuccess('inventory', 'Book updated successfully.');
    }

    public function archiveBook(int $bookId)
    {
        if (! $this->model->supportsBookArchive()) {
            return $this->redirectWithError('inventory', 'Archive requires the books status schema update. Please run the latest SQL patch first.');
        }

        if ($bookId <= 0 || ! $this->model->archiveBook($bookId)) {
            return $this->redirectWithError('inventory', 'Unable to archive book.');
        }

        return $this->redirectWithSuccess('inventory', 'Book archived successfully.');
    }

    public function reject(int $reservationId)
    {
        return $this->transitionReservationStatus($reservationId, 'Pending', 'Rejected', 'Reservation rejected.', 'requests');
    }

    private function buildBookPayload(): ?array
    {
        $bookTitle = trim((string) $this->request->getPost('book_title'));
        $category = trim((string) $this->request->getPost('category'));
        $gradeLevelId = (int) ($this->request->getPost('grade_level_id') ?? 0);
        $price = (float) ($this->request->getPost('price') ?? 0);
        $stock = (int) ($this->request->getPost('stock') ?? 0);

        if ($bookTitle === '' || ! in_array($category, ['Major', 'Minor'], true) || $gradeLevelId <= 0 || $price < 0 || $stock < 0) {
            return null;
        }

        return [
            'book_title' => $bookTitle,
            'category' => $category,
            'grade_level_id' => $gradeLevelId,
            'price' => $price,
            'stock' => $stock,
        ];
    }

    private function transitionReservationStatus(int $reservationId, string $fromStatus, string $toStatus, string $action, string $tab)
    {
        if ($reservationId <= 0) {
            return $this->redirectWithError($tab, 'Invalid reservation request.');
        }

        $reservation = $this->model->getReservationById($reservationId);
        if ($reservation === null) {
            return $this->redirectWithError($tab, 'Reservation not found.');
        }

        if ((string) ($reservation['status'] ?? '') !== $fromStatus) {
            return $this->redirectWithError($tab, 'Reservation status is no longer valid for this action.');
        }

        $performedBy = session()->get('isLoggedIn') ? (int) (session()->get('user_id') ?? 0) : null;
        if ($performedBy !== null && $performedBy <= 0) {
            $performedBy = null;
        }

        if (! $this->model->updateReservationStatus($reservationId, $toStatus, $performedBy, $action)) {
            return $this->redirectWithError($tab, 'Unable to process reservation action.');
        }

        return $this->redirectWithSuccess($tab, $action);
    }

    private function redirectWithSuccess(string $tab, string $message)
    {
        return redirect()->to(base_url('admin/book-reservation?tab=' . $tab))->with('success', $message);
    }

    private function redirectWithError(string $tab, string $message)
    {
        return redirect()->to(base_url('admin/book-reservation?tab=' . $tab))->with('error', $message);
    }
}
