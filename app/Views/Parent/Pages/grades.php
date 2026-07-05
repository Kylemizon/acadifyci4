<?php $grades = $datasets['grades'] ?? []; ?>

<div class="card card-soft">
  <div class="card-body">
    <h5 class="mb-3">Grades Monitoring</h5>
    <?php if (! empty($grades)): ?>
      <div class="table-responsive">
        <table class="table table-sm">
          <thead><tr><th>Subject</th><th>Quarter</th><th>Grade</th></tr></thead>
          <tbody>
            <?php foreach ($grades as $row): ?>
              <tr>
                <td><?= esc((string) ($row['subject_name'] ?? '')) ?></td>
                <td><?= esc((string) ($row['quarter'] ?? '')) ?></td>
                <td><?= esc((string) ($row['grade'] ?? '')) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-muted mb-0">No grade records found.</p>
    <?php endif; ?>
  </div>
</div>
