<?php
$activeTab = $activeTab ?? 'list';
$teachers = $teachers ?? [];
$teacherSchedules = $teacherSchedules ?? [];
$teacherDependencyCounts = $teacherDependencyCounts ?? [];
$gradeSubmissions = $gradeSubmissions ?? [];
?>

<div class="container">
  <div class="page-inner">
    <div class="teacher-mgmt-hero mb-4">
      <div>
        <div class="text-uppercase fw-semibold small text-white-50 mb-2">Admin Faculty Directory</div>
        <h3 class="fw-bold mb-2 text-white">Teacher Management</h3>
        <p class="mb-0 text-white-75">Manage teacher profiles, directory list, and class schedules in one page.</p>
      </div>
      <div class="d-flex flex-column align-items-end gap-2">
        <div class="teacher-mgmt-hero-chip">
          <i class="fas fa-chalkboard-teacher me-2"></i> Admin has full faculty management access
        </div>
        <button class="btn btn-light fw-semibold" data-bs-toggle="modal" data-bs-target="#addTeacherModal">
          <i class="fas fa-plus me-1"></i>Add Teacher
        </button>
      </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <style>
      .teacher-mgmt-hero {
        background: linear-gradient(135deg, #0f172a 0%, #b45309 55%, #ea580c 100%);
        color: #fff;
        border-radius: 24px;
        padding: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
      }

      .teacher-mgmt-hero-chip {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 999px;
        padding: 0.8rem 1rem;
        font-weight: 600;
        white-space: nowrap;
      }

      .teacher-tabs .nav-link {
        border-radius: 10px;
        font-weight: 600;
      }

      .teacher-tabs .nav-link.active {
        box-shadow: 0 6px 16px rgba(2, 48, 71, 0.18);
      }

      .teacher-card {
        border: 1px solid #e6edf5;
      }

      .teacher-badge {
        border-radius: 999px;
        font-size: 0.72rem;
        padding: 0.25rem 0.6rem;
      }
    </style>

    <div class="card card-round teacher-card">
      <div class="card-header border-bottom-0 pb-0">
        <ul class="nav nav-pills teacher-tabs gap-2" id="teacherTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'add' ? 'active' : '' ?>" id="teacher-add-tab" data-bs-toggle="pill" data-bs-target="#teacher-add-panel" type="button" role="tab" aria-controls="teacher-add-panel" aria-selected="<?= $activeTab === 'add' ? 'true' : 'false' ?>">Add Teacher</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'list' ? 'active' : '' ?>" id="teacher-list-tab" data-bs-toggle="pill" data-bs-target="#teacher-list-panel" type="button" role="tab" aria-controls="teacher-list-panel" aria-selected="<?= $activeTab === 'list' ? 'true' : 'false' ?>">Teacher List</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'schedule' ? 'active' : '' ?>" id="teacher-schedule-tab" data-bs-toggle="pill" data-bs-target="#teacher-schedule-panel" type="button" role="tab" aria-controls="teacher-schedule-panel" aria-selected="<?= $activeTab === 'schedule' ? 'true' : 'false' ?>">Teacher Schedule</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'submissions' ? 'active' : '' ?>" id="teacher-submissions-tab" data-bs-toggle="pill" data-bs-target="#teacher-submissions-panel" type="button" role="tab" aria-controls="teacher-submissions-panel" aria-selected="<?= $activeTab === 'submissions' ? 'true' : 'false' ?>">Grade Submissions</button>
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

          <div class="tab-pane fade <?= $activeTab === 'schedule' ? 'show active' : '' ?>" id="teacher-schedule-panel" role="tabpanel" aria-labelledby="teacher-schedule-tab" tabindex="0">
            <?= view('Admin/Teacher Management/tabs/teacher_schedule', ['teacherSchedules' => $teacherSchedules]) ?>
          </div>

          <div class="tab-pane fade <?= $activeTab === 'submissions' ? 'show active' : '' ?>" id="teacher-submissions-panel" role="tabpanel" aria-labelledby="teacher-submissions-tab" tabindex="0">
            <?= view('Admin/Teacher Management/tabs/grade_submissions', ['gradeSubmissions' => $gradeSubmissions]) ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="addTeacherModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Teacher</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?= base_url('admin/teacher-management/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body row g-3">
          <div class="col-md-4">
            <label class="form-label">First Name</label>
            <input type="text" name="first_name" class="form-control" placeholder="e.g. Maria" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Last Name</label>
            <input type="text" name="last_name" class="form-control" placeholder="e.g. Cruz" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Contact Number</label>
            <input type="text" name="contact_number" class="form-control" placeholder="09XXXXXXXXX">
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="teacher@acadify.edu" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Username (optional)</label>
            <input type="text" name="username" class="form-control" placeholder="Defaults to email">
          </div>
          <div class="col-md-6">
            <label class="form-label">Password (optional)</label>
            <input type="text" name="password" class="form-control" placeholder="Defaults to Teacher@123">
          </div>
          <div class="col-md-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save Teacher</button>
        </div>
      </form>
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
          'teacher-schedule-tab': 'schedule',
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
