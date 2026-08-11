<?php
$linkedChildren = $datasets['linkedChildren'] ?? [];
$child  = $datasets['child'] ?? null;
$grades = $datasets['grades'] ?? [];

$gradeValues = array_filter(array_map(
    static fn (array $row): ?float => is_numeric($row['grade'] ?? null) ? (float) $row['grade'] : null,
    $grades
), static fn (?float $value): bool => $value !== null);
$averageGrade = count($gradeValues) > 0 ? array_sum($gradeValues) / count($gradeValues) : null;
$subjectCount = count(array_unique(array_map(
    static fn (array $row): string => (string) ($row['subject_name'] ?? ''),
    $grades
)));

if (! function_exists('parentGradeChipClass')) {
    function parentGradeChipClass($grade): string
    {
        if (! is_numeric($grade)) {
            return 'grd-chip-na';
        }
        $g = (float) $grade;
        if ($g >= 90) return 'grd-chip-excellent';
        if ($g >= 85) return 'grd-chip-good';
        if ($g >= 75) return 'grd-chip-passing';
        return 'grd-chip-failing';
    }
}
?>

<style>
  .grd-chip {
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 700;
    padding: 0.25rem 0.75rem;
    display: inline-flex;
    align-items: center;
  }
  .grd-chip-excellent { background: #dcfce7; color: #15803d; }
  .grd-chip-good { background: #dbeafe; color: #1d4ed8; }
  .grd-chip-passing { background: #fef3c7; color: #92400e; }
  .grd-chip-failing { background: #fee2e2; color: #b91c1c; }
  .grd-chip-na { background: #f1f5f9; color: #64748b; }
  #gradesTable thead th { background: #023047; color: #fff; border-bottom: 0; font-weight: 600; }
  #gradesTable tbody tr:nth-child(even) { background: #f8fbfd; }
  #gradesTable tbody tr:hover { background: #e9f4fa; }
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
  <div class="col-6 col-md-3">
    <div class="card card-soft h-100 text-center">
      <div class="card-body">
        <div class="fw-bold fs-4"><?= $averageGrade !== null ? esc(number_format($averageGrade, 2)) : 'None' ?></div>
        <div class="small text-muted">Average Grade</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-soft h-100 text-center">
      <div class="card-body">
        <div class="fw-bold fs-4"><?= esc((string) $subjectCount) ?></div>
        <div class="small text-muted">Subjects</div>
      </div>
    </div>
  </div>
</div>

<div class="card card-soft">
  <div class="card-body">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
      <h5 class="mb-0"><i class="fas fa-chart-bar text-primary me-2"></i>Grades Monitoring</h5>
      <input type="search" id="gradesSearch" class="form-control" style="max-width: 220px;" placeholder="Search subject...">
    </div>
    <?php if (! empty($grades)): ?>
      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0" id="gradesTable">
          <thead><tr><th>Subject</th><th>Quarter</th><th>Grade</th></tr></thead>
          <tbody>
            <?php foreach ($grades as $row): ?>
              <tr>
                <td class="grd-subject"><?= esc((string) ($row['subject_name'] ?? '')) ?></td>
                <td><?= esc((string) ($row['quarter'] ?? '')) ?></td>
                <td><span class="grd-chip <?= parentGradeChipClass($row['grade'] ?? null) ?>"><?= esc((string) ($row['grade'] ?? 'None')) ?></span></td>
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

<script>
  (function () {
    var searchInput = document.getElementById('gradesSearch');
    if (!searchInput) return;
    searchInput.addEventListener('input', function () {
      var term = this.value.trim().toLowerCase();
      document.querySelectorAll('#gradesTable tbody tr').forEach(function (row) {
        var cell = row.querySelector('.grd-subject');
        if (!cell) return;
        row.style.display = cell.textContent.toLowerCase().indexOf(term) !== -1 ? '' : 'none';
      });
    });
  })();
</script>
