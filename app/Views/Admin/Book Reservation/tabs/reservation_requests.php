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
        <th>Source</th>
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
          $source = (string) ($reservation['reservation_source'] ?? 'Online');
        ?>
        <tr>
          <td>#<?= esc((string) $reservationId) ?></td>
          <td class="fw-semibold"><?= esc((string) ($reservation['student_name'] ?? 'None')) ?></td>
          <td><?= esc((string) ($reservation['parent_name'] ?? 'None')) ?></td>
          <td><?= esc((string) ($reservation['reservation_date'] ?? 'None')) ?></td>
          <td>
            <span class="book-chip <?= $source === 'Walk-in' ? 'book-chip-minor' : 'book-chip-active' ?>"><i class="fas <?= $source === 'Walk-in' ? 'fa-user' : 'fa-globe' ?>"></i> <?= esc($source) ?></span>
          </td>
          <td>
            <span class="book-chip book-chip-pending"><i class="fas fa-hourglass-half"></i> <?= esc((string) ($reservation['status'] ?? 'Pending')) ?></span>
          </td>
          <td class="text-end book-row-actions">
            <div class="d-inline-flex gap-1">
              <button
                type="button"
                class="btn btn-sm btn-outline-primary js-reservation-detail-btn"
                data-bs-toggle="modal"
                data-bs-target="#reservationDetailsModal"
                data-reservation-id="<?= esc((string) $reservationId, 'attr') ?>"
                data-student="<?= esc((string) ($reservation['student_name'] ?? 'None'), 'attr') ?>"
                data-parent="<?= esc((string) ($reservation['parent_name'] ?? 'None'), 'attr') ?>"
                data-parent-contact="<?= esc((string) ($reservation['parent_contact'] ?? ''), 'attr') ?>"
                data-date="<?= esc((string) ($reservation['reservation_date'] ?? 'None'), 'attr') ?>"
                data-status="<?= esc((string) ($reservation['status'] ?? 'Pending'), 'attr') ?>"
                data-source="<?= esc($source, 'attr') ?>"
                data-items="<?= $itemsJson ?>"
                title="View details"
              >
                <i class="fas fa-eye"></i>
              </button>
              <a
                href="<?= base_url('admin/payments-billing?tab=process&student_id=' . (int) ($reservation['student_id'] ?? 0)) ?>"
                class="btn btn-sm btn-outline-success"
                title="Go to payment"
              >
                <i class="fas fa-money-bill"></i>
              </a>
              <form method="post" action="<?= base_url('admin/book-reservation/reject/' . $reservationId) ?>" class="d-inline" onsubmit="return confirm('Reject this reservation request?');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger" title="Reject"><i class="fas fa-times"></i></button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($pendingReservations)): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">No pending reservations.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
