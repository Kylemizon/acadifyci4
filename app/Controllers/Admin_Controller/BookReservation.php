<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\Admin_Models\BookReservationModel;

class BookReservation extends BaseController
{
    private BookReservationModel $model;

    public function __construct()
    {
        $this->model = new BookReservationModel();
    }

    public function index()
    {
        $allowedTabs = ['inventory', 'requests', 'approved', 'history'];
        $requestedTab = (string) ($this->request->getGet('tab') ?? 'inventory');
        $activeTab = in_array($requestedTab, $allowedTabs, true) ? $requestedTab : 'inventory';

        $pendingReservations = $this->model->getReservationsByStatus('Pending');
        $approvedReservations = $this->model->getReservationsByStatus('Approved');

        $data = [
            'activeTab' => $activeTab,
            'booksInventory' => $this->model->getBooksInventory(),
            'pendingReservations' => $pendingReservations,
            'approvedReservations' => $approvedReservations,
            'transactionHistory' => $this->model->getTransactionHistory(),
            'gradeLevels' => $this->model->getGradeLevels(),
            'pendingItemsMap' => $this->model->getReservationItemsMap(array_column($pendingReservations, 'reservation_id')),
            'approvedItemsMap' => $this->model->getReservationItemsMap(array_column($approvedReservations, 'reservation_id')),
            'supportsBookArchive' => $this->model->supportsBookArchive(),
        ];

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/Book Reservation/index', $data)
            . view('Admin/Templates/footer');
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

    public function approve(int $reservationId)
    {
        $validation = $this->model->validateReservationItemsForApproval($reservationId);
        if (! (bool) ($validation['ok'] ?? false)) {
            return $this->redirectWithError('requests', (string) ($validation['error'] ?? 'Unable to approve reservation.'));
        }

        return $this->transitionReservationStatus($reservationId, 'Pending', 'Approved', 'Reservation approved.', 'requests');
    }

    public function reject(int $reservationId)
    {
        return $this->transitionReservationStatus($reservationId, 'Pending', 'Rejected', 'Reservation rejected.', 'requests');
    }

    public function release(int $reservationId)
    {
        if ($reservationId <= 0) {
            return $this->redirectWithError('approved', 'Invalid reservation request.');
        }

        $performedBy = session()->get('isLoggedIn') ? (int) (session()->get('user_id') ?? 0) : null;
        if ($performedBy !== null && $performedBy <= 0) {
            $performedBy = null;
        }

        $result = $this->model->releaseReservationWithStockValidation($reservationId, $performedBy);
        if (! (bool) ($result['ok'] ?? false)) {
            return $this->redirectWithError('approved', (string) ($result['error'] ?? 'Unable to release reservation.'));
        }

        return $this->redirectWithSuccess('approved', 'Books released to student.');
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
