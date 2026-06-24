<?php
$booksInventory = $booksInventory ?? [];
$gradeLevels = $gradeLevels ?? [];
$supportsBookArchive = $supportsBookArchive ?? false;
?>

<div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead>
      <tr>
        <th>Book Title</th>
        <th>Category</th>
        <th>Grade</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Status</th>
        <th class="text-end">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($booksInventory as $book): ?>
        <?php
          $bookId = (int) ($book['book_id'] ?? 0);
          $bookStatus = (string) ($book['status'] ?? 'Active');
          $isArchived = $bookStatus === 'Archived';
          $itemsBadgeClass = $isArchived ? 'bg-danger' : 'bg-success';
        ?>
        <tr>
          <td><?= esc((string) ($book['book_title'] ?? 'N/A')) ?></td>
          <td><span class="badge <?= ((string) ($book['category'] ?? '') === 'Major') ? 'bg-primary' : 'bg-secondary' ?>"><?= esc((string) ($book['category'] ?? 'N/A')) ?></span></td>
          <td><?= esc((string) ($book['grade_name'] ?? 'N/A')) ?></td>
          <td><?= esc(number_format((float) ($book['price'] ?? 0), 2)) ?></td>
          <td><?= esc((string) ($book['stock'] ?? 0)) ?></td>
          <td><span class="badge <?= $itemsBadgeClass ?>"><?= esc($bookStatus) ?></span></td>
          <td class="text-end">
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
                <?= $isArchived ? 'disabled' : '' ?>
              >
                Edit
              </button>
              <form method="post" action="<?= base_url('admin/book-reservation/books/archive/' . $bookId) ?>" class="d-inline" onsubmit="return confirm('Archive this book from active inventory?');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger" <?= (! $supportsBookArchive || $isArchived) ? 'disabled' : '' ?>>Archive</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($booksInventory)): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">No books in inventory.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php if (! $supportsBookArchive): ?>
  <div class="alert alert-warning mt-3 mb-0" role="alert">
    Archive is disabled until the latest books status schema patch is applied.
  </div>
<?php endif; ?>

<div class="modal fade" id="editBookModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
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
          <button type="submit" class="btn btn-primary">Update Book</button>
        </div>
      </form>
    </div>
  </div>
</div>
