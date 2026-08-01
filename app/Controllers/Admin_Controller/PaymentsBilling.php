<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\AcademicCalendarModel;
use App\Models\Admin_Models\BookReservationModel;
use App\Models\Admin_Models\PaymentsBillingModel;

class PaymentsBilling extends BaseController
{
    public function index()
    {
        $allowedTabs = ['billing', 'process', 'transactions', 'history', 'balances'];
        $requestedTab = (string) ($this->request->getGet('tab') ?? 'billing');
        $activeTab = in_array($requestedTab, $allowedTabs, true) ? $requestedTab : 'billing';

        $billingModel = new PaymentsBillingModel();

        $searchQuery = trim((string) ($this->request->getGet('q') ?? ''));
        $selectedStudentId = (int) ($this->request->getGet('student_id') ?? 0);

        $searchResults = $searchQuery !== '' ? $billingModel->searchStudents($searchQuery) : [];
        $selectedStudent = $selectedStudentId > 0 ? $billingModel->getStudentInfo($selectedStudentId) : null;

        $billing = null;
        $summary = null;
        $categories = [];
        $assessmentItems = [];
        $reservationRows = [];

        if ($selectedStudent !== null) {
            $billing = $billingModel->getOrCreateBilling($selectedStudentId);
            $billingId = (int) ($billing['billing_id'] ?? 0);
            $summary = $billingModel->getBillingSummary($billing);
            $categories = $billingModel->getCategoryBreakdown($billingId ?: null, $summary['paid_amount']);
            $assessmentItems = $billingModel->getAssessmentItems($billingId ?: null);
            $reservationRows = $billingModel->getReservationFeeRows($selectedStudentId);
        }

        $data = [
            'activeTab' => $activeTab,
            'students' => $billingModel->getStudentsForBilling(),
            'billingRows' => $billingModel->getBillingRows(),
            'billingSummary' => $billingModel->getBillingSummaryCounts(),
            'recentTransactions' => $billingModel->getRecentTransactions(),
            'outstandingBalances' => $billingModel->getOutstandingBalances(),
            'preselectStudentId' => $selectedStudentId,
            'searchQuery' => $searchQuery,
            'searchResults' => $searchResults,
            'selectedStudent' => $selectedStudent,
            'billing' => $summary,
            'categories' => $categories,
            'assessmentItems' => $assessmentItems,
            'reservationRows' => $reservationRows,
            'paymentMethods' => ['Cash', 'GCash'],
            'hasActiveSchoolYear' => (new AcademicCalendarModel())->hasActiveSchoolYear(),
        ];

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/Payments Billing/index', $data)
            . view('Admin/Templates/footer');
    }

    public function storeBilling()
    {
        if (! (new AcademicCalendarModel())->hasActiveSchoolYear()) {
            return redirect()->to(base_url('admin/payments-billing?tab=billing'))->with('error', 'No active school year — activate one before creating billing records.');
        }

        $rules = [
            'student_id' => 'required|is_natural_no_zero',
            'school_year' => 'required|min_length[4]|max_length[20]',
            'fee_category' => 'required|in_list[Miscellaneous,Other]',
            'fee_amount' => 'required|numeric|greater_than_equal_to[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('admin/payments-billing?tab=billing'))->with('error', implode(' ', $this->validator->getErrors()));
        }

        $studentId = (int) $this->request->getPost('student_id');
        $billingModel = new PaymentsBillingModel();

        $result = $billingModel->saveItemizedBilling(
            $studentId,
            (string) $this->request->getPost('school_year'),
            (string) $this->request->getPost('fee_category'),
            (float) $this->request->getPost('fee_amount'),
            trim((string) ($this->request->getPost('remarks') ?? ''))
        );

        if (! ($result['ok'] ?? false)) {
            return redirect()->to(base_url('admin/payments-billing?tab=billing'))->with('error', (string) ($result['error'] ?? 'Unable to save billing record.'));
        }

        return redirect()->to(base_url('admin/payments-billing?tab=billing'))->with('success', 'Billing saved successfully.');
    }

    public function processPayment()
    {
        $studentId = (int) ($this->request->getPost('student_id') ?? 0);
        $redirectUrl = base_url('admin/payments-billing?tab=process') . ($studentId > 0 ? '&student_id=' . $studentId : '');

        $rules = [
            'billing_id' => 'required|is_natural_no_zero',
            'amount' => 'required|numeric|greater_than[0]',
            'payment_method' => 'required|in_list[Cash,GCash]',
            'payment_date' => 'required|valid_date',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to($redirectUrl)->with('error', implode(' ', $this->validator->getErrors()));
        }

        // Payment Date is locked to today on the form -- reject anything else
        // server-side too, so a forged request can't backdate/postdate a payment.
        if ((string) $this->request->getPost('payment_date') !== date('Y-m-d')) {
            return redirect()->to($redirectUrl)->with('error', 'Payment date must be today.');
        }

        $billingModel = new PaymentsBillingModel();

        $itemIds = (array) ($this->request->getPost('item_ids') ?? []);
        $itemIds = array_map('intval', $itemIds);

        $paymentType = (string) ($this->request->getPost('payment_type') ?? 'partial');
        $dueDate = $paymentType === 'partial' ? (string) ($this->request->getPost('due_date') ?? '') : '';

        if ($paymentType === 'partial' && $dueDate === '') {
            return redirect()->to($redirectUrl)->with('error', 'Please set a due date for the remaining balance before proceeding.');
        }

        $result = $billingModel->recordCategorizedPayment(
            (int) $this->request->getPost('billing_id'),
            (float) $this->request->getPost('amount'),
            (string) $this->request->getPost('payment_method'),
            (string) $this->request->getPost('payment_date'),
            (string) ($this->request->getPost('remarks') ?? ''),
            (int) (session()->get('user_id') ?? 0),
            $itemIds,
            $paymentType === 'full',
            $dueDate !== '' ? $dueDate : null
        );

        if (! ($result['ok'] ?? false)) {
            return redirect()->to($redirectUrl)->with('error', (string) ($result['error'] ?? 'Unable to process payment.'));
        }

        $performedBy = (int) (session()->get('user_id') ?? 0);
        $bookReservationModel = new BookReservationModel();
        foreach ((array) ($result['released_reservation_ids'] ?? []) as $reservationId) {
            $bookReservationModel->markReadyForPickup((int) $reservationId, $performedBy > 0 ? $performedBy : null);
        }

        $successMessage = 'Payment recorded successfully.';
        if (($result['overpaid_by'] ?? 0) > 0) {
            $successMessage .= ' Overpayment of PHP ' . number_format((float) $result['overpaid_by'], 2) . ' noted.';
        }

        return redirect()->to($redirectUrl)->with('success', $successMessage);
    }
}
