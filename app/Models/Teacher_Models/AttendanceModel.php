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
        'time_in',
        'remarks',
    ];

    public function getPageData(int $teacherId, array $filters = []): array
    {
        $selectedScheduleId = (int) ($filters['schedule_id'] ?? 0);
        $selectedMonth = (string) ($filters['month'] ?? date('Y-m'));
        $attendanceTab = (string) ($filters['attendance_tab'] ?? 'take');
        $today = date('Y-m-d');

        $classList = $this->getClassList($teacherId);
        $selectedClass = null;
        $grid = [
            'dates' => [],
            'students' => [],
            'matrix' => [],
            'stats' => [],
        ];
        $submissionStatus = [
            'key' => 'draft',
            'label' => 'Draft',
            'badge' => 'bg-warning text-dark',
            'can_edit' => true,
        ];
        $availableMonths = [date('Y-m')];

        if ($selectedScheduleId > 0) {
            $selectedClass = $this->getClassDetailsBySchedule($teacherId, $selectedScheduleId);
            if ($selectedClass) {
                $grid = $this->getMonthlyGrid($teacherId, $selectedScheduleId, $selectedMonth);
                $submissionStatus = $this->getSubmissionStatusMeta($teacherId, $selectedScheduleId, $today);
                $availableMonths = $this->getAvailableMonths($selectedScheduleId);
            }
        }

        return [
            'classList' => $classList,
            'selectedScheduleId' => $selectedScheduleId,
            'selectedMonth' => $selectedMonth,
            'today' => $today,
            'schoolYear' => $this->resolveCurrentSchoolYear(),
            'selectedClass' => $selectedClass,
            'attendanceTab' => $attendanceTab,
            'availableMonths' => $availableMonths,
            'grid' => $grid,
            'submissionStatus' => $submissionStatus,
        ];
    }

    /**
     * Builds a student x date attendance matrix for one class/month, scoped
     * to the days the class actually meets (schedule_tbl.day_pattern: MWF or
     * TTH) and capped at today -- future dates never appear since they can't
     * have attendance yet.
     */
    public function getMonthlyGrid(int $teacherId, int $scheduleId, string $month): array
    {
        $empty = ['dates' => [], 'students' => [], 'matrix' => [], 'stats' => []];

        $class = $this->getClassDetailsBySchedule($teacherId, $scheduleId);
        if (! $class) {
            return $empty;
        }

        $sectionId = (int) ($class['section_id'] ?? 0);
        if ($sectionId <= 0) {
            return $empty;
        }

        if (! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        $students = $this->getStudentsBySection($sectionId, false);

        $weekdays = match ((string) ($class['day_pattern'] ?? '')) {
            'MWF' => [1, 3, 5],
            'TTH' => [2, 4],
            default => [1, 2, 3, 4, 5],
        };

        $today = date('Y-m-d');
        $daysInMonth = (int) date('t', strtotime($month . '-01'));
        $dates = [];
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dateStr = $month . '-' . str_pad((string) $day, 2, '0', STR_PAD_LEFT);
            if ($dateStr > $today) {
                continue;
            }
            if (in_array((int) date('N', strtotime($dateStr)), $weekdays, true)) {
                $dates[] = $dateStr;
            }
        }

        $matrix = [];
        $stats = [];
        foreach ($students as $student) {
            $studentId = (int) ($student['student_id'] ?? 0);
            $matrix[$studentId] = [];
            $stats[$studentId] = ['present' => 0, 'absent' => 0, 'late' => 0, 'excused' => 0, 'marked' => 0, 'rate' => 0.0];
        }

        if (! empty($dates) && ! empty($matrix) && $this->db->tableExists('attendance_tbl')) {
            try {
                $rows = $this->db->table('attendance_tbl')
                    ->select('student_id, attendance_date, status')
                    ->where('schedule_id', $scheduleId)
                    ->whereIn('attendance_date', $dates)
                    ->get()
                    ->getResultArray();

                foreach ($rows as $row) {
                    $studentId = (int) ($row['student_id'] ?? 0);
                    if (! isset($matrix[$studentId])) {
                        continue;
                    }

                    $date = (string) ($row['attendance_date'] ?? '');
                    $status = trim((string) ($row['status'] ?? ''));
                    $matrix[$studentId][$date] = $status;

                    $key = strtolower($status);
                    if (isset($stats[$studentId][$key])) {
                        $stats[$studentId][$key]++;
                        $stats[$studentId]['marked']++;
                    }
                }
            } catch (\Throwable $e) {
                // leave matrix/stats at defaults
            }
        }

        foreach ($stats as $studentId => $row) {
            $marked = (int) $row['marked'];
            $attended = $row['present'] + $row['late'] + $row['excused'];
            $stats[$studentId]['rate'] = $marked > 0 ? round($attended / $marked * 100, 1) : 0.0;
        }

        return [
            'dates' => $dates,
            'students' => $students,
            'matrix' => $matrix,
            'stats' => $stats,
        ];
    }

    /**
     * Scans every one of the teacher's assigned classes for real attendance
     * concerns this month: 3+ consecutive absences, attendance under 75%,
     * frequent lateness, or perfect attendance. One alert per (student,
     * schedule) -- the most severe condition wins so a student isn't shown
     * twice for the same class -- since attendance is tracked per subject
     * schedule, not per student alone.
     */
    public function getAlertsPageData(int $teacherId, array $filters = []): array
    {
        $statusFilter = (string) ($filters['status'] ?? 'all');
        $priorityFilter = (string) ($filters['priority'] ?? 'all');
        $month = date('Y-m');

        $classList = $this->getClassList($teacherId);
        $alerts = [];

        foreach ($classList as $class) {
            $scheduleId = (int) ($class['schedule_id'] ?? 0);
            if ($scheduleId <= 0) {
                continue;
            }

            $grid = $this->getMonthlyGrid($teacherId, $scheduleId, $month);
            $datesDesc = array_reverse($grid['dates']);
            $sectionLabel = trim((string) (($class['grade_name'] ?? '') . ' - ' . ($class['section_name'] ?? '')), ' -');
            $subjectLabel = (string) ($class['subject_name'] ?? '');

            foreach ($grid['students'] as $student) {
                $studentId = (int) ($student['student_id'] ?? 0);
                $name = trim((string) (($student['last_name'] ?? '') . ', ' . ($student['first_name'] ?? '')), ', ') ?: 'Unknown';
                $stats = $grid['stats'][$studentId] ?? ['present' => 0, 'absent' => 0, 'late' => 0, 'excused' => 0, 'marked' => 0, 'rate' => 0.0];
                $matrix = $grid['matrix'][$studentId] ?? [];

                $streak = 0;
                foreach ($datesDesc as $date) {
                    if (($matrix[$date] ?? '') === 'Absent') {
                        $streak++;
                    } else {
                        break;
                    }
                }

                $rate = (float) $stats['rate'];
                $marked = (int) $stats['marked'];
                $lateCount = (int) $stats['late'];

                $alert = null;
                if ($streak >= 3) {
                    $alert = [
                        'priority' => 'high',
                        'type' => 'consecutive_absence',
                        'icon' => 'red',
                        'message' => 'Absent for ' . $streak . ' consecutive days.',
                        'metric' => null,
                        'value' => $streak,
                        'actions' => ['view_student', 'notify_parent'],
                    ];
                } elseif ($marked >= 4 && $rate < 75) {
                    $alert = [
                        'priority' => 'high',
                        'type' => 'low_attendance',
                        'icon' => 'red',
                        'message' => 'Attendance below 75%.',
                        'metric' => $rate,
                        'value' => $rate,
                        'actions' => ['generate_warning'],
                    ];
                } elseif ($lateCount >= 3) {
                    $alert = [
                        'priority' => 'medium',
                        'type' => 'frequent_late',
                        'icon' => 'yellow',
                        'message' => 'Late ' . $lateCount . ' times this month.',
                        'metric' => null,
                        'value' => $lateCount,
                        'actions' => ['view_details'],
                    ];
                } elseif ($marked >= 3 && $rate >= 100) {
                    $alert = [
                        'priority' => 'positive',
                        'type' => 'perfect',
                        'icon' => 'white',
                        'message' => 'Perfect Attendance',
                        'metric' => null,
                        'value' => null,
                        'actions' => [],
                    ];
                }

                if ($alert === null) {
                    continue;
                }

                $alerts[] = array_merge($alert, [
                    'student_id' => $studentId,
                    'schedule_id' => $scheduleId,
                    'name' => $name,
                    'subject' => $subjectLabel,
                    'section' => $sectionLabel,
                ]);
            }
        }

        if ($statusFilter === 'concern') {
            $alerts = array_values(array_filter($alerts, static fn (array $a) => $a['priority'] !== 'positive'));
        } elseif ($statusFilter === 'positive') {
            $alerts = array_values(array_filter($alerts, static fn (array $a) => $a['priority'] === 'positive'));
        }

        if ($priorityFilter !== 'all') {
            $alerts = array_values(array_filter($alerts, static fn (array $a) => $a['priority'] === $priorityFilter));
        }

        $order = ['high' => 0, 'medium' => 1, 'positive' => 2];
        usort($alerts, static fn (array $a, array $b) => $order[$a['priority']] <=> $order[$b['priority']]);

        return [
            'classList' => $classList,
            'alerts' => $alerts,
            'statusFilter' => $statusFilter,
            'priorityFilter' => $priorityFilter,
            'recentActions' => $this->getRecentAlertActions($teacherId),
        ];
    }

    /**
     * Records a teacher's Notify Parent / Generate Warning click as a real,
     * visible audit entry -- this app has no parent-facing messaging system,
     * so this stops short of actually delivering anything, but it's a true
     * log rather than a no-op button.
     */
    public function logAlertAction(int $teacherId, int $studentId, int $scheduleId, string $alertType, string $action, string $message): bool
    {
        if (! in_array($action, ['notify_parent', 'generate_warning'], true)) {
            return false;
        }

        try {
            $this->db->table('teacher_attendance_alert_log_tbl')->insert([
                'teacher_id' => $teacherId,
                'student_id' => $studentId,
                'schedule_id' => $scheduleId,
                'alert_type' => $alertType,
                'action' => $action,
                'message' => $message,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function getRecentAlertActions(int $teacherId, int $limit = 8): array
    {
        if (! $this->db->tableExists('teacher_attendance_alert_log_tbl')) {
            return [];
        }

        try {
            $rows = $this->db->table('teacher_attendance_alert_log_tbl al')
                ->select('al.action, al.message, al.created_at, s.first_name, s.last_name')
                ->join('students_tbl s', 's.student_id = al.student_id', 'left')
                ->where('al.teacher_id', $teacherId)
                ->orderBy('al.log_id', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }

        return array_map(static function (array $row) {
            return [
                'action' => (string) $row['action'],
                'message' => (string) $row['message'],
                'created_at' => (string) $row['created_at'],
                'name' => trim((string) (($row['last_name'] ?? '') . ', ' . ($row['first_name'] ?? '')), ', ') ?: 'Unknown',
            ];
        }, $rows);
    }

    /**
     * Builds the filter options + report rows for the "Attendance Reports"
     * generator. Report shape depends on $filters['report_type']:
     *  - 'daily'   -> one row per student, single day's status
     *  - 'student' -> one row per date, one student's status log
     *  - anything else (weekly/monthly/term) -> one row per student,
     *    aggregated Present/Absent/Late/Excused/Rate across the date range
     */
    public function getReportPageData(int $teacherId, array $filters = []): array
    {
        $selectedScheduleId = (int) ($filters['schedule_id'] ?? 0);
        $reportType = (string) ($filters['report_type'] ?? 'monthly');
        if (! in_array($reportType, ['daily', 'weekly', 'monthly', 'term', 'student'], true)) {
            $reportType = 'monthly';
        }

        $dateFrom = (string) ($filters['date_from'] ?? date('Y-m-01'));
        $dateTo = (string) ($filters['date_to'] ?? date('Y-m-t'));
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
            $dateFrom = date('Y-m-01');
        }
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
            $dateTo = date('Y-m-t');
        }
        if ($reportType === 'daily') {
            $dateTo = $dateFrom;
        }
        if ($dateTo < $dateFrom) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
        }

        $studentId = (int) ($filters['student_id'] ?? 0);

        $classList = $this->getClassList($teacherId);
        if ($selectedScheduleId <= 0 && ! empty($classList)) {
            $selectedScheduleId = (int) ($classList[0]['schedule_id'] ?? 0);
        }

        $selectedClass = null;
        $students = [];
        $rows = [];

        if ($selectedScheduleId > 0) {
            $selectedClass = $this->getClassDetailsBySchedule($teacherId, $selectedScheduleId);
            if ($selectedClass) {
                $sectionId = (int) ($selectedClass['section_id'] ?? 0);
                $students = $sectionId > 0 ? $this->getStudentsBySection($sectionId, false) : [];

                if ($studentId <= 0 && ! empty($students)) {
                    $studentId = (int) ($students[0]['student_id'] ?? 0);
                }

                $records = [];
                if ($this->db->tableExists('attendance_tbl')) {
                    try {
                        $records = $this->db->table('attendance_tbl')
                            ->select('student_id, attendance_date, status')
                            ->where('schedule_id', $selectedScheduleId)
                            ->where('attendance_date >=', $dateFrom)
                            ->where('attendance_date <=', $dateTo)
                            ->orderBy('attendance_date', 'ASC')
                            ->get()
                            ->getResultArray();
                    } catch (\Throwable $e) {
                        $records = [];
                    }
                }

                if ($reportType === 'daily') {
                    $statusByStudent = [];
                    foreach ($records as $record) {
                        $statusByStudent[(int) $record['student_id']] = (string) $record['status'];
                    }

                    foreach ($students as $student) {
                        $sid = (int) ($student['student_id'] ?? 0);
                        $rows[] = [
                            'name' => trim((string) (($student['last_name'] ?? '') . ', ' . ($student['first_name'] ?? '')), ', ') ?: 'Unknown',
                            'status' => $statusByStudent[$sid] ?? '',
                        ];
                    }
                } elseif ($reportType === 'student') {
                    foreach ($records as $record) {
                        if ((int) $record['student_id'] !== $studentId) {
                            continue;
                        }
                        $rows[] = [
                            'date' => (string) $record['attendance_date'],
                            'status' => (string) $record['status'],
                        ];
                    }
                } else {
                    $counts = [];
                    foreach ($students as $student) {
                        $sid = (int) ($student['student_id'] ?? 0);
                        $counts[$sid] = ['present' => 0, 'absent' => 0, 'late' => 0, 'excused' => 0, 'marked' => 0];
                    }
                    foreach ($records as $record) {
                        $sid = (int) $record['student_id'];
                        if (! isset($counts[$sid])) {
                            continue;
                        }
                        $key = strtolower((string) $record['status']);
                        if (isset($counts[$sid][$key])) {
                            $counts[$sid][$key]++;
                            $counts[$sid]['marked']++;
                        }
                    }

                    foreach ($students as $student) {
                        $sid = (int) ($student['student_id'] ?? 0);
                        $c = $counts[$sid];
                        $attended = $c['present'] + $c['late'] + $c['excused'];
                        $rows[] = [
                            'name' => trim((string) (($student['last_name'] ?? '') . ', ' . ($student['first_name'] ?? '')), ', ') ?: 'Unknown',
                            'present' => $c['present'],
                            'absent' => $c['absent'],
                            'late' => $c['late'],
                            'excused' => $c['excused'],
                            'rate' => $c['marked'] > 0 ? round($attended / $c['marked'] * 100, 1) : 0.0,
                        ];
                    }
                }
            }
        }

        return [
            'classList' => $classList,
            'selectedScheduleId' => $selectedScheduleId,
            'selectedClass' => $selectedClass,
            'schoolYear' => $this->resolveCurrentSchoolYear(),
            'reportType' => $reportType,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'students' => $students,
            'studentId' => $studentId,
            'rows' => $rows,
        ];
    }

    /**
     * Builds the stat cards, per-student table, top-attendance list, and
     * weekly trend for the "Attendance Summary" view. Reuses getMonthlyGrid()
     * rather than re-querying, so the numbers here always agree with the
     * ledger and the daily grid.
     */
    public function getSummaryPageData(int $teacherId, array $filters = []): array
    {
        $selectedScheduleId = (int) ($filters['schedule_id'] ?? 0);
        $selectedMonth = (string) ($filters['month'] ?? date('Y-m'));
        $today = date('Y-m-d');

        $classList = $this->getClassList($teacherId);
        if ($selectedScheduleId <= 0 && ! empty($classList)) {
            $selectedScheduleId = (int) ($classList[0]['schedule_id'] ?? 0);
        }

        $selectedClass = null;
        $todayStats = ['total' => 0, 'present' => 0, 'absent' => 0, 'late' => 0, 'rate' => 0.0];
        $studentSummary = [];
        $topAttendance = [];
        $weeklyTrend = [];

        if ($selectedScheduleId > 0) {
            $selectedClass = $this->getClassDetailsBySchedule($teacherId, $selectedScheduleId);
            if ($selectedClass) {
                $grid = $this->getMonthlyGrid($teacherId, $selectedScheduleId, $selectedMonth);
                $students = $grid['students'];
                $stats = $grid['stats'];
                $matrix = $grid['matrix'];
                $dates = $grid['dates'];

                $presentToday = 0;
                $absentToday = 0;
                $lateToday = 0;
                $excusedToday = 0;
                $markedToday = 0;

                foreach ($students as $student) {
                    $studentId = (int) ($student['student_id'] ?? 0);
                    $name = trim((string) (($student['last_name'] ?? '') . ', ' . ($student['first_name'] ?? '')), ', ');
                    $s = $stats[$studentId] ?? ['present' => 0, 'absent' => 0, 'late' => 0, 'excused' => 0, 'marked' => 0, 'rate' => 0.0];

                    $studentSummary[] = [
                        'student_id' => $studentId,
                        'name' => $name !== '' ? $name : 'Unknown',
                        'present' => (int) $s['present'],
                        'absent' => (int) $s['absent'],
                        'late' => (int) $s['late'],
                        'rate' => (float) $s['rate'],
                    ];

                    switch ((string) ($matrix[$studentId][$today] ?? '')) {
                        case 'Present': $presentToday++; $markedToday++; break;
                        case 'Absent': $absentToday++; $markedToday++; break;
                        case 'Late': $lateToday++; $markedToday++; break;
                        case 'Excused': $excusedToday++; $markedToday++; break;
                    }
                }

                $todayStats = [
                    'total' => count($students),
                    'present' => $presentToday,
                    'absent' => $absentToday,
                    'late' => $lateToday,
                    'rate' => $markedToday > 0 ? round(($presentToday + $lateToday + $excusedToday) / $markedToday * 100, 1) : 0.0,
                ];

                $topAttendance = $studentSummary;
                usort($topAttendance, static fn (array $a, array $b) => $b['rate'] <=> $a['rate']);
                $topAttendance = array_slice($topAttendance, 0, 3);

                $buckets = [1 => [], 2 => [], 3 => [], 4 => []];
                foreach ($dates as $date) {
                    $day = (int) substr($date, -2);
                    $bucket = (int) min(4, intdiv($day - 1, 7) + 1);
                    $buckets[$bucket][] = $date;
                }

                foreach ($buckets as $week => $bucketDates) {
                    if (empty($bucketDates)) {
                        continue;
                    }

                    $attended = 0;
                    $marked = 0;
                    foreach ($students as $student) {
                        $studentId = (int) ($student['student_id'] ?? 0);
                        foreach ($bucketDates as $date) {
                            $status = (string) ($matrix[$studentId][$date] ?? '');
                            if ($status === '') {
                                continue;
                            }
                            $marked++;
                            if (in_array($status, ['Present', 'Late', 'Excused'], true)) {
                                $attended++;
                            }
                        }
                    }

                    $weeklyTrend[] = [
                        'week' => $week,
                        'rate' => $marked > 0 ? round($attended / $marked * 100, 1) : 0.0,
                    ];
                }
            }
        }

        return [
            'classList' => $classList,
            'selectedScheduleId' => $selectedScheduleId,
            'selectedMonth' => $selectedMonth,
            'schoolYear' => $this->resolveCurrentSchoolYear(),
            'selectedClass' => $selectedClass,
            'todayStats' => $todayStats,
            'studentSummary' => $studentSummary,
            'topAttendance' => $topAttendance,
            'weeklyTrend' => $weeklyTrend,
        ];
    }

    /**
     * Builds the full-month attendance ledger for the "Attendance Sheet" view:
     * every day the class meets this month (capped at today), plus a
     * per-date lock map so past days already Submitted/Approved render
     * read-only while everything else stays editable via double-click.
     */
    public function getSheetPageData(int $teacherId, array $filters = []): array
    {
        $selectedScheduleId = (int) ($filters['schedule_id'] ?? 0);
        $selectedMonth = (string) ($filters['month'] ?? date('Y-m'));

        $classList = $this->getClassList($teacherId);

        if ($selectedScheduleId <= 0 && ! empty($classList)) {
            $selectedScheduleId = (int) ($classList[0]['schedule_id'] ?? 0);
        }

        $selectedClass = null;
        $availableMonths = [date('Y-m')];
        $sheet = ['dates' => [], 'students' => [], 'matrix' => [], 'stats' => [], 'locked' => []];

        if ($selectedScheduleId > 0) {
            $selectedClass = $this->getClassDetailsBySchedule($teacherId, $selectedScheduleId);
            if ($selectedClass) {
                $sheet = $this->getSheetGrid($teacherId, $selectedScheduleId, $selectedMonth);
                $availableMonths = $this->getAvailableMonths($selectedScheduleId);
            }
        }

        return [
            'classList' => $classList,
            'selectedScheduleId' => $selectedScheduleId,
            'selectedMonth' => $selectedMonth,
            'today' => date('Y-m-d'),
            'schoolYear' => $this->resolveCurrentSchoolYear(),
            'selectedClass' => $selectedClass,
            'availableMonths' => $availableMonths,
            'sheet' => $sheet,
        ];
    }

    /**
     * Same student x date matrix as getMonthlyGrid(), but also reports which
     * dates are locked (Submitted/Approved) so the ledger can allow editing
     * any unlocked day -- not just today -- while still respecting the
     * teacher's submission workflow.
     */
    public function getSheetGrid(int $teacherId, int $scheduleId, string $month): array
    {
        $grid = $this->getMonthlyGrid($teacherId, $scheduleId, $month);

        $locked = [];
        foreach ($grid['dates'] as $date) {
            $meta = $this->getSubmissionStatusMeta($teacherId, $scheduleId, $date);
            $locked[$date] = ! ($meta['can_edit'] ?? true);
        }
        $grid['locked'] = $locked;

        return $grid;
    }

    /**
     * Saves one ledger cell for any non-future date (unlike saveCellStatus(),
     * which only ever allows today) -- used by the Attendance Sheet's
     * double-click-to-edit + Save Changes flow. Still blocked on locked
     * (Submitted/Approved) dates.
     *
     * @return array{ok: bool, error?: string, status?: string}
     */
    public function saveLedgerCellStatus(int $teacherId, int $scheduleId, int $studentId, string $date, string $status): array
    {
        if ($studentId <= 0 || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return ['ok' => false, 'error' => 'Invalid request.'];
        }

        if ($date > date('Y-m-d')) {
            return ['ok' => false, 'error' => 'Cannot record attendance for a future date.'];
        }

        if (! in_array($status, ['Present', 'Absent', 'Late', 'Excused'], true)) {
            return ['ok' => false, 'error' => 'Invalid status.'];
        }

        $class = $this->getClassDetailsBySchedule($teacherId, $scheduleId);
        if (! $class) {
            return ['ok' => false, 'error' => 'Class not found for this teacher.'];
        }

        $meta = $this->getSubmissionStatusMeta($teacherId, $scheduleId, $date);
        if (! ($meta['can_edit'] ?? true)) {
            return ['ok' => false, 'error' => 'This date is locked and can no longer be edited.'];
        }

        if (! $this->db->tableExists('attendance_tbl')) {
            return ['ok' => false, 'error' => 'Attendance table is missing.'];
        }

        try {
            $existing = $this->db->table('attendance_tbl')
                ->select('attendance_id')
                ->where('student_id', $studentId)
                ->where('schedule_id', $scheduleId)
                ->where('attendance_date', $date)
                ->get()
                ->getRowArray();

            $payload = [
                'student_id' => $studentId,
                'schedule_id' => $scheduleId,
                'attendance_date' => $date,
                'status' => $status,
            ];

            if ($existing) {
                $this->db->table('attendance_tbl')
                    ->where('attendance_id', (int) $existing['attendance_id'])
                    ->update($payload);
            } else {
                $this->db->table('attendance_tbl')->insert($payload);
            }
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => 'Unable to save attendance.'];
        }

        return ['ok' => true, 'status' => $status];
    }

    /**
     * Month tabs are driven by real data (months this schedule actually has
     * attendance in) rather than assuming a school-year calendar this app
     * doesn't track anywhere -- always includes the current month even if
     * it has no records yet, so there's somewhere to start taking attendance.
     */
    public function getAvailableMonths(int $scheduleId): array
    {
        $months = [date('Y-m')];

        if (! $this->db->tableExists('attendance_tbl')) {
            return $months;
        }

        try {
            $rows = $this->db->table('attendance_tbl')
                ->select("DISTINCT DATE_FORMAT(attendance_date, '%Y-%m') AS ym", false)
                ->where('schedule_id', $scheduleId)
                ->get()
                ->getResultArray();

            foreach ($rows as $row) {
                $ym = (string) ($row['ym'] ?? '');
                if ($ym !== '' && ! in_array($ym, $months, true)) {
                    $months[] = $ym;
                }
            }
        } catch (\Throwable $e) {
            // fall back to just the current month
        }

        sort($months);

        return $months;
    }

    /**
     * Saves one student's status for one date, from a single grid-cell
     * click. Only today's date is ever writable -- past days are the
     * historical record and stay read-only, matching the "you can only
     * take today's attendance" rule the single-day form already enforced.
     *
     * @return array{ok: bool, error?: string, status?: string}
     */
    public function saveCellStatus(int $teacherId, int $scheduleId, int $studentId, string $date, string $status): array
    {
        if ($studentId <= 0 || $date === '') {
            return ['ok' => false, 'error' => 'Invalid request.'];
        }

        if ($date !== date('Y-m-d')) {
            return ['ok' => false, 'error' => "Only today's attendance can be edited."];
        }

        if (! in_array($status, ['Present', 'Absent', 'Late', 'Excused'], true)) {
            return ['ok' => false, 'error' => 'Invalid status.'];
        }

        $class = $this->getClassDetailsBySchedule($teacherId, $scheduleId);
        if (! $class) {
            return ['ok' => false, 'error' => 'Class not found for this teacher.'];
        }

        $meta = $this->getSubmissionStatusMeta($teacherId, $scheduleId, $date);
        if (! ($meta['can_edit'] ?? true)) {
            return ['ok' => false, 'error' => 'Attendance is locked for today.'];
        }

        if (! $this->db->tableExists('attendance_tbl')) {
            return ['ok' => false, 'error' => 'Attendance table is missing.'];
        }

        try {
            $existing = $this->db->table('attendance_tbl')
                ->select('attendance_id')
                ->where('student_id', $studentId)
                ->where('schedule_id', $scheduleId)
                ->where('attendance_date', $date)
                ->get()
                ->getRowArray();

            $payload = [
                'student_id' => $studentId,
                'schedule_id' => $scheduleId,
                'attendance_date' => $date,
                'status' => $status,
            ];

            if ($existing) {
                $this->db->table('attendance_tbl')
                    ->where('attendance_id', (int) $existing['attendance_id'])
                    ->update($payload);
            } else {
                $this->db->table('attendance_tbl')->insert($payload);
            }
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => 'Unable to save attendance.'];
        }

        return ['ok' => true, 'status' => $status];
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
}
