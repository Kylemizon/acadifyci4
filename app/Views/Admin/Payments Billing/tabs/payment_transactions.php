<?php $recentTransactions = $recentTransactions ?? []; ?>

<div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead>
      <tr>
        <th style="width:40px">#</th>
        <th>Date</th>
        <th>Student</th>
        <th>Reference</th>
        <th class="text-end">Amount</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($recentTransactions as $txIdx => $transaction): ?>
        <tr>
          <td><?= $txIdx + 1 ?></td>
          <td><?= esc((string) ($transaction['payment_date'] ?? 'N/A')) ?></td>
          <td><?= esc(trim(($transaction['first_name'] ?? '') . ' ' . ($transaction['last_name'] ?? ''))) ?></td>
          <td><?= esc((string) ($transaction['reference_no'] ?? 'N/A')) ?></td>
          <td class="text-end">PHP <?= esc(number_format((float) ($transaction['amount'] ?? 0), 2)) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($recentTransactions)): ?>
        <tr><td colspan="5" class="text-center text-muted py-4">No payment transactions found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
