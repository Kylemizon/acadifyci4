<?php

namespace App\Models\Teacher_Models;

class GradesModel extends DashboardModel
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
    private array $lastSaveSummary = [
        'inserted' => 0,
        'updated' => 0,
        'skipped' => 0,
    ];

    public function getPageData(int $teacherId, array $filters = []): array
    {
        $selectedScheduleId = (int) ($filters['schedule_id'] ?? 0);
        $selectedAssignId = (int) ($filters['assign_id'] ?? 0);
        $selectedQuarter = (string) ($filters['quarter'] ?? 'Q1');
        $gradeTab = (string) ($filters['grade_tab'] ?? 'encode');
        $gradeFilter = (int) ($filters['grade_level_id'] ?? 0);
        $subjectFilter = (int) ($filters['subject_id'] ?? 0);
        $searchFilter = trim((string) ($filters['search'] ?? ''));
        $statusFilter = trim((string) ($filters['status'] ?? 'all'));
        $sortFilter = trim((string) ($filters['sort'] ?? 'highest'));
        $gradeQuarterAliases = $this->quarterAliases($selectedQuarter);

        $scheduleClasses = $this->getClassList(
            $teacherId,
            $gradeFilter > 0 ? $gradeFilter : null,
            null,
            $subjectFilter > 0 ? $subjectFilter : null,
            $searchFilter
        );
        $assignmentClasses = $this->getAssignmentClassList(
            $teacherId,
            $gradeFilter > 0 ? $gradeFilter : null,
            null,
            $subjectFilter > 0 ? $subjectFilter : null,
            $searchFilter
        );

        $classMap = [];
        foreach ($scheduleClasses as $class) {
            $key = (int) ($class['grade_level_id'] ?? 0) . ':' . (int) ($class['section_id'] ?? 0) . ':' . (int) ($class['subject_id'] ?? 0);
            $classMap[$key] = $class;
        }
        foreach ($assignmentClasses as $class) {
            $key = (int) ($class['grade_level_id'] ?? 0) . ':' . (int) ($class['section_id'] ?? 0) . ':' . (int) ($class['subject_id'] ?? 0);
            if (! isset($classMap[$key])) {
                $classMap[$key] = $class;
            }
        }

        $classList = array_values($classMap);
        usort($classList, static function (array $left, array $right): int {
            $gradeCompare = strnatcasecmp((string) ($left['grade_name'] ?? ''), (string) ($right['grade_name'] ?? ''));
            if ($gradeCompare !== 0) {
                return $gradeCompare;
            }

            $sectionCompare = strnatcasecmp((string) ($left['section_name'] ?? ''), (string) ($right['section_name'] ?? ''));
            if ($sectionCompare !== 0) {
                return $sectionCompare;
            }

            $leftStart = (string) ($left['start_time'] ?? '');
            $rightStart = (string) ($right['start_time'] ?? '');
            if ($leftStart !== '' && $rightStart !== '' && $leftStart !== $rightStart) {
                return strcmp($leftStart, $rightStart);
            }
            if ($leftStart !== '' && $rightStart === '') {
                return -1;
            }
            if ($leftStart === '' && $rightStart !== '') {
                return 1;
            }

            return strnatcasecmp((string) ($left['subject_name'] ?? ''), (string) ($right['subject_name'] ?? ''));
        });

        $selectedClass = null;
        $classStudents = [];
        $gradeRows = [];
        $gradeMap = [];
        $gradeSubmissionStatus = 'Draft';

        $contextId = $selectedScheduleId > 0 ? $selectedScheduleId : $selectedAssignId;
        if ($contextId > 0) {
            $selectedClass = $selectedScheduleId > 0
                ? $this->getClassDetailsBySchedule($teacherId, $selectedScheduleId)
                : $this->getAssignmentDetailsById($teacherId, $selectedAssignId);

            if ($selectedClass) {
                $sectionId = (int) ($selectedClass['section_id'] ?? 0);
                $subjectId = (int) ($selectedClass['subject_id'] ?? 0);
                $classStudents = $sectionId > 0 ? $this->getStudentsBySection($sectionId, false) : [];

                if ($this->db->tableExists('students_grade_tbl') && $subjectId > 0) {
                    try {
                        $select = ['student_id', 'grade'];
                        $hasRemarksColumn = $this->tableHasColumn('students_grade_tbl', 'remarks');
                        if ($hasRemarksColumn) {
                            $select[] = 'remarks';
                        }

                        $rows = $this->db->table('students_grade_tbl')
                            ->select(implode(', ', $select))
                            ->where('subject_id', $subjectId)
                            ->whereIn('quarter', $gradeQuarterAliases)
                            ->get()
                            ->getResultArray();

                        foreach ($rows as $row) {
                            $studentId = (int) ($row['student_id'] ?? 0);
                            if ($studentId <= 0) {
                                continue;
                            }

                            $gradeMap[$studentId] = [
                                'grade' => (float) ($row['grade'] ?? 0),
                                'remarks' => $hasRemarksColumn
                                    ? (string) ($row['remarks'] ?? '')
                                    : ((float) ($row['grade'] ?? 0) >= 75 ? 'Passed' : 'Failed'),
                            ];
                        }
                    } catch (\Throwable $e) {
                        $gradeMap = [];
                    }
                }

                foreach ($classStudents as $student) {
                    $studentId = (int) ($student['student_id'] ?? 0);
                    if ($studentId <= 0) {
                        // Ignore malformed student rows that cannot be persisted in students_grade_tbl.
                        continue;
                    }

                    $gradeValue = (float) ($gradeMap[$studentId]['grade'] ?? 0);
                    $remarks = (string) ($gradeMap[$studentId]['remarks'] ?? ($gradeValue >= 75 ? 'Passed' : 'Failed'));

                    $gradeRows[] = [
                        'student_id' => $studentId,
                        'student_name' => trim((string) (($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))),
                        'status' => isset($gradeMap[$studentId]) ? 'Saved' : 'Missing',
                        'grade' => $gradeValue,
                        'remarks' => $remarks,
                    ];
                }

                $gradeSubmissionStatus = $this->getGradeSubmissionStatus($teacherId, $contextId, $selectedQuarter);
            }
        }

        return [
            'classList' => $classList,
            'selectedClass' => $selectedClass,
            'classStudents' => $classStudents,
            'gradeRows' => $gradeRows,
            'gradeMap' => $gradeMap,
            'gradeSubmissionStatus' => $gradeSubmissionStatus,
            'selectedScheduleId' => $selectedScheduleId,
            'selectedAssignId' => $selectedAssignId,
            'selectedQuarter' => $selectedQuarter,
            'gradeTab' => $gradeTab,
            'gradeLevelOptions' => $this->getGradeLevelOptions(),
            'subjectOptions' => $this->getSubjectOptions(),
            'filters' => [
                'grade_level_id' => $gradeFilter,
                'subject_id' => $subjectFilter,
                'search' => $searchFilter,
                'status' => $statusFilter !== '' ? $statusFilter : 'all',
                'sort' => $sortFilter !== '' ? $sortFilter : 'highest',
            ],
        ];
    }

    public function saveGrades(int $teacherId, int $scheduleId, string $quarter, array $gradeMap, int $assignId = 0): bool
    {
        $this->lastSaveSummary = [
            'inserted' => 0,
            'updated' => 0,
            'skipped' => 0,
        ];

        if (! $this->db->tableExists('students_grade_tbl')) {
            return false;
        }

        $class = $scheduleId > 0
            ? $this->getClassDetailsBySchedule($teacherId, $scheduleId)
            : ($assignId > 0 ? $this->getAssignmentDetailsById($teacherId, $assignId) : null);

        if (! $class) {
            return false;
        }

        $contextId = $scheduleId > 0 ? $scheduleId : $assignId;
        if ($this->isGradeEditingLocked($teacherId, $contextId, $quarter)) {
            return false;
        }

        $subjectId = (int) ($class['subject_id'] ?? 0);
        if ($subjectId <= 0) {
            return false;
        }

        $gradeQuarter = $this->mapQuarterForGradeTable($quarter);
        $gradeQuarterAliases = $this->quarterAliases($quarter);
        $gradePrimaryKey = $this->tableHasColumn('students_grade_tbl', 'grade_id') ? 'grade_id' : 'id';

        $this->db->transBegin();

        try {
            foreach ($gradeMap as $studentId => $gradeValue) {
                $studentId = (int) $studentId;
                if ($studentId <= 0) {
                    $this->lastSaveSummary['skipped']++;
                    continue;
                }

                $grade = is_numeric($gradeValue) ? round((float) $gradeValue, 2) : 0;
                if ($grade < 0) {
                    $grade = 0;
                }

                $remarks = $grade >= 75 ? 'Passed' : 'Failed';

                $existing = $this->db->table('students_grade_tbl')
                    ->select($gradePrimaryKey)
                    ->where('student_id', $studentId)
                    ->where('subject_id', $subjectId)
                    ->whereIn('quarter', $gradeQuarterAliases)
                    ->get()
                    ->getRowArray();

                $payload = [
                    'student_id' => $studentId,
                    'subject_id' => $subjectId,
                    'quarter' => $gradeQuarter,
                    'grade' => $grade,
                ];

                if ($this->tableHasColumn('students_grade_tbl', 'remarks')) {
                    $payload['remarks'] = $remarks;
                }

                if ($this->tableHasColumn('students_grade_tbl', 'teacher_id')) {
                    $payload['teacher_id'] = $teacherId;
                }

                if ($existing) {
                    $primaryKeyValue = (int) ($existing[$gradePrimaryKey] ?? 0);
                    if ($primaryKeyValue <= 0) {
                        $this->db->table('students_grade_tbl')->insert($payload);
                        $this->lastSaveSummary['inserted']++;
                        continue;
                    }

                    $this->db->table('students_grade_tbl')
                        ->where($gradePrimaryKey, $primaryKeyValue)
                        ->update($payload);
                    $this->lastSaveSummary['updated']++;
                } else {
                    $this->db->table('students_grade_tbl')->insert($payload);
                    $this->lastSaveSummary['inserted']++;
                }
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return false;
        }

        if (! $this->db->transStatus()) {
            $this->db->transRollback();
            return false;
        }

        $this->db->transCommit();
        $this->saveGradeSubmissionStatus($teacherId, $contextId, $quarter, 'Draft', null, false);

        return true;
    }

    public function getLastSaveSummary(): array
    {
        return [
            'inserted' => (int) ($this->lastSaveSummary['inserted'] ?? 0),
            'updated' => (int) ($this->lastSaveSummary['updated'] ?? 0),
            'skipped' => (int) ($this->lastSaveSummary['skipped'] ?? 0),
        ];
    }

    public function submitGrades(int $teacherId, int $scheduleId, string $quarter): bool
    {
        $status = $this->getGradeSubmissionStatus($teacherId, $scheduleId, $quarter);
        if (in_array($status, ['Approved', 'Locked'], true)) {
            return false;
        }

        $action = $status === 'Rejected' ? 'Resubmitted' : 'Submitted';

        return $this->saveGradeSubmissionStatus($teacherId, $scheduleId, $quarter, 'Submitted', $action, true);
    }

    public function lockGrades(int $teacherId, int $scheduleId, string $quarter): bool
    {
        if ($teacherId <= 0 || $scheduleId <= 0 || trim($quarter) === '') {
            return false;
        }

        return $this->saveGradeSubmissionStatus($teacherId, $scheduleId, $quarter, 'Approved', 'Approved', true);
    }

    public function saveDraftStatus(int $teacherId, int $scheduleId, string $quarter): bool
    {
        if ($teacherId <= 0 || $scheduleId <= 0 || trim($quarter) === '') {
            return false;
        }

        $status = $this->getGradeSubmissionStatus($teacherId, $scheduleId, $quarter);
        if (in_array($status, ['Approved', 'Locked'], true)) {
            return false;
        }

        return $this->saveGradeSubmissionStatus($teacherId, $scheduleId, $quarter, 'Draft', 'Saved Draft', true);
    }

    public function cancelSubmission(int $teacherId, int $scheduleId, string $quarter): bool
    {
        if ($teacherId <= 0 || $scheduleId <= 0 || trim($quarter) === '') {
            return false;
        }

        $status = $this->getGradeSubmissionStatus($teacherId, $scheduleId, $quarter);
        if ($status !== 'Submitted') {
            return false;
        }

        return $this->saveGradeSubmissionStatus($teacherId, $scheduleId, $quarter, 'Draft', 'Cancelled Submission', true);
    }

    public function getGradeSubmissionHistory(int $teacherId, int $scheduleId, string $quarter, int $limit = 20): array
    {
        $teacherId = (int) $teacherId;
        $scheduleId = (int) $scheduleId;
        $quarter = trim((string) $quarter);
        if ($teacherId <= 0 || $scheduleId <= 0 || $quarter === '') {
            return [];
        }

        if (! $this->db->tableExists('teacher_grade_submission_history_tbl')) {
            return [];
        }

        $limit = max(1, min(100, (int) $limit));

        try {
            $rows = $this->db->table('teacher_grade_submission_history_tbl')
                ->select('action, actor_name, created_at')
                ->where('teacher_id', $teacherId)
                ->where('schedule_id', $scheduleId)
                ->where('quarter', $quarter)
                ->orderBy('history_id', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();

            $history = [];
            foreach ($rows as $row) {
                $createdAt = trim((string) ($row['created_at'] ?? ''));
                $dateLabel = $createdAt;
                if ($createdAt !== '') {
                    try {
                        $dateLabel = date('F d, Y h:i A', strtotime($createdAt));
                    } catch (\Throwable $e) {
                        $dateLabel = $createdAt;
                    }
                }

                $history[] = [
                    'action' => trim((string) ($row['action'] ?? 'Status Updated')),
                    'date' => $dateLabel,
                    'by' => trim((string) ($row['actor_name'] ?? 'Teacher')),
                ];
            }

            return $history;
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getGradeSubmissionMeta(int $teacherId, int $scheduleId, string $quarter): array
    {
        if (! $this->db->tableExists('teacher_grade_submission_tbl')) {
            return [
                'status' => 'Draft',
                'updated_at' => null,
                'reason' => '',
            ];
        }

        try {
            $select = ['status'];
            if ($this->tableHasColumn('teacher_grade_submission_tbl', 'updated_at')) {
                $select[] = 'updated_at';
            }
            if ($this->tableHasColumn('teacher_grade_submission_tbl', 'reason')) {
                $select[] = 'reason';
            } elseif ($this->tableHasColumn('teacher_grade_submission_tbl', 'rejection_reason')) {
                $select[] = 'rejection_reason';
            }

            $row = $this->db->table('teacher_grade_submission_tbl')
                ->select(implode(', ', $select))
                ->where('teacher_id', $teacherId)
                ->where('schedule_id', $scheduleId)
                ->where('quarter', $quarter)
                ->orderBy('submission_id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            return [
                'status' => trim((string) ($row['status'] ?? 'Draft')) ?: 'Draft',
                'updated_at' => $row['updated_at'] ?? null,
                'reason' => trim((string) ($row['reason'] ?? ($row['rejection_reason'] ?? ''))),
            ];
        } catch (\Throwable $e) {
            return [
                'status' => 'Draft',
                'updated_at' => null,
                'reason' => '',
            ];
        }
    }

    public function getGradeSubmissionStatus(int $teacherId, int $scheduleId, string $quarter): string
    {
        if (! $this->db->tableExists('teacher_grade_submission_tbl')) {
            return 'Draft';
        }

        try {
            $row = $this->db->table('teacher_grade_submission_tbl')
                ->select('status')
                ->where('teacher_id', $teacherId)
                ->where('schedule_id', $scheduleId)
                ->where('quarter', $quarter)
                ->orderBy('submission_id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            return trim((string) ($row['status'] ?? 'Draft')) ?: 'Draft';
        } catch (\Throwable $e) {
            return 'Draft';
        }
    }

    public function isGradeSubmissionLocked(int $teacherId, int $scheduleId, string $quarter): bool
    {
        return in_array($this->getGradeSubmissionStatus($teacherId, $scheduleId, $quarter), ['Locked', 'Approved'], true);
    }

    public function isGradeEditingLocked(int $teacherId, int $scheduleId, string $quarter): bool
    {
        return in_array($this->getGradeSubmissionStatus($teacherId, $scheduleId, $quarter), ['Submitted', 'Locked', 'Approved'], true);
    }

    private function saveGradeSubmissionStatus(
        int $teacherId,
        int $scheduleId,
        string $quarter,
        string $status,
        ?string $historyAction = null,
        bool $writeHistory = true
    ): bool
    {
        $this->ensureGradeSubmissionTable();

        if (! $this->db->tableExists('teacher_grade_submission_tbl')) {
            return false;
        }

        try {
            $row = $this->db->table('teacher_grade_submission_tbl')
                ->select('submission_id, status')
                ->where('teacher_id', $teacherId)
                ->where('schedule_id', $scheduleId)
                ->where('quarter', $quarter)
                ->get()
                ->getRowArray();

            $previousStatus = trim((string) ($row['status'] ?? ''));
            $statusChanged = $previousStatus === '' || strcasecmp($previousStatus, $status) !== 0;
            $saved = false;

            if ($row) {
                $saved = (bool) $this->db->table('teacher_grade_submission_tbl')
                    ->where('submission_id', (int) ($row['submission_id'] ?? 0))
                    ->update([
                        'status' => $status,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
            } else {
                $saved = (bool) $this->db->table('teacher_grade_submission_tbl')->insert([
                    'teacher_id' => $teacherId,
                    'schedule_id' => $scheduleId,
                    'quarter' => $quarter,
                    'status' => $status,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }

            if (! $saved) {
                return false;
            }

            if ($writeHistory && $statusChanged) {
                $action = trim((string) ($historyAction ?? ''));
                if ($action === '') {
                    $action = match (strtolower($status)) {
                        'submitted' => 'Submitted',
                        'approved', 'locked' => 'Approved',
                        'rejected' => 'Rejected',
                        'draft' => 'Saved Draft',
                        default => 'Status Updated',
                    };
                }

                $this->appendSubmissionHistory($teacherId, $scheduleId, $quarter, $status, $action, 'Teacher');
            }

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function appendSubmissionHistory(
        int $teacherId,
        int $scheduleId,
        string $quarter,
        string $status,
        string $action,
        string $actorName
    ): void {
        try {
            $this->ensureSubmissionHistoryTable();
            if (! $this->db->tableExists('teacher_grade_submission_history_tbl')) {
                return;
            }

            $this->db->table('teacher_grade_submission_history_tbl')->insert([
                'teacher_id' => $teacherId,
                'schedule_id' => $scheduleId,
                'quarter' => $quarter,
                'status' => $status,
                'action' => $action,
                'actor_name' => $actorName,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            // History logging should never block grade submission status updates.
        }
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
                    actor_name VARCHAR(120) NOT NULL DEFAULT "Teacher",
                    remarks VARCHAR(255) DEFAULT NULL,
                    created_at DATETIME NOT NULL,
                    PRIMARY KEY (history_id),
                    INDEX idx_teacher_schedule_quarter (teacher_id, schedule_id, quarter)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
            );
        } catch (\Throwable $e) {
            // Ignore table creation issues and keep main workflow operational.
        }
    }

    private function ensureGradeSubmissionTable(): void
    {
        if ($this->db->tableExists('teacher_grade_submission_tbl')) {
            return;
        }

        try {
            $this->db->query(
                'CREATE TABLE IF NOT EXISTS teacher_grade_submission_tbl (
                    submission_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                    teacher_id INT UNSIGNED NOT NULL,
                    schedule_id INT UNSIGNED NOT NULL,
                    quarter VARCHAR(20) NOT NULL,
                    status VARCHAR(30) NOT NULL DEFAULT "Draft",
                    updated_at DATETIME NULL,
                    PRIMARY KEY (submission_id),
                    INDEX idx_teacher_schedule_quarter (teacher_id, schedule_id, quarter)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
            );
        } catch (\Throwable $e) {
            // Ignore table creation issues; callers will handle missing table.
        }
    }

    private function mapQuarterForGradeTable(string $quarter): string
    {
        $normalized = strtoupper(trim($quarter));

        return match ($normalized) {
            'Q1', '1ST' => '1st',
            'Q2', '2ND' => '2nd',
            'Q3', '3RD' => '3rd',
            'Q4', '4TH' => '4th',
            default => $quarter !== '' ? $quarter : '1st',
        };
    }

    private function quarterAliases(string $quarter): array
    {
        $normalized = strtoupper(trim($quarter));

        $aliases = match ($normalized) {
            'Q1', '1ST' => ['Q1', '1st'],
            'Q2', '2ND' => ['Q2', '2nd'],
            'Q3', '3RD' => ['Q3', '3rd'],
            'Q4', '4TH' => ['Q4', '4th'],
            default => [$quarter],
        };

        return array_values(array_unique(array_filter($aliases, static fn($item) => trim((string) $item) !== '')));
    }

    private function tableHasColumn(string $table, string $column): bool
    {
        $table = trim($table);
        $column = trim($column);
        if ($table === '' || $column === '' || ! $this->db->tableExists($table)) {
            return false;
        }

        if (! isset($this->tableColumnCache[$table])) {
            try {
                $fields = $this->db->getFieldData($table);
                $names = [];
                foreach ($fields as $field) {
                    $name = isset($field->name) ? strtolower((string) $field->name) : '';
                    if ($name !== '') {
                        $names[$name] = true;
                    }
                }
                $this->tableColumnCache[$table] = $names;
            } catch (\Throwable $e) {
                $this->tableColumnCache[$table] = [];
            }
        }

        return isset($this->tableColumnCache[$table][strtolower($column)]);
    }

    private function getAssignmentDetailsById(int $teacherId, int $assignId): ?array
    {
        if (! $this->db->tableExists('assign_teachers_tbl') || $assignId <= 0) {
            return null;
        }

        try {
            return $this->db->table('assign_teachers_tbl a')
                ->select('a.assign_id, a.teacher_id, a.subject_id, a.grade_level_id, a.section_id, sub.subject_name, g.grade_name, sec.section_name')
                ->join('subjects_tbl sub', 'sub.subject_id = a.subject_id', 'left')
                ->join('grade_level_tbl g', 'g.grade_level_id = a.grade_level_id', 'left')
                ->join('section_tbl sec', 'sec.section_id = a.section_id', 'left')
                ->where('a.teacher_id', $teacherId)
                ->where('a.assign_id', $assignId)
                ->get()
                ->getRowArray();
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function getAssignmentClassList(
        int $teacherId,
        ?int $gradeLevelId = null,
        ?int $sectionId = null,
        ?int $subjectId = null,
        ?string $search = null
    ): array {
        if (! $this->db->tableExists('assign_teachers_tbl')) {
            return [];
        }

        try {
            $builder = $this->db->table('assign_teachers_tbl a')
                ->select('a.assign_id, a.subject_id, a.grade_level_id, a.section_id, sub.subject_name, g.grade_name, sec.section_name, COUNT(DISTINCT s.student_id) AS student_count', false)
                ->join('subjects_tbl sub', 'sub.subject_id = a.subject_id', 'left')
                ->join('grade_level_tbl g', 'g.grade_level_id = a.grade_level_id', 'left')
                ->join('section_tbl sec', 'sec.section_id = a.section_id', 'left')
                ->join('students_tbl s', 's.section_id = a.section_id', 'left')
                ->where('a.teacher_id', $teacherId)
                ->groupBy('a.assign_id')
                ->groupBy('a.subject_id')
                ->groupBy('a.grade_level_id')
                ->groupBy('a.section_id')
                ->groupBy('sub.subject_name')
                ->groupBy('g.grade_name')
                ->groupBy('sec.section_name')
                ->orderBy('g.grade_name', 'ASC')
                ->orderBy('sec.section_name', 'ASC')
                ->orderBy('sub.subject_name', 'ASC');

            if ($gradeLevelId !== null && $gradeLevelId > 0) {
                $builder->where('a.grade_level_id', $gradeLevelId);
            }

            if ($sectionId !== null && $sectionId > 0) {
                $builder->where('a.section_id', $sectionId);
            }

            if ($subjectId !== null && $subjectId > 0) {
                $builder->where('a.subject_id', $subjectId);
            }

            $search = trim((string) $search);
            if ($search !== '') {
                $builder->groupStart()
                    ->like('sec.section_name', $search)
                    ->orLike('sub.subject_name', $search)
                    ->orLike('g.grade_name', $search)
                    ->groupEnd();
            }

            $rows = $builder->get()->getResultArray();
            foreach ($rows as &$row) {
                $row['schedule_id'] = 0;
                $row['day_pattern'] = '';
                $row['start_time'] = '';
                $row['end_time'] = '';
                $row['room'] = '';
            }
            unset($row);

            return $rows;
        } catch (\Throwable $e) {
            return [];
        }
    }
}
