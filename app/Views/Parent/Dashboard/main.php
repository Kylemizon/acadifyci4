<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Acadify - Parent Menu</title>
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

      .card-soft {
        border: 1px solid #e2edf3;
        border-radius: 12px;
      }

      @media (max-width: 900px) {
        .layout {
          grid-template-columns: 1fr;
        }
      }
    </style>
  </head>
  <body>
    <?php $activeMenu = $activeMenu ?? 'dashboard'; ?>
    <?php $datasets = $datasets ?? []; ?>
    <?php $parent = $datasets['parent'] ?? null; ?>
    <?php $linkedChildren = $datasets['linkedChildren'] ?? []; ?>
    <?php $child = $datasets['child'] ?? null; ?>
    <?php $profile = $datasets['profile'] ?? null; ?>
    <?php $enrollment = $datasets['enrollment'] ?? null; ?>
    <?php $attendanceRows = $datasets['attendanceRows'] ?? []; ?>
    <?php $grades = $datasets['grades'] ?? []; ?>
    <?php $announcements = $datasets['announcements'] ?? []; ?>
    <?php $bookReservations = $datasets['bookReservations'] ?? []; ?>
    <div class="layout">
      <aside class="sidebar">
        <div class="brand">Parent Dashboard</div>
        <a href="<?= site_url('parent/dashboard') ?>" class="menu-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
        <a href="<?= site_url('parent/child-information') ?>" class="menu-link <?= $activeMenu === 'child-information' ? 'active' : '' ?>">Child Information</a>
        <a href="<?= site_url('parent/enrollment') ?>" class="menu-link <?= $activeMenu === 'enrollment' ? 'active' : '' ?>">Enrollment</a>
        <a href="<?= site_url('parent/attendance') ?>" class="menu-link <?= $activeMenu === 'attendance' ? 'active' : '' ?>">Attendance Monitoring</a>
        <a href="<?= site_url('parent/grades') ?>" class="menu-link <?= $activeMenu === 'grades' ? 'active' : '' ?>">Grades Monitoring</a>
        <a href="<?= site_url('parent/book-reservation') ?>" class="menu-link <?= $activeMenu === 'book-reservation' ? 'active' : '' ?>">Book Reservation</a>
        <a href="<?= site_url('parent/announcements') ?>" class="menu-link <?= $activeMenu === 'announcements' ? 'active' : '' ?>">Announcements</a>
        <a href="<?= site_url('auth/logout') ?>" class="menu-link">Logout</a>
      </aside>

      <main class="content">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div>
            <h3 class="mb-1"><?= esc((string) ($title ?? 'Dashboard')) ?></h3>
            <p class="text-muted mb-0">Hello, <?= esc((string) session()->get('username')) ?>.</p>
          </div>
          <span class="badge text-bg-primary"><?= esc((string) ($summary['label'] ?? 'Parent')) ?></span>
        </div>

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

        <?php if ($parent): ?>
          <div class="card card-soft mt-3">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Parent Info</h6>
              <div class="row g-2">
                <div class="col-md-4"><strong>Name:</strong> <?= esc((string) ($parent['full_name'] ?? 'N/A')) ?></div>
                <div class="col-md-4"><strong>Contact:</strong> <?= esc((string) ($parent['contact_number'] ?? 'N/A')) ?></div>
                <div class="col-md-4"><strong>Address:</strong> <?= esc((string) ($parent['address'] ?? 'N/A')) ?></div>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <?php if (! empty($linkedChildren)): ?>
          <div class="card card-soft mt-3">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Linked Children</h6>
              <?php foreach ($linkedChildren as $item): ?>
                <span class="badge text-bg-light border me-1 mb-1">
                  <?= esc(trim((string) (($item['first_name'] ?? '') . ' ' . ($item['last_name'] ?? '')))) ?>
                  <?php if ((int) ($item['is_primary'] ?? 0) === 1): ?>
                    (Primary)
                  <?php endif; ?>
                </span>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <?php if ($child): ?>
          <div class="card card-soft mt-3">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Child Information</h6>
              <div class="row g-2">
                <div class="col-md-4"><strong>Name:</strong> <?= esc(trim(($child['first_name'] ?? '') . ' ' . ($child['last_name'] ?? ''))) ?></div>
                <div class="col-md-4"><strong>Grade:</strong> <?= esc((string) ($child['grade_name'] ?? 'N/A')) ?></div>
                <div class="col-md-4"><strong>Section:</strong> <?= esc((string) ($child['section_name'] ?? 'N/A')) ?></div>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <?php if ($profile): ?>
          <div class="card card-soft mt-3">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Child Profile</h6>
              <div class="row g-2">
                <div class="col-md-4"><strong>LRN:</strong> <?= esc((string) ($profile['lrn'] ?? 'N/A')) ?></div>
                <div class="col-md-4"><strong>Birthdate:</strong> <?= esc((string) ($profile['birth_date'] ?? 'N/A')) ?></div>
                <div class="col-md-4"><strong>Address:</strong> <?= esc((string) ($profile['address'] ?? 'N/A')) ?></div>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <?php if ($enrollment): ?>
          <div class="card card-soft mt-3">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Enrollment</h6>
              <div class="row g-2">
                <div class="col-md-4"><strong>School Year:</strong> <?= esc((string) ($enrollment['school_year'] ?? 'N/A')) ?></div>
                <div class="col-md-4"><strong>Status:</strong> <?= esc((string) ($enrollment['enrollment_status'] ?? 'N/A')) ?></div>
                <div class="col-md-4"><strong>Date:</strong> <?= esc((string) ($enrollment['enrollment_date'] ?? 'N/A')) ?></div>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <?php if (! empty($attendanceRows)): ?>
          <div class="card card-soft mt-3">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Attendance Monitoring</h6>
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
              <h6 class="text-uppercase text-muted mb-3">Grades Monitoring</h6>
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

        <?php if (! empty($bookReservations)): ?>
          <div class="card card-soft mt-3">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Book Reservation</h6>
              <div class="table-responsive">
                <table class="table table-sm">
                  <thead><tr><th>Date</th><th>Student</th><th>Status</th></tr></thead>
                  <tbody>
                    <?php foreach ($bookReservations as $row): ?>
                      <tr>
                        <td><?= esc((string) ($row['reservation_date'] ?? '')) ?></td>
                        <td><?= esc(trim((string) (($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')))) ?></td>
                        <td><?= esc((string) ($row['status'] ?? '')) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <?php if (! empty($announcements)): ?>
          <div class="card card-soft mt-3 mb-4">
            <div class="card-body">
              <h6 class="text-uppercase text-muted mb-3">Announcements</h6>
              <?php foreach ($announcements as $item): ?>
                <div class="mb-3 pb-2 border-bottom">
                  <strong><?= esc((string) ($item['title'] ?? 'Untitled')) ?></strong>
                  <div class="small text-muted"><?= esc((string) ($item['posted_date'] ?? '')) ?></div>
                  <div><?= esc((string) ($item['message'] ?? '')) ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </main>
    </div>
  </body>
</html>

