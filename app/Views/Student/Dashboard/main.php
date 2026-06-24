<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Acadify - Student Menu</title>
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/bootstrap.min.css" />
    <style>
      body {
        margin: 0;
        font-family: "Public Sans", sans-serif;
        background: #f4f9fc;
      }

      .layout {
        min-height: 100vh;
        display: grid;
        grid-template-columns: 260px 1fr;
      }

      .sidebar {
        background: linear-gradient(180deg, #023047 0%, #156b84 100%);
        color: #fff;
        padding: 1.25rem;
      }

      .brand {
        font-weight: 700;
        font-size: 1.2rem;
        margin-bottom: 1.2rem;
      }

      .menu-link {
        display: block;
        color: #e9f7fc;
        text-decoration: none;
        padding: 0.6rem 0.75rem;
        border-radius: 8px;
        margin-bottom: 0.35rem;
      }

      .menu-link:hover,
      .menu-link.active {
        background: rgba(255, 255, 255, 0.18);
        color: #fff;
      }

      .content {
        padding: 1.5rem;
      }

      .student-header {
        background: #ffffff;
        border: 1px solid #e2edf3;
        border-radius: 12px;
        padding: 0.85rem 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
      }

      .student-brand {
        display: flex;
        align-items: center;
        gap: 0.75rem;
      }

      .student-brand img {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid #d5e7f2;
      }

      .student-brand-title {
        font-weight: 700;
        color: #023047;
        margin: 0;
        line-height: 1.1;
      }

      .student-brand-sub {
        font-size: 0.8rem;
        color: #5f7d90;
        margin: 0;
      }

      .student-profile {
        display: flex;
        align-items: center;
        gap: 0.65rem;
      }

      .student-profile img {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #8ac3da;
      }

      .student-profile-name {
        margin: 0;
        font-weight: 600;
        color: #24495f;
      }

      .student-profile-role {
        margin: 0;
        font-size: 0.78rem;
        color: #6f8d9f;
      }

      .card-soft {
        border: 1px solid #e2edf3;
        border-radius: 12px;
      }

      .readonly-form .form-control[readonly],
      .readonly-form .form-select:disabled {
        background: #f8fbfd;
      }

      @media (max-width: 900px) {
        .layout {
          grid-template-columns: 1fr;
        }

        .student-header {
          flex-direction: column;
          align-items: flex-start;
        }
      }
    </style>
  </head>
  <body>
    <?php $activeMenu = $activeMenu ?? 'dashboard'; ?>
    <?php $datasets = $datasets ?? []; ?>
    <?php $student = $datasets['student'] ?? null; ?>
    <?php $enrollment = $datasets['enrollment'] ?? null; ?>
    <?php $profile = $datasets['profile'] ?? null; ?>
    <?php $attendanceSummary = $datasets['attendanceSummary'] ?? []; ?>
    <?php $attendanceRows = $datasets['attendanceRows'] ?? []; ?>
    <?php $grades = $datasets['grades'] ?? []; ?>
    <?php $announcements = $datasets['announcements'] ?? []; ?>
    <?php $credentials = $datasets['credentials'] ?? null; ?>
    <?php $profileErrors = $datasets['profileErrors'] ?? []; ?>
    <div class="layout">
      <aside class="sidebar">
        <div class="brand">Student Dashboard</div>
        <a href="<?= site_url('student/dashboard') ?>" class="menu-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
        <a href="<?= site_url('student/profile') ?>" class="menu-link <?= $activeMenu === 'profile' ? 'active' : '' ?>">My Profile</a>
        <a href="<?= site_url('student/enrollment') ?>" class="menu-link <?= $activeMenu === 'enrollment' ? 'active' : '' ?>">Enrollment</a>
        <a href="<?= site_url('student/grades') ?>" class="menu-link <?= $activeMenu === 'grades' ? 'active' : '' ?>">Grades</a>
        <a href="<?= site_url('student/attendance') ?>" class="menu-link <?= $activeMenu === 'attendance' ? 'active' : '' ?>">Attendance</a>
        <a href="<?= site_url('student/book-reservation') ?>" class="menu-link <?= $activeMenu === 'book-reservation' ? 'active' : '' ?>">Book Reservation</a>
        <a href="<?= site_url('student/announcements') ?>" class="menu-link <?= $activeMenu === 'announcements' ? 'active' : '' ?>">Announcements</a>
        <a href="<?= site_url('auth/logout') ?>" class="menu-link">Logout</a>
      </aside>

      <main class="content">
        <header class="student-header">
          <div class="student-brand">
            <img src="<?= base_url('assets/')?>img/623381410_1468931061469393_6590592323862709608_n.jpg" alt="Acadify Logo">
            <div>
              <p class="student-brand-title">Acadify Student Portal</p>
              <p class="student-brand-sub">School Year 2026-2027</p>
            </div>
          </div>

          <div class="student-profile">
            <img src="<?= base_url('assets/')?>img/profile.jpg" alt="Student Profile">
            <div>
              <p class="student-profile-name"><?= esc((string) session()->get('username')) ?></p>
              <p class="student-profile-role">Student Account</p>
            </div>
          </div>
        </header>

        <div class="d-flex align-items-center justify-content-between mb-3">
          <div>
            <h3 class="mb-1"><?= esc((string) ($title ?? 'Dashboard')) ?></h3>
            <p class="text-muted mb-0">Hello, <?= esc((string) session()->get('username')) ?>.</p>
          </div>
          <span class="badge text-bg-primary"><?= esc((string) ($summary['label'] ?? 'Student')) ?></span>
        </div>

        <?php if ($activeMenu === 'profile'): ?>
          <div class="card card-soft mb-3 readonly-form">
            <div class="card-body">
              <h5 class="mb-3">Student Information Form</h5>
              <?php if (! empty($profileErrors)): ?>
                <div class="alert alert-danger">Please fix the fields marked below.</div>
              <?php endif; ?>
              <form method="post" action="<?= site_url('student/profile/update') ?>">
                <?= csrf_field() ?>

              <div class="row g-3">
                <div class="col-md-4">
                  <label class="form-label">First Name</label>
                  <input type="text" name="first_name" class="form-control <?= isset($profileErrors['first_name']) ? 'is-invalid' : '' ?>" value="<?= esc((string) old('first_name', (string) ($student['first_name'] ?? ''))) ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Middle Name</label>
                  <input type="text" name="mid_name" class="form-control <?= isset($profileErrors['mid_name']) ? 'is-invalid' : '' ?>" value="<?= esc((string) old('mid_name', (string) ($student['mid_name'] ?? ''))) ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Last Name</label>
                  <input type="text" name="last_name" class="form-control <?= isset($profileErrors['last_name']) ? 'is-invalid' : '' ?>" value="<?= esc((string) old('last_name', (string) ($student['last_name'] ?? ''))) ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label">LRN</label>
                  <input type="text" name="lrn" class="form-control <?= isset($profileErrors['lrn']) ? 'is-invalid' : '' ?>" value="<?= esc((string) old('lrn', (string) ($profile['lrn'] ?? ''))) ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Nickname</label>
                  <input type="text" name="nickname" class="form-control <?= isset($profileErrors['nickname']) ? 'is-invalid' : '' ?>" value="<?= esc((string) old('nickname', (string) ($profile['nickname'] ?? ''))) ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Birth Date</label>
                  <input type="date" name="birth_date" class="form-control <?= isset($profileErrors['birth_date']) ? 'is-invalid' : '' ?>" value="<?= esc((string) old('birth_date', (string) ($profile['birth_date'] ?? ''))) ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Birth Place</label>
                  <input type="text" name="birth_place" class="form-control <?= isset($profileErrors['birth_place']) ? 'is-invalid' : '' ?>" value="<?= esc((string) old('birth_place', (string) ($profile['birth_place'] ?? ''))) ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Gender</label>
                  <select name="gender" class="form-select <?= isset($profileErrors['gender']) ? 'is-invalid' : '' ?>">
                    <?php $genderVal = (string) old('gender', (string) ($profile['gender'] ?? '')); ?>
                    <option value="">Select</option>
                    <option value="Male" <?= $genderVal === 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $genderVal === 'Female' ? 'selected' : '' ?>>Female</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Religion</label>
                  <input type="text" name="religion" class="form-control <?= isset($profileErrors['religion']) ? 'is-invalid' : '' ?>" value="<?= esc((string) old('religion', (string) ($profile['religion'] ?? ''))) ?>">
                </div>
                <div class="col-md-8">
                  <label class="form-label">Address</label>
                  <input type="text" name="address" class="form-control <?= isset($profileErrors['address']) ? 'is-invalid' : '' ?>" value="<?= esc((string) old('address', (string) ($profile['address'] ?? ''))) ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Grade / Section</label>
                  <input type="text" class="form-control" value="<?= esc(trim((string) (($student['grade_name'] ?? '') . ' / ' . ($student['section_name'] ?? '')))) ?>" readonly>
                </div>
              </div>

              <hr class="my-4">

              <h6 class="mb-3">Parent / Guardian Information</h6>
              <div class="row g-3">
                <div class="col-md-4">
                  <label class="form-label">Father Name</label>
                  <input type="text" name="father_name" class="form-control <?= isset($profileErrors['father_name']) ? 'is-invalid' : '' ?>" value="<?= esc((string) old('father_name', (string) ($profile['father_name'] ?? ''))) ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Mother Name</label>
                  <input type="text" name="mother_name" class="form-control <?= isset($profileErrors['mother_name']) ? 'is-invalid' : '' ?>" value="<?= esc((string) old('mother_name', (string) ($profile['mother_name'] ?? ''))) ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Guardian Name</label>
                  <input type="text" name="guardian_name" class="form-control <?= isset($profileErrors['guardian_name']) ? 'is-invalid' : '' ?>" value="<?= esc((string) old('guardian_name', (string) ($profile['guardian_name'] ?? ''))) ?>">
                </div>
              </div>

              <?php if ($credentials): ?>
                <hr class="my-4">
                <h6 class="mb-3">Credentials Presented</h6>
                <div class="row g-2">
                  <div class="col-md-4 form-check">
                    <input class="form-check-input" name="birth_certificate" type="checkbox" value="1" <?= old('birth_certificate', (string) ($credentials['birth_certificate'] ?? '0')) === '1' ? 'checked' : '' ?>>
                    <label class="form-check-label">Birth Certificate</label>
                  </div>
                  <div class="col-md-4 form-check">
                    <input class="form-check-input" name="sf10" type="checkbox" value="1" <?= old('sf10', (string) ($credentials['sf10'] ?? '0')) === '1' ? 'checked' : '' ?>>
                    <label class="form-check-label">SF10</label>
                  </div>
                  <div class="col-md-4 form-check">
                    <input class="form-check-input" name="sf9" type="checkbox" value="1" <?= old('sf9', (string) ($credentials['sf9'] ?? '0')) === '1' ? 'checked' : '' ?>>
                    <label class="form-check-label">SF9</label>
                  </div>
                </div>
              <?php endif; ?>

              <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary">Save Profile</button>
              </div>
            </form>
            </div>
          </div>
        <?php endif; ?>

        <div class="card card-soft mb-3">
          <div class="card-body">
            <h6 class="text-uppercase text-muted mb-2">Purpose</h6>
            <p class="mb-0"><?= esc((string) ($purpose ?? '')) ?></p>
          </div>
        </div>

        <div class="row g-3">
          <div class="col-lg-7">
            <div class="card card-soft h-100">
              <div class="card-body">
                <h6 class="text-uppercase text-muted mb-3">Features</h6>
                <ul class="mb-0">
                  <?php foreach (($features ?? []) as $feature): ?>
                    <li><?= esc((string) $feature) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="card card-soft h-100">
              <div class="card-body">
                <h6 class="text-uppercase text-muted mb-3">Tables</h6>
                <?php foreach (($tables ?? []) as $table): ?>
                  <span class="badge text-bg-light border me-1 mb-1"><?= esc((string) $table) ?></span>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>

        <?php if ($student): ?>
          <div class="card card-soft mt-3">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Student Info</h6>
              <div class="row g-2">
                <div class="col-md-4"><strong>Name:</strong> <?= esc(trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?></div>
                <div class="col-md-4"><strong>Grade:</strong> <?= esc((string) ($student['grade_name'] ?? 'N/A')) ?></div>
                <div class="col-md-4"><strong>Section:</strong> <?= esc((string) ($student['section_name'] ?? 'N/A')) ?></div>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <?php if ($enrollment): ?>
          <div class="card card-soft mt-3">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Enrollment Status</h6>
              <div class="row g-2">
                <div class="col-md-4"><strong>School Year:</strong> <?= esc((string) ($enrollment['school_year'] ?? 'N/A')) ?></div>
                <div class="col-md-4"><strong>Status:</strong> <?= esc((string) ($enrollment['enrollment_status'] ?? 'N/A')) ?></div>
                <div class="col-md-4"><strong>Date:</strong> <?= esc((string) ($enrollment['enrollment_date'] ?? 'N/A')) ?></div>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <?php if ($profile): ?>
          <div class="card card-soft mt-3">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Profile Details</h6>
              <div class="row g-2">
                <div class="col-md-4"><strong>LRN:</strong> <?= esc((string) ($profile['lrn'] ?? 'N/A')) ?></div>
                <div class="col-md-4"><strong>Birthdate:</strong> <?= esc((string) ($profile['birth_date'] ?? 'N/A')) ?></div>
                <div class="col-md-4"><strong>Address:</strong> <?= esc((string) ($profile['address'] ?? 'N/A')) ?></div>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <?php if (! empty($attendanceSummary)): ?>
          <div class="card card-soft mt-3">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Attendance Summary</h6>
              <div class="row g-2">
                <?php foreach ($attendanceSummary as $label => $total): ?>
                  <div class="col-md-3"><strong><?= esc((string) $label) ?>:</strong> <?= esc((string) $total) ?></div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <?php if (! empty($attendanceRows)): ?>
          <div class="card card-soft mt-3">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Recent Attendance</h6>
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
            </div>
          </div>
        <?php endif; ?>

        <?php if (! empty($grades)): ?>
          <div class="card card-soft mt-3">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Grades</h6>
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
            </div>
          </div>
        <?php endif; ?>

        <?php if (! empty($announcements)): ?>
          <div class="card card-soft mt-3">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Announcements</h6>
              <?php
                $studentAudienceCount = 0;
                $allAudienceCount = 0;
                foreach ($announcements as $item) {
                  $audience = (string) ($item['audience'] ?? 'All');
                  if ($audience === 'Students') {
                    $studentAudienceCount++;
                  } elseif ($audience === 'All') {
                    $allAudienceCount++;
                  }
                }
              ?>
              <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge bg-info text-dark">Students: <?= esc((string) $studentAudienceCount) ?></span>
                <span class="badge bg-success">All: <?= esc((string) $allAudienceCount) ?></span>
                <span class="badge bg-secondary">Matched records: <?= esc((string) count($announcements)) ?></span>
              </div>
              <?php foreach ($announcements as $item): ?>
                <?php
                  $audience = (string) ($item['audience'] ?? 'All');
                  $isStudentAudience = $audience === 'Students';
                ?>
                <div class="mb-3 pb-2 border-bottom">
                  <div class="d-flex justify-content-between align-items-start gap-3 mb-1">
                    <strong><?= esc((string) ($item['title'] ?? 'Untitled')) ?></strong>
                    <div class="text-end">
                      <span class="badge <?= $isStudentAudience ? 'bg-info text-dark' : 'bg-success' ?> d-block mb-1"><?= esc($audience) ?></span>
                      <span class="badge bg-light text-dark border"><?= esc($isStudentAudience ? 'Aligned to Students' : 'Visible to All') ?></span>
                    </div>
                  </div>
                  <div class="small text-muted"><?= esc((string) ($item['posted_date'] ?? '')) ?></div>
                  <div><?= esc((string) ($item['message'] ?? '')) ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <?php if ($credentials): ?>
          <div class="card card-soft mt-3 mb-4">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Credential Checklist</h6>
              <div class="small text-muted">Submitted requirements are marked 1/0 based on `student_credentials_tbl`.</div>
            </div>
          </div>
        <?php endif; ?>
      </main>
    </div>
  </body>
</html>

