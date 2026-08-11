<?php
$schedules = $schedules ?? [];
$teachers = $teachers ?? [];
$subjects = $subjects ?? [];
$sections = $sections ?? [];
$gradeLevels = $gradeLevels ?? [];
$rooms = $rooms ?? [];
$adviserAssignedKeys = $adviserAssignedKeys ?? [];
$defaultSchoolYear = $defaultSchoolYear ?? '';
?>

<div class="card card-round academic-card mt-4">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
      <div>
        <h5 class="mb-1">Teacher Scheduling</h5>
        <p class="text-muted mb-0">Assign teachers to subjects and sections with time slots.</p>
      </div>
    </div>

    <form class="row g-3 align-items-end mb-4 am-schedule-form" action="<?= base_url('admin/academic-management/schedules/store') ?>" method="post" data-schedule-form>
      <?= csrf_field() ?>
      <div class="col-md-2">
        <label class="form-label">Grade</label>
        <div class="form-control-plaintext" id="scheduleCreateGradeLabel">-</div>
        <input type="hidden" id="scheduleCreateGradeInput" value="">
      </div>
      <div class="col-md-3">
        <label class="form-label">Teacher</label>
        <select name="teacher_id" class="form-select" required>
          <option value="">Select teacher</option>
          <?php foreach ($teachers as $teacher): ?>
            <?php $teacherName = trim((string) (($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? ''))); ?>
            <option value="<?= esc((string) ($teacher['teacher_id'] ?? 0)) ?>"><?= esc($teacherName) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Subject</label>
        <select name="subject_id" class="form-select" data-schedule-subject required>
          <option value="">Select subject</option>
          <?php foreach ($subjects as $subject): ?>
            <?php
              $subjectName = (string) ($subject['subject_name'] ?? '');
              $subjectGrade = (string) ($subject['grade_name'] ?? '');
              $subjectGradeId = (int) ($subject['grade_level_id'] ?? 0);
            ?>
            <option value="<?= esc((string) ($subject['subject_id'] ?? 0)) ?>" data-grade-id="<?= $subjectGradeId ?>">
              <?= esc($subjectGrade !== '' ? ($subjectGrade . ' - ' . $subjectName) : $subjectName) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Section</label>
        <select name="section_id" class="form-select" data-schedule-section required>
          <option value="">Select section</option>
          <?php foreach ($sections as $section): ?>
            <?php
              $sectionName = (string) ($section['section_name'] ?? '');
              $sectionGrade = (string) ($section['grade_name'] ?? '');
              $sectionGradeId = (int) ($section['grade_level_id'] ?? 0);
              $sectionRoom = (string) ($section['room_name'] ?? '');
              $sectionLabel = $sectionGrade !== '' ? ($sectionGrade . ' - ' . $sectionName) : $sectionName;
              if ($sectionRoom !== '') {
                $sectionLabel .= ' (' . $sectionRoom . ')';
              }
            ?>
            <option value="<?= esc((string) ($section['section_id'] ?? 0)) ?>" data-grade-id="<?= $sectionGradeId ?>" data-has-room="<?= $sectionRoom !== '' ? '1' : '0' ?>">
              <?= esc($sectionLabel) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Day</label>
        <select name="day_pattern" class="form-select" required>
          <option value="">Select days</option>
          <option value="MWF">MWF (Mon/Wed/Fri)</option>
          <option value="TTH">TTH (Tue/Thu)</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Start Time</label>
        <input type="time" name="start_time" class="form-control" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">End Time</label>
        <input type="time" name="end_time" class="form-control" required>
      </div>
      <div class="col-md-2 text-end">
        <button class="btn btn-primary w-100" type="submit">Assign Teacher</button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th style="width:40px">#</th>
            <th>Teacher</th>
            <th>Subject</th>
            <th>Section</th>
            <th>Day</th>
            <th>Time</th>
            <th>Room</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($schedules as $schedIdx => $schedule): ?>
            <?php
              $scheduleId = (int) ($schedule['schedule_id'] ?? 0);
              $teacherName = trim((string) (($schedule['first_name'] ?? '') . ' ' . ($schedule['last_name'] ?? '')));
              $subjectName = (string) ($schedule['subject_name'] ?? '');
              $sectionName = (string) ($schedule['section_name'] ?? '');
              $gradeName = (string) ($schedule['grade_name'] ?? '');
              $dayPattern = (string) ($schedule['day_pattern'] ?? '');
              $roomLabel = (string) ($schedule['room_name'] ?? '');
              $startTime = (string) ($schedule['start_time'] ?? '');
              $endTime = (string) ($schedule['end_time'] ?? '');
              $timeLabel = ($startTime !== '' && $endTime !== '')
                ? (date('g:i A', strtotime($startTime)) . ' - ' . date('g:i A', strtotime($endTime)))
                : 'None';

              $rowSectionId = (int) ($schedule['section_id'] ?? 0);
              $rowTeacherId = (int) ($schedule['teacher_id'] ?? 0);
              $sectionAdviserTeacherId = $adviserAssignedKeys[$rowSectionId] ?? null;
              $isThisTeacherTheAdviser = $sectionAdviserTeacherId !== null && $sectionAdviserTeacherId === $rowTeacherId;
              $isSectionAdviserTaken = $sectionAdviserTeacherId !== null;

              // A teacher can only advise one section at a time (isTeacherAlreadyAdviser()
              // enforces this server-side) — reflect that here so Assign isn't offered
              // for a teacher who already advises a different section.
              $teacherAdvisesElsewhere = false;
              if (! $isThisTeacherTheAdviser && $rowTeacherId > 0) {
                foreach ($adviserAssignedKeys as $otherSectionId => $otherTeacherId) {
                  if ($otherTeacherId === $rowTeacherId && $otherSectionId !== $rowSectionId) {
                    $teacherAdvisesElsewhere = true;
                    break;
                  }
                }
              }

              $isRowDisabled = $isSectionAdviserTaken || $teacherAdvisesElsewhere;
            ?>
            <tr data-schedule-row data-grade-id="<?= (int) ($schedule['grade_level_id'] ?? 0) ?>">
              <td><?= $schedIdx + 1 ?></td>
              <td class="fw-semibold"><?= esc($teacherName !== '' ? $teacherName : 'None') ?></td>
              <td><?= esc($subjectName) ?></td>
              <td>
                <?= esc($sectionName) ?>
                <?php if ($gradeName !== ''): ?>
                  <span class="am-chip am-chip-code ms-1"><?= esc($gradeName) ?></span>
                <?php endif; ?>
              </td>
              <td><span class="am-chip am-chip-room"><i class="fas fa-calendar-alt"></i> <?= esc($dayPattern !== '' ? $dayPattern : 'None') ?></span></td>
              <td><?= esc($timeLabel) ?></td>
              <td><?= esc($roomLabel !== '' ? $roomLabel : 'None') ?></td>
              <td class="text-end am-row-actions">
                <?php if ($isThisTeacherTheAdviser): ?>
                  <span class="am-chip am-chip-adviser-assigned" title="This teacher is the section adviser"><i class="fas fa-star"></i> Adviser</span>
                <?php elseif ($isSectionAdviserTaken): ?>
                  <span class="am-chip am-chip-adviser-taken" title="This section already has a different adviser assigned"><i class="fas fa-lock"></i> Has Adviser</span>
                <?php elseif ($teacherAdvisesElsewhere): ?>
                  <span class="am-chip am-chip-adviser-elsewhere" title="This teacher already advises a different section"><i class="fas fa-random"></i> Advises Elsewhere</span>
                <?php else: ?>
                  <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#assignAdviserModal<?= $scheduleId ?>">
                    <i class="fas fa-user-check me-1"></i>Assign Adviser
                  </button>
                <?php endif; ?>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#scheduleEditModal<?= $scheduleId ?>" title="Edit schedule"><i class="fas fa-pen"></i></button>
                <form action="<?= base_url('admin/academic-management/schedules/delete/' . $scheduleId) ?>" method="post" class="d-inline">
                  <?= csrf_field() ?>
                  <button class="btn btn-sm btn-outline-danger" type="submit" title="Delete schedule" onclick="return confirm('Delete this schedule entry?')"><i class="fas fa-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($schedules)): ?>
            <tr data-schedule-empty>
              <td colspan="8" class="text-center text-muted py-4">No schedule entries yet.</td>
            </tr>
          <?php else: ?>
            <tr data-schedule-empty style="display:none;">
              <td colspan="7" class="text-center text-muted py-4">No schedule entries for this grade.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php foreach ($schedules as $schedule): ?>
  <?php
    $scheduleId = (int) ($schedule['schedule_id'] ?? 0);
    $teacherId = (int) ($schedule['teacher_id'] ?? 0);
    $subjectId = (int) ($schedule['subject_id'] ?? 0);
    $sectionId = (int) ($schedule['section_id'] ?? 0);
    $gradeLevelId = (int) ($schedule['grade_level_id'] ?? 0);
    $dayPattern = (string) ($schedule['day_pattern'] ?? '');
    $roomId = (int) ($schedule['room_id'] ?? 0);
    $roomValue = (string) ($schedule['room_name'] ?? '');
    if ($roomValue === '') {
      $roomValue = (string) ($schedule['room'] ?? '');
    }
    $startTime = (string) ($schedule['start_time'] ?? '');
    $endTime = (string) ($schedule['end_time'] ?? '');
    $gradeLabel = '';
    foreach ($gradeLevels as $gradeLevel) {
        if ((int) ($gradeLevel['grade_level_id'] ?? 0) === $gradeLevelId) {
            $gradeLabel = (string) ($gradeLevel['grade_name'] ?? '');
            break;
        }
    }
    $teacherName = trim((string) (($schedule['first_name'] ?? '') . ' ' . ($schedule['last_name'] ?? '')));
    $sectionName = (string) ($schedule['section_name'] ?? '');
  ?>
  <div class="modal fade" id="scheduleEditModal<?= $scheduleId ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Schedule</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?= base_url('admin/academic-management/schedules/update/' . $scheduleId) ?>" method="post" data-schedule-form>
          <?= csrf_field() ?>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">Grade</label>
                <input type="text" class="form-control" value="<?= esc($gradeLabel !== '' ? $gradeLabel : 'None') ?>" readonly>
              </div>
              <div class="col-md-4">
                <label class="form-label">Teacher</label>
                <select name="teacher_id" class="form-select" required>
                  <option value="">Select teacher</option>
                  <?php foreach ($teachers as $teacher): ?>
                    <?php $teacherName = trim((string) (($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? ''))); ?>
                    <option value="<?= esc((string) ($teacher['teacher_id'] ?? 0)) ?>" <?= (int) ($teacher['teacher_id'] ?? 0) === $teacherId ? 'selected' : '' ?>>
                      <?= esc($teacherName) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Subject</label>
                <select name="subject_id" class="form-select" data-schedule-subject required>
                  <option value="">Select subject</option>
                  <?php foreach ($subjects as $subject): ?>
                    <?php
                      $subjectName = (string) ($subject['subject_name'] ?? '');
                      $subjectGrade = (string) ($subject['grade_name'] ?? '');
                      $subjectGradeId = (int) ($subject['grade_level_id'] ?? 0);
                    ?>
                    <option value="<?= esc((string) ($subject['subject_id'] ?? 0)) ?>" data-grade-id="<?= $subjectGradeId ?>" <?= (int) ($subject['subject_id'] ?? 0) === $subjectId ? 'selected' : '' ?>>
                      <?= esc($subjectGrade !== '' ? ($subjectGrade . ' - ' . $subjectName) : $subjectName) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Section</label>
                <select name="section_id" class="form-select" data-schedule-section required>
                  <option value="">Select section</option>
                  <?php foreach ($sections as $section): ?>
                    <?php
                      $sectionName = (string) ($section['section_name'] ?? '');
                      $sectionGrade = (string) ($section['grade_name'] ?? '');
                      $sectionGradeId = (int) ($section['grade_level_id'] ?? 0);
                      $sectionRoom = (string) ($section['room_name'] ?? '');
                      $sectionLabel = $sectionGrade !== '' ? ($sectionGrade . ' - ' . $sectionName) : $sectionName;
                      if ($sectionRoom !== '') {
                        $sectionLabel .= ' (' . $sectionRoom . ')';
                      }
                    ?>
                    <option value="<?= esc((string) ($section['section_id'] ?? 0)) ?>" data-grade-id="<?= $sectionGradeId ?>" <?= (int) ($section['section_id'] ?? 0) === $sectionId ? 'selected' : '' ?>>
                      <?= esc($sectionLabel) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Day</label>
                <select name="day_pattern" class="form-select" required>
                  <option value="">Select days</option>
                  <option value="MWF" <?= $dayPattern === 'MWF' ? 'selected' : '' ?>>MWF (Mon/Wed/Fri)</option>
                  <option value="TTH" <?= $dayPattern === 'TTH' ? 'selected' : '' ?>>TTH (Tue/Thu)</option>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Start Time</label>
                <input type="time" name="start_time" class="form-control" value="<?= esc($startTime) ?>" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">End Time</label>
                <input type="time" name="end_time" class="form-control" value="<?= esc($endTime) ?>" required>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Update Schedule</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="assignAdviserModal<?= $scheduleId ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Assign Section Adviser</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?= base_url('admin/academic-management/advisers/assign') ?>" method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="teacher_id" value="<?= $teacherId ?>">
          <input type="hidden" name="section_id" value="<?= $sectionId ?>">
          <div class="modal-body row g-3">
            <div class="col-12">
              <label class="form-label">Teacher</label>
              <input type="text" class="form-control" value="<?= esc($teacherName !== '' ? $teacherName : 'None') ?>" readonly>
            </div>
            <div class="col-md-6">
              <label class="form-label">Grade</label>
              <input type="text" class="form-control" value="<?= esc($gradeLabel !== '' ? $gradeLabel : 'None') ?>" readonly>
            </div>
            <div class="col-md-6">
              <label class="form-label">Section</label>
              <input type="text" class="form-control" value="<?= esc($sectionName !== '' ? $sectionName : 'None') ?>" readonly>
            </div>
            <div class="col-md-6">
              <label class="form-label">School Year</label>
              <input type="text" name="school_year" class="form-control" value="<?= esc($defaultSchoolYear) ?>" pattern="\d{4}-\d{4}" title="Use format YYYY-YYYY." required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Term</label>
              <input type="text" name="term" class="form-control" value="Whole Year" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Assign Adviser</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>
