<?php $students = $students ?? []; $billingRows = $billingRows ?? []; ?>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="card shadow-none border h-100">
      <div class="card-body">
        <h5 class="fw-semibold mb-3">Create Billing</h5>
        <form action="<?= base_url('admin/payments-billing/store-billing') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Student</label>
            <select name="student_id" class="form-select" required>
              <option value="">Select student</option>
              <?php foreach ($students as $student): ?>
                <option value="<?= esc((string) ($student['student_id'] ?? '')) ?>">
                  <?= esc(trim(($student['student_no'] ?? '') . ' - ' . ($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">School Year</label>
            <input type="text" name="school_year" class="form-control" placeholder="2026-2027" required>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Total Fees</label>
              <input type="number" name="total_fees" class="form-control" min="0" step="0.01" placeholder="0.00" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Paid Amount</label>
              <input type="number" name="paid_amount" class="form-control" min="0" step="0.01" placeholder="0.00">
            </div>
          </div>
          <div class="mt-3">
            <label class="form-label">Status</label>
            <select name="payment_status" class="form-select" required>
              <option value="Unpaid">Unpaid</option>
              <option value="Partial">Partial</option>
              <option value="Paid">Paid</option>
            </select>
          </div>
          <div class="d-grid mt-3">
            <button class="btn btn-primary" type="submit">Save Billing</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card shadow-none border h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="fw-semibold mb-0">Billing List</h5>
          <span class="badge bg-primary-subtle text-primary"><?= esc((string) count($billingRows)) ?> records</span>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th style="width:40px">#</th>
                <th>Student</th>
                <th>School Year</th>
                <th>Total</th>
                <th>Paid</th>
                <th>Balance</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($billingRows as $bilIdx => $billing): ?>
                <tr>
                  <td><?= $bilIdx + 1 ?></td>
                  <td><?= esc(trim(($billing['student_no'] ?? '') . ' - ' . ($billing['first_name'] ?? '') . ' ' . ($billing['last_name'] ?? ''))) ?></td>
                  <td><?= esc((string) ($billing['school_year'] ?? 'N/A')) ?></td>
                  <td><?= esc(number_format((float) ($billing['total_fees'] ?? 0), 2)) ?></td>
                  <td><?= esc(number_format((float) ($billing['paid_amount'] ?? 0), 2)) ?></td>
                  <td><?= esc(number_format((float) ($billing['remaining_balance'] ?? 0), 2)) ?></td>
                  <td><span class="badge bg-<?= (($billing['payment_status'] ?? 'Unpaid') === 'Paid') ? 'success' : (((string) ($billing['payment_status'] ?? '') === 'Partial') ? 'warning' : 'danger') ?>"><?= esc((string) ($billing['payment_status'] ?? 'Unpaid')) ?></span></td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($billingRows)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No billing records found.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
