<?php
$booksInventory = $booksInventory ?? [];
$gradeLevels = $gradeLevels ?? [];
$supportsBookArchive = $supportsBookArchive ?? false;

$booksByGrade = [];
foreach ($booksInventory as $book) {
  $gradeKey = (int) ($book['grade_level_id'] ?? 0);
  $booksByGrade[$gradeKey][] = $book;
}
?>

<?php if (! $supportsBookArchive): ?>
  <div class="alert alert-warning mb-3" role="alert">
    Archive is disabled until the latest books status schema patch is applied.
  </div>
<?php endif; ?>

<?php if (empty($gradeLevels)): ?>
  <div class="text-center text-muted py-4">No grade levels configured.</div>
<?php else: ?>
  <ul class="nav nav-pills grade-book-tabs mb-3" id="bookGradeTabs" role="tablist">
    <?php foreach ($gradeLevels as $index => $grade): ?>
      <?php $gradeId = (int) ($grade['grade_level_id'] ?? 0); ?>
      <li class="nav-item" role="presentation">
        <button
          class="nav-link <?= $index === 0 ? 'active' : '' ?>"
          id="book-grade-tab-<?= $gradeId ?>"
          data-bs-toggle="pill"
          data-bs-target="#book-grade-panel-<?= $gradeId ?>"
          type="button"
          role="tab"
          aria-controls="book-grade-panel-<?= $gradeId ?>"
          aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"
        >
          <?= esc((string) ($grade['grade_name'] ?? 'None')) ?>
        </button>
      </li>
    <?php endforeach; ?>
  </ul>

  <div class="tab-content" id="bookGradeTabContent">
    <?php foreach ($gradeLevels as $index => $grade): ?>
      <?php
        $gradeId = (int) ($grade['grade_level_id'] ?? 0);
        $gradeName = (string) ($grade['grade_name'] ?? 'None');
        $gradeBooks = $booksByGrade[$gradeId] ?? [];
      ?>
      <div class="tab-pane fade <?= $index === 0 ? 'show active' : '' ?>" id="book-grade-panel-<?= $gradeId ?>" role="tabpanel" aria-labelledby="book-grade-tab-<?= $gradeId ?>" tabindex="0">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
          <h6 class="fw-bold mb-0"><?= esc($gradeName) ?> Books</h6>
          <button
            type="button"
            class="btn book-btn-primary btn-sm js-add-book-btn"
            data-bs-toggle="modal"
            data-bs-target="#addBookModal"
            data-grade-level-id="<?= $gradeId ?>"
            data-grade-name="<?= esc($gradeName, 'attr') ?>"
          >
            <i class="fas fa-plus me-1"></i>Add Book
          </button>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th style="width:40px">#</th>
                <th>Book Title</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($gradeBooks as $bookIdx => $book): ?>
                <?php
                  $bookId = (int) ($book['book_id'] ?? 0);
                  $bookStatus = (string) ($book['status'] ?? 'Active');
                  $isArchived = $bookStatus === 'Archived';
                  $stock = (int) ($book['stock'] ?? 0);
                  $stockChipClass = $stock <= 0 ? 'book-chip-stock-out' : ($stock <= 5 ? 'book-chip-stock-low' : 'book-chip-stock-ok');
                  $stockIcon = $stock <= 0 ? 'fa-times-circle' : ($stock <= 5 ? 'fa-exclamation-triangle' : 'fa-check');
                ?>
                <tr>
                  <td><?= $bookIdx + 1 ?></td>
                  <td class="fw-semibold"><?= esc((string) ($book['book_title'] ?? 'None')) ?></td>
                  <td><span class="book-chip <?= ((string) ($book['category'] ?? '') === 'Major') ? 'book-chip-major' : 'book-chip-minor' ?>"><?= esc((string) ($book['category'] ?? 'None')) ?></span></td>
                  <td><?= esc(number_format((float) ($book['price'] ?? 0), 2)) ?></td>
                  <td><span class="book-chip <?= $stockChipClass ?>"><i class="fas <?= $stockIcon ?>"></i> <?= esc((string) $stock) ?></span></td>
                  <td><span class="book-chip <?= $isArchived ? 'book-chip-archived' : 'book-chip-active' ?>"><?= esc($bookStatus) ?></span></td>
                  <td class="text-end book-row-actions">
                    <div class="d-inline-flex gap-1">
                      <button
                        type="button"
                        class="btn btn-sm btn-outline-primary js-book-edit-btn"
                        data-book-id="<?= $bookId ?>"
                        data-book-title="<?= esc((string) ($book['book_title'] ?? ''), 'attr') ?>"
                        data-book-category="<?= esc((string) ($book['category'] ?? 'Major'), 'attr') ?>"
                        data-book-grade-level-id="<?= esc((string) ($book['grade_level_id'] ?? ''), 'attr') ?>"
                        data-book-price="<?= esc((string) ($book['price'] ?? 0), 'attr') ?>"
                        data-book-stock="<?= esc((string) ($book['stock'] ?? 0), 'attr') ?>"
                        title="Edit book"
                        <?= $isArchived ? 'disabled' : '' ?>
                      >
                        <i class="fas fa-pen"></i>
                      </button>
                      <form method="post" action="<?= base_url('admin/book-reservation/books/archive/' . $bookId) ?>" class="d-inline" onsubmit="return confirm('Archive this book from active inventory?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Archive book" <?= (! $supportsBookArchive || $isArchived) ? 'disabled' : '' ?>><i class="fas fa-archive"></i></button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($gradeBooks)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No books for this grade level.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="modal fade" id="editBookModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header book-modal-header">
        <h5 class="modal-title">Edit Book</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editBookForm" method="post" action="<?= base_url('admin/book-reservation/books/update/0') ?>">
        <?= csrf_field() ?>
        <input type="hidden" id="editBookId" name="book_id" value="0">
        <div class="modal-body row g-3">
          <div class="col-md-6">
            <label class="form-label">Book Title</label>
            <input id="editBookTitle" type="text" name="book_title" class="form-control" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Category</label>
            <select id="editBookCategory" class="form-select" name="category" required>
              <option value="Major">Major</option>
              <option value="Minor">Minor</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Stock</label>
            <input id="editBookStock" type="number" name="stock" class="form-control" min="0" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Price</label>
            <input id="editBookPrice" type="number" name="price" class="form-control" step="0.01" min="0" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Grade Level</label>
            <select id="editBookGradeLevel" name="grade_level_id" class="form-select" required>
              <option value="">Select grade level</option>
              <?php foreach ($gradeLevels as $grade): ?>
                <option value="<?= esc((string) ($grade['grade_level_id'] ?? 0)) ?>"><?= esc((string) ($grade['grade_name'] ?? '')) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn book-btn-primary">Update Book</button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
  #bookGradeTabs.nav.nav-pills {
    flex-wrap: nowrap !important;
    gap: 0 !important;
  }

  #bookGradeTabs.nav.nav-pills > .nav-item {
    flex: 1 1 0 !important;
    min-width: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
  }

  #bookGradeTabs.nav.nav-pills > .nav-item > .nav-link {
    border-radius: 0 !important;
    margin: 0 0 0 -1px !important;
    position: relative;
    font-weight: 600;
    font-size: 0.8rem;
    padding: 0.4rem 0.5rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    text-align: center;
    color: #57534e;
  }

  #bookGradeTabs.nav.nav-pills > .nav-item > .nav-link:hover,
  #bookGradeTabs.nav.nav-pills > .nav-item > .nav-link.active {
    z-index: 1;
  }

  #bookGradeTabs.nav.nav-pills > .nav-item:first-child > .nav-link {
    margin-left: 0 !important;
    border-radius: 8px 0 0 8px !important;
  }

  #bookGradeTabs.nav.nav-pills > .nav-item:last-child > .nav-link {
    border-radius: 0 8px 8px 0 !important;
  }

  #bookGradeTabs.nav.nav-pills > .nav-item > .nav-link.active {
    background: #92400e !important;
    color: #fff !important;
  }
</style>
