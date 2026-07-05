<?php
  $payments = $payments ?? [];
  $formatMoney = $formatMoney ?? static fn ($value): string => number_format((float) $value, 2);
?>
<div class="tab-pane fade" id="studentTabPayments" role="tabpanel">
  <div class="row g-3">
    <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Total Fees</div><div class="profile-stat-value">₱<?= esc($formatMoney($payments['total_fees'] ?? 0)) ?></div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Paid Amount</div><div class="profile-stat-value">₱<?= esc($formatMoney($payments['paid_amount'] ?? 0)) ?></div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Remaining Balance</div><div class="profile-stat-value">₱<?= esc($formatMoney($payments['remaining_balance'] ?? 0)) ?></div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Payment Status</div><div class="profile-stat-value fs-6"><?= esc((string) ($payments['payment_status'] ?? 'Not available')) ?></div></div></div>
  </div>
  <?php if (strtolower((string) ($payments['payment_status'] ?? '')) === 'not available'): ?>
    <div class="alert alert-light border mt-3 mb-0">Billing table is not available yet in the current database schema.</div>
  <?php endif; ?>
</div>
