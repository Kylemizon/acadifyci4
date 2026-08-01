<?php
$linkedChildren      = $datasets['linkedChildren'] ?? [];
$child               = $datasets['child'] ?? null;
$summary             = $datasets['summary'] ?? ['billing_id' => 0, 'school_year' => '', 'total_fees' => 0, 'paid_amount' => 0, 'remaining_balance' => 0, 'payment_status' => 'Unpaid', 'percent_paid' => 0];
$categories          = $datasets['categories'] ?? [];
$assessmentItems     = $datasets['assessmentItems'] ?? [];
$installments        = $datasets['installments'] ?? [];
$paymentHistory      = $datasets['paymentHistory'] ?? [];
$reservationRows     = $datasets['reservationRows'] ?? [];

$childId   = (int) ($child['student_id'] ?? 0);
$childName = trim((string) (($child['first_name'] ?? '') . ' ' . ($child['last_name'] ?? '')));

$statusChip = [
    'Paid'    => ['class' => 'pb-chip-paid',    'icon' => 'fa-check-circle'],
    'Partial' => ['class' => 'pb-chip-partial', 'icon' => 'fa-hourglass-half'],
    'Unpaid'  => ['class' => 'pb-chip-unpaid',  'icon' => 'fa-exclamation-triangle'],
];

$installmentChip = [
    'Paid'     => ['class' => 'pb-chip-paid',    'icon' => 'fa-check-circle'],
    'Upcoming' => ['class' => 'pb-chip-upcoming', 'icon' => 'fa-clock'],
    'Overdue'  => ['class' => 'pb-chip-unpaid',  'icon' => 'fa-exclamation-triangle'],
];

$reservationChip = [
    'Pending'          => ['class' => 'pb-chip-unpaid',   'icon' => 'fa-hourglass-half', 'label' => 'Waiting for Payment'],
    'Ready for Pickup' => ['class' => 'pb-chip-ready',    'icon' => 'fa-box-open',        'label' => 'Ready for Pickup'],
    'Released'         => ['class' => 'pb-chip-paid',     'icon' => 'fa-check-circle',    'label' => 'Released'],
    'Rejected'         => ['class' => 'pb-chip-unpaid',   'icon' => 'fa-times-circle',    'label' => 'Rejected'],
    'Approved'         => ['class' => 'pb-chip-ready',    'icon' => 'fa-thumbs-up',       'label' => 'Approved'],
];

$categoryIcon = [
    'Tuition'           => 'fa-graduation-cap',
    'Miscellaneous'     => 'fa-boxes',
    'Book Reservation'  => 'fa-book',
    'Other'             => 'fa-file-invoice-dollar',
];

$pendingReservations = array_values(array_filter($reservationRows, static fn ($row) => (string) ($row['status'] ?? '') === 'Pending'));
$latestPayment = $paymentHistory[0] ?? null;
$nearestInstallment = null;
foreach ($installments as $inst) {
    if ((string) ($inst['status'] ?? '') !== 'Paid') {
        $nearestInstallment = $inst;
        break;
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

<?php if (empty($child)): ?>
  <div class="card card-soft">
    <div class="card-body text-center text-muted py-4">
      <i class="fas fa-user-graduate fa-2x mb-2 d-block"></i>
      No child is linked to your account yet, so billing isn't available. Please contact the registrar.
    </div>
  </div>
  <?php return; endif; ?>

<style>
  .pb-chip { border-radius: 999px; font-size: 0.72rem; font-weight: 700; padding: 0.3rem 0.75rem; display: inline-flex; align-items: center; gap: 0.35rem; white-space: nowrap; }
  .pb-chip-paid { background: #dcfce7; color: #15803d; }
  .pb-chip-partial { background: #fef3c7; color: #92400e; }
  .pb-chip-unpaid { background: #fee2e2; color: #b91c1c; }
  .pb-chip-upcoming { background: #dbeafe; color: #1d4ed8; }
  .pb-chip-ready { background: #e0f2fe; color: #0369a1; }

  .pb-summary-card { border: 1px solid #e2edf3; border-left: 4px solid #cbd5e1; border-radius: 14px; height: 100%; padding: 1.1rem 1.2rem; background: #fff; }
  .pb-summary-card-due { border-left-color: #0369a1; }
  .pb-summary-card-paid { border-left-color: #15803d; }
  .pb-summary-card-balance { border-left-color: #b91c1c; }
  .pb-summary-card-status { border-left-color: #92400e; }
  .pb-summary-icon { width: 42px; height: 42px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.05rem; margin-bottom: 0.6rem; }
  .pb-summary-label { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.04em; color: #5f7d90; font-weight: 700; }
  .pb-summary-value { font-size: 1.5rem; font-weight: 700; color: #023047; font-variant-numeric: tabular-nums; }

  .pb-progress-wrap { background: #eef4f8; border-radius: 999px; height: 12px; overflow: hidden; }
  .pb-progress-bar { background: linear-gradient(90deg, #219ebc 0%, #023047 100%); height: 100%; border-radius: 999px; transition: width 0.4s ease; }

  .pb-cat-card { border: 1px solid #e2edf3; border-radius: 14px; height: 100%; padding: 1rem 1.1rem; background: #fff; transition: box-shadow 0.15s ease, transform 0.15s ease; }
  .pb-cat-card:hover { box-shadow: 0 10px 24px rgba(2, 48, 71, 0.08); transform: translateY(-1px); }
  .pb-cat-icon { width: 38px; height: 38px; border-radius: 10px; background: #f0f9ff; color: #023047; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 0.5rem; }
  .pb-cat-row { display: flex; justify-content: space-between; font-size: 0.82rem; color: #5f7d90; margin-top: 0.2rem; }
  .pb-cat-row strong { color: #23495f; }

  #pbAssessmentTable thead th, #pbInstallmentTable thead th, #pbHistoryTable thead th { background: #023047; color: #fff; border-bottom: 0; font-weight: 600; white-space: nowrap; }
  #pbAssessmentTable tbody tr:nth-child(even), #pbInstallmentTable tbody tr:nth-child(even), #pbHistoryTable tbody tr:nth-child(even) { background: #f8fbfd; }
  #pbAssessmentTable tbody tr:hover, #pbInstallmentTable tbody tr:hover, #pbHistoryTable tbody tr:hover { background: #e9f4fa; }

  .pb-method-card { border: 2px solid #e2edf3; border-radius: 14px; padding: 1rem; text-align: center; cursor: pointer; transition: border-color 0.15s ease, background 0.15s ease; background: #fff; }
  .pb-method-card.active, .pb-method-card:hover { border-color: #023047; background: #f0f9ff; }
  .pb-method-card i { font-size: 1.6rem; color: #023047; margin-bottom: 0.4rem; display: block; }

  .pb-notif { display: flex; gap: 0.7rem; align-items: flex-start; border-radius: 12px; padding: 0.8rem 1rem; border: 1px solid #e2edf3; background: #fff; }
  .pb-notif i { font-size: 1.05rem; margin-top: 0.1rem; }
  .pb-notif-title { font-weight: 700; font-size: 0.85rem; color: #23495f; }
  .pb-notif-text { font-size: 0.8rem; color: #5f7d90; margin: 0; }
  .pb-notif-due i { color: #d97706; }
  .pb-notif-success i { color: #15803d; }
  .pb-notif-warn i { color: #b91c1c; }
  .pb-notif-info i { color: #0369a1; }

  @media print {
    .sidebar, header, .pb-no-print { display: none !important; }
  }
</style>

<!-- ── Progress Indicator ── -->
<div class="card card-soft mb-3">
  <div class="card-body">
    <div class="d-flex align-items-center justify-content-between mb-2">
      <span class="fw-semibold text-muted small">Overall Fees Paid — <?= esc($childName) ?> (S.Y. <?= esc((string) $summary['school_year']) ?>)</span>
      <span class="fw-bold" style="color:#023047;"><?= esc((string) $summary['percent_paid']) ?>% Paid</span>
    </div>
    <div class="pb-progress-wrap">
      <div class="pb-progress-bar" style="width: <?= (int) $summary['percent_paid'] ?>%;"></div>
    </div>
    <div class="d-flex justify-content-between text-muted small mt-1">
      <span><?= esc((string) $summary['percent_paid']) ?>% Paid</span>
      <span><?= esc((string) (100 - (int) $summary['percent_paid'])) ?>% Remaining</span>
    </div>
  </div>
</div>

<!-- ── Billing Summary Cards ── -->
<div class="row g-3 mb-3">
  <div class="col-6 col-lg-3">
    <div class="pb-summary-card pb-summary-card-due">
      <div class="pb-summary-icon" style="background:#e0f2fe;color:#0369a1;"><i class="fas fa-file-invoice"></i></div>
      <div class="pb-summary-label">Total Amount Due</div>
      <div class="pb-summary-value">&#8369;<?= esc(number_format($summary['total_fees'], 2)) ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="pb-summary-card pb-summary-card-paid">
      <div class="pb-summary-icon" style="background:#dcfce7;color:#15803d;"><i class="fas fa-hand-holding-usd"></i></div>
      <div class="pb-summary-label">Total Amount Paid</div>
      <div class="pb-summary-value">&#8369;<?= esc(number_format($summary['paid_amount'], 2)) ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="pb-summary-card pb-summary-card-balance">
      <div class="pb-summary-icon" style="background:#fee2e2;color:#b91c1c;"><i class="fas fa-balance-scale"></i></div>
      <div class="pb-summary-label">Remaining Balance</div>
      <div class="pb-summary-value">&#8369;<?= esc(number_format($summary['remaining_balance'], 2)) ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="pb-summary-card pb-summary-card-status">
      <div class="pb-summary-icon" style="background:#fef3c7;color:#92400e;"><i class="fas fa-check-circle"></i></div>
      <div class="pb-summary-label">Payment Status</div>
      <div class="mt-1">
        <?php $chip = $statusChip[$summary['payment_status']] ?? $statusChip['Unpaid']; ?>
        <span class="pb-chip <?= $chip['class'] ?>"><i class="fas <?= $chip['icon'] ?>"></i> <?= esc($summary['payment_status']) ?></span>
      </div>
    </div>
  </div>
</div>

<!-- ── Payment Categories ── -->
<div class="row g-3 mb-3">
  <?php foreach ($categories as $cat): ?>
    <?php if ($cat['category'] === 'Tuition') continue; ?>
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="pb-cat-card">
        <div class="pb-cat-icon"><i class="fas <?= $categoryIcon[$cat['category']] ?? 'fa-file-invoice-dollar' ?>"></i></div>
        <h6 class="mb-1"><?= esc($cat['category']) ?></h6>
        <div class="pb-cat-row"><span>Total</span><strong>&#8369;<?= esc(number_format($cat['total_amount'], 2)) ?></strong></div>
        <div class="pb-cat-row"><span>Paid</span><strong>&#8369;<?= esc(number_format($cat['amount_paid'], 2)) ?></strong></div>
        <div class="pb-cat-row"><span>Balance</span><strong>&#8369;<?= esc(number_format($cat['remaining_balance'], 2)) ?></strong></div>
        <div class="mt-2">
          <?php $catChip = $statusChip[$cat['status']] ?? $statusChip['Unpaid']; ?>
          <span class="pb-chip <?= $catChip['class'] ?>"><i class="fas <?= $catChip['icon'] ?>"></i> <?= esc($cat['status']) ?></span>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<!-- ── Notifications ── -->
<div class="row g-2 mb-3">
  <?php if ($nearestInstallment !== null): ?>
    <div class="col-12 col-md-6">
      <div class="pb-notif pb-notif-due">
        <i class="fas fa-calendar-alt"></i>
        <div>
          <div class="pb-notif-title">Upcoming Due Date</div>
          <p class="pb-notif-text">&#8369;<?= esc(number_format((float) $nearestInstallment['amount'], 2)) ?> due on <?= esc((string) $nearestInstallment['due_date']) ?></p>
        </div>
      </div>
    </div>
  <?php endif; ?>
  <?php if ($latestPayment !== null): ?>
    <div class="col-12 col-md-6">
      <div class="pb-notif pb-notif-success">
        <i class="fas fa-check-circle"></i>
        <div>
          <div class="pb-notif-title">Successful Payment</div>
          <p class="pb-notif-text">&#8369;<?= esc(number_format((float) $latestPayment['amount'], 2)) ?> received on <?= esc((string) $latestPayment['payment_date']) ?></p>
        </div>
      </div>
    </div>
  <?php endif; ?>
  <?php if ($summary['remaining_balance'] > 0): ?>
    <div class="col-12 col-md-6">
      <div class="pb-notif pb-notif-warn">
        <i class="fas fa-exclamation-triangle"></i>
        <div>
          <div class="pb-notif-title">Outstanding Balance</div>
          <p class="pb-notif-text">&#8369;<?= esc(number_format($summary['remaining_balance'], 2)) ?> still needs to be settled.</p>
        </div>
      </div>
    </div>
  <?php endif; ?>
  <?php if (! empty($pendingReservations)): ?>
    <div class="col-12 col-md-6">
      <div class="pb-notif pb-notif-info">
        <i class="fas fa-book"></i>
        <div>
          <div class="pb-notif-title">Book Reservation Waiting for Payment</div>
          <p class="pb-notif-text"><?= count($pendingReservations) ?> reservation(s) need payment before pickup.</p>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>


<div class="row g-3">
  <div class="col-lg-8">
    <!-- ── Assessment of Fees ── -->
    <div class="card card-soft mb-3">
      <div class="card-body">
        <h5 class="mb-3"><i class="fas fa-tasks text-primary me-2"></i>Assessment of Fees</h5>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0" id="pbAssessmentTable">
            <thead>
              <tr><th>Description</th><th>Category</th><th class="text-end">Amount</th><th class="text-end">Discount</th><th class="text-end">Net Amount</th></tr>
            </thead>
            <tbody>
              <?php foreach ($assessmentItems as $item): ?>
                <tr>
                  <td><?= esc((string) $item['description']) ?></td>
                  <td><span class="pb-chip pb-chip-upcoming"><?= esc((string) $item['category']) ?></span></td>
                  <td class="text-end">&#8369;<?= esc(number_format((float) $item['amount'], 2)) ?></td>
                  <td class="text-end">&#8369;<?= esc(number_format((float) $item['discount'], 2)) ?></td>
                  <td class="text-end fw-semibold">&#8369;<?= esc(number_format((float) $item['net_amount'], 2)) ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($assessmentItems)): ?>
                <tr><td colspan="5" class="text-center text-muted py-3">No fees assessed yet.</td></tr>
              <?php endif; ?>
            </tbody>
            <?php if (! empty($assessmentItems)): ?>
              <tfoot>
                <tr>
                  <th colspan="4" class="text-end">Grand Total</th>
                  <th class="text-end">&#8369;<?= esc(number_format($summary['total_fees'], 2)) ?></th>
                </tr>
              </tfoot>
            <?php endif; ?>
          </table>
        </div>
      </div>
    </div>

    <!-- ── Installment Schedule ── -->
    <div class="card card-soft mb-3">
      <div class="card-body">
        <h5 class="mb-3"><i class="fas fa-calendar-alt text-primary me-2"></i>Installment Schedule</h5>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0" id="pbInstallmentTable">
            <thead><tr><th>Due Date</th><th class="text-end">Amount</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach ($installments as $inst): ?>
                <?php $iChip = $installmentChip[$inst['status']] ?? $installmentChip['Upcoming']; ?>
                <tr>
                  <td><?= esc((string) $inst['due_date']) ?></td>
                  <td class="text-end">&#8369;<?= esc(number_format((float) $inst['amount'], 2)) ?></td>
                  <td><span class="pb-chip <?= $iChip['class'] ?>"><i class="fas <?= $iChip['icon'] ?>"></i> <?= esc((string) $inst['status']) ?></span></td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($installments)): ?>
                <tr><td colspan="3" class="text-center text-muted py-3">No installment schedule set for this billing.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ── Payment History ── -->
    <div class="card card-soft">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
          <h5 class="mb-0"><i class="fas fa-history text-primary me-2"></i>Payment History</h5>
          <input type="search" id="pbHistorySearch" class="form-control" style="max-width: 240px;" placeholder="Search by type or method...">
        </div>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0" id="pbHistoryTable">
            <thead>
              <tr><th>Date</th><th>Type</th><th>Method</th><th class="text-end">Amount Paid</th><th>Status</th><th class="text-end">Action</th></tr>
            </thead>
            <tbody>
              <?php foreach ($paymentHistory as $row): ?>
                <tr>
                  <td><?= esc((string) $row['payment_date']) ?></td>
                  <td class="pb-history-type"><?= esc((string) $row['payment_type']) ?></td>
                  <td class="pb-history-method"><?= esc((string) $row['payment_method']) ?></td>
                  <td class="text-end">&#8369;<?= esc(number_format((float) $row['amount'], 2)) ?></td>
                  <td><span class="pb-chip pb-chip-paid"><i class="fas fa-check-circle"></i> Paid</span></td>
                  <td class="text-end">
                    <a href="<?= site_url('parent/payment-billing/receipt/' . (int) $row['transaction_id']) ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="View Receipt">
                      <i class="fas fa-eye"></i>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($paymentHistory)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No payments recorded yet.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <!-- ── Payment Methods ── -->
    <div class="card card-soft mb-3">
      <div class="card-body">
        <h5 class="mb-3"><i class="fas fa-wallet text-primary me-2"></i>Payment Methods</h5>
        <div class="pb-method-card active">
          <i class="fas fa-money-bill-wave"></i>
          <div class="fw-semibold">Cash</div>
          <div class="text-muted small">Pay at the school cashier</div>
        </div>
        <p class="text-muted small mt-3 mb-0"><i class="fas fa-info-circle me-1"></i> More payment methods will be added soon.</p>
      </div>
    </div>

    <!-- ── Book Reservation Fees quick list ── -->
    <?php if (! empty($reservationRows)): ?>
      <div class="card card-soft">
        <div class="card-body">
          <h5 class="mb-3"><i class="fas fa-book text-primary me-2"></i>Book Reservations</h5>
          <?php foreach (array_slice($reservationRows, 0, 6) as $row): ?>
            <?php
              $rStatus = (string) ($row['status'] ?? 'Pending');
              $rChip   = $reservationChip[$rStatus] ?? $reservationChip['Pending'];
            ?>
            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
              <div>
                <div class="fw-semibold small">Reservation #<?= esc((string) $row['reservation_id']) ?></div>
                <div class="text-muted small">&#8369;<?= esc(number_format((float) $row['total_amount'], 2)) ?> &middot; <?= esc((string) $row['reservation_date']) ?></div>
              </div>
              <span class="pb-chip <?= $rChip['class'] ?>"><i class="fas <?= $rChip['icon'] ?>"></i> <?= esc($rChip['label']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- ── Pay Now Modal ── -->
<script>
  (function () {
    window.addEventListener('load', function () {
      var searchInput = document.getElementById('pbHistorySearch');
      if (searchInput) {
        searchInput.addEventListener('input', function () {
          var term = this.value.trim().toLowerCase();
          document.querySelectorAll('#pbHistoryTable tbody tr').forEach(function (row) {
            var type = row.querySelector('.pb-history-type');
            var method = row.querySelector('.pb-history-method');
            if (!type || !method) { return; }
            var haystack = (type.textContent + ' ' + method.textContent).toLowerCase();
            row.style.display = haystack.indexOf(term) !== -1 ? '' : 'none';
          });
        });
      }
    });
  })();
</script>
