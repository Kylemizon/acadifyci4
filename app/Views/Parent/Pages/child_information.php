<?php
$linkedChildren = $datasets['linkedChildren'] ?? [];
$child       = $datasets['child'] ?? null;
$profile     = $datasets['profile'] ?? null;
$credentials = $datasets['credentials'] ?? null;
$guardians   = $datasets['guardians'] ?? [];
$enrollment  = $datasets['enrollment'] ?? null;

$photoPath = (string) ($profile['photo'] ?? '');
$photoFile = $photoPath !== '' ? basename($photoPath) : '';
?>

<style>
  .child-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: #f8fbfd;
    border: 1px solid #e2edf3;
    border-radius: 999px;
    padding: 0.3rem 0.75rem 0.3rem 0.3rem;
    font-size: 0.8rem;
    color: #23495f;
  }
  .child-pill .avatar-circle {
    width: 24px;
    height: 24px;
    font-size: 0.7rem;
  }
  .child-pill.is-primary { border-color: #219ebc; background: #e9f4fa; }
  .avatar-circle {
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: #023047;
    background: #e9f4fa;
    flex-shrink: 0;
  }
</style>

<?php if (! $child && ! $profile): ?>
  <div class="card card-soft"><div class="card-body text-center text-muted py-4">
    <i class="fas fa-user-graduate fa-2x mb-2 d-block"></i>
    No child information available yet. Please contact the registrar to link a student.
  </div></div>
<?php return; endif; ?>

<?php if (count($linkedChildren) > 1): ?>
  <div class="card card-soft mb-3">
    <div class="card-body py-2 d-flex flex-wrap align-items-center gap-2">
      <span class="small text-muted me-1">Linked Children:</span>
      <?php foreach ($linkedChildren as $item): ?>
        <?php $isPrimary = (int) ($item['is_primary'] ?? 0) === 1; ?>
        <span class="child-pill <?= $isPrimary ? 'is-primary' : '' ?>">
          <span class="avatar-circle"><?= esc(strtoupper(substr((string) ($item['first_name'] ?? 'C'), 0, 1))) ?></span>
          <?= esc(trim((string) (($item['first_name'] ?? '') . ' ' . ($item['last_name'] ?? '')))) ?>
          <?php if ($isPrimary): ?><i class="fas fa-star text-warning ms-1" title="Primary"></i><?php endif; ?>
        </span>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>

<!-- ── Child Header ───────────────────────────────────────────────── -->
<div class="card card-soft mb-3">
  <div class="card-body d-flex align-items-center gap-3">
    <?php if ($photoFile !== ''): ?>
      <img src="<?= esc(site_url('student/photo/' . rawurlencode($photoFile))) ?>"
           alt="<?= esc(trim((string) ($child['first_name'] ?? 'Student'))) ?>"
           class="rounded-circle object-fit-cover border"
           style="width:60px;height:60px;flex-shrink:0;">
    <?php else: ?>
      <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold"
           style="width:60px;height:60px;font-size:1.4rem;flex-shrink:0;">
        <?= esc(strtoupper(substr((string)($child['first_name'] ?? 'S'), 0, 1))) ?>
      </div>
    <?php endif; ?>
    <div>
      <h5 class="mb-0 fw-semibold">
        <?= esc(trim(($child['first_name'] ?? '') . ' ' . ($child['mid_name'] ?? '') . ' ' . ($child['last_name'] ?? ''))) ?>
      </h5>
      <div class="text-muted small">Student No. <?= esc((string)($child['student_no'] ?? 'None')) ?></div>
      <div class="d-flex gap-2 mt-1 flex-wrap">
        <?php if (!empty($child['grade_name'])): ?>
          <span class="badge bg-primary"><?= esc((string)$child['grade_name']) ?></span>
        <?php endif; ?>
        <?php if (!empty($child['section_name'])): ?>
          <span class="badge bg-secondary"><?= esc((string)$child['section_name']) ?></span>
        <?php endif; ?>
        <?php
          $statusColor = match((string)($child['status'] ?? '')) {
              'Active'    => 'success',
              'Inactive'  => 'warning',
              'Graduated' => 'info',
              default     => 'secondary',
          };
        ?>
        <span class="badge bg-<?= $statusColor ?>"><?= esc((string)($child['status'] ?? '')) ?></span>
      </div>
    </div>
  </div>
</div>

<!-- ── Personal Information ───────────────────────────────────────── -->
<?php if ($profile): ?>
<div class="card card-soft mb-3">
  <div class="card-body">
    <h6 class="fw-semibold mb-3"><i class="fas fa-id-card text-primary me-2"></i>Personal Information</h6>
    <div class="row g-3">
      <div class="col-md-4">
        <div class="text-muted small">LRN</div>
        <div class="fw-semibold"><?= esc((string)($profile['lrn'] ?? 'None')) ?></div>
      </div>
      <div class="col-md-4">
        <div class="text-muted small">Nickname</div>
        <div><?= esc((string)($profile['nickname'] ?? 'None')) ?></div>
      </div>
      <div class="col-md-4">
        <div class="text-muted small">Student Type</div>
        <div><?= esc((string)($profile['student_type'] ?? 'None')) ?></div>
      </div>
      <div class="col-md-4">
        <div class="text-muted small">Birth Date</div>
        <div><?= esc((string)($profile['birth_date'] ?? 'None')) ?></div>
      </div>
      <div class="col-md-4">
        <div class="text-muted small">Birth Place</div>
        <div><?= esc((string)($profile['birth_place'] ?? 'None')) ?></div>
      </div>
      <div class="col-md-4">
        <div class="text-muted small">Gender</div>
        <div><?= esc((string)($profile['gender'] ?? 'None')) ?></div>
      </div>
      <div class="col-md-4">
        <div class="text-muted small">Religion</div>
        <div><?= esc((string)($profile['religion'] ?? 'None')) ?></div>
      </div>
      <div class="col-md-4">
        <div class="text-muted small">4Ps Member</div>
        <div><?= esc((string)($profile['four_ps_member'] ?? 'None')) ?></div>
      </div>
      <div class="col-md-8">
        <div class="text-muted small">Address</div>
        <div><?= esc((string)($profile['address'] ?? 'None')) ?></div>
      </div>
    </div>
  </div>
</div>

<!-- ── Academic Background ───────────────────────────────────────── -->
<div class="card card-soft mb-3">
  <div class="card-body">
    <h6 class="fw-semibold mb-3"><i class="fas fa-school text-primary me-2"></i>Academic Background</h6>
    <div class="row g-3">
      <div class="col-md-5">
        <div class="text-muted small">Last School Attended</div>
        <div><?= esc((string)($profile['last_school_attended'] ?? 'None')) ?></div>
      </div>
      <div class="col-md-3">
        <div class="text-muted small">Last School Year</div>
        <div><?= esc((string)($profile['last_school_year'] ?? 'None')) ?></div>
      </div>
      <div class="col-md-4">
        <div class="text-muted small">General Average</div>
        <div><?= esc((string)($profile['general_average'] ?? 'None')) ?></div>
      </div>
    </div>
  </div>
</div>

<!-- ── Parent / Guardian ─────────────────────────────────────────── -->
<?php
  $hasParentInfo = !empty($profile['father_name']) || !empty($profile['mother_name']);
?>
<?php if ($hasParentInfo || !empty($guardians)): ?>
<div class="card card-soft mb-3">
  <div class="card-body">
    <h6 class="fw-semibold mb-3"><i class="fas fa-people-roof text-primary me-2"></i>Parent / Guardian</h6>
    <?php if (!empty($guardians)): ?>
      <div class="row g-3 mb-3">
        <?php foreach ($guardians as $g): ?>
          <div class="col-md-4">
            <div class="border rounded p-3 bg-light h-100">
              <div class="fw-semibold text-primary small mb-1"><?= esc((string)($g['guardian_type'] ?? 'Guardian')) ?></div>
              <div class="fw-semibold"><?= esc(trim(($g['fname'] ?? '') . ' ' . ($g['mname'] ?? '') . ' ' . ($g['lname'] ?? ''))) ?></div>
              <?php if (!empty($g['occupation'])): ?><div class="small text-muted"><?= esc((string)$g['occupation']) ?></div><?php endif; ?>
              <?php if (!empty($g['contact_number'])): ?><div class="small"><?= esc((string)$g['contact_number']) ?></div><?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php if ($hasParentInfo): ?>
      <div class="row g-2">
        <?php if (!empty($profile['father_name'])): ?>
          <div class="col-md-4"><div class="text-muted small">Father</div><div><?= esc((string)$profile['father_name']) ?></div>
            <?php if (!empty($profile['father_occupation'])): ?><div class="small text-muted"><?= esc((string)$profile['father_occupation']) ?></div><?php endif; ?>
            <?php if (!empty($profile['father_contact'])): ?><div class="small"><?= esc((string)$profile['father_contact']) ?></div><?php endif; ?>
          </div>
        <?php endif; ?>
        <?php if (!empty($profile['mother_name'])): ?>
          <div class="col-md-4"><div class="text-muted small">Mother</div><div><?= esc((string)$profile['mother_name']) ?></div>
            <?php if (!empty($profile['mother_occupation'])): ?><div class="small text-muted"><?= esc((string)$profile['mother_occupation']) ?></div><?php endif; ?>
            <?php if (!empty($profile['mother_contact'])): ?><div class="small"><?= esc((string)$profile['mother_contact']) ?></div><?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>
<?php endif; ?>

<!-- ── Enrollment ───────────────────────────────────────────────── -->
<?php if ($enrollment): ?>
<div class="card card-soft mb-3">
  <div class="card-body">
    <h6 class="fw-semibold mb-3"><i class="fas fa-file-signature text-primary me-2"></i>Current Enrollment</h6>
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
        ?>
        <span class="badge bg-<?= $eColor ?>"><?= esc($eStatus ?: 'None') ?></span>
      </div>
      <div class="col-md-3">
        <div class="text-muted small">Grade Level</div>
        <div class="fw-semibold"><?= esc((string)($enrollment['grade_name'] ?? 'None')) ?></div>
      </div>
      <div class="col-md-3">
        <div class="text-muted small">Section</div>
        <div class="fw-semibold"><?= esc((string)($enrollment['section_name'] ?? 'None')) ?></div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ── Credentials ───────────────────────────────────────────────── -->
<?php if ($credentials): ?>
<div class="card card-soft">
  <div class="card-body">
    <h6 class="fw-semibold mb-3"><i class="fas fa-folder-open text-primary me-2"></i>Credentials Submitted</h6>
    <?php
      $allCreds = [
        'Credentials Presented' => [
          'birth_certificate'           => 'Birth Certificate (PSA)',
          'municipal_birth_certificate' => 'Municipal Birth Certificate',
          'sf10'  => 'SF10 / School Form 10',
          'sf9'   => 'SF9 / Report Card',
          'diploma' => 'Diploma',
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
        <div class="row g-1">
          <?php foreach ($items as $key => $label): ?>
            <?php $submitted = (int)($credentials[$key] ?? 0) === 1; ?>
            <div class="col-md-6 d-flex align-items-center gap-2 small">
              <i class="fas <?= $submitted ? 'fa-check-circle text-success' : 'fa-times-circle text-secondary' ?>"></i>
              <span class="<?= $submitted ? '' : 'text-muted' ?>"><?= esc($label) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>
