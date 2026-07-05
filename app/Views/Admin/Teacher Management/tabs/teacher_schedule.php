<?php $teacherSchedules = $teacherSchedules ?? []; ?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <h5 class="mb-0">Teacher Schedule Overview</h5>
  <span class="text-muted small">Read-only schedule snapshot</span>
</div>

<div class="table-responsive mb-4">
  <table class="table table-hover align-middle mb-0">
    <thead>
      <tr>
        <th style="width:40px">#</th>
        <th>Teacher</th>
        <th>Subject</th>
        <th>Class</th>
        <th>Day</th>
        <th>Time</th>
        <th>Room</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($teacherSchedules as $schIdx => $schedule): ?>
        <?php
          $teacherName = trim((string) (($schedule['first_name'] ?? '') . ' ' . ($schedule['last_name'] ?? '')));
          $timeLabel = date('g:i A', strtotime((string) ($schedule['start_time'] ?? '00:00:00'))) . ' - ' . date('g:i A', strtotime((string) ($schedule['end_time'] ?? '00:00:00')));
          $status = (string) ($schedule['status'] ?? 'Active');
          $statusClass = strtolower($status) === 'active' ? 'bg-success' : 'bg-secondary';
        ?>
        <tr>
          <td><?= $schIdx + 1 ?></td>
          <td><?= esc($teacherName !== '' ? $teacherName : 'N/A') ?></td>
          <td><?= esc((string) ($schedule['subject_name'] ?? 'N/A')) ?></td>
          <td><?= esc((string) ($schedule['grade_name'] ?? '')) ?> - <?= esc((string) ($schedule['section_name'] ?? 'N/A')) ?></td>
          <td><?= esc((string) ($schedule['day_pattern'] ?? 'N/A')) ?></td>
          <td><?= esc($timeLabel) ?></td>
          <td><?= esc((string) ($schedule['room'] ?? 'N/A')) ?></td>
          <td><span class="badge <?= esc($statusClass) ?> teacher-badge"><?= esc($status) ?></span></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($teacherSchedules)): ?>
        <tr>
          <td colspan="8" class="text-center text-muted py-4">No teacher schedules available.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="alert alert-info mb-0">
  <i class="fas fa-info-circle me-1"></i>Need schedule editing here? I can wire CRUD actions similar to Academic Management.
</div>
