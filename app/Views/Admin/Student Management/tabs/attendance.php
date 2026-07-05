<?php
  $attendance = $attendance ?? [];
?>
<div class="tab-pane fade" id="studentTabAttendance" role="tabpanel">
  <div class="row g-3">
    <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Total Present</div><div class="profile-stat-value"><?= (int) ($attendance['present'] ?? 0) ?></div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Total Absent</div><div class="profile-stat-value"><?= (int) ($attendance['absent'] ?? 0) ?></div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Late Count</div><div class="profile-stat-value"><?= (int) ($attendance['late'] ?? 0) ?></div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="profile-stat-card"><div class="student-modal-label">Attendance %</div><div class="profile-stat-value"><?= esc(number_format((float) ($attendance['attendance_percentage'] ?? 0), 2)) ?>%</div></div></div>
  </div>
</div>
