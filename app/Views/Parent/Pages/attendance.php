<?php
$linkedChildren = $datasets['linkedChildren'] ?? [];
$child          = $datasets['child'] ?? null;
$attendanceRows = $datasets['attendanceRows'] ?? [];

$summary = ['Present' => 0, 'Absent' => 0, 'Late' => 0, 'Excused' => 0];
foreach ($attendanceRows as $row) {
    $status = (string) ($row['status'] ?? '');
    if (isset($summary[$status])) {
        $summary[$status]++;
    }
}
$total = array_sum($summary);
$rate  = $total > 0 ? (int) round(($summary['Present'] / $total) * 100) : null;
?>

<style>
  .att-stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.5rem;
    font-size: 1.1rem;
  }
  .att-stat-present { background: #dcfce7; color: #15803d; }
  .att-stat-absent { background: #fee2e2; color: #b91c1c; }
  .att-stat-late { background: #fef3c7; color: #92400e; }
  .att-stat-excused { background: #dbeafe; color: #1d4ed8; }
  .att-stat-rate { background: #f3e8ff; color: #7e22ce; }
  .att-stat-card { border-top: 4px solid transparent; }
  .att-stat-card-present { border-top-color: #16a34a; }
  .att-stat-card-absent { border-top-color: #dc2626; }
  .att-stat-card-late { border-top-color: #d97706; }
  .att-stat-card-excused { border-top-color: #2563eb; }
  .att-stat-card-rate { border-top-color: #9333ea; }
  #attTable thead th { background: #023047; color: #fff; border-bottom: 0; font-weight: 600; }
  #attTable tbody tr:hover { background: #f4f9fc; }
</style>

<?php if ($child): ?>
<div class="card card-soft mb-3">
  <div class="card-body py-2 d-flex align-items-center gap-2">
    <span class="text-muted small">Child:</span>
    <span class="fw-semibold"><?= esc(trim(($child['first_name'] ?? '') . ' ' . ($child['last_name'] ?? ''))) ?></span>
    <?php if (!empty($child['grade_name'])): ?>
      <span class="badge bg-primary"><?= esc((string)$child['grade_name']) ?></span>
    <?php endif; ?>
    <?php if (!empty($child['section_name'])): ?>
      <span class="badge bg-secondary"><?= esc((string)$child['section_name']) ?></span>
    <?php endif; ?>
    <?php if (count($linkedChildren) > 1): ?>
      <span class="text-muted small ms-auto"><?= count($linkedChildren) ?> linked children</span>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<div class="row g-3 mb-3">
  <div class="col-6 col-md">
    <div class="card card-soft att-stat-card att-stat-card-rate h-100 text-center">
      <div class="card-body">
        <div class="att-stat-icon att-stat-rate"><i class="fas fa-percentage"></i></div>
        <div class="fw-bold fs-4"><?= $rate !== null ? esc((string) $rate) . '%' : 'None' ?></div>
        <div class="small text-muted">Attendance Rate</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md">
    <div class="card card-soft att-stat-card att-stat-card-present h-100 text-center">
      <div class="card-body">
        <div class="att-stat-icon att-stat-present"><i class="fas fa-check-circle"></i></div>
        <div class="fw-bold fs-4"><?= esc((string) $summary['Present']) ?></div>
        <div class="small text-muted">Present</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md">
    <div class="card card-soft att-stat-card att-stat-card-absent h-100 text-center">
      <div class="card-body">
        <div class="att-stat-icon att-stat-absent"><i class="fas fa-times-circle"></i></div>
        <div class="fw-bold fs-4"><?= esc((string) $summary['Absent']) ?></div>
        <div class="small text-muted">Absent</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md">
    <div class="card card-soft att-stat-card att-stat-card-late h-100 text-center">
      <div class="card-body">
        <div class="att-stat-icon att-stat-late"><i class="fas fa-clock"></i></div>
        <div class="fw-bold fs-4"><?= esc((string) $summary['Late']) ?></div>
        <div class="small text-muted">Late</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md">
    <div class="card card-soft att-stat-card att-stat-card-excused h-100 text-center">
      <div class="card-body">
        <div class="att-stat-icon att-stat-excused"><i class="fas fa-notes-medical"></i></div>
        <div class="fw-bold fs-4"><?= esc((string) $summary['Excused']) ?></div>
        <div class="small text-muted">Excused</div>
      </div>
    </div>
  </div>
</div>

<div class="card card-soft">
  <div class="card-body">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
      <h5 class="mb-0"><i class="fas fa-clipboard-check text-primary me-2"></i>Attendance Records</h5>
      <input type="search" id="attSearch" class="form-control" style="max-width: 220px;" placeholder="Search by date...">
    </div>
    <?php if (! empty($attendanceRows)): ?>
      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0" id="attTable">
          <thead><tr><th>Date</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($attendanceRows as $row): ?>
              <?php
                $status = (string) ($row['status'] ?? '');
                $color  = match ($status) { 'Present' => 'success', 'Absent' => 'danger', 'Late' => 'warning', 'Excused' => 'info', default => 'secondary' };
                $icon   = match ($status) { 'Present' => 'fa-check-circle', 'Absent' => 'fa-times-circle', 'Late' => 'fa-clock', 'Excused' => 'fa-notes-medical', default => 'fa-circle' };
              ?>
              <tr>
                <td class="att-date"><?= esc((string) ($row['attendance_date'] ?? '')) ?></td>
                <td><span class="badge bg-<?= $color ?>"><i class="fas <?= $icon ?> me-1"></i><?= esc($status) ?></span></td>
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

<script>
  (function () {
    var searchInput = document.getElementById('attSearch');
    if (!searchInput) return;
    searchInput.addEventListener('input', function () {
      var term = this.value.trim().toLowerCase();
      document.querySelectorAll('#attTable tbody tr').forEach(function (row) {
        var dateCell = row.querySelector('.att-date');
        if (!dateCell) return;
        row.style.display = dateCell.textContent.toLowerCase().indexOf(term) !== -1 ? '' : 'none';
      });
    });
  })();
</script>
