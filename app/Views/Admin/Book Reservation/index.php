<?php
$activeTab = $activeTab ?? 'inventory';
$booksInventory = $booksInventory ?? [];
$pendingReservations = $pendingReservations ?? [];
$transactionHistory = $transactionHistory ?? [];
$gradeLevels = $gradeLevels ?? [];
$pendingItemsMap = $pendingItemsMap ?? [];
$supportsBookArchive = $supportsBookArchive ?? false;
$summary = $summary ?? ['activeBooks' => 0, 'totalStock' => 0, 'lowStock' => 0, 'pendingRequests' => 0];
$searchQuery = $searchQuery ?? '';
$searchResults = $searchResults ?? [];
$selectedStudent = $selectedStudent ?? null;
$gradeBooks = $gradeBooks ?? [];
$alreadyReservedBookIds = $alreadyReservedBookIds ?? [];
$hasActiveSchoolYear = (bool) ($hasActiveSchoolYear ?? false);
?>

<div class="container">
  <div class="page-inner">
    <div class="book-mgmt-hero mb-4">
      <div class="book-hero-intro">
        <div class="book-hero-eyebrow">Admin &middot; Book Inventory</div>
        <h3 class="book-hero-title">Book Reservation</h3>
        <p class="book-hero-sub">Manage inventory, reservation requests, approvals, and transaction history in one place.</p>
      </div>
      <div class="book-hero-stats">
        <div class="book-stat">
          <span class="book-stat-value"><?= esc((string) $summary['activeBooks']) ?></span>
          <span class="book-stat-label">Titles</span>
        </div>
        <div class="book-stat">
          <span class="book-stat-value"><?= esc((string) $summary['totalStock']) ?></span>
          <span class="book-stat-label">Copies in Stock</span>
        </div>
        <div class="book-stat">
          <span class="book-stat-value <?= $summary['lowStock'] > 0 ? 'book-stat-warn' : 'book-stat-good' ?>"><?= esc((string) $summary['lowStock']) ?></span>
          <span class="book-stat-label">Low Stock</span>
        </div>
        <div class="book-stat">
          <span class="book-stat-value <?= $summary['pendingRequests'] > 0 ? 'book-stat-warn' : 'book-stat-good' ?>"><?= esc((string) $summary['pendingRequests']) ?></span>
          <span class="book-stat-label">Pending</span>
        </div>
      </div>
    </div>

    <?php if (! $hasActiveSchoolYear): ?>
      <div class="alert alert-warning d-flex align-items-center gap-2">
        <i class="fas fa-lock"></i>
        <div>
          No active school year — new reservations cannot be created until one is activated. Inventory, requests, and history remain viewable.
          <a href="<?= base_url('admin/academic-calendar') ?>" class="alert-link">Go to Academic Calendar</a>.
        </div>
      </div>
    <?php endif; ?>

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
      .book-mgmt-hero {
        background: linear-gradient(135deg, #0f172a 0%, #334155 55%, #0891b2 100%);
        color: #fff;
        border-radius: 20px;
        padding: 26px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 24px;
        box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
      }

      .book-hero-eyebrow {
        text-transform: uppercase;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 6px;
      }

      .book-hero-title { font-weight: 700; color: #fff; margin-bottom: 6px; text-wrap: balance; }
      .book-hero-sub { margin: 0; color: rgba(255, 255, 255, 0.82); max-width: 46ch; }

      .book-hero-stats { display: flex; gap: 10px; }

      .book-stat {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 14px;
        padding: 10px 16px;
        min-width: 82px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .book-stat-value {
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
        color: #fff;
      }

      .book-stat-value.book-stat-good { color: #86efac; }
      .book-stat-value.book-stat-warn { color: #fde68a; }

      .book-stat-label {
        text-transform: uppercase;
        font-size: 0.6rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: rgba(255, 255, 255, 0.7);
        margin-top: 2px;
        white-space: nowrap;
      }

      .book-tabs .nav-link {
        border-radius: 10px;
        font-weight: 600;
        color: #57534e;
      }

      .book-tabs .nav-link .badge {
        font-weight: 600;
        font-variant-numeric: tabular-nums;
      }

      .book-tabs .nav-link.active {
        background: #92400e;
        color: #fff;
        box-shadow: 0 6px 16px rgba(146, 64, 14, 0.28);
      }

      .book-tabs .nav-link.active .badge {
        background: rgba(255, 255, 255, 0.25) !important;
        color: #fff !important;
      }

      .book-card {
        border: 1px solid #ede4da;
        overflow: hidden;
      }

      .book-card > .card-header {
        background: linear-gradient(180deg, #fff7ed 0%, #ffffff 100%);
      }

      .book-modal-header {
        background: #fff7ed;
        border-bottom: 1px solid #fde8cf;
      }

      .book-btn-primary {
        background: #1572e8;
        border-color: #1572e8;
        color: #fff;
      }

      .book-btn-primary:hover,
      .book-btn-primary:focus {
        background: #0f5fc7;
        border-color: #0f5fc7;
        color: #fff;
      }

      .book-btn-primary:focus {
        box-shadow: 0 0 0 0.25rem rgba(21, 114, 232, 0.25);
      }

      .book-chip {
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.3rem 0.7rem;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        white-space: nowrap;
      }

      .book-chip-major { background: #ffedd5; color: #9a3412; }
      .book-chip-minor { background: #f5f5f4; color: #57534e; }
      .book-chip-active { background: #dcfce7; color: #15803d; }
      .book-chip-archived { background: #fee2e2; color: #b91c1c; }
      .book-chip-stock-ok { background: #dcfce7; color: #15803d; }
      .book-chip-stock-low { background: #fef3c7; color: #92400e; }
      .book-chip-stock-out { background: #fee2e2; color: #b91c1c; }
      .book-chip-pending { background: #fef3c7; color: #92400e; }
      .book-chip-approved { background: #dcfce7; color: #15803d; }
      .book-chip-rejected { background: #fee2e2; color: #b91c1c; }
      .book-chip-released { background: #dbeafe; color: #1d4ed8; }

      .book-row-actions .btn { border-radius: 8px; }

      .table thead th {
        background: #0f172a;
        color: #fff;
        border-bottom: 0;
      }

      @media (max-width: 767.98px) {
        .book-mgmt-hero { padding: 22px; }
        .book-hero-stats { width: 100%; justify-content: space-between; }
        .book-stat { flex: 1; min-width: 0; padding: 10px 6px; }
      }
    </style>

    <div class="card card-round book-card">
      <div class="card-header border-bottom-0 pb-0">
        <ul class="nav nav-pills book-tabs gap-2" id="bookTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'inventory' ? 'active' : '' ?>" id="book-inventory-tab" data-bs-toggle="pill" data-bs-target="#book-inventory-panel" type="button" role="tab" aria-controls="book-inventory-panel" aria-selected="<?= $activeTab === 'inventory' ? 'true' : 'false' ?>">
              <i class="fas fa-book me-1"></i> Books Inventory
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'requests' ? 'active' : '' ?>" id="book-requests-tab" data-bs-toggle="pill" data-bs-target="#book-requests-panel" type="button" role="tab" aria-controls="book-requests-panel" aria-selected="<?= $activeTab === 'requests' ? 'true' : 'false' ?>">
              <i class="fas fa-inbox me-1"></i> Reservation Requests
              <?php if ($summary['pendingRequests'] > 0): ?>
                <span class="badge bg-warning text-dark ms-1"><?= esc((string) $summary['pendingRequests']) ?></span>
              <?php endif; ?>
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'walkin' ? 'active' : '' ?>" id="book-walkin-tab" data-bs-toggle="pill" data-bs-target="#book-walkin-panel" type="button" role="tab" aria-controls="book-walkin-panel" aria-selected="<?= $activeTab === 'walkin' ? 'true' : 'false' ?>">
              <i class="fas fa-user-plus me-1"></i> Walk-in Reservation
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'history' ? 'active' : '' ?>" id="book-history-tab" data-bs-toggle="pill" data-bs-target="#book-history-panel" type="button" role="tab" aria-controls="book-history-panel" aria-selected="<?= $activeTab === 'history' ? 'true' : 'false' ?>">
              <i class="fas fa-history me-1"></i> Transaction History
            </button>
          </li>
        </ul>
      </div>

      <div class="card-body">
        <div class="tab-content" id="bookTabContent">
          <div class="tab-pane fade <?= $activeTab === 'inventory' ? 'show active' : '' ?>" id="book-inventory-panel" role="tabpanel" aria-labelledby="book-inventory-tab" tabindex="0">
            <?= view('Admin/Book Reservation/tabs/books_inventory', ['booksInventory' => $booksInventory, 'gradeLevels' => $gradeLevels, 'supportsBookArchive' => $supportsBookArchive]) ?>
          </div>

          <div class="tab-pane fade <?= $activeTab === 'requests' ? 'show active' : '' ?>" id="book-requests-panel" role="tabpanel" aria-labelledby="book-requests-tab" tabindex="0">
            <?= view('Admin/Book Reservation/tabs/reservation_requests', ['pendingReservations' => $pendingReservations, 'pendingItemsMap' => $pendingItemsMap]) ?>
          </div>

          <div class="tab-pane fade <?= $activeTab === 'walkin' ? 'show active' : '' ?>" id="book-walkin-panel" role="tabpanel" aria-labelledby="book-walkin-tab" tabindex="0">
            <?= view('Admin/Book Reservation/tabs/walkin_reservation', [
              'searchQuery' => $searchQuery,
              'searchResults' => $searchResults,
              'selectedStudent' => $selectedStudent,
              'gradeBooks' => $gradeBooks,
              'alreadyReservedBookIds' => $alreadyReservedBookIds,
            ]) ?>
          </div>

          <div class="tab-pane fade <?= $activeTab === 'history' ? 'show active' : '' ?>" id="book-history-panel" role="tabpanel" aria-labelledby="book-history-tab" tabindex="0">
            <?= view('Admin/Book Reservation/tabs/transaction_history', ['transactionHistory' => $transactionHistory]) ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="reservationDetailsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header book-modal-header">
        <h5 class="modal-title">Reservation Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-2 mb-3">
          <div class="col-md-6"><small class="text-muted d-block">Reservation #</small><strong id="detailReservationId">-</strong></div>
          <div class="col-md-6"><small class="text-muted d-block">Status</small><strong id="detailStatus">-</strong></div>
          <div class="col-md-6"><small class="text-muted d-block">Student</small><span id="detailStudent">-</span></div>
          <div class="col-md-6"><small class="text-muted d-block">Parent</small><span id="detailParent">-</span></div>
          <div class="col-md-6"><small class="text-muted d-block">Parent Contact</small><span id="detailParentContact">-</span></div>
          <div class="col-md-6"><small class="text-muted d-block">Reservation Date</small><span id="detailDate">-</span></div>
          <div class="col-md-6"><small class="text-muted d-block">Source</small><span id="detailSource">-</span></div>
        </div>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead>
              <tr>
                <th>Book</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Amount</th>
                <th>Current Stock</th>
              </tr>
            </thead>
            <tbody id="detailItemsBody">
              <tr><td colspan="5" class="text-center text-muted py-3">No reserved items found.</td></tr>
            </tbody>
            <tfoot>
              <tr>
                <th colspan="3" class="text-end">Total Amount</th>
                <th id="detailTotalAmount">0.00</th>
                <th></th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="addBookModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header book-modal-header">
        <h5 class="modal-title" id="addBookModalLabel">Add Book</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="addBookForm" method="post" action="<?= base_url('admin/book-reservation/books/store') ?>">
        <?= csrf_field() ?>
        <div class="modal-body row g-3">
          <div class="col-md-6">
            <label class="form-label">Book Title</label>
            <input type="text" name="book_title" class="form-control" placeholder="e.g. Mathematics 10" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Category</label>
            <select class="form-select" name="category" required>
              <option value="Major">Major</option>
              <option value="Minor">Minor</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="0" min="0" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Price</label>
            <input type="number" name="price" step="0.01" min="0" class="form-control" placeholder="0.00" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Grade Level</label>
            <input type="text" id="addBookGradeLevelLabel" class="form-control" disabled>
            <input type="hidden" id="addBookGradeLevel" name="grade_level_id" value="">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn book-btn-primary">Save Book</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  (function () {
   window.addEventListener('load', function () {
    const tabButtons = document.querySelectorAll('#bookTabs button[data-bs-toggle="pill"]');
    const editButtons = document.querySelectorAll('.js-book-edit-btn');
    const editBookModalElement = document.getElementById('editBookModal');
    const detailButtons = document.querySelectorAll('.js-reservation-detail-btn');
    const addBookButtons = document.querySelectorAll('.js-add-book-btn');
    const addBookForm = document.getElementById('addBookForm');
    const addBookGradeLevelInput = document.getElementById('addBookGradeLevel');
    const addBookGradeLevelLabel = document.getElementById('addBookGradeLevelLabel');
    const addBookModalLabel = document.getElementById('addBookModalLabel');

    addBookButtons.forEach((button) => {
      button.addEventListener('click', function () {
        const gradeLevelId = this.getAttribute('data-grade-level-id') || '';
        const gradeName = this.getAttribute('data-grade-name') || '';

        if (addBookModalLabel) addBookModalLabel.textContent = gradeName ? 'Add Book — ' + gradeName : 'Add Book';
        if (addBookForm) addBookForm.reset();
        if (addBookGradeLevelInput) addBookGradeLevelInput.value = gradeLevelId;
        if (addBookGradeLevelLabel) addBookGradeLevelLabel.value = gradeName;
      });
    });

    if (editBookModalElement) {
      const editBookModal = new bootstrap.Modal(editBookModalElement);
      const editForm = document.getElementById('editBookForm');
      const editBookIdInput = document.getElementById('editBookId');
      const editBookTitleInput = document.getElementById('editBookTitle');
      const editBookCategoryInput = document.getElementById('editBookCategory');
      const editBookGradeInput = document.getElementById('editBookGradeLevel');
      const editBookPriceInput = document.getElementById('editBookPrice');
      const editBookStockInput = document.getElementById('editBookStock');

      editButtons.forEach((button) => {
        button.addEventListener('click', function () {
          const bookId = this.getAttribute('data-book-id') || '';
          const bookTitle = this.getAttribute('data-book-title') || '';
          const category = this.getAttribute('data-book-category') || '';
          const gradeLevelId = this.getAttribute('data-book-grade-level-id') || '';
          const price = this.getAttribute('data-book-price') || '';
          const stock = this.getAttribute('data-book-stock') || '';

          if (editBookIdInput) editBookIdInput.value = bookId;
          if (editBookTitleInput) editBookTitleInput.value = bookTitle;
          if (editBookCategoryInput) editBookCategoryInput.value = category;
          if (editBookGradeInput) editBookGradeInput.value = gradeLevelId;
          if (editBookPriceInput) editBookPriceInput.value = price;
          if (editBookStockInput) editBookStockInput.value = stock;
          if (editForm) editForm.action = '<?= base_url('admin/book-reservation/books/update') ?>/' + bookId;

          editBookModal.show();
        });
      });
    }

    detailButtons.forEach((button) => {
      button.addEventListener('click', function () {
        const reservationId = this.getAttribute('data-reservation-id') || 'None';
        const status = this.getAttribute('data-status') || 'None';
        const student = this.getAttribute('data-student') || 'None';
        const parent = this.getAttribute('data-parent') || 'None';
        const parentContact = this.getAttribute('data-parent-contact') || '';
        const date = this.getAttribute('data-date') || 'None';
        const source = this.getAttribute('data-source') || 'Online';
        const itemsJson = this.getAttribute('data-items') || '[]';
        let items = [];

        try {
          items = JSON.parse(itemsJson);
          if (!Array.isArray(items)) {
            items = [];
          }
        } catch (error) {
          items = [];
        }

        document.getElementById('detailReservationId').textContent = '#' + reservationId;
        document.getElementById('detailStatus').textContent = status;
        document.getElementById('detailStudent').textContent = student;
        document.getElementById('detailParent').textContent = parent;
        document.getElementById('detailParentContact').textContent = parentContact || 'None';
        document.getElementById('detailDate').textContent = date;
        document.getElementById('detailSource').textContent = source;

        const body = document.getElementById('detailItemsBody');
        const totalCell = document.getElementById('detailTotalAmount');
        if (!body) {
          return;
        }

        if (items.length === 0) {
          body.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">No reserved items found.</td></tr>';
          if (totalCell) totalCell.textContent = '0.00';
          return;
        }

        const escapeHtml = (value) => String(value)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#039;');

        let totalAmount = 0;

        body.innerHTML = items.map((item) => {
          const title = escapeHtml(item.book_title || 'Unknown Book');
          const quantity = Number(item.quantity || 0);
          const price = Number(item.price || 0);
          const amount = quantity * price;
          const stock = Number(item.stock || 0);
          const lowStockClass = stock < quantity ? 'text-danger fw-semibold' : '';
          totalAmount += amount;
          return '<tr>'
            + '<td>' + title + '</td>'
            + '<td>' + quantity + '</td>'
            + '<td>' + price.toFixed(2) + '</td>'
            + '<td>' + amount.toFixed(2) + '</td>'
            + '<td class="' + lowStockClass + '">' + stock + '</td>'
            + '</tr>';
        }).join('');

        if (totalCell) totalCell.textContent = totalAmount.toFixed(2);
      });
    });

    tabButtons.forEach((button) => {
      button.addEventListener('shown.bs.tab', function () {
        const tabMap = {
          'book-inventory-tab': 'inventory',
          'book-requests-tab': 'requests',
          'book-walkin-tab': 'walkin',
          'book-history-tab': 'history'
        };

        const nextTab = tabMap[this.id] || 'inventory';
        const nextUrl = new URL(window.location.href);
        nextUrl.searchParams.set('tab', nextTab);
        window.history.replaceState({}, '', nextUrl.toString());
      });
    });
   });
  })();
</script>
