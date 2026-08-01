<?php

namespace App\Models\Teacher_Models;

class NotificationsModel extends DashboardModel
{
    protected $table = 'announcement_tbl';
    protected $primaryKey = 'announcement_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'title',
        'message',
        'audience',
        'status',
        'attachment_path',
        'attachment_name',
        'posted_by',
        'posted_date',
    ];
    public function getPageData(int $teacherId, string $notificationTab = 'all'): array
    {
        return [
            'notifications' => $this->getNotifications($teacherId),
            'announcements' => $this->getAnnouncementsForTeacher($teacherId),
            'notificationTab' => $notificationTab,
        ];
    }

    /**
     * One combined, time-sorted feed for the single-page Notifications view:
     * real announcements (real posted_date), live system alerts (grade
     * submission / attendance not yet taken today), and student attendance
     * concerns (reusing AttendanceModel's already-computed alerts so the
     * two pages never disagree). System-generated items have no stored
     * event time -- they're evaluated fresh on every load -- so they're
     * labeled "Today" rather than a fabricated "X minutes ago".
     */
    public function getUnifiedFeed(int $teacherId): array
    {
        $items = [];

        foreach ($this->getAnnouncementsForTeacher($teacherId, 20) as $a) {
            $postedDate = (string) ($a['posted_date'] ?? '');
            $timestamp = strtotime($postedDate) ?: time();

            $items[] = [
                'category' => 'announcement',
                'priority' => null,
                'icon' => 'announcement',
                'title' => (string) ($a['title'] ?? 'Announcement'),
                'message' => (string) ($a['message'] ?? ''),
                'time_label' => $this->relativeDayLabel($timestamp),
                'sort_time' => $timestamp,
                'action_label' => null,
                'action_url' => null,
            ];
        }

        foreach ($this->getSystemAlertItems($teacherId) as $item) {
            $items[] = $item;
        }

        $attendanceModel = new AttendanceModel();
        $studentAlerts = $attendanceModel->getAlertsPageData($teacherId, ['status' => 'concern'])['alerts'] ?? [];

        foreach ($studentAlerts as $alert) {
            $name = (string) ($alert['name'] ?? 'A student');
            $value = $alert['value'] ?? null;

            $sentence = match ((string) ($alert['type'] ?? '')) {
                'consecutive_absence' => $name . ' has been absent for ' . (int) $value . ' consecutive days.',
                'low_attendance' => $name . "'s attendance is at " . number_format((float) $value, 0) . '%, below the 75% threshold.',
                'frequent_late' => $name . ' has been late ' . (int) $value . ' times this month.',
                default => $name . ': ' . (string) ($alert['message'] ?? ''),
            };

            $items[] = [
                'category' => 'alert',
                'priority' => (string) ($alert['priority'] ?? 'medium'),
                'icon' => (string) ($alert['priority'] ?? '') === 'high' ? 'red' : 'yellow',
                'title' => 'Student Alert',
                'message' => $sentence,
                'time_label' => 'Today',
                'sort_time' => time(),
                'action_label' => 'View Student',
                'action_url' => base_url('teacher/class/' . (int) ($alert['schedule_id'] ?? 0)),
            ];
        }

        usort($items, static fn (array $a, array $b) => $b['sort_time'] <=> $a['sort_time']);

        return $items;
    }

    /**
     * Structured version of getNotifications() (which stays as plain
     * strings for the sidebar bell + dashboard "pending tasks" count) --
     * same underlying checks, but keeps the schedule_id so the feed can
     * link straight to "Take Attendance" / "Submit Grades" for that class.
     */
    public function getSystemAlertItems(int $teacherId): array
    {
        $items = [];
        $classes = $this->getClassList($teacherId);

        foreach ($classes as $class) {
            $scheduleId = (int) ($class['schedule_id'] ?? 0);
            if ($scheduleId <= 0) {
                continue;
            }

            $label = trim((string) (($class['grade_name'] ?? '') . ' - ' . ($class['section_name'] ?? '')), ' -');

            if ($this->getGradeSubmissionStatus($teacherId, $scheduleId, 'Q1') !== 'Submitted') {
                $items[] = [
                    'category' => 'alert',
                    'priority' => 'medium',
                    'icon' => 'orange',
                    'title' => 'Grade Submission',
                    'message' => 'Grade submission for ' . $label . ' is not yet complete.',
                    'time_label' => 'Today',
                    'sort_time' => time(),
                    'action_label' => 'Submit Grades',
                    'action_url' => base_url('teacher/grades/submission'),
                ];
            }

            if ($this->db->tableExists('attendance_tbl')
                && $this->hasColumn('attendance_tbl', 'schedule_id')
                && $this->hasColumn('attendance_tbl', 'attendance_date')) {
                $takenToday = (int) $this->db->table('attendance_tbl')
                    ->where('schedule_id', $scheduleId)
                    ->where('attendance_date', date('Y-m-d'))
                    ->countAllResults();

                if ($takenToday === 0) {
                    $items[] = [
                        'category' => 'alert',
                        'priority' => 'high',
                        'icon' => 'red',
                        'title' => 'Attendance Reminder',
                        'message' => 'Attendance for ' . $label . ' has not been submitted.',
                        'time_label' => 'Today',
                        'sort_time' => time(),
                        'action_label' => 'Take Attendance',
                        'action_url' => base_url('teacher/attendance/take?schedule_id=' . $scheduleId),
                    ];
                }
            }
        }

        return $items;
    }

    private function relativeDayLabel(int $timestamp): string
    {
        $today = date('Y-m-d');
        $itemDate = date('Y-m-d', $timestamp);

        if ($itemDate === $today) {
            $diff = time() - $timestamp;
            if ($diff < 3600) {
                $minutes = max(1, (int) floor($diff / 60));
                return $minutes . ' minute' . ($minutes === 1 ? '' : 's') . ' ago';
            }

            return 'Today';
        }

        if ($itemDate === date('Y-m-d', strtotime('-1 day'))) {
            return 'Yesterday';
        }

        return date('M j, Y', $timestamp);
    }

    public function getAnnouncementsForTeacher(int $teacherId, int $limit = 20): array
    {
        try {
            $builder = $this->db->table('announcement_tbl a')
                ->select('a.announcement_id, a.title, a.message, a.posted_date, u.username AS posted_by_username');

            if ($this->hasColumn('announcement_tbl', 'audience')) {
                $builder->select('a.audience');
                $builder->where("(a.audience = 'All' OR FIND_IN_SET('Teachers', a.audience) > 0)", null, false);
            }

            if ($this->hasColumn('announcement_tbl', 'status')) {
                $builder->select('a.status');
                $builder->where('a.status', 'Published');
            }

            if ($this->hasColumn('announcement_tbl', 'attachment_path')) {
                $builder->select('a.attachment_path');
            }

            if ($this->hasColumn('announcement_tbl', 'attachment_name')) {
                $builder->select('a.attachment_name');
            }

            return $builder
                ->join('users_tbl u', 'u.user_id = a.posted_by', 'left')
                ->orderBy('a.posted_date', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }
}