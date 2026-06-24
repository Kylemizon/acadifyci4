(function () {
  const classSelect = document.getElementById('gradebookClass');
  const subjectSelect = document.getElementById('gradebookSubject');
  const quarterSelect = document.getElementById('gradebookQuarter');
  const loadButton = document.getElementById('gradebookLoadBtn');
  const editModeButton = document.getElementById('gradebookEditModeBtn');
  const exportButton = document.getElementById('gradebookExportBtn');
  const printButton = document.getElementById('gradebookPrintBtn');
  const submitButton = document.getElementById('gradebookSubmitBtn');
  const submitForm = document.getElementById('gradebookSubmitForm');
  const saveForm = document.getElementById('gradebookSaveForm');
  const saveButton = document.getElementById('gradebookSaveBtn');
  const clearButton = document.getElementById('gradebookClearBtn');
  const cancelButton = document.getElementById('gradebookCancelBtn');
  const searchInput = document.getElementById('gradebookSearch');
  const statusFilter = document.getElementById('gradebookStatus');
  const table = document.querySelector('.gradebook-table');
  const rows = Array.from(document.querySelectorAll('.gradebook-table tbody tr'));
  let editModeEnabled = false;
  const isLocked = submitButton ? submitButton.dataset.locked === '1' : false;

  function buildUrl() {
    const url = new URL(window.location.origin + window.location.pathname);
    const classValue = classSelect ? classSelect.value : '';
    const subjectValue = subjectSelect ? subjectSelect.value : '';
    const quarterValue = quarterSelect ? quarterSelect.value : 'Q1';

    if (classValue.startsWith('schedule:')) {
      url.searchParams.set('schedule_id', classValue.replace('schedule:', ''));
      url.searchParams.delete('assign_id');
    } else if (classValue.startsWith('assign:')) {
      url.searchParams.set('assign_id', classValue.replace('assign:', ''));
      url.searchParams.delete('schedule_id');
    }

    if (subjectValue) {
      url.searchParams.set('subject_id', subjectValue);
    } else {
      url.searchParams.delete('subject_id');
    }

    if (quarterValue) {
      url.searchParams.set('quarter', quarterValue);
    }

    const searchValue = searchInput ? searchInput.value.trim() : '';
    if (searchValue) {
      url.searchParams.set('search', searchValue);
    } else {
      url.searchParams.delete('search');
    }

    const statusValue = statusFilter ? statusFilter.value : 'all';
    if (statusValue && statusValue !== 'all') {
      url.searchParams.set('status', statusValue);
    } else {
      url.searchParams.delete('status');
    }

    url.searchParams.set('grade_tab', 'gradebook');
    return url.toString();
  }

  function updateLoadButton() {
    if (loadButton) {
      loadButton.href = buildUrl();
    }
  }

  function syncQuarter() {
    const url = new URL(window.location.href);
    const selectedQuarter = quarterSelect ? quarterSelect.value : 'Q1';
    url.searchParams.set('grade_tab', 'gradebook');
    url.searchParams.set('quarter', selectedQuarter);
    if (classSelect && classSelect.value.startsWith('schedule:')) {
      url.searchParams.set('schedule_id', classSelect.value.replace('schedule:', ''));
      url.searchParams.delete('assign_id');
    } else if (classSelect && classSelect.value.startsWith('assign:')) {
      url.searchParams.set('assign_id', classSelect.value.replace('assign:', ''));
      url.searchParams.delete('schedule_id');
    }
    if (subjectSelect && subjectSelect.value) {
      url.searchParams.set('subject_id', subjectSelect.value);
    }
    if (searchInput && searchInput.value.trim()) {
      url.searchParams.set('search', searchInput.value.trim());
    }
    if (statusFilter && statusFilter.value !== 'all') {
      url.searchParams.set('status', statusFilter.value);
    }
    if (loadButton) {
      loadButton.href = url.toString();
    }
  }

  function normalizeGrade(value) {
    if (value === '') {
      return '';
    }
    const number = parseFloat(value);
    if (Number.isNaN(number)) {
      return value;
    }
    return number.toFixed(2);
  }

  function isDirty() {
    const inputs = document.querySelectorAll('.gradebook-input');
    for (const input of inputs) {
      const original = normalizeGrade(input.dataset.original || '');
      const current = normalizeGrade(input.value.trim());
      if (original !== current) {
        return true;
      }
    }
    return false;
  }

  function syncActionState() {
    if (saveButton) {
      saveButton.disabled = !editModeEnabled || !isDirty();
    }
  }

  function setEditMode(enabled) {
    editModeEnabled = enabled;
    rows.forEach((row) => {
      const display = row.querySelector('.grade-value-display');
      const input = row.querySelector('.gradebook-input');
      if (!display || !input) {
        return;
      }
      display.classList.toggle('d-none', enabled);
      input.classList.toggle('d-none', !enabled);
      input.disabled = !enabled;
    });

    if (submitButton) {
      submitButton.disabled = isLocked;
    }

    syncActionState();

    if (editModeButton) {
      editModeButton.classList.toggle('btn-primary', enabled);
      editModeButton.classList.toggle('btn-outline-primary', !enabled);
      editModeButton.textContent = enabled ? 'View Mode' : 'Edit Mode';
    }
  }

  function updateStatus(row, input) {
    const value = input.value.trim();
    const original = normalizeGrade(input.dataset.original || '');
    const current = normalizeGrade(value);
    const remarksTargetId = row.querySelector('.gradebook-input')?.dataset.remarksTarget || '';
    const remarksEl = remarksTargetId ? document.getElementById(remarksTargetId) : null;
    const statusBadge = row.querySelector('.status-badge');
    const display = row.querySelector('.grade-value-display');
    const number = parseFloat(value);

    if (!remarksEl || !statusBadge || !display || !input) {
      return;
    }

    if (value === '') {
      remarksEl.textContent = '—';
      remarksEl.className = 'remarks-badge text-muted';
      statusBadge.textContent = 'Missing';
      statusBadge.className = 'status-badge grade-pill-missing';
      display.textContent = '—';
      row.dataset.status = 'Missing';
      row.dataset.remarks = '';
      return;
    }

    if (Number.isNaN(number) || number < 0 || number > 100) {
      remarksEl.textContent = 'Invalid';
      remarksEl.className = 'remarks-badge text-danger';
      statusBadge.textContent = 'Needs Update';
      statusBadge.className = 'status-badge grade-pill-warning';
      display.textContent = value;
      row.dataset.status = 'Needs Update';
      row.dataset.remarks = 'Invalid';
      return;
    }

    const remarks = number >= 75 ? 'Passed' : 'Failed';
    remarksEl.textContent = remarks;
    remarksEl.className = `remarks-badge ${number >= 75 ? 'text-success' : 'text-danger'}`;
    const changed = current !== original;
    statusBadge.textContent = changed ? 'Needs Update' : 'Saved';
    statusBadge.className = changed ? 'status-badge grade-pill-warning' : 'status-badge grade-pill-saved';
    display.textContent = number.toFixed(2);
    row.dataset.status = changed ? 'Needs Update' : 'Saved';
    row.dataset.remarks = remarks;
  }

  function filterRows() {
    const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
    const statusValue = statusFilter ? statusFilter.value.toLowerCase() : 'all';

    rows.forEach((row) => {
      const name = (row.dataset.studentName || '').toLowerCase();
      const status = (row.dataset.status || '').toLowerCase();
      const remarks = (row.dataset.remarks || '').toLowerCase();
      const matchesQuery = query === '' || name.includes(query) || remarks.includes(query);
      const matchesStatus = statusValue === 'all' || status === statusValue;
      row.style.display = matchesQuery && matchesStatus ? '' : 'none';
    });
  }

  if (classSelect) {
    classSelect.addEventListener('change', updateLoadButton);
  }
  if (subjectSelect) {
    subjectSelect.addEventListener('change', updateLoadButton);
  }
  if (quarterSelect) {
    quarterSelect.addEventListener('change', () => {
      syncQuarter();
      updateLoadButton();
    });
  }
  if (searchInput) {
    searchInput.addEventListener('input', filterRows);
  }
  if (statusFilter) {
    statusFilter.addEventListener('change', filterRows);
  }

  if (table) {
    table.querySelectorAll('.gradebook-input').forEach((input) => {
      const row = input.closest('tr');
      if (!row) {
        return;
      }
      input.addEventListener('input', () => {
        updateStatus(row, input);
        syncActionState();
        filterRows();
      });
      updateStatus(row, input);
    });
  }

  if (editModeButton) {
    editModeButton.addEventListener('click', () => {
      setEditMode(!editModeEnabled);
    });
  }

  if (cancelButton) {
    cancelButton.addEventListener('click', () => {
      document.querySelectorAll('.gradebook-input').forEach((input) => {
        input.value = input.dataset.original || '';
        const row = input.closest('tr');
        if (row) {
          updateStatus(row, input);
        }
      });
      setEditMode(false);
      filterRows();
    });
  }

  if (clearButton) {
    clearButton.addEventListener('click', () => {
      document.querySelectorAll('.gradebook-input').forEach((input) => {
        if (input.value.trim() === '') {
          input.value = '';
          const row = input.closest('tr');
          if (row) {
            updateStatus(row, input);
          }
        }
      });
      syncActionState();
      filterRows();
    });
  }

  if (saveForm) {
    saveForm.addEventListener('submit', (event) => {
      let hasError = false;
      saveForm.querySelectorAll('.gradebook-input').forEach((input) => {
        const value = parseFloat(input.value);
        if (input.value !== '' && (Number.isNaN(value) || value < 0 || value > 100)) {
          input.setCustomValidity('Enter a grade from 0 to 100.');
          hasError = true;
        } else {
          input.setCustomValidity('');
        }
      });

      if (hasError) {
        event.preventDefault();
        saveForm.reportValidity();
      }
    });
  }

  if (exportButton) {
    exportButton.addEventListener('click', () => {
      const url = new URL(buildUrl());
      url.searchParams.set('export', 'excel');
      window.location.href = url.toString();
    });
  }

  if (printButton) {
    printButton.addEventListener('click', () => window.print());
  }

  if (submitButton) {
    submitButton.addEventListener('click', (event) => {
      event.preventDefault();
      if (!window.confirm('Submit the current grades for this class?')) {
        return;
      }
      if (submitForm) {
        submitForm.requestSubmit();
      }
    });
  }

  setEditMode(false);
  updateLoadButton();
  filterRows();
})();
