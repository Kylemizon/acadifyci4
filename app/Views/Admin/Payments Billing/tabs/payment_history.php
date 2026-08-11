<?php $recentTransactions = $recentTransactions ?? []; $billingSummary = $billingSummary ?? []; ?>

<div class="row g-3">
  <div class="col-lg-4">
    <div class="card shadow-none border h-100">
      <div class="card-body">
        <h5 class="fw-semibold mb-3">History Summary</h5>
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Pending Payments</span><strong><?= esc((string) ($billingSummary['pendingPayments'] ?? 0)) ?></strong></div>
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Paid Transactions</span><strong><?= esc((string) ($billingSummary['paidTransactions'] ?? 0)) ?></strong></div>
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Overdue Payments</span><strong><?= esc((string) ($billingSummary['overduePayments'] ?? 0)) ?></strong></div>
        <div class="alert alert-info mb-0 mt-3">Use this tab as the audit trail for posted payments.</div>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="card shadow-none border h-100">
      <div class="card-body">
        <h5 class="fw-semibold mb-3">Recent Activity</h5>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead>
              <tr>
                <th>Date</th>
                <th>Student</th>
                <th class="text-end">Amount</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentTransactions as $transaction): ?>
                <tr>
                  <td><?= esc(! empty($transaction['payment_date']) ? date('M d, Y', strtotime((string) $transaction['payment_date'])) : 'None') ?></td>
                  <td><?= esc(trim(($transaction['first_name'] ?? '') . ' ' . ($transaction['last_name'] ?? ''))) ?></td>
                  <td class="text-end">PHP <?= esc(number_format((float) ($transaction['amount'] ?? 0), 2)) ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($recentTransactions)): ?>
                <tr><td colspan="3" class="text-center text-muted py-4">No recent payment activity found.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
