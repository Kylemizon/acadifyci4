<?php
$activeTab = $activeTab ?? 'billing';
$students = $students ?? [];
$billingRows = $billingRows ?? [];
$billingSummary = $billingSummary ?? [];
$recentTransactions = $recentTransactions ?? [];
$outstandingBalances = $outstandingBalances ?? [];
$searchQuery = $searchQuery ?? '';
$searchResults = $searchResults ?? [];
$selectedStudent = $selectedStudent ?? null;
$billing = $billing ?? null;
$categories = $categories ?? [];
$assessmentItems = $assessmentItems ?? [];
$reservationRows = $reservationRows ?? [];
$paymentMethods = $paymentMethods ?? [];
$hasActiveSchoolYear = (bool) ($hasActiveSchoolYear ?? false);
?>

<div class="container">
  <div class="page-inner">
    <div class="billing-hero mb-4">
      <div class="billing-hero-intro">
        <div class="billing-hero-eyebrow">Admin &middot; Finance</div>
        <h3 class="billing-hero-title">Payments &amp; Billing</h3>
        <p class="billing-hero-sub">Monitor billing status, record payments, review transactions, and track balances.</p>
      </div>
    </div>

    <?php if (! $hasActiveSchoolYear): ?>
      <div class="alert alert-warning d-flex align-items-center gap-2">
        <i class="fas fa-lock"></i>
        <div>
          No active school year — new billing records cannot be created until one is activated. Processing payments and viewing transactions remain available.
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
      .billing-hero {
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

      .billing-hero-eyebrow {
        text-transform: uppercase;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 6px;
      }

      .billing-hero-title { font-weight: 700; color: #fff; margin-bottom: 6px; text-wrap: balance; }
      .billing-hero-sub { margin: 0; color: rgba(255, 255, 255, 0.82); max-width: 48ch; }

      @media (max-width: 767.98px) {
        .billing-hero { padding: 22px; }
      }

      .billing-card {
        border: 1px solid #e6edf5;
        border-radius: 18px;
        box-shadow: 0 14px 40px rgba(15, 23, 42, 0.06);
      }

      .billing-metric {
        min-height: 128px;
        background: linear-gradient(135deg, #ffffff 0%, #f7fbff 100%);
      }

      .billing-tabs .nav-link {
        border-radius: 999px;
        font-weight: 700;
      }

      .billing-tabs .nav-link.active {
        box-shadow: 0 8px 20px rgba(2, 48, 71, 0.15);
      }

      .table thead th {
        background: #0f172a;
        color: #fff;
        border-bottom: 0;
      }
    </style>

    <div class="row g-3 mb-4 row-cols-1 row-cols-sm-2 row-cols-xl-4">
      <div class="col">
        <div class="card billing-card billing-metric h-100">
          <div class="card-body d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <small class="text-muted text-uppercase">Pending Payments</small>
                <h3 class="mt-2 mb-0"><?= esc((string) ($billingSummary['pendingPayments'] ?? 0)) ?></h3>
              </div>
              <div class="avatar-lg rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center">
                <i class="fas fa-hourglass-half"></i>
              </div>
            </div>
            <div class="text-muted small mt-3">Unpaid or partially paid billings</div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card billing-card billing-metric h-100">
          <div class="card-body d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <small class="text-muted text-uppercase">Paid Transactions</small>
                <h3 class="mt-2 mb-0"><?= esc((string) ($billingSummary['paidTransactions'] ?? 0)) ?></h3>
              </div>
              <div class="avatar-lg rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center">
                <i class="fas fa-money-bill"></i>
              </div>
            </div>
            <div class="text-muted small mt-3">Payments recorded to date</div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card billing-card billing-metric h-100">
          <div class="card-body d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <small class="text-muted text-uppercase">Overdue Payments</small>
                <h3 class="mt-2 mb-0"><?= esc((string) ($billingSummary['overduePayments'] ?? 0)) ?></h3>
              </div>
              <div class="avatar-lg rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center">
                <i class="fas fa-exclamation-circle"></i>
              </div>
            </div>
            <div class="text-muted small mt-3">Past-due installment schedules</div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card billing-card billing-metric h-100">
          <div class="card-body d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <small class="text-muted text-uppercase">Payment History</small>
                <h3 class="mt-2 mb-0"><?= esc((string) ($billingSummary['paymentHistory'] ?? 0)) ?></h3>
              </div>
              <div class="avatar-lg rounded-circle bg-info-subtle text-info d-flex align-items-center justify-content-center">
                <i class="fas fa-history"></i>
              </div>
            </div>
            <div class="text-muted small mt-3">Total logged transactions</div>
          </div>
        </div>
      </div>
    </div>

    <div class="card billing-card">
      <div class="card-header border-bottom-0 pb-0">
        <ul class="nav nav-pills billing-tabs gap-2" id="paymentsBillingTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'billing' ? 'active' : '' ?>" id="billing-tab" data-bs-toggle="pill" data-bs-target="#billing-panel" type="button" role="tab" aria-controls="billing-panel" aria-selected="<?= $activeTab === 'billing' ? 'true' : 'false' ?>">Student Billing</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'process' ? 'active' : '' ?>" id="process-tab" data-bs-toggle="pill" data-bs-target="#process-panel" type="button" role="tab" aria-controls="process-panel" aria-selected="<?= $activeTab === 'process' ? 'true' : 'false' ?>">Process Payment</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'transactions' ? 'active' : '' ?>" id="transactions-tab" data-bs-toggle="pill" data-bs-target="#transactions-panel" type="button" role="tab" aria-controls="transactions-panel" aria-selected="<?= $activeTab === 'transactions' ? 'true' : 'false' ?>">Payment Transactions</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'history' ? 'active' : '' ?>" id="history-tab" data-bs-toggle="pill" data-bs-target="#history-panel" type="button" role="tab" aria-controls="history-panel" aria-selected="<?= $activeTab === 'history' ? 'true' : 'false' ?>">Payment History</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'balances' ? 'active' : '' ?>" id="balances-tab" data-bs-toggle="pill" data-bs-target="#balances-panel" type="button" role="tab" aria-controls="balances-panel" aria-selected="<?= $activeTab === 'balances' ? 'true' : 'false' ?>">Outstanding Balances</button>
          </li>
        </ul>
      </div>

      <div class="card-body">
        <div class="tab-content" id="paymentsBillingTabContent">
          <div class="tab-pane fade <?= $activeTab === 'billing' ? 'show active' : '' ?>" id="billing-panel" role="tabpanel" aria-labelledby="billing-tab" tabindex="0">
            <?= view('Admin/Payments Billing/tabs/student_billing', ['students' => $students, 'billingRows' => $billingRows, 'preselectStudentId' => $preselectStudentId ?? 0]) ?>
          </div>
          <div class="tab-pane fade <?= $activeTab === 'process' ? 'show active' : '' ?>" id="process-panel" role="tabpanel" aria-labelledby="process-tab" tabindex="0">
            <?= view('Admin/Payments Billing/tabs/process_payment', [
              'searchQuery' => $searchQuery,
              'searchResults' => $searchResults,
              'selectedStudent' => $selectedStudent,
              'billing' => $billing,
              'categories' => $categories,
              'assessmentItems' => $assessmentItems,
              'reservationRows' => $reservationRows,
              'paymentMethods' => $paymentMethods,
            ]) ?>
          </div>
          <div class="tab-pane fade <?= $activeTab === 'transactions' ? 'show active' : '' ?>" id="transactions-panel" role="tabpanel" aria-labelledby="transactions-tab" tabindex="0">
            <?= view('Admin/Payments Billing/tabs/payment_transactions', ['recentTransactions' => $recentTransactions]) ?>
          </div>
          <div class="tab-pane fade <?= $activeTab === 'history' ? 'show active' : '' ?>" id="history-panel" role="tabpanel" aria-labelledby="history-tab" tabindex="0">
            <?= view('Admin/Payments Billing/tabs/payment_history', ['recentTransactions' => $recentTransactions, 'billingSummary' => $billingSummary]) ?>
          </div>
          <div class="tab-pane fade <?= $activeTab === 'balances' ? 'show active' : '' ?>" id="balances-panel" role="tabpanel" aria-labelledby="balances-tab" tabindex="0">
            <?= view('Admin/Payments Billing/tabs/outstanding_balances', ['outstandingBalances' => $outstandingBalances]) ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  (function () {
    const tabButtons = document.querySelectorAll('#paymentsBillingTabs button[data-bs-toggle="pill"]');

    tabButtons.forEach((button) => {
      button.addEventListener('shown.bs.tab', function () {
        const tabMap = {
          'billing-tab': 'billing',
          'process-tab': 'process',
          'transactions-tab': 'transactions',
          'history-tab': 'history',
          'balances-tab': 'balances'
        };

        const nextTab = tabMap[this.id] || 'billing';
        const nextUrl = new URL(window.location.href);
        nextUrl.searchParams.set('tab', nextTab);
        window.history.replaceState({}, '', nextUrl.toString());
      });
    });
  })();
</script>
