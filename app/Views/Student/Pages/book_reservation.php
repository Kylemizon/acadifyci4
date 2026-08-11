<?php
$gradeLevels   = $datasets['gradeLevels'] ?? [];
$selectedGrade = $datasets['selectedGrade'] ?? null;
$books         = $datasets['books'] ?? [];
$student       = $datasets['student'] ?? [];
$myReservations = $datasets['myReservations'] ?? [];
$studentGradeLevelId = (int) ($student['grade_level_id'] ?? 0);

$statusMeta = [
    'Pending'          => ['color' => 'warning', 'icon' => 'fa-hourglass-half', 'label' => 'Waiting for Payment'],
    'Approved'         => ['color' => 'primary', 'icon' => 'fa-thumbs-up',      'label' => 'Approved'],
    'Ready for Pickup' => ['color' => 'info',    'icon' => 'fa-box-open',       'label' => 'Ready for Pickup'],
    'Released'         => ['color' => 'success', 'icon' => 'fa-book-open',      'label' => 'Released'],
    'Rejected'         => ['color' => 'danger',  'icon' => 'fa-times-circle',   'label' => 'Rejected'],
];

if (! function_exists('bookGradeTier')) {
    function bookGradeTier(string $gradeName): string
    {
        if (stripos($gradeName, 'kinder') !== false) {
            return 'kinder';
        }

        if (preg_match('/(\d+)/', $gradeName, $matches) === 1) {
            $grade = (int) $matches[1];

            if ($grade <= 6) {
                return 'elementary';
            }

            if ($grade <= 10) {
                return 'junior';
            }

            return 'senior';
        }

        return 'elementary';
    }
}
?>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
    <i class="fas fa-check-circle"></i><?= esc((string) session()->getFlashdata('success')) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
    <i class="fas fa-exclamation-triangle"></i><?= esc((string) session()->getFlashdata('error')) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<style>
  .brs-grade-card {
    border: 1px solid #e2edf3;
    border-radius: 14px;
    height: 100%;
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }

  .brs-grade-card .brs-grade-accent {
    height: 6px;
  }

  .brs-tier-kinder .brs-grade-accent { background: #3b82f6; }
  .brs-tier-elementary .brs-grade-accent { background: #16a34a; }
  .brs-tier-junior .brs-grade-accent { background: #f97316; }
  .brs-tier-senior .brs-grade-accent { background: #9333ea; }

  .brs-tier-kinder .brs-grade-icon { background: #dbeafe; color: #1d4ed8; }
  .brs-tier-elementary .brs-grade-icon { background: #dcfce7; color: #15803d; }
  .brs-tier-junior .brs-grade-icon { background: #ffedd5; color: #c2410c; }
  .brs-tier-senior .brs-grade-icon { background: #f3e8ff; color: #7e22ce; }

  .brs-grade-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
  }

  .brs-grade-body { padding: 1rem 1.1rem 1.1rem; flex: 1; display: flex; flex-direction: column; }

  .brs-grade-stats {
    margin: 0.85rem 0;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    font-size: 0.85rem;
    color: #5f7d90;
  }

  .brs-grade-stats strong { color: #23495f; }

  .brs-chip {
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 600;
    padding: 0.3rem 0.7rem;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    white-space: nowrap;
  }

  .brs-chip-major { background: #ffedd5; color: #9a3412; }
  .brs-chip-minor { background: #f5f5f4; color: #57534e; }
  .brs-chip-stock-ok { background: #dcfce7; color: #15803d; }
  .brs-chip-stock-low { background: #fef3c7; color: #92400e; }
  .brs-chip-stock-out { background: #fee2e2; color: #b91c1c; }

  .brs-grade-card-locked {
    opacity: 0.6;
    filter: grayscale(0.5);
  }

  .brs-grade-card-own {
    box-shadow: 0 0 0 2px #16a34a;
  }

  .brs-own-badge {
    background: #dcfce7;
    color: #15803d;
    font-size: 0.68rem;
    font-weight: 700;
    padding: 0.2rem 0.55rem;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
  }

  .brs-locked-note {
    font-size: 0.78rem;
    color: #8fa7b8;
    display: flex;
    align-items: center;
    gap: 0.35rem;
  }

  #brsBooksTable thead th {
    background: #023047;
    color: #fff;
    border-bottom: 0;
    font-weight: 600;
    white-space: nowrap;
  }

  #brsBooksTable tbody tr:nth-child(even) {
    background: #f8fbfd;
  }

  #brsBooksTable tbody tr:hover {
    background: #e9f4fa;
  }

  #brsBooksTable tbody td {
    border-color: #eef4f8;
  }
</style>

<?php if ($selectedGrade === null): ?>

  <?php if ($studentGradeLevelId <= 0): ?>
    <div class="alert alert-warning d-flex align-items-center gap-2 mb-3" role="alert">
      <i class="fas fa-exclamation-triangle"></i>
      Your grade level is not set on your student record, so book reservation is unavailable. Please contact the registrar.
    </div>
  <?php endif; ?>

  <?php if (empty($gradeLevels)): ?>
    <div class="card card-soft">
      <div class="card-body text-center text-muted py-4">No grade levels configured.</div>
    </div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($gradeLevels as $grade): ?>
        <?php
          $gradeId = (int) ($grade['grade_level_id'] ?? 0);
          $gradeName = (string) ($grade['grade_name'] ?? 'None');
          $tier = bookGradeTier($gradeName);
          $isOwnGrade = $studentGradeLevelId > 0 && $gradeId === $studentGradeLevelId;
        ?>
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="brs-grade-card card-soft brs-tier-<?= $tier ?> <?= $isOwnGrade ? 'brs-grade-card-own' : 'brs-grade-card-locked' ?>">
            <div class="brs-grade-accent"></div>
            <div class="brs-grade-body">
              <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                <div class="d-flex align-items-center gap-2">
                  <span class="brs-grade-icon"><i class="fas fa-book"></i></span>
                  <h5 class="mb-0"><?= esc($gradeName) ?></h5>
                </div>
                <?php if ($isOwnGrade): ?>
                  <span class="brs-own-badge"><i class="fas fa-check"></i> Your Grade</span>
                <?php endif; ?>
              </div>
              <div class="brs-grade-stats">
                <div><strong><?= esc((string) ($grade['active_books'] ?? 0)) ?></strong> Books Available</div>
                <div>Total Stock: <strong><?= esc((string) ($grade['total_stock'] ?? 0)) ?></strong> Copies</div>
              </div>
              <?php if ($isOwnGrade): ?>
                <a href="<?= site_url('student/book-reservation') ?>?grade=<?= $gradeId ?>" class="btn btn-primary mt-auto">View Books</a>
              <?php else: ?>
                <button type="button" class="btn btn-outline-secondary mt-auto" disabled>
                  <i class="fas fa-lock"></i> View Books
                </button>
                <div class="brs-locked-note mt-2"><i class="fas fa-info-circle"></i> Only available for your own grade level</div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

<?php else: ?>

  <?php
    $gradeId = (int) ($selectedGrade['grade_level_id'] ?? 0);
    $gradeName = (string) ($selectedGrade['grade_name'] ?? 'None');
  ?>

  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="<?= site_url('student/book-reservation') ?>">Book Reservation</a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= esc($gradeName) ?> Books</li>
    </ol>
  </nav>

  <div class="card card-soft">
    <div class="card-body">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <h5 class="mb-0"><?= esc($gradeName) ?> Books</h5>
        <input type="search" id="brsBookSearch" class="form-control" style="max-width: 260px;" placeholder="Search by book title...">
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="brsBooksTable">
          <thead>
            <tr>
              <th>Book Title</th>
              <th>Category</th>
              <th>Price</th>
              <th>Available Stock</th>
              <th>Status</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($books as $book): ?>
              <?php
                $bookId = (int) ($book['book_id'] ?? 0);
                $bookTitle = (string) ($book['book_title'] ?? 'None');
                $stock = (int) ($book['stock'] ?? 0);
                $status = (string) ($book['status'] ?? 'Active');
                $isAvailable = $stock > 0 && $status === 'Active';
                $stockChipClass = $stock <= 0 ? 'brs-chip-stock-out' : ($stock <= 5 ? 'brs-chip-stock-low' : 'brs-chip-stock-ok');
              ?>
              <tr>
                <td class="fw-semibold brs-book-title"><?= esc($bookTitle) ?></td>
                <td><span class="brs-chip <?= ((string) ($book['category'] ?? '') === 'Major') ? 'brs-chip-major' : 'brs-chip-minor' ?>"><?= esc((string) ($book['category'] ?? 'None')) ?></span></td>
                <td>&#8369;<?= esc(number_format((float) ($book['price'] ?? 0), 2)) ?></td>
                <td><span class="brs-chip <?= $stockChipClass ?>"><?= esc((string) $stock) ?></span></td>
                <td><?= $status === 'Active' ? '<span class="badge bg-success">Available</span>' : '<span class="badge bg-secondary">Unavailable</span>' ?></td>
                <td class="text-end">
                  <?php if ($isAvailable): ?>
                    <button
                      type="button"
                      class="btn btn-sm btn-primary js-reserve-book-btn"
                      data-bs-toggle="modal"
                      data-bs-target="#reserveBookModal"
                      data-book-id="<?= $bookId ?>"
                      data-book-title="<?= esc($bookTitle, 'attr') ?>"
                      data-book-stock="<?= $stock ?>"
                    >Reserve</button>
                  <?php else: ?>
                    <button type="button" class="btn btn-sm btn-outline-secondary" disabled><?= $stock <= 0 ? 'Out of Stock' : 'Unavailable' ?></button>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($books)): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">No books for this grade level.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="modal fade" id="reserveBookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Reserve Book</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form method="post" action="<?= site_url('student/book-reservation/reserve') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="book_id" id="reserveBookId" value="">
          <input type="hidden" name="grade_level_id" value="<?= $gradeId ?>">
          <div class="modal-body">
            <p class="mb-1"><span class="text-muted">Book:</span> <strong id="reserveBookTitle">-</strong></p>
            <p class="mb-3"><span class="text-muted">Available Copies:</span> <strong id="reserveBookStock">-</strong></p>
            <p class="mb-0">Are you sure you want to reserve this book?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Confirm Reservation</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    (function () {
      window.addEventListener('load', function () {
        var searchInput = document.getElementById('brsBookSearch');
        if (searchInput) {
          searchInput.addEventListener('input', function () {
            var term = this.value.trim().toLowerCase();
            document.querySelectorAll('#brsBooksTable tbody tr').forEach(function (row) {
              var titleCell = row.querySelector('.brs-book-title');
              if (!titleCell) {
                return;
              }
              row.style.display = titleCell.textContent.toLowerCase().indexOf(term) !== -1 ? '' : 'none';
            });
          });
        }

        document.querySelectorAll('.js-reserve-book-btn').forEach(function (button) {
          button.addEventListener('click', function () {
            document.getElementById('reserveBookId').value = this.getAttribute('data-book-id') || '';
            document.getElementById('reserveBookTitle').textContent = this.getAttribute('data-book-title') || 'None';
            document.getElementById('reserveBookStock').textContent = this.getAttribute('data-book-stock') || 'None';
          });
        });
      });
    })();
  </script>

<?php endif; ?>

<!-- ── My Reservations ───────────────────────────────────────── -->
<div class="card card-soft mt-3">
  <div class="card-body">
    <h5 class="mb-3"><i class="fas fa-history text-primary me-2"></i>My Reservations</h5>
    <?php if (! empty($myReservations)): ?>
      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0" id="brsMyReservationsTable">
          <thead><tr><th>Date</th><th class="text-end">Amount</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($myReservations as $row): ?>
              <?php
                $status = (string) ($row['status'] ?? 'Pending');
                $meta   = $statusMeta[$status] ?? ['color' => 'secondary', 'icon' => 'fa-circle', 'label' => $status];
              ?>
              <tr>
                <td><?= esc((string) ($row['reservation_date'] ?? '')) ?></td>
                <td class="text-end">&#8369;<?= esc(number_format((float) ($row['total_amount'] ?? 0), 2)) ?></td>
                <td><span class="badge bg-<?= $meta['color'] ?>"><i class="fas <?= $meta['icon'] ?> me-1"></i><?= esc($meta['label']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-muted mb-0">No book reservations found.</p>
    <?php endif; ?>
  </div>
</div>
