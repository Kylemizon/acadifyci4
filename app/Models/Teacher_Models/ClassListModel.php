<?php

namespace App\Models\Teacher_Models;

class ClassListModel extends DashboardModel
{
    protected $table = 'students_tbl';
    protected $primaryKey = 'student_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id',
        'student_no',
        'first_name',
        'mid_name',
        'last_name',
        'status',
    ];
    public function getPageData(int $teacherId, array $filters = []): array
    {
        $gradeFilter = (int) ($filters['grade_level_id'] ?? 0);
        $sectionFilter = (int) ($filters['section_id'] ?? 0);
        $selectedScheduleId = (int) ($filters['schedule_id'] ?? 0);
        $subjectFilter = (int) ($filters['subject_id'] ?? 0);
        $searchFilter = trim((string) ($filters['search'] ?? ''));
        $page = max(1, (int) ($filters['page'] ?? 1));
        $perPage = (int) ($filters['per_page'] ?? 10);
        if ($perPage <= 0) {
            $perPage = 10;
        }
        if ($perPage > 100) {
            $perPage = 100;
        }
        $offset = ($page - 1) * $perPage;
        $selectedQuarter = (string) ($filters['quarter'] ?? 'Q1');
        $selectedDate = (string) ($filters['date'] ?? date('Y-m-d'));
        $selectedMonth = (string) ($filters['month'] ?? date('Y-m'));

            $scheduleClasses = $this->getClassList(
                $teacherId,
                $gradeFilter > 0 ? $gradeFilter : null,
                $sectionFilter > 0 ? $sectionFilter : null,
                $subjectFilter > 0 ? $subjectFilter : null,
                $searchFilter
            );

            $assignmentClasses = $this->getAssignmentClassList(
                $teacherId,
                $gradeFilter > 0 ? $gradeFilter : null,
                $sectionFilter > 0 ? $sectionFilter : null,
                $subjectFilter > 0 ? $subjectFilter : null,
                $searchFilter
            );

            $classMap = [];
            foreach ($scheduleClasses as $class) {
                $key = (int) ($class['grade_level_id'] ?? 0)
                    . ':' . (int) ($class['section_id'] ?? 0)
                    . ':' . (int) ($class['subject_id'] ?? 0);
                $classMap[$key] = $class;
            }
            foreach ($assignmentClasses as $class) {
                $key = (int) ($class['grade_level_id'] ?? 0)
                    . ':' . (int) ($class['section_id'] ?? 0)
                    . ':' . (int) ($class['subject_id'] ?? 0);
                if (! isset($classMap[$key])) {
                    $classMap[$key] = $class;
                }
            }

            $classListAll = array_values($classMap);
            usort($classListAll, static function (array $left, array $right): int {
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

            $classListTotal = count($classListAll);
            $totalPages = $perPage > 0 ? (int) ceil($classListTotal / $perPage) : 1;
            $classList = array_slice($classListAll, $offset, $perPage);

        $selectedClass = null;
        $classStudents = [];
        $attendanceMap = [];
        $attendanceCalendar = [];
        $gradeRows = [];
        $gradeSubmissionStatus = 'Draft';

        if ($selectedScheduleId > 0) {
            $selectedClass = $this->getClassDetailsBySchedule($teacherId, $selectedScheduleId);

            if ($selectedClass) {
                $sectionId = (int) ($selectedClass['section_id'] ?? 0);
                $subjectId = (int) ($selectedClass['subject_id'] ?? 0);

                $classStudents = $this->getStudentsBySection($sectionId, false);
                $attendanceMap = $this->getAttendanceByDateAndSchedule($selectedScheduleId, $selectedDate);
                $attendanceCalendar = $this->getAttendanceCalendarBySchedule($selectedScheduleId, $selectedMonth);
                $gradeRows = $this->getGradesForClass($sectionId, $subjectId, $selectedQuarter);
                $gradeSubmissionStatus = $this->getGradeSubmissionStatus($teacherId, $selectedScheduleId, $selectedQuarter);
            }
        }

        return [
            'classList' => $classList,
            'selectedClass' => $selectedClass,
            'classStudents' => $classStudents,
            'attendanceMap' => $attendanceMap,
            'attendanceCalendar' => $attendanceCalendar,
            'gradeRows' => $gradeRows,
            'gradeSubmissionStatus' => $gradeSubmissionStatus,
            'gradeLevelOptions' => $this->getGradeLevelOptions(),
            'subjectOptions' => $this->getSubjectOptions(),
            'sectionOptions' => $this->getSectionOptions(),
            'filters' => [
                'grade_level_id' => $gradeFilter,
                'section_id' => $sectionFilter,
                'subject_id' => $subjectFilter,
                'schedule_id' => $selectedScheduleId,
                'quarter' => $selectedQuarter,
                'date' => $selectedDate,
                'month' => $selectedMonth,
                'search' => $searchFilter,
                'page' => $page,
                'per_page' => $perPage,
            ],
            'pagination' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $classListTotal,
                'total_pages' => max($totalPages, 1),
            ],
            'selectedScheduleId' => $selectedScheduleId,
            'selectedQuarter' => $selectedQuarter,
            'selectedDate' => $selectedDate,
            'selectedMonth' => $selectedMonth,
        ];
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
            $baseSelect = 'a.assign_id, a.subject_id, a.grade_level_id, a.section_id, sub.subject_name, g.grade_name, sec.section_name';

            $builder = $this->db->table('assign_teachers_tbl a')
                ->join('subjects_tbl sub', 'sub.subject_id = a.subject_id', 'left')
                ->join('grade_level_tbl g', 'g.grade_level_id = a.grade_level_id', 'left')
                ->join('section_tbl sec', 'sec.section_id = a.section_id', 'left');

            if ($this->hasStudentsColumn('section_id')) {
                $builder->join('students_tbl s', 's.section_id = a.section_id', 'left');
                $builder->select($baseSelect . ', COUNT(DISTINCT s.student_id) AS student_count', false);
            } else {
                $builder->join($this->latestEnrollmentSubquery(), 'latest_enrollment.section_id = a.section_id', 'left', false);
                $builder->select($baseSelect . ', COUNT(DISTINCT latest_enrollment.student_id) AS student_count', false);
            }

            $builder->where('a.teacher_id', $teacherId)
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

    public function getAssignmentDetailsById(int $teacherId, int $assignId): ?array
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

    public function createStudentForSchedule(int $teacherId, int $scheduleId, array $payload): bool
    {
        if (! $this->db->tableExists('students_tbl')) {
            return false;
        }

        $class = $this->getClassDetailsBySchedule($teacherId, $scheduleId);
        if (! $class) {
            return false;
        }

        $sectionId = (int) ($class['section_id'] ?? 0);
        $gradeLevelId = (int) ($class['grade_level_id'] ?? 0);
        if ($sectionId <= 0) {
            return false;
        }

        $firstName = trim((string) ($payload['first_name'] ?? ''));
        $lastName = trim((string) ($payload['last_name'] ?? ''));
        $midName = trim((string) ($payload['mid_name'] ?? ''));
        $gender = trim((string) ($payload['gender'] ?? ''));
        $status = trim((string) ($payload['status'] ?? 'Active'));
        $studentNo = trim((string) ($payload['student_no'] ?? ''));

        if ($firstName === '' || $lastName === '') {
            return false;
        }

        $insertData = [
            'first_name' => $firstName,
            'last_name' => $lastName,
        ];

        if ($this->hasStudentsColumn('mid_name')) {
            $insertData['mid_name'] = $midName;
        }
        if ($this->hasStudentsColumn('gender') && $gender !== '') {
            $insertData['gender'] = $gender;
        }
        if ($this->hasStudentsColumn('status')) {
            $insertData['status'] = $status !== '' ? $status : 'Active';
        }
        if ($this->hasStudentsColumn('student_no') && $studentNo !== '') {
            $insertData['student_no'] = $studentNo;
        }

        $this->db->transStart();

        $this->db->table('students_tbl')->insert($insertData);
        $studentId = (int) $this->db->insertID();

        if ($studentId > 0) {
            $this->db->table('enrollment_tbl')->insert([
                'student_id' => $studentId,
                'school_year' => $this->resolveCurrentSchoolYear(),
                'grade_level_id' => $gradeLevelId > 0 ? $gradeLevelId : null,
                'section_id' => $sectionId,
                'enrollment_status' => 'Approved',
                'enrollment_date' => date('Y-m-d'),
            ]);
        }

        $this->db->transComplete();

        return $studentId > 0 && $this->db->transStatus();
    }

    public function updateStudentForSchedule(int $teacherId, int $scheduleId, int $studentId, array $payload): bool
    {
        if (! $this->db->tableExists('students_tbl') || $studentId <= 0) {
            return false;
        }

        $class = $this->getClassDetailsBySchedule($teacherId, $scheduleId);
        if (! $class) {
            return false;
        }

        $sectionId = (int) ($class['section_id'] ?? 0);
        if ($sectionId <= 0 || ! $this->studentBelongsToSection($studentId, $sectionId)) {
            return false;
        }

        $firstName = trim((string) ($payload['first_name'] ?? ''));
        $lastName = trim((string) ($payload['last_name'] ?? ''));
        $midName = trim((string) ($payload['mid_name'] ?? ''));
        $gender = trim((string) ($payload['gender'] ?? ''));
        $status = trim((string) ($payload['status'] ?? ''));
        $studentNo = trim((string) ($payload['student_no'] ?? ''));

        if ($firstName === '' || $lastName === '') {
            return false;
        }

        $updateData = [
            'first_name' => $firstName,
            'last_name' => $lastName,
        ];

        if ($this->hasStudentsColumn('mid_name')) {
            $updateData['mid_name'] = $midName;
        }
        if ($this->hasStudentsColumn('gender')) {
            $updateData['gender'] = $gender;
        }
        if ($this->hasStudentsColumn('status') && $status !== '') {
            $updateData['status'] = $status;
        }
        if ($this->hasStudentsColumn('student_no')) {
            $updateData['student_no'] = $studentNo;
        }

        try {
            return (bool) $this->db->table('students_tbl')
                ->where('student_id', $studentId)
                ->update($updateData);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function deleteStudentForSchedule(int $teacherId, int $scheduleId, int $studentId): bool
    {
        if (! $this->db->tableExists('students_tbl') || $studentId <= 0) {
            return false;
        }

        $class = $this->getClassDetailsBySchedule($teacherId, $scheduleId);
        if (! $class) {
            return false;
        }

        $sectionId = (int) ($class['section_id'] ?? 0);
        if ($sectionId <= 0 || ! $this->studentBelongsToSection($studentId, $sectionId)) {
            return false;
        }

        try {
            $this->db->transStart();
            $this->db->table('enrollment_tbl')->where('student_id', $studentId)->delete();
            $this->db->table('students_tbl')->where('student_id', $studentId)->delete();
            $this->db->transComplete();

            return $this->db->transStatus();
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function studentBelongsToSection(int $studentId, int $sectionId): bool
    {
        try {
            $row = $this->db->table('enrollment_tbl')
                ->select('section_id')
                ->where('student_id', $studentId)
                ->orderBy('enrollment_id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            return (int) ($row['section_id'] ?? 0) === $sectionId;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function hasStudentsColumn(string $column): bool
    {
        try {
            $fields = $this->db->getFieldNames('students_tbl');
        } catch (\Throwable $e) {
            return false;
        }

        return in_array($column, $fields, true);
    }
}