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
    <div class="page-header mb-3">
      <div>
        <h3 class="fw-bold mb-1"><?= esc($title) ?></h3>
        <p class="mb-0 text-muted"><?= esc($subtitle) ?></p>
      </div>
    </div>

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
          <div class="col-6 col-md-3">
            <select class="form-select" name="grade" id="gradeFilter">
              <option value="0">All Grades</option>
              <?php foreach ($gradeLevels as $grade): ?>
                <option value="<?= (int) ($grade['grade_level_id'] ?? 0) ?>" <?= ((int) ($filters['grade'] ?? 0) === (int) ($grade['grade_level_id'] ?? 0)) ? 'selected' : '' ?>>
                  <?= esc((string) ($grade['grade_name'] ?? '')) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6 col-md-3">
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
          <div class="col-12 col-md-2 d-grid d-md-flex gap-2">
            <button class="btn btn-primary w-100" type="submit">Apply</button>
            <a class="btn btn-light w-100" href="<?= base_url('admin/student-management/graduates') ?>">Reset</a>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-hover align-middle" id="graduatesListTable">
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
                ?>
                <tr>
                  <td><?= esc((string) ($graduate['student_no'] ?? 'N/A')) ?></td>
                  <td><?= esc(trim($fullName)) ?></td>
                  <td><?= esc((string) ($graduate['grade_name'] ?? 'N/A')) ?></td>
                  <td><?= esc((string) ($graduate['section_name'] ?? 'N/A')) ?></td>
                  <td><?= esc($graduationDate !== '' ? $graduationDate : 'N/A') ?></td>
                  <td><?= esc((string) ($graduate['school_year'] ?? 'N/A')) ?></td>
                  <td><?= esc($honors !== '' ? $honors : 'N/A') ?></td>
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
