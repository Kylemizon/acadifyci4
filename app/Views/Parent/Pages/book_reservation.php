<?php
$linkedChildren   = $datasets['linkedChildren'] ?? [];
$selectedChild    = $datasets['selectedChild'] ?? null;
$gradeLevels      = $datasets['gradeLevels'] ?? [];
$selectedGrade    = $datasets['selectedGrade'] ?? null;
$books            = $datasets['books'] ?? [];
$bookReservations = $datasets['bookReservations'] ?? [];

$selectedChildId       = (int) ($selectedChild['student_id'] ?? 0);
$selectedChildGradeId  = (int) ($selectedChild['grade_level_id'] ?? 0);
$selectedChildName     = trim((string) (($selectedChild['first_name'] ?? '') . ' ' . ($selectedChild['last_name'] ?? '')));

$statusMeta = [
    'Pending'          => ['color' => 'warning', 'icon' => 'fa-hourglass-half', 'label' => 'Waiting for Payment'],
    'Approved'         => ['color' => 'primary', 'icon' => 'fa-thumbs-up',      'label' => 'Approved'],
    'Ready for Pickup' => ['color' => 'info',    'icon' => 'fa-box-open',       'label' => 'Ready for Pickup'],
    'Released'         => ['color' => 'success', 'icon' => 'fa-book-open',      'label' => 'Released'],
    'Rejected'         => ['color' => 'danger',  'icon' => 'fa-times-circle',   'label' => 'Rejected'],
];

if (! function_exists('parentBookGradeTier')) {
    function parentBookGradeTier(string $gradeName): string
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
  .brs-guide { border: 1px solid #bee3f8; border-radius: 14px; background: #f0f9ff; overflow: hidden; }
  .brs-guide summary {
    cursor: pointer;
    list-style: none;
    padding: 0.9rem 1.1rem;
    font-weight: 700;
    color: #023047;
    display: flex;
    align-items: center;
    gap: 0.6rem;
  }
  .brs-guide summary::-webkit-details-marker { display: none; }
  .brs-guide summary .brs-guide-chevron { margin-left: auto; transition: transform 0.2s ease; color: #219ebc; }
  .brs-guide[open] summary .brs-guide-chevron { transform: rotate(180deg); }
  .brs-guide-body { padding: 0 1.1rem 1.1rem; }
  .brs-guide-steps {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 0.85rem;
  }
  .brs-guide-step {
    background: #fff;
    border: 1px solid #dbeefb;
    border-radius: 12px;
    padding: 0.85rem;
    display: flex;
    gap: 0.7rem;
    align-items: flex-start;
  }
  .brs-guide-step-num {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #023047;
    color: #fff;
    font-weight: 700;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
  }
  .brs-guide-step-title { font-weight: 700; color: #23495f; font-size: 0.88rem; margin-bottom: 0.15rem; }
  .brs-guide-step-text { font-size: 0.8rem; color: #5f7d90; margin: 0; }
  .brs-guide-note {
    margin-top: 0.85rem;
    font-size: 0.8rem;
    color: #23495f;
    background: #fff8e1;
    border: 1px solid #ffe6a3;
    border-radius: 10px;
    padding: 0.6rem 0.85rem;
    display: flex;
    gap: 0.5rem;
    align-items: flex-start;
  }

  .child-pill-link {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: #f8fbfd;
    border: 1px solid #e2edf3;
    border-radius: 999px;
    padding: 0.35rem 0.85rem 0.35rem 0.35rem;
    font-size: 0.82rem;
    color: #23495f;
    text-decoration: none;
  }
  .child-pill-link .avatar-circle {
    width: 26px; height: 26px; font-size: 0.75rem;
    border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;
    font-weight: 700; background: #e9f4fa; color: #023047;
  }
  .child-pill-link.active { border-color: #023047; background: #023047; color: #fff; }
  .child-pill-link.active .avatar-circle { background: rgba(255,255,255,0.85); }

  #brsTable thead th { background: #023047; color: #fff; border-bottom: 0; font-weight: 600; }
  #brsTable tbody tr:nth-child(even) { background: #f8fbfd; }
  #brsTable tbody tr:hover { background: #e9f4fa; }

  .brs-grade-card { border: 1px solid #e2edf3; border-radius: 14px; height: 100%; display: flex; flex-direction: column; overflow: hidden; }
  .brs-grade-card .brs-grade-accent { height: 6px; }
  .brs-tier-kinder .brs-grade-accent { background: #3b82f6; }
  .brs-tier-elementary .brs-grade-accent { background: #16a34a; }
  .brs-tier-junior .brs-grade-accent { background: #f97316; }
  .brs-tier-senior .brs-grade-accent { background: #9333ea; }
  .brs-tier-kinder .brs-grade-icon { background: #dbeafe; color: #1d4ed8; }
  .brs-tier-elementary .brs-grade-icon { background: #dcfce7; color: #15803d; }
  .brs-tier-junior .brs-grade-icon { background: #ffedd5; color: #c2410c; }
  .brs-tier-senior .brs-grade-icon { background: #f3e8ff; color: #7e22ce; }
  .brs-grade-icon { width: 44px; height: 44px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.15rem; }
  .brs-grade-body { padding: 1rem 1.1rem 1.1rem; flex: 1; display: flex; flex-direction: column; }
  .brs-grade-stats { margin: 0.85rem 0; display: flex; flex-direction: column; gap: 0.25rem; font-size: 0.85rem; color: #5f7d90; }
  .brs-grade-stats strong { color: #23495f; }
  .brs-chip { border-radius: 999px; font-size: 0.72rem; font-weight: 600; padding: 0.3rem 0.7rem; display: inline-flex; align-items: center; gap: 0.35rem; white-space: nowrap; }
  .brs-chip-major { background: #ffedd5; color: #9a3412; }
  .brs-chip-minor { background: #f5f5f4; color: #57534e; }
  .brs-chip-stock-ok { background: #dcfce7; color: #15803d; }
  .brs-chip-stock-low { background: #fef3c7; color: #92400e; }
  .brs-chip-stock-out { background: #fee2e2; color: #b91c1c; }
  .brs-grade-card-locked { opacity: 0.6; filter: grayscale(0.5); }
  .brs-grade-card-own { box-shadow: 0 0 0 2px #16a34a; }
  .brs-own-badge { background: #dcfce7; color: #15803d; font-size: 0.68rem; font-weight: 700; padding: 0.2rem 0.55rem; border-radius: 999px; display: inline-flex; align-items: center; gap: 0.3rem; }
  .brs-locked-note { font-size: 0.78rem; color: #8fa7b8; display: flex; align-items: center; gap: 0.35rem; }
  #brsBooksTable thead th { background: #023047; color: #fff; border-bottom: 0; font-weight: 600; white-space: nowrap; }
  #brsBooksTable tbody tr:nth-child(even) { background: #f8fbfd; }
  #brsBooksTable tbody tr:hover { background: #e9f4fa; }
  #brsBooksTable tbody td { border-color: #eef4f8; }
</style>

<!-- ── Guide ─────────────────────────────────────────────────────── -->
<details class="brs-guide mb-3" open>
  <summary>
    <i class="fas fa-question-circle"></i> How to Reserve a Book for Your Child
    <i class="fas fa-chevron-down brs-guide-chevron"></i>
  </summary>
  <div class="brs-guide-body">
    <div class="brs-guide-steps">
      <?php if (count($linkedChildren) > 1): ?>
        <div class="brs-guide-step">
          <span class="brs-guide-step-num">1</span>
          <div>
            <div class="brs-guide-step-title">Pick your child</div>
            <p class="brs-guide-step-text">Tap your child's name above the book list if you have more than one enrolled.</p>
          </div>
        </div>
      <?php endif; ?>
      <div class="brs-guide-step">
        <span class="brs-guide-step-num"><?= count($linkedChildren) > 1 ? '2' : '1' ?></span>
        <div>
          <div class="brs-guide-step-title">Browse the books</div>
          <p class="brs-guide-step-text">You'll only see books for your child's own grade level — this is done automatically.</p>
        </div>
      </div>
      <div class="brs-guide-step">
        <span class="brs-guide-step-num"><?= count($linkedChildren) > 1 ? '3' : '2' ?></span>
        <div>
          <div class="brs-guide-step-title">Tap "Reserve"</div>
          <p class="brs-guide-step-text">Click the Reserve button next to the book, then confirm in the pop-up window.</p>
        </div>
      </div>
      <div class="brs-guide-step">
        <span class="brs-guide-step-num"><?= count($linkedChildren) > 1 ? '4' : '3' ?></span>
        <div>
          <div class="brs-guide-step-title">Wait for approval</div>
          <p class="brs-guide-step-text">The school reviews it. Check the status below: Released (ready for pickup).</p>
        </div>
      </div>
    </div>
    <div class="brs-guide-note">
      <i class="fas fa-info-circle mt-1"></i>
      <span>Need help? Visit the school office — they can walk you through this on your phone.</span>
    </div>
  </div>
</details>

<?php if (empty($selectedChild)): ?>
  <div class="card card-soft">
    <div class="card-body text-center text-muted py-4">
      <i class="fas fa-user-graduate fa-2x mb-2 d-block"></i>
      No child is linked to your account yet, so book reservation isn't available. Please contact the registrar.
    </div>
  </div>
  <?php return; endif; ?>

<!-- ── Child Selector ────────────────────────────────────────────── -->
<?php if (count($linkedChildren) > 1): ?>
  <div class="card card-soft mb-3">
    <div class="card-body py-2 d-flex flex-wrap align-items-center gap-2">
      <span class="small text-muted me-1">Reserving for:</span>
      <?php foreach ($linkedChildren as $item): ?>
        <?php
          $itemId = (int) ($item['student_id'] ?? 0);
          $isActive = $itemId === $selectedChildId;
        ?>
        <a href="<?= site_url('parent/book-reservation') . '?child=' . $itemId ?>" class="child-pill-link <?= $isActive ? 'active' : '' ?>">
          <span class="avatar-circle"><?= esc(strtoupper(substr((string) ($item['first_name'] ?? 'C'), 0, 1))) ?></span>
          <?= esc(trim((string) (($item['first_name'] ?? '') . ' ' . ($item['last_name'] ?? '')))) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>

<!-- ── Browse / Reserve ──────────────────────────────────────────── -->
<?php if ($selectedGrade === null): ?>

  <?php if ($selectedChildGradeId <= 0): ?>
    <div class="alert alert-warning d-flex align-items-center gap-2 mb-3" role="alert">
      <i class="fas fa-exclamation-triangle"></i>
      <?= esc($selectedChildName ?: 'This child') ?>'s grade level is not set on their record yet, so book reservation is unavailable. Please contact the registrar.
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
          $tier = parentBookGradeTier($gradeName);
          $isOwnGrade = $selectedChildGradeId > 0 && $gradeId === $selectedChildGradeId;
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
                  <span class="brs-own-badge"><i class="fas fa-check"></i> <?= esc($selectedChildName ?: 'Your child') ?></span>
                <?php endif; ?>
              </div>
              <div class="brs-grade-stats">
                <div><strong><?= esc((string) ($grade['active_books'] ?? 0)) ?></strong> Books Available</div>
                <div>Total Stock: <strong><?= esc((string) ($grade['total_stock'] ?? 0)) ?></strong> Copies</div>
              </div>
              <?php if ($isOwnGrade): ?>
                <a href="<?= site_url('parent/book-reservation') ?>?child=<?= $selectedChildId ?>&grade=<?= $gradeId ?>" class="btn btn-primary mt-auto">View Books</a>
              <?php else: ?>
                <button type="button" class="btn btn-outline-secondary mt-auto" disabled>
                  <i class="fas fa-lock"></i> View Books
                </button>
                <div class="brs-locked-note mt-2"><i class="fas fa-info-circle"></i> Only available for <?= esc($selectedChildName ?: "your child's") ?> own grade level</div>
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
      <li class="breadcrumb-item"><a href="<?= site_url('parent/book-reservation') ?>?child=<?= $selectedChildId ?>">Book Reservation</a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= esc($gradeName) ?> Books</li>
    </ol>
  </nav>

  <div class="card card-soft">
    <div class="card-body">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <h5 class="mb-0"><?= esc($gradeName) ?> Books for <?= esc($selectedChildName ?: 'your child') ?></h5>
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
        <form method="post" action="<?= site_url('parent/book-reservation/reserve') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="book_id" id="reserveBookId" value="">
          <input type="hidden" name="grade_level_id" value="<?= $gradeId ?>">
          <input type="hidden" name="child_id" value="<?= $selectedChildId ?>">
          <div class="modal-body">
            <p class="mb-1"><span class="text-muted">For:</span> <strong><?= esc($selectedChildName ?: 'Your child') ?></strong></p>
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

<!-- ── Reservation History ───────────────────────────────────────── -->
<div class="card card-soft mt-3">
  <div class="card-body">
    <h5 class="mb-3"><i class="fas fa-history text-primary me-2"></i>Reservation History</h5>
    <?php if (! empty($bookReservations)): ?>
      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0" id="brsTable">
          <thead><tr><th>Date</th><th>Student</th><th class="text-end">Amount</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($bookReservations as $row): ?>
              <?php
                $status = (string) ($row['status'] ?? 'Pending');
                $meta   = $statusMeta[$status] ?? ['color' => 'secondary', 'icon' => 'fa-circle', 'label' => $status];
              ?>
              <tr>
                <td><?= esc((string) ($row['reservation_date'] ?? '')) ?></td>
                <td><?= esc(trim((string) (($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')))) ?></td>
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
