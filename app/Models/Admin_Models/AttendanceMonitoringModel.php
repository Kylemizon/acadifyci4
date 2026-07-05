<?php

namespace App\Models\Admin_Models;

use CodeIgniter\Model;

class AttendanceMonitoringModel extends Model
{
    protected $table = 'teacher_attendance_submission_tbl';
    protected $primaryKey = 'submission_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'teacher_id',
        'schedule_id',
        'attendance_date',
        'status',
        'updated_at',
    ];
    private array $tableColumnCache = [];

    public function getOverviewRows(string $search = '', string $date = '', int $gradeLevelId = 0): array
    {
        if (! $this->db->tableExists('teacher_attendance_submission_tbl')) {
            return [];
        }

        $builder = $this->db->table('teacher_attendance_submission_tbl ats')
            ->select('ats.submission_id, ats.teacher_id, ats.schedule_id, ats.attendance_date, ats.status, ats.updated_at, t.first_name, t.last_name, sub.subject_name, g.grade_name, sec.section_name')
            ->join('teachers_tbl t', 't.teacher_id = ats.teacher_id', 'left')
            ->join('schedule_tbl sch', 'sch.schedule_id = ats.schedule_id', 'left')
            ->join('subjects_tbl sub', 'sub.subject_id = sch.subject_id', 'left')
            ->join('section_tbl sec', 'sec.section_id = sch.section_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = sec.grade_level_id', 'left');

        $search = trim($search);
        if ($search !== '') {
            $builder->groupStart()
                ->like('t.first_name', $search)
                ->orLike('t.last_name', $search)
                ->orLike('sub.subject_name', $search)
                ->groupEnd();
        }

        $date = trim($date);
        if ($date !== '') {
            $builder->where('ats.attendance_date', $date);
        }

        if ($gradeLevelId > 0) {
            $builder->where('sec.grade_level_id', $gradeLevelId);
        }

        $rows = $builder
            ->orderBy('ats.attendance_date', 'DESC')
            ->orderBy('ats.submission_id', 'DESC')
            ->get()
            ->getResultArray();

        return array_map(fn (array $row): array => $this->normalizeOverviewRow($row), $rows);
    }

    public function getStatusCounts(string $search = '', string $date = '', int $gradeLevelId = 0): array
    {
        $counts = [
            'Ongoing' => 0,
            'Submitted' => 0,
            'Approved' => 0,
            'Rejected' => 0,
        ];

        foreach ($this->getOverviewRows($search, $date, $gradeLevelId) as $row) {
            $label = (string) ($row['status_label'] ?? 'Ongoing');
            if (isset($counts[$label])) {
                $counts[$label]++;
            }
        }

        return $counts;
    }

    public function getGradeLevelOptions(): array
    {
        if (! $this->db->tableExists('grade_level_tbl')) {
            return [];
        }

        return $this->db->table('grade_level_tbl')
            ->select('grade_level_id, grade_name')
            ->orderBy('grade_name', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getReviewData(int $submissionId): array
    {
        $submission = $this->findSubmission($submissionId);
        if ($submission === []) {
            return [];
        }

        $teacherId = (int) ($submission['teacher_id'] ?? 0);
        $scheduleId = (int) ($submission['schedule_id'] ?? 0);
        $sectionId = (int) ($submission['section_id'] ?? 0);
        $date = (string) ($submission['attendance_date'] ?? '');

        $studentRows = $this->getAttendanceRows($sectionId, $date);
        $summary = $this->buildSummary($studentRows);
        $history = $this->getSubmissionHistory($teacherId, $scheduleId, $date);

        $status = $this->resolveStatusLabel((string) ($submission['status'] ?? 'Draft'), $teacherId, $scheduleId, $date);
        $statusBadge = $this->statusBadge($status);

        $rejectionReason = '';
        foreach ($history as $item) {
            $itemStatus = strtolower(trim((string) ($item['status'] ?? '')));
            if ($itemStatus === 'rejected') {
                $rejectionReason = trim((string) ($item['remarks'] ?? ''));
                break;
            }
        }

        return [
            'submissionId' => $submissionId,
            'teacherName' => (string) ($submission['teacher_name'] ?? ''),
            'subjectName' => (string) ($submission['subject_name'] ?? ''),
            'gradeLevelName' => (string) ($submission['grade_name'] ?? ''),
            'sectionName' => (string) ($submission['section_name'] ?? ''),
            'attendanceDate' => $date,
            'statusLabel' => $status,
            'statusBadge' => $statusBadge,
            'updatedAt' => (string) ($submission['updated_at'] ?? ''),
            'rejectionReason' => $rejectionReason,
            'studentRows' => $studentRows,
            'summary' => $summary,
            'history' => $history,
        ];
    }

    public function approveSubmission(int $submissionId, string $adminName): bool
    {
        return $this->transitionSubmission($submissionId, 'Approved', null, $adminName, 'Approved Attendance');
    }

    public function rejectSubmission(int $submissionId, string $reason, string $adminName): bool
    {
        return $this->transitionSubmission($submissionId, 'Rejected', $reason, $adminName, 'Rejected Attendance');
    }

    public function returnSubmissionToTeacher(int $submissionId, string $adminName): bool
    {
        return $this->transitionSubmission($submissionId, 'Ongoing', null, $adminName, 'Returned to Teacher');
    }

    private function normalizeOverviewRow(array $row): array
    {
        $teacherId = (int) ($row['teacher_id'] ?? 0);
        $scheduleId = (int) ($row['schedule_id'] ?? 0);
        $date = (string) ($row['attendance_date'] ?? '');

        $statusLabel = $this->resolveStatusLabel((string) ($row['status'] ?? 'Draft'), $teacherId, $scheduleId, $date);
        $actionLabel = in_array($statusLabel, ['Submitted', 'Rejected'], true) ? 'Review' : 'View';

        return [
            'submission_id' => (int) ($row['submission_id'] ?? 0),
            'teacher_name' => trim((string) (($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''))),
            'subject_name' => (string) ($row['subject_name'] ?? ''),
            'grade_name' => (string) ($row['grade_name'] ?? ''),
            'section_name' => (string) ($row['section_name'] ?? ''),
            'attendance_date' => (string) ($row['attendance_date'] ?? ''),
            'status_label' => $statusLabel,
            'status_badge' => $this->statusBadge($statusLabel),
            'action_label' => $actionLabel,
        ];
    }

    private function findSubmission(int $submissionId): array
    {
        if ($submissionId <= 0 || ! $this->db->tableExists('teacher_attendance_submission_tbl')) {
            return [];
        }

        $row = $this->db->table('teacher_attendance_submission_tbl ats')
            ->select('ats.submission_id, ats.teacher_id, ats.schedule_id, ats.attendance_date, ats.status, ats.updated_at, t.first_name, t.last_name, sub.subject_name, g.grade_name, sec.section_name, sec.section_id')
            ->join('teachers_tbl t', 't.teacher_id = ats.teacher_id', 'left')
            ->join('schedule_tbl sch', 'sch.schedule_id = ats.schedule_id', 'left')
            ->join('subjects_tbl sub', 'sub.subject_id = sch.subject_id', 'left')
            ->join('section_tbl sec', 'sec.section_id = sch.section_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = sec.grade_level_id', 'left')
            ->where('ats.submission_id', $submissionId)
            ->get()
            ->getRowArray();

        if (! $row) {
            return [];
        }

        return [
            'submission_id' => (int) ($row['submission_id'] ?? 0),
            'teacher_id' => (int) ($row['teacher_id'] ?? 0),
            'schedule_id' => (int) ($row['schedule_id'] ?? 0),
            'section_id' => (int) ($row['section_id'] ?? 0),
            'attendance_date' => (string) ($row['attendance_date'] ?? ''),
            'status' => (string) ($row['status'] ?? 'Draft'),
            'updated_at' => (string) ($row['updated_at'] ?? ''),
            'teacher_name' => trim((string) (($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''))),
            'subject_name' => (string) ($row['subject_name'] ?? ''),
            'grade_name' => (string) ($row['grade_name'] ?? ''),
            'section_name' => (string) ($row['section_name'] ?? ''),
        ];
    }

    private function getAttendanceRows(int $sectionId, string $attendanceDate): array
    {
        if ($sectionId <= 0 || $attendanceDate === '' || ! $this->db->tableExists('students_tbl')) {
            return [];
        }

        if ($this->tableHasColumn('students_tbl', 'section_id')) {
            $studentsBuilder = $this->db->table('students_tbl')
                ->select('student_id, first_name, last_name')
                ->where('section_id', $sectionId)
                ->where('status !=', 'Graduated');
        } else {
            $latestEnrollmentSql = '(SELECT e1.student_id, e1.section_id
                FROM enrollment_tbl e1
                INNER JOIN (
                    SELECT student_id, MAX(enrollment_id) AS latest_enrollment_id
                    FROM enrollment_tbl
                    GROUP BY student_id
                ) latest_e ON latest_e.latest_enrollment_id = e1.enrollment_id
            ) latest_enrollment';

            $studentsBuilder = $this->db->table('students_tbl s')
                ->select('s.student_id, s.first_name, s.last_name')
                ->join($latestEnrollmentSql, 'latest_enrollment.student_id = s.student_id', 'inner', false)
                ->where('latest_enrollment.section_id', $sectionId)
                ->where('s.status !=', 'Graduated');
        }

        $students = $studentsBuilder
            ->orderBy('last_name', 'ASC')
            ->orderBy('first_name', 'ASC')
            ->get()
            ->getResultArray();

        $attendanceMap = [];
        if ($this->db->tableExists('attendance_tbl')) {
            $select = ['student_id', 'status'];
            if ($this->tableHasColumn('attendance_tbl', 'time_in')) {
                $select[] = 'time_in';
            }
            if ($this->tableHasColumn('attendance_tbl', 'remarks')) {
                $select[] = 'remarks';
            }

            $builder = $this->db->table('attendance_tbl')
                ->select(implode(', ', $select))
                ->where('attendance_date', $attendanceDate);

            if ($this->tableHasColumn('attendance_tbl', 'section_id')) {
                $builder->where('section_id', $sectionId);
            }

            $rows = $builder->get()->getResultArray();
            foreach ($rows as $row) {
                $attendanceMap[(int) ($row['student_id'] ?? 0)] = [
                    'status' => (string) ($row['status'] ?? ''),
                    'time_in' => (string) ($row['time_in'] ?? ''),
                    'remarks' => (string) ($row['remarks'] ?? ''),
                ];
            }
        }

        $result = [];
        foreach ($students as $student) {
            $studentId = (int) ($student['student_id'] ?? 0);
            $status = trim((string) ($attendanceMap[$studentId]['status'] ?? ''));
            $result[] = [
                'student_name' => trim((string) (($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))),
                'status' => $status !== '' ? $status : 'No Record',
                'time_in' => trim((string) ($attendanceMap[$studentId]['time_in'] ?? '')),
                'remarks' => trim((string) ($attendanceMap[$studentId]['remarks'] ?? '')),
            ];
        }

        return $result;
    }

    private function buildSummary(array $rows): array
    {
        $total = count($rows);
        $present = 0;
        $absent = 0;
        $late = 0;

        foreach ($rows as $row) {
            $status = strtolower(trim((string) ($row['status'] ?? '')));
            if ($status === 'present') {
                $present++;
            } elseif ($status === 'absent') {
                $absent++;
            } elseif ($status === 'late') {
                $late++;
            }
        }

        $rate = $total > 0 ? round(($present / $total) * 100, 2) : 0;

        return [
            'total_students' => $total,
            'present' => $present,
            'absent' => $absent,
            'late' => $late,
            'attendance_rate' => $rate,
        ];
    }

    private function resolveStatusLabel(string $baseStatus, int $teacherId, int $scheduleId, string $date): string
    {
        $latest = $this->getLatestHistoryStatus($teacherId, $scheduleId, $date);
        $status = $latest !== '' ? $latest : $baseStatus;
        $normalized = strtolower(trim($status));

        return match ($normalized) {
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'submitted' => 'Submitted',
            'draft', 'ongoing' => 'Ongoing',
            default => 'Ongoing',
        };
    }

    private function statusBadge(string $statusLabel): string
    {
        return match ($statusLabel) {
            'Submitted' => 'bg-primary text-white',
            'Approved' => 'bg-success text-white',
            'Rejected' => 'bg-danger text-white',
            default => 'bg-warning text-dark',
        };
    }

    private function transitionSubmission(int $submissionId, string $toStatus, ?string $reason, string $adminName, string $action): bool
    {
        $submission = $this->findSubmission($submissionId);
        if ($submission === []) {
            return false;
        }

        // Keep teacher table status compatible with Draft/Submitted schema.
        $baseStatus = in_array($toStatus, ['Ongoing', 'Rejected'], true) ? 'Draft' : 'Submitted';

        $updated = (bool) $this->db->table('teacher_attendance_submission_tbl')
            ->where('submission_id', $submissionId)
            ->update([
                'status' => $baseStatus,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        if (! $updated) {
            return false;
        }

        $this->appendSubmissionHistory(
            (int) ($submission['teacher_id'] ?? 0),
            (int) ($submission['schedule_id'] ?? 0),
            (string) ($submission['attendance_date'] ?? ''),
            $toStatus,
            $action,
            $adminName,
            $reason
        );

        return true;
    }

    private function getSubmissionHistory(int $teacherId, int $scheduleId, string $date): array
    {
        if (! $this->db->tableExists('teacher_attendance_submission_history_tbl')) {
            return [];
        }

        $rows = $this->db->table('teacher_attendance_submission_history_tbl')
            ->select('status, action, actor_name, created_at, remarks')
            ->where('teacher_id', $teacherId)
            ->where('schedule_id', $scheduleId)
            ->where('attendance_date', $date)
            ->orderBy('history_id', 'DESC')
            ->get()
            ->getResultArray();

        $result = [];
        foreach ($rows as $row) {
            $createdAt = trim((string) ($row['created_at'] ?? ''));
            $result[] = [
                'status' => (string) ($row['status'] ?? ''),
                'action' => (string) ($row['action'] ?? ''),
                'by' => (string) ($row['actor_name'] ?? 'Administrator'),
                'date' => $createdAt !== '' ? date('F d, Y h:i A', strtotime($createdAt)) : '—',
                'remarks' => (string) ($row['remarks'] ?? ''),
            ];
        }

        return $result;
    }

    private function getLatestHistoryStatus(int $teacherId, int $scheduleId, string $date): string
    {
        if (! $this->db->tableExists('teacher_attendance_submission_history_tbl')) {
            return '';
        }

        $row = $this->db->table('teacher_attendance_submission_history_tbl')
            ->select('status')
            ->where('teacher_id', $teacherId)
            ->where('schedule_id', $scheduleId)
            ->where('attendance_date', $date)
            ->orderBy('history_id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        return trim((string) ($row['status'] ?? ''));
    }

    private function appendSubmissionHistory(
        int $teacherId,
        int $scheduleId,
        string $date,
        string $status,
        string $action,
        string $actorName,
        ?string $remarks
    ): void {
        $this->ensureSubmissionHistoryTable();
        if (! $this->db->tableExists('teacher_attendance_submission_history_tbl')) {
            return;
        }

        $this->db->table('teacher_attendance_submission_history_tbl')->insert([
            'teacher_id' => $teacherId,
            'schedule_id' => $scheduleId,
            'attendance_date' => $date,
            'status' => $status,
            'action' => $action,
            'actor_name' => $actorName,
            'remarks' => $remarks,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function ensureSubmissionHistoryTable(): void
    {
        if ($this->db->tableExists('teacher_attendance_submission_history_tbl')) {
            return;
        }

        try {
            $this->db->query(
                'CREATE TABLE IF NOT EXISTS teacher_attendance_submission_history_tbl (
                    history_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                    teacher_id INT UNSIGNED NOT NULL,
                    schedule_id INT UNSIGNED NOT NULL,
                    attendance_date DATE NOT NULL,
                    status VARCHAR(30) NOT NULL,
                    action VARCHAR(80) NOT NULL,
                    actor_name VARCHAR(120) NOT NULL DEFAULT "Teacher",
                    remarks VARCHAR(255) DEFAULT NULL,
                    created_at DATETIME NOT NULL,
                    PRIMARY KEY (history_id),
                    INDEX idx_teacher_schedule_date (teacher_id, schedule_id, attendance_date)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
            );
        } catch (\Throwable $e) {
            // Do not block main workflow on history table creation failure.
        }
    }

    private function tableHasColumn(string $table, string $column): bool
    {
        $table = trim($table);
        $column = trim($column);
        if ($table === '' || $column === '' || ! $this->db->tableExists($table)) {
            return false;
        }

        if (! isset($this->tableColumnCache[$table])) {
            $this->tableColumnCache[$table] = [];
            try {
                $fields = $this->db->getFieldData($table);
                foreach ($fields as $field) {
                    $name = strtolower((string) ($field->name ?? ''));
                    if ($name !== '') {
                        $this->tableColumnCache[$table][$name] = true;
                    }
                }
            } catch (\Throwable $e) {
                $this->tableColumnCache[$table] = [];
            }
        }

        return isset($this->tableColumnCache[$table][strtolower($column)]);
    }
}
