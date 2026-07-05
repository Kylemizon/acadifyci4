<?php $bookReservations = $datasets['bookReservations'] ?? []; ?>

<div class="card card-soft">
  <div class="card-body">
    <h5 class="mb-3">Book Reservation</h5>
    <?php if (! empty($bookReservations)): ?>
      <div class="table-responsive">
        <table class="table table-sm">
          <thead><tr><th>Date</th><th>Student</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($bookReservations as $row): ?>
              <tr>
                <td><?= esc((string) ($row['reservation_date'] ?? '')) ?></td>
                <td><?= esc(trim((string) (($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')))) ?></td>
                <td><?= esc((string) ($row['status'] ?? '')) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-muted mb-0">No book reservations found.</p>
    <?php endif; ?>
  </div>
</div>
