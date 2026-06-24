<?php
// Students view for Teacher ClassList
$filters = $filters ?? [];
$classList = $classList ?? [];
$gradeLevelOptions = $gradeLevelOptions ?? [];
$subjectOptions = $subjectOptions ?? [];
$pagination = $pagination ?? [];
$gradeLevelId = (int) ($filters['grade_level_id'] ?? 0);
$subjectId = (int) ($filters['subject_id'] ?? 0);
$searchTerm = (string) ($filters['search'] ?? '');
$page = max(1, (int) ($pagination['page'] ?? $filters['page'] ?? 1));
$perPage = (int) ($pagination['per_page'] ?? $filters['per_page'] ?? 10);
$total = (int) ($pagination['total'] ?? count($classList));
$totalPages = (int) ($pagination['total_pages'] ?? 1);
$baseParams = array_filter([
  'search' => $searchTerm !== '' ? $searchTerm : null,
  'grade_level_id' => $gradeLevelId > 0 ? $gradeLevelId : null,
  'subject_id' => $subjectId > 0 ? $subjectId : null,
  'per_page' => $perPage,
], static fn($value) => $value !== null && $value !== '');
$currentUrl = current_url();
$returnUrl = $currentUrl;
if (! empty($baseParams) || $page > 1) {
  $returnUrl .= '?' . http_build_query($baseParams + ['page' => $page]);
}
?>
<div class="container">
  <div class="page-inner">
    <div class="page-header">
      <h3 class="fw-bold mb-3">Class List</h3>
    </div>
    <div class="card">
      <div class="card-body">
        <form class="row g-2 align-items-end mb-3" method="get" action="<?= current_url() ?>">
          <div class="col-12 col-md-4">
            <label class="form-label" for="classSearch">Search</label>
            <input
              type="text"
              id="classSearch"
              name="search"
              class="form-control"
              placeholder="Search section or subject"
              value="<?= esc($searchTerm) ?>"
            >
          </div>
          <div class="col-12 col-md-3">
            <label class="form-label" for="gradeFilter">Grade Level</label>
            <select id="gradeFilter" name="grade_level_id" class="form-select">
              <option value="">All Grades</option>
              <?php foreach ($gradeLevelOptions as $option) : ?>
                <?php
                $optionId = (int) ($option['grade_level_id'] ?? 0);
                $optionLabel = trim((string) ($option['grade_name'] ?? ''));
                if ($optionId <= 0) {
                    continue;
                }
                ?>
                <option value="<?= $optionId ?>"<?= $optionId === $gradeLevelId ? ' selected' : '' ?>>
                  <?= esc($optionLabel !== '' ? $optionLabel : ('Grade ' . $optionId)) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12 col-md-3">
            <label class="form-label" for="subjectFilter">Subject</label>
            <select id="subjectFilter" name="subject_id" class="form-select">
              <option value="">All Subjects</option>
              <?php foreach ($subjectOptions as $option) : ?>
                <?php
                $optionId = (int) ($option['subject_id'] ?? 0);
                $optionLabel = trim((string) ($option['subject_name'] ?? ''));
                if ($optionId <= 0) {
                    continue;
                }
                ?>
                <option value="<?= $optionId ?>"<?= $optionId === $subjectId ? ' selected' : '' ?>>
                  <?= esc($optionLabel !== '' ? $optionLabel : ('Subject ' . $optionId)) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12 col-md-1">
            <label class="form-label" for="perPage">Per Page</label>
            <select id="perPage" name="per_page" class="form-select">
              <?php foreach ([10, 25, 50] as $option) : ?>
                <option value="<?= $option ?>"<?= $perPage === $option ? ' selected' : '' ?>><?= $option ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12 col-md-1 d-grid">
            <button type="submit" class="btn btn-primary">Apply</button>
          </div>
        </form>
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Section</th>
                <th>Subject</th>
                <th>Students</th>
                <th>Schedule</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($classList)) : ?>
                <tr>
                  <td colspan="5" class="text-center text-muted">No classes found.</td>
                </tr>
              <?php else : ?>
                <?php foreach ($classList as $class) : ?>
                  <?php
                  $gradeName = trim((string) ($class['grade_name'] ?? ''));
                  $sectionName = trim((string) ($class['section_name'] ?? ''));
                  $sectionLabel = $gradeName !== ''
                      ? ($gradeName . ($sectionName !== '' ? '-' . $sectionName : ''))
                      : $sectionName;
                  $subjectName = trim((string) ($class['subject_name'] ?? ''));
                  $studentCount = (int) ($class['student_count'] ?? 0);
                  $dayPattern = trim((string) ($class['day_pattern'] ?? ''));
                  $startTime = trim((string) ($class['start_time'] ?? ''));
                  $endTime = trim((string) ($class['end_time'] ?? ''));
                  $startTs = $startTime !== '' ? strtotime($startTime) : false;
                  $endTs = $endTime !== '' ? strtotime($endTime) : false;
                  $startLabel = $startTs ? date('g:i A', $startTs) : $startTime;
                  $endLabel = $endTs ? date('g:i A', $endTs) : $endTime;
                  $timeLabel = trim($startLabel . ($endLabel !== '' ? ' - ' . $endLabel : ''));
                    $scheduleLabel = trim($dayPattern . ' ' . $timeLabel);
                  $scheduleId = (int) ($class['schedule_id'] ?? 0);
                    $assignId = (int) ($class['assign_id'] ?? 0);
                    if ($scheduleLabel === '') {
                      $scheduleLabel = 'TBA';
                    }
                  ?>
                  <?php
                  $detailParams = $baseParams + ['page' => $page, 'back' => $returnUrl];
                  $detailQuery = http_build_query($detailParams);
                    if ($scheduleId > 0) {
                      $detailUrl = base_url('teacher/class-list/' . $scheduleId);
                    } elseif ($assignId > 0) {
                      $detailUrl = base_url('teacher/class-assignment/' . $assignId);
                    } else {
                      $detailUrl = '';
                    }
                    if ($detailUrl !== '' && $detailQuery !== '') {
                      $detailUrl .= '?' . $detailQuery;
                    }
                  ?>
                  <tr>
                    <td><?= esc($sectionLabel !== '' ? $sectionLabel : 'Unassigned') ?></td>
                    <td><?= esc($subjectName !== '' ? $subjectName : 'Unassigned') ?></td>
                    <td><?= esc((string) $studentCount) ?></td>
                    <td><?= esc($scheduleLabel) ?></td>
                    <td>
                      <?php if ($detailUrl !== '') : ?>
                        <a href="<?= esc($detailUrl) ?>" class="btn btn-sm btn-primary">View</a>
                      <?php else : ?>
                        <span class="text-muted">N/A</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3">
          <?php
          $fromCount = $total > 0 ? (($page - 1) * $perPage + 1) : 0;
          $toCount = $total > 0 ? min($fromCount + count($classList) - 1, $total) : 0;
          $startPage = max(1, $page - 2);
          $endPage = min($totalPages, $page + 2);
          ?>
          <div class="text-muted small">Showing <?= $fromCount ?> to <?= $toCount ?> of <?= $total ?> entries</div>
          <nav aria-label="Class list pagination">
            <ul class="pagination mb-0">
              <?php
              $prevPage = $page - 1;
              $nextPage = $page + 1;
              $prevDisabled = $page <= 1 ? ' disabled' : '';
              $nextDisabled = $page >= $totalPages ? ' disabled' : '';
              $prevLink = $currentUrl . '?' . http_build_query($baseParams + ['page' => $prevPage]);
              $nextLink = $currentUrl . '?' . http_build_query($baseParams + ['page' => $nextPage]);
              ?>
              <li class="page-item<?= $prevDisabled ?>">
                <?php if ($prevDisabled !== '') : ?>
                  <span class="page-link">Previous</span>
                <?php else : ?>
                  <a class="page-link" href="<?= esc($prevLink) ?>">Previous</a>
                <?php endif; ?>
              </li>
              <?php for ($pageNum = $startPage; $pageNum <= $endPage; $pageNum++) : ?>
                <?php $pageLink = $currentUrl . '?' . http_build_query($baseParams + ['page' => $pageNum]); ?>
                <li class="page-item<?= $pageNum === $page ? ' active' : '' ?>">
                  <?php if ($pageNum === $page) : ?>
                    <span class="page-link"><?= $pageNum ?></span>
                  <?php else : ?>
                    <a class="page-link" href="<?= esc($pageLink) ?>"><?= $pageNum ?></a>
                  <?php endif; ?>
                </li>
              <?php endfor; ?>
              <li class="page-item<?= $nextDisabled ?>">
                <?php if ($nextDisabled !== '') : ?>
                  <span class="page-link">Next</span>
                <?php else : ?>
                  <a class="page-link" href="<?= esc($nextLink) ?>">Next</a>
                <?php endif; ?>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>
</div>
