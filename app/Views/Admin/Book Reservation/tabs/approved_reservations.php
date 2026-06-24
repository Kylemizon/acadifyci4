<?php
$approvedReservations = $approvedReservations ?? [];
$approvedItemsMap = $approvedItemsMap ?? [];
?>

<div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead>
      <tr>
        <th>Reservation #</th>
        <th>Student</th>
        <th>Parent</th>
        <th>Approved At</th>
        <th>Status</th>
        <th class="text-end">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($approvedReservations as $reservation): ?>
        <?php
          $reservationId = (int) ($reservation['reservation_id'] ?? 0);
          $items = $approvedItemsMap[$reservationId] ?? [];
          $itemsJson = htmlspecialchars((string) json_encode($items, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), ENT_QUOTES, 'UTF-8');
        ?>
        <tr>
          <td>#<?= esc((string) $reservationId) ?></td>
          <td><?= esc((string) ($reservation['student_name'] ?? 'N/A')) ?></td>
          <td><?= esc((string) ($reservation['parent_name'] ?? 'N/A')) ?></td>
          <td><?= esc((string) ($reservation['reservation_date'] ?? 'N/A')) ?></td>
          <td><span class="badge bg-success"><?= esc((string) ($reservation['status'] ?? 'Approved')) ?></span></td>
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
                data-status="<?= esc((string) ($reservation['status'] ?? 'Approved'), 'attr') ?>"
                data-items="<?= $itemsJson ?>"
              >
                Details
              </button>
              <form method="post" action="<?= base_url('admin/book-reservation/release/' . $reservationId) ?>" class="d-inline" onsubmit="return confirm('Release books for this reservation?');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-success">Release</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($approvedReservations)): ?>
        <tr><td colspan="6" class="text-center text-muted py-4">No approved reservations.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
