<?php
$pendingReservations = $pendingReservations ?? [];
$pendingItemsMap = $pendingItemsMap ?? [];
?>

<div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead>
      <tr>
        <th>Reservation #</th>
        <th>Student</th>
        <th>Parent</th>
        <th>Date</th>
        <th>Status</th>
        <th class="text-end">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($pendingReservations as $reservation): ?>
        <?php
          $reservationId = (int) ($reservation['reservation_id'] ?? 0);
          $items = $pendingItemsMap[$reservationId] ?? [];
          $itemsJson = htmlspecialchars((string) json_encode($items, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), ENT_QUOTES, 'UTF-8');
          $cannotApproveReason = '';

          if (empty($items)) {
            $cannotApproveReason = 'No reserved items.';
          } else {
            foreach ($items as $item) {
              $bookTitle = (string) ($item['book_title'] ?? 'Unknown Book');
              $bookExists = (bool) ($item['book_exists'] ?? false);
              $itemStatus = (string) ($item['status'] ?? 'Active');
              $qty = (int) ($item['quantity'] ?? 0);
              $bookId = (int) ($item['book_id'] ?? 0);

              if (! $bookExists || $bookId <= 0) {
                $cannotApproveReason = 'Contains missing book in inventory.';
                break;
              }

              if ($qty <= 0) {
                $cannotApproveReason = 'Contains invalid reserved quantity.';
                break;
              }

              if ($itemStatus === 'Archived') {
                $cannotApproveReason = 'Contains archived book: ' . $bookTitle . '.';
                break;
              }
            }
          }
        ?>
        <tr>
          <td>#<?= esc((string) $reservationId) ?></td>
          <td><?= esc((string) ($reservation['student_name'] ?? 'N/A')) ?></td>
          <td><?= esc((string) ($reservation['parent_name'] ?? 'N/A')) ?></td>
          <td><?= esc((string) ($reservation['reservation_date'] ?? 'N/A')) ?></td>
          <td>
            <span class="badge bg-warning text-dark"><?= esc((string) ($reservation['status'] ?? 'Pending')) ?></span>
            <?php if ($cannotApproveReason !== ''): ?>
              <div class="small text-danger mt-1"><?= esc($cannotApproveReason) ?></div>
            <?php endif; ?>
          </td>
          <td class="text-end">
            <div class="d-inline-flex gap-1">
              <button
                type="button"
                class="btn btn-sm btn-outline-primary js-reservation-detail-btn"
                data-bs-toggle="modal"
                data-bs-target="#reservationDetailsModal"
                data-reservation-id="<?= esc((string) $reservationId, 'attr') ?>"
                data-student="<?= esc((string) ($reservation['student_name'] ?? 'N/A'), 'attr') ?>"
                data-parent="<?= esc((string) ($reservation['parent_name'] ?? 'N/A'), 'attr') ?>"
                data-date="<?= esc((string) ($reservation['reservation_date'] ?? 'N/A'), 'attr') ?>"
                data-status="<?= esc((string) ($reservation['status'] ?? 'Pending'), 'attr') ?>"
                data-items="<?= $itemsJson ?>"
              >
                Details
              </button>
              <form method="post" action="<?= base_url('admin/book-reservation/approve/' . $reservationId) ?>" class="d-inline">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-success" <?= $cannotApproveReason !== '' ? 'disabled title="' . esc($cannotApproveReason, 'attr') . '"' : '' ?>>Approve</button>
              </form>
              <form method="post" action="<?= base_url('admin/book-reservation/reject/' . $reservationId) ?>" class="d-inline" onsubmit="return confirm('Reject this reservation request?');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger">Reject</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($pendingReservations)): ?>
        <tr><td colspan="6" class="text-center text-muted py-4">No pending reservations.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
