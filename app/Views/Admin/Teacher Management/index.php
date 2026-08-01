<?php
$activeTab = $activeTab ?? 'list';
$teachers = $teachers ?? [];
$teacherDependencyCounts = $teacherDependencyCounts ?? [];
$gradeSubmissions = $gradeSubmissions ?? [];
$summary = $summary ?? ['total' => 0, 'active' => 0, 'inactive' => 0, 'pendingSubmissions' => 0];
?>

<div class="container">
  <div class="page-inner">
    <div class="tm-hero mb-4">
      <div class="tm-hero-intro">
        <div class="tm-hero-eyebrow">Admin &middot; Faculty Directory</div>
        <h3 class="tm-hero-title">Teacher Management</h3>
        <p class="tm-hero-sub">Onboard teachers, maintain the faculty directory, and govern grade-submission locks.</p>
      </div>
      <div class="tm-hero-stats">
        <div class="tm-stat">
          <span class="tm-stat-value"><?= esc((string) $summary['total']) ?></span>
          <span class="tm-stat-label">Teachers</span>
        </div>
        <div class="tm-stat">
          <span class="tm-stat-value tm-stat-good"><?= esc((string) $summary['active']) ?></span>
          <span class="tm-stat-label">Active</span>
        </div>
        <div class="tm-stat">
          <span class="tm-stat-value tm-stat-muted"><?= esc((string) $summary['inactive']) ?></span>
          <span class="tm-stat-label">Inactive</span>
        </div>
        <div class="tm-stat">
          <span class="tm-stat-value <?= $summary['pendingSubmissions'] > 0 ? 'tm-stat-warn' : 'tm-stat-good' ?>"><?= esc((string) $summary['pendingSubmissions']) ?></span>
          <span class="tm-stat-label">Awaiting Lock</span>
        </div>
      </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success d-flex align-items-center gap-2"><i class="fas fa-check-circle"></i><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger d-flex align-items-center gap-2"><i class="fas fa-exclamation-triangle"></i><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <style>
      .tm-hero {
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

      .tm-hero-eyebrow {
        text-transform: uppercase;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 6px;
      }

      .tm-hero-title {
        font-weight: 700;
        color: #fff;
        margin-bottom: 6px;
        text-wrap: balance;
      }

      .tm-hero-sub {
        margin: 0;
        color: rgba(255, 255, 255, 0.82);
        max-width: 46ch;
      }

      .tm-hero-stats {
        display: flex;
        gap: 10px;
      }

      .tm-stat {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 14px;
        padding: 10px 18px;
        min-width: 84px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .tm-stat-value {
        font-size: 1.4rem;
        font-weight: 700;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
        color: #fff;
      }

      .tm-stat-value.tm-stat-good { color: #86efac; }
      .tm-stat-value.tm-stat-warn { color: #fde68a; }
      .tm-stat-value.tm-stat-muted { color: rgba(255, 255, 255, 0.65); }

      .tm-stat-label {
        text-transform: uppercase;
        font-size: 0.62rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: rgba(255, 255, 255, 0.7);
        margin-top: 2px;
      }

      .teacher-card {
        border: 1px solid #e7e2da;
      }

      .teacher-tabs .nav-link {
        border-radius: 10px;
        font-weight: 600;
        color: #57534e;
      }

      .teacher-tabs .nav-link .badge {
        font-weight: 600;
        font-variant-numeric: tabular-nums;
      }

      .teacher-tabs .nav-link.active {
        background: #b45309;
        color: #fff;
        box-shadow: 0 6px 16px rgba(180, 83, 9, 0.28);
      }

      .teacher-tabs .nav-link.active .badge {
        background: rgba(255, 255, 255, 0.25) !important;
        color: #fff !important;
      }

      .teacher-badge {
        border-radius: 999px;
        font-size: 0.72rem;
        padding: 0.3rem 0.7rem;
        font-weight: 600;
      }

      .table thead th {
        background: #0f172a;
        color: #fff;
        border-bottom: 0;
      }

      @media (max-width: 767.98px) {
        .tm-hero { padding: 22px; }
        .tm-hero-stats { width: 100%; justify-content: space-between; }
        .tm-stat { flex: 1; min-width: 0; padding: 10px 8px; }
      }
    </style>

    <div class="card card-round teacher-card">
      <div class="card-header border-bottom-0 pb-0">
        <ul class="nav nav-pills teacher-tabs gap-2" id="teacherTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'add' ? 'active' : '' ?>" id="teacher-add-tab" data-bs-toggle="pill" data-bs-target="#teacher-add-panel" type="button" role="tab" aria-controls="teacher-add-panel" aria-selected="<?= $activeTab === 'add' ? 'true' : 'false' ?>">
              <i class="fas fa-user-plus me-1"></i> Add Teacher
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'list' ? 'active' : '' ?>" id="teacher-list-tab" data-bs-toggle="pill" data-bs-target="#teacher-list-panel" type="button" role="tab" aria-controls="teacher-list-panel" aria-selected="<?= $activeTab === 'list' ? 'true' : 'false' ?>">
              <i class="fas fa-list-ul me-1"></i> Teacher List
              <span class="badge bg-light text-dark ms-1"><?= esc((string) $summary['total']) ?></span>
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'submissions' ? 'active' : '' ?>" id="teacher-submissions-tab" data-bs-toggle="pill" data-bs-target="#teacher-submissions-panel" type="button" role="tab" aria-controls="teacher-submissions-panel" aria-selected="<?= $activeTab === 'submissions' ? 'true' : 'false' ?>">
              <i class="fas fa-clipboard-check me-1"></i> Grade Submissions
              <?php if ($summary['pendingSubmissions'] > 0): ?>
                <span class="badge bg-warning text-dark ms-1"><?= esc((string) $summary['pendingSubmissions']) ?></span>
              <?php endif; ?>
            </button>
          </li>
        </ul>
      </div>

      <div class="card-body">
        <div class="tab-content" id="teacherTabContent">
          <div class="tab-pane fade <?= $activeTab === 'add' ? 'show active' : '' ?>" id="teacher-add-panel" role="tabpanel" aria-labelledby="teacher-add-tab" tabindex="0">
            <?= view('Admin/Teacher Management/tabs/add_teacher') ?>
          </div>

          <div class="tab-pane fade <?= $activeTab === 'list' ? 'show active' : '' ?>" id="teacher-list-panel" role="tabpanel" aria-labelledby="teacher-list-tab" tabindex="0">
            <?= view('Admin/Teacher Management/tabs/teacher_list', ['teachers' => $teachers, 'teacherDependencyCounts' => $teacherDependencyCounts]) ?>
          </div>

          <div class="tab-pane fade <?= $activeTab === 'submissions' ? 'show active' : '' ?>" id="teacher-submissions-panel" role="tabpanel" aria-labelledby="teacher-submissions-tab" tabindex="0">
            <?= view('Admin/Teacher Management/tabs/grade_submissions', ['gradeSubmissions' => $gradeSubmissions]) ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  (function () {
    const tabButtons = document.querySelectorAll('#teacherTabs button[data-bs-toggle="pill"]');

    tabButtons.forEach((button) => {
      button.addEventListener('shown.bs.tab', function () {
        const tabMap = {
          'teacher-add-tab': 'add',
          'teacher-list-tab': 'list',
          'teacher-submissions-tab': 'submissions'
        };

        const nextTab = tabMap[this.id] || 'list';
        const nextUrl = new URL(window.location.href);
        nextUrl.searchParams.set('tab', nextTab);
        window.history.replaceState({}, '', nextUrl.toString());
      });
    });
  })();
</script>
