<?php
$activeTab = $activeTab ?? 'inventory';
$booksInventory = $booksInventory ?? [];
$pendingReservations = $pendingReservations ?? [];
$approvedReservations = $approvedReservations ?? [];
$transactionHistory = $transactionHistory ?? [];
$gradeLevels = $gradeLevels ?? [];
$pendingItemsMap = $pendingItemsMap ?? [];
$approvedItemsMap = $approvedItemsMap ?? [];
$supportsBookArchive = $supportsBookArchive ?? false;
?>

<div class="container">
  <div class="page-inner">
    <div class="book-mgmt-hero mb-4">
      <div>
        <div class="text-uppercase fw-semibold small text-white-50 mb-2">Admin Book Inventory</div>
        <h3 class="fw-bold mb-2 text-white">Book Reservation</h3>
        <p class="mb-0 text-white-75">Manage inventory, reservation requests, approvals, and transaction history in one page.</p>
      </div>
      <div class="book-mgmt-hero-chip">
        <i class="fas fa-book me-2"></i> Admin manages inventory &amp; reservations
      </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= esc((string) session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= esc((string) session()->getFlashdata('error')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <style>
      .book-mgmt-hero {
        background: linear-gradient(135deg, #1c1917 0%, #92400e 55%, #b45309 100%);
        color: #fff;
        border-radius: 24px;
        padding: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
      }

      .book-mgmt-hero-chip {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 999px;
        padding: 0.8rem 1rem;
        font-weight: 600;
        white-space: nowrap;
      }

      .book-tabs .nav-link {
        border-radius: 10px;
        font-weight: 600;
      }

      .book-tabs .nav-link.active {
        box-shadow: 0 6px 16px rgba(2, 48, 71, 0.18);
      }

      .book-card {
        border: 1px solid #e6edf5;
      }
    </style>

    <div class="card card-round book-card">
      <div class="card-header border-bottom-0 pb-0">
        <ul class="nav nav-pills book-tabs gap-2" id="bookTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'inventory' ? 'active' : '' ?>" id="book-inventory-tab" data-bs-toggle="pill" data-bs-target="#book-inventory-panel" type="button" role="tab" aria-controls="book-inventory-panel" aria-selected="<?= $activeTab === 'inventory' ? 'true' : 'false' ?>">Books Inventory</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'requests' ? 'active' : '' ?>" id="book-requests-tab" data-bs-toggle="pill" data-bs-target="#book-requests-panel" type="button" role="tab" aria-controls="book-requests-panel" aria-selected="<?= $activeTab === 'requests' ? 'true' : 'false' ?>">Book Reservation Requests</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'approved' ? 'active' : '' ?>" id="book-approved-tab" data-bs-toggle="pill" data-bs-target="#book-approved-panel" type="button" role="tab" aria-controls="book-approved-panel" aria-selected="<?= $activeTab === 'approved' ? 'true' : 'false' ?>">Approved Reservations</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'history' ? 'active' : '' ?>" id="book-history-tab" data-bs-toggle="pill" data-bs-target="#book-history-panel" type="button" role="tab" aria-controls="book-history-panel" aria-selected="<?= $activeTab === 'history' ? 'true' : 'false' ?>">Transaction History</button>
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

          <div class="tab-pane fade <?= $activeTab === 'approved' ? 'show active' : '' ?>" id="book-approved-panel" role="tabpanel" aria-labelledby="book-approved-tab" tabindex="0">
            <?= view('Admin/Book Reservation/tabs/approved_reservations', ['approvedReservations' => $approvedReservations, 'approvedItemsMap' => $approvedItemsMap]) ?>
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
      <div class="modal-header">
        <h5 class="modal-title">Reservation Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-2 mb-3">
          <div class="col-md-6"><small class="text-muted d-block">Reservation #</small><strong id="detailReservationId">-</strong></div>
          <div class="col-md-6"><small class="text-muted d-block">Status</small><strong id="detailStatus">-</strong></div>
          <div class="col-md-6"><small class="text-muted d-block">Student</small><span id="detailStudent">-</span></div>
          <div class="col-md-6"><small class="text-muted d-block">Parent</small><span id="detailParent">-</span></div>
          <div class="col-md-6"><small class="text-muted d-block">Reservation Date</small><span id="detailDate">-</span></div>
        </div>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead>
              <tr>
                <th>Book</th>
                <th>Qty</th>
                <th>Current Stock</th>
              </tr>
            </thead>
            <tbody id="detailItemsBody">
              <tr><td colspan="3" class="text-center text-muted py-3">No reserved items found.</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="addBookModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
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
          <button type="submit" class="btn btn-primary">Save Book</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  (function () {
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
        const reservationId = this.getAttribute('data-reservation-id') || '-';
        const status = this.getAttribute('data-status') || '-';
        const student = this.getAttribute('data-student') || '-';
        const parent = this.getAttribute('data-parent') || '-';
        const date = this.getAttribute('data-date') || '-';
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
        document.getElementById('detailDate').textContent = date;

        const body = document.getElementById('detailItemsBody');
        if (!body) {
          return;
        }

        if (items.length === 0) {
          body.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-3">No reserved items found.</td></tr>';
          return;
        }

        const escapeHtml = (value) => String(value)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#039;');

        body.innerHTML = items.map((item) => {
          const title = escapeHtml(item.book_title || 'Unknown Book');
          const quantity = Number(item.quantity || 0);
          const stock = Number(item.stock || 0);
          const lowStockClass = stock < quantity ? 'text-danger fw-semibold' : '';
          return '<tr>'
            + '<td>' + title + '</td>'
            + '<td>' + quantity + '</td>'
            + '<td class="' + lowStockClass + '">' + stock + '</td>'
            + '</tr>';
        }).join('');
      });
    });

    tabButtons.forEach((button) => {
      button.addEventListener('shown.bs.tab', function () {
        const tabMap = {
          'book-inventory-tab': 'inventory',
          'book-requests-tab': 'requests',
          'book-approved-tab': 'approved',
          'book-history-tab': 'history'
        };

        const nextTab = tabMap[this.id] || 'inventory';
        const nextUrl = new URL(window.location.href);
        nextUrl.searchParams.set('tab', nextTab);
        window.history.replaceState({}, '', nextUrl.toString());
      });
    });
  })();
</script>
