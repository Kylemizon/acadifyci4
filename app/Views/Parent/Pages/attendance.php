<?php $attendanceRows = $datasets['attendanceRows'] ?? []; ?>

<div class="card card-soft">
  <div class="card-body">
    <h5 class="mb-3">Attendance Monitoring</h5>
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
