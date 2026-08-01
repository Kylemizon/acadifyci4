<?php

namespace App\Models\Teacher_Models;

use CodeIgniter\Model;

class DashboardModel extends Model
{
    protected $table = 'teachers_tbl';
    protected $primaryKey = 'teacher_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id',
        'first_name',
        'last_name',
        'contact_number',
        'email',
        'status',
    ];
    protected $DBGroup = 'default';
    private array $tableColumnsCache = [];
    private string $lastAttendanceSaveError = '';

    public function getLastAttendanceSaveError(): string
    {
        return $this->lastAttendanceSaveError;
    }

    public function getSummary(): array
    {
        $summary = [
            'label' => 'Teacher',
            'title' => 'Teacher Dashboard',
            'message' => 'Manage classes, grades, and attendance from this workspace.',
            'active_accounts' => 0,
        ];

        try {
            $summary['active_accounts'] = (int) $this->db->table('users_tbl')
                ->where('role', 'Teacher')
                ->where('status', 'Active')
                ->countAllResults();
        } catch (\Throwable $e) {
            return $summary;
        }

        return $summary;
    }

    public function getTeacherByUserId(int $userId): ?array
    {
        try {
            return $this->db->table('teachers_tbl')
                ->select('teacher_id, user_id, first_name, last_name, email, contact_number, status')
                ->where('user_id', $userId)
                ->get()
                ->getRowArray();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function ensureTeacherProfile(int $userId, string $username = ''): ?array
    {
        if ($userId <= 0) {
            return null;
        }

        $existing = $this->getTeacherByUserId($userId);
        if (! empty($existing)) {
            return $existing;
        }

        try {
            $normalizedUsername = trim($username);

            if ($normalizedUsername !== '' && filter_var($normalizedUsername, FILTER_VALIDATE_EMAIL)) {
                $unlinkedByEmail = $this->db->table('teachers_tbl')
                    ->select('teacher_id')
                    ->where('user_id', null)
                    ->where('email', $normalizedUsername)
                    ->get()
                    ->getRowArray();

                if (! empty($unlinkedByEmail)) {
                    $this->db->table('teachers_tbl')
                        ->where('teacher_id', (int) $unlinkedByEmail['teacher_id'])
                        ->update(['user_id' => $userId]);

                    return $this->getTeacherByUserId($userId);
                }
            }

            $fallbackFirstName = mb_substr($normalizedUsername !== '' ? $normalizedUsername : 'Teacher', 0, 50);

            $this->db->table('teachers_tbl')->insert([
                'user_id' => $userId,
                'first_name' => $fallbackFirstName,
                'last_name' => '',
                'email' => filter_var($normalizedUsername, FILTER_VALIDATE_EMAIL) ? $normalizedUsername : null,
                'status' => 'Active',
            ]);

            return $this->getTeacherByUserId($userId);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getClassList(
        int $teacherId,
        ?int $gradeLevelId = null,
        ?int $sectionId = null,
        ?int $subjectId = null,
        ?string $search = null,
        ?int $limit = null,
        ?int $offset = null
    ): array
    {
        try {
            $selectParts = [
                'sch.schedule_id',
                'sch.subject_id',
                'sec.grade_level_id',
                'sch.section_id',
                'sch.day_pattern',
                'sch.start_time',
                'sch.end_time',
                'r.room_name AS room',
                'sub.subject_name',
                'g.grade_name',
                'sec.section_name',
            ];

            $builder = $this->db->table('schedule_tbl sch')
                ->join('subjects_tbl sub', 'sub.subject_id = sch.subject_id', 'left')
                ->join('section_tbl sec', 'sec.section_id = sch.section_id', 'left')
                ->join('grade_level_tbl g', 'g.grade_level_id = sec.grade_level_id', 'left')
                ->join('rooms_tbl r', 'r.room_id = sch.room_id', 'left')
                ->where('sch.teacher_id', $teacherId);

            if ($this->hasColumn('students_tbl', 'section_id')) {
                $selectParts[] = 'COUNT(DISTINCT s.student_id) AS student_count';
                $builder->join('students_tbl s', 's.section_id = sch.section_id', 'left');
            } else {
                $selectParts[] = 'COUNT(DISTINCT latest_enrollment.student_id) AS student_count';
                $builder->join($this->latestEnrollmentSubquery(), 'latest_enrollment.section_id = sch.section_id', 'left', false);
            }

            $builder->select(implode(', ', $selectParts), false)
                ->groupBy('sch.schedule_id')
                ->groupBy('sch.subject_id')
                ->groupBy('sec.grade_level_id')
                ->groupBy('sch.section_id')
                ->groupBy('sch.day_pattern')
                ->groupBy('sch.start_time')
                ->groupBy('sch.end_time')
                ->groupBy('r.room_name')
                ->groupBy('sub.subject_name')
                ->groupBy('g.grade_name')
                ->groupBy('sec.section_name')
                ->orderBy('g.grade_name', 'ASC')
                ->orderBy('sec.section_name', 'ASC')
                ->orderBy('sch.start_time', 'ASC');

            if ($gradeLevelId !== null && $gradeLevelId > 0) {
                $builder->where('sec.grade_level_id', $gradeLevelId);
            }

            if ($sectionId !== null && $sectionId > 0) {
                $builder->where('sch.section_id', $sectionId);
            }

            if ($subjectId !== null && $subjectId > 0) {
                $builder->where('sch.subject_id', $subjectId);
            }

            $search = trim((string) $search);
            if ($search !== '') {
                $builder->groupStart()
                    ->like('sec.section_name', $search)
                    ->orLike('sub.subject_name', $search)
                    ->orLike('g.grade_name', $search)
                    ->groupEnd();
            }

            if ($limit !== null && $limit > 0) {
                $builder->limit($limit, max(0, (int) ($offset ?? 0)));
            }

            return $builder->get()->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getClassListCount(
        int $teacherId,
        ?int $gradeLevelId = null,
        ?int $sectionId = null,
        ?int $subjectId = null,
        ?string $search = null
    ): int
    {
        try {
            $builder = $this->db->table('schedule_tbl sch')
                ->select('COUNT(DISTINCT sch.schedule_id) AS total', false)
                ->join('subjects_tbl sub', 'sub.subject_id = sch.subject_id', 'left')
                ->join('section_tbl sec', 'sec.section_id = sch.section_id', 'left')
                ->join('grade_level_tbl g', 'g.grade_level_id = sec.grade_level_id', 'left')
                ->where('sch.teacher_id', $teacherId);

            if ($gradeLevelId !== null && $gradeLevelId > 0) {
                $builder->where('sec.grade_level_id', $gradeLevelId);
            }

            if ($sectionId !== null && $sectionId > 0) {
                $builder->where('sch.section_id', $sectionId);
            }

            if ($subjectId !== null && $subjectId > 0) {
                $builder->where('sch.subject_id', $subjectId);
            }

            $search = trim((string) $search);
            if ($search !== '') {
                $builder->groupStart()
                    ->like('sec.section_name', $search)
                    ->orLike('sub.subject_name', $search)
                    ->orLike('g.grade_name', $search)
                    ->groupEnd();
            }

            $row = $builder->get()->getRowArray();
            return (int) ($row['total'] ?? 0);
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public function getClassDetailsBySchedule(int $teacherId, int $scheduleId): ?array
    {
        try {
            return $this->db->table('schedule_tbl sch')
                ->select('sch.schedule_id, sch.subject_id, sec.grade_level_id, sch.section_id, sch.day_pattern, sch.start_time, sch.end_time, r.room_name AS room, sub.subject_name, g.grade_name, sec.section_name')
                ->join('subjects_tbl sub', 'sub.subject_id = sch.subject_id', 'left')
                ->join('section_tbl sec', 'sec.section_id = sch.section_id', 'left')
                ->join('grade_level_tbl g', 'g.grade_level_id = sec.grade_level_id', 'left')
                ->join('rooms_tbl r', 'r.room_id = sch.room_id', 'left')
                ->where('sch.teacher_id', $teacherId)
                ->where('sch.schedule_id', $scheduleId)
                ->get()
                ->getRowArray();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getStudentsBySection(int $sectionId, bool $includeGraduated = true): array
    {
        try {
            $select = ['s.student_id', 's.first_name', 's.last_name'];

            if ($this->hasColumn('students_tbl', 'student_no')) {
                $select[] = 's.student_no';
            }
            if ($this->hasColumn('students_tbl', 'mid_name')) {
                $select[] = 's.mid_name';
            }
            if ($this->hasColumn('students_tbl', 'gender')) {
                $select[] = 's.gender';
            }
            if ($this->hasColumn('students_tbl', 'status')) {
                $select[] = 's.status';
            }

            $builder = $this->db->table('students_tbl s')
                ->select(implode(', ', $select));

            if ($this->hasColumn('students_tbl', 'section_id')) {
                $builder->where('s.section_id', $sectionId);
            } else {
                $builder->join($this->latestEnrollmentSubquery(), 'latest_enrollment.student_id = s.student_id', 'inner', false)
                    ->where('latest_enrollment.section_id', $sectionId);
            }

            $builder->orderBy('s.last_name', 'ASC')
                ->orderBy('s.first_name', 'ASC');

            if (! $includeGraduated && $this->hasColumn('students_tbl', 'status')) {
                $builder->where('s.status !=', 'Graduated');
            }

            return $builder->get()->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getTodaySchedule(int $teacherId): array
    {
        $dayMap = [
            'Mon' => 'M',
            'Tue' => 'T',
            'Wed' => 'W',
            'Thu' => 'Th',
            'Fri' => 'F',
            'Sat' => 'Sat',
            'Sun' => 'Sun',
        ];

        $dayCode = $dayMap[date('D')] ?? '';
        if ($dayCode === '') {
            return [];
        }

        try {
            return $this->db->table('schedule_tbl sch')
                ->select('sch.schedule_id, sch.day_pattern, sch.start_time, sch.end_time, r.room_name AS room, sub.subject_name, sec.section_name')
                ->join('subjects_tbl sub', 'sub.subject_id = sch.subject_id', 'left')
                ->join('section_tbl sec', 'sec.section_id = sch.section_id', 'left')
                ->join('rooms_tbl r', 'r.room_id = sch.room_id', 'left')
                ->where('sch.teacher_id', $teacherId)
                ->like('sch.day_pattern', $dayCode)
                ->orderBy('sch.start_time', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getDashboardStats(int $teacherId): array
    {
        $classes = $this->getClassList($teacherId);
        $todaySchedule = $this->getTodaySchedule($teacherId);

        $totalStudents = 0;
        foreach ($classes as $class) {
            $totalStudents += (int) ($class['student_count'] ?? 0);
        }

        $notifications = $this->getNotifications($teacherId);

        return [
            'total_classes' => count($classes),
            'total_students' => $totalStudents,
            'today_schedule' => count($todaySchedule),
            'pending_tasks' => count($notifications),
        ];
    }

    public function getAttendanceByDateAndSchedule(int $scheduleId, string $date): array
    {
        if (! $this->db->tableExists('attendance_tbl')) {
            return [];
        }

        try {
            $rows = $this->db->table('attendance_tbl')
                ->select('student_id, status')
                ->where('attendance_date', $date)
                ->where('schedule_id', $scheduleId)
                ->get()
                ->getResultArray();

            $map = [];
            foreach ($rows as $row) {
                $map[(int) ($row['student_id'] ?? 0)] = (string) ($row['status'] ?? '');
            }

            return $map;
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getAttendanceCalendarBySchedule(int $scheduleId, string $month): array
    {
        if (! $this->db->tableExists('attendance_tbl')) {
            return [];
        }

        if (! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        $startDate = $month . '-01';
        $endDate = date('Y-m-t', strtotime($startDate));

        try {
            $rows = $this->db->table('attendance_tbl')
                ->select('attendance_date, status, COUNT(*) AS total', false)
                ->where('schedule_id', $scheduleId)
                ->where('attendance_date >=', $startDate)
                ->where('attendance_date <=', $endDate)
                ->groupBy('attendance_date')
                ->groupBy('status')
                ->get()
                ->getResultArray();

            $calendar = [];
            foreach ($rows as $row) {
                $date = (string) ($row['attendance_date'] ?? '');
                $status = strtolower(trim((string) ($row['status'] ?? '')));
                $total = (int) ($row['total'] ?? 0);

                if ($date === '') {
                    continue;
                }

                if (! isset($calendar[$date])) {
                    $calendar[$date] = [
                        'present' => 0,
                        'absent' => 0,
                        'late' => 0,
                        'submitted' => true,
                    ];
                }

                if ($status === 'present') {
                    $calendar[$date]['present'] += $total;
                } elseif ($status === 'absent') {
                    $calendar[$date]['absent'] += $total;
                } elseif ($status === 'late') {
                    $calendar[$date]['late'] += $total;
                }
            }

            return $calendar;
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function saveAttendance(int $teacherId, int $scheduleId, string $date, array $attendanceMap, string $submissionStatus = 'Draft'): bool
    {
        $this->lastAttendanceSaveError = '';

        if (! $this->db->tableExists('attendance_tbl')) {
            $this->lastAttendanceSaveError = 'Attendance table is missing.';
            return false;
        }

        if ($this->getAttendanceSubmissionStatus($teacherId, $scheduleId, $date) === 'Approved') {
            $this->lastAttendanceSaveError = 'Attendance is already approved and locked by admin.';
            return false;
        }

        $class = $this->getClassDetailsBySchedule($teacherId, $scheduleId);
        if (! $class) {
            $this->lastAttendanceSaveError = 'Selected class is invalid for this teacher.';
            return false;
        }

        $sectionId = (int) ($class['section_id'] ?? 0);
        if ($sectionId <= 0) {
            $this->lastAttendanceSaveError = 'Class section is invalid.';
            return false;
        }

        $this->db->transBegin();

        try {
            foreach ($attendanceMap as $studentId => $entry) {
                $studentId = (int) $studentId;
                $status = '';
                $timeIn = '';
                $remarks = '';

                if (is_array($entry)) {
                    $status = trim((string) ($entry['status'] ?? ''));
                    $timeIn = trim((string) ($entry['time_in'] ?? ''));
                    $remarks = trim((string) ($entry['remarks'] ?? ''));
                } else {
                    $status = trim((string) $entry);
                }

                if ($studentId <= 0 || $status === '') {
                    continue;
                }

                $existingBuilder = $this->db->table('attendance_tbl')
                    ->select('attendance_id')
                    ->where('student_id', $studentId)
                    ->where('attendance_date', $date);

                if ($this->hasColumn('attendance_tbl', 'schedule_id')) {
                    $existingBuilder->where('schedule_id', $scheduleId);
                }
                if ($this->hasColumn('attendance_tbl', 'section_id')) {
                    $existingBuilder->where('section_id', $sectionId);
                }
                if ($this->hasColumn('attendance_tbl', 'teacher_id')) {
                    $existingBuilder->where('teacher_id', $teacherId);
                }
                if ($this->hasColumn('attendance_tbl', 'subject_id')) {
                    $existingBuilder->where('subject_id', (int) ($class['subject_id'] ?? 0));
                }

                $existing = $existingBuilder->get()->getRowArray();

                $payload = [
                    'student_id' => $studentId,
                    'attendance_date' => $date,
                    'status' => $status,
                ];

                if ($this->hasColumn('attendance_tbl', 'schedule_id')) {
                    $payload['schedule_id'] = $scheduleId;
                }
                if ($this->hasColumn('attendance_tbl', 'section_id')) {
                    $payload['section_id'] = $sectionId;
                }
                if ($this->hasColumn('attendance_tbl', 'teacher_id')) {
                    $payload['teacher_id'] = $teacherId;
                }
                if ($this->hasColumn('attendance_tbl', 'subject_id')) {
                    $payload['subject_id'] = (int) ($class['subject_id'] ?? 0);
                }
                if ($this->hasColumn('attendance_tbl', 'time_in')) {
                    $payload['time_in'] = $timeIn;
                }
                if ($this->hasColumn('attendance_tbl', 'remarks')) {
                    $payload['remarks'] = $remarks;
                }

                if ($existing) {
                    $this->db->table('attendance_tbl')
                        ->where('attendance_id', (int) ($existing['attendance_id'] ?? 0))
                        ->update($payload);
                } else {
                    $this->db->table('attendance_tbl')->insert($payload);
                }
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            $this->lastAttendanceSaveError = 'Database error while saving attendance.';
            return false;
        }

        if (! $this->db->transStatus()) {
            $this->db->transRollback();
            $this->lastAttendanceSaveError = 'Transaction failed while saving attendance.';
            return false;
        }

        $this->db->transCommit();

        $normalizedSubmissionStatus = strtolower(trim($submissionStatus)) === 'submitted' ? 'Submitted' : 'Draft';
        if (! $this->saveAttendanceSubmissionStatus($teacherId, $scheduleId, $date, $normalizedSubmissionStatus)) {
            $this->lastAttendanceSaveError = 'Attendance saved but submission status could not be updated.';
            return false;
        }

        return true;
    }

    public function getGradesForClass(int $sectionId, int $subjectId, string $quarter): array
    {
        if (! $this->db->tableExists('students_grade_tbl')) {
            return [];
        }

        try {
            $students = $this->getStudentsBySection($sectionId);
            $gradeRows = $this->db->table('students_grade_tbl')
                ->select('student_id, grade')
                ->where('subject_id', $subjectId)
                ->where('quarter', $this->normalizeQuarterForGradesTable($quarter))
                ->get()
                ->getResultArray();

            $gradeMap = [];
            foreach ($gradeRows as $gradeRow) {
                $gradeMap[(int) ($gradeRow['student_id'] ?? 0)] = [
                    'grade' => (float) ($gradeRow['grade'] ?? 0),
                ];
            }

            $result = [];
            foreach ($students as $student) {
                $studentId = (int) ($student['student_id'] ?? 0);
                $grade = (float) ($gradeMap[$studentId]['grade'] ?? 0);
                $remarks = $grade >= 75 ? 'Passed' : 'Failed';

                $result[] = [
                    'student_id' => $studentId,
                    'student_name' => trim((string) (($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))),
                    'grade' => $grade,
                    'remarks' => $remarks,
                ];
            }

            return $result;
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function saveGrades(int $teacherId, int $scheduleId, string $quarter, array $gradeMap): bool
    {
        if (! $this->db->tableExists('students_grade_tbl')) {
            return false;
        }

        if ($this->isGradeSubmissionLocked($teacherId, $scheduleId, $quarter)) {
            return false;
        }

        $class = $this->getClassDetailsBySchedule($teacherId, $scheduleId);
        if (! $class) {
            return false;
        }

        $subjectId = (int) ($class['subject_id'] ?? 0);
        if ($subjectId <= 0) {
            return false;
        }

        $this->db->transBegin();

        try {
            foreach ($gradeMap as $studentId => $gradeValue) {
                $studentId = (int) $studentId;
                if ($studentId <= 0) {
                    continue;
                }

                $grade = is_numeric($gradeValue) ? round((float) $gradeValue, 2) : 0;
                if ($grade < 0) {
                    $grade = 0;
                }

                $gradesTableQuarter = $this->normalizeQuarterForGradesTable($quarter);

                $existing = $this->db->table('students_grade_tbl')
                    ->select('grade_id')
                    ->where('student_id', $studentId)
                    ->where('subject_id', $subjectId)
                    ->where('quarter', $gradesTableQuarter)
                    ->get()
                    ->getRowArray();

                $payload = [
                    'student_id' => $studentId,
                    'subject_id' => $subjectId,
                    'quarter' => $gradesTableQuarter,
                    'grade' => $grade,
                ];

                if ($this->hasColumn('students_grade_tbl', 'teacher_id')) {
                    $payload['teacher_id'] = $teacherId;
                }

                if ($existing) {
                    $this->db->table('students_grade_tbl')
                        ->where('grade_id', (int) ($existing['grade_id'] ?? 0))
                        ->update($payload);
                } else {
                    $this->db->table('students_grade_tbl')->insert($payload);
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

        $this->saveGradeSubmissionStatus($teacherId, $scheduleId, $quarter, 'Draft');
        return true;
    }

    public function submitGrades(int $teacherId, int $scheduleId, string $quarter): bool
    {
        $status = $this->getGradeSubmissionStatus($teacherId, $scheduleId, $quarter);
        if ($status === 'Locked') {
            return false;
        }

        return $this->saveGradeSubmissionStatus($teacherId, $scheduleId, $quarter, 'Submitted');
    }

    public function lockGrades(int $teacherId, int $scheduleId, string $quarter): bool
    {
        if ($teacherId <= 0 || $scheduleId <= 0 || trim($quarter) === '') {
            return false;
        }

        return $this->saveGradeSubmissionStatus($teacherId, $scheduleId, $quarter, 'Locked');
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
        return $this->getGradeSubmissionStatus($teacherId, $scheduleId, $quarter) === 'Locked';
    }

    public function getReportsData(int $teacherId): array
    {
        $classes = $this->getClassList($teacherId);

        $schoolRegister = [];
        $dailyAttendance = [];
        $promotion = [];

        foreach ($classes as $class) {
            $sectionId = (int) ($class['section_id'] ?? 0);
            $subjectId = (int) ($class['subject_id'] ?? 0);
            $scheduleId = (int) ($class['schedule_id'] ?? 0);
            if ($sectionId <= 0 || $subjectId <= 0) {
                continue;
            }

            $students = $this->getStudentsBySection($sectionId);
            $schoolRegister[] = [
                'class' => trim((string) (($class['grade_name'] ?? '') . ' - ' . ($class['section_name'] ?? '') . ' | ' . ($class['subject_name'] ?? ''))),
                'students' => count($students),
            ];

            // attendance_tbl has no section_id column -- attendance is keyed
            // by schedule_id (see getAttendanceByDateAndSchedule() above),
            // same as everywhere else in this file.
            $presentCount = 0;
            if ($scheduleId > 0 && $this->db->tableExists('attendance_tbl')) {
                try {
                    $presentCount = (int) $this->db->table('attendance_tbl')
                        ->where('schedule_id', $scheduleId)
                        ->where('attendance_date', date('Y-m-d'))
                        ->where('status', 'Present')
                        ->countAllResults();
                } catch (\Throwable $e) {
                    $presentCount = 0;
                }
            }

            $dailyAttendance[] = [
                'class' => trim((string) (($class['grade_name'] ?? '') . ' - ' . ($class['section_name'] ?? ''))),
                'present' => $presentCount,
                'total' => count($students),
            ];

            $gradeRows = $this->getGradesForClass($sectionId, $subjectId, 'Q1');
            $passed = 0;
            $failed = 0;
            foreach ($gradeRows as $gradeRow) {
                if ((float) ($gradeRow['grade'] ?? 0) >= 75) {
                    $passed++;
                } else {
                    $failed++;
                }
            }

            $promotion[] = [
                'class' => trim((string) (($class['grade_name'] ?? '') . ' - ' . ($class['section_name'] ?? '') . ' | ' . ($class['subject_name'] ?? ''))),
                'passed' => $passed,
                'failed' => $failed,
            ];
        }

        return [
            'school_register' => $schoolRegister,
            'daily_attendance' => $dailyAttendance,
            'promotion' => $promotion,
            'learner_progress' => $this->getLearnerProgressCards($teacherId),
        ];
    }

    public function getRoomInfo(int $teacherId): array
    {
        return $this->getClassList($teacherId);
    }

    public function getNotifications(int $teacherId): array
    {
        $notifications = [];
        $classes = $this->getClassList($teacherId);

        foreach ($classes as $class) {
            $scheduleId = (int) ($class['schedule_id'] ?? 0);
            $label = trim((string) (($class['grade_name'] ?? '') . '-' . ($class['section_name'] ?? '') . ' ' . ($class['subject_name'] ?? '')));

            if ($scheduleId > 0 && $this->getGradeSubmissionStatus($teacherId, $scheduleId, 'Q1') !== 'Submitted') {
                $notifications[] = 'Missing grade submission (Q1): ' . $label;
            }

            // attendance_tbl has no section_id column -- keyed by schedule_id,
            // same as everywhere else in this file (see getReportsData()).
            if ($scheduleId > 0 && $this->db->tableExists('attendance_tbl')) {
                if ($this->hasColumn('attendance_tbl', 'schedule_id') && $this->hasColumn('attendance_tbl', 'attendance_date')) {
                    $attendanceCount = (int) $this->db->table('attendance_tbl')
                        ->where('schedule_id', $scheduleId)
                        ->where('attendance_date', date('Y-m-d'))
                        ->countAllResults();

                    if ($attendanceCount === 0) {
                        $notifications[] = 'Attendance not submitted today: ' . $label;
                    }
                }
            }
        }

        return $notifications;
    }

    public function getGradeLevelOptions(): array
    {
        try {
            return $this->db->table('grade_level_tbl')
                ->select('grade_level_id, grade_name')
                ->orderBy('grade_name', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getSubjectOptions(): array
    {
        try {
            return $this->db->table('subjects_tbl')
                ->select('subject_id, subject_name')
                ->orderBy('subject_name', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getSectionOptions(): array
    {
        try {
            return $this->db->table('section_tbl')
                ->select('section_id, section_name, grade_level_id')
                ->orderBy('section_name', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function saveGradeSubmissionStatus(int $teacherId, int $scheduleId, string $quarter, string $status): bool
    {
        if (! $this->db->tableExists('teacher_grade_submission_tbl')) {
            return true;
        }

        try {
            $row = $this->db->table('teacher_grade_submission_tbl')
                ->select('submission_id')
                ->where('teacher_id', $teacherId)
                ->where('schedule_id', $scheduleId)
                ->where('quarter', $quarter)
                ->get()
                ->getRowArray();

            if ($row) {
                return (bool) $this->db->table('teacher_grade_submission_tbl')
                    ->where('submission_id', (int) ($row['submission_id'] ?? 0))
                    ->update([
                        'status' => $status,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
            }

            return (bool) $this->db->table('teacher_grade_submission_tbl')->insert([
                'teacher_id' => $teacherId,
                'schedule_id' => $scheduleId,
                'quarter' => $quarter,
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function saveAttendanceSubmissionStatus(int $teacherId, int $scheduleId, string $date, string $status): bool
    {
        $this->ensureAttendanceSubmissionTable();

        if (! $this->db->tableExists('teacher_attendance_submission_tbl')) {
            $this->lastAttendanceSaveError = 'Attendance submission table is not available.';
            return false;
        }

        try {
            if (! $this->hasColumn('teacher_attendance_submission_tbl', 'teacher_id')
                || ! $this->hasColumn('teacher_attendance_submission_tbl', 'schedule_id')
                || ! $this->hasColumn('teacher_attendance_submission_tbl', 'attendance_date')
                || ! $this->hasColumn('teacher_attendance_submission_tbl', 'status')) {
                $this->lastAttendanceSaveError = 'Attendance submission table schema is missing required columns.';
                return false;
            }

            $select = 'status';
            if ($this->hasColumn('teacher_attendance_submission_tbl', 'submission_id')) {
                $select = 'submission_id, status';
            }

            $row = $this->db->table('teacher_attendance_submission_tbl')
                ->select($select)
                ->where('teacher_id', $teacherId)
                ->where('schedule_id', $scheduleId)
                ->where('attendance_date', $date)
                ->get()
                ->getRowArray();

            $previousStatus = strtolower(trim((string) ($row['status'] ?? '')));
            $statusChanged = $previousStatus === '' || $previousStatus !== strtolower(trim($status));

            $saved = false;
            $statusPayload = [
                'status' => $status,
            ];
            if ($this->hasColumn('teacher_attendance_submission_tbl', 'updated_at')) {
                $statusPayload['updated_at'] = date('Y-m-d H:i:s');
            }

            if ($row) {
                $updateBuilder = $this->db->table('teacher_attendance_submission_tbl');

                if ($this->hasColumn('teacher_attendance_submission_tbl', 'submission_id') && isset($row['submission_id'])) {
                    $updateBuilder->where('submission_id', (int) $row['submission_id']);
                } else {
                    $updateBuilder->where('teacher_id', $teacherId)
                        ->where('schedule_id', $scheduleId)
                        ->where('attendance_date', $date);
                }

                $saved = (bool) $updateBuilder->update($statusPayload);
            } else {
                $insertPayload = [
                    'teacher_id' => $teacherId,
                    'schedule_id' => $scheduleId,
                    'attendance_date' => $date,
                    'status' => $status,
                ];

                if ($this->hasColumn('teacher_attendance_submission_tbl', 'updated_at')) {
                    $insertPayload['updated_at'] = date('Y-m-d H:i:s');
                }

                $saved = (bool) $this->db->table('teacher_attendance_submission_tbl')->insert($insertPayload);
            }

            if (! $saved) {
                $dbError = $this->db->error();
                $dbMessage = trim((string) ($dbError['message'] ?? ''));
                $this->lastAttendanceSaveError = $dbMessage !== ''
                    ? 'Failed to update attendance submission status: ' . $dbMessage
                    : 'Failed to update attendance submission status.';
                return false;
            }

            if ($statusChanged) {
                $this->appendAttendanceSubmissionHistory(
                    $teacherId,
                    $scheduleId,
                    $date,
                    $status,
                    'Submitted Attendance',
                    'Teacher',
                    null
                );
            }

            return true;
        } catch (\Throwable $e) {
            $this->lastAttendanceSaveError = 'Failed to update attendance submission status: ' . $e->getMessage();
            return false;
        }
    }

    private function getAttendanceSubmissionStatus(int $teacherId, int $scheduleId, string $date): string
    {
        if (! $this->db->tableExists('teacher_attendance_submission_tbl')) {
            return 'Ongoing';
        }

        try {
            if ($this->db->tableExists('teacher_attendance_submission_history_tbl')) {
                $history = $this->db->table('teacher_attendance_submission_history_tbl')
                    ->select('status')
                    ->where('teacher_id', $teacherId)
                    ->where('schedule_id', $scheduleId)
                    ->where('attendance_date', $date)
                    ->orderBy('history_id', 'DESC')
                    ->limit(1)
                    ->get()
                    ->getRowArray();

                $historyStatus = strtolower(trim((string) ($history['status'] ?? '')));
                if (in_array($historyStatus, ['approved', 'rejected', 'submitted', 'ongoing', 'draft'], true)) {
                    return match ($historyStatus) {
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'submitted' => 'Submitted',
                        default => 'Ongoing',
                    };
                }
            }

            $row = $this->db->table('teacher_attendance_submission_tbl')
                ->select('status')
                ->where('teacher_id', $teacherId)
                ->where('schedule_id', $scheduleId)
                ->where('attendance_date', $date)
                ->orderBy('submission_id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            $status = strtolower(trim((string) ($row['status'] ?? 'draft')));
            return $status === 'submitted' ? 'Submitted' : 'Ongoing';
        } catch (\Throwable $e) {
            return 'Ongoing';
        }
    }

    private function ensureAttendanceSubmissionTable(): void
    {
        if ($this->db->tableExists('teacher_attendance_submission_tbl')) {
            return;
        }

        try {
            $this->db->query(
                'CREATE TABLE IF NOT EXISTS teacher_attendance_submission_tbl (
                    submission_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                    teacher_id INT UNSIGNED NOT NULL,
                    schedule_id INT UNSIGNED NOT NULL,
                    attendance_date DATE NOT NULL,
                    status VARCHAR(30) NOT NULL DEFAULT "Draft",
                    updated_at DATETIME NULL,
                    PRIMARY KEY (submission_id),
                    INDEX idx_teacher_schedule_date (teacher_id, schedule_id, attendance_date)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
            );
        } catch (\Throwable $e) {
            // Caller will handle failure if table remains unavailable.
        }
    }

    private function ensureAttendanceSubmissionHistoryTable(): void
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
            // Keep teacher workflow functional even if history table creation fails.
        }
    }

    private function appendAttendanceSubmissionHistory(
        int $teacherId,
        int $scheduleId,
        string $date,
        string $status,
        string $action,
        string $actorName,
        ?string $remarks
    ): void {
        $this->ensureAttendanceSubmissionHistoryTable();
        if (! $this->db->tableExists('teacher_attendance_submission_history_tbl')) {
            return;
        }

        try {
            $this->db->table('teacher_attendance_submission_history_tbl')->insert([
                'teacher_id' => $teacherId,
                'schedule_id' => $scheduleId,
                'status' => $status,
                'attendance_date' => $date,
                'action' => $action,
                'actor_name' => $actorName,
                'remarks' => $remarks,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            // History failures should not block submissions.
        }
    }

    private function getLearnerProgressCards(int $teacherId): array
    {
        $cards = [];
        $classes = $this->getClassList($teacherId);

        foreach ($classes as $class) {
            $rows = $this->getGradesForClass((int) ($class['section_id'] ?? 0), (int) ($class['subject_id'] ?? 0), 'Q1');
            if (empty($rows)) {
                continue;
            }

            $avg = 0.0;
            $topStudent = '';
            $topGrade = -1.0;
            $riskCount = 0;

            foreach ($rows as $row) {
                $grade = (float) ($row['grade'] ?? 0);
                $avg += $grade;

                if ($grade > $topGrade) {
                    $topGrade = $grade;
                    $topStudent = (string) ($row['student_name'] ?? '');
                }

                if ($grade > 0 && $grade < 75) {
                    $riskCount++;
                }
            }

            $avg = $avg > 0 ? round($avg / max(count($rows), 1), 2) : 0;

            $cards[] = [
                'class' => trim((string) (($class['grade_name'] ?? '') . '-' . ($class['section_name'] ?? '') . ' ' . ($class['subject_name'] ?? ''))),
                'average' => $avg,
                'top_student' => $topStudent,
                'at_risk' => $riskCount,
            ];
        }

        return $cards;
    }

    /**
     * Shared "does this table have this column" check used by every
     * Teacher_Models subclass (GradesModel, AttendanceModel, ClassListModel)
     * -- keeps schema-guarding consistent instead of each model reimplementing
     * its own version.
     */
    protected function hasColumn(string $table, string $column): bool
    {
        if (! isset($this->tableColumnsCache[$table])) {
            $this->tableColumnsCache[$table] = [];

            if ($this->db->tableExists($table)) {
                try {
                    foreach ($this->db->getFieldData($table) as $field) {
                        $name = strtolower((string) ($field->name ?? ''));
                        if ($name !== '') {
                            $this->tableColumnsCache[$table][$name] = true;
                        }
                    }
                } catch (\Throwable $e) {
                    $this->tableColumnsCache[$table] = [];
                }
            }
        }

        return isset($this->tableColumnsCache[$table][strtolower($column)]);
    }

    private function normalizeQuarterForGradesTable(string $quarter): string
    {
        $map = [
            'Q1' => '1st',
            'Q2' => '2nd',
            'Q3' => '3rd',
            'Q4' => '4th',
        ];

        return $map[strtoupper(trim($quarter))] ?? $quarter;
    }

    /**
     * Prefers the Academic Calendar's Active school year (the real source
     * of truth); falls back to the latest enrollment record's school_year,
     * then to a date-based guess, for schools that haven't configured the
     * calendar yet.
     */
    protected function resolveCurrentSchoolYear(): string
    {
        $active = (new \App\Models\AcademicCalendarModel())->getActiveSchoolYear();
        $activeSchoolYear = trim((string) ($active['school_year'] ?? ''));
        if ($activeSchoolYear !== '') {
            return $activeSchoolYear;
        }

        $row = $this->db->table('enrollment_tbl')
            ->select('school_year')
            ->orderBy('enrollment_date', 'DESC')
            ->orderBy('enrollment_id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $schoolYear = trim((string) ($row['school_year'] ?? ''));
        if ($schoolYear !== '') {
            return $schoolYear;
        }

        $currentYear = (int) date('Y');

        return $currentYear . '-' . ($currentYear + 1);
    }

    protected function latestEnrollmentSubquery(): string
    {
        return "(SELECT e1.student_id, e1.section_id
            FROM enrollment_tbl e1
            INNER JOIN (
                SELECT student_id, MAX(enrollment_id) AS latest_enrollment_id
                FROM enrollment_tbl
                GROUP BY student_id
            ) latest_e ON latest_e.latest_enrollment_id = e1.enrollment_id
        ) latest_enrollment";
    }
}
