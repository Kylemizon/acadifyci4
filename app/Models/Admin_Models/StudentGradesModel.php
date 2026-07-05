<?php

namespace App\Models\Admin_Models;

use CodeIgniter\Model;

class StudentGradesModel extends Model
{
    protected $table = 'students_grade_tbl';
    protected $primaryKey = 'grade_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'student_id',
        'subject_id',
        'quarter',
        'grade',
        'teacher_id',
    ];
    private array $tableColumnCache = [];

    public function getSubmissionRows(string $search = ''): array
    {
        if (! $this->db->tableExists('assign_teachers_tbl')) {
            return [];
        }

        $hasScheduleTable = $this->db->tableExists('schedule_tbl');
        $hasSubmissionTable = $this->db->tableExists('teacher_grade_submission_tbl');

        $selectParts = [
            'a.assign_id',
            't.first_name',
            't.last_name',
            'sub.subject_name',
            'sec.section_name',
            'g.grade_name',
        ];

        if ($hasScheduleTable) {
            $selectParts[] = 'sch.schedule_id';
        } else {
            $selectParts[] = 'NULL as schedule_id';
        }

        if ($hasSubmissionTable && $hasScheduleTable) {
            $selectParts[] = 'gs.submission_id';
            $selectParts[] = 'gs.quarter';
            $selectParts[] = 'gs.status';
            $selectParts[] = 'gs.updated_at';
        } else {
            $selectParts[] = 'NULL as submission_id';
            $selectParts[] = 'NULL as quarter';
            $selectParts[] = 'NULL as status';
            $selectParts[] = 'NULL as updated_at';
        }

        $builder = $this->db->table('assign_teachers_tbl a')
            ->select(implode(', ', $selectParts), false)
            ->join('teachers_tbl t', 't.teacher_id = a.teacher_id', 'left')
            ->join('subjects_tbl sub', 'sub.subject_id = a.subject_id', 'left')
            ->join('section_tbl sec', 'sec.section_id = a.section_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = a.grade_level_id', 'left');

        if ($hasScheduleTable) {
            $builder->join(
                'schedule_tbl sch',
                'sch.teacher_id = a.teacher_id AND sch.subject_id = a.subject_id AND sec.grade_level_id = a.grade_level_id AND sch.section_id = a.section_id',
                'left'
            );
        }

        if ($hasSubmissionTable && $hasScheduleTable) {
            $builder->join(
                'teacher_grade_submission_tbl gs',
                'gs.submission_id = (
                    SELECT gs2.submission_id
                    FROM teacher_grade_submission_tbl gs2
                    WHERE gs2.teacher_id = a.teacher_id
                    AND (gs2.schedule_id = sch.schedule_id OR gs2.schedule_id = a.assign_id)
                    ORDER BY gs2.submission_id DESC
                    LIMIT 1
                )',
                'left',
                false
            );
        } elseif ($hasSubmissionTable) {
            $builder->join(
                'teacher_grade_submission_tbl gs',
                'gs.submission_id = (
                    SELECT gs2.submission_id
                    FROM teacher_grade_submission_tbl gs2
                    WHERE gs2.teacher_id = a.teacher_id
                    AND gs2.schedule_id = a.assign_id
                    ORDER BY gs2.submission_id DESC
                    LIMIT 1
                )',
                'left',
                false
            );
        }

        $search = trim($search);
        if ($search !== '') {
            $builder->groupStart()
                ->like('t.first_name', $search)
                ->orLike('t.last_name', $search)
                ->orLike('sub.subject_name', $search)
                ->orLike('g.grade_name', $search)
                ->orLike('sec.section_name', $search)
                ->groupEnd();
        }

        $rows = $builder
            ->orderBy('t.last_name', 'ASC')
            ->orderBy('t.first_name', 'ASC')
            ->orderBy('sub.subject_name', 'ASC')
            ->get()
            ->getResultArray();

        return array_map(fn (array $row): array => $this->normalizeSubmissionRow($row), $rows);
    }

    public function getSubmissionStatusCounts(): array
    {
        $counts = [
            'Draft' => 0,
            'Submitted' => 0,
            'Approved' => 0,
            'Rejected' => 0,
            'No Submission' => 0,
        ];

        foreach ($this->getSubmissionRows() as $row) {
            $status = (string) ($row['status_label'] ?? 'No Submission');
            if (isset($counts[$status])) {
                $counts[$status]++;
            }
        }

        return $counts;
    }

    public function getReviewData(int $submissionId): array
    {
        $submission = $this->findSubmission($submissionId);
        if ($submission === []) {
            return [];
        }

        $scheduleId = (int) ($submission['schedule_id'] ?? 0);
        $teacherId = (int) ($submission['teacher_id'] ?? 0);
        $subjectId = (int) ($submission['subject_id'] ?? 0);
        $sectionId = (int) ($submission['section_id'] ?? 0);
        $quarter = (string) ($submission['quarter'] ?? 'Q1');

        $students = $sectionId > 0 ? $this->getSectionStudents($sectionId) : [];
        $gradeMap = $this->getGradeMap($teacherId, $subjectId, $quarter);

        $studentRows = [];
        $passed = 0;
        $failed = 0;
        $gradedCount = 0;
        $gradeTotal = 0.0;

        foreach ($students as $student) {
            $studentId = (int) ($student['student_id'] ?? 0);
            if ($studentId <= 0) {
                continue;
            }

            $gradeValue = $gradeMap[$studentId]['grade'] ?? null;
            $hasGrade = $gradeValue !== null;
            $remarks = $gradeMap[$studentId]['remarks'] ?? ($hasGrade ? (($gradeValue >= 75) ? 'Passed' : 'Failed') : 'Missing');

            if ($hasGrade) {
                $gradedCount++;
                $gradeTotal += (float) $gradeValue;

                if ((float) $gradeValue >= 75) {
                    $passed++;
                } else {
                    $failed++;
                }
            }

            $studentRows[] = [
                'student_name' => trim((string) (($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))),
                'final_grade' => $hasGrade ? number_format((float) $gradeValue, 2, '.', '') : '—',
                'remarks' => $remarks,
            ];
        }

        $missing = max(0, count($students) - $gradedCount);
        $average = $gradedCount > 0 ? round($gradeTotal / $gradedCount, 2) : 0.0;

        $rejectionReason = trim((string) ($submission['reason'] ?? ''));
        if ($rejectionReason === '') {
            foreach ($this->getSubmissionHistory($teacherId, $scheduleId, $quarter) as $historyItem) {
                $historyAction = (string) ($historyItem['action'] ?? '');
                $historyRemarks = trim((string) ($historyItem['remarks'] ?? ''));

                if ($historyRemarks !== '') {
                    $rejectionReason = $historyRemarks;
                    break;
                }

                if (preg_match('/^Rejected\s*:\s*(.+)$/i', $historyAction, $matches) === 1) {
                    $rejectionReason = trim((string) $matches[1]);
                    break;
                }
            }
        }

        return [
            'submissionId' => $submissionId,
            'teacherName' => trim((string) ($submission['teacher_name'] ?? '')),
            'subjectName' => trim((string) ($submission['subject_name'] ?? '')),
            'gradeLevelName' => trim((string) ($submission['grade_name'] ?? '')),
            'sectionName' => trim((string) ($submission['section_name'] ?? '')),
            'quarterLabel' => $this->formatQuarterLabel($quarter),
            'statusKey' => $this->normalizeStatusKey((string) ($submission['status'] ?? 'Draft')),
            'statusLabel' => $this->normalizeStatusLabel((string) ($submission['status'] ?? 'Draft')),
            'statusBadge' => $this->statusBadgeClass((string) ($submission['status'] ?? 'Draft')),
            'updatedAt' => (string) ($submission['updated_at'] ?? ''),
            'rejectionReason' => $rejectionReason,
            'studentRows' => $studentRows,
            'summary' => [
                'total_students' => count($students),
                'passed' => $passed,
                'failed' => $failed,
                'average' => $average,
                'missing' => $missing,
            ],
            'history' => $this->getSubmissionHistory($teacherId, $scheduleId, $quarter),
        ];
    }

    public function approveSubmission(int $submissionId, string $adminName): bool
    {
        return $this->transitionSubmission($submissionId, 'Approved', null, $adminName, 'Approved');
    }

    public function rejectSubmission(int $submissionId, string $reason, string $adminName): bool
    {
        return $this->transitionSubmission($submissionId, 'Rejected', $reason, $adminName, 'Rejected');
    }

    public function returnSubmissionToTeacher(int $submissionId, string $adminName): bool
    {
        return $this->transitionSubmission($submissionId, 'Draft', null, $adminName, 'Returned to Teacher');
    }

    private function findSubmission(int $submissionId): array
    {
        if ($submissionId <= 0 || ! $this->db->tableExists('teacher_grade_submission_tbl')) {
            return [];
        }

        $hasAssignTeachersTable = $this->db->tableExists('assign_teachers_tbl');

        $select = [
            'gs.submission_id',
            'gs.teacher_id',
            'gs.schedule_id',
            'gs.quarter',
            'gs.status',
            'gs.updated_at',
            't.first_name',
            't.last_name',
            $hasAssignTeachersTable ? 'COALESCE(sch.subject_id, a.subject_id) AS subject_id' : 'sch.subject_id AS subject_id',
            'sub.subject_name',
            $hasAssignTeachersTable ? 'COALESCE(sch.section_id, a.section_id) AS section_id' : 'sch.section_id AS section_id',
            'sec.section_name',
            'g.grade_name',
        ];

        if ($this->tableHasColumn('teacher_grade_submission_tbl', 'reason')) {
            $select[] = 'gs.reason';
        } elseif ($this->tableHasColumn('teacher_grade_submission_tbl', 'rejection_reason')) {
            $select[] = 'gs.rejection_reason';
        }

        $builder = $this->db->table('teacher_grade_submission_tbl gs')
            ->select(implode(', ', $select))
            ->join('teachers_tbl t', 't.teacher_id = gs.teacher_id', 'left')
            ->join('schedule_tbl sch', 'sch.schedule_id = gs.schedule_id', 'left');

        if ($hasAssignTeachersTable) {
            $builder->join('assign_teachers_tbl a', 'a.assign_id = gs.schedule_id AND a.teacher_id = gs.teacher_id', 'left')
                ->join('subjects_tbl sub', 'sub.subject_id = COALESCE(sch.subject_id, a.subject_id)', 'left', false)
                ->join('section_tbl sec', 'sec.section_id = COALESCE(sch.section_id, a.section_id)', 'left', false)
                ->join('grade_level_tbl g', 'g.grade_level_id = COALESCE(sec.grade_level_id, a.grade_level_id)', 'left', false);
        } else {
            $builder->join('subjects_tbl sub', 'sub.subject_id = sch.subject_id', 'left')
                ->join('section_tbl sec', 'sec.section_id = sch.section_id', 'left')
                ->join('grade_level_tbl g', 'g.grade_level_id = sec.grade_level_id', 'left');
        }

        $row = $builder
            ->where('gs.submission_id', $submissionId)
            ->get()
            ->getRowArray();

        if (! $row) {
            return [];
        }

        return [
            'submission_id' => (int) ($row['submission_id'] ?? 0),
            'teacher_id' => (int) ($row['teacher_id'] ?? 0),
            'schedule_id' => (int) ($row['schedule_id'] ?? 0),
            'quarter' => (string) ($row['quarter'] ?? 'Q1'),
            'status' => (string) ($row['status'] ?? 'Draft'),
            'updated_at' => (string) ($row['updated_at'] ?? ''),
            'teacher_name' => trim((string) (($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''))),
            'subject_id' => (int) ($row['subject_id'] ?? 0),
            'subject_name' => (string) ($row['subject_name'] ?? ''),
            'section_id' => (int) ($row['section_id'] ?? 0),
            'section_name' => (string) ($row['section_name'] ?? ''),
            'grade_name' => (string) ($row['grade_name'] ?? ''),
            'reason' => trim((string) ($row['reason'] ?? ($row['rejection_reason'] ?? ''))),
        ];
    }

    private function getSectionStudents(int $sectionId): array
    {
        if (! $this->db->tableExists('students_tbl')) {
            return [];
        }

        if ($this->tableHasColumn('students_tbl', 'section_id')) {
            $builder = $this->db->table('students_tbl')
                ->select('student_id, first_name, last_name, status')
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

            $builder = $this->db->table('students_tbl s')
                ->select('s.student_id, s.first_name, s.last_name, s.status')
                ->join($latestEnrollmentSql, 'latest_enrollment.student_id = s.student_id', 'inner', false)
                ->where('latest_enrollment.section_id', $sectionId)
                ->where('s.status !=', 'Graduated');
        }

        return $builder
            ->orderBy('last_name', 'ASC')
            ->orderBy('first_name', 'ASC')
            ->get()
            ->getResultArray();
    }

    private function getGradeMap(int $teacherId, int $subjectId, string $quarter): array
    {
        if (! $this->db->tableExists('students_grade_tbl')) {
            return [];
        }

        $aliases = $this->quarterAliases($quarter);

        $rows = $this->db->table('students_grade_tbl')
            ->select('student_id, grade')
            ->where('teacher_id', $teacherId)
            ->where('subject_id', $subjectId)
            ->whereIn('quarter', $aliases)
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $studentId = (int) ($row['student_id'] ?? 0);
            if ($studentId <= 0) {
                continue;
            }

            $grade = is_numeric($row['grade'] ?? null) ? (float) $row['grade'] : null;
            if ($grade === null) {
                continue;
            }

            $map[$studentId] = [
                'grade' => $grade,
                'remarks' => $grade >= 75 ? 'Passed' : 'Failed',
            ];
        }

        return $map;
    }

    private function getSubmissionHistory(int $teacherId, int $scheduleId, string $quarter): array
    {
        if (! $this->db->tableExists('teacher_grade_submission_history_tbl')) {
            return [];
        }

        $select = ['action', 'actor_name', 'created_at'];
        if ($this->tableHasColumn('teacher_grade_submission_history_tbl', 'remarks')) {
            $select[] = 'remarks';
        }

        $rows = $this->db->table('teacher_grade_submission_history_tbl')
            ->select(implode(', ', $select))
            ->where('teacher_id', $teacherId)
            ->where('schedule_id', $scheduleId)
            ->where('quarter', $quarter)
            ->orderBy('history_id', 'DESC')
            ->get()
            ->getResultArray();

        $history = [];
        foreach ($rows as $row) {
            $createdAt = (string) ($row['created_at'] ?? '');
            $history[] = [
                'action' => trim((string) ($row['action'] ?? 'Status Updated')),
                'by' => trim((string) ($row['actor_name'] ?? 'Administrator')),
                'date' => $createdAt !== '' ? date('F d, Y h:i A', strtotime($createdAt)) : '—',
                'remarks' => trim((string) ($row['remarks'] ?? '')),
            ];
        }

        return $history;
    }

    private function transitionSubmission(int $submissionId, string $status, ?string $reason, string $adminName, string $historyAction): bool
    {
        if ($submissionId <= 0 || ! $this->db->tableExists('teacher_grade_submission_tbl')) {
            return false;
        }

        $submission = $this->findSubmission($submissionId);
        if ($submission === []) {
            return false;
        }

        $payload = [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($reason !== null) {
            if ($this->tableHasColumn('teacher_grade_submission_tbl', 'reason')) {
                $payload['reason'] = $reason;
            } elseif ($this->tableHasColumn('teacher_grade_submission_tbl', 'rejection_reason')) {
                $payload['rejection_reason'] = $reason;
            }
        }

        $this->db->transBegin();

        try {
            $updated = (bool) $this->db->table('teacher_grade_submission_tbl')
                ->where('submission_id', $submissionId)
                ->update($payload);

            if (! $updated) {
                $this->db->transRollback();
                return false;
            }

            $this->ensureSubmissionHistoryTable();
            if ($this->db->tableExists('teacher_grade_submission_history_tbl')) {
                $historyPayload = [
                    'teacher_id' => (int) ($submission['teacher_id'] ?? 0),
                    'schedule_id' => (int) ($submission['schedule_id'] ?? 0),
                    'quarter' => (string) ($submission['quarter'] ?? ''),
                    'status' => $status,
                    'action' => $historyAction,
                    'actor_name' => $adminName !== '' ? $adminName : 'Administrator',
                    'created_at' => date('Y-m-d H:i:s'),
                ];

                if ($this->tableHasColumn('teacher_grade_submission_history_tbl', 'remarks')) {
                    $historyPayload['remarks'] = (string) ($reason ?? '');
                } elseif ($reason !== null && $reason !== '') {
                    $historyPayload['action'] = $historyAction . ': ' . $reason;
                }

                $this->db->table('teacher_grade_submission_history_tbl')->insert($historyPayload);
            }

            if (! $this->db->transStatus()) {
                $this->db->transRollback();
                return false;
            }

            $this->db->transCommit();

            return true;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return false;
        }
    }

    private function normalizeSubmissionRow(array $row): array
    {
        $rawStatus = $row['status'] ?? null;
        $status = $rawStatus === null || $rawStatus === '' ? 'No Submission' : (string) $rawStatus;
        $statusKey = $this->normalizeStatusKey($status);

        return [
            'submission_id' => (int) ($row['submission_id'] ?? 0),
            'assign_id' => (int) ($row['assign_id'] ?? 0),
            'schedule_id' => (int) ($row['schedule_id'] ?? 0),
            'teacher_name' => trim((string) (($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''))),
            'subject_name' => (string) ($row['subject_name'] ?? ''),
            'grade_name' => (string) ($row['grade_name'] ?? ''),
            'section_name' => (string) ($row['section_name'] ?? ''),
            'quarter' => $this->formatQuarterLabel((string) ($row['quarter'] ?? '')),
            'status_key' => $statusKey,
            'status_label' => $this->normalizeStatusLabel($status),
            'status_badge' => $this->statusBadgeClass($status),
            'updated_at' => (string) ($row['updated_at'] ?? ''),
            'can_review' => (int) ($row['submission_id'] ?? 0) > 0,
        ];
    }

    private function normalizeStatusKey(string $status): string
    {
        return match (strtolower(trim($status))) {
            'submitted' => 'submitted',
            'approved', 'locked' => 'approved',
            'rejected' => 'rejected',
            'no submission' => 'no_submission',
            default => 'draft',
        };
    }

    private function normalizeStatusLabel(string $status): string
    {
        return match ($this->normalizeStatusKey($status)) {
            'submitted' => 'Submitted',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'no_submission' => 'No Submission',
            default => 'Draft',
        };
    }

    private function statusBadgeClass(string $status): string
    {
        return match ($this->normalizeStatusKey($status)) {
            'submitted' => 'bg-info text-white',
            'approved' => 'bg-success text-white',
            'rejected' => 'bg-danger text-white',
            'no_submission' => 'bg-secondary text-white',
            default => 'bg-warning text-dark',
        };
    }

    private function formatQuarterLabel(string $quarter): string
    {
        $quarter = trim($quarter);
        if (preg_match('/^(?:Q)?([1-4])$/i', $quarter, $matches) === 1) {
            return $matches[1];
        }

        if (preg_match('/^([1-4])(st|nd|rd|th)$/i', $quarter, $matches) === 1) {
            return $matches[1];
        }

        return $quarter !== '' ? $quarter : '1';
    }

    private function quarterAliases(string $quarter): array
    {
        $normalized = strtoupper(trim($quarter));

        return match ($normalized) {
            'Q1', '1ST' => ['Q1', '1st'],
            'Q2', '2ND' => ['Q2', '2nd'],
            'Q3', '3RD' => ['Q3', '3rd'],
            'Q4', '4TH' => ['Q4', '4th'],
            default => [$quarter],
        };
    }

    private function ensureSubmissionHistoryTable(): void
    {
        if ($this->db->tableExists('teacher_grade_submission_history_tbl')) {
            return;
        }

        try {
            $this->db->query(
                'CREATE TABLE IF NOT EXISTS teacher_grade_submission_history_tbl (
                    history_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                    teacher_id INT UNSIGNED NOT NULL,
                    schedule_id INT UNSIGNED NOT NULL,
                    quarter VARCHAR(20) NOT NULL,
                    status VARCHAR(30) NOT NULL,
                    action VARCHAR(60) NOT NULL,
                    actor_name VARCHAR(120) NOT NULL DEFAULT "Administrator",
                    remarks VARCHAR(255) DEFAULT NULL,
                    created_at DATETIME NOT NULL,
                    PRIMARY KEY (history_id),
                    INDEX idx_teacher_schedule_quarter (teacher_id, schedule_id, quarter)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
            );
        } catch (\Throwable $e) {
            // Keep the admin approval flow resilient even when history table creation fails.
        }
    }

    private function tableHasColumn(string $table, string $column): bool
    {
        $cacheKey = $table . ':' . $column;
        if (array_key_exists($cacheKey, $this->tableColumnCache)) {
            return (bool) $this->tableColumnCache[$cacheKey];
        }

        try {
            $result = $this->db->query('SHOW COLUMNS FROM ' . $this->db->protectIdentifiers($table, true) . ' LIKE ' . $this->db->escape($column))->getRowArray();
            return $this->tableColumnCache[$cacheKey] = $result !== null;
        } catch (\Throwable $e) {
            return $this->tableColumnCache[$cacheKey] = false;
        }
    }
}