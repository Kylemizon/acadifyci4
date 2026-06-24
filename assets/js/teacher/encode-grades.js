(function () {
  const quarterSelect = document.getElementById('quarterSelect');
  const quarterInput = document.getElementById('quarterInput');
  if (quarterSelect && quarterInput) {
    quarterSelect.addEventListener('change', () => {
      quarterInput.value = quarterSelect.value;
    });
  }

  function setRemarks(remarksEl, value) {
    if (!remarksEl) {
      return;
    }
    if (value === '') {
      remarksEl.textContent = '';
      remarksEl.classList.remove('text-danger');
      return;
    }
    const number = parseFloat(value);
    if (Number.isNaN(number) || number < 0 || number > 100) {
      remarksEl.textContent = 'Invalid';
      remarksEl.classList.add('text-danger');
      return;
    }
    remarksEl.classList.remove('text-danger');
    remarksEl.textContent = number >= 75 ? 'Passed' : 'Failed';
  }

  const inputs = document.querySelectorAll('.grade-input');
  inputs.forEach((input) => {
    const remarksId = input.dataset.remarks;
    const remarksEl = remarksId ? document.getElementById(remarksId) : null;
    setRemarks(remarksEl, input.value);
    input.addEventListener('input', () => setRemarks(remarksEl, input.value));
    input.addEventListener('blur', () => {
      const value = parseFloat(input.value);
      if (input.value === '' || Number.isNaN(value) || value < 0 || value > 100) {
        input.setCustomValidity('Enter a grade from 0 to 100.');
      } else {
        input.setCustomValidity('');
      }
    });
  });

  const saveAllForm = document.getElementById('saveAllGradesForm');
  if (saveAllForm) {
    saveAllForm.addEventListener('submit', (event) => {
      let hasError = false;
      inputs.forEach((input) => {
        const value = parseFloat(input.value);
        if (input.value === '' || Number.isNaN(value) || value < 0 || value > 100) {
          input.setCustomValidity('Enter a grade from 0 to 100.');
          hasError = true;
        } else {
          input.setCustomValidity('');
        }
      });
      if (hasError) {
        event.preventDefault();
        saveAllForm.reportValidity();
      }
    });
  }

  const editButtons = document.querySelectorAll('.edit-grade-btn');
  const modalStudentName = document.getElementById('modalStudentName');
  const modalGradeInput = document.getElementById('modalGradeInput');
  const modalRemarks = document.getElementById('modalRemarks');
  const modalGradeField = document.getElementById('modalGradeField');
  const editForm = document.getElementById('editGradeForm');
  const modalQuarterInput = document.getElementById('modalQuarterInput');

  if (editButtons.length > 0 && modalGradeInput && modalGradeField) {
    editButtons.forEach((button) => {
      button.addEventListener('click', () => {
        const studentId = button.dataset.studentId || '';
        const studentName = button.dataset.studentName || '';
        const grade = button.dataset.grade || '';
        const remarks = button.dataset.remarks || '';

        if (modalStudentName) modalStudentName.value = studentName;
        modalGradeInput.value = grade;
        if (modalRemarks) modalRemarks.value = remarks;
        modalGradeField.name = studentId !== '' ? `grades[${studentId}]` : 'grades[0]';
        modalGradeField.value = grade;
      });
    });

    modalGradeInput.addEventListener('input', () => {
      modalGradeField.value = modalGradeInput.value;
      const value = parseFloat(modalGradeInput.value);
      if (modalRemarks) {
        if (modalGradeInput.value === '') {
          modalRemarks.value = '';
        } else if (Number.isNaN(value) || value < 0 || value > 100) {
          modalRemarks.value = 'Invalid';
        } else {
          modalRemarks.value = value >= 75 ? 'Passed' : 'Failed';
        }
      }
    });

    if (editForm) {
      editForm.addEventListener('submit', (event) => {
        const value = parseFloat(modalGradeInput.value);
        if (modalGradeInput.value === '' || Number.isNaN(value) || value < 0 || value > 100) {
          modalGradeInput.setCustomValidity('Enter a grade from 0 to 100.');
          event.preventDefault();
          editForm.reportValidity();
          return;
        }
        modalGradeInput.setCustomValidity('');
        if (quarterSelect && modalQuarterInput) {
          modalQuarterInput.value = quarterSelect.value;
        }
        modalGradeField.value = modalGradeInput.value;
      });
    }
  }
})();
