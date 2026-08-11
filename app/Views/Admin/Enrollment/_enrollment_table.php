<?php
  $enrollments = $enrollments ?? [];
  $colSpan = 8;
?>

<div class="card card-round">
  <div class="card-body">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-3">
      <div>
        <p class="text-muted mb-0">Search by student, school year, grade, or section; filter by status and grade level.</p>
      </div>
    </div>

    <form method="get" action="<?= base_url('admin/enrollment/history') ?>" class="row g-2 mb-3">
      <div class="col-12 col-md-4">
        <input
          type="text"
          class="form-control"
          name="q"
          value="<?= esc((string) ($filters['search'] ?? '')) ?>"
          placeholder="Search student no, name, school year"
        />
      </div>
      <div class="col-6 col-md-2">
        <select class="form-select" name="status">
          <option value="">All Status</option>
          <?php foreach (['Pending', 'Approved', 'Rejected'] as $statusOption): ?>
            <option value="<?= esc($statusOption) ?>" <?= (($filters['status'] ?? '') === $statusOption) ? 'selected' : '' ?>>
              <?= esc($statusOption) ?>
            </option>
          <?php endforeach; ?>
        </select>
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
      <div class="col-6 col-md-2 d-grid d-md-flex gap-2">
        <button class="btn btn-primary w-100" type="submit">Apply</button>
        <a class="btn btn-light w-100" href="<?= base_url('admin/enrollment/history') ?>">Reset</a>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-hover align-middle" id="enrollmentListTable">
        <thead>
          <tr>
            <th style="width:40px">#</th>
            <th>Student No</th>
            <th>Student Name</th>
            <th>School Year</th>
            <th>Grade</th>
            <th>Section</th>
            <th>Status</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($enrollments)): ?>
            <tr>
              <td colspan="<?= $colSpan ?>" class="text-center text-muted py-4">No enrollment records found.</td>
            </tr>
          <?php endif; ?>

          <?php foreach ($enrollments as $enrIdx => $row): ?>
            <?php
              $middle = trim((string) ($row['mid_name'] ?? ''));
              $middleInitial = $middle !== '' ? ' ' . strtoupper(substr($middle, 0, 1)) . '.' : '';
              $studentName = trim((string) ($row['last_name'] ?? '')) . ', ' . trim((string) ($row['first_name'] ?? '')) . $middleInitial;
              $status = (string) ($row['enrollment_status'] ?? 'Pending');
              $date = (string) ($row['enrollment_date'] ?? '');
              $formattedDate = $date !== '' ? date('M d, Y', strtotime($date)) : 'None';
              $statusClass = 'bg-secondary';

              if ($status === 'Approved') {
                $statusClass = 'bg-success';
              } elseif ($status === 'Pending') {
                $statusClass = 'bg-warning text-dark';
              } elseif ($status === 'Rejected') {
                $statusClass = 'bg-danger';
              }
            ?>
            <tr>
              <td><?= $enrIdx + 1 ?></td>
              <td><?= esc((string) ($row['student_no'] ?? 'None')) ?></td>
              <td><?= esc($studentName) ?></td>
              <td><?= esc((string) ($row['school_year'] ?? 'None')) ?></td>
              <td><?= esc((string) ($row['grade_name'] ?? 'None')) ?></td>
              <td><?= esc((string) ($row['section_name'] ?? 'None')) ?></td>
              <td><span class="badge <?= esc($statusClass) ?>"><?= esc($status) ?></span></td>
              <td><?= esc($formattedDate) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('enrollmentListTable');

    if (!table || typeof DataTable === 'undefined') {
      return;
    }

    let enrollmentTable = new DataTable('#enrollmentListTable', {
      pageLength: 10,
      lengthMenu: [10, 25, 50, 100],
      order: [[6, 'desc']],
      language: {
        search: 'Search:',
        searchPlaceholder: 'Filter enrollments...',
        lengthMenu: 'Show _MENU_ entries',
      },
    });

    void enrollmentTable;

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
  });
</script>
