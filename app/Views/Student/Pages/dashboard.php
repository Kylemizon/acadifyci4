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
$reservationCount = (int) ($datasets['reservationCount'] ?? 0);
$subjectCount     = (int) ($datasets['subjectCount'] ?? 0);

$photoPath = (string) ($profile['photo'] ?? '');
$photoFile = $photoPath ? basename($photoPath) : '';
$studentId = (int) ($student['student_id'] ?? 0);
$credentialUploadDir = WRITEPATH . 'uploads/credentials/' . $studentId . '/';

$attendanceTotal = array_sum($attendanceSummary);
$attendancePresent = (int) ($attendanceSummary['Present'] ?? 0);
$attendanceRate = $attendanceTotal > 0 ? (int) round(($attendancePresent / $attendanceTotal) * 100) : null;

$gradeValues = array_filter(array_map(
    static fn (array $row): ?float => is_numeric($row['grade'] ?? null) ? (float) $row['grade'] : null,
    $grades
), static fn (?float $value): bool => $value !== null);
$averageGrade = count($gradeValues) > 0 ? array_sum($gradeValues) / count($gradeValues) : null;
?>

<style>
  .card-soft {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .card-soft:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(2, 48, 71, 0.14);
  }

  .student-dashboard-header {
    background: linear-gradient(135deg, #023047 0%, #156b84 55%, #219ebc 100%);
    border: none;
    box-shadow: 0 14px 32px rgba(2, 48, 71, 0.2);
  }
  .student-dashboard-header h5 { color: #fff; }
  .student-dashboard-header .text-muted { color: rgba(255, 255, 255, 0.78) !important; }
  .student-dashboard-header .small { color: rgba(255, 255, 255, 0.92); }

  .quick-stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.5rem;
    font-size: 1.1rem;
  }
  .quick-stat-attendance { background: #dcfce7; color: #15803d; }
  .quick-stat-subjects { background: #dbeafe; color: #1d4ed8; }
  .quick-stat-average { background: #ffedd5; color: #c2410c; }
  .quick-stat-reservations { background: #f3e8ff; color: #7e22ce; }

  .quick-stat-card {
    border-top: 4px solid transparent;
    border-bottom: 4px solid transparent;
  }
  .quick-stat-card-attendance { border-top-color: #16a34a; border-bottom-color: #16a34a; }
  .quick-stat-card-subjects { border-top-color: #2563eb; border-bottom-color: #2563eb; }
  .quick-stat-card-average { border-top-color: #ea580c; border-bottom-color: #ea580c; }
  .quick-stat-card-reservations { border-top-color: #9333ea; border-bottom-color: #9333ea; }

  .announcement-list-item { padding-top: 0.4rem !important; padding-bottom: 0.4rem !important; }
  .announcement-list-item .small { font-size: 0.76rem; }

  .credentials-table thead th {
    background: #023047;
    color: #fff;
    border-bottom: 0;
    font-weight: 600;
    white-space: nowrap;
  }
  .credentials-table tbody tr:hover { background: #f4f9fc; }

  .cred-btn-view {
    background: #219ebc;
    border-color: #219ebc;
    color: #fff;
  }
  .cred-btn-view:hover,
  .cred-btn-view:focus {
    background: #1a7f97;
    border-color: #1a7f97;
    color: #fff;
  }

  .cred-btn-action {
    background: #023047;
    border-color: #023047;
    color: #fff;
  }
  .cred-btn-action:hover,
  .cred-btn-action:focus {
    background: #01202f;
    border-color: #01202f;
    color: #fff;
  }
</style>

<!-- ── Student Header + Photo Upload ────────────────────────────── -->
<div class="card card-soft student-dashboard-header mb-3">
  <div class="card-body">
    <div class="d-flex align-items-center gap-4 flex-wrap">

      <!-- Photo -->
      <div class="text-center" style="flex-shrink:0;">
        <?php if ($photoFile): ?>
          <img src="<?= esc(site_url('student/photo/' . rawurlencode($photoFile))) ?>"
               alt="Photo" id="photoPreview"
               class="rounded-circle object-fit-cover border border-light"
               style="width:90px;height:90px;">
        <?php else: ?>
          <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold border border-light"
               id="photoPlaceholder"
               style="width:90px;height:90px;font-size:2rem;background:rgba(255,255,255,0.2);">
            <?= esc(strtoupper(substr((string)($student['first_name'] ?? 'S'), 0, 1))) ?>
          </div>
          <img src="" alt="Photo" id="photoPreview"
               class="rounded-circle object-fit-cover border border-light d-none"
               style="width:90px;height:90px;">
        <?php endif; ?>

        <form method="post" action="<?= site_url('student/photo/upload') ?>"
              enctype="multipart/form-data" class="mt-2" id="photoForm">
          <?= csrf_field() ?>
          <input type="file" name="photo" id="photoInput"
                 accept=".jpg,.jpeg,.png,.webp" class="d-none">
          <label for="photoInput" class="btn btn-sm btn-light w-100 fw-semibold">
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
        <div class="text-muted small mb-2">Student No. <?= esc((string)($student['student_no'] ?? 'None')) ?></div>
        <div class="d-flex gap-2 flex-wrap mb-2">
          <?php if (!empty($student['grade_name'])): ?>
            <span class="badge bg-primary"><?= esc((string)$student['grade_name']) ?></span>
          <?php endif; ?>
          <?php if (!empty($student['section_name'])): ?>
            <span class="badge bg-secondary"><?= esc((string)$student['section_name']) ?></span>
          <?php endif; ?>
          <?php if (!empty($student['room_name'])): ?>
            <span class="badge bg-light text-dark border"><i class="fas fa-door-open me-1"></i><?= esc((string)$student['room_name']) ?></span>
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
        <div class="text-center" style="flex-shrink:0;">
          <div class="text-muted small mb-1">Enrollment</div>
          <div class="small text-muted mt-1"><?= esc((string)($enrollment['school_year'] ?? '')) ?></div>
        </div>
      <?php endif; ?>

    </div>
  </div>
</div>

<!-- ── Quick Stats ────────────────────────────────────────────────── -->
<div class="row g-3 mb-3">
  <div class="col-6 col-md-3">
    <div class="card card-soft quick-stat-card quick-stat-card-attendance h-100 text-center">
      <div class="card-body">
        <div class="quick-stat-icon quick-stat-attendance"><i class="fas fa-calendar-check"></i></div>
        <div class="fw-bold fs-4"><?= $attendanceRate !== null ? esc((string) $attendanceRate) . '%' : 'None' ?></div>
        <div class="small text-muted">Attendance</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-soft quick-stat-card quick-stat-card-subjects h-100 text-center">
      <div class="card-body">
        <div class="quick-stat-icon quick-stat-subjects"><i class="fas fa-book"></i></div>
        <div class="fw-bold fs-4"><?= esc((string) $subjectCount) ?></div>
        <div class="small text-muted">Subjects</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-soft quick-stat-card quick-stat-card-average h-100 text-center">
      <div class="card-body">
        <div class="quick-stat-icon quick-stat-average"><i class="fas fa-chart-line"></i></div>
        <div class="fw-bold fs-4"><?= $averageGrade !== null ? esc(number_format($averageGrade, 2)) : 'None' ?></div>
        <div class="small text-muted">Average</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-soft quick-stat-card quick-stat-card-reservations h-100 text-center">
      <div class="card-body">
        <div class="quick-stat-icon quick-stat-reservations"><i class="fas fa-bookmark"></i></div>
        <div class="fw-bold fs-4"><?= esc((string) $reservationCount) ?> <span class="fs-6 fw-normal text-muted">Active</span></div>
        <div class="small text-muted">Reservations</div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-8">
<!-- ── Credentials ────────────────────────────────────────────────── -->
<div class="card card-soft h-100">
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
      <div class="mb-4">
        <p class="small fw-semibold text-muted mb-2"><?= esc($groupLabel) ?></p>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0 credentials-table">
            <thead>
              <tr>
                <th>Document</th>
                <th>Status</th>
                <th>Preview</th>
                <th class="text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $key => $label): ?>
                <?php
                  $submitted = (int)($credentials[$key] ?? 0) === 1;
                  $hasFile   = isset($credentialFiles[$key]);
                  $fileName  = (string) ($credentialFiles[$key] ?? '');
                  $ext       = strtolower((string) pathinfo($fileName, PATHINFO_EXTENSION));
                  $isImage   = in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true);
                  $isPdf     = $ext === 'pdf';
                  $fileUrl   = $hasFile ? site_url('student/credential/file/' . $key) : '';
                  $uploadedOn = '';
                  if ($hasFile) {
                    $fullPath = $credentialUploadDir . $fileName;
                    if (is_file($fullPath)) {
                      $uploadedOn = date('M j, Y', filemtime($fullPath));
                    }
                  }
                ?>
                <tr>
                  <td>
                    <div class="small"><?= esc($label) ?></div>
                    <?php if ($uploadedOn !== ''): ?>
                      <div class="text-muted" style="font-size:0.7rem;">Uploaded <?= esc($uploadedOn) ?></div>
                    <?php endif; ?>
                  </td>
                  <td>
                    <span class="badge <?= $submitted ? 'bg-success' : 'bg-warning text-dark' ?>">
                      <i class="fas <?= $submitted ? 'fa-check-circle' : 'fa-hourglass-half' ?> me-1"></i><?= $submitted ? 'Submitted' : 'Pending' ?>
                    </span>
                  </td>
                  <td>
                    <?php if ($hasFile): ?>
                      <button type="button" class="btn btn-sm cred-btn-view js-cred-view-btn"
                              data-bs-toggle="modal" data-bs-target="#credentialPreviewModal"
                              data-label="<?= esc($label, 'attr') ?>"
                              data-url="<?= esc($fileUrl, 'attr') ?>"
                              data-type="<?= $isImage ? 'image' : ($isPdf ? 'pdf' : 'other') ?>"
                              data-uploaded="<?= esc($uploadedOn, 'attr') ?>">
                        <i class="fas fa-eye me-1"></i>View
                      </button>
                    <?php else: ?>
                      <span class="text-muted">&mdash;</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end">
                    <form method="post" action="<?= site_url('student/credential/upload') ?>"
                          enctype="multipart/form-data" class="d-inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="credential_key" value="<?= esc($key) ?>">
                      <input type="file" name="credential_file"
                             id="cred_<?= esc($key) ?>"
                             class="d-none"
                             accept=".jpg,.jpeg,.png,.webp,.pdf">
                      <label for="cred_<?= esc($key) ?>"
                             class="btn btn-sm cred-btn-action"
                             style="cursor:pointer;">
                        <?= $hasFile ? 'Change' : 'Upload' ?>
                      </label>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
              
            </tbody>
          </table>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
  </div>

  <div class="col-lg-4">
<!-- ── Announcements ──────────────────────────────────────────────── -->
<div class="card card-soft h-100">
  <div class="card-body">
    <h6 class="fw-semibold mb-3"><i class="fas fa-bullhorn text-primary me-2"></i>Latest Announcements</h6>
    <?php if (! empty($announcements)): ?>
      <ul class="list-unstyled mb-0">
        <?php foreach (array_slice($announcements, 0, 5) as $item): ?>
          <li class="announcement-list-item d-flex align-items-start justify-content-between gap-2 border-bottom">
            <span class="small">
              <i class="fas fa-circle text-primary" style="font-size:0.4rem;vertical-align:middle;"></i>
              <?= esc((string) ($item['title'] ?? 'Untitled')) ?>
            </span>
            <span class="text-muted flex-shrink-0" style="font-size:0.72rem;"><?= esc((string) ($item['posted_date'] ?? '')) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="text-muted small mb-0">No announcements yet.</p>
    <?php endif; ?>
    <div class="text-end mt-3">
      <a href="<?= site_url('student/announcements') ?>" class="small fw-semibold text-decoration-none">
        View All <i class="fas fa-arrow-right ms-1"></i>
      </a>
    </div>
  </div>
</div>
  </div>
</div>

<!-- ── Credential Preview Modal ─────────────────────────────────────── -->
<div class="modal fade" id="credentialPreviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="credentialPreviewTitle">Document</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img id="credentialPreviewImage" src="" alt="" class="img-fluid rounded d-none" style="max-height:60vh;">
        <iframe id="credentialPreviewIframe" src="" class="w-100 d-none" style="height:60vh;border:1px solid #e2edf3;border-radius:8px;"></iframe>
        <div id="credentialPreviewUnsupported" class="d-none py-5">
          <i class="fas fa-file-alt fa-4x text-muted mb-2"></i>
          <div class="text-muted">Preview not available for this file type. Use Download to view it.</div>
        </div>
        <div class="text-muted small mt-3" id="credentialPreviewUploaded"></div>
      </div>
      <div class="modal-footer">
        <a href="#" id="credentialPreviewDownload" class="btn btn-primary" download target="_blank" rel="noopener">
          <i class="fas fa-download me-1"></i>Download
        </a>
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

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

document.querySelectorAll('.js-cred-view-btn').forEach(function (button) {
  button.addEventListener('click', function () {
    const label = this.getAttribute('data-label') || 'Document';
    const url = this.getAttribute('data-url') || '';
    const type = this.getAttribute('data-type') || 'other';
    const uploaded = this.getAttribute('data-uploaded') || '';

    document.getElementById('credentialPreviewTitle').textContent = label;
    document.getElementById('credentialPreviewUploaded').textContent = uploaded ? 'Uploaded on ' + uploaded : '';
    document.getElementById('credentialPreviewDownload').href = url;

    const img = document.getElementById('credentialPreviewImage');
    const iframe = document.getElementById('credentialPreviewIframe');
    const unsupported = document.getElementById('credentialPreviewUnsupported');

    img.classList.add('d-none');
    iframe.classList.add('d-none');
    unsupported.classList.add('d-none');
    img.src = '';
    iframe.src = '';

    if (type === 'image') {
      img.src = url;
      img.classList.remove('d-none');
    } else if (type === 'pdf') {
      iframe.src = url;
      iframe.classList.remove('d-none');
    } else {
      unsupported.classList.remove('d-none');
    }
  });
});
</script>
