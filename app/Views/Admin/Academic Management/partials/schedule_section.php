<?php
$schedules = $schedules ?? [];
$teachers = $teachers ?? [];
$subjects = $subjects ?? [];
$sections = $sections ?? [];
$gradeLevels = $gradeLevels ?? [];
$rooms = $rooms ?? [];
?>

<div class="card card-round academic-card mt-4">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
      <div>
        <h5 class="mb-1">Teacher Scheduling</h5>
        <p class="text-muted mb-0">Assign teachers to subjects and sections with time slots.</p>
      </div>
    </div>

    <form class="row g-3 align-items-end mb-4" action="<?= base_url('admin/academic-management/schedules/store') ?>" method="post" data-schedule-form>
      <?= csrf_field() ?>
      <div class="col-md-2">
        <label class="form-label">Grade</label>
        <div class="form-control-plaintext" id="scheduleCreateGradeLabel">-</div>
        <input type="hidden" id="scheduleCreateGradeInput" name="grade_level_id" value="">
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
            ?>
            <option value="<?= esc((string) ($section['section_id'] ?? 0)) ?>" data-grade-id="<?= $sectionGradeId ?>">
              <?= esc($sectionGrade !== '' ? ($sectionGrade . ' - ' . $sectionName) : $sectionName) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Day</label>
        <input type="text" name="day_pattern" class="form-control" placeholder="e.g., Mon/Wed/Fri" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">Start Time</label>
        <input type="time" name="start_time" class="form-control" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">End Time</label>
        <input type="time" name="end_time" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Room (Optional)</label>
        <select name="room_id" class="form-select">
          <option value="">Select room</option>
          <?php foreach ($rooms as $room): ?>
            <?php
              $roomId = (int) ($room['room_id'] ?? 0);
              $roomName = (string) ($room['room_name'] ?? '');
              $capacity = (int) ($room['capacity'] ?? 0);
              $roomLabel = $capacity > 0 ? ($roomName . ' (' . $capacity . ')') : $roomName;
            ?>
            <option value="<?= $roomId ?>">
              <?= esc($roomLabel) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2 text-end">
        <button class="btn btn-primary w-100" type="submit">Assign Teacher</button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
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
          <?php foreach ($schedules as $schedule): ?>
            <?php
              $scheduleId = (int) ($schedule['schedule_id'] ?? 0);
              $teacherName = trim((string) (($schedule['first_name'] ?? '') . ' ' . ($schedule['last_name'] ?? '')));
              $subjectName = (string) ($schedule['subject_name'] ?? '');
              $sectionName = (string) ($schedule['section_name'] ?? '');
              $gradeName = (string) ($schedule['grade_name'] ?? '');
              $dayPattern = (string) ($schedule['day_pattern'] ?? '');
              $roomValue = (string) ($schedule['room_name'] ?? '');
              $startTime = (string) ($schedule['start_time'] ?? '');
              $endTime = (string) ($schedule['end_time'] ?? '');
              $timeLabel = ($startTime !== '' && $endTime !== '')
                ? (date('g:i A', strtotime($startTime)) . ' - ' . date('g:i A', strtotime($endTime)))
                : '-';

              $roomLabel = $roomValue;
              if ($roomLabel === '') {
                $roomLabel = (string) ($schedule['room'] ?? '');
              }
              if ($roomLabel === '' && isset($schedule['room_id'])) {
                $roomId = (int) $schedule['room_id'];
                foreach ($rooms as $room) {
                  if ((int) ($room['room_id'] ?? 0) === $roomId) {
                    $roomLabel = (string) ($room['room_name'] ?? '');
                    break;
                  }
                }
              }
            ?>
            <tr data-schedule-row data-grade-id="<?= (int) ($schedule['grade_level_id'] ?? 0) ?>">
              <td><?= esc($teacherName !== '' ? $teacherName : 'N/A') ?></td>
              <td><?= esc($subjectName) ?></td>
              <td>
                <?= esc($sectionName) ?>
                <?php if ($gradeName !== ''): ?>
                  <span class="badge bg-primary-subtle text-primary-emphasis ms-2"><?= esc($gradeName) ?></span>
                <?php endif; ?>
              </td>
              <td><?= esc($dayPattern !== '' ? $dayPattern : '-') ?></td>
              <td><?= esc($timeLabel) ?></td>
              <td><?= esc($roomLabel !== '' ? $roomLabel : '-') ?></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#scheduleEditModal<?= $scheduleId ?>">Edit</button>
                <form action="<?= base_url('admin/academic-management/schedules/delete/' . $scheduleId) ?>" method="post" class="d-inline">
                  <?= csrf_field() ?>
                  <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Delete this schedule entry?')">Del</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($schedules)): ?>
            <tr data-schedule-empty>
              <td colspan="7" class="text-center text-muted py-4">No schedule entries yet.</td>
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
                <input type="text" class="form-control" value="<?= esc($gradeLabel !== '' ? $gradeLabel : 'N/A') ?>" readonly>
                <input type="hidden" name="grade_level_id" value="<?= esc((string) $gradeLevelId) ?>">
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
                    ?>
                    <option value="<?= esc((string) ($section['section_id'] ?? 0)) ?>" data-grade-id="<?= $sectionGradeId ?>" <?= (int) ($section['section_id'] ?? 0) === $sectionId ? 'selected' : '' ?>>
                      <?= esc($sectionGrade !== '' ? ($sectionGrade . ' - ' . $sectionName) : $sectionName) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Day</label>
                <input type="text" name="day_pattern" class="form-control" value="<?= esc($dayPattern) ?>" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Room (Optional)</label>
                <select name="room_id" class="form-select">
                  <option value="">Select room</option>
                  <?php foreach ($rooms as $roomOption): ?>
                    <?php
                      $roomId = (int) ($roomOption['room_id'] ?? 0);
                      $roomName = (string) ($roomOption['room_name'] ?? '');
                      $capacity = (int) ($roomOption['capacity'] ?? 0);
                      $roomLabel = $capacity > 0 ? ($roomName . ' (' . $capacity . ')') : $roomName;
                      $isSelected = $roomId > 0 && $roomId === (int) ($schedule['room_id'] ?? 0);
                      if (! $isSelected && $roomValue !== '' && $roomValue === $roomName) {
                        $isSelected = true;
                      }
                    ?>
                    <option value="<?= $roomId ?>" <?= $isSelected ? 'selected' : '' ?>>
                      <?= esc($roomLabel) ?>
                    </option>
                  <?php endforeach; ?>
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
<?php endforeach; ?>
