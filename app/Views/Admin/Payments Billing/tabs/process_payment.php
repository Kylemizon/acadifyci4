<?php
$searchQuery      = $searchQuery ?? '';
$searchResults    = $searchResults ?? [];
$selectedStudent  = $selectedStudent ?? null;
$billing          = $billing ?? null;
$categories       = $categories ?? [];
$assessmentItems  = $assessmentItems ?? [];
$reservationRows  = $reservationRows ?? [];
$paymentMethods   = $paymentMethods ?? ['Cash', 'GCash'];

$studentId = (int) ($selectedStudent['student_id'] ?? 0);
$studentName = trim((string) (($selectedStudent['first_name'] ?? '') . ' ' . ($selectedStudent['last_name'] ?? '')));
$gradeSection = trim((string) (($selectedStudent['grade_name'] ?? '') . ' - ' . ($selectedStudent['section_name'] ?? '')), ' -');

$schoolFeesTotal = ($categories['Miscellaneous']['total_amount'] ?? 0) + ($categories['Other']['total_amount'] ?? 0);
$bookReservationTotal = $categories['Book Reservation']['total_amount'] ?? 0;
?>

<style>
  .pp-search-form .form-control { max-width: 420px; }
  .pp-result-row { cursor: pointer; }
  .pp-result-row:hover { background: #f8fbff; }
  .pp-student-card { border: 1px solid #e2e8f0; border-radius: 14px; padding: 1.1rem 1.3rem; background: linear-gradient(135deg, #eef2ff 0%, #ffffff 100%); }
  .pp-fee-card { border: 1px solid #e2e8f0; border-radius: 14px; padding: 1rem 1.2rem; height: 100%; }
  .pp-fee-card h6 { color: #4338ca; font-weight: 700; }
  .pp-fee-line { display: flex; justify-content: space-between; font-size: 0.9rem; padding: 0.25rem 0; border-bottom: 1px dashed #eef0f4; }
  .pp-balance-box { background: #fff1f2; border: 1px solid #fecdd3; border-radius: 14px; padding: 1rem 1.2rem; text-align: center; }
  .pp-balance-box .value { font-size: 1.8rem; font-weight: 800; color: #be123c; }
  .pp-category-option { border: 2px solid #e2e8f0; border-radius: 12px; padding: 0.7rem 1rem; cursor: pointer; display: flex; align-items: center; gap: 0.6rem; }
  .pp-category-option.active { border-color: #4338ca; background: #eef2ff; }
  #ppChargesTable thead th { background: #0f172a; color: #fff; }
</style>

<form class="pp-search-form d-flex gap-2 mb-3" method="get" action="<?= base_url('admin/payments-billing') ?>">
  <input type="hidden" name="tab" value="process">
  <input type="text" name="q" class="form-control" placeholder="Search by name, student no., LRN, parent name, or reservation #" value="<?= esc($searchQuery) ?>">
  <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i>Search</button>
  <?php if ($studentId > 0): ?>
    <a href="<?= base_url('admin/payments-billing?tab=process') ?>" class="btn btn-outline-secondary">Clear</a>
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
                <tr class="pp-result-row" onclick="window.location='<?= base_url('admin/payments-billing') ?>?tab=process&student_id=<?= $resultId ?>&q=<?= urlencode($searchQuery) ?>'">
                  <td><?= esc((string) ($result['student_no'] ?? 'None')) ?></td>
                  <td class="fw-semibold"><?= esc(trim((string) (($result['first_name'] ?? '') . ' ' . ($result['last_name'] ?? '')))) ?></td>
                  <td><?= esc(trim((string) (($result['grade_name'] ?? '') . ' - ' . ($result['section_name'] ?? '')), ' -') ?: 'None') ?></td>
                  <td class="text-end"><span class="btn btn-sm btn-primary">Select</span></td>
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
        <i class="fas fa-search fa-2x mb-3 d-block"></i>
        Search for a student above to process a payment.
      </div>
    </div>
  <?php endif; ?>
<?php else: ?>

  <!-- Step 2 result / Step 3: Student Info -->
  <div class="pp-student-card mb-3">
    <div class="row g-2">
      <div class="col-md-3"><small class="text-muted d-block">Student Name</small><strong><?= esc($studentName ?: 'None') ?></strong></div>
      <div class="col-md-3"><small class="text-muted d-block">Grade &amp; Section</small><strong><?= esc($gradeSection ?: 'None') ?></strong></div>
      <div class="col-md-3"><small class="text-muted d-block">School Year</small><strong><?= esc((string) ($billing['school_year'] ?? 'None')) ?></strong></div>
      <div class="col-md-3"><small class="text-muted d-block">Parent/Guardian</small><strong><?= esc((string) ($selectedStudent['parent_name'] ?? 'None')) ?></strong><?php if (! empty($selectedStudent['parent_contact'])): ?><div class="text-muted small"><?= esc((string) $selectedStudent['parent_contact']) ?></div><?php endif; ?></div>
    </div>
  </div>

  <!-- Step 3: Billing Details -->
  <div class="row g-3 mb-3">
    <div class="col-md-4">
      <div class="pp-fee-card">
        <h6><i class="fas fa-school me-1"></i>School Fees</h6>
        <div class="pp-fee-line"><span><i class="fas fa-check-circle text-success me-1"></i>Miscellaneous Fee</span><strong>&#8369;<?= esc(number_format((float) ($categories['Miscellaneous']['total_amount'] ?? 0), 2)) ?></strong></div>
        <div class="pp-fee-line"><span><i class="fas fa-check-circle text-success me-1"></i>Other Fee</span><strong>&#8369;<?= esc(number_format((float) ($categories['Other']['total_amount'] ?? 0), 2)) ?></strong></div>
        <div class="pp-fee-line border-0 fw-bold"><span>Subtotal</span><span>&#8369;<?= esc(number_format($schoolFeesTotal, 2)) ?></span></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="pp-fee-card">
        <h6><i class="fas fa-book me-1"></i>Book Reservation</h6>
        <?php if (empty($reservationRows)): ?>
          <p class="text-muted small mb-0">No unpaid book reservations.</p>
        <?php else: ?>
          <?php foreach ($reservationRows as $row): ?>
            <div class="pp-fee-line"><span><?= esc((string) ($row['book_titles'] ?? ('Reservation #' . $row['reservation_id']))) ?></span><strong>&#8369;<?= esc(number_format((float) ($row['total_amount'] ?? 0), 2)) ?></strong></div>
          <?php endforeach; ?>
          <div class="pp-fee-line border-0 fw-bold"><span>Subtotal</span><span>&#8369;<?= esc(number_format($bookReservationTotal, 2)) ?></span></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-md-4">
      <div class="pp-balance-box h-100 d-flex flex-column justify-content-center">
        <div class="text-muted small text-uppercase fw-semibold">Outstanding Balance</div>
        <div class="value">&#8369;<?= esc(number_format((float) ($billing['remaining_balance'] ?? 0), 2)) ?></div>
        <div class="text-muted small">of &#8369;<?= esc(number_format((float) ($billing['total_fees'] ?? 0), 2)) ?> total due</div>
      </div>
    </div>
  </div>

  <?php if (empty($assessmentItems)): ?>
    <div class="alert alert-warning">No fees have been assessed for this student yet. Add a Miscellaneous fee in the Student Billing tab first.</div>
  <?php elseif ((string) ($billing['payment_status'] ?? '') === 'Paid'): ?>
    <div class="alert alert-success d-flex align-items-center gap-2"><i class="fas fa-check-circle"></i>This billing has already been paid.</div>
  <?php else: ?>

  <form method="post" action="<?= base_url('admin/payments-billing/process-payment') ?>" id="processPaymentForm">
    <?= csrf_field() ?>
    <input type="hidden" name="student_id" value="<?= $studentId ?>">
    <input type="hidden" name="billing_id" value="<?= (int) ($billing['billing_id'] ?? 0) ?>">

    <!-- Step 4: Select Payment Category -->
    <div class="card shadow-none border mb-3">
      <div class="card-body">
        <h6 class="fw-semibold mb-3">Select Payment Category</h6>
        <div class="row g-2" id="ppCategoryOptions">
          <div class="col-6 col-md-3">
            <label class="pp-category-option w-100">
              <input type="radio" name="pp_category" value="Miscellaneous" class="form-check-input mt-0">
              <span>Miscellaneous Fee</span>
            </label>
          </div>
          <div class="col-6 col-md-3">
            <label class="pp-category-option w-100">
              <input type="radio" name="pp_category" value="Other" class="form-check-input mt-0">
              <span>Other Fee</span>
            </label>
          </div>
          <div class="col-6 col-md-3">
            <label class="pp-category-option w-100">
              <input type="radio" name="pp_category" value="Book Reservation" class="form-check-input mt-0">
              <span>Book Reservation</span>
            </label>
          </div>
          <div class="col-6 col-md-3">
            <label class="pp-category-option w-100">
              <input type="radio" name="pp_category" value="Combined" class="form-check-input mt-0" checked>
              <span>Combined Payment</span>
            </label>
          </div>
        </div>
      </div>
    </div>

    <!-- Step 5: Review Charges -->
    <div class="card shadow-none border mb-3">
      <div class="card-body">
        <h6 class="fw-semibold mb-3">Review Charges</h6>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0" id="ppChargesTable">
            <thead>
              <tr><th>Description</th><th>Category</th><th class="text-end">Amount</th></tr>
            </thead>
            <tbody>
              <?php foreach ($assessmentItems as $item): ?>
                <tr data-category="<?= esc((string) $item['category'], 'attr') ?>" data-amount="<?= esc((string) $item['net_amount'], 'attr') ?>">
                  <td>
                    <input type="checkbox" class="d-none pp-item-checkbox" name="item_ids[]" value="<?= (int) $item['item_id'] ?>" checked>
                    <?= esc((string) $item['description']) ?>
                  </td>
                  <td><span class="badge bg-secondary-subtle text-secondary"><?= esc((string) $item['category']) ?></span></td>
                  <td class="text-end">&#8369;<?= esc(number_format((float) $item['net_amount'], 2)) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr>
                <th colspan="2" class="text-end">Selected Total</th>
                <th class="text-end" id="ppSelectedTotal">&#8369;0.00</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

    <!-- Step 6: Enter Payment -->
    <div class="card shadow-none border mb-3">
      <div class="card-body">
        <h6 class="fw-semibold mb-3">Enter Payment</h6>

        <div class="mb-3">
          <label class="form-label d-block">Payment Type</label>
          <div class="btn-group" role="group">
            <input type="radio" class="btn-check" name="payment_type" id="ppTypeFull" value="full" autocomplete="off">
            <label class="btn btn-outline-success" for="ppTypeFull"><i class="fas fa-check-circle me-1"></i>Fully Paid</label>

            <input type="radio" class="btn-check" name="payment_type" id="ppTypePartial" value="partial" autocomplete="off" checked>
            <label class="btn btn-outline-warning" for="ppTypePartial"><i class="fas fa-hourglass-half me-1"></i>Partial</label>
          </div>
        </div>

        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Payment Amount</label>
            <input type="number" name="amount" id="ppAmountInput" class="form-control" min="0.01" step="0.01" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Payment Method</label>
            <select name="payment_method" class="form-select" required>
              <?php foreach ($paymentMethods as $method): ?>
                <option value="<?= esc($method) ?>"><?= esc($method) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Payment Date</label>
            <input type="date" name="payment_date" class="form-control bg-light" value="<?= esc(date('Y-m-d')) ?>" readonly required>
            <small class="text-muted">Always today's date.</small>
          </div>
          <div class="col-md-4" id="ppDueDateWrap">
            <label class="form-label">Due Date for Remaining Balance</label>
            <input type="date" name="due_date" id="ppDueDateInput" class="form-control" min="<?= esc(date('Y-m-d')) ?>">
          </div>
          <div class="col-md-8">
            <label class="form-label">Remarks (Optional)</label>
            <input type="text" name="remarks" class="form-control" placeholder="Cashier remarks...">
          </div>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end">
      <button type="button" class="btn btn-primary btn-lg" id="ppConfirmTrigger"><i class="fas fa-credit-card me-1"></i>Process Payment</button>
    </div>
  </form>

  <!-- Step 8: Confirm Payment -->
  <div class="modal fade" id="ppConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Confirm Payment?</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="d-flex justify-content-between py-1"><span class="text-muted">Student:</span><strong><?= esc($studentName) ?></strong></div>
          <div class="d-flex justify-content-between py-1"><span class="text-muted">Payment Type:</span><strong id="ppConfirmType">-</strong></div>
          <div class="d-flex justify-content-between py-1"><span class="text-muted">Amount:</span><strong id="ppConfirmAmount">&#8369;0.00</strong></div>
          <div class="d-flex justify-content-between py-1"><span class="text-muted">Payment Method:</span><strong id="ppConfirmMethod">-</strong></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="ppConfirmSubmit">Confirm</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    (function () {
      window.addEventListener('load', function () {
        var totalDue = <?= (float) ($billing['total_fees'] ?? 0) ?>;
        var alreadyPaid = <?= (float) ($billing['paid_amount'] ?? 0) ?>;
        var remainingBalance = <?= (float) ($billing['remaining_balance'] ?? 0) ?>;

        var checkboxes = document.querySelectorAll('.pp-item-checkbox');
        var amountInput = document.getElementById('ppAmountInput');
        var selectedTotalCell = document.getElementById('ppSelectedTotal');
        var categoryRadios = document.querySelectorAll('input[name="pp_category"]');
        var typeRadios = document.querySelectorAll('input[name="payment_type"]');
        var dueDateWrap = document.getElementById('ppDueDateWrap');
        var dueDateInput = document.getElementById('ppDueDateInput');
        var currentMaxAmount = 0;

        function currentPaymentType() {
          var checked = document.querySelector('input[name="payment_type"]:checked');
          return checked ? checked.value : 'partial';
        }

        function recalcSelectedTotal() {
          var total = 0;
          checkboxes.forEach(function (cb) {
            if (cb.checked) {
              total += parseFloat(cb.closest('tr').getAttribute('data-amount')) || 0;
            }
          });
          selectedTotalCell.textContent = '₱' + total.toFixed(2);

          if (currentPaymentType() === 'full') {
            currentMaxAmount = remainingBalance;
            amountInput.value = remainingBalance > 0 ? remainingBalance.toFixed(2) : '';
          } else {
            // Items keep their full original face value even after a prior
            // partial payment (billing_items_tbl isn't reduced), so prorate
            // out what earlier payments already covered toward the selected
            // items -- same formula the backend uses to decide what's still
            // owed on them (recordCategorizedPayment's $priorPaidForSelected).
            var priorPaidForSelected = totalDue > 0 ? (alreadyPaid * (total / totalDue)) : 0;
            var remainingForSelected = Math.max(total - priorPaidForSelected, 0);
            currentMaxAmount = remainingForSelected;
            amountInput.max = remainingForSelected.toFixed(2);
            amountInput.value = remainingForSelected > 0 ? remainingForSelected.toFixed(2) : '';
          }
        }

        function applyPaymentType() {
          var type = currentPaymentType();

          if (type === 'full') {
            checkboxes.forEach(function (cb) { cb.checked = true; });
            document.querySelectorAll('.pp-category-option').forEach(function (label) {
              label.classList.toggle('active', label.querySelector('input').value === 'Combined');
            });
            document.getElementById('ppCategoryOptions').querySelector('input[value="Combined"]').checked = true;

            amountInput.readOnly = true;
            amountInput.value = remainingBalance > 0 ? remainingBalance.toFixed(2) : '';
            dueDateWrap.style.display = 'none';
            dueDateInput.value = '';
            dueDateInput.removeAttribute('required');
          } else {
            amountInput.readOnly = false;
            dueDateWrap.style.display = '';
            dueDateInput.setAttribute('required', 'required');
          }

          recalcSelectedTotalDisplayOnly();
        }

        function recalcSelectedTotalDisplayOnly() {
          var total = 0;
          checkboxes.forEach(function (cb) {
            if (cb.checked) {
              total += parseFloat(cb.closest('tr').getAttribute('data-amount')) || 0;
            }
          });
          selectedTotalCell.textContent = '₱' + total.toFixed(2);
        }

        checkboxes.forEach(function (cb) {
          cb.addEventListener('change', recalcSelectedTotal);
        });

        categoryRadios.forEach(function (radio) {
          radio.addEventListener('change', function () {
            document.querySelectorAll('.pp-category-option').forEach(function (label) {
              label.classList.toggle('active', label.querySelector('input').checked);
            });

            var category = this.value;
            checkboxes.forEach(function (cb) {
              var rowCategory = cb.closest('tr').getAttribute('data-category');
              cb.checked = category === 'Combined' || rowCategory === category;
            });
            recalcSelectedTotal();
          });
        });

        typeRadios.forEach(function (radio) {
          radio.addEventListener('change', function () {
            categoryRadios.forEach(function (catRadio) {
              catRadio.disabled = radio.value === 'full' && radio.checked;
            });
            applyPaymentType();
          });
        });

        applyPaymentType();
        recalcSelectedTotal();

        var confirmModalEl = document.getElementById('ppConfirmModal');
        var confirmModal = new bootstrap.Modal(confirmModalEl);
        var form = document.getElementById('processPaymentForm');

        document.getElementById('ppConfirmTrigger').addEventListener('click', function () {
          if (!(parseFloat(amountInput.value) > 0)) {
            alert('Payment amount must be greater than ₱0.');
            amountInput.focus();
            return;
          }

          if ((parseFloat(amountInput.value) || 0) > currentMaxAmount + 0.01) {
            alert('Payment amount cannot exceed the amount due for the selected category (₱' + currentMaxAmount.toFixed(2) + ').');
            amountInput.focus();
            return;
          }

          if (currentPaymentType() === 'partial' && dueDateInput.value === '') {
            alert('Please set a due date for the remaining balance before proceeding.');
            dueDateInput.focus();
            return;
          }

          if (!form.reportValidity()) {
            return;
          }

          var methodSelect = form.querySelector('select[name="payment_method"]');
          document.getElementById('ppConfirmAmount').textContent = '₱' + (parseFloat(amountInput.value) || 0).toFixed(2);
          document.getElementById('ppConfirmMethod').textContent = methodSelect.value;
          document.getElementById('ppConfirmType').textContent = currentPaymentType() === 'full' ? 'Fully Paid' : 'Partial Payment';
          confirmModal.show();
        });

        document.getElementById('ppConfirmSubmit').addEventListener('click', function () {
          confirmModal.hide();
          form.submit();
        });
      });
    })();
  </script>

  <?php endif; ?>
<?php endif; ?>
