<?php
$activeGradeTab = $activeGradeTab ?? 0;
$gradeLevelsWithContent = $gradeLevelsWithContent ?? [];
$teachers = $teachers ?? [];
$subjects = $subjects ?? [];
$sections = $sections ?? [];
$schedules = $schedules ?? [];
$gradeLevels = $gradeLevels ?? [];
$rooms = $rooms ?? [];
$adviserAssignments = $adviserAssignments ?? [];
$adviserAssignedKeys = $adviserAssignedKeys ?? [];
$supportsAdviserAssignment = $supportsAdviserAssignment ?? false;
$defaultSchoolYear = $defaultSchoolYear ?? '';
$summary = $summary ?? ['gradeLevels' => 0, 'subjects' => 0, 'sections' => 0, 'schedules' => 0, 'sectionsWithAdviser' => 0, 'sectionsWithoutAdviser' => 0];
$hasActiveSchoolYear = (bool) ($hasActiveSchoolYear ?? false);
?>

<div class="container">
  <div class="page-inner">
    <div class="am-hero mb-4">
      <div class="am-hero-intro">
        <div class="am-hero-eyebrow">Admin &middot; Academic Console</div>
        <h3 class="am-hero-title">Academic Management</h3>
        <p class="am-hero-sub">Configure subjects, sections, and teacher schedules organized by grade level.</p>
      </div>
      <div class="am-hero-stats">
        <div class="am-stat">
          <span class="am-stat-value"><?= esc((string) $summary['gradeLevels']) ?></span>
          <span class="am-stat-label">Grade Levels</span>
        </div>
        <div class="am-stat">
          <span class="am-stat-value"><?= esc((string) $summary['subjects']) ?></span>
          <span class="am-stat-label">Subjects</span>
        </div>
        <div class="am-stat">
          <span class="am-stat-value"><?= esc((string) $summary['sections']) ?></span>
          <span class="am-stat-label">Sections</span>
        </div>
        <div class="am-stat">
          <span class="am-stat-value"><?= esc((string) $summary['schedules']) ?></span>
          <span class="am-stat-label">Class Schedules</span>
        </div>
        <div class="am-stat">
          <span class="am-stat-value <?= $summary['sectionsWithoutAdviser'] > 0 ? 'am-stat-warn' : 'am-stat-good' ?>"><?= esc((string) $summary['sectionsWithoutAdviser']) ?></span>
          <span class="am-stat-label">Need Adviser</span>
        </div>
      </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success d-flex align-items-center gap-2"><i class="fas fa-check-circle"></i><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger d-flex align-items-center gap-2"><i class="fas fa-exclamation-triangle"></i><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if (! $hasActiveSchoolYear): ?>
      <div class="alert alert-warning d-flex align-items-center gap-2">
        <i class="fas fa-lock"></i>
        <div>
          No active school year — Sections, Class Schedules, and Teacher Assignments cannot be created until one is activated.
          Grade Levels and Subjects are unaffected.
          <a href="<?= base_url('admin/academic-calendar') ?>" class="alert-link">Go to Academic Calendar</a>.
        </div>
      </div>
    <?php endif; ?>

    <style>
      .am-hero {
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

      .am-hero-eyebrow {
        text-transform: uppercase;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 6px;
      }

      .am-hero-title {
        font-weight: 700;
        color: #fff;
        margin-bottom: 6px;
        text-wrap: balance;
      }

      .am-hero-sub {
        margin: 0;
        color: rgba(255, 255, 255, 0.82);
        max-width: 48ch;
      }

      .am-hero-stats {
        display: flex;
        gap: 10px;
      }

      .am-stat {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 14px;
        padding: 10px 16px;
        min-width: 78px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .am-stat-value {
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
        color: #fff;
      }

      .am-stat-value.am-stat-good { color: #86efac; }
      .am-stat-value.am-stat-warn { color: #fde68a; }

      .am-stat-label {
        text-transform: uppercase;
        font-size: 0.6rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: rgba(255, 255, 255, 0.7);
        margin-top: 2px;
        white-space: nowrap;
      }

      .grade-tabs {
        flex-wrap: nowrap;
        overflow-x: auto;
        margin-bottom: 1rem;
      }

      .grade-tabs .nav-link {
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 600;
        padding: 0.5rem 1.1rem;
        white-space: nowrap;
        color: #57534e;
      }

      .grade-tabs .nav-link.active {
        background: #047857;
        color: #fff;
        box-shadow: 0 6px 16px rgba(4, 120, 87, 0.25);
      }

      .academic-card {
        border: 1px solid #e6ede8;
      }

      .table thead th {
        background: #0f172a;
        color: #fff;
        border-bottom: 0;
      }

      .am-chip {
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.3rem 0.7rem;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        white-space: nowrap;
      }

      .am-chip-code { background: #ecfdf5; color: #047857; }
      .am-chip-core { background: #ecfdf5; color: #047857; }
      .am-chip-elective { background: #f5f5f4; color: #57534e; }
      .am-chip-room { background: #e0f2fe; color: #0369a1; }
      .am-chip-noroom { background: #fef3c7; color: #92400e; }

      .am-chip-adviser-assigned { background: #dcfce7; color: #15803d; }
      .am-chip-adviser-taken { background: #f5f5f4; color: #78716c; }
      .am-chip-adviser-elsewhere { background: #fef3c7; color: #92400e; }

      .am-row-actions .btn {
        border-radius: 8px;
      }

      .am-avatar {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #ecfdf5;
        color: #047857;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.75rem;
        flex-shrink: 0;
      }

      @media (max-width: 767.98px) {
        .am-hero { padding: 22px; }
        .am-hero-stats { width: 100%; justify-content: space-between; }
        .am-stat { flex: 1; min-width: 0; padding: 10px 6px; }
      }
    </style>

    <div class="card card-round academic-card">
      <div class="card-body">
        <?= view('Admin/Academic Management/tabs/overview_grade_levels', ['gradeLevelsWithContent' => $gradeLevelsWithContent, 'activeGradeTab' => $activeGradeTab, 'teachers' => $teachers, 'rooms' => $rooms]) ?>
      </div>
    </div>

    <?= view('Admin/Academic Management/partials/schedule_section', ['schedules' => $schedules, 'teachers' => $teachers, 'subjects' => $subjects, 'sections' => $sections, 'gradeLevels' => $gradeLevels, 'rooms' => $rooms, 'adviserAssignedKeys' => $adviserAssignedKeys, 'defaultSchoolYear' => $defaultSchoolYear]) ?>

    <?= view('Admin/Academic Management/partials/assigned', ['adviserAssignments' => $adviserAssignments, 'supportsAdviserAssignment' => $supportsAdviserAssignment]) ?>
  </div>
</div>

<script>
  (function () {
    function filterScheduleTable(gradeId) {
      const rows = document.querySelectorAll('[data-schedule-row]');
      const emptyRow = document.querySelector('[data-schedule-empty]');
      let visibleCount = 0;

      rows.forEach((row) => {
        const rowGradeId = row.getAttribute('data-grade-id') || '';
        const matches = gradeId === '' || gradeId === '0' || rowGradeId === gradeId;
        row.style.display = matches ? '' : 'none';
        if (matches) {
          visibleCount += 1;
        }
      });

      if (emptyRow) {
        emptyRow.style.display = visibleCount === 0 ? '' : 'none';
      }
    }

    const activeGradeId = '<?= (string) (int) $activeGradeTab ?>';
    const initialGradeButton = document.querySelector('[data-grade-tab-btn].active');
    const initialGradeId = (activeGradeId && activeGradeId !== '0')
      ? activeGradeId
      : (initialGradeButton ? (initialGradeButton.getAttribute('data-grade-tab-btn') || '') : '');
    const scheduleCreateGradeInput = document.getElementById('scheduleCreateGradeInput');
    const scheduleCreateGradeLabel = document.getElementById('scheduleCreateGradeLabel');

    const scheduleCreateForm = scheduleCreateGradeInput ? scheduleCreateGradeInput.closest('form') : null;

    function parseTimeToMinutes(value) {
      if (!value) {
        return null;
      }

      const parts = value.split(':');
      if (parts.length < 2) {
        return null;
      }

      const hours = Number(parts[0]);
      const minutes = Number(parts[1]);

      if (!Number.isFinite(hours) || !Number.isFinite(minutes)) {
        return null;
      }

      return (hours * 60) + minutes;
    }

    function showFieldError(field, message) {
      clearFieldError(field);
      field.classList.add('is-invalid');
      const feedback = document.createElement('div');
      feedback.className = 'invalid-feedback schedule-field-error';
      feedback.textContent = message;
      field.insertAdjacentElement('afterend', feedback);
      field.focus();
    }

    function clearFieldError(field) {
      field.classList.remove('is-invalid');
      const existing = field.parentElement.querySelector('.schedule-field-error');
      if (existing) {
        existing.remove();
      }
    }

    function validateScheduleForm(form) {
      const sectionSelect = form.querySelector('[data-schedule-section]');
      if (sectionSelect && sectionSelect.value !== '') {
        const selectedOption = sectionSelect.options[sectionSelect.selectedIndex];
        if (selectedOption && selectedOption.getAttribute('data-has-room') === '0') {
          showFieldError(sectionSelect, 'This section has no room assigned. Go to Academic Management → Sections and assign a room first.');
          return false;
        }
      }
      if (sectionSelect) {
        clearFieldError(sectionSelect);
      }

      const startInput = form.querySelector('[name="start_time"]');
      const endInput = form.querySelector('[name="end_time"]');
      if (startInput && endInput) {
        const startMinutes = parseTimeToMinutes(startInput.value);
        const endMinutes = parseTimeToMinutes(endInput.value);
        if (startMinutes !== null && endMinutes !== null && startMinutes >= endMinutes) {
          showFieldError(endInput, 'End time must be after start time.');
          return false;
        }
        if (endInput) {
          clearFieldError(endInput);
        }
      }

      return true;
    }

    const scheduleForms = document.querySelectorAll('[data-schedule-form]');
    scheduleForms.forEach((form) => {
      form.addEventListener('submit', function (event) {
        if (!validateScheduleForm(form)) {
          event.preventDefault();
          event.stopPropagation();
        }
      });
    });

    function syncScheduleCreateGrade(gradeId) {
      if (!scheduleCreateGradeInput || !scheduleCreateGradeLabel) {
        return;
      }

      const nextGradeId = gradeId && gradeId !== '0' ? gradeId : '';
      scheduleCreateGradeInput.value = nextGradeId;

      if (nextGradeId === '') {
        scheduleCreateGradeLabel.textContent = '-';
      } else {
        const gradeButton = document.querySelector(`[data-grade-tab-btn="${nextGradeId}"]`);
        let gradeName = '';
        if (gradeButton) {
          gradeName = gradeButton.getAttribute('data-grade-name') || '';
          if (gradeName === '') {
            gradeName = (gradeButton.textContent || '').trim();
          }
        }
        scheduleCreateGradeLabel.textContent = gradeName !== '' ? gradeName ?: 'None';
      }

      if (scheduleCreateForm) {
        const gradeSelectShim = { value: scheduleCreateGradeInput.value, closest: () => scheduleCreateForm };
        filterScheduleOptions(gradeSelectShim);

        const subjectSelect = scheduleCreateForm.querySelector('[data-schedule-subject]');
        const sectionSelect = scheduleCreateForm.querySelector('[data-schedule-section]');
        const disableTargets = nextGradeId === '';

        [subjectSelect, sectionSelect].forEach((select) => {
          if (!select) {
            return;
          }

          select.disabled = disableTargets;
          if (disableTargets) {
            select.value = '';
          }
        });
      }
    }

    syncScheduleCreateGrade(initialGradeId);

    // Handle grade level tab clicks
    const gradeTabButtons = document.querySelectorAll('[data-grade-tab-btn]');
    gradeTabButtons.forEach((button) => {
      button.addEventListener('click', function () {
        const gradeTabId = this.getAttribute('data-grade-tab-btn');
        const nextUrl = new URL(window.location.href);
        nextUrl.searchParams.set('grade_tab', gradeTabId);
        window.history.replaceState({}, '', nextUrl.toString());
        filterScheduleTable(gradeTabId || '0');
        syncScheduleCreateGrade(gradeTabId || '');
      });
    });

    const subjectCreateModal = document.getElementById('subjectCreateModal');
    if (subjectCreateModal) {
      subjectCreateModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        if (!button) {
          return;
        }

        const gradeId = button.getAttribute('data-grade-id') || '';
        const gradeName = button.getAttribute('data-grade-name') || '';
        const gradeInput = document.getElementById('createSubjectGrade');
        const gradeLabel = document.getElementById('createSubjectGradeLabel');

        if (gradeInput) {
          gradeInput.value = gradeId;
        }
        if (gradeLabel) {
          gradeLabel.value = gradeName;
        }
      });
    }

    const sectionCreateModal = document.getElementById('sectionCreateModal');
    if (sectionCreateModal) {
      sectionCreateModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        if (!button) {
          return;
        }

        const gradeId = button.getAttribute('data-grade-id') || '';
        const gradeName = button.getAttribute('data-grade-name') || '';
        const gradeInput = document.getElementById('createSectionGrade');
        const gradeLabel = document.getElementById('createSectionGradeLabel');

        if (gradeInput) {
          gradeInput.value = gradeId;
        }
        if (gradeLabel) {
          gradeLabel.value = gradeName;
        }
      });
    }

    function filterScheduleOptions(gradeSelect) {
      const gradeId = gradeSelect.value;
      const form = gradeSelect.closest('form');
      if (!form) {
        return;
      }

      const subjectSelect = form.querySelector('[data-schedule-subject]');
      const sectionSelect = form.querySelector('[data-schedule-section]');
      const targetSelects = [subjectSelect, sectionSelect].filter(Boolean);

      targetSelects.forEach((select) => {
        Array.from(select.options).forEach((option, index) => {
          if (index === 0) {
            option.hidden = false;
            return;
          }

          const optionGrade = option.getAttribute('data-grade-id') || '';
          const visible = gradeId === '' || optionGrade === gradeId;
          option.hidden = !visible;
          if (!visible && option.selected) {
            select.value = '';
          }
        });
      });
    }
    const scheduleGradeSelects = document.querySelectorAll('[data-schedule-grade]');
    scheduleGradeSelects.forEach((select) => {
      select.addEventListener('change', function () {
        filterScheduleOptions(this);
      });
      filterScheduleOptions(select);
    });

    const scheduleEditModals = document.querySelectorAll('[id^="scheduleEditModal"]');
    scheduleEditModals.forEach((modal) => {
      modal.addEventListener('show.bs.modal', function () {
        const gradeSelect = modal.querySelector('[data-schedule-grade]');
        if (gradeSelect) {
          filterScheduleOptions(gradeSelect);
        }
      });
    });

    filterScheduleTable(initialGradeId);
  })();
</script>
