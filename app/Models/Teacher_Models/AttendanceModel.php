<?php

namespace App\Models\Teacher_Models;

class AttendanceModel extends DashboardModel
{
    protected $table = 'attendance_tbl';
    protected $primaryKey = 'attendance_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'student_id',
        'schedule_id',
        'attendance_date',
        'status',
    ];
    public function getPageData(int $teacherId, array $filters = []): array
    {
        $selectedScheduleId = (int) ($filters['schedule_id'] ?? 0);
        $selectedDate = (string) ($filters['date'] ?? date('Y-m-d'));
        $selectedMonth = (string) ($filters['month'] ?? date('Y-m'));
        $attendanceTab = (string) ($filters['attendance_tab'] ?? 'take');

        $classList = $this->getClassList($teacherId);
        $selectedClass = null;
        $attendanceCalendar = [];
        $attendanceRows = [];
        $summary = [
            'total' => 0,
            'present' => 0,
            'absent' => 0,
            'late' => 0,
            'excused' => 0,
            'unmarked' => 0,
        ];
        $submissionStatus = [
            'key' => 'draft',
            'label' => 'Draft',
            'badge' => 'bg-warning text-dark',
            'can_edit' => true,
        ];

        if ($selectedScheduleId > 0) {
            $selectedClass = $this->getClassDetailsBySchedule($teacherId, $selectedScheduleId);
            if ($selectedClass) {
                $attendanceCalendar = $this->getAttendanceCalendarBySchedule($selectedScheduleId, $selectedMonth);
                $attendanceRows = $this->buildAttendanceRows(
                    $teacherId,
                    $selectedScheduleId,
                    (int) ($selectedClass['section_id'] ?? 0),
                    (int) ($selectedClass['subject_id'] ?? 0),
                    $selectedDate
                );
                $summary = $this->buildSummary($attendanceRows);
                $submissionStatus = $this->getSubmissionStatusMeta($teacherId, $selectedScheduleId, $selectedDate);
            }
        }

        return [
            'classList' => $classList,
            'selectedScheduleId' => $selectedScheduleId,
            'selectedDate' => $selectedDate,
            'selectedMonth' => $selectedMonth,
            'attendanceCalendar' => $attendanceCalendar,
            'selectedClass' => $selectedClass,
            'attendanceTab' => $attendanceTab,
            'attendanceRows' => $attendanceRows,
            'attendanceSummary' => $summary,
            'submissionStatus' => $submissionStatus,
        ];
    }

    private function buildAttendanceRows(int $teacherId, int $scheduleId, int $sectionId, int $subjectId, string $date): array
    {
        if ($sectionId <= 0) {
            return [];
        }

        $students = $this->getStudentsBySection($sectionId, false);
        $attendanceMap = [];

        if ($this->db->tableExists('attendance_tbl')) {
            $select = ['student_id', 'status'];
            if ($this->hasTableColumn('attendance_tbl', 'time_in')) {
                $select[] = 'time_in';
            }
            if ($this->hasTableColumn('attendance_tbl', 'remarks')) {
                $select[] = 'remarks';
            }

            $builder = $this->db->table('attendance_tbl')
                ->select(implode(', ', $select))
                ->where('attendance_date', $date);

            if ($this->hasTableColumn('attendance_tbl', 'schedule_id')) {
                $builder->where('schedule_id', $scheduleId);
            }
            if ($this->hasTableColumn('attendance_tbl', 'section_id')) {
                $builder->where('section_id', $sectionId);
            }
            if ($this->hasTableColumn('attendance_tbl', 'subject_id') && $subjectId > 0) {
                $builder->where('subject_id', $subjectId);
            }
            if ($this->hasTableColumn('attendance_tbl', 'teacher_id') && $teacherId > 0) {
                $builder->where('teacher_id', $teacherId);
            }

            $rows = $builder->get()->getResultArray();
            foreach ($rows as $row) {
                $attendanceMap[(int) ($row['student_id'] ?? 0)] = [
                    'status' => trim((string) ($row['status'] ?? '')),
                    'time_in' => trim((string) ($row['time_in'] ?? '')),
                    'remarks' => trim((string) ($row['remarks'] ?? '')),
                ];
            }
        }

        $result = [];
        foreach ($students as $index => $student) {
            $studentId = (int) ($student['student_id'] ?? 0);
            $existing = $attendanceMap[$studentId] ?? ['status' => '', 'time_in' => '', 'remarks' => ''];
            $result[] = [
                'no' => $index + 1,
                'student_id' => $studentId,
                'student_name' => trim((string) (($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))),
                'status' => $existing['status'],
                'time_in' => $existing['time_in'],
                'remarks' => $existing['remarks'],
                'row_class' => $this->statusRowClass($existing['status']),
            ];
        }

        return $result;
    }

    private function buildSummary(array $rows): array
    {
        $summary = [
            'total' => count($rows),
            'present' => 0,
            'absent' => 0,
            'late' => 0,
            'excused' => 0,
            'unmarked' => 0,
        ];

        foreach ($rows as $row) {
            $status = strtolower(trim((string) ($row['status'] ?? '')));
            if ($status === '') {
                $summary['unmarked']++;
            } elseif ($status === 'present') {
                $summary['present']++;
            } elseif ($status === 'absent') {
                $summary['absent']++;
            } elseif ($status === 'late') {
                $summary['late']++;
            } elseif ($status === 'excused') {
                $summary['excused']++;
            }
        }

        return $summary;
    }

    private function getSubmissionStatusMeta(int $teacherId, int $scheduleId, string $date): array
    {
        $status = $this->getCurrentSubmissionStatus($teacherId, $scheduleId, $date);

        return match ($status) {
            'approved' => ['key' => 'approved', 'label' => 'Approved', 'badge' => 'bg-success text-white', 'can_edit' => false],
            'submitted' => ['key' => 'submitted', 'label' => 'Submitted', 'badge' => 'bg-primary text-white', 'can_edit' => false],
            'rejected' => ['key' => 'rejected', 'label' => 'Rejected', 'badge' => 'bg-danger text-white', 'can_edit' => true],
            default => ['key' => 'draft', 'label' => 'Draft', 'badge' => 'bg-warning text-dark', 'can_edit' => true],
        };
    }

    private function getCurrentSubmissionStatus(int $teacherId, int $scheduleId, string $date): string
    {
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
            if (in_array($historyStatus, ['approved', 'submitted', 'rejected', 'draft', 'ongoing'], true)) {
                return $historyStatus;
            }
        }

        if (! $this->db->tableExists('teacher_attendance_submission_tbl')) {
            return 'draft';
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

        $raw = strtolower(trim((string) ($row['status'] ?? 'draft')));
        return $raw === 'submitted' ? 'submitted' : 'draft';
    }

    private function statusRowClass(string $status): string
    {
        return match (strtolower(trim($status))) {
            'present' => 'row-present',
            'absent' => 'row-absent',
            'late' => 'row-late',
            'excused' => 'row-excused',
            default => 'row-unmarked',
        };
    }

    private function hasTableColumn(string $table, string $column): bool
    {
        if (! $this->db->tableExists($table)) {
            return false;
        }

        try {
            $fields = $this->db->getFieldData($table);
            foreach ($fields as $field) {
                if (strtolower((string) ($field->name ?? '')) === strtolower($column)) {
                    return true;
                }
            }
        } catch (\Throwable $e) {
            return false;
        }

        return false;
    }
}