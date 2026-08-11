<?php
  $title = $title ?? 'Student List';
  $subtitle = $subtitle ?? '';
  $students = $students ?? [];
  $gradeLevels = $gradeLevels ?? [];
  $sections = $sections ?? [];
  $filters = $filters ?? ['q' => '', 'grade' => 0, 'section' => 0];
  $studentProfile = $studentProfile ?? null;
  $openViewModal = $openViewModal ?? false;
  $formErrors = session()->getFlashdata('form_errors') ?? [];
  $formMode = (string) (session()->getFlashdata('form_mode') ?? 'create');
  $old = static fn (string $key, string $fallback = ''): string => (string) old($key, $fallback);

  $formAction = base_url('admin/student-management/store');

  $statusClassMap = [
      'Active' => 'bg-success',
      'Graduated' => 'bg-primary',
      'Inactive' => 'bg-secondary',
  ];

  $studentRows = array_map(static function (array $student): array {
    $middle = trim((string) ($student['mid_name'] ?? ''));
    $middleInitial = $middle !== '' ? ' ' . strtoupper(substr($middle, 0, 1)) . '.' : '';
    $student['full_name'] = trim(trim((string) ($student['first_name'] ?? '')) . $middleInitial . ' ' . trim((string) ($student['last_name'] ?? '')));

    $rawPhoto = trim((string) ($student['photo'] ?? ''));
    $student['photo'] = $rawPhoto !== '' ? basename($rawPhoto) : '';

    return $student;
  }, $students);
?>

<div class="container">
  <div class="page-inner">
    <div class="student-mgmt-hero mb-4">
      <div>
        <div class="text-uppercase fw-semibold small text-white-50 mb-2">Admin Student Directory</div>
        <h3 class="fw-bold mb-2 text-white"><?= esc($title) ?></h3>
        <p class="mb-0 text-white-75"><?= esc($subtitle) ?></p>
      </div>
      <div class="student-mgmt-hero-chip">
        <i class="fas fa-user-graduate me-2"></i> Admin has full student record access
      </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if (! empty($formErrors)): ?>
      <div class="alert alert-danger">
        <strong>Please fix the following:</strong>
        <ul class="mb-0 mt-2 ps-3">
          <?php foreach ($formErrors as $error): ?>
            <li><?= esc((string) $error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <style>
      .student-mgmt-hero {
        background: linear-gradient(135deg, #0f172a 0%, #334155 55%, #0891b2 100%);
        color: #fff;
        border-radius: 24px;
        padding: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
      }

      .student-mgmt-hero-chip {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 999px;
        padding: 0.8rem 1rem;
        font-weight: 600;
        white-space: nowrap;
      }

      .student-card {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 10px 24px rgba(2, 48, 71, 0.12);
      }

      .student-photo-box {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        background: #e9ecef;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
      }

      .student-photo-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
      }

      .student-avatar-sm {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e9ecef;
        flex-shrink: 0;
      }

      .student-avatar-sm img {
        width: 100%;
        height: 100%;
        object-fit: cover;
      }

      .student-avatar-sm i {
        color: #adb5bd;
        font-size: 0.95rem;
      }

      .student-name-cell {
        display: flex;
        align-items: center;
        gap: 0.6rem;
      }

      .student-list-table thead th {
        background: #0f172a;
        color: #fff;
        border-bottom: 0;
      }

      .student-modal-label {
        color: #6c757d;
        font-size: 0.85rem;
        margin-bottom: 0.15rem;
      }

      .profile-hero {
        border-radius: 14px;
        background: linear-gradient(135deg, #0b6bcb 0%, #3fa8ff 100%);
        color: #ffffff;
        padding: 1rem;
      }

      .profile-hero-photo {
        width: 92px;
        height: 92px;
        border-radius: 14px;
        border: 2px solid rgba(255, 255, 255, 0.45);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.16);
      }

      .profile-hero-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
      }

      .profile-hero-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 0.5rem 1rem;
      }

      .profile-hero-label {
        display: block;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.82);
      }

      .profile-hero-value {
        font-weight: 600;
      }

      .profile-pill {
        border-radius: 999px;
        padding: 0.2rem 0.6rem;
        font-size: 0.72rem;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
      }

      .profile-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.75rem 1rem;
      }

      .profile-card {
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 0.8rem;
        background: #fbfdff;
      }

      .profile-tabs .nav-link {
        font-weight: 600;
        color: #0b4f8a;
      }

      .profile-tabs .nav-link.active {
        color: #0d6efd;
      }

      .profile-stat-card {
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 0.85rem;
        background: #ffffff;
      }

      .profile-stat-value {
        font-size: 1.25rem;
        font-weight: 700;
      }

      .doc-list {
        list-style: none;
        padding: 0;
        margin: 0;
      }

      .doc-list li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.45rem 0;
        border-bottom: 1px solid #f1f3f5;
      }

      .doc-list li:last-child {
        border-bottom: 0;
      }

      .doc-status-ok {
        color: #198754;
        font-weight: 600;
      }

      .doc-status-missing {
        color: #dc3545;
        font-weight: 600;
      }

      .student-mobile-card {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 8px 22px rgba(2, 48, 71, 0.1);
      }

      @media (min-width: 992px) {
        .student-cards-mobile {
          display: none;
        }
      }

      @media (max-width: 991.98px) {
        .student-table-desktop {
          display: none;
        }

        .profile-hero-meta {
          grid-template-columns: repeat(2, minmax(120px, 1fr));
        }
      }
    </style>

    <div class="card card-round mb-3">
      <div class="card-body">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-3">
          <div>
            <p class="text-muted mb-0">Search by name, grade, and section.</p>
          </div>
        </div>

        <form method="get" action="<?= base_url('admin/student-management') ?>" class="row g-2 mb-3">
          <div class="col-12 col-md-4">
            <input
              type="text"
              class="form-control"
              name="q"
              value="<?= esc((string) ($filters['search'] ?? '')) ?>"
              placeholder="Search name, grade, section"
            />
          </div>
          <div class="col-6 col-md-2">
            <select class="form-select" name="grade" id="gradeFilter">
              <option value="0">All Grades</option>
              <?php foreach ($gradeLevels as $grade): ?>
                <option value="<?= (int) ($grade['grade_level_id'] ?? 0) ?>" <?= ((int) ($filters['grade'] ?? 0) === (int) ($grade['grade_level_id'] ?? 0)) ? 'selected' : '' ?>>
                  <?= esc((string) ($grade['grade_name'] ?? '')) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6 col-md-2">
            <select class="form-select" name="section" id="sectionFilter">
              <option value="0">All Sections</option>
              <?php foreach ($sections as $section): ?>
                <option
                  value="<?= (int) ($section['section_id'] ?? 0) ?>"
                  data-grade-id="<?= (int) ($section['grade_level_id'] ?? 0) ?>"
                  <?= ((int) ($filters['section'] ?? 0) === (int) ($section['section_id'] ?? 0)) ? 'selected' : '' ?>
                >
                  <?= esc((string) ($section['section_name'] ?? '')) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12 col-md-4 d-grid d-md-flex gap-2">
            <button class="btn btn-primary w-100 flex-md-fill" type="submit">Apply</button>
            <a class="btn btn-outline-secondary w-100 flex-md-fill" href="<?= base_url('admin/student-management') ?>">Reset</a>
          </div>
        </form>

        <div class="table-responsive student-table-desktop">
          <table class="table table-hover align-middle student-list-table" id="studentListTable">
            <thead>
              <tr>
                <th style="width:40px">#</th>
                <th>Student ID</th>
                <th>Full Name</th>
                <th>Grade</th>
                <th>Section</th>
                <th>Gender</th>
                <th>Academic Status</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($studentRows)): ?>
                <tr>
                  <td colspan="8" class="text-center text-muted py-4">No student records found.</td>
                </tr>
              <?php endif; ?>

              <?php foreach ($studentRows as $rowIndex => $student): ?>
                <tr>
                  <td><?= $rowIndex + 1 ?></td>
                  <td><?= esc((string) ($student['student_no'] ?? 'None')) ?></td>
                  <td>
                    <div class="student-name-cell">
                      <div class="student-avatar-sm">
                        <?php if (! empty($student['photo'])): ?>
                          <img src="<?= base_url('admin/enrollment/photo/' . rawurlencode((string) $student['photo'])) ?>" alt="" />
                        <?php else: ?>
                          <i class="fas fa-user"></i>
                        <?php endif; ?>
                      </div>
                      <span><?= esc($student['full_name']) ?></span>
                    </div>
                  </td>
                  <td><?= esc((string) ($student['grade_name'] ?? 'None')) ?></td>
                  <td><?= esc((string) ($student['section_name'] ?? 'None')) ?></td>
                  <td><?= esc((string) ($student['gender'] ?? 'None')) ?></td>
                  <td>
                    <?php
                      $currentStatus = (string) ($student['academic_status'] ?? '');
                      $statusOptions = ['', 'Promoted', 'Conditionally Promoted', 'Retained', 'Transferred Out', 'Graduated'];
                      $statusColors = [
                          'Promoted' => 'success',
                          'Conditionally Promoted' => 'info',
                          'Retained' => 'warning',
                          'Transferred Out' => 'danger',
                          'Graduated' => 'secondary',
                      ];
                    ?>
                    <form method="post" action="<?= base_url('admin/student-management/academic-status/' . (int) ($student['student_id'] ?? 0)) ?>" class="d-inline">
                      <?= csrf_field() ?>
                      <select name="academic_status" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width:140px;font-size:0.78rem;">
                        <?php foreach ($statusOptions as $opt): ?>
                          <option value="<?= esc($opt) ?>" <?= $currentStatus === $opt ? 'selected' : '' ?>><?= $opt !== '' ? esc($opt) : '— Not Set —' ?></option>
                        <?php endforeach; ?>
                      </select>
                    </form>
                  </td>
                  <td class="text-end">
                    <a href="<?= base_url('admin/student-management/view/' . (int) ($student['student_id'] ?? 0)) ?>" class="btn btn-sm btn-info text-white">
                      <i class="fas fa-eye me-1"></i>View
                    </a>
                    <?php if (($student['status'] ?? '') !== 'Graduated'): ?>
                      <form action="<?= base_url('admin/student-management/delete/' . (int) ($student['student_id'] ?? 0)) ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this student record?');">
                          <i class="fas fa-trash-alt me-1"></i>Delete
                        </button>
                      </form>
                    <?php else: ?>
                      <a href="<?= base_url('admin/student-management/print/' . (int) ($student['student_id'] ?? 0)) ?>" class="btn btn-sm btn-secondary" target="_blank" rel="noopener">
                        <i class="fas fa-print me-1"></i>Print
                      </a>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div class="student-cards-mobile">
          <div class="row g-3">
            <?php if (empty($studentRows)): ?>
              <div class="col-12">
                <div class="alert alert-light border text-muted mb-0">No student records found.</div>
              </div>
            <?php endif; ?>

            <?php foreach ($studentRows as $student): ?>
              <div class="col-12">
                <div class="card student-mobile-card">
                  <div class="card-body">
                    <div class="d-flex gap-3 align-items-start">
                      <div class="student-photo-box">
                        <?php if (! empty($student['photo'])): ?>
                          <img src="<?= base_url('admin/enrollment/photo/' . rawurlencode((string) $student['photo'])) ?>" alt="Student Photo" />
                        <?php else: ?>
                          <i class="fas fa-user text-muted"></i>
                        <?php endif; ?>
                      </div>
                      <div class="flex-grow-1">
                        <h6 class="mb-1"><?= esc($student['full_name']) ?></h6>
                        <div class="small text-muted mb-2">Grade <?= esc((string) ($student['grade_name'] ?? 'None')) ?> - Section <?= esc((string) ($student['section_name'] ?? 'None')) ?></div>
                        <div class="d-flex flex-wrap gap-2">
                          <a href="<?= base_url('admin/student-management/view/' . (int) ($student['student_id'] ?? 0)) ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-eye me-1"></i>View</a>
                          <?php if (($student['status'] ?? '') !== 'Graduated'): ?>
                            <form action="<?= base_url('admin/student-management/delete/' . (int) ($student['student_id'] ?? 0)) ?>" method="post" class="d-inline">
                              <?= csrf_field() ?>
                              <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this student record?');"><i class="fas fa-trash-alt me-1"></i>Delete</button>
                            </form>
                          <?php else: ?>
                            <a href="<?= base_url('admin/student-management/print/' . (int) ($student['student_id'] ?? 0)) ?>" class="btn btn-sm btn-secondary" target="_blank" rel="noopener"><i class="fas fa-print me-1"></i>Print</a>
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="studentProfileModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Student Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php if ($studentProfile): ?>
          <?php
            $profileMiddle = trim((string) ($studentProfile['mid_name'] ?? ''));
            $profileMiddleInitial = $profileMiddle !== '' ? ' ' . strtoupper(substr($profileMiddle, 0, 1)) . '.' : '';
            $profileName = trim((string) ($studentProfile['first_name'] ?? '')) . $profileMiddleInitial . ' ' . trim((string) ($studentProfile['last_name'] ?? ''));
            $profilePhoto = basename(trim((string) ($studentProfile['photo'] ?? '')));
            $profileStatus = trim((string) ($studentProfile['status'] ?? 'Inactive'));
            $profileBadgeClass = $statusClassMap[$profileStatus] ?? 'bg-secondary';
            $birthDateValue = trim((string) ($studentProfile['birth_date'] ?? ''));
            $birthTimestamp = $birthDateValue !== '' ? strtotime($birthDateValue) : false;
            $ageText = $birthTimestamp ? (string) date_diff(date_create(date('Y-m-d')), date_create(date('Y-m-d', $birthTimestamp)))->y : 'None';
            $attendance = is_array($studentProfile['attendance_summary'] ?? null) ? $studentProfile['attendance_summary'] : [];
            $payments = is_array($studentProfile['payment_summary'] ?? null) ? $studentProfile['payment_summary'] : [];
            $documents = is_array($studentProfile['documents'] ?? null) ? $studentProfile['documents'] : [];
            $subjectGrades = is_array($studentProfile['subject_grade_rows'] ?? null) ? $studentProfile['subject_grade_rows'] : [];
            $formatMoney = static fn ($value): string => number_format((float) $value, 2);

            // Parse parent/guardian full names into components for display
            $fatherFull = trim((string) ($studentProfile['father_name'] ?? ''));
            $motherFull = trim((string) ($studentProfile['mother_name'] ?? ''));
            $guardianFull = trim((string) ($studentProfile['guardian_name'] ?? ''));

            $parseName = static function (string $full): array {
              $full = trim($full);
              if ($full === '') {
                return ['first' => 'None', 'middle' => '', 'last' => 'None'];
              }

              $parts = preg_split('/\s+/', $full);
              $first = $parts[0] ?? 'None';
              $last = $parts[count($parts) - 1] ?? 'None';
              $middle = '';

              if (count($parts) > 2) {
                $middle = implode(' ', array_slice($parts, 1, -1));
              } elseif (count($parts) === 2) {
                $middle = '';
              }

              return ['first' => $first, 'middle' => $middle, 'last' => $last];
            };

            $fatherParts = $parseName($fatherFull);
            $motherParts = $parseName($motherFull);
            $guardianParts = $parseName($guardianFull);
          ?>
          <div class="profile-hero mb-3">
            <div class="d-flex flex-wrap align-items-start gap-3">
              <div class="profile-hero-photo">
                <?php if ($profilePhoto !== ''): ?>
                  <img src="<?= base_url('admin/enrollment/photo/' . rawurlencode($profilePhoto)) ?>" alt="Student Photo" />
                <?php else: ?>
                  <i class="fas fa-user fa-2x text-white-50"></i>
                <?php endif; ?>
              </div>
              <div class="flex-grow-1">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                  <div>
                    <h5 class="mb-1 text-white"><?= esc(trim($profileName)) ?></h5>
                    <div class="small text-white-50">Student identity overview</div>
                  </div>
                  <span class="badge <?= esc($profileBadgeClass) ?> profile-pill"><?= esc($profileStatus) ?></span>
                </div>
                <div class="profile-hero-meta">
                  <div>
                    <span class="profile-hero-label">Student ID / LRN</span>
                    <div class="profile-hero-value"><?= esc((string) ($studentProfile['student_no'] ?? 'None')) ?> / <?= esc((string) ($studentProfile['lrn'] ?? 'None')) ?></div>
                  </div>
                  <div>
                    <span class="profile-hero-label">Age / Date of Birth</span>
                    <div class="profile-hero-value"><?= esc($ageText) ?> / <?= esc($birthDateValue !== '' ? $birthDateValue : 'None') ?></div>
                  </div>
                  <div>
                    <span class="profile-hero-label">Gender</span>
                    <div class="profile-hero-value"><?= esc((string) ($studentProfile['gender'] ?? 'None')) ?></div>
                  </div>
                  <div>
                    <span class="profile-hero-label">Email</span>
                    <div class="profile-hero-value"><?= esc((string) ($studentProfile['account_email'] ?? 'None')) ?></div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <ul class="nav nav-tabs profile-tabs mb-3" id="studentProfileTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#studentTabProfile" type="button" role="tab">Profile</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#studentTabAcademic" type="button" role="tab">Academic</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#studentTabAttendance" type="button" role="tab">Attendance</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#studentTabPayments" type="button" role="tab">Payments</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#studentTabDocuments" type="button" role="tab">Documents</button>
            </li>
          </ul>

          <div class="tab-content">
            <div class="tab-pane fade show active" id="studentTabProfile" role="tabpanel">
              <div class="row g-3">
                <div class="col-lg-6">
                  <div class="profile-card h-100">
                    <h6 class="fw-bold mb-3">Personal Information</h6>
                    <div class="profile-grid">
                      <div><span class="student-modal-label">Address</span><div class="fw-semibold"><?= esc((string) ($studentProfile['address'] ?? 'None')) ?></div></div>
                      <div><span class="student-modal-label">Contact Number</span><div class="fw-semibold"><?= esc((string) ($studentProfile['guardian_contact'] ?? 'None')) ?></div></div>
                      <div><span class="student-modal-label">Email Address</span><div class="fw-semibold"><?= esc((string) ($studentProfile['account_email'] ?? 'None')) ?></div></div>
                      <div><span class="student-modal-label">Birthplace</span><div class="fw-semibold"><?= esc((string) ($studentProfile['birth_place'] ?? 'None')) ?></div></div>
                      <div><span class="student-modal-label">Nationality</span><div class="fw-semibold"><?= esc((string) ($studentProfile['nationality'] ?? 'None')) ?></div></div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="profile-card h-100">
                    <h6 class="fw-bold mb-3">Parent / Guardian Information</h6>
                    <div class="profile-grid">
                      <div>
                        <span class="student-modal-label">Father - First Name</span>
                        <div class="fw-semibold"><?= esc((string) ($fatherParts['first'] ?? 'None')) ?></div>
                      </div>
                      <div>
                        <span class="student-modal-label">Father - Middle Name</span>
                        <div class="fw-semibold"><?= esc((string) ($fatherParts['middle'] ?? '')) ?></div>
                      </div>
                      <div>
                        <span class="student-modal-label">Father - Last Name</span>
                        <div class="fw-semibold"><?= esc((string) ($fatherParts['last'] ?? 'None')) ?></div>
                      </div>

                      <div>
                        <span class="student-modal-label">Mother - First Name</span>
                        <div class="fw-semibold"><?= esc((string) ($motherParts['first'] ?? 'None')) ?></div>
                      </div>
                      <div>
                        <span class="student-modal-label">Mother - Middle Name</span>
                        <div class="fw-semibold"><?= esc((string) ($motherParts['middle'] ?? '')) ?></div>
                      </div>
                      <div>
                        <span class="student-modal-label">Mother - Last Name</span>
                        <div class="fw-semibold"><?= esc((string) ($motherParts['last'] ?? 'None')) ?></div>
                      </div>

                      <div>
                        <span class="student-modal-label">Guardian - First Name</span>
                        <div class="fw-semibold"><?= esc((string) ($guardianParts['first'] ?? 'None')) ?></div>
                      </div>
                      <div>
                        <span class="student-modal-label">Guardian - Middle Name</span>
                        <div class="fw-semibold"><?= esc((string) ($guardianParts['middle'] ?? '')) ?></div>
                      </div>
                      <div>
                        <span class="student-modal-label">Guardian - Last Name</span>
                        <div class="fw-semibold"><?= esc((string) ($guardianParts['last'] ?? 'None')) ?></div>
                      </div>

                      <div>
                        <span class="student-modal-label">Contact Number</span>
                        <div class="fw-semibold"><?= esc((string) ($studentProfile['guardian_contact'] ?? 'None')) ?></div>
                      </div>
                      <div>
                        <span class="student-modal-label">Relationship</span>
                        <div class="fw-semibold"><?= esc((string) ($studentProfile['relationship'] ?? 'None')) ?></div>
                      </div>
                      <div>
                        <span class="student-modal-label">Guardian Role</span>
                        <div class="fw-semibold"><?= esc((string) ($studentProfile['guardian_role'] ?? ($studentProfile['relationship'] ?? 'None'))) ?></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="studentTabAcademic" role="tabpanel">
              <div class="row g-3">
                <div class="col-12">
                  <div class="profile-card">
                    <h6 class="fw-bold mb-3">Academic Information</h6>
                    <div class="profile-grid">
                      <div><span class="student-modal-label">Grade Level</span><div class="fw-semibold"><?= esc((string) ($studentProfile['grade_name'] ?? 'None')) ?></div></div>
                      <div><span class="student-modal-label">Section</span><div class="fw-semibold"><?= esc((string) ($studentProfile['section_name'] ?? 'None')) ?></div></div>
                      <div><span class="student-modal-label">School Year</span><div class="fw-semibold"><?= esc((string) ($studentProfile['school_year'] ?? 'None')) ?></div></div>
                      <div><span class="student-modal-label">Enrollment Date</span><div class="fw-semibold"><?= esc((string) ($studentProfile['enrollment_date'] ?? 'None')) ?></div></div>
                      <div><span class="student-modal-label">Adviser / Class Teacher</span><div class="fw-semibold"><?= esc((string) ($studentProfile['assigned_teacher'] ?? 'None')) ?></div></div>
                    </div>
                  </div>
                </div>
                <div class="col-12">
                  <div class="profile-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                      <h6 class="fw-bold mb-0">Subjects & Grades</h6>
                      <div class="small text-muted">General Average: <strong><?= esc(number_format((float) ($studentProfile['general_average'] ?? 0), 2)) ?></strong></div>
                    </div>
                    <div class="table-responsive">
                      <table class="table table-sm align-middle mb-0">
                        <thead>
                          <tr>
                            <th>Subject Name</th>
                            <th>Teacher</th>
                            <th class="text-center">Grade</th>
                            <th class="text-center">Remarks</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php if (empty($subjectGrades)): ?>
                            <tr>
                              <td colspan="4" class="text-center text-muted py-3">No subject grades available.</td>
                            </tr>
                          <?php else: ?>
                            <?php foreach ($subjectGrades as $subjectGrade): ?>
                              <?php $remarks = (string) ($subjectGrade['remarks'] ?? 'None'); ?>
                              <tr>
                                <td><?= esc((string) ($subjectGrade['subject_name'] ?? 'None')) ?></td>
                                <td><?= esc((string) ($subjectGrade['teacher_name'] ?? 'None')) ?></td>
                                <td class="text-center"><?= esc(number_format((float) ($subjectGrade['grade'] ?? 0), 2)) ?></td>
                                <td class="text-center">
                                  <span class="badge <?= $remarks === 'Passed' ? 'bg-success' : 'bg-danger' ?>"><?= esc($remarks) ?></span>
                                </td>
                              </tr>
                            <?php endforeach; ?>
                          <?php endif; ?>
                        </tbody>
                      </table>
                    </div>
                    <div class="mt-2 small">
                      Honors: <strong><?= esc(trim((string) ($studentProfile['honors'] ?? '')) !== '' ? (string) $studentProfile['honors'] : 'None') ?></strong>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="studentTabAttendance" role="tabpanel">
              <div class="row g-3">
                <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Total Present</div><div class="profile-stat-value"><?= (int) ($attendance['present'] ?? 0) ?></div></div></div>
                <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Total Absent</div><div class="profile-stat-value"><?= (int) ($attendance['absent'] ?? 0) ?></div></div></div>
                <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Late Count</div><div class="profile-stat-value"><?= (int) ($attendance['late'] ?? 0) ?></div></div></div>
                <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Attendance %</div><div class="profile-stat-value"><?= esc(number_format((float) ($attendance['attendance_percentage'] ?? 0), 2)) ?>%</div></div></div>
              </div>
            </div>

            <div class="tab-pane fade" id="studentTabPayments" role="tabpanel">
              <div class="row g-3">
                <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Total Fees</div><div class="profile-stat-value">₱<?= esc($formatMoney($payments['total_fees'] ?? 0)) ?></div></div></div>
                <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Paid Amount</div><div class="profile-stat-value">₱<?= esc($formatMoney($payments['paid_amount'] ?? 0)) ?></div></div></div>
                <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Remaining Balance</div><div class="profile-stat-value">₱<?= esc($formatMoney($payments['remaining_balance'] ?? 0)) ?></div></div></div>
                <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Payment Status</div><div class="profile-stat-value fs-6"><?= esc((string) ($payments['payment_status'] ?? 'None')) ?></div></div></div>
              </div>
              <?php if (strtolower((string) ($payments['payment_status'] ?? '')) === 'not available'): ?>
                <div class="alert alert-light border mt-3 mb-0">Billing table is not available yet in the current database schema.</div>
              <?php endif; ?>
            </div>

            <div class="tab-pane fade" id="studentTabDocuments" role="tabpanel">
              <div class="profile-card">
                <h6 class="fw-bold mb-2">Enrollment Requirements</h6>
                <ul class="doc-list">
                  <li><span>Birth Certificate</span><span class="<?= ! empty($documents['birth_certificate']) ? 'doc-status-ok' : 'doc-status-missing' ?>"><?= ! empty($documents['birth_certificate']) ? '✔' : '❌' ?></span></li>
                  <li><span>Report Card</span><span class="<?= ! empty($documents['report_card']) ? 'doc-status-ok' : 'doc-status-missing' ?>"><?= ! empty($documents['report_card']) ? '✔' : '❌' ?></span></li>
                  <li><span>Good Moral</span><span class="<?= ! empty($documents['good_moral']) ? 'doc-status-ok' : 'doc-status-missing' ?>"><?= ! empty($documents['good_moral']) ? '✔' : '❌' ?></span></li>
                  <li><span>ID Picture</span><span class="<?= ! empty($documents['id_picture']) ? 'doc-status-ok' : 'doc-status-missing' ?>"><?= ! empty($documents['id_picture']) ? '✔' : '❌' ?></span></li>
                </ul>
              </div>
            </div>
          </div>
        <?php else: ?>
          <p class="text-muted mb-0">No student profile selected.</p>
        <?php endif; ?>
      </div>
      <div class="modal-footer">
        <?php if ($studentProfile): ?>
          <button type="button" class="btn btn-outline-primary" disabled title="Student edit workflow is not configured yet.">
            <i class="fas fa-edit me-1"></i>Edit Profile
          </button>
          <?php if (($studentProfile['status'] ?? '') !== 'Graduated'): ?>
            <form action="<?= base_url('admin/student-management/promote/' . (int) ($studentProfile['student_id'] ?? 0)) ?>" method="post" class="d-inline">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-success" onclick="return confirm('Promote this student to the next grade level?');">
                <i class="fas fa-level-up-alt me-1"></i>Promote
              </button>
            </form>
            <form action="<?= base_url('admin/student-management/graduate/' . (int) ($studentProfile['student_id'] ?? 0)) ?>" method="post" class="d-inline">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-primary" onclick="return confirm('Mark this student as Graduated?');">
                <i class="fas fa-user-graduate me-1"></i>Mark as Graduated
              </button>
            </form>
          <?php endif; ?>
          <a href="<?= base_url('admin/student-management/print/' . (int) ($studentProfile['student_id'] ?? 0)) ?>" class="btn btn-secondary" target="_blank" rel="noopener">
            <i class="fas fa-print me-1"></i>Print Report
          </a>
          <form action="<?= base_url('admin/student-management/delete/' . (int) ($studentProfile['student_id'] ?? 0)) ?>" method="post" class="d-inline">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger" onclick="return confirm('Archive/Delete this student record?');">
              <i class="fas fa-archive me-1"></i>Archive/Delete
            </button>
          </form>
        <?php endif; ?>
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="studentFormModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <form action="<?= esc($formAction) ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title">Add Student</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">LRN / Student ID</label>
              <input type="text" name="student_no" class="form-control" required value="<?= esc($old('student_no', '')) ?>" />
            </div>
            <div class="col-md-6">
              <label class="form-label">LRN (Optional)</label>
              <input type="text" name="lrn" class="form-control" value="<?= esc($old('lrn', '')) ?>" />
            </div>
            <div class="col-md-4">
              <label class="form-label">First Name</label>
              <input type="text" name="first_name" class="form-control" required value="<?= esc($old('first_name', '')) ?>" />
            </div>
            <div class="col-md-4">
              <label class="form-label">Middle Name</label>
              <input type="text" name="middle_name" class="form-control" value="<?= esc($old('middle_name', '')) ?>" />
            </div>
            <div class="col-md-4">
              <label class="form-label">Last Name</label>
              <input type="text" name="last_name" class="form-control" required value="<?= esc($old('last_name', '')) ?>" />
            </div>
            <div class="col-md-4">
              <label class="form-label">Gender</label>
              <?php $genderValue = $old('gender', ''); ?>
              <select name="gender" class="form-select" required>
                <option value="">Select</option>
                <option value="Male" <?= $genderValue === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $genderValue === 'Female' ? 'selected' : '' ?>>Female</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Date of Birth</label>
              <input type="date" name="birth_date" class="form-control" required value="<?= esc($old('birth_date', '')) ?>" />
            </div>
            <div class="col-md-4">
              <label class="form-label">Contact Number</label>
              <input type="text" name="contact_number" class="form-control" value="<?= esc($old('contact_number', '')) ?>" />
            </div>
            <div class="col-12">
              <label class="form-label">Address</label>
              <textarea name="address" class="form-control" rows="2" required><?= esc($old('address', '')) ?></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required value="<?= esc($old('email', '')) ?>" />
            </div>
            <div class="col-md-3">
              <label class="form-label">Grade Level</label>
              <?php $gradeValue = (int) $old('grade_level_id', '0'); ?>
              <select name="grade_level_id" id="gradeLevelField" class="form-select" required>
                <option value="">Select</option>
                <?php foreach ($gradeLevels as $grade): ?>
                  <option value="<?= (int) ($grade['grade_level_id'] ?? 0) ?>" <?= $gradeValue === (int) ($grade['grade_level_id'] ?? 0) ? 'selected' : '' ?>>
                    <?= esc((string) ($grade['grade_name'] ?? '')) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Section</label>
              <?php $sectionValue = (int) $old('section_id', '0'); ?>
              <select name="section_id" id="sectionField" class="form-select" required>
                <option value="">Select</option>
                <?php foreach ($sections as $section): ?>
                  <option
                    value="<?= (int) ($section['section_id'] ?? 0) ?>"
                    data-grade-id="<?= (int) ($section['grade_level_id'] ?? 0) ?>"
                    <?= $sectionValue === (int) ($section['section_id'] ?? 0) ? 'selected' : '' ?>
                  >
                    <?= esc((string) ($section['section_name'] ?? '')) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Enrollment Status</label>
              <?php $statusValue = $old('status', 'Active'); ?>
              <select name="status" class="form-select" required>
                <option value="Active" <?= $statusValue === 'Active' ? 'selected' : '' ?>>Active</option>
                <option value="Graduated" <?= $statusValue === 'Graduated' ? 'selected' : '' ?>>Graduated</option>
                <option value="Inactive" <?= $statusValue === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const studentTable = document.getElementById('studentListTable');

    if (studentTable && typeof DataTable !== 'undefined') {
      new DataTable('#studentListTable', {
        pageLength: 10,
        lengthMenu: [10, 25],
        order: [[2, 'asc']],
        language: {
          search: 'Search:',
          searchPlaceholder: 'By name, grade, section',
          lengthMenu: 'Show _MENU_ entries',
        },
        columnDefs: [
          {
            targets: 0,
            orderable: false,
            searchable: false,
            render: function (data, type, row, meta) {
              return type === 'display' ? meta.row + meta.settings._iDisplayStart + 1 : data;
            },
          },
          {
            targets: 7,
            orderable: false,
            searchable: false,
          },
        ],
      });
    }

    const applySectionByGrade = (gradeSelectId, sectionSelectId) => {
      const gradeSelect = document.getElementById(gradeSelectId);
      const sectionSelect = document.getElementById(sectionSelectId);

      if (!gradeSelect || !sectionSelect) {
        return;
      }

      const filterOptions = () => {
        const selectedGrade = gradeSelect.value;
        const hasSpecificGrade = selectedGrade !== '' && selectedGrade !== '0';

        Array.from(sectionSelect.options).forEach((option) => {
          const gradeId = option.getAttribute('data-grade-id');

          if (!gradeId) {
            option.hidden = false;
            return;
          }

          option.hidden = hasSpecificGrade && gradeId !== selectedGrade;

          if (option.hidden && option.selected) {
            sectionSelect.value = sectionSelect.querySelector('option:not([hidden])')?.value || '';
          }
        });
      };

      gradeSelect.addEventListener('change', filterOptions);
      filterOptions();
    };

    applySectionByGrade('gradeFilter', 'sectionFilter');
    applySectionByGrade('gradeLevelField', 'sectionField');

    const shouldOpenCreateModal = <?= json_encode((bool) old('student_no') || ($formMode === 'create' && ! empty($formErrors))) ?>;
    const shouldOpenProfileModal = <?= json_encode($openViewModal) ?>;

    if (shouldOpenCreateModal) {
      const formModal = document.getElementById('studentFormModal');

      if (formModal && typeof bootstrap !== 'undefined') {
        new bootstrap.Modal(formModal).show();
      }
    }

    if (shouldOpenProfileModal) {
      const profileModal = document.getElementById('studentProfileModal');

      if (profileModal && typeof bootstrap !== 'undefined') {
        new bootstrap.Modal(profileModal).show();
      }
    }

  });
</script>