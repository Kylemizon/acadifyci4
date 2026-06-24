<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\Admin_Models\PaymentsBillingModel;

class PaymentsBilling extends BaseController
{
    public function index()
    {
        $allowedTabs = ['billing', 'record', 'transactions', 'history', 'balances'];
        $requestedTab = (string) ($this->request->getGet('tab') ?? 'billing');
        $activeTab = in_array($requestedTab, $allowedTabs, true) ? $requestedTab : 'billing';

        $billingModel = new PaymentsBillingModel();

        $data = [
            'activeTab' => $activeTab,
            'students' => $billingModel->getStudentsForBilling(),
            'billingRows' => $billingModel->getBillingRows(),
            'billingSummary' => $billingModel->getBillingSummaryCounts(),
            'recentTransactions' => $billingModel->getRecentTransactions(),
            'outstandingBalances' => $billingModel->getOutstandingBalances(),
        ];

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/Payments Billing/index', $data)
            . view('Admin/Templates/footer');
    }

    public function storeBilling()
    {
        $rules = [
            'student_id' => 'required|is_natural_no_zero',
            'school_year' => 'required|min_length[4]|max_length[20]',
            'total_fees' => 'required|numeric|greater_than_equal_to[0]',
            'paid_amount' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'payment_status' => 'required|in_list[Unpaid,Partial,Paid]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('admin/payments-billing?tab=billing'))->with('error', $this->validator->listErrors());
        }

        $totalFees = (float) $this->request->getPost('total_fees');
        $paidAmount = (float) ($this->request->getPost('paid_amount') ?? 0);
        $remainingBalance = max($totalFees - $paidAmount, 0);

        $billingModel = new PaymentsBillingModel();

        $saved = $billingModel->createBilling([
            'student_id' => (int) $this->request->getPost('student_id'),
            'school_year' => (string) $this->request->getPost('school_year'),
            'total_fees' => $totalFees,
            'paid_amount' => $paidAmount,
            'remaining_balance' => $remainingBalance,
            'payment_status' => $remainingBalance <= 0 ? 'Paid' : (($paidAmount > 0) ? 'Partial' : 'Unpaid'),
        ]);

        if (! $saved) {
            return redirect()->to(base_url('admin/payments-billing?tab=billing'))->with('error', 'Unable to save billing record.');
        }

        return redirect()->to(base_url('admin/payments-billing?tab=billing'))->with('success', 'Billing record created successfully.');
    }

    public function recordPayment()
    {
        $rules = [
            'billing_id' => 'required|is_natural_no_zero',
            'amount' => 'required|numeric|greater_than[0]',
            'reference_no' => 'required|min_length[3]|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('admin/payments-billing?tab=record'))->with('error', $this->validator->listErrors());
        }

        $billingModel = new PaymentsBillingModel();

        $saved = $billingModel->recordPayment([
            'billing_id' => (int) $this->request->getPost('billing_id'),
            'amount' => (float) $this->request->getPost('amount'),
            'reference_no' => (string) $this->request->getPost('reference_no'),
            'notes' => (string) ($this->request->getPost('notes') ?? ''),
            'recorded_by' => (int) (session()->get('user_id') ?? 0),
        ]);

        if (! $saved) {
            return redirect()->to(base_url('admin/payments-billing?tab=record'))->with('error', 'Unable to record payment.');
        }

        return redirect()->to(base_url('admin/payments-billing?tab=transactions'))->with('success', 'Payment recorded successfully.');
    }
}
