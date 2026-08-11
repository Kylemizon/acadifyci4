<?php
$linkedChildren = $datasets['linkedChildren'] ?? [];
$child       = $datasets['child'] ?? null;
$enrollment  = $datasets['enrollment'] ?? null;
$profile     = $datasets['profile'] ?? null;
$credentials = $datasets['credentials'] ?? null;
?>

<?php if (count($linkedChildren) > 1): ?>
  <div class="card card-soft mb-3">
    <div class="card-body py-2 d-flex flex-wrap align-items-center gap-2">
      <span class="small text-muted me-1">Linked Children:</span>
      <?php foreach ($linkedChildren as $item): ?>
        <span class="badge text-bg-light border">
          <?= esc(trim((string) (($item['first_name'] ?? '') . ' ' . ($item['last_name'] ?? '')))) ?>
          <?php if ((int) ($item['is_primary'] ?? 0) === 1): ?> <i class="fas fa-star text-warning"></i><?php endif; ?>
        </span>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>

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

<div class="card card-soft mb-3">
  <div class="card-body">
    <h5 class="mb-3"><i class="fas fa-file-signature text-primary me-2"></i>Enrollment Status</h5>
    <?php if ($enrollment): ?>
      <div class="row g-3">
        <div class="col-md-3">
          <div class="text-muted small">School Year</div>
          <div class="fw-semibold"><?= esc((string)($enrollment['school_year'] ?? 'None')) ?></div>
        </div>
        <div class="col-md-3">
          <div class="text-muted small">Status</div>
          <?php
            $eStatus = (string)($enrollment['enrollment_status'] ?? '');
            $eColor  = match($eStatus) { 'Approved' => 'success', 'Pending' => 'warning', 'Rejected' => 'danger', default => 'secondary' };
            $eIcon   = match($eStatus) { 'Approved' => 'fa-check-circle', 'Pending' => 'fa-hourglass-half', 'Rejected' => 'fa-times-circle', default => 'fa-circle-question' };
          ?>
          <span class="badge bg-<?= $eColor ?>"><i class="fas <?= $eIcon ?> me-1"></i><?= esc($eStatus ?: 'None') ?></span>
        </div>
        <div class="col-md-3">
          <div class="text-muted small">Grade Level</div>
          <div class="fw-semibold"><?= esc((string)($enrollment['grade_name'] ?? 'None')) ?></div>
        </div>
        <div class="col-md-3">
          <div class="text-muted small">Section</div>
          <div class="fw-semibold"><?= esc((string)($enrollment['section_name'] ?? 'None')) ?></div>
        </div>
        <div class="col-md-3">
          <div class="text-muted small">Date Enrolled</div>
          <div class="fw-semibold"><?= esc((string)($enrollment['enrollment_date'] ?? 'None')) ?></div>
        </div>
      </div>
    <?php else: ?>
      <p class="text-muted mb-0">No enrollment record found for this child.</p>
    <?php endif; ?>
  </div>
</div>

<?php if ($profile): ?>
<div class="card card-soft mb-3">
  <div class="card-body">
    <h6 class="fw-semibold mb-3"><i class="fas fa-school text-primary me-2"></i>Academic Background</h6>
    <div class="row g-2">
      <div class="col-md-4">
        <div class="text-muted small">LRN</div>
        <div><?= esc((string) ($profile['lrn'] ?? 'None')) ?></div>
      </div>
      <div class="col-md-4">
        <div class="text-muted small">Last School Attended</div>
        <div><?= esc((string) ($profile['last_school_attended'] ?? 'None')) ?></div>
      </div>
      <div class="col-md-4">
        <div class="text-muted small">General Average</div>
        <div><?= esc((string) ($profile['general_average'] ?? 'None')) ?></div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if ($credentials): ?>
<div class="card card-soft">
  <div class="card-body">
    <h6 class="fw-semibold mb-3"><i class="fas fa-folder-open text-primary me-2"></i>Credentials Checklist</h6>
    <?php
      $allCreds = [
        'Credentials Presented' => [
          'birth_certificate'           => 'Birth Certificate (PSA)',
          'municipal_birth_certificate' => 'Municipal Birth Certificate',
          'sf10'                        => 'SF10 / School Form 10',
          'sf9'                         => 'SF9 / Report Card',
          'diploma'                     => 'Diploma',
        ],
        'Transfer Credentials' => [
          'good_moral' => 'Good Moral Certificate',
          'form_138'   => 'Form 138',
        ],
        'For Incoming Grade 1' => [
          'for_grade1_ecd'               => 'ECD Checklist',
          'for_grade1_sf9'               => 'SF9 / Kindergarten Report Card',
          'for_grade1_sf10'              => 'SF10 / Kindergarten School Form',
          'for_grade1_diploma'           => 'Kindergarten Diploma',
          'for_grade1_birth_certificate' => 'Birth Certificate (for Grade 1)',
        ],
      ];
    ?>
    <?php foreach ($allCreds as $groupLabel => $items): ?>
      <div class="mb-3">
        <div class="text-muted small fw-semibold mb-2"><?= esc($groupLabel) ?></div>
        <div class="row g-2">
          <?php foreach ($items as $key => $label): ?>
            <?php $submitted = (int) ($credentials[$key] ?? 0) === 1; ?>
            <div class="col-md-6 col-12 d-flex align-items-center gap-2">
              <i class="fas <?= $submitted ? 'fa-check-circle text-success' : 'fa-times-circle text-secondary' ?>"></i>
              <span class="small <?= $submitted ? '' : 'text-muted' ?>"><?= esc($label) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>
