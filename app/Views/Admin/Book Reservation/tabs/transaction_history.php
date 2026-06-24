<?php $transactionHistory = $transactionHistory ?? []; ?>

<div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead>
      <tr>
        <th>Date</th>
        <th>Reservation #</th>
        <th>Student</th>
        <th>Action</th>
        <th>Created By</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($transactionHistory as $history): ?>
        <tr>
          <td><?= esc((string) ($history['action_date'] ?? 'N/A')) ?></td>
          <td>#<?= esc((string) ($history['reservation_id'] ?? 0)) ?></td>
          <td><?= esc((string) ($history['student_name'] ?? 'N/A')) ?></td>
          <td><?= esc((string) ($history['action'] ?? 'N/A')) ?></td>
          <td><?= esc((string) ($history['performed_by_username'] ?? 'System')) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($transactionHistory)): ?>
        <tr><td colspan="5" class="text-center text-muted py-4">No transaction history found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
