<?php

namespace App\Models\Admin_Models;

use App\Models\AcademicCalendarModel;
use App\Models\Teacher_Models\AttendanceModel;
use CodeIgniter\Model;

/**
 * Admin-wide alert feed, built only from categories that have real,
 * currently-populated data in this app (see the audit that preceded this
 * file: enrollment "pending approval", billing "awaiting verification",
 * parent self-registration, and system/backup health have no underlying
 * workflow anywhere in the codebase, so they are intentionally omitted
 * rather than faked).
 */
class AdminNotificationsModel extends Model
{
    protected $DBGroup = 'default';

    public function getAlerts(): array
    {
        return array_merge(
            $this->getAttendanceAlerts(),
            $this->getGradeAlerts(),
            $this->getBookReservationAlerts(),
            $this->getBillingAlerts(),
            $this->getTeacherAlerts(),
            $this->getAcademicCalendarAlerts()
        );
    }

    /**
     * One combined, time-ordered feed for the consolidated Notifications
     * page: real announcements first (by posted_date), then every alert
     * category, sorted so High priority surfaces first within alerts.
     */
    public function getUnifiedFeed(): array
    {
        $announcementModel = new AnnouncementModel();
        $items = [];

        foreach ($announcementModel->getAudienceNotifications('Administrators', 20) as $a) {
            $postedDate = (string) ($a['posted_date'] ?? '');
            $timestamp = strtotime($postedDate) ?: time();

            $items[] = [
                'category' => 'announcement',
                'priority' => null,
                'icon' => 'announcement',
                'title' => (string) ($a['title'] ?? 'Announcement'),
                'message' => (string) ($a['message'] ?? ''),
                'time_label' => date('M j, Y', $timestamp),
                'sort_time' => $timestamp,
                'action_label' => null,
                'action_url' => null,
            ];
        }

        $priorityRank = ['high' => 0, 'medium' => 1, 'low' => 2];
        $now = time();

        foreach ($this->getAlerts() as $alert) {
            $items[] = array_merge($alert, [
                'category' => 'alert',
                'time_label' => 'Today',
                'sort_time' => $now - ($priorityRank[$alert['priority']] ?? 1),
            ]);
        }

        usort($items, static fn (array $a, array $b) => $b['sort_time'] <=> $a['sort_time']);

        return $items;
    }

    /**
     * Admin-wide attendance alerts: reuses the exact per-teacher alert
     * computation already built and verified for the Teacher Attendance
     * Alerts page, just looped across every teacher with an active
     * schedule instead of scoped to one teacher's own classes -- so the
     * two features can never disagree.
     */
    public function getAttendanceAlerts(): array
    {
        $alerts = [];
        $today = date('Y-m-d');
        $attendanceModel = new AttendanceModel();

        $teacherIds = $this->db->table('schedule_tbl')
            ->distinct()
            ->select('teacher_id')
            ->where('status', 'Active')
            ->get()
            ->getResultArray();

        $notSubmittedCount = 0;
        $consecutiveAbsenceCount = 0;

        foreach ($teacherIds as $row) {
            $teacherId = (int) ($row['teacher_id'] ?? 0);
            if ($teacherId <= 0) {
                continue;
            }

            foreach ($attendanceModel->getClassList($teacherId) as $class) {
                $scheduleId = (int) ($class['schedule_id'] ?? 0);
                if ($scheduleId <= 0) {
                    continue;
                }

                $taken = (int) $this->db->table('attendance_tbl')
                    ->where('schedule_id', $scheduleId)
                    ->where('attendance_date', $today)
                    ->countAllResults();

                if ($taken === 0) {
                    $notSubmittedCount++;
                }
            }

            $teacherAlerts = $attendanceModel->getAlertsPageData($teacherId, ['status' => 'concern', 'priority' => 'high'])['alerts'] ?? [];
            foreach ($teacherAlerts as $alert) {
                if (($alert['type'] ?? '') === 'consecutive_absence') {
                    $consecutiveAbsenceCount++;
                }
            }
        }

        if ($notSubmittedCount > 0) {
            $alerts[] = [
                'priority' => 'medium',
                'icon' => 'orange',
                'title' => 'Attendance Alert',
                'message' => $notSubmittedCount . ' class' . ($notSubmittedCount === 1 ? '' : 'es') . ' have not had attendance taken today.',
                'action_label' => 'View',
                'action_url' => base_url('admin/attendance-monitoring'),
            ];
        }

        if ($consecutiveAbsenceCount > 0) {
            $alerts[] = [
                'priority' => 'high',
                'icon' => 'red',
                'title' => 'Attendance Alert',
                'message' => $consecutiveAbsenceCount . ' student' . ($consecutiveAbsenceCount === 1 ? '' : 's') . ' have 3+ consecutive absences.',
                'action_label' => 'View Students',
                'action_url' => base_url('admin/attendance-monitoring'),
            ];
        }

        return $alerts;
    }

    /**
     * Schedules where the teacher has entered grades but the latest
     * submission for that schedule is still Draft (or missing) -- there is
     * no stored "current quarter" concept in this schema to filter by, so
     * this looks at the most recent submission record per schedule rather
     * than assuming which quarter is "current".
     */
    public function getGradeAlerts(): array
    {
        if (! $this->db->tableExists('teacher_grade_submission_tbl')) {
            return [];
        }

        $schedules = $this->db->table('schedule_tbl sch')
            ->select('sch.schedule_id, sch.teacher_id, sch.subject_id, t.first_name, t.last_name')
            ->join('teachers_tbl t', 't.teacher_id = sch.teacher_id', 'left')
            ->where('sch.status', 'Active')
            ->get()
            ->getResultArray();

        $notSubmittedCount = 0;

        foreach ($schedules as $schedule) {
            $scheduleId = (int) ($schedule['schedule_id'] ?? 0);
            $teacherId = (int) ($schedule['teacher_id'] ?? 0);
            $subjectId = (int) ($schedule['subject_id'] ?? 0);
            if ($scheduleId <= 0 || $teacherId <= 0) {
                continue;
            }

            $hasGrades = $this->db->table('students_grade_tbl')
                ->where('teacher_id', $teacherId)
                ->where('subject_id', $subjectId)
                ->countAllResults() > 0;

            if (! $hasGrades) {
                continue;
            }

            $latest = $this->db->table('teacher_grade_submission_tbl')
                ->select('status')
                ->where('schedule_id', $scheduleId)
                ->where('teacher_id', $teacherId)
                ->orderBy('submission_id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            $status = strtolower(trim((string) ($latest['status'] ?? 'draft')));
            if ($status !== 'submitted') {
                $notSubmittedCount++;
            }
        }

        if ($notSubmittedCount === 0) {
            return [];
        }

        return [[
            'priority' => 'medium',
            'icon' => 'orange',
            'title' => 'Grade Alert',
            'message' => $notSubmittedCount . ' class' . ($notSubmittedCount === 1 ? ' has' : 'es have') . ' grades entered but not submitted.',
            'action_label' => 'View',
            'action_url' => base_url('admin/view-student-grades'),
        ]];
    }

    public function getBookReservationAlerts(): array
    {
        $alerts = [];

        if ($this->db->tableExists('books_reservation_tbl')) {
            $readyCount = (int) $this->db->table('books_reservation_tbl')
                ->where('status', 'Ready for Pickup')
                ->countAllResults();

            if ($readyCount > 0) {
                $alerts[] = [
                    'priority' => 'low',
                    'icon' => 'blue',
                    'title' => 'Book Reservation Alert',
                    'message' => $readyCount . ' reserved book' . ($readyCount === 1 ? '' : 's') . ' ready for pickup.',
                    'action_label' => 'View',
                    'action_url' => base_url('admin/book-reservation?tab=requests'),
                ];
            }
        }

        if ($this->db->tableExists('books_tbl')) {
            $outOfStock = $this->db->table('books_tbl')
                ->select('book_title')
                ->where('status', 'Active')
                ->where('stock <=', 0)
                ->get()
                ->getResultArray();

            if (! empty($outOfStock)) {
                $titles = implode(', ', array_column($outOfStock, 'book_title'));
                $alerts[] = [
                    'priority' => 'high',
                    'icon' => 'red',
                    'title' => 'Book Reservation Alert',
                    'message' => count($outOfStock) . ' title' . (count($outOfStock) === 1 ? '' : 's') . ' out of stock: ' . $titles,
                    'action_label' => 'Inventory',
                    'action_url' => base_url('admin/book-reservation?tab=inventory'),
                ];
            }
        }

        return $alerts;
    }

    public function getBillingAlerts(): array
    {
        if (! $this->db->tableExists('student_billing_tbl')) {
            return [];
        }

        $billingModel = new PaymentsBillingModel();
        $overdue = $billingModel->getOutstandingBalances();

        if (empty($overdue)) {
            return [];
        }

        return [[
            'priority' => 'high',
            'icon' => 'red',
            'title' => 'Billing Alert',
            'message' => count($overdue) . ' student' . (count($overdue) === 1 ? '' : 's') . ' have overdue balances.',
            'action_label' => 'Review',
            'action_url' => base_url('admin/payments-billing?tab=balances'),
        ]];
    }

    public function getTeacherAlerts(): array
    {
        $alerts = [];
        $academicModel = new AcademicManagementModel();

        $sections = $academicModel->getSections();
        $advisedSectionIds = array_keys($academicModel->getActiveAdviserAssignmentKeys());
        $withoutAdviser = count($sections) - count(array_intersect(array_column($sections, 'section_id'), $advisedSectionIds));

        if ($withoutAdviser > 0) {
            $alerts[] = [
                'priority' => 'medium',
                'icon' => 'orange',
                'title' => 'Teacher Alert',
                'message' => $withoutAdviser . ' section' . ($withoutAdviser === 1 ? '' : 's') . ' without an assigned adviser.',
                'action_label' => 'Assign',
                'action_url' => base_url('admin/academic-management'),
            ];
        }

        $inactiveTeachers = (int) $this->db->table('users_tbl')
            ->where('role', 'Teacher')
            ->where('status', 'Inactive')
            ->countAllResults();

        if ($inactiveTeachers > 0) {
            $alerts[] = [
                'priority' => 'low',
                'icon' => 'blue',
                'title' => 'Teacher Alert',
                'message' => $inactiveTeachers . ' teacher account' . ($inactiveTeachers === 1 ? '' : 's') . ' created but not yet activated.',
                'action_label' => 'Review',
                'action_url' => base_url('admin/teacher-management?tab=list'),
            ];
        }

        return $alerts;
    }

    public function getAcademicCalendarAlerts(): array
    {
        $calendarModel = new AcademicCalendarModel();

        if (! $calendarModel->hasActiveSchoolYear()) {
            return [[
                'priority' => 'high',
                'icon' => 'red',
                'title' => 'Academic Calendar Alert',
                'message' => 'No active School Year — Enrollment, Attendance, and Grades are locked.',
                'action_label' => 'Activate School Year',
                'action_url' => base_url('admin/academic-calendar'),
            ]];
        }

        $alerts = [];
        foreach ($calendarModel->getUpcomingMilestones(3) as $milestone) {
            $days = (int) $milestone['days_until'];
            if ($days > 7) {
                continue;
            }

            $whenLabel = $days === 0 ? 'today' : ($days === 1 ? 'in 1 day' : 'in ' . $days . ' days');

            $alerts[] = [
                'priority' => $days <= 1 ? 'medium' : 'low',
                'icon' => $days <= 1 ? 'orange' : 'blue',
                'title' => 'Academic Calendar Alert',
                'message' => $milestone['label'] . ' ' . $whenLabel . '.',
                'action_label' => 'View',
                'action_url' => base_url('admin/academic-calendar'),
            ];
        }

        return $alerts;
    }
}
