<?php
$student          = $datasets['student'] ?? null;
$enrollment       = $datasets['enrollment'] ?? null;
$profile          = $datasets['profile'] ?? [];
$attendanceSummary = $datasets['attendanceSummary'] ?? [];
$attendanceRows   = $datasets['attendanceRows'] ?? [];
$grades           = $datasets['grades'] ?? [];
$announcements    = $datasets['announcements'] ?? [];
$credentials      = $datasets['credentials'] ?? null;
$credentialFiles  = $datasets['credentialFiles'] ?? [];

$photoPath = (string) ($profile['photo'] ?? '');
$photoFile = $photoPath ? basename($photoPath) : '';
?>

<!-- ── Student Header + Photo Upload ────────────────────────────── -->
<div class="card card-soft mb-3">
  <div class="card-body">
    <div class="d-flex align-items-center gap-4 flex-wrap">

      <!-- Photo -->
      <div class="text-center" style="flex-shrink:0;">
        <?php if ($photoFile): ?>
          <img src="<?= esc(site_url('student/photo/' . rawurlencode($photoFile))) ?>"
               alt="Photo" id="photoPreview"
               class="rounded-circle object-fit-cover border"
               style="width:90px;height:90px;">
        <?php else: ?>
          <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold"
               id="photoPlaceholder"
               style="width:90px;height:90px;font-size:2rem;">
            <?= esc(strtoupper(substr((string)($student['first_name'] ?? 'S'), 0, 1))) ?>
          </div>
          <img src="" alt="Photo" id="photoPreview"
               class="rounded-circle object-fit-cover border d-none"
               style="width:90px;height:90px;">
        <?php endif; ?>

        <form method="post" action="<?= site_url('student/photo/upload') ?>"
              enctype="multipart/form-data" class="mt-2" id="photoForm">
          <?= csrf_field() ?>
          <input type="file" name="photo" id="photoInput"
                 accept=".jpg,.jpeg,.png,.webp" class="d-none">
          <label for="photoInput" class="btn btn-sm btn-outline-secondary w-100">
            <?= $photoFile ? 'Change Photo' : 'Upload Photo' ?>
          </label>
          <button type="submit" id="photoSubmitBtn"
                  class="btn btn-sm btn-primary w-100 mt-1 d-none">Save</button>
        </form>
      </div>

      <!-- Info -->
      <div class="flex-grow-1">
        <h5 class="fw-semibold mb-1">
          <?= esc(trim(($student['first_name'] ?? '') . ' ' . ($student['mid_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?>
        </h5>
        <div class="text-muted small mb-2">Student No. <?= esc((string)($student['student_no'] ?? '—')) ?></div>
        <div class="d-flex gap-2 flex-wrap mb-2">
          <?php if (!empty($student['grade_name'])): ?>
            <span class="badge bg-primary"><?= esc((string)$student['grade_name']) ?></span>
          <?php endif; ?>
          <?php if (!empty($student['section_name'])): ?>
            <span class="badge bg-secondary"><?= esc((string)$student['section_name']) ?></span>
          <?php endif; ?>
          <?php
            $sColor = match((string)($student['status'] ?? '')) {
                'Active' => 'success', 'Inactive' => 'warning', 'Graduated' => 'info', default => 'secondary'
            };
          ?>
          <span class="badge bg-<?= $sColor ?>"><?= esc((string)($student['status'] ?? '')) ?></span>
        </div>
        <?php if (!empty($profile['lrn'])): ?>
          <div class="small"><span class="text-muted">LRN:</span> <?= esc((string)$profile['lrn']) ?></div>
        <?php endif; ?>
        <?php if (!empty($profile['address'])): ?>
          <div class="small"><span class="text-muted">Address:</span> <?= esc((string)$profile['address']) ?></div>
        <?php endif; ?>
      </div>

      <!-- Enrollment pill -->
      <?php if ($enrollment): ?>
        <?php
          $eStatus = (string)($enrollment['enrollment_status'] ?? '');
          $eColor  = match($eStatus) { 'Approved' => 'success', 'Pending' => 'warning', 'Rejected' => 'danger', default => 'secondary' };
        ?>
        <div class="text-center" style="flex-shrink:0;">
          <div class="text-muted small mb-1">Enrollment</div>
          <span class="badge bg-<?= $eColor ?> fs-6 px-3 py-2"><?= esc($eStatus) ?></span>
          <div class="small text-muted mt-1"><?= esc((string)($enrollment['school_year'] ?? '')) ?></div>
        </div>
      <?php endif; ?>

    </div>
  </div>
</div>

<!-- ── Credentials ────────────────────────────────────────────────── -->
<div class="card card-soft mb-3">
  <div class="card-body">
    <h6 class="fw-semibold mb-3">Credentials Submitted</h6>
    <?php
      $allCreds = [
        'Credentials Presented' => [
          'birth_certificate'           => 'Birth Certificate (PSA)',
          'municipal_birth_certificate' => 'Municipal Birth Certificate',
          'sf10'    => 'SF10 / School Form 10',
          'sf9'     => 'SF9 / Report Card',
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
        <p class="small fw-semibold text-muted mb-2"><?= esc($groupLabel) ?></p>
        <div class="row g-2">
          <?php foreach ($items as $key => $label): ?>
            <?php
              $submitted = (int)($credentials[$key] ?? 0) === 1;
              $hasFile   = isset($credentialFiles[$key]);
            ?>
            <div class="col-md-4 col-6">
              <div class="d-flex align-items-start gap-2 small">
                <i class="bi bi-<?= $submitted ? 'check-circle-fill text-success' : 'x-circle text-secondary' ?> mt-1" style="flex-shrink:0;"></i>
                <div class="flex-grow-1">
                  <div class="<?= $submitted ? '' : 'text-muted' ?>"><?= esc($label) ?></div>
                  <div class="d-flex gap-1 mt-1">
                    <?php if ($hasFile): ?>
                      <a href="<?= esc(site_url('student/credential/file/' . $key)) ?>"
                         target="_blank"
                         class="btn btn-sm btn-outline-info py-0 px-2" style="font-size:0.7rem;">View</a>
                    <?php endif; ?>
                    <form method="post" action="<?= site_url('student/credential/upload') ?>"
                          enctype="multipart/form-data" class="d-inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="credential_key" value="<?= esc($key) ?>">
                      <input type="file" name="credential_file"
                             id="cred_<?= esc($key) ?>"
                             class="d-none"
                             accept=".jpg,.jpeg,.png,.webp,.pdf">
                      <label for="cred_<?= esc($key) ?>"
                             class="btn btn-sm btn-outline-secondary py-0 px-2"
                             style="font-size:0.7rem;cursor:pointer;">
                        <?= $hasFile ? 'Replace' : 'Upload' ?>
                      </label>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- ── Attendance Summary ─────────────────────────────────────────── -->
<?php if (! empty($attendanceSummary)): ?>
<div class="card card-soft mb-3">
  <div class="card-body">
    <h6 class="fw-semibold mb-3">Attendance Summary</h6>
    <div class="row g-2 text-center">
      <?php
        $aColors = ['Present' => 'success', 'Absent' => 'danger', 'Late' => 'warning', 'Excused' => 'info'];
      ?>
      <?php foreach ($attendanceSummary as $label => $total): ?>
        <div class="col-6 col-md-3">
          <div class="border rounded p-2">
            <div class="fw-bold fs-4 text-<?= $aColors[$label] ?? 'secondary' ?>"><?= esc((string)$total) ?></div>
            <div class="small text-muted"><?= esc((string)$label) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ── Announcements ──────────────────────────────────────────────── -->
<?php if (! empty($announcements)): ?>
<div class="card card-soft mb-3">
  <div class="card-body">
    <h6 class="fw-semibold mb-3">Announcements</h6>
    <?php foreach ($announcements as $item): ?>
      <div class="mb-3 pb-2 border-bottom">
        <strong><?= esc((string)($item['title'] ?? 'Untitled')) ?></strong>
        <div class="small text-muted"><?= esc((string)($item['posted_date'] ?? '')) ?></div>
        <div class="small mt-1"><?= esc((string)($item['message'] ?? '')) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<script>
// Auto-submit credential upload forms when a file is selected
document.querySelectorAll('[id^="cred_"]').forEach(function (input) {
  input.addEventListener('change', function () {
    if (this.files[0]) this.closest('form').submit();
  });
});

document.getElementById('photoInput').addEventListener('change', function () {
  const file = this.files[0];
  if (!file) return;

  const preview = document.getElementById('photoPreview');
  const placeholder = document.getElementById('photoPlaceholder');
  const submitBtn = document.getElementById('photoSubmitBtn');

  const reader = new FileReader();
  reader.onload = function (e) {
    preview.src = e.target.result;
    preview.classList.remove('d-none');
    if (placeholder) placeholder.classList.add('d-none');
    submitBtn.classList.remove('d-none');
  };
  reader.readAsDataURL(file);
});
</script>
