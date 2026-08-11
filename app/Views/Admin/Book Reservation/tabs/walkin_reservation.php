<?php
$searchQuery           = $searchQuery ?? '';
$searchResults          = $searchResults ?? [];
$selectedStudent        = $selectedStudent ?? null;
$gradeBooks             = $gradeBooks ?? [];
$alreadyReservedBookIds = $alreadyReservedBookIds ?? [];

$studentId = (int) ($selectedStudent['student_id'] ?? 0);
$studentName = trim((string) (($selectedStudent['first_name'] ?? '') . ' ' . ($selectedStudent['last_name'] ?? '')));
$gradeSection = trim((string) (($selectedStudent['grade_name'] ?? '') . ' - ' . ($selectedStudent['section_name'] ?? '')), ' -');
$gradeLevelId = (int) ($selectedStudent['grade_level_id'] ?? 0);
?>

<style>
  .wr-search-form .form-control { max-width: 420px; }
  .wr-result-row { cursor: pointer; }
  .wr-result-row:hover { background: #fff7ed; }
  .wr-student-card { border: 1px solid #ede4da; border-radius: 14px; padding: 1.1rem 1.3rem; background: linear-gradient(135deg, #fff7ed 0%, #ffffff 100%); }
  #wrBooksTable thead th { background: #0f172a; color: #fff; }
  .wr-book-disabled { opacity: 0.55; }
</style>

<div class="alert alert-light border d-flex align-items-start gap-2 mb-3">
  <i class="fas fa-info-circle text-warning mt-1"></i>
  <div>Use this when a parent visits the school in person to reserve books for their child. Pick the student, check off the books they need, and confirm &mdash; the reservation is tagged "Walk-in" so it's distinguishable from online reservations in reports.</div>
</div>

<form class="wr-search-form d-flex gap-2 mb-3" method="get" action="<?= base_url('admin/book-reservation') ?>">
  <input type="hidden" name="tab" value="walkin">
  <input type="text" name="q" class="form-control" placeholder="Search by name, student no., or LRN" value="<?= esc($searchQuery) ?>">
  <button type="submit" class="btn book-btn-primary"><i class="fas fa-search me-1"></i>Search</button>
  <?php if ($studentId > 0): ?>
    <a href="<?= base_url('admin/book-reservation?tab=walkin') ?>" class="btn btn-outline-secondary">Clear</a>
  <?php endif; ?>
</form>

<?php if ($searchQuery !== '' && $studentId <= 0): ?>
  <div class="card shadow-none border mb-3">
    <div class="card-body">
      <h6 class="fw-semibold mb-3">Search Results</h6>
      <?php if (empty($searchResults)): ?>
        <p class="text-muted mb-0">No students matched "<?= esc($searchQuery) ?>".</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Student No.</th><th>Name</th><th>Grade &amp; Section</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($searchResults as $result): ?>
                <?php $resultId = (int) ($result['student_id'] ?? 0); ?>
                <tr class="wr-result-row" onclick="window.location='<?= base_url('admin/book-reservation') ?>?tab=walkin&student_id=<?= $resultId ?>&q=<?= urlencode($searchQuery) ?>'">
                  <td><?= esc((string) ($result['student_no'] ?? 'None')) ?></td>
                  <td class="fw-semibold"><?= esc(trim((string) (($result['first_name'] ?? '') . ' ' . ($result['last_name'] ?? '')))) ?></td>
                  <td><?= esc(trim((string) (($result['grade_name'] ?? '') . ' - ' . ($result['section_name'] ?? '')), ' -') ?: 'None') ?></td>
                  <td class="text-end"><span class="btn btn-sm book-btn-primary">Select</span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

<?php if ($studentId <= 0): ?>
  <?php if ($searchQuery === ''): ?>
    <div class="card shadow-none border">
      <div class="card-body text-center text-muted py-5">
        <i class="fas fa-user-graduate fa-2x mb-3 d-block"></i>
        Search for a student above to start a walk-in reservation.
      </div>
    </div>
  <?php endif; ?>
<?php else: ?>

  <div class="wr-student-card mb-3">
    <div class="row g-2">
      <div class="col-md-3"><small class="text-muted d-block">Student Name</small><strong><?= esc($studentName ?: 'None') ?></strong></div>
      <div class="col-md-3"><small class="text-muted d-block">Grade &amp; Section</small><strong><?= esc($gradeSection ?: 'None') ?></strong></div>
      <div class="col-md-3"><small class="text-muted d-block">Student No.</small><strong><?= esc((string) ($selectedStudent['student_no'] ?? 'None')) ?></strong></div>
      <div class="col-md-3">
        <small class="text-muted d-block">Parent/Guardian</small>
        <strong><?= esc((string) ($selectedStudent['parent_name'] ?? 'None')) ?></strong>
        <?php if (! empty($selectedStudent['parent_contact'])): ?>
          <div class="text-muted small"><?= esc((string) $selectedStudent['parent_contact']) ?></div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php if ($gradeLevelId <= 0): ?>
    <div class="alert alert-warning">This student's grade level isn't set on their record, so their book list can't be determined. Please check their enrollment first.</div>
  <?php else: ?>

  <div class="card shadow-none border">
    <div class="card-body">
      <h6 class="fw-semibold mb-3">Books for <?= esc((string) ($selectedStudent['grade_name'] ?? 'this grade level')) ?></h6>

      <?php if (empty($gradeBooks)): ?>
        <p class="text-muted mb-0">No books configured for this grade level yet.</p>
      <?php else: ?>
        <form method="post" action="<?= base_url('admin/book-reservation/walkin-reserve') ?>" onsubmit="return confirm('Create this walk-in reservation for the checked books?');">
          <?= csrf_field() ?>
          <input type="hidden" name="student_id" value="<?= $studentId ?>">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="wrBooksTable">
              <thead>
                <tr>
                  <th style="width:36px"></th>
                  <th>Book Title</th>
                  <th>Category</th>
                  <th>Price</th>
                  <th>Stock</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($gradeBooks as $book): ?>
                  <?php
                    $bookId = (int) ($book['book_id'] ?? 0);
                    $stock = (int) ($book['stock'] ?? 0);
                    $alreadyReserved = in_array($bookId, $alreadyReservedBookIds, true);
                    $unavailable = $alreadyReserved || $stock <= 0;
                  ?>
                  <tr class="<?= $unavailable ? 'wr-book-disabled' : '' ?>">
                    <td>
                      <input
                        type="checkbox"
                        class="form-check-input"
                        name="book_ids[]"
                        value="<?= $bookId ?>"
                        <?= $unavailable ? 'disabled' : 'checked' ?>
                      >
                    </td>
                    <td class="fw-semibold"><?= esc((string) ($book['book_title'] ?? 'None')) ?></td>
                    <td><?= esc((string) ($book['category'] ?? 'None')) ?></td>
                    <td>&#8369;<?= esc(number_format((float) ($book['price'] ?? 0), 2)) ?></td>
                    <td><?= esc((string) $stock) ?></td>
                    <td>
                      <?php if ($alreadyReserved): ?>
                        <span class="badge bg-secondary">Already Reserved</span>
                      <?php elseif ($stock <= 0): ?>
                        <span class="badge bg-danger">Out of Stock</span>
                      <?php else: ?>
                        <span class="badge bg-success">Available</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="d-flex justify-content-end mt-3">
            <button type="submit" class="btn book-btn-primary"><i class="fas fa-book me-1"></i>Confirm Walk-in Reservation</button>
          </div>
        </form>
      <?php endif; ?>
    </div>
  </div>

  <?php endif; ?>
<?php endif; ?>
