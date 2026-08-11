<?php $outstandingBalances = $outstandingBalances ?? []; ?>

<div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead>
      <tr>
        <th>Student</th>
        <th>School Year</th>
        <th>Balance</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($outstandingBalances as $balance): ?>
        <tr>
          <td><?= esc(trim(($balance['student_no'] ?? '') . ' - ' . ($balance['first_name'] ?? '') . ' ' . ($balance['last_name'] ?? ''))) ?></td>
          <td><?= esc((string) ($balance['school_year'] ?? 'None')) ?></td>
          <td>PHP <?= esc(number_format((float) ($balance['remaining_balance'] ?? 0), 2)) ?></td>
          <td><span class="badge bg-<?= ((string) ($balance['payment_status'] ?? 'Unpaid') === 'Partial') ? 'warning' : 'danger' ?>"><?= esc((string) ($balance['payment_status'] ?? 'Unpaid')) ?></span></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($outstandingBalances)): ?>
        <tr><td colspan="4" class="text-center text-muted py-4">No outstanding balances found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
