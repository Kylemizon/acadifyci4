<?php
$roomInfoRows = $roomInfoRows ?? [];
?>
<div class="container">
  <div class="page-inner">
    <div class="page-header">
      <h3 class="fw-bold mb-3">Room Information</h3>
      <h6 class="op-7 mb-2">Rooms and schedule assigned to your classes</h6>
    </div>
    <div class="card card-round">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Room</th>
                <th>Section</th>
                <th>Subject</th>
                <th>Schedule</th>
                <th>Students</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($roomInfoRows)) : ?>
                <tr>
                  <td colspan="5" class="text-center text-muted">No rooms assigned yet.</td>
                </tr>
              <?php else : ?>
                <?php foreach ($roomInfoRows as $row) : ?>
                  <?php
                  $roomName = trim((string) ($row['room'] ?? ''));
                  $gradeName = trim((string) ($row['grade_name'] ?? ''));
                  $sectionName = trim((string) ($row['section_name'] ?? ''));
                  $sectionLabel = $gradeName !== ''
                      ? ($gradeName . ($sectionName !== '' ? '-' . $sectionName : ''))
                      : $sectionName;
                  $subjectName = trim((string) ($row['subject_name'] ?? ''));
                  $studentCount = (int) ($row['student_count'] ?? 0);
                  $dayPattern = trim((string) ($row['day_pattern'] ?? ''));
                  $startTime = trim((string) ($row['start_time'] ?? ''));
                  $endTime = trim((string) ($row['end_time'] ?? ''));
                  $startTs = $startTime !== '' ? strtotime($startTime) : false;
                  $endTs = $endTime !== '' ? strtotime($endTime) : false;
                  $startLabel = $startTs ? date('g:i A', $startTs) : $startTime;
                  $endLabel = $endTs ? date('g:i A', $endTs) : $endTime;
                  $timeLabel = trim($startLabel . ($endLabel !== '' ? ' - ' . $endLabel : ''));
                  $scheduleLabel = trim($dayPattern . ' ' . $timeLabel);
                  if ($scheduleLabel === '') {
                      $scheduleLabel = 'TBA';
                  }
                  ?>
                  <tr>
                    <td><?= esc($roomName !== '' ? $roomName : 'Unassigned') ?></td>
                    <td><?= esc($sectionLabel !== '' ? $sectionLabel : 'Unassigned') ?></td>
                    <td><?= esc($subjectName !== '' ? $subjectName : 'Unassigned') ?></td>
                    <td><?= esc($scheduleLabel) ?></td>
                    <td><?= esc((string) $studentCount) ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
