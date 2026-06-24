<?php
$activeTab = $activeTab ?? 'billing';
$students = $students ?? []; 
$billingRows = $billingRows ?? [];
$billingSummary = $billingSummary ?? [];
$recentTransactions = $recentTransactions ?? [];
$outstandingBalances = $outstandingBalances ?? [];
?>

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h3 class="fw-bold mb-1">Payments &amp; Billing</h3>
        <p class="mb-0 text-muted">Monitor billing status, record payments, review transactions, and track balances.</p>
      </div>
    </div>

    <style>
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
    </style>

    <div class="row g-3 mb-4">
      <div class="col-md-6 col-xl-2">
        <div class="card billing-card billing-metric h-100">
          <div class="card-body d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <small class="text-muted text-uppercase">Student Billing</small>
                <h3 class="mt-2 mb-0"><?= esc((string) ($billingSummary['studentBilling'] ?? 0)) ?></h3>
              </div>
              <div class="avatar-lg rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center">
                <i class="fas fa-file-invoice-dollar"></i>
              </div>
            </div>
            <div class="text-muted small mt-3">Accounts waiting for billing action</div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-xl-2">
        <div class="card billing-card billing-metric h-100">
          <div class="card-body d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <small class="text-muted text-uppercase">Record Payment</small>
                <h3 class="mt-2 mb-0"><?= esc((string) ($billingSummary['recordedPayments'] ?? 0)) ?></h3>
              </div>
              <div class="avatar-lg rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center">
                <i class="fas fa-cash-register"></i>
              </div>
            </div>
            <div class="text-muted small mt-3">Payments recorded today</div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-xl-2">
        <div class="card billing-card billing-metric h-100">
          <div class="card-body d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <small class="text-muted text-uppercase">Transactions</small>
                <h3 class="mt-2 mb-0"><?= esc((string) ($billingSummary['transactions'] ?? 0)) ?></h3>
              </div>
              <div class="avatar-lg rounded-circle bg-info-subtle text-info d-flex align-items-center justify-content-center">
                <i class="fas fa-arrows-rotate"></i>
              </div>
            </div>
            <div class="text-muted small mt-3">Payment and billing activity</div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-xl-2">
        <div class="card billing-card billing-metric h-100">
          <div class="card-body d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <small class="text-muted text-uppercase">History</small>
                <h3 class="mt-2 mb-0"><?= esc((string) ($billingSummary['paymentHistory'] ?? 0)) ?></h3>
              </div>
              <div class="avatar-lg rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center">
                <i class="fas fa-clock-rotate-left"></i>
              </div>
            </div>
            <div class="text-muted small mt-3">Logged payment history</div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-xl-2">
        <div class="card billing-card billing-metric h-100">
          <div class="card-body d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <small class="text-muted text-uppercase">Outstanding</small>
                <h3 class="mt-2 mb-0"><?= esc((string) ($billingSummary['outstandingBalances'] ?? 0)) ?></h3>
              </div>
              <div class="avatar-lg rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center">
                <i class="fas fa-exclamation-circle"></i>
              </div>
            </div>
            <div class="text-muted small mt-3">Balances requiring follow-up</div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-xl-2">
        <div class="card billing-card billing-metric h-100">
          <div class="card-body d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <small class="text-muted text-uppercase">Quick Action</small>
                <h3 class="mt-2 mb-0">Open</h3>
              </div>
              <div class="avatar-lg rounded-circle bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center">
                <i class="fas fa-plus"></i>
              </div>
            </div>
            <div class="text-muted small mt-3">Use tabs below to work faster</div>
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
            <button class="nav-link <?= $activeTab === 'record' ? 'active' : '' ?>" id="record-tab" data-bs-toggle="pill" data-bs-target="#record-panel" type="button" role="tab" aria-controls="record-panel" aria-selected="<?= $activeTab === 'record' ? 'true' : 'false' ?>">Record Payment</button>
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
            <?= view('Admin/Payments Billing/tabs/student_billing', ['students' => $students, 'billingRows' => $billingRows]) ?>
          </div>
          <div class="tab-pane fade <?= $activeTab === 'record' ? 'show active' : '' ?>" id="record-panel" role="tabpanel" aria-labelledby="record-tab" tabindex="0">
            <?= view('Admin/Payments Billing/tabs/record_payment', ['billingRows' => $billingRows]) ?>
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
          'record-tab': 'record',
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
