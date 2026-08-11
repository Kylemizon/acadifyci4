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
        <?php
          $action = (string) ($history['action'] ?? 'None');
          $actionLower = strtolower($action);
          if (str_contains($actionLower, 'reject')) {
            $chipClass = 'book-chip-rejected';
            $icon = 'fa-times';
          } elseif (str_contains($actionLower, 'approve')) {
            $chipClass = 'book-chip-approved';
            $icon = 'fa-check';
          } elseif (str_contains($actionLower, 'release')) {
            $chipClass = 'book-chip-released';
            $icon = 'fa-hand-holding';
          } else {
            $chipClass = 'book-chip-minor';
            $icon = 'fa-history';
          }
        ?>
        <tr>
          <td><?= esc((string) ($history['action_date'] ?? 'None')) ?></td>
          <td>#<?= esc((string) ($history['reservation_id'] ?? 0)) ?></td>
          <td class="fw-semibold"><?= esc((string) ($history['student_name'] ?? 'None')) ?></td>
          <td><span class="book-chip <?= $chipClass ?>"><i class="fas <?= $icon ?>"></i> <?= esc($action) ?></span></td>
          <td><?= esc((string) ($history['performed_by_username'] ?? 'System')) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($transactionHistory)): ?>
        <tr><td colspan="5" class="text-center text-muted py-4">No transaction history found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
