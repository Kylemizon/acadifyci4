<?php
$attendanceSummary = $datasets['attendanceSummary'] ?? [];
$attendanceRows    = $datasets['attendanceRows'] ?? [];
?>

<?php if (! empty($attendanceSummary)): ?>
  <div class="card card-soft mb-3">
    <div class="card-body">
      <h5 class="mb-3">Attendance Summary</h5>
      <div class="row g-2">
        <?php foreach ($attendanceSummary as $label => $total): ?>
          <div class="col-md-3"><strong><?= esc((string) $label) ?>:</strong> <?= esc((string) $total) ?></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
<?php endif; ?>

<div class="card card-soft">
  <div class="card-body">
    <h5 class="mb-3">Attendance Records</h5>
    <?php if (! empty($attendanceRows)): ?>
      <div class="table-responsive">
        <table class="table table-sm">
          <thead><tr><th>Date</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($attendanceRows as $row): ?>
              <tr>
                <td><?= esc((string) ($row['attendance_date'] ?? '')) ?></td>
                <td><?= esc((string) ($row['status'] ?? '')) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-muted mb-0">No attendance records found.</p>
    <?php endif; ?>
  </div>
</div>
