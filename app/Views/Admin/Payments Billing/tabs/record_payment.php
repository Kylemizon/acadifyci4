<?php $billingRows = $billingRows ?? []; ?>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card shadow-none border">
      <div class="card-body">
        <h5 class="fw-semibold mb-3">Record Payment</h5>
        <form action="<?= base_url('admin/payments-billing/record-payment') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Billing Record</label>
            <select name="billing_id" class="form-select" required>
              <option value="">Select billing record</option>
              <?php foreach ($billingRows as $billing): ?>
                <option value="<?= esc((string) ($billing['billing_id'] ?? '')) ?>">
                  <?= esc(trim(($billing['student_no'] ?? '') . ' - ' . ($billing['first_name'] ?? '') . ' ' . ($billing['last_name'] ?? '') . ' | ' . ($billing['school_year'] ?? ''))) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Amount</label>
              <input type="number" name="amount" class="form-control" min="0" step="0.01" placeholder="0.00" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Reference No.</label>
              <input type="text" name="reference_no" class="form-control" placeholder="OR-2026-0001" required>
            </div>
          </div>
          <div class="mt-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="4" placeholder="Payment notes..."></textarea>
          </div>
          <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="reset" class="btn btn-light">Clear</button>
            <button type="submit" class="btn btn-success">Save Payment</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card shadow-none border h-100">
      <div class="card-body">
        <h6 class="fw-semibold mb-3">Fast Notes</h6>
        <ul class="mb-0 ps-3">
          <li class="mb-2">Pick the billing record first, then post the receipt amount.</li>
          <li class="mb-2">The status updates automatically when the remaining balance reaches zero.</li>
          <li class="mb-2">Keep reference numbers unique per receipt.</li>
          <li>Use notes for short cashier remarks only.</li>
        </ul>
      </div>
    </div>
  </div>
</div>
