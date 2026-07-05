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
?>

<div class="container">
  <div class="page-inner">
    <div class="academic-mgmt-hero mb-4">
      <div>
        <div class="text-uppercase fw-semibold small text-white-50 mb-2">Admin Academic Console</div>
        <h3 class="fw-bold mb-2 text-white">Academic Management</h3>
        <p class="mb-0 text-white-75">Manage subjects, sections, and teacher schedules organized by grade level.</p>
      </div>
      <div class="academic-mgmt-hero-chip">
        <i class="fas fa-layer-group me-2"></i> Admin has full configuration access
      </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <style>
      .academic-mgmt-hero {
        background: linear-gradient(135deg, #0f172a 0%, #047857 55%, #0ea5e9 100%);
        color: #fff;
        border-radius: 24px;
        padding: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
      }

      .academic-mgmt-hero-chip {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 999px;
        padding: 0.8rem 1rem;
        font-weight: 600;
        white-space: nowrap;
      }

      .grade-tabs {
        flex-wrap: nowrap;
        overflow-x: auto;
        margin-bottom: 1rem;
      }

      .grade-tabs .nav-link {
        border-radius: 8px;
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
        white-space: nowrap;
      }

      .academic-card {
        border: 1px solid #e6edf5;
      }

      .table thead th {
        white-space: nowrap;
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
        scheduleCreateGradeLabel.textContent = gradeName !== '' ? gradeName : '-';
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
