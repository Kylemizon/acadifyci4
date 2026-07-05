<?php
$child      = $datasets['child'] ?? null;
$enrollment = $datasets['enrollment'] ?? null;
?>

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
  </div>
</div>
<?php endif; ?>

<div class="card card-soft">
  <div class="card-body">
    <h5 class="mb-3">Enrollment Status</h5>
    <?php if ($enrollment): ?>
      <div class="row g-3">
        <div class="col-md-3">
          <div class="text-muted small">School Year</div>
          <div class="fw-semibold"><?= esc((string)($enrollment['school_year'] ?? '—')) ?></div>
        </div>
        <div class="col-md-3">
          <div class="text-muted small">Status</div>
          <?php
            $eStatus = (string)($enrollment['enrollment_status'] ?? '');
            $eColor  = match($eStatus) { 'Approved' => 'success', 'Pending' => 'warning', 'Rejected' => 'danger', default => 'secondary' };
          ?>
          <span class="badge bg-<?= $eColor ?>"><?= esc($eStatus ?: '—') ?></span>
        </div>
        <div class="col-md-3">
          <div class="text-muted small">Grade Level</div>
          <div class="fw-semibold"><?= esc((string)($enrollment['grade_name'] ?? '—')) ?></div>
        </div>
        <div class="col-md-3">
          <div class="text-muted small">Section</div>
          <div class="fw-semibold"><?= esc((string)($enrollment['section_name'] ?? '—')) ?></div>
        </div>
        <div class="col-md-3">
          <div class="text-muted small">Date Enrolled</div>
          <div class="fw-semibold"><?= esc((string)($enrollment['enrollment_date'] ?? '—')) ?></div>
        </div>
      </div>
    <?php else: ?>
      <p class="text-muted mb-0">No enrollment record found for this child.</p>
    <?php endif; ?>
  </div>
</div>
