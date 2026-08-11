<?php
$title = $title ?? 'Graduated Students';
$subtitle = $subtitle ?? '';
$graduates = $graduates ?? [];
$gradeLevels = $gradeLevels ?? [];
$sections = $sections ?? [];
$filters = $filters ?? ['search' => '', 'grade' => 0, 'section' => 0];
?>

<div class="container">
  <div class="page-inner">
    <div class="graduates-hero mb-4">
      <div>
        <div class="text-uppercase fw-semibold small text-white-50 mb-2">Admin Student Directory</div>
        <h3 class="fw-bold mb-2 text-white"><?= esc($title) ?></h3>
        <p class="mb-0 text-white-75"><?= esc($subtitle) ?></p>
      </div>
      <div class="graduates-hero-chip">
        <i class="fas fa-user-graduate me-2"></i> Admin has full student record access
      </div>
    </div>

    <style>
      .graduates-hero {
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

      .graduates-hero-chip {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 999px;
        padding: 0.8rem 1rem;
        font-weight: 600;
        white-space: nowrap;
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

      .graduates-list-table thead th {
        background: #0f172a;
        color: #fff;
        border-bottom: 0;
      }
    </style>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="card card-round mb-3">
      <div class="card-body">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-3">
          <div>
            <h5 class="mb-1">Graduated Student Records</h5>
            <p class="text-muted mb-0">Students marked as Graduated are listed here.</p>
          </div>
          <a class="btn btn-light" href="<?= base_url('admin/student-management') ?>">
            <i class="fas fa-arrow-left me-1"></i>Back to Student List
          </a>
        </div>

        <form method="get" action="<?= base_url('admin/student-management/graduates') ?>" class="row g-2 mb-3">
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
            <a class="btn btn-outline-secondary w-100 flex-md-fill" href="<?= base_url('admin/student-management/graduates') ?>">Reset</a>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-hover align-middle graduates-list-table" id="graduatesListTable">
            <thead>
              <tr>
                <th>Student ID</th>
                <th>Full Name</th>
                <th>Grade</th>
                <th>Section</th>
                <th>Graduation Date</th>
                <th>School Year</th>
                <th>Honors</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($graduates)): ?>
                <tr>
                  <td colspan="8" class="text-center text-muted py-4">No graduated student records found.</td>
                </tr>
              <?php endif; ?>

              <?php foreach ($graduates as $graduate): ?>
                <?php
                  $middle = trim((string) ($graduate['mid_name'] ?? ''));
                  $middleInitial = $middle !== '' ? ' ' . strtoupper(substr($middle, 0, 1)) . '.' : '';
                  $fullName = trim((string) ($graduate['first_name'] ?? '')) . $middleInitial . ' ' . trim((string) ($graduate['last_name'] ?? ''));
                  $graduationDate = trim((string) ($graduate['graduation_date'] ?? ''));
                  $honors = trim((string) ($graduate['honors'] ?? ''));
                  $graduatePhoto = basename(trim((string) ($graduate['photo'] ?? '')));
                ?>
                <tr>
                  <td><?= esc((string) ($graduate['student_no'] ?? 'None')) ?></td>
                  <td>
                    <div class="student-name-cell">
                      <div class="student-avatar-sm">
                        <?php if ($graduatePhoto !== ''): ?>
                          <img src="<?= base_url('admin/enrollment/photo/' . rawurlencode($graduatePhoto)) ?>" alt="" />
                        <?php else: ?>
                          <i class="fas fa-user"></i>
                        <?php endif; ?>
                      </div>
                      <span><?= esc(trim($fullName)) ?></span>
                    </div>
                  </td>
                  <td><?= esc((string) ($graduate['grade_name'] ?? 'None')) ?></td>
                  <td><?= esc((string) ($graduate['section_name'] ?? 'None')) ?></td>
                  <td><?= esc($graduationDate !== '' ? $graduationDate : 'None') ?></td>
                  <td><?= esc((string) ($graduate['school_year'] ?? 'None')) ?></td>
                  <td><?= esc($honors !== '' ? $honors : 'None') ?></td>
                  <td class="text-end">
                    <form action="<?= base_url('admin/student-management/delete/' . (int) ($graduate['student_id'] ?? 0)) ?>" method="post" class="d-inline">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this graduated student record?');">
                        <i class="fas fa-trash-alt me-1"></i>Delete
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const graduatedTable = document.getElementById('graduatesListTable');

    if (graduatedTable && typeof DataTable !== 'undefined') {
      new DataTable('#graduatesListTable', {
        pageLength: 10,
        lengthMenu: [10, 25],
        order: [[4, 'desc']],
        language: {
          search: 'Search:',
          searchPlaceholder: 'By name, grade, section',
          lengthMenu: 'Show _MENU_ entries',
        },
        columnDefs: [
          {
            targets: 7,
            orderable: false,
            searchable: false,
          },
        ],
      });
    }

    const gradeSelect = document.getElementById('gradeFilter');
    const sectionSelect = document.getElementById('sectionFilter');

    if (!gradeSelect || !sectionSelect) {
      return;
    }

    const filterSections = () => {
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

    gradeSelect.addEventListener('change', filterSections);
    filterSections();
  });
</script>